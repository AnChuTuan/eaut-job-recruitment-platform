<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    /**
     * Reject suspended or banned users even if they hold a valid remember cookie or session.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ($user->isSuspended() || $user->isBanned())) {
            $message = $user->isBanned()
                ? 'Tài khoản của bạn đã bị cấm vĩnh viễn.'
                : 'Tài khoản của bạn đang bị tạm khóa.';

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => $message,
            ]);
        }

        return $next($request);
    }
}

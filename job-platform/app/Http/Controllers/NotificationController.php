<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Return the authenticated user's unread notifications for live polling / popup display.
     */
    public function unread(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user !== null, 401);

        $unreadNotifications = $user->unreadNotifications()
            ->take(10)
            ->get()
            ->map(fn (Notification $item): array => [
                'id' => $item->id,
                'title' => $item->title,
                'message' => $item->message,
                'created_at_human' => $item->created_at?->diffForHumans() ?? 'Vừa xong',
                'created_at' => $item->created_at?->toIso8601String(),
            ])
            ->values();

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'notifications' => $unreadNotifications,
        ]);
    }

    /**
     * Mark a single notification belonging to the current user as read.
     */
    public function markAsRead(Request $request, Notification $notification): JsonResponse
    {
        $user = $request->user();
        abort_unless($user !== null && (int) $notification->user_id === (int) $user->id, 403);

        if (! $notification->is_read) {
            $notification->is_read = true;
            $notification->save();
        }

        return response()->json([
            'ok' => true,
            'unread_count' => $user->unreadNotifications()->count(),
        ]);
    }

    /**
     * Mark all unread notifications of the current user as read.
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user !== null, 401);

        $user->unreadNotifications()->update(['is_read' => true]);

        return response()->json([
            'ok' => true,
            'unread_count' => 0,
        ]);
    }
}

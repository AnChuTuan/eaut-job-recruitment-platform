<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyVerification;
use App\Models\Notification;
use App\Services\WebNotificationMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class CompanyVerificationController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $company = $request->user()->company;
        if (! $company) {
            return redirect()->route('employer.company.edit')
                ->with('status', 'Vui lòng tạo hồ sơ công ty trước khi xác minh.');
        }

        $verification = $company->verifications()->latest()->first();

        return view('employer.company.verification', compact('company', 'verification'));
    }

    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supporting_document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $company = $request->user()->company;
        abort_unless($company, 404);

        $path = $validated['supporting_document']->store('company-verifications', 'local');
        if (! $path) {
            throw new RuntimeException('Không thể lưu giấy phép công ty.');
        }

        try {
            $oldPath = DB::transaction(function () use ($company, $path): ?string {
                $lockedCompany = Company::query()->lockForUpdate()->findOrFail($company->id);
                $verification = $lockedCompany->verifications()->where('status', 'pending')->lockForUpdate()->latest()->first();
                if ($verification) {
                    $oldPath = $verification->supporting_documents;
                    $verification->update([
                        'supporting_documents' => $path,
                        'rejection_reason' => null,
                    ]);
                } else {
                    $oldPath = null;
                    $lockedCompany->verifications()->create([
                        'supporting_documents' => $path,
                        'status' => 'pending',
                    ]);
                }
                $lockedCompany->update(['verification_status' => 'pending']);

                return $oldPath;
            });
        } catch (Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }
        if ($oldPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return back()->with('status', 'Đã gửi hồ sơ xác minh công ty.');
    }

    public function adminIndex(Request $request): View
    {
        $status = $request->input('status');
        $status = is_scalar($status) && in_array((string) $status, ['pending', 'verified', 'rejected'], true)
            ? (string) $status
            : null;

        $verifications = CompanyVerification::query()
            ->with('company')
            ->when($status !== null, fn ($query) => $query->where('status', $status))
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderBy('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.verifications.index', compact('verifications'));
    }

    public function adminShow(CompanyVerification $verification): View
    {
        $verification->load(['company', 'reviewer']);
        $documentPath = (string) $verification->supporting_documents;
        $documentMimeType = $documentPath !== '' && Storage::disk('local')->exists($documentPath)
            ? Storage::disk('local')->mimeType($documentPath)
            : null;
        if (! in_array($documentMimeType, ['application/pdf', 'image/jpeg', 'image/png'], true)) {
            $documentMimeType = null;
        }

        return view('admin.verifications.show', compact('verification', 'documentMimeType'));
    }

    public function downloadDocument(CompanyVerification $verification)
    {
        $docPath = (string) $verification->supporting_documents;
        abort_unless($docPath !== '' && Storage::disk('local')->exists($docPath), 404);

        $companySlug = Str::slug($verification->company?->company_name ?? 'company') ?: 'company';
        $extension = pathinfo($docPath, PATHINFO_EXTENSION) ?: 'pdf';

        return Storage::disk('local')->download($docPath, "giay-phep-{$companySlug}.{$extension}");
    }

    public function previewDocument(CompanyVerification $verification)
    {
        $docPath = (string) $verification->supporting_documents;
        abort_unless($docPath !== '' && Storage::disk('local')->exists($docPath), 404);

        $mimeType = Storage::disk('local')->mimeType($docPath);
        abort_unless(in_array($mimeType, ['application/pdf', 'image/jpeg', 'image/png'], true), 415);

        $companySlug = Str::slug($verification->company?->company_name ?? 'company') ?: 'company';
        $extension = pathinfo($docPath, PATHINFO_EXTENSION) ?: 'pdf';

        return response()->file(Storage::disk('local')->path($docPath), [
            'Content-Type' => $mimeType,
            'Content-Disposition' => "inline; filename=\"giay-phep-{$companySlug}.{$extension}\"",
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function approve(Request $request, CompanyVerification $verification, WebNotificationMailer $mailer): RedirectResponse
    {
        $notification = $this->review($request, $verification, 'verified', null);
        if ($notification !== null) {
            $mailer->send($notification);
        }

        return back()->with('status', 'Đã duyệt hồ sơ xác minh công ty.');
    }

    public function reject(Request $request, CompanyVerification $verification): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:2000'],
        ]);
        $this->review($request, $verification, 'rejected', $validated['rejection_reason']);

        return back()->with('status', 'Đã từ chối hồ sơ xác minh công ty.');
    }

    private function review(
        Request $request,
        CompanyVerification $verification,
        string $status,
        ?string $reason
    ): ?Notification {
        return DB::transaction(function () use ($request, $verification, $status, $reason): ?Notification {
            $lockedVerification = CompanyVerification::query()
                ->lockForUpdate()
                ->findOrFail($verification->id);
            abort_unless($lockedVerification->status === 'pending', 409, 'Hồ sơ này đã được xử lý.');

            $lockedVerification->update([
                'status' => $status,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'rejection_reason' => $reason,
            ]);
            $company = Company::query()->with('user')->findOrFail($lockedVerification->company_id);
            $company->update(['verification_status' => $status]);

            if ($status === 'verified' && $company->user) {
                return Notification::create([
                    'user_id' => $company->user->id,
                    'title' => 'Công ty đã được xác minh',
                    'message' => "Hồ sơ xác minh của công ty \"{$company->company_name}\" đã được Admin duyệt thành công.",
                    'is_read' => false,
                ]);
            }

            return null;
        });
    }
}

<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Notification;
use App\Services\WebNotificationMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicantController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $company = $request->user()->company;
        if (! $company) {
            return redirect()->route('employer.company.edit')
                ->with('status', 'Vui lòng tạo hồ sơ công ty trước khi xem ứng viên.');
        }

        $rawStatus = $request->input('status');
        $status = is_scalar($rawStatus) && in_array((string) $rawStatus, ['pending', 'reviewing', 'shortlisted', 'rejected', 'hired'], true)
            ? (string) $rawStatus
            : null;
        $rawSearch = $request->input('search');
        $search = is_scalar($rawSearch) ? trim((string) $rawSearch) : '';

        $applications = Application::query()
            ->with(['candidate', 'job'])
            ->whereHas('job', fn ($query) => $query->where('company_id', $company->id))
            ->when($status !== null, fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $escapedSearch = addcslashes($search, '%_\\');
                $query->where(function ($matches) use ($escapedSearch): void {
                    $matches->whereHas('candidate', fn ($candidate) => $candidate
                        ->where('name', 'like', "%{$escapedSearch}%")
                        ->orWhere('email', 'like', "%{$escapedSearch}%"))
                        ->orWhereHas('job', fn ($job) => $job->where('title', 'like', "%{$escapedSearch}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('employer.applicants.index', compact('applications'));
    }

    public function show(Request $request, Application $application): View
    {
        $this->authorizeApplication($request, $application);

        $application->load(['candidate', 'job', 'cv']);

        return view('employer.applicants.show', compact('application'));
    }

    public function updateStatus(Request $request, Application $application, WebNotificationMailer $mailer): RedirectResponse
    {
        $this->authorizeApplication($request, $application);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'reviewing', 'shortlisted', 'rejected', 'hired'])],
        ]);
        $statusLabels = [
            'pending' => 'Mới',
            'reviewing' => 'Đang xem xét',
            'shortlisted' => 'Phù hợp',
            'rejected' => 'Từ chối',
            'hired' => 'Đã tuyển',
        ];

        $notification = DB::transaction(function () use ($application, $validated, $statusLabels): ?Notification {
            $lockedApplication = Application::query()
                ->lockForUpdate()
                ->findOrFail($application->id);

            if ($lockedApplication->status === $validated['status']) {
                return null;
            }

            $lockedApplication->update($validated);
            $jobTitle = $lockedApplication->job?->title ?? 'công việc';

            return Notification::create([
                'user_id' => $lockedApplication->candidate_id,
                'title' => 'Trạng thái hồ sơ ứng tuyển đã thay đổi',
                'message' => "Nhà tuyển dụng đã cập nhật hồ sơ của bạn cho vị trí \"{$jobTitle}\" thành \"{$statusLabels[$validated['status']]}\".",
                'is_read' => false,
            ]);
        });

        if ($notification !== null) {
            $mailer->send($notification);
        }

        return back()->with('status', 'Đã cập nhật trạng thái hồ sơ ứng tuyển.');
    }

    public function downloadCv(Request $request, Application $application)
    {
        $this->authorizeApplication($request, $application);

        $path = ltrim((string) preg_replace('#^/?storage/#', '', (string) $application->cv_url), '/');
        abort_unless($path !== '', 404);

        $disk = Storage::disk('local')->exists($path) ? 'local' : 'public';
        abort_unless(Storage::disk($disk)->exists($path), 404);

        $candidateSlug = Str::slug($application->candidate?->name ?? 'ung-vien') ?: 'ung-vien';
        $extension = pathinfo($path, PATHINFO_EXTENSION) ?: 'pdf';

        return Storage::disk($disk)->download($path, "cv-{$candidateSlug}.{$extension}");
    }

    private function authorizeApplication(Request $request, Application $application): void
    {
        abort_unless(
            $application->job()->where('company_id', $request->user()->company?->id)->exists(),
            404
        );
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\Cv;
use App\Models\Job;
use App\Models\Notification;
use App\Services\WebNotificationMailer;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ApplicationController extends Controller
{
    /**
     * UC2: Apply for Job - Nộp đơn ứng tuyển.
     */
    public function store(Request $request, Job $job, WebNotificationMailer $mailer): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isCandidate()) {
            return back()->with('error', 'Chỉ tài khoản ứng viên mới có thể nộp đơn ứng tuyển.');
        }

        if ($job->status !== 'approved' || ($job->deadline && $job->deadline->lt(today()))) {
            return back()->with('error', 'Tin tuyển dụng này hiện không còn nhận hồ sơ.');
        }

        $alreadyApplied = Application::where('job_id', $job->id)
            ->where('candidate_id', $user->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'Bạn đã nộp đơn ứng tuyển cho vị trí này rồi! Vui lòng không nộp lại.');
        }

        $profile = CandidateProfile::firstOrCreate(
            ['user_id' => $user->id],
            ['completion_score' => 0, 'is_searchable' => false]
        );

        $validated = $request->validate([
            'cv_option' => ['required', 'in:saved,new'],
            'cv_id' => [
                'required_if:cv_option,saved',
                'nullable',
                'integer',
                Rule::exists('cvs', 'id')->where('candidate_profile_id', $profile->id),
            ],
            'new_cv' => ['required_if:cv_option,new', 'nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'cover_letter' => ['nullable', 'string', 'max:2000'],
        ], [
            'cv_option.required' => 'Vui lòng chọn hình thức gửi CV.',
            'cv_id.required_if' => 'Vui lòng chọn một CV đã lưu trong hồ sơ.',
            'cv_id.exists' => 'CV được chọn không hợp lệ.',
            'new_cv.required_if' => 'Vui lòng chọn file CV để tải lên.',
            'new_cv.upload' => 'Máy chủ từ chối file CV. Giới hạn ứng dụng là 5MB; hãy kiểm tra cấu hình upload_max_filesize và post_max_size của PHP.',
            'new_cv.mimes' => 'File CV phải có định dạng PDF, DOC hoặc DOCX.',
            'new_cv.max' => 'Dung lượng file CV không được vượt quá 5MB.',
        ]);

        $uploadedPath = null;
        $cvId = null;
        $cvUrl = null;

        if ($validated['cv_option'] === 'saved') {
            $selectedCv = Cv::where('id', $validated['cv_id'])
                ->where('candidate_profile_id', $profile->id)
                ->firstOrFail();

            $cvId = $selectedCv->id;
            $cvUrl = $selectedCv->cv_url;
        } else {
            $file = $request->file('new_cv');
            $extension = strtolower($file->getClientOriginalExtension());
            $filename = sprintf('cv_%d_%s.%s', $user->id, Str::uuid(), $extension);

            // Lưu CV trên disk private ('local') để tránh truy cập trực tiếp qua URL công khai
            $uploadedPath = $file->storeAs('cvs', $filename, 'local');
            if ($uploadedPath === false) {
                throw new RuntimeException('Không thể lưu file CV tải lên.');
            }
            $cvUrl = $uploadedPath;
        }

        try {
            $notifications = DB::transaction(function () use ($job, $user, $profile, $validated, $request, &$cvId, $cvUrl, $uploadedPath): array {
                $notifications = [];
                $lockedProfile = CandidateProfile::query()->lockForUpdate()->findOrFail($profile->id);

                if ($uploadedPath !== null && $lockedProfile->cvs()->count() < 5) {
                    $file = $request->file('new_cv');
                    $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                    $newCv = Cv::create([
                        'candidate_profile_id' => $lockedProfile->id,
                        'cv_title' => Str::limit($originalName ?: ('CV Ứng tuyển '.now()->format('d/m/Y')), 150, ''),
                        'cv_url' => $cvUrl,
                        'file_size' => $file->getSize(),
                        'is_default' => ! $lockedProfile->cvs()->exists(),
                    ]);

                    $cvId = $newCv->id;
                    $lockedProfile->setRelation('user', $user);
                    $lockedProfile->recalculateCompletionScore(true);
                }

                Application::create([
                    'job_id' => $job->id,
                    'candidate_id' => $user->id,
                    'cv_id' => $cvId,
                    'cv_url' => $cvUrl,
                    'cover_letter' => $validated['cover_letter'] ?? null,
                    'status' => 'pending',
                ]);

                $job->loadMissing('company.user');
                $employerUser = $job->company?->user;

                if ($employerUser) {
                    $notifications[] = Notification::create([
                        'user_id' => $employerUser->id,
                        'title' => 'Ứng viên mới ứng tuyển: '.$job->title,
                        'message' => "Ứng viên {$user->name} vừa nộp đơn ứng tuyển vào vị trí '{$job->title}'.",
                        'is_read' => false,
                    ]);
                }

                $companyName = $job->company?->company_name ?? 'Nhà tuyển dụng';
                $notifications[] = Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Ứng tuyển thành công: '.$job->title,
                    'message' => "Bạn đã nộp đơn ứng tuyển thành công vào vị trí '{$job->title}' tại {$companyName}. Hãy chú ý kiểm tra thông báo từ nhà tuyển dụng nhé!",
                    'is_read' => false,
                ]);

                return $notifications;
            });
        } catch (UniqueConstraintViolationException) {
            if ($uploadedPath !== null) {
                Storage::disk('local')->delete($uploadedPath);
            }

            return back()->with('error', 'Bạn đã nộp đơn ứng tuyển cho vị trí này rồi! Vui lòng không nộp lại.');
        } catch (Throwable $e) {
            if ($uploadedPath !== null) {
                Storage::disk('local')->delete($uploadedPath);
            }

            throw $e;
        }

        foreach ($notifications as $notification) {
            $mailer->send($notification);
        }

        return back()->with('success', 'Nộp đơn ứng tuyển thành công! Nhà tuyển dụng sẽ xem xét hồ sơ của bạn.');
    }

    /**
     * Danh sách công việc ứng viên đã ứng tuyển.
     */
    public function index(): View
    {
        $user = Auth::user();
        abort_unless($user && $user->isCandidate(), 403);

        $applications = Application::with(['job.company', 'cv'])
            ->where('candidate_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('candidate.applications.index', compact('applications'));
    }

    /**
     * Tải xuống CV đã đính kèm trong đơn ứng tuyển của chính ứng viên.
     */
    public function downloadCv(Application $application): StreamedResponse
    {
        $user = Auth::user();
        abort_unless($user && (int) $application->candidate_id === (int) $user->id, 403);

        $cleanPath = ltrim((string) preg_replace('#^/?storage/#', '', (string) $application->cv_url), '/');
        abort_unless($cleanPath !== '', 404, 'Tệp CV không tồn tại trên hệ thống.');

        $disk = Storage::disk('local')->exists($cleanPath) ? 'local' : 'public';
        abort_unless(Storage::disk($disk)->exists($cleanPath), 404, 'Tệp CV không tồn tại trên hệ thống.');

        $safeName = Str::slug($application->cv?->cv_title ?? 'cv-ung-tuyen') ?: 'cv-ung-tuyen';
        $extension = pathinfo($cleanPath, PATHINFO_EXTENSION) ?: 'pdf';

        return Storage::disk($disk)->download($cleanPath, "{$safeName}.{$extension}");
    }
}

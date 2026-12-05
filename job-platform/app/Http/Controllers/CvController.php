<?php

namespace App\Http\Controllers;

use App\Models\CandidateProfile;
use App\Models\Cv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class CvController extends Controller
{
    /**
     * UC9: Danh sách quản lý tối đa 5 CV.
     */
    public function index(): View
    {
        $user = Auth::user();

        $profile = CandidateProfile::firstOrCreate(
            ['user_id' => $user->id],
            ['completion_score' => 0]
        );

        $cvs = $profile->cvs()->get();
        $cvCount = $cvs->count();
        $canUpload = $cvCount < 5;

        return view('candidate.cvs.index', compact('profile', 'cvs', 'cvCount', 'canUpload'));
    }

    /**
     * UC9: Upload CV mới (Giới hạn nghiêm ngặt tối đa 5 CV).
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $profile = CandidateProfile::firstOrCreate(
            ['user_id' => $user->id],
            ['completion_score' => 0]
        );

        $currentCount = $profile->cvs()->count();
        if ($currentCount >= 5) {
            return back()->with('error', 'Bạn đã lưu tối đa 5 CV! Vui lòng xóa bớt CV cũ trước khi tải lên CV mới.');
        }

        $validated = $request->validate([
            'cv_title' => ['required', 'string', 'max:150'],
            'cv_file' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'is_default' => ['nullable', 'boolean'],
        ], [
            'cv_title.required' => 'Vui lòng nhập tên gợi nhớ cho CV.',
            'cv_title.max' => 'Tên gợi nhớ không được vượt quá 150 ký tự.',
            'cv_file.required' => 'Vui lòng chọn file CV.',
            'cv_file.upload' => 'Máy chủ từ chối file CV. Giới hạn ứng dụng là 5MB; hãy kiểm tra cấu hình upload_max_filesize và post_max_size của PHP.',
            'cv_file.mimes' => 'Chỉ chấp nhận tệp định dạng PDF, DOC hoặc DOCX.',
            'cv_file.max' => 'Dung lượng file tối đa là 5MB.',
        ]);

        $file = $request->file('cv_file');
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = sprintf('cv_%d_%s.%s', $user->id, Str::uuid(), $extension);

        // Lưu trên disk private ('local') để tránh truy cập công khai không xác thực
        $path = $file->storeAs('cvs', $filename, 'local');
        if ($path === false) {
            throw new RuntimeException('Không thể lưu file CV tải lên.');
        }

        $limitExceeded = false;

        try {
            DB::transaction(function () use ($user, $profile, $validated, $request, $path, $file, &$limitExceeded): void {
                $lockedProfile = CandidateProfile::query()->lockForUpdate()->findOrFail($profile->id);
                $lockedCount = $lockedProfile->cvs()->count();

                if ($lockedCount >= 5) {
                    $limitExceeded = true;

                    return;
                }

                $isDefault = $request->boolean('is_default') || $lockedCount === 0;
                if ($isDefault) {
                    $lockedProfile->cvs()->update(['is_default' => false]);
                }

                Cv::create([
                    'candidate_profile_id' => $lockedProfile->id,
                    'cv_title' => $validated['cv_title'],
                    'cv_url' => $path,
                    'file_size' => $file->getSize(),
                    'is_default' => $isDefault,
                ]);

                $lockedProfile->setRelation('user', $user);
                $lockedProfile->recalculateCompletionScore(true);
            });
        } catch (Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }

        if ($limitExceeded) {
            Storage::disk('local')->delete($path);

            return back()->with('error', 'Bạn đã lưu tối đa 5 CV! Vui lòng xóa bớt CV cũ trước khi tải lên CV mới.');
        }

        return redirect()->route('candidate.cvs.index')->with('success', 'Tải lên CV thành công!');
    }

    /**
     * UC9: Đặt CV làm mặc định.
     */
    public function setDefault(Cv $cv): RedirectResponse
    {
        $user = Auth::user();
        $profile = $user?->candidateProfile;

        if (! $profile || (int) $cv->candidate_profile_id !== (int) $profile->id) {
            abort(403, 'Bạn không có quyền thực hiện thao tác này.');
        }

        DB::transaction(function () use ($profile, $cv): void {
            $profile->cvs()->update(['is_default' => false]);
            $cv->is_default = true;
            $cv->save();
        });

        return back()->with('success', "Đã đặt CV '{$cv->cv_title}' làm CV chính mặc định.");
    }

    /**
     * UC9: Xóa CV.
     */
    public function destroy(Cv $cv): RedirectResponse
    {
        $user = Auth::user();
        $profile = $user?->candidateProfile;

        if (! $profile || (int) $cv->candidate_profile_id !== (int) $profile->id) {
            abort(403, 'Bạn không có quyền xóa CV này.');
        }

        $wasDefault = $cv->is_default;
        $rawUrl = (string) $cv->cv_url;

        DB::transaction(function () use ($cv, $profile, $wasDefault): void {
            $cv->delete();

            if ($wasDefault) {
                $latestCv = $profile->cvs()->first();
                if ($latestCv) {
                    $latestCv->is_default = true;
                    $latestCv->save();
                }
            }

            $profile->recalculateCompletionScore();
        });

        if ($rawUrl !== '') {
            $relativePath = ltrim((string) preg_replace('#^/?storage/#', '', $rawUrl), '/');
            if ($relativePath !== '') {
                Storage::disk('local')->delete($relativePath);
                Storage::disk('public')->delete($relativePath);
            }
        }

        return back()->with('success', 'Đã xóa CV thành công.');
    }

    /**
     * Open PDF CVs in the browser; Word files are downloaded.
     */
    public function preview(Cv $cv): StreamedResponse
    {
        ['disk' => $disk, 'path' => $path] = $this->resolveAuthorizedCvLocation($cv);
        $safeTitle = Str::slug($cv->cv_title) ?: 'cv';
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION)) ?: 'pdf';

        if ($extension === 'pdf') {
            return Storage::disk($disk)->response($path, "{$safeTitle}.pdf", [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
            ], 'inline');
        }

        return Storage::disk($disk)->download($path, "{$safeTitle}.{$extension}");
    }

    /**
     * UC9: Tải xuống file CV (kiểm tra quyền sở hữu chặt chẽ).
     */
    public function download(Cv $cv): StreamedResponse
    {
        ['disk' => $disk, 'path' => $path] = $this->resolveAuthorizedCvLocation($cv);
        $safeTitle = Str::slug($cv->cv_title) ?: 'cv';
        $extension = pathinfo($path, PATHINFO_EXTENSION) ?: 'pdf';

        return Storage::disk($disk)->download($path, "{$safeTitle}.{$extension}");
    }

    /**
     * @return array{disk: string, path: string}
     */
    private function resolveAuthorizedCvLocation(Cv $cv): array
    {
        $user = Auth::user();
        abort_unless($user !== null, 403);

        $isOwner = $user->candidateProfile && (int) $user->candidateProfile->id === (int) $cv->candidate_profile_id;
        $isAdmin = $user->isAdmin();
        $isAuthorizedEmployer = $user->isEmployer()
            && $user->company
            && $cv->applications()
                ->whereHas('job', fn ($q) => $q->where('company_id', $user->company->id))
                ->exists();

        if (! $isOwner && ! $isAdmin && ! $isAuthorizedEmployer) {
            abort(403, 'Bạn không có quyền truy cập CV này.');
        }

        $path = ltrim((string) preg_replace('#^/?storage/#', '', (string) $cv->cv_url), '/');
        abort_unless($path !== '', 404, 'Tệp CV không tồn tại trên hệ thống.');

        $disk = Storage::disk('local')->exists($path) ? 'local' : 'public';
        abort_unless(Storage::disk($disk)->exists($path), 404, 'Tệp CV không tồn tại trên hệ thống.');

        return ['disk' => $disk, 'path' => $path];
    }
}

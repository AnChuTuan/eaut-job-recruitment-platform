<?php

namespace App\Http\Controllers;

use App\Models\CandidateProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CandidateProfileController extends Controller
{
    /**
     * UC9: Manage Candidate Profile - Xem và chỉnh sửa hồ sơ ứng viên.
     */
    public function edit(): View
    {
        $user = Auth::user();

        $profile = CandidateProfile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'completion_score' => 0,
                'is_searchable' => false,
            ]
        );

        $profile->setRelation('user', $user);
        $cvsCount = $profile->cvs()->count();
        $score = $profile->recalculateCompletionScore($cvsCount > 0);

        $missingItems = [];
        if (empty($user->phone)) {
            $missingItems[] = 'Cập nhật số điện thoại liên hệ (+15%)';
        }
        if (empty($profile->avatar_url)) {
            $missingItems[] = 'Tải lên ảnh đại diện chuyên nghiệp (+15%)';
        }
        if (empty(trim((string) ($profile->career_summary ?? '')))) {
            $missingItems[] = 'Viết tóm tắt mục tiêu & định hướng nghề nghiệp (+15%)';
        }
        if (empty(trim((string) ($profile->skills ?? '')))) {
            $missingItems[] = 'Thêm danh sách kỹ năng chuyên môn (+15%)';
        }
        if (empty(trim((string) ($profile->experience ?? '')))) {
            $missingItems[] = 'Mô tả kinh nghiệm hoặc dự án đã tham gia (+15%)';
        }
        if (empty(trim((string) ($profile->education ?? '')))) {
            $missingItems[] = 'Điền thông tin trình độ học vấn / trường đại học (+10%)';
        }
        if ($cvsCount === 0) {
            $missingItems[] = 'Tải lên ít nhất 1 file CV (+15%)';
        }

        return view('candidate.profile', compact('user', 'profile', 'score', 'missingItems', 'cvsCount'));
    }

    /**
     * UC9: Cập nhật thông tin hồ sơ ứng viên.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'career_summary' => ['nullable', 'string', 'max:2500'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'experience' => ['nullable', 'string', 'max:5000'],
            'education' => ['nullable', 'string', 'max:3000'],
            'is_searchable' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Họ và tên không được để trống.',
            'name.max' => 'Họ và tên không được vượt quá 150 ký tự.',
            'avatar.image' => 'Ảnh đại diện phải là tệp hình ảnh.',
            'avatar.max' => 'Dung lượng ảnh đại diện tối đa là 2MB.',
        ]);

        $profile = CandidateProfile::firstOrCreate(
            ['user_id' => $user->id],
            ['completion_score' => 0]
        );

        $oldAvatarPath = null;
        $newAvatarUrl = $profile->avatar_url;

        if ($request->hasFile('avatar')) {
            if ($profile->avatar_url && str_starts_with($profile->avatar_url, 'storage/')) {
                $oldAvatarPath = ltrim((string) preg_replace('#^/?storage/#', '', $profile->avatar_url), '/');
            }

            $avatarFile = $request->file('avatar');
            $extension = strtolower($avatarFile->getClientOriginalExtension());
            $filename = sprintf('avatar_%d_%s.%s', $user->id, Str::uuid(), $extension);
            $path = $avatarFile->storeAs('avatars', $filename, 'public');
            if ($path === false) {
                return back()->with('error', 'Không thể lưu ảnh đại diện. Vui lòng thử lại.');
            }
            $newAvatarUrl = 'storage/'.$path;
        }

        $score = DB::transaction(function () use ($user, $profile, $validated, $request, $newAvatarUrl): int {
            $user->name = $validated['name'];
            $user->phone = $validated['phone'] ?? null;
            $user->save();

            $profile->avatar_url = $newAvatarUrl;
            $profile->career_summary = $validated['career_summary'] ?? null;
            $profile->skills = $validated['skills'] ?? null;
            $profile->experience = $validated['experience'] ?? null;
            $profile->education = $validated['education'] ?? null;
            $profile->is_searchable = $request->has('is_searchable');
            $profile->setRelation('user', $user);
            $profile->save();

            return $profile->recalculateCompletionScore();
        });

        if ($oldAvatarPath !== null) {
            Storage::disk('public')->delete($oldAvatarPath);
        }

        return redirect()
            ->route('candidate.profile')
            ->with('success', "Cập nhật hồ sơ thành công! Mức độ hoàn thiện: {$score}%.");
    }
}

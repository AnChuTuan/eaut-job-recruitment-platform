<?php

namespace Tests\Feature;

use App\Mail\WebNotificationMail;
use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\Cv;
use App\Models\Job;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DoanCandidateFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_notification_email_contains_the_notification_and_login_link(): void
    {
        $notification = new Notification([
            'title' => 'Application status updated',
            'message' => 'Your application was shortlisted.',
        ]);

        $html = (new WebNotificationMail($notification))->render();

        $this->assertStringContainsString('Application status updated', $html);
        $this->assertStringContainsString('Your application was shortlisted.', $html);
        $this->assertStringContainsString(route('login'), $html);
    }

    public function test_notification_item_opens_full_message_details(): void
    {
        $candidate = User::factory()->create(['role' => 'candidate']);
        $title = 'Application update';
        $message = 'Your application was received and forwarded to the hiring team with the complete details.';

        Notification::create([
            'user_id' => $candidate->id,
            'title' => $title,
            'message' => $message,
            'is_read' => false,
        ]);

        $this->actingAs($candidate)->get(route('jobs.index'))
            ->assertOk()
            ->assertSee('aria-label="Xem toàn bộ thông báo: '.$title.'"', false)
            ->assertSee('data-message="'.$message.'"', false)
            ->assertSee('data-read-url="'.route('notifications.read', Notification::where('user_id', $candidate->id)->first()).'"', false)
            ->assertSee('← Quay lại danh sách')
            ->assertSee('x-text="selectedNotification ? selectedNotification.message : \'\'"', false);
    }

    public function test_notification_is_marked_read_only_for_its_owner(): void
    {
        $candidate = User::factory()->create(['role' => 'candidate']);
        $otherCandidate = User::factory()->create(['role' => 'candidate']);
        $notification = Notification::create([
            'user_id' => $candidate->id,
            'title' => 'Thông báo kiểm thử',
            'message' => 'Nội dung kiểm thử.',
            'is_read' => false,
        ]);

        $this->actingAs($otherCandidate)
            ->patchJson(route('notifications.read', $notification))
            ->assertNotFound();
        $this->assertDatabaseHas('notifications', ['id' => $notification->id, 'is_read' => false]);

        $this->actingAs($candidate)
            ->patchJson(route('notifications.read', $notification))
            ->assertOk()
            ->assertJson(['is_read' => true]);
        $this->assertDatabaseHas('notifications', ['id' => $notification->id, 'is_read' => true]);
    }

    /**
     * UC1: Test Job Search, Filter, and Job Description Page.
     */
    public function test_can_view_jobs_list_and_search(): void
    {
        $response = $this->get('/jobs');
        $response->assertStatus(200);
        $response->assertSee('Tìm Kiếm Việc Làm');
        $response->assertSee('CVMOI');

        // Test search by keyword
        $searchResponse = $this->get('/jobs?keyword=Laravel');
        $searchResponse->assertStatus(200);

        // Test filter by location
        $locationResponse = $this->get('/jobs?location=Hà+Nội');
        $locationResponse->assertStatus(200);

        // Test view job description
        $job = Job::first();
        if ($job) {
            $jobResponse = $this->get('/jobs/'.$job->id);
            $jobResponse->assertStatus(200);
            $jobResponse->assertSee($job->title);
            $jobResponse->assertSee('Mô tả công việc');
        }
    }

    /**
     * UC2: Test Apply for Job & Duplicate Application Prevention & Notifications.
     */
    public function test_candidate_can_apply_for_job_and_duplicate_is_prevented(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        Mail::fake();

        // Create employer & company
        $employer = User::create([
            'name' => 'Tech Corp Employer',
            'email' => 'employer_test_'.time().'@example.com',
            'password' => bcrypt('password'),
            'role' => 'employer',
        ]);

        $company = Company::create([
            'user_id' => $employer->id,
            'company_name' => 'Tech Corp',
            'verification_status' => 'verified',
        ]);

        $job = Job::create([
            'company_id' => $company->id,
            'title' => 'QA Tester '.time(),
            'category' => 'Công nghệ thông tin',
            'deadline' => now()->addDays(15),
            'location' => 'Hà Nội',
            'description' => 'Test description',
            'status' => 'approved',
        ]);

        // Create candidate
        $candidate = User::create([
            'name' => 'Candidate Tester',
            'email' => 'candidate_test_'.time().'@example.com',
            'password' => bcrypt('password'),
            'role' => 'candidate',
        ]);

        $profile = CandidateProfile::create([
            'user_id' => $candidate->id,
            'completion_score' => 50,
        ]);

        $this->actingAs($candidate)
            ->from('/jobs/'.$job->id)
            ->post('/jobs/'.$job->id.'/apply', [
                'cv_option' => 'new',
                'new_cv' => UploadedFile::fake()->create('oversized_resume.pdf', 6000, 'application/pdf'),
                ])
                ->assertSessionHasErrors([
                    'new_cv' => 'Dung lượng file CV không được vượt quá 5MB.',
                ]);

        $cvFile = UploadedFile::fake()->create('my_resume.pdf', 3000, 'application/pdf');

        // 1. Submit application with new CV
        $response = $this->actingAs($candidate)->post('/jobs/'.$job->id.'/apply', [
            'cv_option' => 'new',
            'new_cv' => $cvFile,
            'cover_letter' => 'Em rất mong muốn ứng tuyển vị trí này.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('applications', [
            'job_id' => $job->id,
            'candidate_id' => $candidate->id,
            'status' => 'pending',
        ]);

        // Verify Notifications sent to both candidate and employer
        $this->assertDatabaseHas('notifications', [
            'user_id' => $candidate->id,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $employer->id,
        ]);
        Mail::assertSent(WebNotificationMail::class, fn (WebNotificationMail $mail): bool => $mail->hasTo($candidate->email)
            && $mail->notification->title === 'Ứng tuyển thành công: '.$job->title);
        Mail::assertSent(WebNotificationMail::class, fn (WebNotificationMail $mail): bool => $mail->hasTo($employer->email)
            && $mail->notification->title === 'Ứng viên mới ứng tuyển: '.$job->title);
        Mail::assertSentCount(2);

        // 2. Chống nộp trùng (Duplicate Prevention): Try applying again
        $duplicateResponse = $this->actingAs($candidate)->post('/jobs/'.$job->id.'/apply', [
            'cv_option' => 'new',
            'new_cv' => UploadedFile::fake()->create('my_resume_2.pdf', 500, 'application/pdf'),
        ]);

        $duplicateResponse->assertSessionHas('error');
    }

    /**
     * UC9: Test Candidate Profile, Completion % Score Calculation, and Max 5 CV limit.
     */
    public function test_candidate_profile_and_max_5_cv_limit(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $candidate = User::create([
            'name' => 'Đoàn Test Profile',
            'email' => 'doan_profile_'.time().'@example.com',
            'phone' => '0912345678',
            'password' => bcrypt('password'),
            'role' => 'candidate',
        ]);

        // 1. View profile page
        $response = $this->actingAs($candidate)->get('/candidate/profile');
        $response->assertStatus(200);
        $response->assertSee('Hồ Sơ Cá Nhân');
        $response->assertSee('Độ hoàn thiện hồ sơ');

        // 2. Update profile
        $updateResponse = $this->actingAs($candidate)->put('/candidate/profile', [
            'name' => 'Đoàn Nguyễn Updated',
            'phone' => '0988888888',
            'career_summary' => 'Lập trình viên nhiệt huyết.',
            'skills' => 'PHP, Laravel, MySQL',
            'experience' => 'Làm việc 2 năm tại dự án EAUT CVMOI',
            'education' => 'Đại học Công nghệ Đông Á',
            'is_searchable' => 1,
        ]);

        $updateResponse->assertRedirect('/candidate/profile');
        $updateResponse->assertSessionHas('success');

        $profile = $candidate->fresh()->candidateProfile;
        $this->assertGreaterThan(50, $profile->completion_score);

        // 3. Test CV Management & Max 5 CVs limit
        // Upload 5 CVs
        for ($i = 1; $i <= 5; $i++) {
            $cvFile = UploadedFile::fake()->create("cv_test_{$i}.pdf", 100, 'application/pdf');
            $uploadResponse = $this->actingAs($candidate)->post('/candidate/cvs', [
                'cv_title' => "CV Phiên bản {$i}",
                'cv_file' => $cvFile,
            ]);
            $uploadResponse->assertSessionHas('success');
        }

        $this->assertEquals(5, $profile->cvs()->count());

        // 4. Try uploading 6th CV -> Must be BLOCKED with error message
        $sixthCvFile = UploadedFile::fake()->create('cv_test_6.pdf', 100, 'application/pdf');
        $overflowResponse = $this->actingAs($candidate)->post('/candidate/cvs', [
            'cv_title' => 'CV Phiên bản 6',
            'cv_file' => $sixthCvFile,
        ]);

        $overflowResponse->assertSessionHas('error');
        $this->assertEquals(5, $profile->cvs()->count());

        // 5. Test set default and delete
        $firstCv = $profile->cvs()->first();
        $secondCv = $profile->cvs()->skip(1)->first();

        // Set default
        $this->actingAs($candidate)->post("/candidate/cvs/{$secondCv->id}/default");
        $this->assertTrue($secondCv->fresh()->is_default);

        // Delete CV
        $deleteResponse = $this->actingAs($candidate)->delete("/candidate/cvs/{$firstCv->id}");
        $deleteResponse->assertSessionHas('success');
        $this->assertEquals(4, $profile->cvs()->count());
    }

    public function test_candidate_can_open_pdf_cv_inline_but_cannot_preview_another_candidates_cv(): void
    {
        Storage::fake('local');
        $candidate = User::factory()->create(['role' => 'candidate']);
        $profile = CandidateProfile::create([
            'user_id' => $candidate->id,
            'completion_score' => 50,
        ]);
        $cv = Cv::create([
            'candidate_profile_id' => $profile->id,
            'cv_title' => 'PDF resume',
            'cv_url' => 'cvs/resume.pdf',
            'file_size' => 100,
            'is_default' => true,
        ]);
        Storage::disk('local')->put($cv->cv_url, '%PDF-1.4 test content');

        $response = $this->actingAs($candidate)->get(route('candidate.cvs.preview', $cv));
        $response->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('inline', $response->baseResponse->headers->get('content-disposition'));
        $this->actingAs($candidate)->get(route('candidate.cvs.index'))
            ->assertOk()
            ->assertSee('href="'.route('candidate.cvs.preview', $cv).'" target="_blank" rel="noopener"', false);

        $wordCv = Cv::create([
            'candidate_profile_id' => $profile->id,
            'cv_title' => 'Word resume',
            'cv_url' => 'cvs/resume.docx',
            'file_size' => 100,
            'is_default' => false,
        ]);
        Storage::disk('local')->put($wordCv->cv_url, 'test word document');
        $wordResponse = $this->actingAs($candidate)->get(route('candidate.cvs.preview', $wordCv));
        $this->assertStringContainsString('attachment', $wordResponse->baseResponse->headers->get('content-disposition'));

        $otherCandidate = User::factory()->create(['role' => 'candidate']);
        $this->actingAs($otherCandidate)->get(route('candidate.cvs.preview', $cv))->assertForbidden();
    }

    public function test_candidate_can_upload_avatar_with_safe_fallback_and_persistence(): void
    {
        Storage::fake('public');

        $candidate = User::factory()->create([
            'name' => 'Nguyễn Văn Avatar',
            'role' => 'candidate',
        ]);

        // Valid 1x1 PNG bytes (does not require ext-gd)
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $avatarFile = UploadedFile::fake()->createWithContent('avatar.png', $pngBytes);

        $response = $this->actingAs($candidate)->put('/candidate/profile', [
            'name' => 'Nguyễn Văn Avatar',
            'phone' => '0987654321',
            'avatar' => $avatarFile,
        ]);

        $response->assertRedirect('/candidate/profile');
        $response->assertSessionHas('success');

        $profile = $candidate->fresh()->candidateProfile;
        $this->assertNotNull($profile->avatar_url);
        $this->assertStringStartsWith('storage/avatars/', $profile->avatar_url);

        $relativePath = str_replace('storage/', '', $profile->avatar_url);
        Storage::disk('public')->assertExists($relativePath);
        $this->assertNotNull($profile->avatar_full_url);
        $this->assertStringContainsString('/storage/avatars/', $profile->avatar_full_url);
        $this->assertStringContainsString('?v=', $profile->avatar_full_url);

        // Re-fetching profile after logout/login still renders the uploaded avatar URL
        $this->post('/logout');
        $this->actingAs($candidate->fresh())
            ->get('/candidate/profile')
            ->assertOk()
            ->assertSee($profile->avatar_full_url, false);

        // Uploading a new avatar deletes the old file
        $newAvatar = UploadedFile::fake()->createWithContent('avatar2.png', $pngBytes);
        $this->actingAs($candidate->fresh())->put('/candidate/profile', [
            'name' => 'Nguyễn Văn Avatar',
            'avatar' => $newAvatar,
        ])->assertRedirect('/candidate/profile');

        Storage::disk('public')->assertMissing($relativePath);
        $newRelativePath = str_replace('storage/', '', $profile->fresh()->avatar_url);
        Storage::disk('public')->assertExists($newRelativePath);

        // If the file is missing from disk, avatar_full_url safely falls back to null (initial letter)
        Storage::disk('public')->delete($newRelativePath);
        $this->assertNull($profile->fresh()->avatar_full_url);
        $this->actingAs($candidate->fresh())
            ->get('/candidate/profile')
            ->assertOk()
            ->assertDontSee($newRelativePath);
    }
}

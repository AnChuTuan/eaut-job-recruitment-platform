<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Job;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModerationNotificationAndOptionsTest extends TestCase
{
    use RefreshDatabase;

    private function createEmployerWithCompany(string $email = 'employer@example.com'): array
    {
        $employer = User::factory()->create([
            'email' => $email,
            'role' => 'employer',
            'account_status' => 'active',
        ]);

        $company = Company::create([
            'user_id' => $employer->id,
            'company_name' => 'Công ty TNHH Test',
            'verification_status' => 'verified',
        ]);

        return [$employer, $company];
    }

    private function createPendingJob(Company $company, string $title = 'Lập trình viên Laravel'): Job
    {
        return Job::create([
            'company_id' => $company->id,
            'title' => $title,
            'category' => 'Công nghệ thông tin',
            'job_level' => 'Junior',
            'employment_type' => 'Full-time',
            'quantity' => 2,
            'deadline' => now()->addDays(15)->toDateString(),
            'salary_min' => 15000000,
            'salary_max' => 22000000,
            'currency' => 'VND',
            'location' => 'Hà Nội',
            'description' => 'Mô tả công việc đầy đủ tối thiểu hai mươi ký tự để kiểm duyệt.',
            'status' => 'pending',
        ]);
    }

    public function test_admin_moderation_actions_create_notifications_for_employer_for_all_four_statuses(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'account_status' => 'active']);
        [$employer, $company] = $this->createEmployerWithCompany();

        $approvedJob = $this->createPendingJob($company, 'Tin được duyệt');
        $rejectedJob = $this->createPendingJob($company, 'Tin bị từ chối');
        $revisionJob = $this->createPendingJob($company, 'Tin cần chỉnh sửa');
        $bannedJob = $this->createPendingJob($company, 'Tin bị khóa');

        $this->actingAs($admin)
            ->patch(route('admin.moderation.approve', $approvedJob), ['reason' => 'Tin hợp lệ'])
            ->assertRedirect();

        $this->actingAs($admin)
            ->patch(route('admin.moderation.reject', $rejectedJob), ['reason' => 'Thiếu thông tin lương rõ ràng'])
            ->assertRedirect();

        $this->actingAs($admin)
            ->patch(route('admin.moderation.request-revision', $revisionJob), ['reason' => 'Vui lòng bổ sung mô tả yêu cầu'])
            ->assertRedirect();

        $this->actingAs($admin)
            ->patch(route('admin.moderation.ban', $bannedJob), ['reason' => 'Phát hiện dấu hiệu lừa đảo tuyển dụng'])
            ->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $employer->id,
            'title' => 'Tin tuyển dụng đã được duyệt',
            'is_read' => false,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $employer->id,
            'title' => 'Tin tuyển dụng bị từ chối',
            'is_read' => false,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $employer->id,
            'title' => 'Tin tuyển dụng cần chỉnh sửa',
            'is_read' => false,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $employer->id,
            'title' => 'Tin tuyển dụng đã bị khóa',
            'is_read' => false,
        ]);

        // Khi nhà tuyển dụng đăng nhập và mở trang bất kỳ, thông báo chưa đọc được nạp ngay vào giao diện
        $this->actingAs($employer)
            ->get(route('employer.jobs.index'))
            ->assertOk()
            ->assertSee('Tin tuyển dụng đã được duyệt')
            ->assertSee('Đã biết');
    }

    public function test_notification_endpoints_return_unread_and_mark_as_read_with_ownership_check(): void
    {
        [$employer, $company] = $this->createEmployerWithCompany('emp1@example.com');
        [$otherEmployer] = $this->createEmployerWithCompany('emp2@example.com');

        $notif1 = Notification::create([
            'user_id' => $employer->id,
            'title' => 'Tin tuyển dụng đã được duyệt',
            'message' => 'Tin A đã được duyệt.',
            'is_read' => false,
        ]);
        $notif2 = Notification::create([
            'user_id' => $employer->id,
            'title' => 'Tin tuyển dụng cần chỉnh sửa',
            'message' => 'Tin B cần chỉnh sửa.',
            'is_read' => false,
        ]);
        Notification::create([
            'user_id' => $otherEmployer->id,
            'title' => 'Thông báo của người khác',
            'message' => 'Không được lộ sang tài khoản khác.',
            'is_read' => false,
        ]);

        // Lấy danh sách chưa đọc chỉ trả về của chính user đang đăng nhập
        $this->actingAs($employer)
            ->getJson(route('notifications.unread'))
            ->assertOk()
            ->assertJsonPath('unread_count', 2)
            ->assertJsonCount(2, 'notifications')
            ->assertJsonMissing(['title' => 'Thông báo của người khác']);

        // Người khác không được phép đánh dấu đã đọc thông báo của employer
        $this->actingAs($otherEmployer)
            ->postJson(route('notifications.read', $notif1))
            ->assertForbidden();

        // Chủ sở hữu bấm "Đã biết" / dấu X -> đánh dấu đã đọc
        $this->actingAs($employer)
            ->postJson(route('notifications.read', $notif1))
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('unread_count', 1);

        $this->assertTrue((bool) $notif1->fresh()->is_read);
        $this->assertFalse((bool) $notif2->fresh()->is_read);

        // Đánh dấu đã biết tất cả
        $this->actingAs($employer)
            ->postJson(route('notifications.read-all'))
            ->assertOk()
            ->assertJsonPath('unread_count', 0);

        $this->assertTrue((bool) $notif2->fresh()->is_read);
    }

    public function test_job_options_config_and_views_include_18_categories_34_new_provinces_and_7_levels(): void
    {
        $categories = config('job_options.categories');
        $locations = config('job_options.locations');
        $jobLevels = config('job_options.job_levels');

        $this->assertCount(18, $categories);
        $this->assertContains('Công nghệ thông tin', $categories);
        $this->assertContains('Lao động phổ thông & Dịch vụ khác', $categories);

        // 34 tỉnh/thành phố mới + Toàn quốc + Remote = 36 lựa chọn
        $this->assertCount(36, $locations);
        $this->assertContains('Hà Nội', $locations);
        $this->assertContains('TP. Hồ Chí Minh', $locations);
        $this->assertContains('Huế', $locations);
        $this->assertContains('Cà Mau', $locations);
        $this->assertNotContains('Bình Dương', $locations); // Đã sáp nhập vào TP. Hồ Chí Minh
        $this->assertNotContains('Hải Dương', $locations); // Đã sáp nhập vào Hải Phòng

        $this->assertSame(
            ['Intern', 'Fresher', 'Junior', 'Middle', 'Senior', 'Leader', 'Manager'],
            array_keys($jobLevels)
        );

        // Kiểm tra hiển thị trên trang tìm kiếm /jobs (kể cả khi DB chưa có tin nào)
        $this->get(route('jobs.index'))
            ->assertOk()
            ->assertSee('Công nghệ thông tin')
            ->assertSee('Lao động phổ thông &amp; Dịch vụ khác', false)
            ->assertSee('Huế')
            ->assertSee('Đắk Lắk')
            ->assertSee('Intern')
            ->assertSee('Manager');

        // Kiểm tra hiển thị trên form đăng tin của Nhà tuyển dụng
        [$employer] = $this->createEmployerWithCompany('form-emp@example.com');
        $this->actingAs($employer)
            ->get(route('employer.jobs.create'))
            ->assertOk()
            ->assertSee('Nông, Lâm, Ngư nghiệp &amp; Công nghệ thực phẩm', false)
            ->assertSee('Quảng Trị')
            ->assertSee('Thực tập sinh (Intern)')
            ->assertSee('Quản lý (Manager)');
    }

    public function test_rejected_job_is_view_only_and_cannot_be_edited_or_resubmitted(): void
    {
        [$employer, $company] = $this->createEmployerWithCompany('rejected-emp@example.com');
        $rejectedJob = $this->createPendingJob($company, 'Tin bị từ chối chỉ xem');
        $rejectedJob->status = 'rejected';
        $rejectedJob->save();

        // Danh sách tin không còn nút Sửa & Gửi duyệt cho tin bị từ chối
        $this->actingAs($employer)
            ->get(route('employer.jobs.index'))
            ->assertOk()
            ->assertSee('Tin bị từ chối chỉ xem')
            ->assertSee(route('employer.jobs.preview', $rejectedJob))
            ->assertDontSee(route('employer.jobs.edit', $rejectedJob))
            ->assertDontSee(route('employer.jobs.submit', $rejectedJob));

        // Trang xem trước vẫn xem được nhưng không còn nút Chỉnh sửa & Gửi duyệt ngay
        $this->actingAs($employer)
            ->get(route('employer.jobs.preview', $rejectedJob))
            ->assertOk()
            ->assertSee('Tin bị từ chối chỉ xem')
            ->assertDontSee(route('employer.jobs.edit', $rejectedJob))
            ->assertDontSee(route('employer.jobs.submit', $rejectedJob));

        // Truy cập trực tiếp edit / update / submit đều bị chặn ở backend
        $this->actingAs($employer)
            ->get(route('employer.jobs.edit', $rejectedJob))
            ->assertRedirect(route('employer.jobs.index'))
            ->assertSessionHas('error');

        $this->actingAs($employer)
            ->put(route('employer.jobs.update', $rejectedJob), [
                'title' => 'Cố tình sửa tin bị từ chối',
                'category' => 'Công nghệ thông tin',
                'location' => 'Hà Nội',
                'quantity' => 1,
                'deadline' => now()->addDays(10)->toDateString(),
                'currency' => 'VND',
                'description' => 'Mô tả công việc dài hơn hai mươi ký tự để thử gửi lại.',
            ])
            ->assertRedirect(route('employer.jobs.index'))
            ->assertSessionHas('error');

        $this->actingAs($employer)
            ->patch(route('employer.jobs.submit', $rejectedJob))
            ->assertRedirect(route('employer.jobs.index'))
            ->assertSessionHas('error');

        $this->assertSame('rejected', $rejectedJob->fresh()->status);
        $this->assertSame('Tin bị từ chối chỉ xem', $rejectedJob->fresh()->title);
    }

    public function test_admin_moderation_message_is_shown_at_bottom_of_preview_only_for_employer_owner(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'account_status' => 'active']);
        $candidate = User::factory()->create(['role' => 'candidate', 'account_status' => 'active']);
        [$employer, $company] = $this->createEmployerWithCompany('msg-owner@example.com');
        [$otherEmployer] = $this->createEmployerWithCompany('msg-other@example.com');

        $job = $this->createPendingJob($company, 'Tin có phản hồi từ Admin');

        $this->actingAs($admin)
            ->patch(route('admin.moderation.approve', $job), [
                'reason' => 'Ghi chú nội bộ: Tin đạt tiêu chuẩn hiển thị.',
            ])
            ->assertRedirect();

        // Chủ tin (Nhà tuyển dụng) thấy tin nhắn của Admin trong trang xem trước
        $this->actingAs($employer)
            ->get(route('employer.jobs.preview', $job))
            ->assertOk()
            ->assertSee('Tin nhắn từ Quản trị viên')
            ->assertSee('Ghi chú nội bộ: Tin đạt tiêu chuẩn hiển thị.');

        // Ứng viên và nhà tuyển dụng khác không truy cập được trang xem trước
        $this->actingAs($candidate)
            ->get(route('employer.jobs.preview', $job))
            ->assertForbidden();

        $this->actingAs($otherEmployer)
            ->get(route('employer.jobs.preview', $job))
            ->assertForbidden();

        // Trang chi tiết công khai (/jobs/{job}) không hiển thị tin nhắn nội bộ của Admin
        $this->actingAs($candidate)
            ->get(route('jobs.show', $job))
            ->assertOk()
            ->assertDontSee('Ghi chú nội bộ: Tin đạt tiêu chuẩn hiển thị.');
    }
}

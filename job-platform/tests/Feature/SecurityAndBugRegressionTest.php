<?php

namespace Tests\Feature;

use App\Mail\WebNotificationMail;
use App\Models\Company;
use App\Models\CompanyVerification;
use App\Models\Job;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAndBugRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_is_urgent_only_when_deadline_is_within_three_days(): void
    {
        $this->travelTo(now()->startOfDay());

        $this->assertTrue((new Job(['deadline' => today()]))->is_urgent);
        $this->assertTrue((new Job(['deadline' => today()->addDays(3)]))->is_urgent);
        $this->assertFalse((new Job(['deadline' => today()->addDays(4)]))->is_urgent);
        $this->assertFalse((new Job(['deadline' => today()->subDay()]))->is_urgent);
    }

    public function test_approving_job_notifies_its_employer(): void
    {
        Mail::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $employer = User::factory()->create(['role' => 'employer']);
        $company = Company::create([
            'user_id' => $employer->id,
            'company_name' => 'Moderation Notification Co',
        ]);
        $job = Job::create([
            'company_id' => $company->id,
            'title' => 'Job awaiting moderation',
            'category' => 'IT',
            'quantity' => 1,
            'deadline' => now()->addDays(10)->toDateString(),
            'location' => 'Hanoi',
            'description' => 'Job description for moderation notification.',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.moderation.approve', $job))
            ->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $employer->id,
            'title' => 'Tin tuyển dụng đã được duyệt',
        ]);
        Mail::assertSent(WebNotificationMail::class, fn (WebNotificationMail $mail): bool => $mail->hasTo($employer->email)
            && $mail->notification->title === 'Tin tuyển dụng đã được duyệt');
        $this->actingAs($admin)
            ->patch(route('admin.moderation.approve', $job))
            ->assertRedirect();
        $this->assertSame(1, Notification::where('user_id', $employer->id)->count());
        Mail::assertSentCount(1);
    }

    public function test_suspended_or_banned_user_cannot_login_or_keep_access(): void
    {
        $suspendedUser = User::factory()->create([
            'account_status' => 'suspended',
        ]);

        $bannedUser = User::factory()->create([
            'account_status' => 'banned',
        ]);

        $this->post(route('login'), [
            'email' => $suspendedUser->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login'), [
            'email' => $bannedUser->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($bannedUser)
            ->get(route('profile.edit'))
            ->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_candidate_cannot_view_or_apply_to_unapproved_or_expired_job(): void
    {
        Storage::fake('local');

        $employer = User::factory()->create(['role' => 'employer']);
        $company = Company::create([
            'user_id' => $employer->id,
            'company_name' => 'Security Corp',
        ]);

        $draftJob = Job::create([
            'company_id' => $company->id,
            'title' => 'Draft Job',
            'category' => 'IT',
            'quantity' => 1,
            'deadline' => now()->addDays(10)->toDateString(),
            'location' => 'Hanoi',
            'description' => 'Draft job description content',
            'status' => 'draft',
        ]);

        $expiredJob = Job::create([
            'company_id' => $company->id,
            'title' => 'Expired Job',
            'category' => 'IT',
            'quantity' => 1,
            'deadline' => now()->subDay()->toDateString(),
            'location' => 'Hanoi',
            'description' => 'Expired job description content',
            'status' => 'approved',
        ]);

        $candidate = User::factory()->create(['role' => 'candidate']);

        $this->actingAs($candidate)->get(route('jobs.show', $draftJob))->assertNotFound();

        $cvFile = UploadedFile::fake()->create('resume.pdf', 100, 'application/pdf');

        $this->actingAs($candidate)
            ->post(route('jobs.apply', $draftJob), [
                'cv_option' => 'new',
                'new_cv' => $cvFile,
            ])
            ->assertSessionHas('error');

        $this->actingAs($candidate)
            ->post(route('jobs.apply', $expiredJob), [
                'cv_option' => 'new',
                'new_cv' => UploadedFile::fake()->create('resume2.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_jobs_page_renders_single_body_without_duplicate_layout(): void
    {
        $response = $this->get(route('jobs.index'));

        $response->assertOk();
        $this->assertSame(1, substr_count($response->getContent(), '<body'));
        $this->assertSame(1, substr_count($response->getContent(), '<main'));
    }

    public function test_array_query_parameters_do_not_crash_listing_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employer = User::factory()->create(['role' => 'employer']);
        Company::create(['user_id' => $employer->id, 'company_name' => 'Test Co']);

        $this->get('/jobs?keyword[]=php&location[]=Hanoi&sort[]=latest')->assertOk();
        $this->actingAs($admin)->get('/admin/users?search[]=abc&role[]=candidate')->assertOk();
        $this->actingAs($admin)->get('/admin/moderation?search[]=abc&status[]=pending')->assertOk();
        $this->actingAs($employer)->get('/employer/jobs?search[]=abc&status[]=draft')->assertOk();
        $this->actingAs($employer)->get('/employer/applicants?search[]=abc&status[]=pending')->assertOk();
    }

    public function test_salary_formatting_and_filtering_handles_usd_and_overlapping_ranges(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $company = Company::create(['user_id' => $employer->id, 'company_name' => 'Salary Corp']);

        $usdJob = Job::create([
            'company_id' => $company->id,
            'title' => 'USD Remote Engineer',
            'category' => 'IT',
            'quantity' => 1,
            'deadline' => now()->addDays(10)->toDateString(),
            'salary_min' => 1000,
            'salary_max' => 2000,
            'currency' => 'USD',
            'location' => 'Remote',
            'description' => 'Work with international team on core systems.',
            'status' => 'approved',
        ]);

        $wideVndJob = Job::create([
            'company_id' => $company->id,
            'title' => 'Wide Range VND Engineer',
            'category' => 'IT',
            'quantity' => 1,
            'deadline' => now()->addDays(10)->toDateString(),
            'salary_min' => 15000000,
            'salary_max' => 35000000,
            'currency' => 'VND',
            'location' => 'Hanoi',
            'description' => 'Fullstack web developer with wide salary band.',
            'status' => 'approved',
        ]);

        $this->assertSame('1.000 - 2.000 USD', $usdJob->formatted_salary);

        $this->get('/jobs?salary_range=under_10')
            ->assertOk()
            ->assertDontSee('USD Remote Engineer');

        $this->get('/jobs?salary_range=20_30')
            ->assertOk()
            ->assertSee('Wide Range VND Engineer')
            ->assertSee('USD Remote Engineer');
    }

    public function test_user_name_and_email_validation_enforces_database_150_char_limit(): void
    {
        $longString = str_repeat('a', 160);

        $this->post(route('register'), [
            'name' => $longString,
            'email' => str_repeat('b', 145).'@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors(['name', 'email']);
    }

    public function test_remember_token_is_rotated_on_admin_email_update(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employer = User::factory()->create([
            'role' => 'employer',
            'remember_token' => 'old-remember-token',
            'email_verified_at' => null,
        ]);

        $this->actingAs($admin)->patch(route('admin.users.update-email', $employer), [
            'new_email' => 'recovered-employer@example.com',
            'reason' => 'User lost access to previous email inbox.',
        ])->assertSessionHas('success');

        $this->assertNotSame('old-remember-token', $employer->fresh()->remember_token);
    }

    public function test_admin_cannot_moderate_draft_job_and_xss_in_cv_option_is_prevented(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employer = User::factory()->create(['role' => 'employer']);
        $company = Company::create([
            'user_id' => $employer->id,
            'company_name' => 'Moderation Guard Co',
            'website' => 'javascript:alert(1)',
        ]);
        $draftJob = Job::create([
            'company_id' => $company->id,
            'title' => 'Unfinished Draft',
            'category' => 'IT',
            'quantity' => 1,
            'deadline' => now()->addDays(10)->toDateString(),
            'location' => 'Hanoi',
            'description' => 'Draft description content.',
            'status' => 'draft',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.moderation.approve', $draftJob))
            ->assertRedirect(route('admin.moderation.index'))
            ->assertSessionHas('error');

        $this->assertSame('draft', $draftJob->fresh()->status);

        $approvedJob = Job::create([
            'company_id' => $company->id,
            'title' => 'Approved Job',
            'category' => 'IT',
            'quantity' => 1,
            'deadline' => now()->addDays(10)->toDateString(),
            'location' => 'Hanoi',
            'description' => 'Approved job description content.',
            'status' => 'approved',
        ]);

        $candidate = User::factory()->create(['role' => 'candidate']);
        $this->actingAs($candidate)
            ->from(route('jobs.show', $approvedJob))
            ->post(route('jobs.apply', $approvedJob), [
                'cv_option' => "'; alert(1); //",
            ])
            ->assertSessionHasErrors('cv_option');

        $page = $this->actingAs($candidate)->get(route('jobs.show', $approvedJob));
        $page->assertOk();
        $page->assertDontSee("'; alert(1); //", false);
        $page->assertDontSee('javascript:alert(1)', false);
    }
}

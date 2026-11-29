<?php

use App\Http\Controllers\CompanyVerificationController;
use App\Http\Controllers\Employer\ApplicantController;
use App\Http\Controllers\Employer\CompanyProfileController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;

Route::get('/', function () {
    return view('landing');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/* ========================================================================= */
/* --- PHẦN PHỤ TRÁCH CỦA ĐOÀN (feature/doan)                                */
/* --- UC1: Search Job & View JD                                             */
/* --- UC2: Apply for Job                                                    */
/* --- UC9: Manage Candidate Profile & CVs                                   */
/* ========================================================================= */

// Tìm kiếm việc làm & Xem chi tiết JD (UC1)
Route::get('/jobs', [\App\Http\Controllers\JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [\App\Http\Controllers\JobController::class, 'show'])->name('jobs.show');

// Nộp đơn ứng tuyển (UC2)
Route::post('/jobs/{job}/apply', [\App\Http\Controllers\ApplicationController::class, 'store'])
    ->middleware(['auth'])
    ->name('jobs.apply');

// Quản lý việc làm đã ứng tuyển (UC2)
Route::get('/my-applications', [\App\Http\Controllers\ApplicationController::class, 'index'])
    ->middleware(['auth'])
    ->name('candidate.applications.index');

// Quản lý Hồ sơ cá nhân ứng viên & CVs (UC9)
Route::middleware(['auth', 'role:candidate'])->prefix('candidate')->name('candidate.')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\CandidateProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [\App\Http\Controllers\CandidateProfileController::class, 'update'])->name('profile.update');

    // Quản lý CVs (Tối đa 5 CV) (UC9)
    Route::get('/cvs', [\App\Http\Controllers\CvController::class, 'index'])->name('cvs.index');
    Route::post('/cvs', [\App\Http\Controllers\CvController::class, 'store'])->name('cvs.store');
    Route::post('/cvs/{cv}/default', [\App\Http\Controllers\CvController::class, 'setDefault'])->name('cvs.default');
    Route::delete('/cvs/{cv}', [\App\Http\Controllers\CvController::class, 'destroy'])->name('cvs.destroy');
    Route::get('/cvs/{cv}/download', [\App\Http\Controllers\CvController::class, 'download'])->name('cvs.download');
    });

// === TÀI: UC7 - Post Jobs (Employer) ===
Route::middleware(['auth','role:employer'])->prefix('employer/jobs')->name('employer.jobs.')->group(function () {
    Route::get('/', [\App\Http\Controllers\EmployerJobController::class, 'index'])->name('index');
    Route::get('/create', [\App\Http\Controllers\EmployerJobController::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\EmployerJobController::class, 'store'])->name('store');
    Route::get('/{job}/edit', [\App\Http\Controllers\EmployerJobController::class, 'edit'])->name('edit');
    Route::put('/{job}', [\App\Http\Controllers\EmployerJobController::class, 'update'])->name('update');
    Route::delete('/{job}', [\App\Http\Controllers\EmployerJobController::class, 'destroy'])->name('destroy');
    Route::get('/{job}/preview', [\App\Http\Controllers\EmployerJobController::class, 'preview'])->name('preview');
    Route::patch('/{job}/submit', [\App\Http\Controllers\EmployerJobController::class, 'submit'])->name('submit');
});

// === TÀI: UC8 - Approve Job Posts (Admin) ===
Route::middleware(['auth','role:admin'])->prefix('admin/moderation')->name('admin.moderation.')->group(function () {
    Route::get('/', [\App\Http\Controllers\AdminModerationController::class, 'index'])->name('index');
    Route::get('/{job}', [\App\Http\Controllers\AdminModerationController::class, 'show'])->name('show');
    Route::patch('/{job}/approve', [\App\Http\Controllers\AdminModerationController::class, 'approve'])->name('approve');
    Route::patch('/{job}/reject', [\App\Http\Controllers\AdminModerationController::class, 'reject'])->name('reject');
    Route::patch('/{job}/request-revision', [\App\Http\Controllers\AdminModerationController::class, 'requestRevision'])->name('request-revision');
    Route::patch('/{job}/ban', [\App\Http\Controllers\AdminModerationController::class, 'ban'])->name('ban');
});
// === END TÀI ===
Route::middleware(['auth', 'role:employer'])->prefix('employer')->name('employer.')->group(function () {
    Route::get('/company', [CompanyProfileController::class, 'edit'])->name('company.edit');
    Route::put('/company', [CompanyProfileController::class, 'update'])->name('company.update');
    Route::get('/company/verification', [CompanyVerificationController::class, 'create'])->name('verification.create');
    Route::post('/company/verification', [CompanyVerificationController::class, 'submit'])->name('verification.submit');

    Route::get('/applicants', [ApplicantController::class, 'index'])->name('applicants.index');
    Route::get('/applicants/{application}', [ApplicantController::class, 'show'])->name('applicants.show');
    Route::patch('/applicants/{application}/status', [ApplicantController::class, 'updateStatus'])->name('applicants.status');
    Route::get('/applicants/{application}/cv', [ApplicantController::class, 'downloadCv'])->name('applicants.cv');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/verifications', [CompanyVerificationController::class, 'adminIndex'])->name('verifications.index');
    Route::get('/verifications/{verification}', [CompanyVerificationController::class, 'adminShow'])->name('verifications.show');
    Route::get('/verifications/{verification}/document', [CompanyVerificationController::class, 'downloadDocument'])->name('verifications.document');
    Route::patch('/verifications/{verification}/approve', [CompanyVerificationController::class, 'approve'])->name('verifications.approve');
    Route::patch('/verifications/{verification}/reject', [CompanyVerificationController::class, 'reject'])->name('verifications.reject');
});
// ==========================================
// ROUTES DÀNH CHO ADMIN (Thành viên: Nguyên)
// Quản lý người dùng (UC6) & Dashboard thống kê
// ==========================================

Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

    // A1. Moderate Account (Warn, Suspend, Ban, Reactivate)
    Route::post('/users/{user}/moderate', [UserController::class, 'moderate'])->name('users.moderate');

    // A2. Assist Account Recovery: Send Password Reset Link
    Route::post('/users/{user}/password-reset-link', [UserController::class, 'sendPasswordResetLink'])->name('users.password-reset-link');

    // A3. Assist Account Recovery: Manual Verification
    Route::post('/users/{user}/manual-verify', [UserController::class, 'manualVerify'])->name('users.manual-verify');

    // A4. Assist Account Recovery: Update Login Email
    Route::patch('/users/{user}/update-email', [UserController::class, 'updateLoginEmail'])->name('users.update-email');
});

require __DIR__.'/auth.php';

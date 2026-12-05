<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Job;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Màn hình tổng quan thống kê hệ thống (Admin Dashboard).
     */
    public function index(): View
    {
        $userStats = User::selectRaw(
            'COUNT(*) as total_users, '
            ."SUM(CASE WHEN role = 'candidate' THEN 1 ELSE 0 END) as total_candidates, "
            ."SUM(CASE WHEN role = 'employer' THEN 1 ELSE 0 END) as total_employers"
        )->first();

        $today = now()->toDateString();
        $jobStats = Job::selectRaw(
            'COUNT(*) as total_jobs, '
            ."SUM(CASE WHEN status = 'approved' AND deadline >= ? THEN 1 ELSE 0 END) as active_jobs, "
            ."SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_jobs",
            [$today]
        )->first();

        $companyStats = Company::selectRaw(
            'COUNT(*) as total_companies, '
            ."SUM(CASE WHEN verification_status = 'pending' THEN 1 ELSE 0 END) as pending_companies"
        )->first();

        $metrics = [
            'total_candidates' => (int) ($userStats->total_candidates ?? 0),
            'total_employers' => (int) ($userStats->total_employers ?? 0),
            'active_jobs' => (int) ($jobStats->active_jobs ?? 0),
            'pending_jobs' => (int) ($jobStats->pending_jobs ?? 0),
            'total_applications' => Application::count(),
            'total_users' => (int) ($userStats->total_users ?? 0),
            'total_companies' => (int) ($companyStats->total_companies ?? 0),
            'pending_companies' => (int) ($companyStats->pending_companies ?? 0),
            'total_jobs' => (int) ($jobStats->total_jobs ?? 0),
        ];

        $startDate = now()->subMonths(5)->startOfMonth();

        // Truy vấn 1 lần cho tăng trưởng người dùng 6 tháng gần nhất
        $recentUsers = User::where('created_at', '>=', $startDate)
            ->whereIn('role', ['candidate', 'employer'])
            ->get(['role', 'created_at']);

        // Truy vấn 1 lần cho xu hướng tin tuyển dụng 6 tháng gần nhất
        $recentJobs = Job::where('created_at', '>=', $startDate)
            ->get(['created_at']);

        $usersByMonth = $recentUsers->groupBy(fn (User $user): string => $user->created_at->format('Y-m'));
        $jobsByMonth = $recentJobs->groupBy(fn (Job $job): string => $job->created_at->format('Y-m'));

        $months = [];
        $candidateGrowth = [];
        $employerGrowth = [];
        $jobTrends = [];

        for ($i = 5; $i >= 0; $i--) {
            $targetDate = now()->subMonths($i);
            $monthKey = $targetDate->format('Y-m');
            $months[] = 'Tháng '.$targetDate->format('m/Y');

            $monthUsers = $usersByMonth->get($monthKey, collect());
            $candidateGrowth[] = $monthUsers->where('role', 'candidate')->count();
            $employerGrowth[] = $monthUsers->where('role', 'employer')->count();
            $jobTrends[] = $jobsByMonth->get($monthKey, collect())->count();
        }

        $categoryData = Job::select('category', DB::raw('COUNT(*) as count'))
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->groupBy('category')
            ->orderByDesc('count')
            ->get();

        $chartData = [
            'months' => $months,
            'candidate_growth' => $candidateGrowth,
            'employer_growth' => $employerGrowth,
            'job_trends' => $jobTrends,
            'category_labels' => $categoryData->pluck('category')->all(),
            'category_counts' => $categoryData->pluck('count')->map(fn ($count): int => (int) $count)->all(),
        ];

        $recentAuditLogs = AuditLog::with('admin')->latest('id')->take(6)->get();
        $latestUsers = User::latest('id')->take(5)->get();

        return view('admin.dashboard', compact('metrics', 'chartData', 'recentAuditLogs', 'latestUsers'));
    }
}

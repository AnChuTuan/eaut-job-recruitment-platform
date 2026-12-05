<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class JobController extends Controller
{
    /**
     * UC1: Search Job - Danh sách việc làm, tìm kiếm, lọc, phân trang.
     */
    public function index(Request $request): View
    {
        $query = Job::with('company')->active();

        $keywordRaw = $this->scalarInput($request, 'keyword');
        $locationRaw = $this->scalarInput($request, 'location');
        $categoryRaw = $this->scalarInput($request, 'category');
        $jobLevelRaw = $this->scalarInput($request, 'job_level');
        $employmentTypeRaw = $this->scalarInput($request, 'employment_type');
        $salaryRangeRaw = $this->scalarInput($request, 'salary_range');
        $sort = $this->scalarInput($request, 'sort', 'latest');

        $hasFilters = $keywordRaw !== ''
            || $locationRaw !== ''
            || $categoryRaw !== ''
            || $jobLevelRaw !== ''
            || $employmentTypeRaw !== ''
            || $salaryRangeRaw !== '';

        // 1. Tìm theo từ khóa (Tiêu đề, Kỹ năng, Tên công ty, Mô tả)
        if ($keywordRaw !== '') {
            $keyword = $this->escapeLike($keywordRaw);
            $query->where(function ($q) use ($keyword): void {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('skills', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhereHas('company', function ($compQ) use ($keyword): void {
                        $compQ->where('company_name', 'like', "%{$keyword}%");
                    });
            });
        }

        // 2. Lọc theo Địa điểm
        if ($locationRaw !== '') {
            $location = $this->escapeLike($locationRaw);
            $query->where('location', 'like', "%{$location}%");
        }

        // 3. Lọc theo Ngành nghề / Danh mục
        if ($categoryRaw !== '') {
            $query->where('category', $categoryRaw);
        }

        // 4. Lọc theo Cấp bậc
        if ($jobLevelRaw !== '') {
            $query->where('job_level', $jobLevelRaw);
        }

        // 5. Lọc theo Hình thức làm việc
        if ($employmentTypeRaw !== '') {
            $query->where('employment_type', $employmentTypeRaw);
        }

        // 6. Lọc theo Mức lương (quy đổi tham chiếu 1 USD = 25.000 VND)
        if ($salaryRangeRaw !== '') {
            $usdRate = 25000;
            switch ($salaryRangeRaw) {
                case 'under_10':
                    $this->applySalaryUpperFilter($query, 10000000, $usdRate);
                    break;
                case '10_20':
                    $this->applySalaryOverlapFilter($query, 10000000, 20000000, $usdRate);
                    break;
                case '20_30':
                    $this->applySalaryOverlapFilter($query, 20000000, 30000000, $usdRate);
                    break;
                case 'over_30':
                    $this->applySalaryLowerFilter($query, 30000000, $usdRate);
                    break;
                case 'negotiable':
                    $query->where(function ($q): void {
                        $q->whereNull('salary_min')->orWhere('salary_min', '<=', 0);
                    })->where(function ($q): void {
                        $q->whereNull('salary_max')->orWhere('salary_max', '<=', 0);
                    });
                    break;
            }
        }

        // 7. Sắp xếp (Sorting)
        switch ($sort) {
            case 'salary_desc':
                $query->orderByRaw("CASE WHEN currency = 'USD' THEN COALESCE(salary_max, salary_min, 0) * 25000 ELSE COALESCE(salary_max, salary_min, 0) END DESC");
                break;
            case 'deadline':
                $query->orderBy('deadline', 'asc');
                break;
            case 'latest':
            default:
                $query->latest('id');
                break;
        }

        $jobs = $query->paginate(9)->withQueryString();

        // Gộp danh mục chuẩn (18 ngành nghề, 34 tỉnh/thành phố mới) với dữ liệu thực tế trong DB
        $filterMeta = Job::active()
            ->select(['category', 'location'])
            ->distinct()
            ->get();

        $categories = collect(config('job_options.categories', []))
            ->merge($filterMeta->pluck('category')->filter())
            ->unique()
            ->values();
        $locations = collect(config('job_options.locations', []))
            ->merge($filterMeta->pluck('location')->filter())
            ->unique()
            ->values();
        $employmentTypes = array_keys(config('job_options.employment_types', []));
        $jobLevels = array_keys(config('job_options.job_levels', []));

        $totalActiveJobs = $hasFilters ? Job::active()->count() : $jobs->total();

        return view('jobs.index', compact(
            'jobs',
            'categories',
            'locations',
            'employmentTypes',
            'jobLevels',
            'totalActiveJobs'
        ));
    }

    /**
     * UC1: Xem chi tiết công việc (Job Description - JD).
     */
    public function show(Job $job): View
    {
        $job->load('company');

        $user = Auth::user();
        $isAdmin = $user?->isAdmin() ?? false;
        $isOwner = $user && $user->isEmployer() && $job->company && (int) $job->company->user_id === (int) $user->id;

        // Chỉ hiển thị tin đã duyệt cho khách/ứng viên; cho phép Admin và chủ tin xem trước
        abort_unless($job->status === 'approved' || $isAdmin || $isOwner, 404);

        $hasApplied = false;
        $userApplication = null;
        $userCvs = collect();

        if ($user && $user->isCandidate()) {
            $userApplication = Application::where('job_id', $job->id)
                ->where('candidate_id', $user->id)
                ->first();

            $hasApplied = $userApplication !== null;

            $profile = $user->candidateProfile()->with('cvs')->first();
            if ($profile) {
                $userCvs = $profile->cvs;
            }
        }

        $relatedJobs = Job::with('company')
            ->active()
            ->where('id', '!=', $job->id)
            ->where(function ($q) use ($job): void {
                $q->where('category', $job->category)
                    ->orWhere('company_id', $job->company_id);
            })
            ->take(4)
            ->get();

        return view('jobs.show', compact(
            'job',
            'hasApplied',
            'userApplication',
            'userCvs',
            'relatedJobs'
        ));
    }

    private function escapeLike(string $value): string
    {
        return addcslashes($value, '%_\\');
    }

    private function scalarInput(Request $request, string $key, string $default = ''): string
    {
        $value = $request->input($key);
        if (! is_scalar($value)) {
            return $default;
        }

        $trimmed = trim((string) $value);

        return $trimmed !== '' ? $trimmed : $default;
    }

    private function applySalaryUpperFilter($query, int $maxVnd, int $usdRate): void
    {
        $maxUsd = $maxVnd / $usdRate;
        $query->where(function ($q) use ($maxVnd, $maxUsd): void {
            $q->where(function ($vnd) use ($maxVnd): void {
                $vnd->where('currency', '!=', 'USD')
                    ->where(function ($sub) use ($maxVnd): void {
                        $sub->where(function ($s) use ($maxVnd): void {
                            $s->where('salary_max', '>', 0)->where('salary_max', '<=', $maxVnd);
                        })->orWhere(function ($s) use ($maxVnd): void {
                            $s->where(fn ($n) => $n->whereNull('salary_max')->orWhere('salary_max', '<=', 0))
                                ->where('salary_min', '>', 0)
                                ->where('salary_min', '<', $maxVnd);
                        });
                    });
            })->orWhere(function ($usd) use ($maxUsd): void {
                $usd->where('currency', 'USD')
                    ->where(function ($sub) use ($maxUsd): void {
                        $sub->where(function ($s) use ($maxUsd): void {
                            $s->where('salary_max', '>', 0)->where('salary_max', '<=', $maxUsd);
                        })->orWhere(function ($s) use ($maxUsd): void {
                            $s->where(fn ($n) => $n->whereNull('salary_max')->orWhere('salary_max', '<=', 0))
                                ->where('salary_min', '>', 0)
                                ->where('salary_min', '<', $maxUsd);
                        });
                    });
            });
        });
    }

    private function applySalaryOverlapFilter($query, int $minVnd, int $maxVnd, int $usdRate): void
    {
        $minUsd = $minVnd / $usdRate;
        $maxUsd = $maxVnd / $usdRate;
        $query->where(function ($q) use ($minVnd, $maxVnd, $minUsd, $maxUsd): void {
            $q->where(function ($vnd) use ($minVnd, $maxVnd): void {
                $vnd->where('currency', '!=', 'USD')
                    ->where(fn ($has) => $has->where('salary_min', '>', 0)->orWhere('salary_max', '>', 0))
                    ->where(fn ($low) => $low->whereNull('salary_min')->orWhere('salary_min', '<=', $maxVnd))
                    ->where(fn ($high) => $high->whereNull('salary_max')->orWhere('salary_max', '>=', $minVnd));
            })->orWhere(function ($usd) use ($minUsd, $maxUsd): void {
                $usd->where('currency', 'USD')
                    ->where(fn ($has) => $has->where('salary_min', '>', 0)->orWhere('salary_max', '>', 0))
                    ->where(fn ($low) => $low->whereNull('salary_min')->orWhere('salary_min', '<=', $maxUsd))
                    ->where(fn ($high) => $high->whereNull('salary_max')->orWhere('salary_max', '>=', $minUsd));
            });
        });
    }

    private function applySalaryLowerFilter($query, int $minVnd, int $usdRate): void
    {
        $minUsd = $minVnd / $usdRate;
        $query->where(function ($q) use ($minVnd, $minUsd): void {
            $q->where(function ($vnd) use ($minVnd): void {
                $vnd->where('currency', '!=', 'USD')
                    ->where(fn ($s) => $s->where('salary_min', '>=', $minVnd)->orWhere('salary_max', '>=', $minVnd));
            })->orWhere(function ($usd) use ($minUsd): void {
                $usd->where('currency', 'USD')
                    ->where(fn ($s) => $s->where('salary_min', '>=', $minUsd)->orWhere('salary_max', '>=', $minUsd));
            });
        });
    }
}

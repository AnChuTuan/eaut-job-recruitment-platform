@extends('layouts.app')

@section('content')
@php
    $scalarParam = fn (string $key, string $default = ''): string => is_scalar(request()->input($key))
        ? trim((string) request()->input($key))
        : $default;

    $qKeyword = $scalarParam('keyword');
    $qLocation = $scalarParam('location');
    $qCategory = $scalarParam('category');
    $qJobLevel = $scalarParam('job_level');
    $qEmploymentType = $scalarParam('employment_type');
    $qSalaryRange = $scalarParam('salary_range');
    $qSort = $scalarParam('sort', 'latest');

    $previewJobs = $jobs->getCollection()->map(function ($job) {
        return [
            'id' => $job->id,
            'title' => $job->title,
            'company_name' => $job->company->company_name ?? 'Doanh nghiệp tuyển dụng',
            'verified' => ($job->company && $job->company->verification_status === 'verified'),
            'logo' => $job->company->logo_full_url ?? null,
            'initial' => mb_strtoupper(mb_substr($job->company->company_name ?? 'C', 0, 1, 'UTF-8'), 'UTF-8'),
            'location' => $job->location,
            'salary' => $job->formatted_salary,
            'category' => $job->category,
            'job_level' => $job->job_level,
            'employment_type' => $job->employment_type,
            'quantity' => $job->quantity,
            'deadline' => $job->deadline ? $job->deadline->format('d/m/Y') : 'Không giới hạn',
            'description' => \Illuminate\Support\Str::limit(strip_tags((string) $job->description), 320),
            'skills' => array_values(array_filter(array_map('trim', explode(',', (string) $job->skills)))),
            'url' => route('jobs.show', $job),
        ];
    })->values();
@endphp

<div class="hyperos-container py-6 space-y-6"
     x-data="{
        mobileFiltersOpen: false,
        jobs: @js($previewJobs),
        selectedId: {{ $previewJobs->first()['id'] ?? 'null' }},
        get selectedJob() {
            return this.jobs.find(j => j.id === this.selectedId) || this.jobs[0] || null;
        }
     }">

    <!-- Hero Search Banner (Pastel Blue Glass Surface) -->
    <section class="glass-banner p-6 sm:p-8 lg:p-10">
        <div class="text-center max-w-3xl mx-auto mb-7">
            <span class="hyper-tag hyper-tag-primary mb-3">
                <span class="w-2 h-2 rounded-full bg-[#2A81CB]"></span>
                CVMOI • Việc làm nổi bật
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-[#142B47] tracking-tight leading-tight">
                Tìm Kiếm Việc Làm Phù Hợp Với <span class="text-[#2A81CB]">CVMOI</span>
            </h1>
            <p class="mt-2.5 text-xs sm:text-base text-[#142B47]/75 font-medium">
                Kết nối trực tiếp sinh viên và ứng viên tài năng với hơn <span class="font-extrabold text-[#2A81CB]">{{ $totalActiveJobs }}</span> cơ hội việc làm hấp dẫn.
            </p>
        </div>

        <!-- Main Search Form (Pill-shaped on Desktop, Vertical Stack on Mobile) -->
        <form action="{{ route('jobs.index') }}" method="GET" class="hyper-search-pill p-3 sm:p-3.5 max-w-5xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5 items-center">
                <!-- Keyword Input -->
                <div class="md:col-span-5 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#2A81CB]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text"
                           name="keyword"
                           value="{{ $qKeyword }}"
                           placeholder="Vị trí tuyển dụng, kỹ năng, công ty..."
                           class="hyper-input !pl-10 xl:!rounded-full">
                </div>

                <!-- Location Filter -->
                <div class="md:col-span-3 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#2A81CB]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <select name="location" class="hyper-select !pl-10 xl:!rounded-full">
                        <option value="">Tất cả địa điểm</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc }}" {{ $qLocation === $loc ? 'selected' : '' }}>
                                {{ $loc }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Category Filter -->
                <div class="md:col-span-2 relative">
                    <select name="category" class="hyper-select xl:!rounded-full">
                        <option value="">Tất cả ngành nghề</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ $qCategory === $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Search Action Button (Primary Blue #2A81CB) -->
                <div class="md:col-span-2">
                    <button type="submit" class="btn-hyper-primary w-full text-xs sm:text-sm whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span>Tìm kiếm ngay</span>
                    </button>
                </div>
            </div>
        </form>

        <!-- Quick One-Click Filters (Easy for everyone) -->
        <div class="max-w-5xl mx-auto mt-4 flex flex-wrap items-center justify-center gap-2 text-xs">
            <span class="font-bold text-[#142B47]/75">Lọc nhanh:</span>
            <a href="{{ route('jobs.index') }}"
               class="px-3.5 py-1.5 rounded-full font-semibold border transition {{ !request()->anyFilled(['keyword', 'location', 'category', 'job_level', 'employment_type', 'salary_range']) ? 'bg-[#2A81CB] text-white border-transparent shadow-sm' : 'bg-white/80 text-[#142B47] border-white hover:bg-[#EAF2FA]' }}">
                Tất cả việc làm
            </a>
            <a href="{{ route('jobs.index', array_merge(request()->except('page'), ['salary_range' => '10_20'])) }}"
               class="px-3.5 py-1.5 rounded-full font-semibold border transition {{ request('salary_range') === '10_20' ? 'bg-[#2A81CB] text-white border-transparent shadow-sm' : 'bg-white/80 text-[#142B47] border-white hover:bg-[#EAF2FA]' }}">
                Lương 10 - 20 triệu
            </a>
            <a href="{{ route('jobs.index', array_merge(request()->except('page'), ['salary_range' => 'over_30'])) }}"
               class="px-3.5 py-1.5 rounded-full font-semibold border transition {{ request('salary_range') === 'over_30' ? 'bg-[#2A81CB] text-white border-transparent shadow-sm' : 'bg-white/80 text-[#142B47] border-white hover:bg-[#EAF2FA]' }}">
                Lương trên 30 triệu
            </a>
            <a href="{{ route('jobs.index', array_merge(request()->except('page'), ['job_level' => 'Intern'])) }}"
               class="px-3.5 py-1.5 rounded-full font-semibold border transition {{ request('job_level') === 'Intern' ? 'bg-[#2A81CB] text-white border-transparent shadow-sm' : 'bg-white/80 text-[#142B47] border-white hover:bg-[#EAF2FA]' }}">
                Thực tập sinh
            </a>
            <a href="{{ route('jobs.index', array_merge(request()->except('page'), ['employment_type' => 'Remote'])) }}"
               class="px-3.5 py-1.5 rounded-full font-semibold border transition {{ request('employment_type') === 'Remote' ? 'bg-[#2A81CB] text-white border-transparent shadow-sm' : 'bg-white/80 text-[#142B47] border-white hover:bg-[#EAF2FA]' }}">
                Làm từ xa (Remote)
            </a>
        </div>
    </section>

    @php
        $activeFilterLabels = [
            'keyword' => 'Từ khóa',
            'location' => 'Địa điểm',
            'category' => 'Ngành nghề',
            'job_level' => 'Cấp bậc',
            'employment_type' => 'Hình thức',
            'salary_range' => 'Mức lương',
        ];
        $salaryMap = [
            'under_10' => 'Dưới 10 triệu',
            '10_20' => '10 - 20 triệu',
            '20_30' => '20 - 30 triệu',
            'over_30' => 'Trên 30 triệu',
            'negotiable' => 'Thỏa thuận',
        ];
        $activeFilterCount = collect(array_keys($activeFilterLabels))->filter(fn ($k) => $scalarParam($k) !== '')->count();
    @endphp

    <!-- Mobile Filter Toggle Button -->
    <div class="flex items-center justify-between lg:hidden gap-3">
        <button @click="mobileFiltersOpen = !mobileFiltersOpen" type="button" class="btn-hyper-secondary text-xs w-full sm:w-auto">
            <svg class="w-4 h-4 text-[#2A81CB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
            </svg>
            <span x-text="mobileFiltersOpen ? 'Ẩn bộ lọc nâng cao' : 'Bộ lọc tìm kiếm{{ $activeFilterCount > 0 ? ' ('.$activeFilterCount.')' : '' }}'"></span>
        </button>
    </div>

    <!-- Main Job Listings Section (Filter + Master-Detail Bento Grid) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Sidebar: Filters -->
        <aside class="lg:col-span-3 space-y-5" :class="mobileFiltersOpen ? 'block' : 'hidden lg:block'">
            <div class="glass-card p-6">
                <div class="flex items-center justify-between pb-4 border-b border-white/70 mb-5">
                    <h3 class="font-extrabold text-sm text-[#142B47] flex items-center gap-2 uppercase tracking-wider">
                        <svg class="w-4 h-4 text-[#2A81CB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Bộ lọc tìm kiếm
                    </h3>
                    @if(request()->anyFilled(['keyword', 'location', 'category', 'job_level', 'employment_type', 'salary_range', 'sort']))
                        <a href="{{ route('jobs.index') }}" class="text-xs text-[#2A81CB] hover:underline font-bold">
                            Xóa lọc
                        </a>
                    @endif
                </div>

                <form action="{{ route('jobs.index') }}" method="GET" id="filterForm" class="space-y-5">
                    @if($qKeyword !== '') <input type="hidden" name="keyword" value="{{ $qKeyword }}"> @endif
                    @if($qLocation !== '') <input type="hidden" name="location" value="{{ $qLocation }}"> @endif
                    @if($qCategory !== '') <input type="hidden" name="category" value="{{ $qCategory }}"> @endif

                    <!-- Filter 1: Cấp bậc (Job Level) -->
                    <div>
                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-3">Cấp bậc</h4>
                        <div class="space-y-2">
                            <label class="flex items-center gap-2.5 text-xs font-medium text-[#142B47] cursor-pointer hover:text-[#2A81CB] py-1">
                                <input type="radio" name="job_level" value="" {{ $qJobLevel === '' ? 'checked' : '' }} onchange="this.form.submit()" class="text-[#2A81CB] focus:ring-[#2A81CB]">
                                <span>Tất cả cấp bậc</span>
                            </label>
                            @foreach($jobLevels as $level)
                                <label class="flex items-center gap-2.5 text-xs font-medium text-[#142B47] cursor-pointer hover:text-[#2A81CB] py-1">
                                    <input type="radio" name="job_level" value="{{ $level }}" {{ $qJobLevel === $level ? 'checked' : '' }} onchange="this.form.submit()" class="text-[#2A81CB] focus:ring-[#2A81CB]">
                                    <span>{{ $level }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Filter 2: Hình thức làm việc (Employment Type) -->
                    <div class="pt-4 border-t border-white/70">
                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-3">Hình thức làm việc</h4>
                        <div class="space-y-2">
                            <label class="flex items-center gap-2.5 text-xs font-medium text-[#142B47] cursor-pointer hover:text-[#2A81CB] py-1">
                                <input type="radio" name="employment_type" value="" {{ $qEmploymentType === '' ? 'checked' : '' }} onchange="this.form.submit()" class="text-[#2A81CB] focus:ring-[#2A81CB]">
                                <span>Tất cả hình thức</span>
                            </label>
                            @foreach($employmentTypes as $type)
                                <label class="flex items-center gap-2.5 text-xs font-medium text-[#142B47] cursor-pointer hover:text-[#2A81CB] py-1">
                                    <input type="radio" name="employment_type" value="{{ $type }}" {{ $qEmploymentType === $type ? 'checked' : '' }} onchange="this.form.submit()" class="text-[#2A81CB] focus:ring-[#2A81CB]">
                                    <span>{{ $type }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Filter 3: Mức lương (Salary Range) -->
                    <div class="pt-4 border-t border-white/70">
                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-3">Mức lương</h4>
                        <div class="space-y-2">
                            @php
                                $salaryOptions = [
                                    '' => 'Tất cả mức lương',
                                    'under_10' => 'Dưới 10 triệu',
                                    '10_20' => '10 - 20 triệu',
                                    '20_30' => '20 - 30 triệu',
                                    'over_30' => 'Trên 30 triệu',
                                    'negotiable' => 'Thỏa thuận',
                                ];
                            @endphp
                            @foreach($salaryOptions as $key => $label)
                                <label class="flex items-center gap-2.5 text-xs font-medium text-[#142B47] cursor-pointer hover:text-[#2A81CB] py-1">
                                    <input type="radio" name="salary_range" value="{{ $key }}" {{ $qSalaryRange === $key ? 'checked' : '' }} onchange="this.form.submit()" class="text-[#2A81CB] focus:ring-[#2A81CB]">
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </form>
            </div>
        </aside>

        <!-- Right Content: Top Controls + Master-Detail Job Grid -->
        <div class="lg:col-span-9 space-y-5">

            <!-- Top Controls: Result count, Active Filter Chips & Sort -->
            <div class="glass-card p-4 sm:px-6 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-extrabold text-[#142B47]">
                            Tìm thấy <span class="text-[#2A81CB]">{{ $jobs->total() }}</span> việc làm phù hợp
                        </h2>
                        <p class="text-xs text-[#142B47]/70 mt-0.5 hidden xl:block">
                            Nhấn vào từng thẻ việc làm để xem nhanh mô tả ở bên phải, hoặc bấm <strong>Ứng tuyển ngay</strong>.
                        </p>
                    </div>

                    <!-- Sort select -->
                    <div class="flex items-center gap-2.5 text-xs">
                        <label for="sort-select" class="text-[#142B47]/80 font-semibold shrink-0">Sắp xếp:</label>
                        <form action="{{ route('jobs.index') }}" method="GET" class="inline">
                            @foreach(request()->except('sort') as $k => $v)
                                @if(is_scalar($k) && is_scalar($v) && (string) $v !== '')
                                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                                @endif
                            @endforeach
                            <select id="sort-select" name="sort" onchange="this.form.submit()" class="hyper-select !py-2 !min-h-[40px] !text-xs !rounded-full">
                                <option value="latest" {{ $qSort === 'latest' ? 'selected' : '' }}>Mới nhất</option>
                                <option value="salary_desc" {{ $qSort === 'salary_desc' ? 'selected' : '' }}>Lương cao nhất</option>
                                <option value="deadline" {{ $qSort === 'deadline' ? 'selected' : '' }}>Sắp hết hạn</option>
                            </select>
                        </form>
                    </div>
                </div>

                @if($activeFilterCount > 0)
                    <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-white/60 text-xs">
                        <span class="font-bold text-[#142B47]/70">Đang lọc:</span>
                        @foreach($activeFilterLabels as $param => $label)
                            @php $val = $scalarParam($param); @endphp
                            @if($val !== '')
                                @php
                                    $displayVal = $param === 'salary_range' ? ($salaryMap[$val] ?? $val) : $val;
                                @endphp
                                <a href="{{ route('jobs.index', request()->except([$param, 'page'])) }}"
                                   title="Bỏ lọc {{ $label }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EAF2FA] text-[#142B47] font-semibold border border-[#2A81CB]/25 hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200 transition">
                                    <span>{{ $label }}: <strong>{{ $displayVal }}</strong></span>
                                    <span aria-hidden="true">✕</span>
                                </a>
                            @endif
                        @endforeach
                        <a href="{{ route('jobs.index') }}" class="text-[#2A81CB] font-bold hover:underline ml-1">Xóa tất cả</a>
                    </div>
                @endif
            </div>

            @if($jobs->isEmpty())
                <div class="glass-card p-12 text-center">
                    <div class="w-16 h-16 bg-[#EAF2FA] text-[#2A81CB] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-extrabold text-[#142B47] mb-2">Không tìm thấy việc làm nào phù hợp</h3>
                    <p class="text-xs text-[#142B47]/70 max-w-md mx-auto mb-6">
                        Hãy thử tìm kiếm với các từ khóa ngắn hơn, hoặc bỏ bớt các tiêu chí lọc địa điểm, mức lương, cấp bậc.
                    </p>
                    <a href="{{ route('jobs.index') }}" class="btn-hyper-primary text-xs">
                        Xóa toàn bộ bộ lọc
                    </a>
                </div>
            @else
                <!-- Master-Detail on Desktop (>= 1200px), 2-Col Bento on Tablet (768-1199px), 1-Col on Mobile -->
                <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

                    <!-- Master List: 1 col mobile, 2 cols tablet, 1 col master list on xl -->
                    <div class="xl:col-span-7 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-1 gap-4">
                        @foreach($jobs as $job)
                            <article @click="selectedId = {{ $job->id }}"
                                     :class="selectedId === {{ $job->id }} ? 'xl:ring-2 xl:ring-[#2A81CB]/40' : ''"
                                     class="glass-card glass-card-interactive p-5 cursor-pointer group">
                                <div class="flex flex-col sm:flex-row items-start justify-between gap-4">
                                    <!-- Left: Logo & Job Details -->
                                    <div class="flex items-start gap-3.5 flex-1 min-w-0">
                                        <div class="w-14 h-14 rounded-[16px] bg-[#EAF2FA] text-[#2A81CB] font-extrabold text-lg flex items-center justify-center shrink-0 border border-white shadow-sm overflow-hidden">
                                            @if($job->company && $job->company->logo_full_url)
                                                <img src="{{ $job->company->logo_full_url }}" alt="{{ $job->company->company_name }}" class="w-full h-full object-cover">
                                            @else
                                                {{ mb_strtoupper(mb_substr($job->company->company_name ?? 'C', 0, 1, 'UTF-8'), 'UTF-8') }}
                                            @endif
                                        </div>

                                        <div class="space-y-1.5 min-w-0 flex-1">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <a href="{{ route('jobs.show', $job) }}" class="text-base font-extrabold text-[#142B47] group-hover:text-[#2A81CB] transition line-clamp-1">
                                                    {{ $job->title }}
                                                </a>

                                                @if($job->deadline && $job->deadline->diffInDays(now()) <= 3 && $job->deadline->isFuture())
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-200">
                                                        Gấp
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="flex items-center gap-2 text-xs text-[#142B47]/75 flex-wrap">
                                                <span class="font-semibold text-[#142B47]">{{ $job->company->company_name ?? 'Doanh nghiệp tuyển dụng' }}</span>
                                                @if($job->company && $job->company->verification_status === 'verified')
                                                    <svg class="w-4 h-4 text-[#2A81CB]" fill="currentColor" viewBox="0 0 20 20" title="Doanh nghiệp đã xác thực">
                                                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                    </svg>
                                                @endif
                                                <span>•</span>
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5 text-[#2A81CB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                                                    {{ $job->location }}
                                                </span>
                                            </div>

                                            <!-- Tags: Accent Blue #E1EEFA & #E6F0FA -->
                                            <div class="flex items-center gap-2 pt-1 flex-wrap">
                                                <span class="hyper-tag hyper-tag-primary">
                                                    {{ $job->formatted_salary }}
                                                </span>
                                                @if($job->category)
                                                    <span class="hyper-tag text-[11px]">{{ $job->category }}</span>
                                                @endif
                                                @if($job->job_level)
                                                    <span class="hyper-tag text-[11px]">{{ $job->job_level }}</span>
                                                @endif
                                                @if($job->employment_type)
                                                    <span class="hyper-tag text-[11px]">{{ $job->employment_type }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right: Deadline & Action -->
                                    <div class="flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto gap-3 shrink-0 pt-3 sm:pt-0 border-t sm:border-t-0 border-white/60">
                                        <div class="text-left sm:text-right">
                                            <span class="block text-[11px] text-[#142B47]/55 font-medium">Hạn nộp</span>
                                            <span class="block text-xs font-bold text-[#142B47]">
                                                {{ $job->deadline ? $job->deadline->format('d/m/Y') : 'Không giới hạn' }}
                                            </span>
                                        </div>

                                        <a href="{{ route('jobs.show', $job) }}"
                                           @click.stop
                                           class="btn-hyper-secondary text-xs !min-h-[40px] !py-2 !px-4">
                                            Ứng tuyển ngay
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- Detail Quick-Preview Panel (Desktop >= 1200px Master-Detail) -->
                    <div class="hidden xl:block xl:col-span-5 sticky top-6">
                        <template x-if="selectedJob">
                            <div class="glass-surface-strong rounded-[24px] p-6 space-y-5 animate-hyperos-in">
                                <div class="flex items-start gap-4">
                                    <div class="w-14 h-14 rounded-[16px] bg-[#EAF2FA] text-[#2A81CB] font-extrabold text-xl flex items-center justify-center shrink-0 border border-white shadow-sm overflow-hidden">
                                        <template x-if="selectedJob.logo">
                                            <img :src="selectedJob.logo" :alt="selectedJob.company_name" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="!selectedJob.logo">
                                            <span x-text="selectedJob.initial"></span>
                                        </template>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <span class="hyper-tag hyper-tag-primary text-[11px] mb-1.5">Xem nhanh chi tiết</span>
                                        <h3 class="text-lg font-extrabold text-[#142B47] leading-snug" x-text="selectedJob.title"></h3>
                                        <p class="text-xs font-semibold text-[#2A81CB] mt-1" x-text="selectedJob.company_name"></p>
                                    </div>
                                </div>

                                <div class="glass-inner p-4 grid grid-cols-2 gap-3 text-xs">
                                    <div>
                                        <span class="block text-[#142B47]/55 font-medium">Mức lương</span>
                                        <span class="font-bold text-[#2A81CB]" x-text="selectedJob.salary"></span>
                                    </div>
                                    <div>
                                        <span class="block text-[#142B47]/55 font-medium">Địa điểm</span>
                                        <span class="font-bold text-[#142B47]" x-text="selectedJob.location"></span>
                                    </div>
                                    <div>
                                        <span class="block text-[#142B47]/55 font-medium">Cấp bậc</span>
                                        <span class="font-bold text-[#142B47]" x-text="selectedJob.job_level || 'Mọi cấp bậc'"></span>
                                    </div>
                                    <div>
                                        <span class="block text-[#142B47]/55 font-medium">Hạn nộp</span>
                                        <span class="font-bold text-[#142B47]" x-text="selectedJob.deadline"></span>
                                    </div>
                                </div>

                                <div>
                                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-2">Tóm tắt công việc</h4>
                                    <p class="text-xs text-[#142B47]/80 leading-relaxed" x-text="selectedJob.description"></p>
                                </div>

                                <template x-if="selectedJob.skills && selectedJob.skills.length > 0">
                                    <div>
                                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-2">Kỹ năng yêu cầu</h4>
                                        <div class="flex flex-wrap gap-1.5">
                                            <template x-for="skill in selectedJob.skills.slice(0, 6)" :key="skill">
                                                <span class="hyper-tag text-[11px]" x-text="skill"></span>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <div class="pt-3 border-t border-white/60 flex items-center gap-3">
                                    <a :href="selectedJob.url" class="btn-hyper-primary w-full text-xs">
                                        Xem đầy đủ & Ứng tuyển
                                    </a>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            @endif

            <!-- Pagination -->
            <div class="mt-6">
                {{ $jobs->links() }}
            </div>

        </div>
    </div>
</div>
@endsection

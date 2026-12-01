@extends('layouts.app')

@section('content')
@php
    $hasApplyErrors = $errors->hasAny(['cv_option', 'cv_id', 'new_cv', 'cover_letter']);
    $rawCvOption = old('cv_option');
    $defaultCvOption = in_array($rawCvOption, ['saved', 'new'], true)
        ? $rawCvOption
        : ($userCvs->count() > 0 ? 'saved' : 'new');
@endphp
<div class="hyperos-container py-6 space-y-6"
     x-data="{ showApplyModal: @js($hasApplyErrors), cvOption: @js($defaultCvOption), copiedLink: false }"
     @keydown.escape.window="showApplyModal = false">

    <!-- Breadcrumb & Quick Share -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <nav class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#142B47]/75" aria-label="Đường dẫn">
            <a href="{{ route('jobs.index') }}" class="hover:text-[#2A81CB] transition">Việc làm</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('jobs.index', ['category' => $job->category]) }}" class="hover:text-[#2A81CB] transition">{{ $job->category }}</a>
            <span aria-hidden="true">/</span>
            <span class="text-[#142B47] font-bold truncate max-w-[200px] sm:max-w-xs">{{ $job->title }}</span>
        </nav>

        <button type="button"
                @click="navigator.clipboard?.writeText(window.location.href); copiedLink = true; setTimeout(() => copiedLink = false, 2000)"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/80 hover:bg-[#EAF2FA] text-xs font-bold text-[#142B47] border border-white transition">
            <svg class="w-4 h-4 text-[#2A81CB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
            </svg>
            <span x-text="copiedLink ? 'Đã sao chép link!' : 'Chia sẻ việc làm'"></span>
        </button>
    </div>

    <!-- Top Job Header Card -->
    <section class="glass-banner p-6 sm:p-8">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">

            <div class="flex items-start sm:items-center gap-5 flex-1">
                <!-- Company Logo -->
                <div class="w-20 h-20 rounded-[20px] bg-white/85 text-[#2A81CB] font-extrabold text-2xl flex items-center justify-center shrink-0 border border-white overflow-hidden shadow-sm">
                    @if($job->company && $job->company->logo_full_url)
                        <img src="{{ $job->company->logo_full_url }}" alt="{{ $job->company->company_name }}" class="w-full h-full object-cover">
                    @else
                        {{ mb_strtoupper(mb_substr($job->company->company_name ?? 'C', 0, 1, 'UTF-8'), 'UTF-8') }}
                    @endif
                </div>

                <!-- Job Info -->
                <div class="space-y-2">
                    <h1 class="text-xl sm:text-3xl font-extrabold text-[#142B47]">
                        {{ $job->title }}
                    </h1>

                    <div class="flex items-center gap-2 flex-wrap text-sm text-[#142B47]/80">
                        <span class="font-bold text-[#142B47]">{{ $job->company->company_name ?? 'Doanh nghiệp tuyển dụng' }}</span>
                        @if($job->company && $job->company->verification_status === 'verified')
                            <span class="hyper-tag hyper-tag-primary text-xs">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                Đã xác thực
                            </span>
                        @endif
                        <span>•</span>
                        <span class="flex items-center gap-1 font-medium">
                            <svg class="w-4 h-4 text-[#2A81CB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                            {{ $job->location }}
                        </span>
                    </div>

                    <!-- Tags -->
                    <div class="flex items-center gap-2 pt-1 flex-wrap">
                        <span class="hyper-tag hyper-tag-primary text-xs font-extrabold">
                            {{ $job->formatted_salary }}
                        </span>
                        <span class="hyper-tag">{{ $job->job_level ?? 'Mọi cấp bậc' }}</span>
                        <span class="hyper-tag">{{ $job->employment_type ?? 'Toàn thời gian' }}</span>
                        <span class="hyper-tag">Hạn nộp: {{ $job->deadline ? $job->deadline->format('d/m/Y') : 'Không giới hạn' }}</span>
                    </div>
                </div>
            </div>

            <!-- Apply CTA Button -->
            <div class="w-full md:w-auto shrink-0 pt-2 md:pt-0">
                @if($hasApplied)
                    <div class="glass-inner p-4 border-emerald-200 bg-emerald-50/85 text-emerald-900 text-center md:text-right">
                        <div class="flex items-center gap-2 justify-center md:justify-end font-bold text-sm">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Đã ứng tuyển</span>
                        </div>
                        <p class="text-xs text-emerald-800 mt-1">
                            Nộp ngày {{ $userApplication->created_at->format('d/m/Y') }} • Trạng thái: <strong class="uppercase">{{ $userApplication->status }}</strong>
                        </p>
                    </div>
                @else
                    @auth
                        @if(Auth::user()->isCandidate())
                            <button @click="showApplyModal = true" class="btn-hyper-primary w-full md:w-auto px-8">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                                <span>Ứng tuyển ngay</span>
                            </button>
                        @else
                            <div class="glass-inner p-3 text-xs font-semibold text-amber-900 bg-amber-50/80 border-amber-200">
                                Bạn đang đăng nhập bằng tài khoản Nhà tuyển dụng/Admin.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-hyper-primary w-full md:w-auto px-8">
                            Đăng nhập để ứng tuyển
                        </a>
                    @endauth
                @endif
            </div>

        </div>
    </section>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left: Job Details Content -->
        <div class="lg:col-span-8 space-y-6">

            <!-- Section 1: Job Description -->
            <div class="glass-card p-6 sm:p-8">
                <h3 class="text-lg font-extrabold text-[#142B47] mb-4 pb-3 border-b border-white/70 flex items-center gap-2.5">
                    <span class="w-2 h-6 bg-[#2A81CB] rounded-full inline-block"></span>
                    Mô tả công việc
                </h3>
                <div class="text-sm text-[#142B47]/85 leading-relaxed whitespace-pre-line font-medium">
                    {{ $job->description }}
                </div>
            </div>

            <!-- Section 2: Requirements -->
            @if($job->requirements)
                <div class="glass-card p-6 sm:p-8">
                    <h3 class="text-lg font-extrabold text-[#142B47] mb-4 pb-3 border-b border-white/70 flex items-center gap-2.5">
                        <span class="w-2 h-6 bg-[#2A81CB] rounded-full inline-block"></span>
                        Yêu cầu ứng viên
                    </h3>
                    <div class="text-sm text-[#142B47]/85 leading-relaxed whitespace-pre-line font-medium">
                        {{ $job->requirements }}
                    </div>
                </div>
            @endif

            <!-- Section 3: Benefits -->
            @if($job->benefits)
                <div class="glass-card p-6 sm:p-8">
                    <h3 class="text-lg font-extrabold text-[#142B47] mb-4 pb-3 border-b border-white/70 flex items-center gap-2.5">
                        <span class="w-2 h-6 bg-[#2A81CB] rounded-full inline-block"></span>
                        Quyền lợi được hưởng
                    </h3>
                    <div class="text-sm text-[#142B47]/85 leading-relaxed whitespace-pre-line font-medium">
                        {{ $job->benefits }}
                    </div>
                </div>
            @endif

            <!-- Section 4: Required Skills -->
            @if($job->skills)
                <div class="glass-card p-6 sm:p-8">
                    <h3 class="text-lg font-extrabold text-[#142B47] mb-4 pb-3 border-b border-white/70 flex items-center gap-2.5">
                        <span class="w-2 h-6 bg-[#2A81CB] rounded-full inline-block"></span>
                        Kỹ năng yêu cầu
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', $job->skills) as $skill)
                            @if(trim($skill))
                                <span class="hyper-tag hyper-tag-primary">
                                    {{ trim($skill) }}
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Bottom CTA Banner -->
            @if(!$hasApplied && Auth::check() && Auth::user()->isCandidate())
                <div class="glass-banner p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <h4 class="font-extrabold text-[#142B47] text-base">Bạn quan tâm đến cơ hội này?</h4>
                        <p class="text-xs text-[#142B47]/70 mt-1">Đừng bỏ lỡ! Hãy nộp hồ sơ {{ $job->deadline ? 'ngay trước ngày ' . $job->deadline->format('d/m/Y') : 'ngay hôm nay' }}.</p>
                    </div>
                    <button @click="showApplyModal = true" class="btn-hyper-primary text-xs shrink-0">
                        Nộp đơn ứng tuyển ngay
                    </button>
                </div>
            @endif

        </div>

        <!-- Right: Overview & Company Sidebar -->
        <aside class="lg:col-span-4 space-y-6">

            <!-- Job Overview Card -->
            <div class="glass-card p-6 space-y-4">
                <h4 class="font-extrabold text-[#142B47] text-xs uppercase tracking-wider pb-3 border-b border-white/70">
                    Thông tin chung
                </h4>

                <div class="space-y-3.5 text-xs">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-[12px] bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <span class="block text-[#142B47]/55 font-medium">Mức lương</span>
                            <span class="font-extrabold text-sm text-[#2A81CB]">{{ $job->formatted_salary }}</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-[12px] bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                        </div>
                        <div>
                            <span class="block text-[#142B47]/55 font-medium">Địa điểm</span>
                            <span class="font-bold text-[#142B47]">{{ $job->location }}</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-[12px] bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        </div>
                        <div>
                            <span class="block text-[#142B47]/55 font-medium">Cấp bậc</span>
                            <span class="font-bold text-[#142B47]">{{ $job->job_level ?? 'Mọi cấp bậc' }}</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-[12px] bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <span class="block text-[#142B47]/55 font-medium">Hình thức làm việc</span>
                            <span class="font-bold text-[#142B47]">{{ $job->employment_type ?? 'Toàn thời gian' }}</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-[12px] bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </div>
                        <div>
                            <span class="block text-[#142B47]/55 font-medium">Số lượng tuyển dụng</span>
                            <span class="font-bold text-[#142B47]">{{ $job->quantity }} người</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Company Overview Card -->
            @if($job->company)
                <div class="glass-card p-6 space-y-4">
                    <h4 class="font-extrabold text-[#142B47] text-xs uppercase tracking-wider pb-3 border-b border-white/70">
                        Về công ty
                    </h4>

                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-[14px] bg-[#EAF2FA] text-[#2A81CB] font-bold text-base flex items-center justify-center shrink-0 border border-white overflow-hidden">
                            @if($job->company && $job->company->logo_full_url)
                                <img src="{{ $job->company->logo_full_url }}" alt="{{ $job->company->company_name }}" class="w-full h-full object-cover">
                            @else
                                {{ mb_strtoupper(mb_substr($job->company->company_name, 0, 1, 'UTF-8'), 'UTF-8') }}
                            @endif
                        </div>
                        <div>
                            <h5 class="font-bold text-sm text-[#142B47]">{{ $job->company->company_name }}</h5>
                            <span class="text-xs text-[#142B47]/65">{{ $job->company->industry ?? 'Doanh nghiệp' }}</span>
                        </div>
                    </div>

                    @if($job->company->description)
                        <p class="text-xs text-[#142B47]/75 leading-relaxed line-clamp-4">
                            {{ $job->company->description }}
                        </p>
                    @endif

                    <div class="space-y-2 text-xs text-[#142B47]/80 pt-2 border-t border-white/70">
                        @if($job->company->company_size)
                            <div class="flex items-center gap-2">
                                <span class="text-[#142B47]/55">Quy mô:</span>
                                <span class="font-bold text-[#142B47]">{{ $job->company->company_size }}</span>
                            </div>
                        @endif
                        @if($job->company->address)
                            <div class="flex items-center gap-2">
                                <span class="text-[#142B47]/55">Trụ sở:</span>
                                <span class="font-bold text-[#142B47]">{{ $job->company->address }}</span>
                            </div>
                        @endif
                        @if($job->company->website && (str_starts_with($job->company->website, 'http://') || str_starts_with($job->company->website, 'https://')))
                            <div class="flex items-center gap-2">
                                <span class="text-[#142B47]/55">Website:</span>
                                <a href="{{ $job->company->website }}" target="_blank" rel="noopener noreferrer" class="font-bold text-[#2A81CB] hover:underline truncate">
                                    {{ $job->company->website }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Related Jobs -->
            @if($relatedJobs->isNotEmpty())
                <div class="glass-card p-6 space-y-4">
                    <h4 class="font-extrabold text-[#142B47] text-xs uppercase tracking-wider pb-3 border-b border-white/70">
                        Việc làm liên quan
                    </h4>

                    <div class="space-y-3">
                        @foreach($relatedJobs as $rJob)
                            <a href="{{ route('jobs.show', $rJob) }}" class="block glass-inner p-3.5 hover:bg-[#E6F0FA] transition group">
                                <h6 class="font-bold text-xs text-[#142B47] group-hover:text-[#2A81CB] transition line-clamp-1">
                                    {{ $rJob->title }}
                                </h6>
                                <p class="text-[11px] text-[#142B47]/65 mt-0.5 line-clamp-1">{{ $rJob->company->company_name ?? '' }}</p>
                                <div class="flex items-center justify-between text-[11px] mt-2">
                                    <span class="font-bold text-[#2A81CB]">{{ $rJob->formatted_salary }}</span>
                                    <span class="text-[#142B47]/55">{{ $rJob->location }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </aside>

    </div>

    <!-- UC2: Application Modal (HyperOS Floating Glass Dialog) -->
    <div x-show="showApplyModal"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto hyperos-modal-backdrop flex items-center justify-center p-4">

        <div class="glass-surface-strong rounded-[24px] w-full max-w-xl overflow-hidden transform transition-all animate-hyperos-in"
             @click.outside="showApplyModal = false">

            <!-- Modal Header -->
            <div class="px-6 py-5 bg-[#EAF2FA]/85 border-b border-white/70 flex items-center justify-between">
                <div>
                    <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-[#2A81CB] mb-0.5">Bước 1: Chọn CV • Bước 2: Gửi hồ sơ</span>
                    <h3 class="text-base sm:text-lg font-extrabold text-[#142B47]">Nộp đơn ứng tuyển</h3>
                    <p class="text-xs text-[#142B47]/75 mt-0.5">{{ $job->title }} • {{ $job->company->company_name ?? '' }}</p>
                </div>
                <button @click="showApplyModal = false" type="button" class="w-9 h-9 rounded-full bg-white/80 text-[#142B47] hover:text-[#2A81CB] flex items-center justify-center transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Modal Form (All names, IDs, inputs preserved) -->
            <form action="{{ route('jobs.apply', $job) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                @csrf

                <!-- Candidate Contact Summary -->
                @auth
                    <div class="glass-inner p-4 text-xs space-y-1">
                        <span class="block font-extrabold text-[#142B47]/65 uppercase tracking-wider text-[10px]">Thông tin ứng viên:</span>
                        <div class="grid grid-cols-2 gap-2 text-[#142B47] pt-1">
                            <div><strong>Họ tên:</strong> {{ Auth::user()->name }}</div>
                            <div><strong>Email:</strong> {{ Auth::user()->email }}</div>
                            <div class="col-span-2"><strong>Số điện thoại:</strong> {{ Auth::user()->phone ?? 'Chưa cập nhật' }}</div>
                        </div>
                    </div>
                @endauth

                <!-- CV Selection Options -->
                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-2">
                        Chọn CV ứng tuyển <span class="text-rose-500">*</span>
                    </label>

                    @if($userCvs->isNotEmpty())
                        <div class="grid grid-cols-2 gap-3 mb-3">
                            <label class="p-3 border rounded-[16px] flex items-center gap-2 cursor-pointer transition text-xs font-bold"
                                   :class="cvOption === 'saved' ? 'border-[#2A81CB] bg-[#EAF2FA] text-[#2A81CB]' : 'border-white bg-white/60 text-[#142B47]'">
                                <input type="radio" name="cv_option" value="saved" x-model="cvOption" class="text-[#2A81CB] focus:ring-[#2A81CB]">
                                <span>CV đã lưu ({{ $userCvs->count() }})</span>
                            </label>

                            <label class="p-3 border rounded-[16px] flex items-center gap-2 cursor-pointer transition text-xs font-bold"
                                   :class="cvOption === 'new' ? 'border-[#2A81CB] bg-[#EAF2FA] text-[#2A81CB]' : 'border-white bg-white/60 text-[#142B47]'">
                                <input type="radio" name="cv_option" value="new" x-model="cvOption" class="text-[#2A81CB] focus:ring-[#2A81CB]">
                                <span>Tải lên CV mới</span>
                            </label>
                        </div>
                    @else
                        <input type="hidden" name="cv_option" value="new">
                    @endif

                    <!-- Option A: Select from saved CVs -->
                    @if($userCvs->isNotEmpty())
                        <div x-show="cvOption === 'saved'" class="space-y-2">
                            @foreach($userCvs as $cv)
                                <label class="p-3 border border-white rounded-[16px] bg-white/70 flex items-center justify-between cursor-pointer hover:bg-[#E6F0FA] transition text-xs">
                                    <div class="flex items-center gap-2.5">
                                        <input type="radio" name="cv_id" value="{{ $cv->id }}" {{ old('cv_id') ? (string) old('cv_id') === (string) $cv->id ? 'checked' : '' : ($cv->is_default ? 'checked' : '') }} class="text-[#2A81CB] focus:ring-[#2A81CB]">
                                        <span class="font-bold text-[#142B47]">{{ $cv->cv_title }}</span>
                                        @if($cv->is_default)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] bg-[#2A81CB] text-white font-bold">Mặc định</span>
                                        @endif
                                    </div>
                                    <span class="text-[#142B47]/55 text-[11px]">{{ $cv->formatted_file_size }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endif

                    <!-- Option B: Upload new CV file -->
                    <div x-show="cvOption === 'new'" class="space-y-2">
                        <div class="border-2 border-dashed border-[#2A81CB]/35 hover:border-[#2A81CB] rounded-[16px] p-6 text-center transition bg-[#F7FAFC]/80">
                            <svg class="w-8 h-8 mx-auto text-[#2A81CB] mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <label class="cursor-pointer">
                                <span class="text-xs font-bold text-[#2A81CB] hover:underline">Nhấn để chọn file CV</span>
                                <span class="text-xs text-[#142B47]/65"> hoặc kéo thả vào đây</span>
                                <input type="file" name="new_cv" accept=".pdf,.doc,.docx" class="hidden" onchange="document.getElementById('fileNamePreview').innerText = this.files[0] ? this.files[0].name : ''">
                            </label>
                            <p class="text-[11px] text-[#142B47]/55 mt-1">Định dạng hỗ trợ: PDF, DOC, DOCX (Dung lượng tối đa 5MB)</p>
                            <p id="fileNamePreview" class="text-xs font-bold text-[#2A81CB] mt-2"></p>
                        </div>
                    </div>
                </div>

                <!-- Cover Letter -->
                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                        Thư giới thiệu / Lời nhắn cho nhà tuyển dụng
                    </label>
                    <textarea name="cover_letter"
                              rows="4"
                              placeholder="Trình bày ngắn gọn về lý do ứng tuyển, điểm mạnh nổi bật hoặc lời chào gửi đến nhà tuyển dụng..."
                              class="hyper-textarea">{{ old('cover_letter') }}</textarea>
                </div>

                <!-- Duplicate Warning Notice -->
                <div class="p-3 bg-amber-50/90 rounded-[16px] border border-amber-200 text-[11px] text-amber-900 flex items-start gap-2 font-medium">
                    <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    <span>Lưu ý: Mỗi ứng viên chỉ được nộp đơn 01 lần cho mỗi vị trí tuyển dụng. Vui lòng kiểm tra kỹ CV trước khi bấm gửi.</span>
                </div>

                <!-- Modal Actions -->
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-white/70">
                    <button type="button" @click="showApplyModal = false" class="btn-hyper-ghost text-xs">
                        Hủy bỏ
                    </button>
                    <button type="submit" class="btn-hyper-primary text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        <span>Xác nhận nộp hồ sơ</span>
                    </button>
                </div>

            </form>

        </div>
    </div>

    <!-- Sticky Mobile Quick Apply Bar (so users never need to scroll back up on phone) -->
    @if(!$hasApplied)
        <div class="md:hidden fixed left-4 right-4 bottom-24 z-30">
            <div class="glass-surface-strong rounded-full px-4 py-2.5 flex items-center justify-between gap-3 shadow-lg">
                <div class="min-w-0">
                    <p class="text-xs font-extrabold text-[#2A81CB] truncate">{{ $job->formatted_salary }}</p>
                    <p class="text-[11px] font-semibold text-[#142B47]/75 truncate">{{ $job->title }}</p>
                </div>
                @auth
                    @if(Auth::user()->isCandidate())
                        <button @click="showApplyModal = true" type="button" class="btn-hyper-primary text-xs !min-h-[40px] !py-2 !px-4 shrink-0">
                            Ứng tuyển ngay
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-hyper-primary text-xs !min-h-[40px] !py-2 !px-4 shrink-0">
                        Đăng nhập ứng tuyển
                    </a>
                @endauth
            </div>
        </div>
    @endif

</div>
@endsection

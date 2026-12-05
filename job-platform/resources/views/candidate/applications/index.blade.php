@extends('layouts.app')

@section('content')
<div class="hyperos-container py-6 space-y-6" x-data="{ statusFilter: 'all' }">

    <!-- Page Header -->
    <div class="glass-banner p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="hyper-tag hyper-tag-primary mb-2">Theo dõi hồ sơ</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#142B47]">Việc Làm Đã Ứng Tuyển</h1>
            <p class="text-xs sm:text-sm text-[#142B47]/70 mt-1">
                Theo dõi tiến độ và phản hồi từ các nhà tuyển dụng cho các vị trí bạn đã nộp hồ sơ.
            </p>
        </div>

        <a href="{{ route('jobs.index') }}" class="btn-hyper-primary text-xs w-fit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            <span>Tìm thêm việc làm</span>
        </a>
    </div>

    <!-- Status Filters Bar -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 text-xs font-bold">
        @php
            $filterButtons = [
                'all' => 'Tất cả đơn (' . $applications->total() . ')',
                'pending' => 'Chờ xét duyệt',
                'reviewing' => 'Đang xem xét',
                'shortlisted' => 'Phù hợp',
                'hired' => 'Đã trúng tuyển',
                'rejected' => 'Đã từ chối',
            ];
        @endphp
        @foreach($filterButtons as $val => $label)
            <button @click="statusFilter = '{{ $val }}'"
                    :class="statusFilter === '{{ $val }}' ? 'bg-[#2A81CB] text-white shadow-md border-transparent' : 'bg-white/75 text-[#142B47] hover:bg-[#E6F0FA] border-white'"
                    class="px-4 py-2.5 min-h-[42px] rounded-full border transition shrink-0">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <!-- Applications List -->
    <div class="space-y-4">
        @forelse($applications as $app)
            <div x-show="statusFilter === 'all' || statusFilter === '{{ $app->status }}'"
                 class="glass-card glass-card-interactive p-5 sm:p-6 space-y-4">

                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-4 flex-1">
                        <div class="w-14 h-14 rounded-[16px] bg-[#EAF2FA] text-[#2A81CB] font-extrabold text-lg flex items-center justify-center shrink-0 border border-white overflow-hidden">
                            @if($app->job && $app->job->company && $app->job->company->logo_full_url)
                                <img src="{{ $app->job->company->logo_full_url }}" alt="{{ $app->job->company->company_name }}" class="w-full h-full object-cover">
                            @else
                                {{ mb_strtoupper(mb_substr($app->job->company->company_name ?? 'C', 0, 1, 'UTF-8'), 'UTF-8') }}
                            @endif
                        </div>

                        <div class="space-y-1">
                            <h3 class="font-extrabold text-base text-[#142B47] hover:text-[#2A81CB] transition">
                                @if($app->job)
                                    <a href="{{ route('jobs.show', $app->job) }}">{{ $app->job->title }}</a>
                                @else
                                    <span>Tin tuyển dụng không còn tồn tại</span>
                                @endif
                            </h3>

                            <div class="flex items-center gap-2 text-xs text-[#142B47]/75 flex-wrap">
                                <span class="font-bold text-[#142B47]">{{ $app->job?->company?->company_name ?? 'Doanh nghiệp tuyển dụng' }}</span>
                                @if($app->job)
                                    <span>•</span>
                                    <span>{{ $app->job->location }}</span>
                                    <span>•</span>
                                    <span class="text-[#2A81CB] font-bold">{{ $app->job->formatted_salary }}</span>
                                @endif
                            </div>

                            <div class="text-[11px] text-[#142B47]/55 pt-1">
                                Đã nộp vào: {{ $app->created_at->format('d/m/Y H:i') }} ({{ $app->created_at->diffForHumans() }})
                            </div>
                        </div>
                    </div>

                    <div class="flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-white/70">
                        @php
                            $statusConfig = [
                                'pending' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200', 'label' => 'Chờ xét duyệt'],
                                'reviewing' => ['bg' => 'bg-[#E1EEFA]', 'text' => 'text-[#2A81CB]', 'border' => 'border-[#2A81CB]/30', 'label' => 'Đang xem xét'],
                                'shortlisted' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'border' => 'border-purple-200', 'label' => 'Phù hợp hồ sơ'],
                                'hired' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200', 'label' => 'Đã trúng tuyển'],
                                'rejected' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200', 'label' => 'Đã từ chối'],
                            ];
                            $badge = $statusConfig[$app->status] ?? ['bg' => 'bg-gray-50', 'text' => 'text-gray-700', 'border' => 'border-gray-200', 'label' => $app->status];
                        @endphp

                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $badge['bg'] }} {{ $badge['text'] }} {{ $badge['border'] }}">
                            {{ $badge['label'] }}
                        </span>

                        @if($app->job)
                            <a href="{{ route('jobs.show', $app->job) }}" class="text-xs font-bold text-[#2A81CB] hover:underline flex items-center gap-1">
                                <span>Xem lại tin tuyển dụng</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="pt-3 border-t border-white/70 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-[#142B47]/70">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#2A81CB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        <span>CV đã nộp:
                            <a href="{{ route('candidate.applications.cv', $app) }}" class="font-bold text-[#2A81CB] hover:underline">
                                {{ $app->cv->cv_title ?? 'File CV ứng tuyển' }}
                            </a>
                        </span>
                    </div>

                    @if($app->cover_letter)
                        <div class="italic text-[#142B47]/75 line-clamp-1 max-w-md">
                            "{{ $app->cover_letter }}"
                        </div>
                    @endif
                </div>

            </div>
        @empty
            <div class="glass-card p-12 text-center">
                <div class="w-16 h-16 bg-[#EAF2FA] text-[#2A81CB] rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <h3 class="text-base font-extrabold text-[#142B47] mb-2">Bạn chưa ứng tuyển công việc nào</h3>
                <p class="text-xs text-[#142B47]/70 max-w-md mx-auto mb-6">
                    Hãy tìm kiếm và nộp đơn vào những công việc phù hợp với kỹ năng và mục tiêu nghề nghiệp của bạn.
                </p>
                <a href="{{ route('jobs.index') }}" class="btn-hyper-primary text-xs">
                    Khám phá việc làm ngay
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $applications->links() }}
    </div>

</div>
@endsection

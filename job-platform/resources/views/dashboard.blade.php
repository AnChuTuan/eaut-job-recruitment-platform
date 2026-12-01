<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-lg text-[#142B47] leading-tight">
            Bảng điều khiển
        </h2>
    </x-slot>

    @php
        $user = Auth::user();
        $profile = $user->isCandidate() ? $user->candidateProfile()->withCount('cvs')->first() : null;
        $completion = $profile?->completion_score ?? 0;
        $cvCount = $profile?->cvs_count ?? 0;
    @endphp

    <div class="hyperos-container py-6 space-y-6">
        <!-- Welcome Banner -->
        <div class="glass-banner p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="space-y-2">
                <span class="hyper-tag hyper-tag-primary">
                    Xin chào, {{ $user->name }}
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#142B47]">
                    Chào mừng bạn quay lại CVMOI!
                </h1>
                <p class="text-sm text-[#142B47]/80 max-w-2xl">
                    @if($user->isCandidate())
                        Chọn nhanh một tác vụ bên dưới để tìm việc làm, cập nhật hồ sơ hoặc quản lý CV của bạn.
                    @elseif($user->isEmployer())
                        Chọn nhanh một tác vụ bên dưới để đăng tin tuyển dụng, hoàn thiện thông tin công ty hoặc xem hồ sơ ứng viên.
                    @else
                        Truy cập nhanh các công cụ quản trị, kiểm duyệt tin đăng và xác minh doanh nghiệp.
                    @endif
                </p>
            </div>
            <div class="shrink-0">
                @if($user->isCandidate())
                    <a href="{{ route('jobs.index') }}" class="btn-hyper-primary text-sm">Tìm việc làm ngay →</a>
                @elseif($user->isEmployer())
                    <a href="{{ route('employer.jobs.create') }}" class="btn-hyper-primary text-sm">+ Đăng tin tuyển dụng</a>
                @else
                    <a href="{{ route('admin.dashboard') }}" class="btn-hyper-primary text-sm">Mở trang Quản trị →</a>
                @endif
            </div>
        </div>

        <!-- Role-based Quick Action Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @if($user->isCandidate())
                <a href="{{ route('jobs.index') }}" class="glass-card glass-card-interactive p-6 flex flex-col justify-between gap-3">
                    <div class="w-11 h-11 rounded-[14px] bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-base text-[#142B47]">Tìm việc làm</h3>
                        <p class="text-xs text-[#142B47]/75 mt-1">Khám phá hàng loạt vị trí phù hợp với kỹ năng của bạn.</p>
                    </div>
                    <span class="text-xs font-bold text-[#2A81CB]">Xem việc làm →</span>
                </a>

                <a href="{{ route('candidate.profile') }}" class="glass-card glass-card-interactive p-6 flex flex-col justify-between gap-3">
                    <div class="flex items-center justify-between">
                        <div class="w-11 h-11 rounded-[14px] bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <span class="hyper-tag hyper-tag-primary">{{ $completion }}%</span>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-base text-[#142B47]">Hồ sơ cá nhân</h3>
                        <p class="text-xs text-[#142B47]/75 mt-1">Hoàn thiện thông tin giúp nhà tuyển dụng dễ tìm thấy bạn.</p>
                    </div>
                    <span class="text-xs font-bold text-[#2A81CB]">Cập nhật hồ sơ →</span>
                </a>

                <a href="{{ route('candidate.cvs.index') }}" class="glass-card glass-card-interactive p-6 flex flex-col justify-between gap-3">
                    <div class="flex items-center justify-between">
                        <div class="w-11 h-11 rounded-[14px] bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <span class="hyper-tag">{{ $cvCount }}/5 CV</span>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-base text-[#142B47]">Quản lý CV</h3>
                        <p class="text-xs text-[#142B47]/75 mt-1">Tải lên CV PDF/Word và đặt làm CV mặc định khi nộp đơn.</p>
                    </div>
                    <span class="text-xs font-bold text-[#2A81CB]">Mở kho CV →</span>
                </a>

                <a href="{{ route('candidate.applications.index') }}" class="glass-card glass-card-interactive p-6 flex flex-col justify-between gap-3">
                    <div class="w-11 h-11 rounded-[14px] bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-base text-[#142B47]">Việc làm đã nộp</h3>
                        <p class="text-xs text-[#142B47]/75 mt-1">Theo dõi tiến độ xét duyệt và phản hồi từ công ty.</p>
                    </div>
                    <span class="text-xs font-bold text-[#2A81CB]">Xem đơn đã nộp →</span>
                </a>
            @elseif($user->isEmployer())
                <a href="{{ route('employer.jobs.create') }}" class="glass-card glass-card-interactive p-6 flex flex-col justify-between gap-3">
                    <div class="w-11 h-11 rounded-[14px] bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-base text-[#142B47]">Đăng tin mới</h3>
                        <p class="text-xs text-[#142B47]/75 mt-1">Tạo tin tuyển dụng mới chỉ trong vài phút với biểu mẫu rõ ràng.</p>
                    </div>
                    <span class="text-xs font-bold text-[#2A81CB]">Tạo tin ngay →</span>
                </a>

                <a href="{{ route('employer.jobs.index') }}" class="glass-card glass-card-interactive p-6 flex flex-col justify-between gap-3">
                    <div class="w-11 h-11 rounded-[14px] bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-base text-[#142B47]">Quản lý tin tuyển</h3>
                        <p class="text-xs text-[#142B47]/75 mt-1">Xem bản nháp, tin chờ duyệt và tin đang mở tuyển.</p>
                    </div>
                    <span class="text-xs font-bold text-[#2A81CB]">Xem danh sách →</span>
                </a>

                <a href="{{ route('employer.company.edit') }}" class="glass-card glass-card-interactive p-6 flex flex-col justify-between gap-3">
                    <div class="w-11 h-11 rounded-[14px] bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-base text-[#142B47]">Hồ sơ công ty</h3>
                        <p class="text-xs text-[#142B47]/75 mt-1">Cập nhật logo, giới thiệu và xác minh giấy phép kinh doanh.</p>
                    </div>
                    <span class="text-xs font-bold text-[#2A81CB]">Chỉnh sửa →</span>
                </a>

                <a href="{{ route('employer.applicants.index') }}" class="glass-card glass-card-interactive p-6 flex flex-col justify-between gap-3">
                    <div class="w-11 h-11 rounded-[14px] bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-base text-[#142B47]">Quản lý ứng viên</h3>
                        <p class="text-xs text-[#142B47]/75 mt-1">Xem hồ sơ đã nộp, tải CV và cập nhật trạng thái phỏng vấn.</p>
                    </div>
                    <span class="text-xs font-bold text-[#2A81CB]">Xem ứng viên →</span>
                </a>
            @else
                <a href="{{ route('admin.dashboard') }}" class="glass-card glass-card-interactive p-6 flex flex-col justify-between gap-3">
                    <h3 class="font-extrabold text-base text-[#142B47]">Thống kê tổng quan</h3>
                    <p class="text-xs text-[#142B47]/75">Xem biểu đồ tăng trưởng và nhật ký kiểm duyệt.</p>
                    <span class="text-xs font-bold text-[#2A81CB]">Mở Dashboard →</span>
                </a>
                <a href="{{ route('admin.moderation.index') }}" class="glass-card glass-card-interactive p-6 flex flex-col justify-between gap-3">
                    <h3 class="font-extrabold text-base text-[#142B47]">Duyệt tin tuyển dụng</h3>
                    <p class="text-xs text-[#142B47]/75">Kiểm tra và phê duyệt các tin đăng mới từ doanh nghiệp.</p>
                    <span class="text-xs font-bold text-[#2A81CB]">Duyệt tin →</span>
                </a>
                <a href="{{ route('admin.verifications.index') }}" class="glass-card glass-card-interactive p-6 flex flex-col justify-between gap-3">
                    <h3 class="font-extrabold text-base text-[#142B47]">Duyệt xác minh công ty</h3>
                    <p class="text-xs text-[#142B47]/75">Kiểm tra giấy phép kinh doanh của các nhà tuyển dụng.</p>
                    <span class="text-xs font-bold text-[#2A81CB]">Duyệt công ty →</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="glass-card glass-card-interactive p-6 flex flex-col justify-between gap-3">
                    <h3 class="font-extrabold text-base text-[#142B47]">Quản lý người dùng</h3>
                    <p class="text-xs text-[#142B47]/75">Tra cứu, hỗ trợ khôi phục hoặc quản lý tài khoản.</p>
                    <span class="text-xs font-bold text-[#2A81CB]">Xem người dùng →</span>
                </a>
            @endif
        </div>
    </div>
</x-app-layout>

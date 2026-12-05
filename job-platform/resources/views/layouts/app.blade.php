<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' - CVMOI' : 'CVMOI - Nền tảng tuyển dụng & Việc làm chất lượng cao' }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/cvmoi-mark.png') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

        <!-- Google Fonts: Montserrat -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="hyperos-body font-sans antialiased text-[#142B47] selection:bg-[#2A81CB] selection:text-white">
        <a href="#main-content" class="skip-to-content">Chuyển đến nội dung chính</a>
        @php
            $currentUser = Auth::user();
            $candidateProfile = ($currentUser && $currentUser->isCandidate()) ? $currentUser->candidateProfile : null;
            $unreadCount = $currentUser ? $currentUser->unreadNotifications()->count() : 0;
            $recentNotifications = $currentUser ? $currentUser->notifications()->take(5)->get() : collect();
            $initialUnreadPopups = $currentUser
                ? $currentUser->unreadNotifications()->take(10)->get()->map(fn ($item): array => [
                    'id' => $item->id,
                    'title' => $item->title,
                    'message' => $item->message,
                    'created_at_human' => $item->created_at?->diffForHumans() ?? 'Vừa xong',
                ])->values()->all()
                : [];
            $roleLabel = match($currentUser?->role) {
                'candidate' => 'Ứng viên',
                'employer' => 'Nhà tuyển dụng',
                'admin' => 'Quản trị viên',
                default => 'Thành viên',
            };
        @endphp

        <div class="hyperos-shell" x-data="{ mobileDrawerOpen: false, helpModalOpen: false }" @keydown.escape.window="helpModalOpen = false; mobileDrawerOpen = false">

            <!-- =================================================================
                 DESKTOP (>= 1200px: 260px) & TABLET (768-1199px: 84px Rail)
                 GLASS SIDEBAR
                 ================================================================= -->
            <aside class="hyperos-sidebar glass-nav" aria-label="Điều hướng chính">
                <div class="space-y-6 w-full">
                    <!-- Brand -->
                    <a href="{{ url('/') }}" aria-label="CVMOI Trang chủ" class="sidebar-brand-wrap flex flex-col items-start gap-1 px-2 py-1 group">
                        <x-application-logo variant="mark" class="brand-logo-mark w-11 h-11 group-hover:scale-105 transition-transform duration-300" />
                        <x-application-logo class="brand-logo-full h-9 w-auto group-hover:scale-105 transition-transform duration-300" />
                        <span class="sidebar-brand-text block text-[11px] font-semibold text-[#142B47]/70 pl-0.5">Việc làm &amp; Tuyển dụng</span>
                    </a>

                    <!-- Navigation Links -->
                    <nav class="space-y-1.5 flex flex-col items-center lg:items-stretch">
                        <p class="sidebar-section-label px-3 pb-1 text-[11px] font-bold uppercase tracking-widest text-[#142B47]/65">
                            Khám phá
                        </p>

                        <a href="{{ url('/') }}"
                           title="Trang chủ"
                           class="sidebar-nav-link {{ request()->is('/') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span class="sidebar-nav-label">Trang chủ</span>
                        </a>

                        <a href="{{ route('jobs.index') }}"
                           title="Tìm việc làm"
                           class="sidebar-nav-link {{ request()->routeIs('jobs.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <span class="sidebar-nav-label">Tìm việc làm</span>
                        </a>

                        @if($currentUser)
                            @if($currentUser->isCandidate())
                                <p class="sidebar-section-label px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-widest text-[#142B47]/50">
                                    Ứng viên
                                </p>
                                <a href="{{ route('candidate.profile') }}"
                                   title="Hồ sơ cá nhân"
                                   class="sidebar-nav-link {{ request()->routeIs('candidate.profile') ? 'is-active' : '' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span class="sidebar-nav-label">Hồ sơ</span>
                                </a>
                                <a href="{{ route('candidate.cvs.index') }}"
                                   title="Quản lý CV"
                                   class="sidebar-nav-link {{ request()->routeIs('candidate.cvs.*') ? 'is-active' : '' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <span class="sidebar-nav-label">Quản lý CV</span>
                                </a>
                                <a href="{{ route('candidate.applications.index') }}"
                                   title="Việc làm đã nộp"
                                   class="sidebar-nav-link {{ request()->routeIs('candidate.applications.*') ? 'is-active' : '' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <span class="sidebar-nav-label">Đã nộp</span>
                                </a>
                            @elseif($currentUser->isEmployer())
                                <p class="sidebar-section-label px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-widest text-[#142B47]/50">
                                    Nhà tuyển dụng
                                </p>
                                <a href="{{ route('employer.jobs.index') }}"
                                   title="Tin tuyển dụng"
                                   class="sidebar-nav-link {{ request()->routeIs('employer.jobs.*') ? 'is-active' : '' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <span class="sidebar-nav-label">Tin tuyển</span>
                                </a>
                                <a href="{{ route('employer.company.edit') }}"
                                   title="Hồ sơ công ty"
                                   class="sidebar-nav-link {{ request()->routeIs('employer.company.*', 'employer.verification.*') ? 'is-active' : '' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <span class="sidebar-nav-label">Công ty</span>
                                </a>
                                <a href="{{ route('employer.applicants.index') }}"
                                   title="Ứng viên"
                                   class="sidebar-nav-link {{ request()->routeIs('employer.applicants.*') ? 'is-active' : '' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span class="sidebar-nav-label">Ứng viên</span>
                                </a>
                            @elseif($currentUser->isAdmin())
                                <p class="sidebar-section-label px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-widest text-[#142B47]/50">
                                    Quản trị
                                </p>
                                <a href="{{ route('admin.dashboard') }}"
                                   title="Dashboard"
                                   class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 13a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-6z" />
                                    </svg>
                                    <span class="sidebar-nav-label">Dashboard</span>
                                </a>
                                <a href="{{ route('admin.moderation.index') }}"
                                   title="Duyệt tin"
                                   class="sidebar-nav-link {{ request()->routeIs('admin.moderation.*') ? 'is-active' : '' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="sidebar-nav-label">Duyệt tin</span>
                                </a>
                                <a href="{{ route('admin.verifications.index') }}"
                                   title="Duyệt công ty"
                                   class="sidebar-nav-link {{ request()->routeIs('admin.verifications.*') ? 'is-active' : '' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    <span class="sidebar-nav-label">Công ty</span>
                                </a>
                                <a href="{{ route('admin.users.index') }}"
                                   title="Người dùng"
                                   class="sidebar-nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    <span class="sidebar-nav-label">Người dùng</span>
                                </a>
                            @endif

                            <a href="{{ route('profile.edit') }}"
                               title="Tài khoản"
                               class="sidebar-nav-link {{ request()->routeIs('profile.edit') ? 'is-active' : '' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="sidebar-nav-label">Tài khoản</span>
                            </a>
                        @endif
                    </nav>
                </div>

                <!-- Sidebar Bottom User Card -->
                <div class="w-full pt-4">
                    @if($currentUser)
                        <div class="glass-inner sidebar-user-card p-3 space-y-3">
                            <div class="flex items-center gap-2.5">
                                <div class="w-10 h-10 rounded-full bg-[#EAF2FA] text-[#2A81CB] font-bold flex items-center justify-center border-2 border-white shadow-sm shrink-0 overflow-hidden">
                                    @if($candidateProfile && $candidateProfile->avatar_url)
                                        <img src="{{ asset($candidateProfile->avatar_url) }}" alt="{{ $currentUser->name }}" class="w-full h-full object-cover">
                                    @else
                                        {{ mb_strtoupper(mb_substr($currentUser->name, 0, 1, 'UTF-8'), 'UTF-8') }}
                                    @endif
                                </div>
                                <div class="sidebar-user-meta min-w-0 flex-1">
                                    <p class="text-xs font-bold text-[#142B47] truncate">{{ $currentUser->name }}</p>
                                    <p class="text-[11px] font-semibold text-[#2A81CB]">{{ $roleLabel }}</p>
                                </div>
                            </div>

                            @if($currentUser->isCandidate())
                                @php $score = $candidateProfile ? $candidateProfile->completion_score : 0; @endphp
                                <div class="sidebar-user-meta">
                                    <div class="flex justify-between text-[11px] font-semibold mb-1">
                                        <span class="text-[#142B47]/70">Hồ sơ</span>
                                        <span class="text-[#2A81CB]">{{ $score }}%</span>
                                    </div>
                                    <div class="w-full bg-white/80 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-[#2A81CB] h-1.5 rounded-full transition-all duration-500" style="width: {{ $score }}%"></div>
                                    </div>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('logout') }}" class="sidebar-user-meta">
                                @csrf
                                <button type="submit" class="w-full flex items-center justify-center gap-1.5 py-2 px-3 rounded-full bg-white/80 hover:bg-rose-50 text-rose-600 text-xs font-bold border border-white transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <span>Đăng xuất</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="space-y-2 sidebar-user-meta">
                            <a href="{{ route('login') }}" class="btn-hyper-ghost w-full text-xs">
                                Đăng nhập
                            </a>
                            <a href="{{ route('register') }}" class="btn-hyper-secondary w-full text-xs">
                                Đăng ký ngay
                            </a>
                        </div>
                    @endif
                </div>
            </aside>

            <!-- =================================================================
                 MOBILE (< 768px): FLOATING TOP GLASS BAR
                 ================================================================= -->
            <header class="hyperos-mobile-topbar glass-nav md:hidden">
                <a href="{{ url('/') }}" aria-label="CVMOI Trang chủ" class="flex items-center">
                    <x-application-logo class="h-8 w-auto" />
                </a>

                <div class="flex items-center gap-2">
                    <button @click="helpModalOpen = true" type="button" aria-label="Hướng dẫn sử dụng"
                            class="w-10 h-10 rounded-full bg-white/80 text-[#2A81CB] hover:bg-[#EAF2FA] flex items-center justify-center border border-white transition font-bold text-sm">
                        ?
                    </button>
                    @if($currentUser)
                        <!-- Mobile Notification Bell -->
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button @click="open = !open" type="button" aria-label="Thông báo"
                                    class="w-11 h-11 rounded-full bg-[#EAF2FA] text-[#142B47] hover:text-[#2A81CB] flex items-center justify-center relative transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                @if($unreadCount > 0)
                                    <span data-notif-badge class="absolute top-1.5 right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white">
                                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                    </span>
                                @else
                                    <span data-notif-badge class="hidden absolute top-1.5 right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white"></span>
                                @endif
                            </button>

                            <div x-show="open" x-cloak x-transition
                                 class="absolute right-0 mt-2 w-72 glass-surface-strong rounded-[20px] overflow-hidden z-50">
                                <div class="px-4 py-3 bg-[#EAF2FA]/80 border-b border-white/60 flex items-center justify-between">
                                    <h4 class="font-bold text-xs text-[#142B47]">Thông báo</h4>
                                    <span class="text-[11px] font-semibold text-[#2A81CB]">{{ $unreadCount }} chưa đọc</span>
                                </div>
                                <div class="max-h-64 overflow-y-auto divide-y divide-white/50">
                                    @forelse($recentNotifications as $item)
                                        <div class="p-3">
                                            <p class="font-semibold text-xs text-[#142B47]">{{ $item->title }}</p>
                                            <p class="text-xs text-[#142B47]/70 mt-0.5 line-clamp-2">{{ $item->message }}</p>
                                        </div>
                                    @empty
                                        <div class="p-4 text-center text-xs text-[#142B47]/60">Chưa có thông báo nào.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <button @click="mobileDrawerOpen = !mobileDrawerOpen" type="button" aria-label="Menu tài khoản"
                                class="w-11 h-11 rounded-full bg-[#EAF2FA] text-[#2A81CB] font-bold flex items-center justify-center border border-white shadow-sm overflow-hidden">
                            @if($candidateProfile && $candidateProfile->avatar_url)
                                <img src="{{ asset($candidateProfile->avatar_url) }}" alt="{{ $currentUser->name }}" class="w-full h-full object-cover">
                            @else
                                {{ mb_strtoupper(mb_substr($currentUser->name, 0, 1, 'UTF-8'), 'UTF-8') }}
                            @endif
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-full text-xs font-bold text-[#142B47] bg-white/80">
                            Đăng nhập
                        </a>
                        <a href="{{ route('register') }}" class="px-3.5 py-2 rounded-full text-xs font-bold text-white bg-[#2A81CB]">
                            Đăng ký
                        </a>
                    @endif
                </div>
            </header>

            <!-- Mobile Account Sheet Drawer -->
            @if($currentUser)
                <div x-show="mobileDrawerOpen" x-cloak class="md:hidden mx-4 mt-2 glass-surface-strong rounded-[24px] p-4 space-y-3 z-40 animate-hyperos-in">
                    <div class="flex items-center justify-between pb-2.5 border-b border-white/60">
                        <div>
                            <p class="text-sm font-bold text-[#142B47]">{{ $currentUser->name }}</p>
                            <p class="text-xs text-[#2A81CB] font-semibold">{{ $roleLabel }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="btn-hyper-secondary text-xs !min-h-[38px] !py-1.5 !px-3">Tài khoản</a>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-xs font-semibold">
                        <a href="{{ url('/') }}" class="px-3 py-2.5 rounded-[14px] bg-white/80 text-[#142B47] text-center">Trang chủ</a>
                        <a href="{{ route('jobs.index') }}" class="px-3 py-2.5 rounded-[14px] bg-white/80 text-[#142B47] text-center">Tìm việc làm</a>
                        @if($currentUser->isCandidate())
                            <a href="{{ route('candidate.profile') }}" class="px-3 py-2.5 rounded-[14px] bg-white/80 text-[#142B47] text-center">Hồ sơ cá nhân</a>
                            <a href="{{ route('candidate.cvs.index') }}" class="px-3 py-2.5 rounded-[14px] bg-white/80 text-[#142B47] text-center">Quản lý CV</a>
                            <a href="{{ route('candidate.applications.index') }}" class="px-3 py-2.5 rounded-[14px] bg-white/80 text-[#142B47] text-center col-span-2">Việc làm đã nộp</a>
                        @elseif($currentUser->isEmployer())
                            <a href="{{ route('employer.jobs.index') }}" class="px-3 py-2.5 rounded-[14px] bg-white/80 text-[#142B47] text-center">Tin tuyển dụng</a>
                            <a href="{{ route('employer.company.edit') }}" class="px-3 py-2.5 rounded-[14px] bg-white/80 text-[#142B47] text-center">Hồ sơ công ty</a>
                            <a href="{{ route('employer.applicants.index') }}" class="px-3 py-2.5 rounded-[14px] bg-white/80 text-[#142B47] text-center col-span-2">Quản lý ứng viên</a>
                        @elseif($currentUser->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2.5 rounded-[14px] bg-white/80 text-[#142B47] text-center col-span-2">Bảng điều khiển Admin</a>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full min-h-[44px] rounded-full bg-rose-50 text-rose-600 font-bold text-xs">
                            Đăng xuất
                        </button>
                    </form>
                </div>
            @endif

            <!-- =================================================================
                 MAIN WORKSPACE AREA
                 ================================================================= -->
            <div class="hyperos-workspace">

                <!-- Desktop & Tablet Top Glass Utility Header -->
                <div class="hidden md:block hyperos-container pt-4">
                    <div class="glass-nav rounded-[24px] px-5 py-3 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            @isset($header)
                                <div class="text-[#142B47] truncate">{{ $header }}</div>
                            @else
                                <span class="hyper-tag hyper-tag-primary">
                                    <span class="w-2 h-2 rounded-full bg-[#2A81CB]"></span>
                                    CVMOI • Tuyển dụng trực tuyến
                                </span>
                                <span class="text-xs font-medium text-[#142B47]/70 hidden xl:inline">
                                    Nền tảng kết nối cơ hội nghề nghiệp chất lượng cao
                                </span>
                            @endisset
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <button @click="helpModalOpen = true" type="button"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-white/75 hover:bg-[#EAF2FA] text-[#142B47] hover:text-[#2A81CB] text-xs font-bold border border-white transition">
                                <svg class="w-4 h-4 text-[#2A81CB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Hướng dẫn</span>
                            </button>
                            @if($currentUser)
                                <!-- Notifications Bell -->
                                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                                    <button @click="open = !open" type="button" aria-label="Thông báo"
                                            class="w-10 h-10 rounded-full bg-[#EAF2FA]/80 hover:bg-[#E1EEFA] text-[#142B47] hover:text-[#2A81CB] flex items-center justify-center relative transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                        </svg>
                                        @if($unreadCount > 0)
                                            <span data-notif-badge class="absolute -top-0.5 -right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white">
                                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                            </span>
                                        @else
                                            <span data-notif-badge class="hidden absolute -top-0.5 -right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white"></span>
                                        @endif
                                    </button>

                                    <div x-show="open" x-cloak x-transition
                                         class="absolute right-0 mt-2 w-80 sm:w-96 glass-surface-strong rounded-[24px] overflow-hidden z-50">
                                        <div class="px-4 py-3 bg-[#EAF2FA]/85 border-b border-white/60 flex items-center justify-between">
                                            <h4 class="font-bold text-sm text-[#142B47]">Thông báo</h4>
                                            <span class="text-xs font-semibold text-[#2A81CB]">{{ $unreadCount }} chưa đọc</span>
                                        </div>
                                        <div class="max-h-72 overflow-y-auto divide-y divide-white/50">
                                            @forelse($recentNotifications as $item)
                                                <div class="p-3.5 hover:bg-[#E6F0FA]/50 transition">
                                                    <p class="font-semibold text-xs text-[#142B47]">{{ $item->title }}</p>
                                                    <p class="text-xs text-[#142B47]/70 mt-1 line-clamp-2">{{ $item->message }}</p>
                                                    <span class="text-[10px] text-[#142B47]/50 mt-1 block">{{ $item->created_at->diffForHumans() }}</span>
                                                </div>
                                            @empty
                                                <div class="p-5 text-center text-xs text-[#142B47]/60">
                                                    Chưa có thông báo nào.
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>

                                <!-- Quick User Dropdown -->
                                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                                    <button @click="open = !open" type="button"
                                            class="flex items-center gap-2.5 pl-1.5 pr-3 py-1 rounded-full bg-[#EAF2FA]/75 hover:bg-[#E1EEFA] border border-white transition">
                                        <div class="w-8 h-8 rounded-full bg-white text-[#2A81CB] font-bold text-xs flex items-center justify-center overflow-hidden shadow-sm">
                                            @if($candidateProfile && $candidateProfile->avatar_url)
                                                <img src="{{ asset($candidateProfile->avatar_url) }}" alt="{{ $currentUser->name }}" class="w-full h-full object-cover">
                                            @else
                                                {{ mb_strtoupper(mb_substr($currentUser->name, 0, 1, 'UTF-8'), 'UTF-8') }}
                                            @endif
                                        </div>
                                        <span class="text-xs font-bold text-[#142B47] max-w-[140px] truncate">{{ $currentUser->name }}</span>
                                        <svg class="w-3.5 h-3.5 text-[#142B47]/60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>

                                    <div x-show="open" x-cloak x-transition
                                         class="absolute right-0 mt-2 w-60 glass-surface-strong rounded-[22px] py-2 z-50">
                                        @if($currentUser->isCandidate())
                                            @php $score = $candidateProfile ? $candidateProfile->completion_score : 0; @endphp
                                            <div class="px-4 py-2.5 border-b border-white/60">
                                                <div class="flex justify-between items-center text-xs mb-1">
                                                    <span class="text-[#142B47]/70 font-medium">Hoàn thiện hồ sơ</span>
                                                    <span class="font-bold text-[#2A81CB]">{{ $score }}%</span>
                                                </div>
                                                <div class="w-full bg-[#EAF2FA] rounded-full h-1.5">
                                                    <div class="bg-[#2A81CB] h-1.5 rounded-full" style="width: {{ $score }}%"></div>
                                                </div>
                                            </div>
                                            <a href="{{ route('candidate.profile') }}" class="block px-4 py-2 text-xs font-semibold text-[#142B47] hover:bg-[#E6F0FA] hover:text-[#2A81CB] transition">Hồ sơ cá nhân</a>
                                            <a href="{{ route('candidate.cvs.index') }}" class="block px-4 py-2 text-xs font-semibold text-[#142B47] hover:bg-[#E6F0FA] hover:text-[#2A81CB] transition">Quản lý CV (Tối đa 5)</a>
                                            <a href="{{ route('candidate.applications.index') }}" class="block px-4 py-2 text-xs font-semibold text-[#142B47] hover:bg-[#E6F0FA] hover:text-[#2A81CB] transition">Việc làm đã nộp</a>
                                        @endif
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-xs font-semibold text-[#142B47] hover:bg-[#E6F0FA] hover:text-[#2A81CB] transition">Tài khoản & Mật khẩu</a>
                                        <div class="border-t border-white/60 my-1"></div>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="w-full text-left px-4 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 transition">
                                                Đăng xuất
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <a href="{{ route('login') }}" class="btn-hyper-ghost text-xs !min-h-[38px] !py-1.5">Đăng nhập</a>
                                <a href="{{ route('register') }}" class="btn-hyper-secondary text-xs !min-h-[38px] !py-1.5">Đăng ký</a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Flash Notification Messages -->
                @if(session('success') || session('error') || session('status') || $errors->any())
                    <div class="hyperos-container mt-4">
                        @if(session('success'))
                            <div class="mb-3 p-4 rounded-[20px] glass-card border-emerald-200/80 bg-emerald-50/85 text-emerald-900 flex items-center justify-between" x-data="{ show: true }" x-show="show">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                                </div>
                                <button @click="show = false" type="button" class="text-emerald-700 hover:text-emerald-900 p-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                        @endif

                        @if(session('status'))
                            <div class="mb-3 p-4 rounded-[20px] glass-card border-emerald-200/80 bg-emerald-50/85 text-emerald-900 flex items-center justify-between" x-data="{ show: true }" x-show="show">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-sm font-semibold">{{ session('status') }}</span>
                                </div>
                                <button @click="show = false" type="button" class="text-emerald-700 hover:text-emerald-900 p-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="mb-3 p-4 rounded-[20px] glass-card border-rose-200/80 bg-rose-50/85 text-rose-900 flex items-center justify-between" x-data="{ show: true }" x-show="show">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                                </div>
                                <button @click="show = false" type="button" class="text-rose-700 hover:text-rose-900 p-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="mb-3 p-4 rounded-[20px] glass-card border-amber-200/80 bg-amber-50/85 text-amber-900" x-data="{ show: true }" x-show="show">
                                <div class="flex items-center justify-between mb-1.5">
                                    <div class="flex items-center gap-2 font-bold text-sm">
                                        <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        <span>Vui lòng kiểm tra lại thông tin:</span>
                                    </div>
                                    <button @click="show = false" type="button" class="text-amber-700 hover:text-amber-900 p-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </div>
                                <ul class="list-disc list-inside text-xs space-y-1 font-medium">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Main Body Content -->
                <main id="main-content" class="flex-grow">
                    {{ $slot ?? '' }}
                    @yield('content')
                </main>

                <!-- Professional Footer -->
                <div class="hyperos-container mt-14">
                    <footer class="bg-[#142B47] text-white rounded-[24px] p-8 sm:p-10 shadow-xl">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                            <div class="space-y-4">
                                <a href="{{ url('/') }}" class="inline-block" aria-label="CVMOI Trang chủ">
                                    <x-application-logo variant="pill" />
                                </a>
                                <p class="text-slate-200 text-xs sm:text-[13px] leading-relaxed">
                                    Nền tảng kết nối cơ hội việc làm và tuyển dụng dễ sử dụng, minh bạch dành cho sinh viên, ứng viên và doanh nghiệp.
                                </p>
                                <div class="text-xs sm:text-[13px] text-slate-200">
                                    Hỗ trợ nhanh: <span class="text-white font-semibold">(024) 3783 1234</span>
                                </div>
                            </div>

                            <div>
                                <h5 class="text-xs font-bold text-white uppercase tracking-wider mb-4 border-b border-white/10 pb-2">Dành cho Ứng viên</h5>
                                <ul class="space-y-2 text-xs text-slate-300">
                                    <li><a href="{{ route('jobs.index') }}" class="hover:text-[#5FA3E5] transition">Tìm kiếm việc làm</a></li>
                                    <li><a href="{{ route('candidate.profile') }}" class="hover:text-[#5FA3E5] transition">Tạo & Hoàn thiện hồ sơ</a></li>
                                    <li><a href="{{ route('candidate.cvs.index') }}" class="hover:text-[#5FA3E5] transition">Quản lý CV (Tối đa 5 CV)</a></li>
                                    <li><a href="{{ route('candidate.applications.index') }}" class="hover:text-[#5FA3E5] transition">Theo dõi đơn ứng tuyển</a></li>
                                </ul>
                            </div>

                            <div>
                                <h5 class="text-xs font-bold text-white uppercase tracking-wider mb-4 border-b border-white/10 pb-2">Ngành nghề phổ biến</h5>
                                <ul class="space-y-2 text-xs text-slate-300">
                                    <li><a href="{{ route('jobs.index', ['category' => 'Công nghệ thông tin']) }}" class="hover:text-[#5FA3E5] transition">Công nghệ thông tin</a></li>
                                    <li><a href="{{ route('jobs.index', ['category' => 'Marketing & Truyền thông']) }}" class="hover:text-[#5FA3E5] transition">Marketing & Truyền thông</a></li>
                                    <li><a href="{{ route('jobs.index', ['category' => 'Tài chính - Kế toán']) }}" class="hover:text-[#5FA3E5] transition">Tài chính - Kế toán</a></li>
                                    <li><a href="{{ route('jobs.index', ['category' => 'Thiết kế đồ họa / UI-UX']) }}" class="hover:text-[#5FA3E5] transition">Thiết kế đồ họa / UI-UX</a></li>
                                </ul>
                            </div>

                            <div>
                                <h5 class="text-xs font-bold text-white uppercase tracking-wider mb-4 border-b border-white/10 pb-2">Khu vực nổi bật</h5>
                                <ul class="space-y-2 text-xs text-slate-300">
                                    <li><a href="{{ route('jobs.index', ['location' => 'Hà Nội']) }}" class="hover:text-[#5FA3E5] transition">Việc làm tại Hà Nội</a></li>
                                    <li><a href="{{ route('jobs.index', ['location' => 'TP. Hồ Chí Minh']) }}" class="hover:text-[#5FA3E5] transition">Việc làm tại TP. Hồ Chí Minh</a></li>
                                    <li><a href="{{ route('jobs.index', ['location' => 'Đà Nẵng']) }}" class="hover:text-[#5FA3E5] transition">Việc làm tại Đà Nẵng</a></li>
                                    <li><a href="{{ route('jobs.index', ['employment_type' => 'Remote']) }}" class="hover:text-[#5FA3E5] transition">Việc làm từ xa (Remote)</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400">
                            <p>&copy; {{ date('Y') }} CVMOI Platform. Nền tảng tuyển dụng trực tuyến.</p>
                            <div class="flex gap-6 mt-3 sm:mt-0">
                                <span class="hover:text-white cursor-pointer">Điều khoản sử dụng</span>
                                <span class="hover:text-white cursor-pointer">Chính sách bảo mật</span>
                                <span class="hover:text-white cursor-pointer">Liên hệ hỗ trợ</span>
                            </div>
                        </div>
                    </footer>
                </div>
            </div>

            <!-- =================================================================
                 MOBILE (< 768px): FLOATING GLASS BOTTOM BAR (16px inset)
                 ================================================================= -->
            <nav class="hyperos-mobile-dock glass-nav md:hidden" aria-label="Điều hướng nhanh">
                <a href="{{ route('jobs.index') }}" class="hyperos-dock-item {{ request()->routeIs('jobs.*') ? 'is-active' : '' }}">
                    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>Việc làm</span>
                </a>

                @if($currentUser?->isCandidate())
                    <a href="{{ route('candidate.profile') }}" class="hyperos-dock-item {{ request()->routeIs('candidate.profile') ? 'is-active' : '' }}">
                        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Hồ sơ</span>
                    </a>
                    <a href="{{ route('candidate.cvs.index') }}" class="hyperos-dock-item {{ request()->routeIs('candidate.cvs.*') ? 'is-active' : '' }}">
                        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>CV</span>
                    </a>
                    <a href="{{ route('candidate.applications.index') }}" class="hyperos-dock-item {{ request()->routeIs('candidate.applications.*') ? 'is-active' : '' }}">
                        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                        </svg>
                        <span>Đã nộp</span>
                    </a>
                @elseif($currentUser?->isEmployer())
                    <a href="{{ route('employer.jobs.index') }}" class="hyperos-dock-item {{ request()->routeIs('employer.jobs.*') ? 'is-active' : '' }}">
                        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2" />
                        </svg>
                        <span>Tin tuyển</span>
                    </a>
                    <a href="{{ route('employer.company.edit') }}" class="hyperos-dock-item {{ request()->routeIs('employer.company.*', 'employer.verification.*') ? 'is-active' : '' }}">
                        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16" />
                        </svg>
                        <span>Công ty</span>
                    </a>
                    <a href="{{ route('employer.applicants.index') }}" class="hyperos-dock-item {{ request()->routeIs('employer.applicants.*') ? 'is-active' : '' }}">
                        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857" />
                        </svg>
                        <span>Ứng viên</span>
                    </a>
                @elseif($currentUser?->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="hyperos-dock-item {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 13a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-6z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.moderation.index') }}" class="hyperos-dock-item {{ request()->routeIs('admin.moderation.*') ? 'is-active' : '' }}">
                        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Duyệt tin</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="hyperos-dock-item {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1z" />
                        </svg>
                        <span>Users</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hyperos-dock-item">
                        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span>Đăng nhập</span>
                    </a>
                    <a href="{{ route('register') }}" class="hyperos-dock-item">
                        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        <span>Đăng ký</span>
                    </a>
                @endif
            </nav>

            <!-- Quick Help Guide Modal (Accessible for Everyone) -->
            <div x-show="helpModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto hyperos-modal-backdrop flex items-center justify-center p-4">
                <div class="glass-surface-strong rounded-[24px] w-full max-w-lg overflow-hidden animate-hyperos-in" @click.outside="helpModalOpen = false">
                    <div class="px-6 py-4 bg-[#EAF2FA]/90 border-b border-white/70 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <x-application-logo variant="mark" class="w-8 h-8" />
                            <div>
                                <h3 class="text-base font-extrabold text-[#142B47]">Hướng dẫn sử dụng nhanh</h3>
                                <p class="text-xs text-[#142B47]/70">Chỉ 3 bước đơn giản để bắt đầu cùng CVMOI</p>
                            </div>
                        </div>
                        <button @click="helpModalOpen = false" type="button" aria-label="Đóng hướng dẫn"
                                class="w-9 h-9 rounded-full bg-white text-[#142B47] hover:text-[#2A81CB] flex items-center justify-center transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                    <div class="p-6 space-y-4 text-sm text-[#142B47]">
                        @if($currentUser?->isEmployer())
                            <div class="glass-inner p-4 flex items-start gap-3">
                                <span class="w-7 h-7 rounded-full bg-[#2A81CB] text-white font-bold text-xs flex items-center justify-center shrink-0">1</span>
                                <div>
                                    <p class="font-bold">Hoàn thiện hồ sơ &amp; xác minh công ty</p>
                                    <p class="text-xs text-[#142B47]/75 mt-0.5">Vào mục <strong>Công ty</strong> để cập nhật tên, logo và tải giấy phép kinh doanh để tăng uy tín.</p>
                                </div>
                            </div>
                            <div class="glass-inner p-4 flex items-start gap-3">
                                <span class="w-7 h-7 rounded-full bg-[#2A81CB] text-white font-bold text-xs flex items-center justify-center shrink-0">2</span>
                                <div>
                                    <p class="font-bold">Đăng tin tuyển dụng mới</p>
                                    <p class="text-xs text-[#142B47]/75 mt-0.5">Vào mục <strong>Tin tuyển</strong>, điền thông tin vị trí, chọn "Lưu &amp; Xem trước" hoặc "Gửi duyệt ngay".</p>
                                </div>
                            </div>
                            <div class="glass-inner p-4 flex items-start gap-3">
                                <span class="w-7 h-7 rounded-full bg-[#2A81CB] text-white font-bold text-xs flex items-center justify-center shrink-0">3</span>
                                <div>
                                    <p class="font-bold">Xem &amp; lọc hồ sơ ứng viên</p>
                                    <p class="text-xs text-[#142B47]/75 mt-0.5">Vào mục <strong>Ứng viên</strong> để tải CV, xem thư giới thiệu và cập nhật trạng thái xét duyệt.</p>
                                </div>
                            </div>
                        @else
                            <div class="glass-inner p-4 flex items-start gap-3">
                                <span class="w-7 h-7 rounded-full bg-[#2A81CB] text-white font-bold text-xs flex items-center justify-center shrink-0">1</span>
                                <div>
                                    <p class="font-bold">Tìm việc phù hợp</p>
                                    <p class="text-xs text-[#142B47]/75 mt-0.5">Nhập tên công việc hoặc kỹ năng ở mục <strong>Tìm việc làm</strong>, chọn địa điểm hoặc mức lương mong muốn.</p>
                                </div>
                            </div>
                            <div class="glass-inner p-4 flex items-start gap-3">
                                <span class="w-7 h-7 rounded-full bg-[#2A81CB] text-white font-bold text-xs flex items-center justify-center shrink-0">2</span>
                                <div>
                                    <p class="font-bold">Tải CV lên hệ thống (tối đa 5 CV)</p>
                                    <p class="text-xs text-[#142B47]/75 mt-0.5">Vào <strong>Quản lý CV</strong> để tải sẵn file PDF/Word và đặt 1 CV mặc định để nộp hồ sơ cực nhanh.</p>
                                </div>
                            </div>
                            <div class="glass-inner p-4 flex items-start gap-3">
                                <span class="w-7 h-7 rounded-full bg-[#2A81CB] text-white font-bold text-xs flex items-center justify-center shrink-0">3</span>
                                <div>
                                    <p class="font-bold">Nộp đơn &amp; theo dõi kết quả</p>
                                    <p class="text-xs text-[#142B47]/75 mt-0.5">Nhấn <strong>Ứng tuyển ngay</strong> ở trang chi tiết công việc và theo dõi phản hồi tại mục <strong>Đã nộp</strong>.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="px-6 py-4 border-t border-white/70 flex justify-end gap-2">
                        <button @click="helpModalOpen = false" type="button" class="btn-hyper-primary text-xs">Đã hiểu</button>
                    </div>
                </div>
            </div>

        </div>

        @if($currentUser)
            <!-- Live Unread Notifications Popup (Hiển thị trên cùng, căn giữa ngang toàn trang) -->
            <div x-data="{
                    items: @js($initialUnreadPopups),
                    dismissed: {},
                    pollTimer: null,
                    csrfToken: document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || '',
                    init() {
                        this.syncBadges(this.items.length);
                        this.pollTimer = setInterval(() => {
                            if (document.visibilityState === 'visible') {
                                this.fetchUnread();
                            }
                        }, 5000);
                    },
                    async fetchUnread() {
                        try {
                            const res = await fetch('{{ route('notifications.unread') }}', {
                                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                                credentials: 'same-origin'
                            });
                            if (!res.ok) return;
                            const data = await res.json();
                            const incoming = Array.isArray(data.notifications) ? data.notifications : [];
                            this.items = incoming.filter(n => !this.dismissed[n.id]);
                            this.syncBadges(typeof data.unread_count === 'number' ? data.unread_count : this.items.length);
                        } catch (e) {}
                    },
                    async acknowledge(id) {
                        this.dismissed[id] = true;
                        this.items = this.items.filter(n => n.id !== id);
                        this.syncBadges(this.items.length);
                        try {
                            const res = await fetch(`{{ url('/notifications') }}/${id}/read`, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': this.csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                credentials: 'same-origin'
                            });
                            if (res.ok) {
                                const data = await res.json();
                                if (typeof data.unread_count === 'number') {
                                    this.syncBadges(data.unread_count);
                                }
                            }
                        } catch (e) {}
                    },
                    async acknowledgeAll() {
                        this.items.forEach(n => { this.dismissed[n.id] = true; });
                        this.items = [];
                        this.syncBadges(0);
                        try {
                            await fetch('{{ route('notifications.read-all') }}', {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': this.csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                credentials: 'same-origin'
                            });
                        } catch (e) {}
                    },
                    syncBadges(count) {
                        document.querySelectorAll('[data-notif-badge]').forEach(el => {
                            if (count > 0) {
                                el.textContent = count > 9 ? '9+' : String(count);
                                el.classList.remove('hidden');
                            } else {
                                el.textContent = '';
                                el.classList.add('hidden');
                            }
                        });
                    }
                 }"
                 x-show="items.length > 0"
                 x-cloak
                 aria-live="polite"
                 style="position: fixed; top: 16px; left: 50%; transform: translateX(-50%); z-index: 9999; width: min(calc(100vw - 2rem), 28rem); pointer-events: none;"
                 class="space-y-3">
                <template x-for="item in items.slice(0, 3)" :key="item.id">
                    <div x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         style="pointer-events: auto;"
                         class="glass-surface-strong rounded-[22px] border border-[#2A81CB]/30 shadow-xl p-4 sm:p-5 bg-white/95 backdrop-blur-xl">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3 min-w-0">
                                <span class="w-9 h-9 rounded-full bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-extrabold text-[#142B47] leading-snug" x-text="item.title"></p>
                                    <p class="text-xs text-[#142B47]/80 mt-1 leading-relaxed" x-text="item.message"></p>
                                    <p class="text-[11px] text-[#142B47]/55 mt-1.5 font-medium" x-text="item.created_at_human"></p>
                                </div>
                            </div>
                            <button type="button"
                                    @click="acknowledge(item.id)"
                                    aria-label="Đóng thông báo"
                                    title="Đóng"
                                    class="w-7 h-7 rounded-full bg-[#EAF2FA]/70 hover:bg-rose-50 text-[#142B47]/70 hover:text-rose-600 flex items-center justify-center shrink-0 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div class="mt-3.5 pt-3 border-t border-[#142B47]/10 flex items-center justify-end gap-2">
                            <button type="button"
                                    x-show="items.length > 1"
                                    @click="acknowledgeAll()"
                                    class="px-3 py-1.5 rounded-full text-xs font-bold text-[#142B47]/70 hover:text-[#2A81CB] hover:bg-[#EAF2FA]/60 transition">
                                Đã biết tất cả
                            </button>
                            <button type="button"
                                    @click="acknowledge(item.id)"
                                    class="px-4 py-1.5 rounded-full text-xs font-bold text-white bg-[#2A81CB] hover:bg-[#1E6CAD] shadow-sm transition">
                                Đã biết
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        @endif
    </body>
</html>

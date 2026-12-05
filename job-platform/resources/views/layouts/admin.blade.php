<!DOCTYPE html>
<html lang="vi" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Quản trị hệ thống') - CVMOI</title>
    <link rel="icon" type="image/png" href="{{ asset('images/cvmoi-mark.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts: Montserrat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="hyperos-body font-sans antialiased text-[#142B47] selection:bg-[#2A81CB] selection:text-white">
    <div class="hyperos-shell">

        <!-- Desktop (260px) & Tablet (84px) Glass Sidebar -->
        <aside class="hyperos-sidebar glass-nav" aria-label="Điều hướng quản trị">
            <div class="space-y-6 w-full">
                <!-- Brand -->
                <a href="{{ route('admin.dashboard') }}" class="sidebar-brand-wrap flex flex-col items-start gap-1.5 px-2 py-1 group">
                    <x-application-logo variant="mark" class="brand-logo-mark w-11 h-11 group-hover:scale-105 transition-transform duration-300" />
                    <x-application-logo class="brand-logo-full h-9 w-auto group-hover:scale-105 transition-transform duration-300" />
                    <div class="sidebar-brand-text">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#E1EEFA] text-[#2A81CB]">
                            Quản trị hệ thống
                        </span>
                    </div>
                </a>

                <!-- Navigation Links -->
                <nav class="space-y-1.5 flex flex-col items-center lg:items-stretch">
                    <p class="sidebar-section-label px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-[#142B47]/50">
                        Quản trị
                    </p>

                    <a href="{{ route('admin.dashboard') }}"
                       title="Tổng quan"
                       class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 13a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-6z" />
                        </svg>
                        <span class="sidebar-nav-label">Tổng quan</span>
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                       title="Quản lý người dùng"
                       class="sidebar-nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span class="sidebar-nav-label">Người dùng</span>
                    </a>

                    <a href="{{ route('admin.moderation.index') }}"
                       title="Duyệt tin tuyển dụng"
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
                        <span class="sidebar-nav-label">Duyệt công ty</span>
                    </a>

                    <p class="sidebar-section-label px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-widest text-[#142B47]/50">
                        Hệ thống
                    </p>

                    <a href="{{ url('/') }}" target="_blank"
                       title="Trang chủ ứng viên"
                       class="sidebar-nav-link">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        <span class="sidebar-nav-label">Trang chủ</span>
                    </a>
                </nav>
            </div>

            <!-- User footer -->
            <div class="w-full pt-4">
                <div class="glass-inner sidebar-user-card p-3 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-full bg-[#142B47] text-white font-bold flex items-center justify-center text-sm shrink-0">
                            {{ mb_strtoupper(mb_substr(auth()->user()?->name ?? 'A', 0, 1, 'UTF-8'), 'UTF-8') }}
                        </div>
                        <div class="sidebar-user-meta min-w-0 flex-1">
                            <p class="font-bold text-xs text-[#142B47] truncate">{{ auth()->user()?->name ?? 'Admin CVMOI' }}</p>
                            <p class="text-[11px] text-[#142B47]/65 truncate">{{ auth()->user()?->email ?? 'admin@cvmoi.vn' }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="sidebar-user-meta">
                        @csrf
                        <button type="submit" title="Đăng xuất" class="w-full flex items-center justify-center gap-1.5 py-2 px-3 rounded-full bg-white/80 hover:bg-rose-50 text-rose-600 text-xs font-bold border border-white transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Đăng xuất</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Mobile Top Bar -->
        <header class="hyperos-mobile-topbar glass-nav md:hidden">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <x-application-logo class="h-8 w-auto" />
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-[#E1EEFA] text-[#2A81CB]">Admin</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-full bg-rose-50 text-rose-600 text-xs font-bold">
                    Đăng xuất
                </button>
            </form>
        </header>

        <!-- Main Content Area -->
        <div class="hyperos-workspace">
            <!-- Topbar -->
            <div class="hidden md:block hyperos-container pt-4">
                <header class="glass-nav rounded-[24px] px-5 py-3 flex items-center justify-between">
                    <div class="flex items-center space-x-2 text-xs font-semibold text-[#142B47]/70">
                        <span class="font-bold text-[#142B47]">Quản Trị Viên</span>
                        <span>/</span>
                        <span class="text-[#2A81CB]">@yield('page_title', 'Hệ thống')</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="hyper-tag hyper-tag-primary">
                            Quyền: {{ strtoupper(auth()->user()?->role ?? 'ADMIN') }}
                        </span>
                    </div>
                </header>
            </div>

            <!-- Alert Messages -->
            <div class="hyperos-container pt-4">
                @if($errors->any())
                    <div class="mb-4 p-4 rounded-[20px] glass-card border-rose-200 bg-rose-50/90 text-rose-900">
                        <div class="flex items-center mb-1">
                            <svg class="w-5 h-5 mr-2 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="font-bold text-xs uppercase">Vui lòng kiểm tra lại:</span>
                        </div>
                        <ul class="list-disc pl-7 text-xs space-y-1 font-medium">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-4 flex items-center p-4 rounded-[20px] glass-card border-emerald-200 bg-emerald-50/90 text-emerald-900 text-sm font-semibold">
                        <svg class="w-5 h-5 mr-3 flex-shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 flex items-center p-4 rounded-[20px] glass-card border-rose-200 bg-rose-50/90 text-rose-900 text-sm font-semibold">
                        <svg class="w-5 h-5 mr-3 flex-shrink-0 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if(session('info'))
                    <div class="mb-4 flex items-center p-4 rounded-[20px] glass-card border-[#2A81CB]/30 bg-[#EAF2FA]/90 text-[#142B47] text-sm font-semibold">
                        <svg class="w-5 h-5 mr-3 flex-shrink-0 text-[#2A81CB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            <main class="flex-1 hyperos-container py-4">
                @yield('content')
            </main>
        </div>

        <!-- Mobile Bottom Floating Glass Dock -->
        <nav class="hyperos-mobile-dock glass-nav md:hidden" aria-label="Điều hướng quản trị nhanh">
            <a href="{{ route('admin.dashboard') }}" class="hyperos-dock-item {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 13a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-6z" />
                </svg>
                <span>Tổng quan</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="hyperos-dock-item {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1z" />
                </svg>
                <span>Người dùng</span>
            </a>
            <a href="{{ route('admin.moderation.index') }}" class="hyperos-dock-item {{ request()->routeIs('admin.moderation.*') ? 'is-active' : '' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Duyệt tin</span>
            </a>
            <a href="{{ route('admin.verifications.index') }}" class="hyperos-dock-item {{ request()->routeIs('admin.verifications.*') ? 'is-active' : '' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944" />
                </svg>
                <span>Duyệt công ty</span>
            </a>
        </nav>
    </div>
</body>
</html>

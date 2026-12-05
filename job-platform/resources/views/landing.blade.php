<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>CVMOI - Nền tảng tuyển dụng &amp; Việc làm dễ sử dụng</title>
        <link rel="icon" type="image/png" href="{{ asset('images/cvmoi-mark.png') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="hyperos-body font-sans antialiased text-[#142B47]">
        <a href="#main-content" class="skip-to-content">Chuyển đến nội dung chính</a>

        <div class="min-h-screen flex flex-col">
            <!-- Floating Glass Header -->
            <div class="max-w-[1440px] w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4 sticky top-0 z-40">
                <header class="glass-nav rounded-full px-4 sm:px-6 py-2.5 flex items-center justify-between gap-3">
                    <a href="{{ url('/') }}" aria-label="CVMOI trang chủ" class="flex items-center group shrink-0">
                        <x-application-logo class="h-8 sm:h-10 w-auto group-hover:scale-105 transition-transform" />
                    </a>
                    <nav class="flex items-center gap-2 sm:gap-3" aria-label="Điều hướng chính">
                        <a href="{{ route('jobs.index') }}" class="btn-hyper-ghost text-xs sm:text-sm !min-h-[40px] !py-1.5 hidden sm:inline-flex">
                            Tìm việc làm
                        </a>
                        <a href="#huong-dan" class="btn-hyper-ghost text-xs sm:text-sm !min-h-[40px] !py-1.5 hidden md:inline-flex">
                            Cách sử dụng
                        </a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-hyper-primary text-xs sm:text-sm !min-h-[40px] !py-1.5">Bảng điều khiển</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-hyper-ghost text-xs sm:text-sm !min-h-[40px] !py-1.5">Đăng nhập</a>
                            <a href="{{ route('register') }}" class="btn-hyper-primary text-xs sm:text-sm !min-h-[40px] !py-1.5">Đăng ký miễn phí</a>
                        @endauth
                    </nav>
                </header>
            </div>

            <main id="main-content" class="flex-1 max-w-[1440px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-10">
                <!-- Hero Glass Banner with Instant Search -->
                <section class="glass-banner p-6 sm:p-10 lg:p-12">
                    <div class="grid items-center gap-8 lg:grid-cols-12">
                        <div class="lg:col-span-7 space-y-6">
                            <span class="hyper-tag hyper-tag-primary text-xs">
                                <span class="w-2 h-2 rounded-full bg-[#2A81CB]"></span>
                                Đơn giản • Nhanh chóng • Minh bạch
                            </span>

                            <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight text-[#142B47]">
                                Tìm việc làm phù hợp chỉ trong <span class="text-[#2A81CB]">vài bước đơn giản</span>
                            </h1>

                            <p class="max-w-xl text-sm sm:text-base leading-relaxed text-[#142B47]/80 font-medium">
                                CVMOI giúp bạn dễ dàng tìm kiếm công việc mơ ước, lưu trữ tối đa 5 CV và theo dõi kết quả ứng tuyển mọi lúc, mọi nơi.
                            </p>

                            <!-- Instant Job Search Box right on Landing Page -->
                            <form action="{{ route('jobs.index') }}" method="GET" class="glass-surface-strong rounded-[20px] sm:rounded-full p-2.5 shadow-md">
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                    <div class="sm:col-span-5 relative">
                                        <span class="absolute inset-y-0 left-3 flex items-center text-[#2A81CB] pointer-events-none">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </span>
                                        <input type="text" name="keyword" placeholder="Tên công việc, kỹ năng..."
                                               class="hyper-input !pl-9 sm:!rounded-full text-sm">
                                    </div>
                                    <div class="sm:col-span-4 relative">
                                        <span class="absolute inset-y-0 left-3 flex items-center text-[#2A81CB] pointer-events-none">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            </svg>
                                        </span>
                                        <input type="text" name="location" list="landing-location-list" placeholder="Chọn tỉnh / thành phố..."
                                               class="hyper-input !pl-9 sm:!rounded-full text-sm">
                                        <datalist id="landing-location-list">
                                            @foreach(config('job_options.locations', []) as $locOption)
                                                <option value="{{ $locOption }}">
                                            @endforeach
                                        </datalist>
                                    </div>
                                    <div class="sm:col-span-3">
                                        <button type="submit" class="btn-hyper-primary w-full text-sm">
                                            Tìm việc ngay
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <!-- One-click popular tags -->
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-bold text-[#142B47]/75">Gợi ý nhanh:</span>
                                <a href="{{ route('jobs.index', ['category' => 'Công nghệ thông tin']) }}" class="hyper-tag hover:bg-[#2A81CB] hover:text-white transition">Công nghệ thông tin</a>
                                <a href="{{ route('jobs.index', ['category' => 'Marketing, Truyền thông']) }}" class="hyper-tag hover:bg-[#2A81CB] hover:text-white transition">Marketing, Truyền thông</a>
                                <a href="{{ route('jobs.index', ['location' => 'Hà Nội']) }}" class="hyper-tag hover:bg-[#2A81CB] hover:text-white transition">Hà Nội</a>
                                <a href="{{ route('jobs.index', ['location' => 'TP. Hồ Chí Minh']) }}" class="hyper-tag hover:bg-[#2A81CB] hover:text-white transition">TP. Hồ Chí Minh</a>
                                <a href="{{ route('jobs.index', ['employment_type' => 'Remote']) }}" class="hyper-tag hover:bg-[#2A81CB] hover:text-white transition">Làm từ xa</a>
                            </div>
                        </div>

                        <!-- Right Quick Role Cards -->
                        <div class="lg:col-span-5 glass-card p-6 sm:p-7 space-y-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-[#2A81CB]">Chọn nhu cầu của bạn</p>
                                    <h2 class="mt-1 text-lg sm:text-xl font-extrabold text-[#142B47]">Bạn muốn làm gì hôm nay?</h2>
                                </div>
                                <x-application-logo variant="mark" class="w-12 h-12 shrink-0" />
                            </div>

                            <div class="space-y-3">
                                <a href="{{ route('jobs.index') }}" class="glass-inner p-4 flex items-center justify-between gap-3 hover:bg-[#E1EEFA] transition group">
                                    <div class="flex items-start gap-3">
                                        <div class="w-10 h-10 rounded-[12px] bg-white text-[#2A81CB] flex items-center justify-center shrink-0 shadow-sm">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm text-[#142B47] group-hover:text-[#2A81CB]">Tôi đang tìm việc làm</p>
                                            <p class="mt-0.5 text-xs leading-relaxed text-[#142B47]/75">Xem tất cả việc làm mới, tạo hồ sơ &amp; nộp CV trực tuyến.</p>
                                        </div>
                                    </div>
                                    <span class="text-[#2A81CB] font-bold text-lg shrink-0">→</span>
                                </a>

                                <a href="{{ auth()->check() && auth()->user()->isEmployer() ? route('employer.jobs.create') : route('register', ['role' => 'employer']) }}"
                                   class="glass-inner p-4 flex items-center justify-between gap-3 hover:bg-[#E1EEFA] transition group">
                                    <div class="flex items-start gap-3">
                                        <div class="w-10 h-10 rounded-[12px] bg-white text-[#2A81CB] flex items-center justify-center shrink-0 shadow-sm">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm text-[#142B47] group-hover:text-[#2A81CB]">Tôi là nhà tuyển dụng</p>
                                            <p class="mt-0.5 text-xs leading-relaxed text-[#142B47]/75">Đăng tin tuyển dụng, xác minh công ty và nhận hồ sơ nhanh chóng.</p>
                                        </div>
                                    </div>
                                    <span class="text-[#2A81CB] font-bold text-lg shrink-0">→</span>
                                </a>
                            </div>

                            @guest
                                <div class="pt-1 flex flex-wrap gap-2.5">
                                    <a href="{{ route('register') }}" class="btn-hyper-secondary flex-1 text-xs sm:text-sm">Tạo tài khoản mới</a>
                                    <a href="{{ route('login') }}" class="btn-hyper-ghost flex-1 text-xs sm:text-sm">Đã có tài khoản</a>
                                </div>
                            @else
                                <a href="{{ route('dashboard') }}" class="btn-hyper-primary w-full text-sm">Mở bảng điều khiển của bạn</a>
                            @endguest
                        </div>
                    </div>
                </section>

                <!-- 3-Step Easy Guide for Everyone -->
                <section id="huong-dan" class="glass-card p-6 sm:p-8 space-y-6" x-data="{ guideTab: 'candidate' }">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="hyper-tag hyper-tag-primary mb-2">Dễ hiểu cho mọi người</span>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-[#142B47]">Sử dụng CVMOI chỉ với 3 bước</h2>
                        </div>
                        <div class="inline-flex p-1 rounded-full bg-[#EAF2FA] border border-white self-start">
                            <button type="button" @click="guideTab = 'candidate'"
                                    :class="guideTab === 'candidate' ? 'bg-[#2A81CB] text-white shadow-sm' : 'text-[#142B47] hover:text-[#2A81CB]'"
                                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-bold transition">
                                Dành cho Ứng viên
                            </button>
                            <button type="button" @click="guideTab = 'employer'"
                                    :class="guideTab === 'employer' ? 'bg-[#2A81CB] text-white shadow-sm' : 'text-[#142B47] hover:text-[#2A81CB]'"
                                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-bold transition">
                                Dành cho Nhà tuyển dụng
                            </button>
                        </div>
                    </div>

                    <!-- Candidate 3 Steps -->
                    <div x-show="guideTab === 'candidate'" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="glass-inner p-5 space-y-2.5">
                            <div class="w-9 h-9 rounded-full bg-[#2A81CB] text-white font-extrabold text-sm flex items-center justify-center">1</div>
                            <h3 class="text-base font-extrabold text-[#142B47]">Tìm kiếm công việc</h3>
                            <p class="text-xs sm:text-sm text-[#142B47]/80 leading-relaxed">
                                Gõ tên nghề hoặc chọn địa điểm, mức lương bạn muốn. Hệ thống hiển thị thông tin rõ ràng, minh bạch.
                            </p>
                        </div>
                        <div class="glass-inner p-5 space-y-2.5">
                            <div class="w-9 h-9 rounded-full bg-[#2A81CB] text-white font-extrabold text-sm flex items-center justify-center">2</div>
                            <h3 class="text-base font-extrabold text-[#142B47]">Tải CV lên (tối đa 5 CV)</h3>
                            <p class="text-xs sm:text-sm text-[#142B47]/80 leading-relaxed">
                                Chuẩn bị sẵn CV dạng PDF hoặc Word trong mục <strong>Quản lý CV</strong> để dùng lại cho nhiều công việc.
                            </p>
                        </div>
                        <div class="glass-inner p-5 space-y-2.5">
                            <div class="w-9 h-9 rounded-full bg-[#2A81CB] text-white font-extrabold text-sm flex items-center justify-center">3</div>
                            <h3 class="text-base font-extrabold text-[#142B47]">Bấm "Ứng tuyển ngay"</h3>
                            <p class="text-xs sm:text-sm text-[#142B47]/80 leading-relaxed">
                                Chọn CV và gửi chỉ trong 10 giây. Bạn có thể xem lại trạng thái duyệt hồ sơ bất kỳ lúc nào.
                            </p>
                        </div>
                    </div>

                    <!-- Employer 3 Steps -->
                    <div x-show="guideTab === 'employer'" x-cloak class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="glass-inner p-5 space-y-2.5">
                            <div class="w-9 h-9 rounded-full bg-[#2A81CB] text-white font-extrabold text-sm flex items-center justify-center">1</div>
                            <h3 class="text-base font-extrabold text-[#142B47]">Cập nhật &amp; xác minh công ty</h3>
                            <p class="text-xs sm:text-sm text-[#142B47]/80 leading-relaxed">
                                Điền thông tin doanh nghiệp và tải giấy phép để được gắn huy hiệu <strong>Đã xác thực</strong> uy tín.
                            </p>
                        </div>
                        <div class="glass-inner p-5 space-y-2.5">
                            <div class="w-9 h-9 rounded-full bg-[#2A81CB] text-white font-extrabold text-sm flex items-center justify-center">2</div>
                            <h3 class="text-base font-extrabold text-[#142B47]">Đăng tin tuyển dụng</h3>
                            <p class="text-xs sm:text-sm text-[#142B47]/80 leading-relaxed">
                                Biểu mẫu chia từng phần rõ ràng: có thể lưu nháp, xem trước giao diện rồi gửi Admin duyệt đăng.
                            </p>
                        </div>
                        <div class="glass-inner p-5 space-y-2.5">
                            <div class="w-9 h-9 rounded-full bg-[#2A81CB] text-white font-extrabold text-sm flex items-center justify-center">3</div>
                            <h3 class="text-base font-extrabold text-[#142B47]">Quản lý ứng viên dễ dàng</h3>
                            <p class="text-xs sm:text-sm text-[#142B47]/80 leading-relaxed">
                                Xem danh sách hồ sơ đã nộp, tải CV trực tiếp và cập nhật trạng thái (Phù hợp / Trúng tuyển).
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Feature Bento Grid -->
                <section class="hyperos-bento-grid">
                    <div class="glass-card glass-card-interactive p-6">
                        <span class="hyper-tag hyper-tag-primary mb-3">Tìm kiếm thông minh</span>
                        <h3 class="text-base font-extrabold text-[#142B47]">Lọc đa tiêu chí tức thì</h3>
                        <p class="mt-2 text-xs sm:text-sm text-[#142B47]/80 leading-relaxed">Tìm việc theo từ khóa, địa điểm, ngành nghề, cấp bậc và mức lương mong muốn.</p>
                    </div>
                    <div class="glass-card glass-card-interactive p-6">
                        <span class="hyper-tag hyper-tag-primary mb-3">Hồ sơ chuẩn hóa</span>
                        <h3 class="text-base font-extrabold text-[#142B47]">Quản lý tối đa 5 CV</h3>
                        <p class="mt-2 text-xs sm:text-sm text-[#142B47]/80 leading-relaxed">Lưu trữ nhiều phiên bản CV cho từng vị trí và theo dõi tiến độ ứng tuyển theo thời gian thực.</p>
                    </div>
                    <div class="glass-card glass-card-interactive p-6">
                        <span class="hyper-tag hyper-tag-primary mb-3">Xác thực tin cậy</span>
                        <h3 class="text-base font-extrabold text-[#142B47]">Doanh nghiệp kiểm duyệt</h3>
                        <p class="mt-2 text-xs sm:text-sm text-[#142B47]/80 leading-relaxed">Hệ thống kiểm duyệt tin tuyển dụng và xác minh giấy phép doanh nghiệp chặt chẽ.</p>
                    </div>
                </section>
            </main>

            <div class="max-w-[1440px] w-full mx-auto px-4 sm:px-6 lg:px-8 pb-8">
                <footer class="bg-[#142B47] text-white rounded-[24px] px-6 py-5 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs sm:text-sm">
                    <div class="flex items-center gap-3 flex-wrap justify-center sm:justify-start">
                        <x-application-logo variant="pill" />
                        <span class="text-slate-200">© {{ date('Y') }} CVMOI — Nền tảng tuyển dụng và tìm kiếm việc làm.</span>
                    </div>
                    <a href="{{ route('jobs.index') }}" class="text-[#5FA3E5] hover:text-white font-semibold transition">Xem tất cả việc làm →</a>
                </footer>
            </div>
        </div>
    </body>
</html>

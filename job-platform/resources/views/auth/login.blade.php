<x-guest-layout>
    <div class="mb-6">
        <span class="hyper-tag hyper-tag-primary mb-2">Chào mừng trở lại</span>
        <h1 class="text-xl sm:text-2xl font-extrabold text-[#142B47]">Đăng nhập CVMOI</h1>
        <p class="text-xs sm:text-sm text-[#142B47]/75 mt-1">Nhập email và mật khẩu để tiếp tục tìm việc hoặc quản lý tuyển dụng.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4" x-data="{ showPassword: false }">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Địa chỉ Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                          placeholder="vd: tenban@gmail.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password with Show/Hide toggle -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#142B47]">Mật khẩu</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-bold text-[#2A81CB] hover:underline" href="{{ route('password.request') }}">
                        Quên mật khẩu?
                    </a>
                @endif
            </div>
            <div class="relative">
                <input id="password"
                       class="hyper-input pr-12"
                       :type="showPassword ? 'text' : 'password'"
                       name="password"
                       placeholder="Nhập mật khẩu của bạn"
                       required autocomplete="current-password" />
                <button type="button"
                        @click="showPassword = !showPassword"
                        :aria-label="showPassword ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'"
                        class="absolute inset-y-0 right-0 px-3.5 flex items-center text-xs font-bold text-[#2A81CB] hover:text-[#142B47] transition">
                    <span x-text="showPassword ? 'Ẩn' : 'Hiện'"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-[#2A81CB]/30 text-[#2A81CB] shadow-sm focus:ring-[#2A81CB]" name="remember">
                <span class="ms-2 text-xs sm:text-sm font-semibold text-[#142B47]/85">Ghi nhớ đăng nhập</span>
            </label>
        </div>

        <div class="pt-2 space-y-3">
            <x-primary-button class="w-full text-sm">
                Đăng nhập
            </x-primary-button>

            <p class="text-center text-xs sm:text-sm text-[#142B47]/75">
                Chưa có tài khoản?
                <a href="{{ route('register') }}" class="font-bold text-[#2A81CB] hover:underline">Đăng ký miễn phí ngay</a>
            </p>
        </div>
    </form>
</x-guest-layout>

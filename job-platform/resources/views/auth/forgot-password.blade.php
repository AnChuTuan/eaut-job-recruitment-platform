<x-guest-layout>
    <div class="mb-5">
        <span class="hyper-tag hyper-tag-primary mb-2">Khôi phục tài khoản</span>
        <h1 class="text-xl font-extrabold text-[#142B47]">Quên mật khẩu?</h1>
        <p class="text-xs sm:text-sm text-[#142B47]/75 mt-1 leading-relaxed">
            Không sao cả! Hãy nhập địa chỉ email đã đăng ký, chúng tôi sẽ gửi liên kết để bạn đặt lại mật khẩu mới.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Địa chỉ Email đã đăng ký" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                          placeholder="vd: tenban@gmail.com" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="pt-2 space-y-3">
            <x-primary-button class="w-full text-sm">
                Gửi liên kết đặt lại mật khẩu
            </x-primary-button>
            <p class="text-center text-xs">
                <a href="{{ route('login') }}" class="font-bold text-[#2A81CB] hover:underline">← Quay lại đăng nhập</a>
            </p>
        </div>
    </form>
</x-guest-layout>

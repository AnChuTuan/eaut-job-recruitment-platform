<x-guest-layout>
    @php
        $initialRole = old('role', request('role', 'candidate'));
        if (!in_array($initialRole, ['candidate', 'employer'], true)) {
            $initialRole = 'candidate';
        }
    @endphp

    <div class="mb-5">
        <span class="hyper-tag hyper-tag-primary mb-2">Tạo tài khoản miễn phí</span>
        <h1 class="text-xl sm:text-2xl font-extrabold text-[#142B47]">Đăng ký CVMOI</h1>
        <p class="text-xs sm:text-sm text-[#142B47]/75 mt-1">Chọn vai trò phù hợp và điền thông tin cơ bản bên dưới.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4"
          x-data="{ role: '{{ $initialRole }}', showPassword: false, showConfirm: false }">
        @csrf

        <!-- Visual Role Selector (keeps name="role" for backend & tests) -->
        <div>
            <span class="block text-xs font-bold uppercase tracking-wider text-[#142B47] mb-2">Bạn là ai? <span class="text-rose-500">*</span></span>
            <input type="hidden" name="role" :value="role">
            <div class="grid grid-cols-2 gap-3">
                <button type="button"
                        @click="role = 'candidate'"
                        :class="role === 'candidate' ? 'border-[#2A81CB] bg-[#EAF2FA] ring-2 ring-[#2A81CB]/25' : 'border-white bg-white/75 hover:bg-[#EAF2FA]/50'"
                        class="p-3.5 rounded-[16px] border text-left transition flex flex-col gap-1">
                    <div class="flex items-center justify-between">
                        <span class="w-8 h-8 rounded-[10px] flex items-center justify-center"
                              :class="role === 'candidate' ? 'bg-[#2A81CB] text-white' : 'bg-[#EAF2FA] text-[#2A81CB]'">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                        <span x-show="role === 'candidate'" class="text-[#2A81CB] text-xs font-extrabold">✓ Chọn</span>
                    </div>
                    <span class="font-extrabold text-sm text-[#142B47] mt-1">Ứng viên</span>
                    <span class="text-[11px] text-[#142B47]/75 leading-snug">Tìm việc &amp; nộp CV</span>
                </button>

                <button type="button"
                        @click="role = 'employer'"
                        :class="role === 'employer' ? 'border-[#2A81CB] bg-[#EAF2FA] ring-2 ring-[#2A81CB]/25' : 'border-white bg-white/75 hover:bg-[#EAF2FA]/50'"
                        class="p-3.5 rounded-[16px] border text-left transition flex flex-col gap-1">
                    <div class="flex items-center justify-between">
                        <span class="w-8 h-8 rounded-[10px] flex items-center justify-center"
                              :class="role === 'employer' ? 'bg-[#2A81CB] text-white' : 'bg-[#EAF2FA] text-[#2A81CB]'">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                            </svg>
                        </span>
                        <span x-show="role === 'employer'" class="text-[#2A81CB] text-xs font-extrabold">✓ Chọn</span>
                    </div>
                    <span class="font-extrabold text-sm text-[#142B47] mt-1">Nhà tuyển dụng</span>
                    <span class="text-[11px] text-[#142B47]/75 leading-snug">Đăng tin &amp; tìm nhân sự</span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Name -->
        <div>
            <x-input-label for="name" value="Họ và tên (hoặc Tên người liên hệ)" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')"
                          placeholder="vd: Nguyễn Văn An" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Địa chỉ Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                          placeholder="vd: tenban@gmail.com" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Mật khẩu (tối thiểu 8 ký tự)" />
            <div class="relative mt-1">
                <input id="password" class="hyper-input pr-12"
                       :type="showPassword ? 'text' : 'password'"
                       name="password"
                       placeholder="Nhập mật khẩu"
                       required autocomplete="new-password" />
                <button type="button" @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 px-3.5 flex items-center text-xs font-bold text-[#2A81CB] hover:text-[#142B47]">
                    <span x-text="showPassword ? 'Ẩn' : 'Hiện'"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" value="Nhập lại mật khẩu" />
            <div class="relative mt-1">
                <input id="password_confirmation" class="hyper-input pr-12"
                       :type="showConfirm ? 'text' : 'password'"
                       name="password_confirmation"
                       placeholder="Nhập lại mật khẩu giống ở trên"
                       required autocomplete="new-password" />
                <button type="button" @click="showConfirm = !showConfirm"
                        class="absolute inset-y-0 right-0 px-3.5 flex items-center text-xs font-bold text-[#2A81CB] hover:text-[#142B47]">
                    <span x-text="showConfirm ? 'Ẩn' : 'Hiện'"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-2 space-y-3">
            <x-primary-button class="w-full text-sm">
                Tạo tài khoản ngay
            </x-primary-button>

            <p class="text-center text-xs sm:text-sm text-[#142B47]/75">
                Đã có tài khoản?
                <a class="font-bold text-[#2A81CB] hover:underline" href="{{ route('login') }}">
                    Đăng nhập tại đây
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>

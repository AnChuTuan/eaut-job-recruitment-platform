<section class="space-y-6" x-data="{ confirmingDeletion: @js($errors->userDeletion->isNotEmpty()) }">
    <header>
        <h2 class="text-lg font-extrabold text-[#142B47]">
            Xóa tài khoản
        </h2>

        <p class="mt-1 text-sm text-[#142B47]/75">
            Khi xóa tài khoản, toàn bộ dữ liệu hồ sơ và CV của bạn sẽ bị xóa vĩnh viễn. Hãy tải về các thông tin quan trọng trước khi thực hiện.
        </p>
    </header>

    <x-danger-button
        type="button"
        x-show="!confirmingDeletion"
        x-on:click="confirmingDeletion = true; $nextTick(() => $refs.deletePassword.focus())"
    >Xóa tài khoản</x-danger-button>

    <form x-show="confirmingDeletion" x-cloak method="post" action="{{ route('profile.destroy') }}"
          class="mt-4 rounded-[20px] border border-rose-200 bg-rose-50/70 p-5 sm:p-6 space-y-4">
            @csrf
            @method('delete')

            <p class="text-sm font-extrabold text-rose-800">
                Bạn có chắc chắn muốn xóa tài khoản?
            </p>
            <p class="text-sm text-[#142B47]/75">
                Thao tác này không thể hoàn tác. Nhập mật khẩu để xác nhận xóa tài khoản vĩnh viễn.
            </p>

            <div>
                <x-input-label for="password" value="Mật khẩu xác nhận" />
                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    x-ref="deletePassword"
                    autocomplete="current-password"
                    required
                    class="mt-1 block w-full"
                    placeholder="Nhập mật khẩu để xác nhận"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2">
                <x-secondary-button x-on:click="confirmingDeletion = false; $refs.deletePassword.value = ''">
                    Hủy bỏ
                </x-secondary-button>

                <x-danger-button>
                    Xác nhận xóa
                </x-danger-button>
            </div>
    </form>
</section>

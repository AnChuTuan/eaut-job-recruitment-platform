<section class="space-y-6">
    <header>
        <h2 class="text-lg font-extrabold text-[#142B47]">
            Xóa tài khoản
        </h2>

        <p class="mt-1 text-sm text-[#142B47]/75">
            Khi xóa tài khoản, toàn bộ dữ liệu hồ sơ và CV của bạn sẽ bị xóa vĩnh viễn. Hãy tải về các thông tin quan trọng trước khi thực hiện.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Xóa tài khoản</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-extrabold text-[#142B47]">
                Bạn có chắc chắn muốn xóa tài khoản?
            </h2>

            <p class="mt-1 text-sm text-[#142B47]/75">
                Thao tác này không thể hoàn tác. Vui lòng nhập mật khẩu để xác nhận xóa tài khoản vĩnh viễn.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="Mật khẩu" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4"
                    placeholder="Nhập mật khẩu để xác nhận"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Hủy bỏ
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    Xác nhận xóa
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>

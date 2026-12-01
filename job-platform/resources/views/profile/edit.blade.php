<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-lg text-[#142B47] leading-tight">
            Tài khoản &amp; Bảo mật
        </h2>
    </x-slot>

    <div class="hyperos-container py-6">
        <div class="max-w-4xl space-y-6">
            <div class="glass-card p-6 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="glass-card p-6 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="glass-card p-6 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-extrabold leading-tight text-[#142B47]">Hồ sơ xác minh công ty</h2>
    </x-slot>

    <div class="hyperos-container py-6">
        <div class="max-w-3xl space-y-6">
            <section class="glass-card p-6 sm:p-8">
                <h3 class="text-xl font-extrabold text-[#142B47]">{{ $verification->company?->company_name ?? 'Công ty đã xóa' }}</h3>
                <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="glass-inner p-3.5"><dt class="text-xs text-[#142B47]/60">Mã số thuế</dt><dd class="mt-1 font-semibold text-sm">{{ $verification->company?->tax_code ?: '—' }}</dd></div>
                    <div class="glass-inner p-3.5"><dt class="text-xs text-[#142B47]/60">Email</dt><dd class="mt-1 font-semibold text-sm">{{ $verification->company?->email ?: '—' }}</dd></div>
                    <div class="glass-inner p-3.5"><dt class="text-xs text-[#142B47]/60">Địa chỉ</dt><dd class="mt-1 font-semibold text-sm">{{ $verification->company?->address ?: '—' }}</dd></div>
                    <div class="glass-inner p-3.5"><dt class="text-xs text-[#142B47]/60">Trạng thái</dt><dd class="mt-1 font-semibold text-sm">{{ ['pending' => 'Đang chờ', 'verified' => 'Đã duyệt', 'rejected' => 'Từ chối'][$verification->status] ?? $verification->status }}</dd></div>
                </dl>

                @if ($verification->rejection_reason)
                    <p class="mt-4 rounded-[16px] bg-rose-50/90 border border-rose-200 p-3.5 text-sm text-rose-800">Lý do từ chối trước đó: {{ $verification->rejection_reason }}</p>
                @endif

                <a href="{{ route('admin.verifications.document', $verification) }}" class="btn-hyper-secondary text-xs mt-5">Tải giấy phép kinh doanh</a>
            </section>

            @if ($verification->status === 'pending')
                <section class="grid gap-4 sm:grid-cols-2">
                    <form method="POST" action="{{ route('admin.verifications.approve', $verification) }}" class="glass-card p-6">
                        @csrf
                        @method('PATCH')
                        <h3 class="font-extrabold text-[#142B47]">Duyệt hồ sơ</h3>
                        <p class="mt-2 text-sm text-[#142B47]/70">Xác nhận doanh nghiệp đã được kiểm tra hợp lệ.</p>
                        <x-primary-button class="mt-4">Duyệt công ty</x-primary-button>
                    </form>
                    <form method="POST" action="{{ route('admin.verifications.reject', $verification) }}" class="glass-card p-6">
                        @csrf
                        @method('PATCH')
                        <h3 class="font-extrabold text-[#142B47]">Từ chối hồ sơ</h3>
                        <label for="rejection_reason" class="mt-3 block text-xs font-extrabold uppercase tracking-wider text-[#142B47]">Lý do từ chối *</label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="3" required maxlength="2000" class="hyper-textarea mt-1">{{ old('rejection_reason') }}</textarea>
                        <x-primary-button class="mt-4">Từ chối</x-primary-button>
                    </form>
                </section>
            @endif

            <a href="{{ route('admin.verifications.index') }}" class="inline-block text-xs font-bold text-[#2A81CB] hover:underline">← Quay lại danh sách</a>
        </div>
    </div>
</x-app-layout>

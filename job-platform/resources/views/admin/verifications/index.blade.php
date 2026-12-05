<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-extrabold leading-tight text-[#142B47]">Duyệt xác minh công ty</h2>
            <p class="mt-1 text-xs text-[#142B47]/65">Chỉ hiển thị công ty đã gửi hồ sơ và giấy tờ xác minh.</p>
        </div>
    </x-slot>

    <div class="hyperos-container py-6 space-y-6">
        <form method="GET" class="glass-card p-5 flex flex-wrap items-end gap-3">
            <div>
                <x-input-label for="status" value="Trạng thái" />
                <select id="status" name="status" class="hyper-select mt-1">
                    <option value="">Tất cả</option>
                    @foreach (['pending' => 'Đang chờ', 'verified' => 'Đã duyệt', 'rejected' => 'Từ chối'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <x-primary-button>Lọc</x-primary-button>
        </form>

        <div class="hyperos-table-wrap">
            <div class="overflow-x-auto">
                <table class="hyperos-table min-w-full divide-y divide-white/60">
                    <thead class="text-left text-xs font-extrabold uppercase tracking-wider">
                        <tr><th class="px-6 py-3.5">Công ty</th><th class="px-6 py-3.5">Mã số thuế</th><th class="px-6 py-3.5">Gửi lúc</th><th class="px-6 py-3.5">Trạng thái</th><th class="px-6 py-3.5"></th></tr>
                    </thead>
                    <tbody class="divide-y divide-white/50 text-sm text-[#142B47]">
                        @forelse ($verifications as $verification)
                            <tr>
                                <td class="px-6 py-4 font-bold text-[#142B47]">{{ $verification->company?->company_name ?? 'Công ty đã xóa' }}</td>
                                <td class="px-6 py-4">{{ $verification->company?->tax_code ?: '—' }}</td>
                                <td class="px-6 py-4 text-xs">{{ $verification->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-4"><span class="hyper-tag hyper-tag-primary">{{ ['pending' => 'Đang chờ', 'verified' => 'Đã duyệt', 'rejected' => 'Từ chối'][$verification->status] ?? $verification->status }}</span></td>
                                <td class="px-6 py-4 text-right"><a class="font-bold text-[#2A81CB] hover:underline" href="{{ route('admin.verifications.show', $verification) }}">Xem hồ sơ</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-[#142B47]/60">Không có hồ sơ xác minh.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-white/60 px-6 py-4">{{ $verifications->links() }}</div>
        </div>
    </div>
</x-app-layout>

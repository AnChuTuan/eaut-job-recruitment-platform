<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-extrabold leading-tight text-[#142B47]">Quản lý ứng viên</h2>
    </x-slot>

    <div class="hyperos-container py-6 space-y-6">
        <form method="GET" class="glass-card p-5 flex flex-wrap items-end gap-3">
            <div class="min-w-60 flex-1">
                <x-input-label for="search" value="Tìm ứng viên hoặc vị trí" />
                <x-text-input id="search" name="search" class="mt-1 block w-full" :value="is_scalar(request('search')) ? request('search') : ''" />
            </div>
            <div>
                <x-input-label for="status" value="Trạng thái" />
                <select id="status" name="status" class="hyper-select mt-1">
                    <option value="">Tất cả</option>
                    @foreach (['pending' => 'Mới', 'reviewing' => 'Đang xem xét', 'shortlisted' => 'Phù hợp', 'rejected' => 'Từ chối', 'hired' => 'Đã tuyển'] as $value => $label)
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
                        <tr>
                            <th class="px-6 py-3.5">Ứng viên</th>
                            <th class="px-6 py-3.5">Vị trí</th>
                            <th class="px-6 py-3.5">Ngày nộp</th>
                            <th class="px-6 py-3.5">Trạng thái</th>
                            <th class="px-6 py-3.5">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/50 text-sm text-[#142B47]">
                        @forelse ($applications as $application)
                            <tr>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="font-bold text-[#142B47]">{{ $application->candidate?->name ?? 'Ứng viên không tồn tại' }}</div>
                                    <div class="text-xs text-[#142B47]/65">{{ $application->candidate?->email ?? '—' }}</div>
                                </td>
                                <td class="px-6 py-4 font-medium">{{ $application->job?->title ?? 'Tin tuyển dụng đã xóa' }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-xs">{{ $application->created_at->format('d/m/Y') }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="hyper-tag hyper-tag-primary">{{ ['pending' => 'Mới', 'reviewing' => 'Đang xem xét', 'shortlisted' => 'Phù hợp', 'rejected' => 'Từ chối', 'hired' => 'Đã tuyển'][$application->status] ?? $application->status }}</span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <a class="font-bold text-[#2A81CB] hover:underline" href="{{ route('employer.applicants.show', $application) }}">Xem hồ sơ</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-[#142B47]/60">Chưa có hồ sơ ứng tuyển phù hợp.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-white/60 px-6 py-4">{{ $applications->links() }}</div>
        </div>
    </div>
</x-app-layout>

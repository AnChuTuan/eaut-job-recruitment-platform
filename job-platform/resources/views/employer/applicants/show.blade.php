<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-extrabold leading-tight text-[#142B47]">Hồ sơ ứng viên</h2>
    </x-slot>

    <div class="hyperos-container py-6">
        <div class="max-w-4xl space-y-6">
            <section class="glass-card p-6 sm:p-8">
                <h3 class="text-xl font-extrabold text-[#142B47]">{{ $application->candidate?->name ?? 'Ứng viên' }}</h3>
                <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="glass-inner p-3.5"><dt class="text-xs text-[#142B47]/60">Email</dt><dd class="mt-1 font-semibold text-sm">{{ $application->candidate?->email ?? '—' }}</dd></div>
                    <div class="glass-inner p-3.5"><dt class="text-xs text-[#142B47]/60">Điện thoại</dt><dd class="mt-1 font-semibold text-sm">{{ $application->candidate?->phone ?: 'Chưa cập nhật' }}</dd></div>
                    <div class="glass-inner p-3.5"><dt class="text-xs text-[#142B47]/60">Vị trí ứng tuyển</dt><dd class="mt-1 font-semibold text-sm">{{ $application->job?->title ?? 'Tin tuyển dụng đã xóa' }}</dd></div>
                    <div class="glass-inner p-3.5"><dt class="text-xs text-[#142B47]/60">Ngày nộp</dt><dd class="mt-1 font-semibold text-sm">{{ $application->created_at->format('d/m/Y H:i') }}</dd></div>
                </dl>
                @if ($application->cover_letter)
                    <div class="mt-5">
                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#142B47]">Thư giới thiệu</h4>
                        <p class="mt-2 whitespace-pre-line text-sm text-[#142B47]/80 glass-inner p-4">{{ $application->cover_letter }}</p>
                    </div>
                @endif
                <div class="mt-5">
                    @if ($application->cv_url)
                        <a href="{{ route('employer.applicants.cv', $application) }}" class="btn-hyper-secondary text-xs">Tải CV ứng viên</a>
                    @else
                        <span class="text-sm text-[#142B47]/60">Ứng viên chưa đính kèm CV.</span>
                    @endif
                </div>
            </section>

            <section class="glass-card p-6 sm:p-8">
                <h3 class="font-extrabold text-base text-[#142B47]">Cập nhật trạng thái</h3>
                <form method="POST" action="{{ route('employer.applicants.status', $application) }}" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <x-input-label for="status" value="Trạng thái" />
                        <select id="status" name="status" class="hyper-select mt-1">
                            @foreach (['pending' => 'Mới', 'reviewing' => 'Đang xem xét', 'shortlisted' => 'Phù hợp', 'rejected' => 'Từ chối', 'hired' => 'Đã tuyển'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $application->status) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <x-primary-button>Lưu trạng thái</x-primary-button>
                </form>
                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                <a href="{{ route('employer.applicants.index') }}" class="mt-5 inline-block text-xs font-bold text-[#2A81CB] hover:underline">← Quay lại danh sách</a>
            </section>
        </div>
    </div>
</x-app-layout>

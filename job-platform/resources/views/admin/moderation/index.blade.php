<x-app-layout>
    <div class="hyperos-container py-6 space-y-6">

        {{-- Header Banner --}}
        <div class="glass-banner p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-[#2A81CB] mb-1">
                    <span>CVMOI Admin Moderation</span>
                    <span>•</span>
                    <span class="text-[#142B47]">UC8</span>
                </div>
                <h1 class="text-2xl font-extrabold text-[#142B47]">Kiểm duyệt tin tuyển dụng</h1>
                <p class="text-sm text-[#142B47]/70 mt-1">
                    Xem xét nội dung tin tuyển dụng từ nhà tuyển dụng, duyệt, yêu cầu chỉnh sửa, từ chối hoặc khóa tin lừa đảo.
                </p>
            </div>

            @if ($statusFilter === 'pending')
                <div class="hyper-tag hyper-tag-primary py-2 px-4">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#2A81CB]"></span>
                    <span>Hàng đợi FIFO: Tin gửi trước lên trước</span>
                </div>
            @endif
        </div>

        {{-- Filter Tabs & Search --}}
        @php
            $tabs = [
                'pending' => ['label' => 'Chờ duyệt (FIFO)', 'count' => $statusCounts['pending']],
                'approved' => ['label' => 'Đã duyệt', 'count' => $statusCounts['approved']],
                'needs_revision' => ['label' => 'Cần chỉnh sửa', 'count' => $statusCounts['needs_revision']],
                'rejected' => ['label' => 'Từ chối', 'count' => $statusCounts['rejected']],
                'banned' => ['label' => 'Đã khóa (Ban)', 'count' => $statusCounts['banned']],
                'all' => ['label' => 'Tất cả', 'count' => $statusCounts['all']],
            ];
        @endphp

        <div class="glass-card p-4 sm:p-5 space-y-4">
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($tabs as $key => $tab)
                    @php $isActive = $statusFilter === $key; @endphp
                    <a href="{{ route('admin.moderation.index', array_filter(['status' => $key, 'search' => $search ?: null])) }}"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-xs font-bold transition {{ $isActive ? 'bg-[#2A81CB] text-white shadow-sm' : 'bg-[#EAF2FA]/85 text-[#142B47] hover:bg-[#E6F0FA]' }}">
                        <span>{{ $tab['label'] }}</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[11px] {{ $isActive ? 'bg-white/20 text-white' : 'bg-white text-[#2A81CB]' }}">
                            {{ $tab['count'] }}
                        </span>
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.moderation.index') }}" class="flex flex-col sm:flex-row gap-3">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Tìm theo tiêu đề tin, tên công ty, ngành nghề, địa điểm..."
                    class="hyper-input flex-1">
                <button type="submit" class="btn-hyper-primary text-xs sm:text-sm">
                    Tìm kiếm
                </button>
                @if ($search !== '' || $statusFilter !== 'pending')
                    <a href="{{ route('admin.moderation.index') }}" class="btn-hyper-secondary text-xs sm:text-sm">
                        Mặc định (Chờ duyệt)
                    </a>
                @endif
            </form>
        </div>

        {{-- Moderation Queue Table --}}
        <div class="hyperos-table-wrap">
            @if ($jobs->isEmpty())
                <div class="p-12 text-center">
                    <p class="text-base font-extrabold text-[#142B47]">Không có tin tuyển dụng nào trong mục này</p>
                    <p class="text-sm text-[#142B47]/65 mt-1">
                        @if ($statusFilter === 'pending')
                            Hàng đợi kiểm duyệt hiện đang trống. Mọi tin tuyển dụng đã được xử lý!
                        @else
                            Thử thay đổi bộ lọc trạng thái hoặc từ khóa tìm kiếm.
                        @endif
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="hyperos-table min-w-full divide-y divide-white/60 text-sm">
                        <thead>
                            <tr>
                                <th class="px-4 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider w-16">
                                    {{ $statusFilter === 'pending' ? 'FIFO' : 'ID' }}
                                </th>
                                <th class="px-5 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider">Tin tuyển dụng</th>
                                <th class="px-4 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider">Công ty</th>
                                <th class="px-4 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider">Thời gian gửi</th>
                                <th class="px-4 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider">Trạng thái</th>
                                <th class="px-5 py-3.5 text-right text-xs font-extrabold uppercase tracking-wider">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/50">
                            @foreach ($jobs as $index => $job)
                                @php
                                    $fifoNumber = ($jobs->currentPage() - 1) * $jobs->perPage() + $index + 1;
                                    $company = $job->company;
                                @endphp
                                <tr>
                                    <td class="px-4 py-4 font-extrabold text-[#2A81CB] whitespace-nowrap">
                                        @if ($statusFilter === 'pending')
                                            #{{ $fifoNumber }}
                                        @else
                                            #{{ $job->id }}
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <a href="{{ route('admin.moderation.show', $job) }}"
                                            class="font-bold text-[#142B47] hover:text-[#2A81CB] transition">
                                            {{ $job->title }}
                                        </a>
                                        <div class="text-xs text-[#142B47]/65 mt-0.5 flex flex-wrap gap-x-3 gap-y-1">
                                            <span>{{ $job->category }}</span>
                                            <span>• {{ $job->location }}</span>
                                            <span>• SL: {{ $job->quantity }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="font-bold text-[#142B47]">
                                            {{ $company?->company_name ?? 'Chưa rõ công ty' }}
                                        </div>
                                        @if ($company)
                                            <div class="text-[11px] mt-0.5">
                                                @if ($company->verification_status === 'verified')
                                                    <span class="text-emerald-700 font-bold">Đã xác minh</span>
                                                @elseif ($company->verification_status === 'rejected')
                                                    <span class="text-rose-600 font-bold">Xác minh bị từ chối</span>
                                                @else
                                                    <span class="text-amber-600 font-bold">Chưa xác minh</span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-xs text-[#142B47]/75 whitespace-nowrap">
                                        <div class="font-bold text-[#142B47]">
                                            {{ $job->updated_at?->format('d/m/Y H:i') }}
                                        </div>
                                        <div class="text-[#142B47]/55">
                                            Tạo: {{ $job->created_at?->format('d/m/Y H:i') }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        @include('admin.moderation._status_badge', ['status' => $job->status])
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.moderation.show', $job) }}"
                                            class="btn-hyper-primary text-xs !min-h-[38px] !py-1.5 !px-4">
                                            <span>Xem & Kiểm duyệt</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($jobs->hasPages())
                    <div class="px-5 py-4 border-t border-white/60 bg-white/40">
                        {{ $jobs->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="hyperos-container py-6 space-y-6">

        {{-- Header Banner --}}
        <div class="glass-banner p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-[#2A81CB] mb-1">
                    <span>CVMOI Employer Portal</span>
                    @if ($company)
                        <span>•</span>
                        <span class="text-[#142B47]">{{ $company->company_name }}</span>
                    @endif
                </div>
                <h1 class="text-2xl font-extrabold text-[#142B47]">Quản lý tin tuyển dụng</h1>
                <p class="text-sm text-[#142B47]/70 mt-1">
                    Tạo mới, lưu nháp, xem trước và gửi tin tuyển dụng lên hệ thống CVMOI để Admin kiểm duyệt.
                </p>
            </div>

            @if ($company)
                <a href="{{ route('employer.jobs.create') }}" class="btn-hyper-primary text-xs sm:text-sm shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Đăng tin mới</span>
                </a>
            @endif
        </div>

        @if (! $company)
            <div class="glass-card border-amber-200 bg-amber-50/85 p-6 text-[#142B47]">
                <h2 class="text-base font-extrabold mb-1">Chưa có hồ sơ công ty</h2>
                <p class="text-sm text-[#142B47]/80">
                    Tài khoản nhà tuyển dụng của bạn chưa liên kết với hồ sơ công ty nào trong bảng <code>companies</code>. Vui lòng hoàn thiện hồ sơ công ty trước khi đăng tin tuyển dụng.
                </p>
            </div>
        @else
            {{-- Status Tabs --}}
            @php
                $tabs = [
                    '' => ['label' => 'Tất cả', 'count' => $statusCounts['all']],
                    'draft' => ['label' => 'Bản nháp', 'count' => $statusCounts['draft']],
                    'pending' => ['label' => 'Chờ duyệt', 'count' => $statusCounts['pending']],
                    'approved' => ['label' => 'Đã duyệt', 'count' => $statusCounts['approved']],
                    'needs_revision' => ['label' => 'Cần sửa', 'count' => $statusCounts['needs_revision']],
                    'rejected' => ['label' => 'Từ chối', 'count' => $statusCounts['rejected']],
                    'banned' => ['label' => 'Bị khóa', 'count' => $statusCounts['banned']],
                ];
            @endphp

            <div class="glass-card p-4 sm:p-5 space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($tabs as $key => $tab)
                        @php $isActive = ($statusFilter ?? '') === $key; @endphp
                        <a href="{{ route('employer.jobs.index', array_filter(['status' => $key ?: null, 'search' => $search ?: null])) }}"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-xs font-bold transition {{ $isActive ? 'bg-[#2A81CB] text-white shadow-sm' : 'bg-[#EAF2FA]/80 text-[#142B47] hover:bg-[#E6F0FA]' }}">
                            <span>{{ $tab['label'] }}</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[11px] {{ $isActive ? 'bg-white/20 text-white' : 'bg-white text-[#2A81CB]' }}">
                                {{ $tab['count'] }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('employer.jobs.index') }}" class="flex flex-col sm:flex-row gap-3">
                    @if ($statusFilter)
                        <input type="hidden" name="status" value="{{ $statusFilter }}">
                    @endif
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="Tìm theo tiêu đề, ngành nghề, địa điểm..."
                        class="hyper-input flex-1">
                    <button type="submit" class="btn-hyper-primary text-xs sm:text-sm">
                        Tìm kiếm
                    </button>
                    @if ($search !== '' || $statusFilter)
                        <a href="{{ route('employer.jobs.index') }}" class="btn-hyper-secondary text-xs sm:text-sm">
                            Xóa lọc
                        </a>
                    @endif
                </form>
            </div>

            {{-- Jobs Table --}}
            <div class="hyperos-table-wrap">
                @if ($jobs->isEmpty())
                    <div class="p-12 text-center">
                        <p class="text-base font-extrabold text-[#142B47]">Chưa có tin tuyển dụng nào</p>
                        <p class="text-sm text-[#142B47]/65 mt-1 mb-5">
                            Bắt đầu tạo tin tuyển dụng đầu tiên để thu hút ứng viên trên CVMOI.
                        </p>
                        <a href="{{ route('employer.jobs.create') }}" class="btn-hyper-primary text-xs">
                            + Tạo tin tuyển dụng
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="hyperos-table min-w-full divide-y divide-white/60 text-sm">
                            <thead>
                                <tr>
                                    <th class="px-5 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider">Tin tuyển dụng</th>
                                    <th class="px-4 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider">Mức lương</th>
                                    <th class="px-4 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider">Hạn nộp</th>
                                    <th class="px-4 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider">Trạng thái</th>
                                    <th class="px-5 py-3.5 text-right text-xs font-extrabold uppercase tracking-wider">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/50">
                                @foreach ($jobs as $job)
                                    <tr>
                                        <td class="px-5 py-4">
                                            <div class="font-bold text-[#142B47]">{{ $job->title }}</div>
                                            <div class="text-xs text-[#142B47]/65 mt-0.5 flex flex-wrap gap-x-3 gap-y-1">
                                                <span>{{ $job->category }}</span>
                                                <span>• {{ $job->location }}</span>
                                                <span>• SL: {{ $job->quantity }}</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 text-[#142B47] font-semibold whitespace-nowrap">
                                            @if ($job->salary_min && $job->salary_max)
                                                {{ number_format((float) $job->salary_min) }} - {{ number_format((float) $job->salary_max) }} {{ $job->currency }}
                                            @elseif ($job->salary_min)
                                                Từ {{ number_format((float) $job->salary_min) }} {{ $job->currency }}
                                            @elseif ($job->salary_max)
                                                Đến {{ number_format((float) $job->salary_max) }} {{ $job->currency }}
                                            @else
                                                Thỏa thuận
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 text-[#142B47]/75 whitespace-nowrap">
                                            {{ \Illuminate\Support\Carbon::parse($job->deadline)->format('d/m/Y') }}
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            @include('employer.jobs._status_badge', ['status' => $job->status])
                                        </td>
                                        <td class="px-5 py-4 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-2">
                                                <a href="{{ route('employer.jobs.preview', $job) }}"
                                                    class="px-3 py-1.5 rounded-full text-xs font-bold bg-[#EAF2FA] text-[#2A81CB] hover:bg-[#E1EEFA] transition">
                                                    Xem trước
                                                </a>

                                                @if (! in_array($job->status, ['banned', 'rejected'], true))
                                                    <a href="{{ route('employer.jobs.edit', $job) }}"
                                                        class="px-3 py-1.5 rounded-full text-xs font-bold bg-white/80 border border-[#2A81CB]/20 text-[#142B47] hover:bg-[#E6F0FA] transition">
                                                        Sửa
                                                    </a>
                                                @endif

                                                @if (in_array($job->status, ['draft', 'needs_revision'], true))
                                                    <form method="POST" action="{{ route('employer.jobs.submit', $job) }}" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                            class="px-3 py-1.5 rounded-full text-xs font-bold bg-[#2A81CB] text-white hover:bg-[#142B47] transition">
                                                            Gửi duyệt
                                                        </button>
                                                    </form>
                                                @endif

                                                <form method="POST" action="{{ route('employer.jobs.destroy', $job) }}"
                                                    onsubmit="return confirm('Bạn chắc chắn muốn xóa tin tuyển dụng này?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="px-3 py-1.5 rounded-full text-xs font-bold text-rose-600 hover:bg-rose-50 transition">
                                                        Xóa
                                                    </button>
                                                </form>
                                            </div>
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
        @endif
    </div>
</x-app-layout>

<x-app-layout>
    <div class="hyperos-container py-6">
        <div class="max-w-5xl mx-auto space-y-6">

            {{-- Preview Top Bar --}}
            <div class="bg-[#142B47] text-white rounded-[24px] p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-lg">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#2A81CB] text-white mb-2">
                        Chế độ xem trước • CVMOI
                    </span>
                    <p class="text-sm text-slate-200">
                        Đây là giao diện hiển thị nội dung tin tuyển dụng trước khi gửi Admin duyệt.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('employer.jobs.index') }}"
                        class="px-4 py-2 rounded-full text-xs font-bold bg-white/10 hover:bg-white/20 text-white transition">
                        Danh sách tin
                    </a>
                    @if (! in_array($job->status, ['banned', 'rejected'], true))
                        <a href="{{ route('employer.jobs.edit', $job) }}"
                            class="px-4 py-2 rounded-full text-xs font-bold bg-white text-[#142B47] hover:bg-[#E6F0FA] transition">
                            Chỉnh sửa
                        </a>
                    @endif
                    @if (in_array($job->status, ['draft', 'needs_revision'], true))
                        <form method="POST" action="{{ route('employer.jobs.submit', $job) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-hyper-primary text-xs !min-h-[38px] !py-2">
                                Gửi duyệt ngay
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Job Header Card --}}
            <div class="glass-card p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5 mb-2">
                            @include('employer.jobs._status_badge', ['status' => $job->status])
                            <span class="hyper-tag hyper-tag-primary">
                                {{ $job->category }}
                            </span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#142B47]">{{ $job->title }}</h1>
                        <p class="text-sm font-bold text-[#2A81CB] mt-1">{{ $company->company_name }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6 pt-6 border-t border-white/70">
                    <div class="glass-inner p-3.5">
                        <div class="text-xs font-semibold text-[#142B47]/65">Mức lương</div>
                        <div class="text-sm font-extrabold text-[#2A81CB] mt-0.5">
                            @if ($job->salary_min && $job->salary_max)
                                {{ number_format((float) $job->salary_min) }} - {{ number_format((float) $job->salary_max) }} {{ $job->currency }}
                            @elseif ($job->salary_min)
                                Từ {{ number_format((float) $job->salary_min) }} {{ $job->currency }}
                            @elseif ($job->salary_max)
                                Đến {{ number_format((float) $job->salary_max) }} {{ $job->currency }}
                            @else
                                Thỏa thuận
                            @endif
                        </div>
                    </div>

                    <div class="glass-inner p-3.5">
                        <div class="text-xs font-semibold text-[#142B47]/65">Địa điểm</div>
                        <div class="text-sm font-extrabold text-[#142B47] mt-0.5">{{ $job->location }}</div>
                    </div>

                    <div class="glass-inner p-3.5">
                        <div class="text-xs font-semibold text-[#142B47]/65">Hình thức / Cấp bậc</div>
                        <div class="text-sm font-extrabold text-[#142B47] mt-0.5">
                            {{ $job->employment_type ?: 'Chưa cập nhật' }}
                            @if ($job->job_level)
                                • {{ $job->job_level }}
                            @endif
                        </div>
                    </div>

                    <div class="glass-inner p-3.5">
                        <div class="text-xs font-semibold text-[#142B47]/65">Số lượng • Hạn nộp</div>
                        <div class="text-sm font-extrabold text-[#142B47] mt-0.5">
                            {{ $job->quantity }} người • {{ \Illuminate\Support\Carbon::parse($job->deadline)->format('d/m/Y') }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Job Details --}}
            <div class="glass-card p-6 sm:p-8 space-y-6">
                <div>
                    <h2 class="text-lg font-extrabold text-[#142B47] mb-2">Mô tả công việc</h2>
                    <div class="text-sm text-[#142B47]/85 leading-relaxed whitespace-pre-line">{{ $job->description }}</div>
                </div>

                @if ($job->requirements)
                    <div class="pt-5 border-t border-white/70">
                        <h2 class="text-lg font-extrabold text-[#142B47] mb-2">Yêu cầu ứng viên</h2>
                        <div class="text-sm text-[#142B47]/85 leading-relaxed whitespace-pre-line">{{ $job->requirements }}</div>
                    </div>
                @endif

                @if ($job->benefits)
                    <div class="pt-5 border-t border-white/70">
                        <h2 class="text-lg font-extrabold text-[#142B47] mb-2">Quyền lợi & Phúc lợi</h2>
                        <div class="text-sm text-[#142B47]/85 leading-relaxed whitespace-pre-line">{{ $job->benefits }}</div>
                    </div>
                @endif

                @if ($job->skills)
                    <div class="pt-5 border-t border-white/70">
                        <h2 class="text-lg font-extrabold text-[#142B47] mb-3">Kỹ năng</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach (array_filter(array_map('trim', explode(',', $job->skills))) as $skill)
                                <span class="hyper-tag hyper-tag-primary">
                                    {{ $skill }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Tin nhắn / Phản hồi từ Quản trị viên (chỉ hiển thị cho Nhà tuyển dụng) --}}
            @if (Auth::user()?->isEmployer() && isset($moderationLogs) && $moderationLogs->isNotEmpty())
                @php
                    $actionMeta = [
                        'approve_job' => ['label' => 'Đã duyệt', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                        'request_revision_job' => ['label' => 'Yêu cầu chỉnh sửa', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
                        'reject_job' => ['label' => 'Từ chối', 'badge' => 'bg-rose-50 text-rose-700 border-rose-200'],
                        'ban_job' => ['label' => 'Đã khóa', 'badge' => 'bg-slate-100 text-slate-700 border-slate-300'],
                    ];
                @endphp
                <div class="glass-card p-6 sm:p-8 border border-[#2A81CB]/25">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <h2 class="text-lg font-extrabold text-[#142B47] flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#2A81CB] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                            <span>Tin nhắn từ Quản trị viên</span>
                        </h2>
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-[#EAF2FA] text-[#2A81CB]">
                            Chỉ hiển thị cho Nhà tuyển dụng
                        </span>
                    </div>

                    <div class="space-y-3">
                        @foreach ($moderationLogs as $log)
                            @php
                                $meta = $actionMeta[$log->action] ?? ['label' => 'Phản hồi kiểm duyệt', 'badge' => 'bg-slate-50 text-slate-700 border-slate-200'];
                            @endphp
                            <div class="glass-inner p-4 rounded-[18px] border border-white/80">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $meta['badge'] }}">
                                        {{ $meta['label'] }}
                                    </span>
                                    <span class="text-xs font-semibold text-[#142B47]/60">
                                        {{ $log->created_at?->format('d/m/Y H:i') }}
                                    </span>
                                </div>
                                <p class="text-sm text-[#142B47] leading-relaxed whitespace-pre-line">{{ $log->reason }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

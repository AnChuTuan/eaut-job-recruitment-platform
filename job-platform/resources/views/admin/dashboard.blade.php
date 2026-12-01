@extends('layouts.admin')

@section('title', 'Admin Dashboard - Thống Kê & Xu Hướng')
@section('page_title', 'Bảng điều khiển & Phân tích xu hướng')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="glass-banner p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="hyper-tag hyper-tag-primary mb-2">Hệ thống đo lường thời gian thực</span>
            <h1 class="text-2xl font-extrabold text-[#142B47]">Bảng điều khiển Quản trị viên (Dashboard)</h1>
            <p class="text-sm text-[#142B47]/70 mt-1">Hệ thống đo lường các chỉ số cốt lõi và biểu đồ xu hướng theo thời gian thực.</p>
        </div>
        <div class="shrink-0">
            <a href="{{ route('admin.users.index') }}" class="btn-hyper-primary text-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <span>Quản lý người dùng</span>
            </a>
        </div>
    </div>

    <!-- NHÁNH 1: XEM CHỈ SỐ TỔNG QUAN -->
    <div>
        <div class="flex items-center space-x-2.5 mb-4">
            <span class="w-2 h-6 bg-[#2A81CB] rounded-full"></span>
            <h2 class="text-lg font-extrabold text-[#142B47]">1. Chỉ số tổng quan hệ thống</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="glass-card glass-card-interactive p-5">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#142B47]/65 uppercase tracking-wider">Tổng số Candidate</span>
                    <div class="w-9 h-9 bg-[#EAF2FA] text-[#2A81CB] rounded-[12px] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-[#2A81CB] mt-2">{{ $metrics['total_candidates'] }}</p>
                <p class="text-xs text-[#142B47]/60 mt-1">Ứng viên đã đăng ký</p>
            </div>

            <div class="glass-card glass-card-interactive p-5">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#142B47]/65 uppercase tracking-wider">Tổng số Employer</span>
                    <div class="w-9 h-9 bg-[#E1EEFA] text-[#142B47] rounded-[12px] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-[#142B47] mt-2">{{ $metrics['total_employers'] }}</p>
                <p class="text-xs text-[#142B47]/60 mt-1">Nhà tuyển dụng / Doanh nghiệp</p>
            </div>

            <div class="glass-card glass-card-interactive p-5">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#142B47]/65 uppercase tracking-wider">Job Post đang hoạt động</span>
                    <div class="w-9 h-9 bg-emerald-50 text-emerald-600 rounded-[12px] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $metrics['active_jobs'] }}</p>
                <p class="text-xs text-emerald-700 font-semibold mt-1">Đã duyệt & Đang mở tuyển</p>
            </div>

            <div class="glass-card glass-card-interactive p-5">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#142B47]/65 uppercase tracking-wider">Job Post chờ duyệt</span>
                    <div class="w-9 h-9 bg-amber-50 text-amber-600 rounded-[12px] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $metrics['pending_jobs'] }}</p>
                <p class="text-xs text-amber-700 font-semibold mt-1">Cần Admin xét duyệt</p>
            </div>

            <div class="glass-card glass-card-interactive p-5">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#142B47]/65 uppercase tracking-wider">Tổng lượt Application</span>
                    <div class="w-9 h-9 bg-rose-50 text-rose-600 rounded-[12px] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-rose-600 mt-2">{{ $metrics['total_applications'] }}</p>
                <p class="text-xs text-[#142B47]/60 mt-1">Hồ sơ ứng tuyển đã nộp</p>
            </div>
        </div>
    </div>

    <!-- NHÁNH 2: BIỂU ĐỒ XU HƯỚNG -->
    <div>
        <div class="flex items-center space-x-2.5 mb-4">
            <span class="w-2 h-6 bg-[#2A81CB] rounded-full"></span>
            <h2 class="text-lg font-extrabold text-[#142B47]">2. Biểu đồ phân tích xu hướng</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 glass-card p-6">
                <div class="mb-4">
                    <h3 class="text-sm font-extrabold text-[#142B47] flex items-center">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#2A81CB] mr-2"></span>
                        Biểu đồ tăng trưởng người dùng theo thời gian
                    </h3>
                    <p class="text-xs text-[#142B47]/60 mt-0.5">So sánh tốc độ gia tăng giữa Ứng viên (Candidate) và Nhà tuyển dụng (Employer) 6 tháng qua</p>
                </div>
                <div class="relative h-72">
                    <canvas id="userGrowthChart"></canvas>
                </div>
            </div>

            <div class="glass-card p-6">
                <div class="mb-4">
                    <h3 class="text-sm font-extrabold text-[#142B47] flex items-center">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 mr-2"></span>
                        Biểu đồ tỷ lệ phân bố ngành nghề
                    </h3>
                    <p class="text-xs text-[#142B47]/60 mt-0.5">Tỷ trọng các nhóm ngành có nhu cầu tuyển dụng</p>
                </div>
                <div class="relative h-72 flex items-center justify-center">
                    <canvas id="industryDistributionChart"></canvas>
                </div>
            </div>

            <div class="lg:col-span-3 glass-card p-6">
                <div class="mb-4">
                    <h3 class="text-sm font-extrabold text-[#142B47] flex items-center">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 mr-2"></span>
                        Biểu đồ số lượng tin tuyển dụng theo thời gian
                    </h3>
                    <p class="text-xs text-[#142B47]/60 mt-0.5">Xu hướng đăng tin tuyển dụng mới của các doanh nghiệp qua từng tháng</p>
                </div>
                <div class="relative h-64">
                    <canvas id="jobTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- PHẦN HỖ TRỢ: NHẬT KÝ HOẠT ĐỘNG & THÀNH VIÊN MỚI -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 glass-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-extrabold text-[#142B47] flex items-center">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#142B47] mr-2"></span>
                    Nhật ký kiểm duyệt của Quản trị viên (Audit Logs)
                </h3>
                <span class="text-xs text-[#142B47]/60">Ghi nhận vi phạm & phân quyền</span>
            </div>

            @if($recentAuditLogs->isEmpty())
                <div class="text-center py-8 text-[#142B47]/55 text-xs">Chưa có nhật ký hoạt động nào.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="hyperos-table min-w-full text-left text-xs divide-y divide-white/60">
                        <thead class="font-bold uppercase">
                            <tr>
                                <th class="py-2.5 px-3">Admin</th>
                                <th class="py-2.5 px-3">Hành động</th>
                                <th class="py-2.5 px-3">Đối tượng</th>
                                <th class="py-2.5 px-3">Lý do</th>
                                <th class="py-2.5 px-3">Thời gian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/50">
                            @foreach($recentAuditLogs as $log)
                                <tr>
                                    <td class="py-2.5 px-3 font-bold text-[#142B47]">{{ $log->admin?->name ?? 'Admin #'.$log->admin_id }}</td>
                                    <td class="py-2.5 px-3">
                                        @if($log->action === 'ban' || $log->action === 'ban_job')
                                            <span class="px-2 py-0.5 rounded-full font-bold bg-rose-100 text-rose-800">{{ $log->action === 'ban_job' ? 'Khóa tin' : 'Cấm (Ban)' }}</span>
                                        @elseif($log->action === 'suspend')
                                            <span class="px-2 py-0.5 rounded-full font-bold bg-amber-100 text-amber-800">Tạm khóa</span>
                                        @elseif($log->action === 'reactivate' || $log->action === 'active' || $log->action === 'approve_job')
                                            <span class="px-2 py-0.5 rounded-full font-bold bg-emerald-100 text-emerald-800">{{ $log->action === 'approve_job' ? 'Duyệt tin' : 'Kích hoạt' }}</span>
                                        @elseif($log->action === 'reject_job')
                                            <span class="px-2 py-0.5 rounded-full font-bold bg-rose-100 text-rose-800">Từ chối tin</span>
                                        @elseif($log->action === 'request_revision_job')
                                            <span class="px-2 py-0.5 rounded-full font-bold bg-amber-100 text-amber-800">Yêu cầu sửa</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full font-bold bg-[#EAF2FA] text-[#142B47]">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3 text-[#142B47]/75">{{ $log->target_type }} #{{ $log->target_id }}</td>
                                    <td class="py-2.5 px-3 text-[#142B47]/65 truncate max-w-xs" title="{{ $log->reason }}">{{ $log->reason ?? '—' }}</td>
                                    <td class="py-2.5 px-3 text-[#142B47]/55">{{ $log->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="glass-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-extrabold text-[#142B47] flex items-center">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 mr-2"></span>
                    Thành viên mới gia nhập
                </h3>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-[#2A81CB] hover:underline">Xem tất cả</a>
            </div>

            <div class="space-y-3">
                @foreach($latestUsers as $u)
                    <div class="glass-inner flex items-center justify-between p-3 hover:bg-[#E6F0FA] transition">
                        <div class="flex items-center space-x-2.5">
                            <div class="w-8 h-8 rounded-full bg-[#2A81CB] text-white font-bold flex items-center justify-center text-xs shrink-0">
                                {{ mb_strtoupper(mb_substr($u->name, 0, 1, 'UTF-8'), 'UTF-8') }}
                            </div>
                            <div>
                                <a href="{{ route('admin.users.show', $u) }}" class="text-xs font-bold text-[#142B47] hover:text-[#2A81CB] block truncate max-w-[130px]">
                                    {{ $u->name }}
                                </a>
                                <p class="text-[11px] text-[#142B47]/60 truncate max-w-[130px]">{{ $u->email }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-0.5 text-[11px] font-bold rounded-full {{ $u->role === 'employer' ? 'bg-purple-100 text-purple-700' : ($u->role === 'admin' ? 'bg-rose-100 text-rose-700' : 'bg-[#E1EEFA] text-[#2A81CB]') }}">
                            {{ ucfirst($u->role) }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chartData = @json($chartData);

        const ctxUser = document.getElementById('userGrowthChart').getContext('2d');
        new Chart(ctxUser, {
            type: 'line',
            data: {
                labels: chartData.months,
                datasets: [
                    {
                        label: 'Ứng viên (Candidate)',
                        data: chartData.candidate_growth,
                        borderColor: '#2A81CB',
                        backgroundColor: 'rgba(42, 129, 203, 0.14)',
                        tension: 0.35,
                        fill: true,
                        pointBackgroundColor: '#2A81CB',
                        pointRadius: 4,
                    },
                    {
                        label: 'Nhà tuyển dụng (Employer)',
                        data: chartData.employer_growth,
                        borderColor: '#142B47',
                        backgroundColor: 'rgba(20, 43, 71, 0.08)',
                        tension: 0.35,
                        fill: true,
                        pointBackgroundColor: '#142B47',
                        pointRadius: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { font: { size: 12, family: 'Montserrat' } }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 }
                    }
                }
            }
        });

        const ctxJob = document.getElementById('jobTrendChart').getContext('2d');
        new Chart(ctxJob, {
            type: 'bar',
            data: {
                labels: chartData.months,
                datasets: [{
                    label: 'Số lượng tin đăng tuyển mới',
                    data: chartData.job_trends,
                    backgroundColor: 'rgba(42, 129, 203, 0.78)',
                    borderColor: '#2A81CB',
                    borderWidth: 1,
                    borderRadius: 10,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { font: { size: 12, family: 'Montserrat' } }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 }
                    }
                }
            }
        });

        const industryCanvas = document.getElementById('industryDistributionChart');
        if (chartData.category_labels && chartData.category_labels.length > 0) {
            new Chart(industryCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: chartData.category_labels,
                    datasets: [{
                        data: chartData.category_counts,
                        backgroundColor: [
                            '#2A81CB',
                            '#142B47',
                            '#5FA3E5',
                            '#10b981',
                            '#f59e0b',
                            '#9EB4CF',
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { font: { size: 11, family: 'Montserrat' }, boxWidth: 12 }
                        }
                    },
                    cutout: '62%',
                }
            });
        } else if (industryCanvas && industryCanvas.parentElement) {
            industryCanvas.parentElement.innerHTML = '<p class="text-xs text-[#142B47]/55 text-center">Chưa có dữ liệu tin tuyển dụng theo ngành nghề.</p>';
        }
    });
</script>
@endsection

@extends('layouts.admin')

@section('title', 'Hồ Sơ & Quản Trị Người Dùng #' . $user->id)
@section('page_title', 'Chi tiết tài khoản #' . $user->id)

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Back button -->
    <div class="glass-banner p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.users.index') }}" class="w-10 h-10 rounded-full bg-white/85 border border-white text-[#142B47] hover:text-[#2A81CB] flex items-center justify-center transition shadow-sm" title="Quay lại danh sách">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-extrabold text-[#142B47]">{{ $user->name }}</h1>
                <p class="text-xs text-[#142B47]/65">Mã tài khoản: #{{ $user->id }} • Tham gia từ: {{ $user->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div>
            @if($user->account_status === 'active')
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                    ● Trạng thái: Hoạt động (Active)
                </span>
            @elseif($user->account_status === 'suspended')
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                    ▲ Trạng thái: Tạm khóa (Suspended)
                </span>
            @else
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                    ✕ Trạng thái: Cấm vĩnh viễn (Banned)
                </span>
            @endif
        </div>
    </div>

    <!-- 2 Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- LEFT COLUMN -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Account Info Card -->
            <div class="glass-card p-6">
                <h2 class="text-base font-extrabold text-[#142B47] mb-4 pb-2 border-b border-white/70 flex items-center justify-between">
                    <span>Thông tin tài khoản</span>
                    <span class="text-xs text-[#142B47]/55 font-medium">Cập nhật lần cuối: {{ $user->updated_at->diffForHumans() }}</span>
                </h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="glass-inner p-3.5">
                        <dt class="text-xs text-[#142B47]/60">Họ và tên</dt>
                        <dd class="font-bold text-[#142B47] mt-0.5">{{ $user->name }}</dd>
                    </div>
                    <div class="glass-inner p-3.5">
                        <dt class="text-xs text-[#142B47]/60">Địa chỉ Email</dt>
                        <dd class="font-semibold text-[#142B47] mt-0.5">{{ $user->email }}</dd>
                    </div>
                    <div class="glass-inner p-3.5">
                        <dt class="text-xs text-[#142B47]/60">Số điện thoại</dt>
                        <dd class="font-semibold text-[#142B47] mt-0.5">{{ $user->phone ?? 'Chưa cập nhật SĐT' }}</dd>
                    </div>
                    <div class="glass-inner p-3.5">
                        <dt class="text-xs text-[#142B47]/60">Vai trò (Role)</dt>
                        <dd class="font-bold mt-0.5">
                            @if($user->role === 'admin')
                                <span class="text-rose-600">Quản trị viên</span>
                            @elseif($user->role === 'employer')
                                <span class="text-purple-700">Nhà tuyển dụng</span>
                            @else
                                <span class="text-[#2A81CB]">Ứng viên</span>
                            @endif
                        </dd>
                    </div>
                    <div class="glass-inner p-3.5">
                        <dt class="text-xs text-[#142B47]/60">Trạng thái xác thực Email / Danh tính</dt>
                        <dd class="mt-0.5">
                            @if($user->email_verified_at)
                                <span class="text-xs font-bold text-emerald-600">✓ Đã xác thực ({{ $user->email_verified_at->format('d/m/Y H:i') }})</span>
                            @else
                                <span class="text-xs font-bold text-amber-600">Chưa xác thực</span>
                            @endif
                        </dd>
                    </div>
                    <div class="glass-inner p-3.5">
                        <dt class="text-xs text-[#142B47]/60">Mật khẩu</dt>
                        <dd class="text-xs text-[#142B47]/55 mt-0.5 italic">
                            •••••••• (Mã hóa một chiều Bcrypt - Admin không thể xem)
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Role Context: Candidate Profile -->
            @if($user->isCandidate())
                <div class="glass-card p-6">
                    <h2 class="text-base font-extrabold text-[#142B47] mb-4 pb-2 border-b border-white/70 flex items-center justify-between">
                        <span>Hồ sơ ứng viên (Candidate Profile)</span>
                        <span class="hyper-tag hyper-tag-primary">Số lượt ứng tuyển: {{ $user->applications_count ?? 0 }}</span>
                    </h2>
                    @if($user->candidateProfile)
                        <div class="space-y-3 text-sm">
                            <div>
                                <span class="text-xs text-[#142B47]/60 font-semibold">Tóm tắt nghề nghiệp:</span>
                                <p class="mt-1 text-[#142B47] glass-inner p-3.5">{{ $user->candidateProfile->career_summary ?? 'Chưa có thông tin.' }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-[#142B47]/60 font-semibold">Kỹ năng chuyên môn:</span>
                                <p class="mt-1 text-[#2A81CB] font-bold">{{ $user->candidateProfile->skills ?? 'Chưa cập nhật' }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-[#142B47]/60 font-semibold">Học vấn & Bằng cấp:</span>
                                <p class="mt-1 text-[#142B47]/80">{{ $user->candidateProfile->education ?? 'Chưa cập nhật' }}</p>
                            </div>
                        </div>
                    @else
                        <p class="text-sm text-[#142B47]/55">Ứng viên chưa khởi tạo hồ sơ trực tuyến.</p>
                    @endif
                </div>
            @endif

            <!-- Role Context: Employer Company -->
            @if($user->isEmployer())
                <div class="glass-card p-6">
                    <h2 class="text-base font-extrabold text-[#142B47] mb-4 pb-2 border-b border-white/70 flex items-center justify-between">
                        <span>Thông tin Doanh nghiệp</span>
                        @if($user->company)
                            <span class="text-xs px-3 py-1 rounded-full font-bold {{ $user->company->verification_status === 'verified' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                Xác thực: {{ strtoupper($user->company->verification_status) }}
                            </span>
                        @endif
                    </h2>
                    @if($user->company)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div class="glass-inner p-3.5">
                                <span class="text-xs text-[#142B47]/60">Tên công ty:</span>
                                <p class="font-bold text-[#142B47]">{{ $user->company->company_name }}</p>
                            </div>
                            <div class="glass-inner p-3.5">
                                <span class="text-xs text-[#142B47]/60">Mã số thuế:</span>
                                <p class="font-mono text-[#142B47]">{{ $user->company->tax_code ?? 'Chưa cập nhật' }}</p>
                            </div>
                            <div class="glass-inner p-3.5">
                                <span class="text-xs text-[#142B47]/60">Lĩnh vực:</span>
                                <p class="text-[#142B47]">{{ $user->company->industry ?? 'Chưa cập nhật' }}</p>
                            </div>
                            <div class="glass-inner p-3.5">
                                <span class="text-xs text-[#142B47]/60">Tin tuyển dụng:</span>
                                <p class="font-bold text-[#2A81CB]">{{ $user->company->jobs->count() }} tin đăng</p>
                            </div>
                        </div>
                    @else
                        <p class="text-sm text-[#142B47]/55">Nhà tuyển dụng chưa thiết lập thông tin công ty.</p>
                    @endif
                </div>
            @endif

            <!-- Audit Logs History -->
            <div class="glass-card p-6">
                <h2 class="text-base font-extrabold text-[#142B47] mb-4 pb-2 border-b border-white/70 flex items-center justify-between">
                    <span class="flex items-center">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#2A81CB] mr-2"></span>
                        Nhật ký thao tác nghiệp vụ (Audit Log History)
                    </span>
                    <span class="text-xs text-[#142B47]/55">{{ $user->auditLogsReceived->count() }} sự kiện</span>
                </h2>

                @if($user->auditLogsReceived->isEmpty())
                    <p class="text-sm text-[#142B47]/55 py-3 text-center">Chưa có bản ghi nhật ký kiểm duyệt nào cho tài khoản này.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="hyperos-table min-w-full text-left text-xs divide-y divide-white/60">
                            <thead>
                                <tr class="font-extrabold uppercase">
                                    <th class="py-2.5 px-3">Quản trị viên</th>
                                    <th class="py-2.5 px-3">Hành động</th>
                                    <th class="py-2.5 px-3">Chi tiết & Lý do</th>
                                    <th class="py-2.5 px-3">Thời điểm</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/50">
                                @foreach($user->auditLogsReceived as $log)
                                    <tr>
                                        <td class="py-2.5 px-3 font-bold text-[#142B47]">
                                            {{ $log->admin?->name ?? 'Admin #'.$log->admin_id }}
                                        </td>
                                        <td class="py-2.5 px-3">
                                            @if($log->action === 'warn')
                                                <span class="px-2 py-0.5 rounded-full font-bold bg-yellow-100 text-yellow-800">Cảnh cáo</span>
                                            @elseif($log->action === 'suspend')
                                                <span class="px-2 py-0.5 rounded-full font-bold bg-amber-100 text-amber-800">Tạm khóa</span>
                                            @elseif($log->action === 'ban')
                                                <span class="px-2 py-0.5 rounded-full font-bold bg-rose-100 text-rose-800">Cấm vĩnh viễn</span>
                                            @elseif($log->action === 'reactivate')
                                                <span class="px-2 py-0.5 rounded-full font-bold bg-emerald-100 text-emerald-800">Kích hoạt lại</span>
                                            @elseif($log->action === 'send_password_reset')
                                                <span class="px-2 py-0.5 rounded-full font-bold bg-[#E1EEFA] text-[#2A81CB]">Gửi link reset</span>
                                            @elseif($log->action === 'manual_verify')
                                                <span class="px-2 py-0.5 rounded-full font-bold bg-purple-100 text-purple-800">Xác minh thủ công</span>
                                            @elseif($log->action === 'update_login_email')
                                                <span class="px-2 py-0.5 rounded-full font-bold bg-[#EAF2FA] text-[#142B47]">Đổi email</span>
                                            @elseif($log->action === 'unmask_sensitive_data')
                                                <span class="px-2 py-0.5 rounded-full font-bold bg-slate-100 text-slate-700">Mở che dữ liệu</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full font-bold bg-gray-100 text-gray-800">{{ $log->action }}</span>
                                            @endif
                                        </td>
                                        <td class="py-2.5 px-3 text-[#142B47]/80 max-w-sm truncate" title="{{ $log->reason }}">
                                            {{ $log->reason ?? '—' }}
                                        </td>
                                        <td class="py-2.5 px-3 text-[#142B47]/55 whitespace-nowrap">
                                            {{ $log->created_at->format('d/m/Y H:i') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- RIGHT COLUMN -->
        <div class="space-y-6">
            @if($user->isAdmin() && $user->id !== auth()->id())
                <div class="glass-card p-6 text-xs text-[#142B47]/70">
                    <p class="font-extrabold text-[#142B47] mb-1">Quy định bảo mật:</p>
                    Không thể thực hiện kiểm duyệt hoặc khôi phục đối với tài khoản có quyền Quản trị viên (đặc quyền ngang hoặc cao hơn).
                </div>
            @elseif($user->id === auth()->id())
                <div class="glass-card p-6 text-xs text-[#142B47]/70">
                    <p class="font-extrabold text-[#142B47] mb-1">Tài khoản hiện tại:</p>
                    Bạn đang đăng nhập bằng tài khoản này. Không thể thao tác kiểm duyệt trên chính mình.
                </div>
            @else
                <div class="glass-card overflow-hidden" x-data="{ tab: 'moderate' }">
                    <div class="flex border-b border-white/70 bg-[#EAF2FA]/60 text-xs font-extrabold">
                        <button type="button" @click="tab = 'moderate'"
                                :class="tab === 'moderate' ? 'bg-white/90 text-[#2A81CB] border-b-2 border-[#2A81CB]' : 'text-[#142B47]/65 hover:text-[#142B47]'"
                                class="flex-1 py-3.5 px-4 text-center transition">
                            Kiểm duyệt (Moderate)
                        </button>
                        <button type="button" @click="tab = 'recovery'"
                                :class="tab === 'recovery' ? 'bg-white/90 text-[#2A81CB] border-b-2 border-[#2A81CB]' : 'text-[#142B47]/65 hover:text-[#142B47]'"
                                class="flex-1 py-3.5 px-4 text-center transition">
                            Khôi phục (Recovery)
                        </button>
                    </div>

                    <!-- TAB 1: MODERATE ACCOUNT -->
                    <div x-show="tab === 'moderate'" class="p-6">
                        <h3 class="text-sm font-extrabold text-[#142B47] mb-1">Kiểm duyệt trạng thái tài khoản</h3>
                        <p class="text-xs text-[#142B47]/65 mb-4">Áp dụng các chế tài cảnh cáo, tạm khóa, cấm vĩnh viễn hoặc kích hoạt lại.</p>

                        <form method="POST" action="{{ route('admin.users.moderate', $user) }}" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-[#142B47] mb-1">Thao tác kiểm duyệt *</label>
                                <select name="action" id="actionSelect" onchange="checkDuration()" required class="hyper-select text-xs">
                                    @if($user->account_status === 'active')
                                        <option value="suspend" selected>1. Tạm khóa (Suspend) - Khóa tài khoản</option>
                                        <option value="ban">2. Cấm vĩnh viễn (Ban) - Khóa vĩnh viễn</option>
                                        <option value="warn">3. Cảnh cáo (Warn) - Nhắc nhở (giữ nguyên hoạt động)</option>
                                    @else
                                        <option value="reactivate" selected>1. Kích hoạt lại (Reactivate) - Mở khóa tài khoản</option>
                                        <option value="ban" {{ $user->account_status === 'banned' ? 'selected' : '' }}>2. Cấm vĩnh viễn (Ban)</option>
                                        <option value="suspend" {{ $user->account_status === 'suspended' ? 'selected' : '' }}>3. Tạm khóa (Suspend)</option>
                                        <option value="warn">4. Cảnh cáo (Warn)</option>
                                    @endif
                                </select>
                            </div>

                            <div id="durationDiv">
                                <label class="block text-xs font-bold text-[#142B47] mb-1">Thời hạn tạm khóa</label>
                                <select name="duration" class="hyper-select text-xs">
                                    <option value="3_days">3 ngày</option>
                                    <option value="7_days" selected>7 ngày</option>
                                    <option value="14_days">14 ngày</option>
                                    <option value="30_days">30 ngày</option>
                                    <option value="indefinite">Không thời hạn</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-[#142B47] mb-1">Lý do kiểm duyệt (Tùy chọn)</label>
                                <textarea name="reason" rows="3" placeholder="Nhập lý do cụ thể (nếu có) để lưu vào Audit Log..." class="hyper-textarea text-xs"></textarea>
                            </div>

                            <button type="submit" class="btn-hyper-primary w-full text-xs">
                                Xác nhận kiểm duyệt & Ghi Audit Log
                            </button>
                        </form>
                    </div>

                    <!-- TAB 2: ASSIST ACCOUNT RECOVERY -->
                    <div x-show="tab === 'recovery'" class="p-6 space-y-5">
                        <div class="border-b border-white/70 pb-2">
                            <h3 class="text-sm font-extrabold text-[#142B47]">Hỗ trợ khôi phục tài khoản</h3>
                            <p class="text-xs text-[#142B47]/65 mt-0.5">Tất cả thao tác khôi phục bắt buộc phải có mã <strong>Support Ticket ID</strong> (VD: TK-10294).</p>
                        </div>

                        <div class="glass-inner p-4">
                            <h4 class="text-xs font-extrabold text-[#142B47] mb-1">1. Gửi liên kết đặt lại mật khẩu (A2)</h4>
                            <p class="text-[11px] text-[#142B47]/65 mb-3">Tạo token bảo mật đơn kỳ (Single-use token) và gửi tới email đăng ký của người dùng.</p>
                            <form method="POST" action="{{ route('admin.users.password-reset-link', $user) }}" class="space-y-2.5">
                                @csrf
                                <input type="text" name="ticket_id" required placeholder="Mã Support Ticket (VD: TK-10294)" class="hyper-input text-xs">
                                <button type="submit" class="btn-hyper-primary w-full text-xs !min-h-[40px] !py-2">
                                    Tạo Token & Gửi link Reset
                                </button>
                            </form>
                        </div>

                        <div class="glass-inner p-4">
                            <h4 class="text-xs font-extrabold text-[#142B47] mb-1">2. Xác minh danh tính thủ công (A3)</h4>
                            <p class="text-[11px] text-[#142B47]/65 mb-3">Xác thực danh tính người dùng/doanh nghiệp dựa trên giấy tờ khiếu nại.</p>
                            <form method="POST" action="{{ route('admin.users.manual-verify', $user) }}" class="space-y-2.5">
                                @csrf
                                <input type="text" name="ticket_id" required placeholder="Mã Support Ticket (VD: TK-10294)" class="hyper-input text-xs">
                                <textarea name="verification_notes" rows="2" required placeholder="Ghi chú đối soát tài liệu / giấy tờ..." class="hyper-textarea text-xs"></textarea>
                                <button type="submit" class="btn-hyper-secondary w-full text-xs !min-h-[40px] !py-2">
                                    Xác nhận danh tính thủ công
                                </button>
                            </form>
                        </div>

                        <div class="glass-inner p-4">
                            <h4 class="text-xs font-extrabold text-[#142B47] mb-1">3. Cập nhật Email đăng nhập (A4)</h4>
                            <p class="text-[11px] text-[#142B47]/65 mb-3">Hỗ trợ đổi email đăng nhập khi người dùng mất quyền truy cập hòm thư cũ.</p>
                            <form method="POST" action="{{ route('admin.users.update-email', $user) }}" class="space-y-2.5">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="ticket_id" required placeholder="Mã Support Ticket (VD: TK-10294)" class="hyper-input text-xs">
                                <input type="email" name="new_email" required placeholder="Email mới (chưa có trong hệ thống)" class="hyper-input text-xs">
                                <input type="text" name="reason" required placeholder="Lý do đổi email đăng nhập..." class="hyper-input text-xs">
                                <button type="submit" class="btn-hyper-primary w-full text-xs !min-h-[40px] !py-2">
                                    Cập nhật Email đăng nhập
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function checkDuration() {
        const val = document.getElementById('actionSelect').value;
        const durDiv = document.getElementById('durationDiv');
        if (durDiv) {
            durDiv.style.display = (val === 'suspend') ? 'block' : 'none';
        }
    }
    document.addEventListener('DOMContentLoaded', checkDuration);
</script>
@endsection

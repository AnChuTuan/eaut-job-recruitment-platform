@extends('layouts.admin')

@section('title', 'Quản Lý Tài Khoản Người Dùng')
@section('page_title', 'Quản lý tài khoản (Manage User Accounts)')

@section('content')
<div class="space-y-6">
    <!-- Header Title -->
    <div class="glass-banner p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="hyper-tag hyper-tag-primary mb-2">Quản trị hệ thống</span>
            <h1 class="text-2xl font-extrabold text-[#142B47]">Quản lý tài khoản người dùng</h1>
            <p class="text-sm text-[#142B47]/70 mt-1">Tìm kiếm, lọc, kiểm duyệt trạng thái (Moderate) và hỗ trợ khôi phục tài khoản (Account Recovery).</p>
        </div>
    </div>

    <!-- Quick Filter Tabs -->
    <div class="flex flex-wrap gap-2 pt-1">
        <a href="{{ route('admin.users.index') }}"
           class="px-4 py-2 rounded-full text-xs font-bold transition {{ !request('role') && !request('status') ? 'bg-[#2A81CB] text-white shadow-sm' : 'bg-white/75 border border-white text-[#142B47] hover:bg-[#E6F0FA]' }}">
            Tất cả ({{ $stats['total'] }})
        </a>
        <a href="{{ route('admin.users.index', ['role' => 'candidate']) }}"
           class="px-4 py-2 rounded-full text-xs font-bold transition {{ request('role') === 'candidate' ? 'bg-[#2A81CB] text-white shadow-sm' : 'bg-white/75 border border-white text-[#142B47] hover:bg-[#E6F0FA]' }}">
            Ứng viên ({{ $stats['candidate'] }})
        </a>
        <a href="{{ route('admin.users.index', ['role' => 'employer']) }}"
           class="px-4 py-2 rounded-full text-xs font-bold transition {{ request('role') === 'employer' ? 'bg-[#142B47] text-white shadow-sm' : 'bg-white/75 border border-white text-[#142B47] hover:bg-[#E6F0FA]' }}">
            Nhà tuyển dụng ({{ $stats['employer'] }})
        </a>
        <a href="{{ route('admin.users.index', ['role' => 'admin']) }}"
           class="px-4 py-2 rounded-full text-xs font-bold transition {{ request('role') === 'admin' ? 'bg-rose-600 text-white shadow-sm' : 'bg-white/75 border border-white text-[#142B47] hover:bg-[#E6F0FA]' }}">
            Admin ({{ $stats['admin'] }})
        </a>
        <a href="{{ route('admin.users.index', ['status' => 'suspended']) }}"
           class="px-4 py-2 rounded-full text-xs font-bold transition {{ request('status') === 'suspended' ? 'bg-amber-500 text-white shadow-sm' : 'bg-white/75 border border-white text-[#142B47] hover:bg-[#E6F0FA]' }}">
            Đang tạm khóa ({{ $stats['suspended'] }})
        </a>
        <a href="{{ route('admin.users.index', ['status' => 'banned']) }}"
           class="px-4 py-2 rounded-full text-xs font-bold transition {{ request('status') === 'banned' ? 'bg-rose-700 text-white shadow-sm' : 'bg-white/75 border border-white text-[#142B47] hover:bg-[#E6F0FA]' }}">
            Cấm vĩnh viễn ({{ $stats['banned'] }})
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="glass-card p-5">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label for="search" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">Tìm kiếm từ khóa</label>
                <div class="relative">
                    <input type="text" name="search" id="search" value="{{ is_scalar(request('search')) ? request('search') : '' }}"
                           placeholder="Nhập tên, email hoặc số điện thoại..."
                           class="hyper-input !pl-9">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#2A81CB]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label for="role" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">Vai trò (Role)</label>
                <select name="role" id="role" class="hyper-select">
                    <option value="">-- Tất cả vai trò --</option>
                    <option value="candidate" {{ request('role') === 'candidate' ? 'selected' : '' }}>Ứng viên (Candidate)</option>
                    <option value="employer" {{ request('role') === 'employer' ? 'selected' : '' }}>Nhà tuyển dụng (Employer)</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Quản trị viên (Admin)</option>
                </select>
            </div>

            <div>
                <label for="status" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">Trạng thái (Status)</label>
                <select name="status" id="status" class="hyper-select">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hoạt động (Active)</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Tạm khóa (Suspended)</option>
                    <option value="banned" {{ request('status') === 'banned' ? 'selected' : '' }}>Cấm vĩnh viễn (Banned)</option>
                </select>
            </div>

            <div class="md:col-span-4 flex items-center justify-end space-x-3 pt-2 border-t border-white/70">
                <a href="{{ route('admin.users.index') }}" class="btn-hyper-ghost text-xs !min-h-[40px] !py-2">
                    Xóa bộ lọc
                </a>
                <button type="submit" class="btn-hyper-primary text-xs !min-h-[40px] !py-2">
                    Lọc dữ liệu
                </button>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="hyperos-table-wrap">
        @if($users->isEmpty())
            <div class="p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-[#2A81CB]/50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-extrabold text-[#142B47]">Không tìm thấy tài khoản người dùng phù hợp</h3>
                <p class="mt-1 text-xs text-[#142B47]/65">Vui lòng kiểm tra lại từ khóa hoặc các điều kiện lọc đang chọn.</p>
                <div class="mt-4">
                    <a href="{{ route('admin.users.index') }}" class="btn-hyper-secondary text-xs">
                        Đặt lại tìm kiếm
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="hyperos-table min-w-full divide-y divide-white/60 text-left text-sm">
                    <thead class="text-xs font-extrabold uppercase tracking-wider">
                        <tr>
                            <th class="py-3.5 px-4">Tài khoản & ID</th>
                            <th class="py-3.5 px-4">Thông tin liên hệ</th>
                            <th class="py-3.5 px-4">Vai trò (Role)</th>
                            <th class="py-3.5 px-4">Trạng thái (Status)</th>
                            <th class="py-3.5 px-4">Ngày đăng ký</th>
                            <th class="py-3.5 px-4 text-right">Thao tác nghiệp vụ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/50">
                        @foreach($users as $user)
                            <tr>
                                <td class="py-4 px-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-full bg-[#EAF2FA] text-[#2A81CB] font-extrabold flex items-center justify-center flex-shrink-0 border border-white">
                                            {{ mb_strtoupper(mb_substr($user->name, 0, 1, 'UTF-8'), 'UTF-8') }}
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.users.show', $user) }}" class="font-bold text-[#142B47] hover:text-[#2A81CB] transition">
                                                {{ $user->name }}
                                            </a>
                                            <p class="text-xs text-[#142B47]/55">User ID: #{{ $user->id }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-4 text-xs">
                                    <p class="font-bold text-[#142B47]">{{ $user->email }}</p>
                                    <p class="text-[#142B47]/65 mt-0.5">{{ $user->phone ?? 'Chưa cập nhật SĐT' }}</p>
                                </td>

                                <td class="py-4 px-4">
                                    @if($user->role === 'admin')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                                            Quản trị viên
                                        </span>
                                    @elseif($user->role === 'employer')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800">
                                            Nhà tuyển dụng
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-[#E1EEFA] text-[#2A81CB]">
                                            Ứng viên
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 px-4">
                                    @if($user->account_status === 'active')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                            ● Hoạt động
                                        </span>
                                    @elseif($user->account_status === 'suspended')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                            ▲ Tạm khóa
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                                            ✕ Cấm vĩnh viễn
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 px-4 text-xs text-[#142B47]/70">
                                    {{ $user->created_at->format('d/m/Y') }}
                                    <span class="block text-[#142B47]/50 text-[11px]">{{ $user->created_at->diffForHumans() }}</span>
                                </td>

                                <td class="py-4 px-4 text-right space-x-1.5 whitespace-nowrap">
                                    <a href="{{ route('admin.users.show', $user) }}" class="inline-flex items-center px-3.5 py-1.5 bg-[#EAF2FA] hover:bg-[#E1EEFA] text-[#142B47] text-xs font-bold rounded-full transition" title="Xem hồ sơ & khôi phục">
                                        Chi tiết
                                    </a>

                                    @if(!$user->isAdmin())
                                        <button type="button"
                                                data-user-id="{{ $user->id }}"
                                                data-user-name="{{ $user->name }}"
                                                data-user-status="{{ $user->account_status }}"
                                                onclick="openModerateModal(this)"
                                                class="inline-flex items-center px-3.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-full transition" title="Kiểm duyệt trạng thái">
                                            Kiểm duyệt
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-white/60">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

<!-- MODAL KIỂM DUYỆT TÀI KHOẢN -->
<div id="moderateModal" class="fixed inset-0 z-50 hidden overflow-y-auto hyperos-modal-backdrop flex items-center justify-center p-4">
    <div class="glass-surface-strong rounded-[24px] max-w-md w-full overflow-hidden animate-hyperos-in">
        <form id="moderateForm" method="POST" action="">
            @csrf
            <div class="p-6">
                <h3 class="text-lg font-extrabold text-[#142B47] flex items-center gap-2">
                    <span class="w-8 h-8 rounded-[10px] bg-amber-100 text-amber-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                    </span>
                    <span>Kiểm duyệt tài khoản (Moderate Account)</span>
                </h3>
                <p class="text-xs text-[#142B47]/70 mt-1">
                    Thao tác trên tài khoản: <span id="modUserName" class="font-bold text-[#142B47]"></span>.
                </p>

                <div class="mt-4 space-y-4 text-left">
                    <div>
                        <label class="block text-xs font-bold text-[#142B47] mb-1">Hành động kiểm duyệt *</label>
                        <select name="action" id="modAction" onchange="toggleDurationField()" required class="hyper-select text-xs">
                            <option value="suspend">1. Tạm khóa (Suspend) - Vô hiệu hóa Session</option>
                            <option value="ban">2. Cấm vĩnh viễn (Ban) - Thu hồi toàn bộ quyền</option>
                            <option value="reactivate">3. Kích hoạt lại (Reactivate) - Mở khóa tài khoản</option>
                            <option value="warn">4. Cảnh cáo (Warn) - Gửi thông báo (giữ nguyên trạng thái)</option>
                        </select>
                    </div>

                    <div id="durationContainer">
                        <label class="block text-xs font-bold text-[#142B47] mb-1">Thời hạn tạm khóa</label>
                        <select name="duration" class="hyper-select text-xs">
                            <option value="3_days">3 ngày</option>
                            <option value="7_days" selected>7 ngày</option>
                            <option value="14_days">14 ngày</option>
                            <option value="30_days">30 ngày</option>
                            <option value="indefinite">Cho đến khi có quyết định mới</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#142B47] mb-1">Lý do kiểm duyệt (Tùy chọn)</label>
                        <textarea name="reason" rows="3" placeholder="Nhập lý do chi tiết để lưu Audit Log (tùy chọn)..." class="hyper-textarea text-xs"></textarea>
                    </div>

                    <p class="text-[11px] text-amber-800 bg-amber-50/90 p-3 rounded-[16px] border border-amber-200">
                        <strong>Lưu ý:</strong> Khi chọn Suspend hoặc Ban, toàn bộ phiên đăng nhập của người dùng sẽ bị vô hiệu hóa ngay lập tức. Thao tác được ghi vào Audit Log bất biến.
                    </p>
                </div>
            </div>

            <div class="px-6 py-4 bg-[#EAF2FA]/75 flex items-center justify-end space-x-2 border-t border-white/70">
                <button type="button" onclick="closeModerateModal()" class="btn-hyper-ghost text-xs !min-h-[40px] !py-2">
                    Hủy bỏ
                </button>
                <button type="submit" class="btn-hyper-primary text-xs !min-h-[40px] !py-2">
                    Xác nhận thực hiện
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModerateModal(button) {
        const userId = button.dataset.userId;
        const userName = button.dataset.userName;
        const currentStatus = button.dataset.userStatus;

        const modal = document.getElementById('moderateModal');
        const form = document.getElementById('moderateForm');
        document.getElementById('modUserName').textContent = userName;
        const baseUrl = "{{ url('admin/users') }}";
        form.action = `${baseUrl}/${encodeURIComponent(userId)}/moderate`;

        const actionSelect = document.getElementById('modAction');
        if (currentStatus === 'suspended' || currentStatus === 'banned') {
            actionSelect.value = 'reactivate';
        } else {
            actionSelect.value = 'suspend';
        }
        toggleDurationField();
        modal.classList.remove('hidden');
    }

    function closeModerateModal() {
        document.getElementById('moderateModal').classList.add('hidden');
    }

    document.getElementById('moderateModal')?.addEventListener('click', function (event) {
        if (event.target === this) {
            closeModerateModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModerateModal();
        }
    });

    function toggleDurationField() {
        const action = document.getElementById('modAction').value;
        const durationDiv = document.getElementById('durationContainer');
        if (action === 'suspend') {
            durationDiv.classList.remove('hidden');
        } else {
            durationDiv.classList.add('hidden');
        }
    }
</script>
@endsection

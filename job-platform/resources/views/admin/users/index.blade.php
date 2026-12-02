<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-extrabold leading-tight text-[#142B47]">
            Quản lý tài khoản người dùng
        </h2>
    </x-slot>

<div class="hyperos-container py-6 space-y-6">
    <!-- Filter Tabs & Search Toolbar -->
    @php
        $currentRole = $currentRole ?? (is_scalar(request('role')) ? (string) request('role') : '');
        $currentStatus = $currentStatus ?? (is_scalar(request('status')) ? (string) request('status') : '');
        $currentSearch = $currentSearch ?? (is_scalar(request('search')) ? trim((string) request('search')) : '');
        $currentSort = $currentSort ?? ($sort ?? 'id_desc');
        $sortQuery = $currentSort !== 'id_desc' ? ['sort' => $currentSort] : [];

        $quickTabs = [
            [
                'label' => 'Tất cả',
                'count' => $stats['total'],
                'role' => '',
                'status' => '',
                'url' => route('admin.users.index', $sortQuery),
                'active' => $currentRole === '' && $currentStatus === '',
            ],
            [
                'label' => 'Ứng viên',
                'count' => $stats['candidate'],
                'role' => 'candidate',
                'status' => '',
                'url' => route('admin.users.index', array_merge(['role' => 'candidate'], $sortQuery)),
                'active' => $currentRole === 'candidate' && $currentStatus === '',
            ],
            [
                'label' => 'Nhà tuyển dụng',
                'count' => $stats['employer'],
                'role' => 'employer',
                'status' => '',
                'url' => route('admin.users.index', array_merge(['role' => 'employer'], $sortQuery)),
                'active' => $currentRole === 'employer' && $currentStatus === '',
            ],
            [
                'label' => 'Admin',
                'count' => $stats['admin'],
                'role' => 'admin',
                'status' => '',
                'url' => route('admin.users.index', array_merge(['role' => 'admin'], $sortQuery)),
                'active' => $currentRole === 'admin' && $currentStatus === '',
            ],
            [
                'label' => 'Tạm khóa',
                'count' => $stats['suspended'],
                'role' => '',
                'status' => 'suspended',
                'url' => route('admin.users.index', array_merge(['status' => 'suspended'], $sortQuery)),
                'active' => $currentStatus === 'suspended',
            ],
            [
                'label' => 'Cấm vĩnh viễn',
                'count' => $stats['banned'],
                'role' => '',
                'status' => 'banned',
                'url' => route('admin.users.index', array_merge(['status' => 'banned'], $sortQuery)),
                'active' => $currentStatus === 'banned',
            ],
        ];
    @endphp

    <div class="glass-card p-4 sm:p-5 space-y-4">
        <div class="flex flex-wrap items-center gap-2" id="userQuickTabs">
            @foreach ($quickTabs as $tab)
                <a href="{{ $tab['url'] }}"
                   data-quick-tab
                   data-tab-role="{{ $tab['role'] }}"
                   data-tab-status="{{ $tab['status'] }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-xs font-bold transition {{ $tab['active'] ? 'bg-[#2A81CB] text-white shadow-sm' : 'bg-[#EAF2FA]/85 text-[#142B47] hover:bg-[#E6F0FA]' }}">
                    <span>{{ $tab['label'] }}</span>
                    <span data-tab-count class="px-1.5 py-0.5 rounded-full text-[11px] {{ $tab['active'] ? 'bg-white/20 text-white' : 'bg-white text-[#2A81CB]' }}">
                        {{ $tab['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <form id="userFilterForm" method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col lg:flex-row gap-3">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-[#2A81CB]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </span>
                <input type="text" name="search" id="search" value="{{ $currentSearch }}"
                       autocomplete="off"
                       placeholder="Tìm theo họ tên, email hoặc số điện thoại..."
                       class="hyper-input !pl-9 !pr-9">
                <span id="searchSpinner" class="hidden absolute inset-y-0 right-3 flex items-center text-[#2A81CB]">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                </span>
            </div>

            <select name="role" id="role" aria-label="Vai trò" class="hyper-select lg:w-44">
                <option value="">Tất cả vai trò</option>
                <option value="candidate" @selected($currentRole === 'candidate')>Ứng viên</option>
                <option value="employer" @selected($currentRole === 'employer')>Nhà tuyển dụng</option>
                <option value="admin" @selected($currentRole === 'admin')>Quản trị viên</option>
            </select>

            <select name="status" id="status" aria-label="Trạng thái" class="hyper-select lg:w-44">
                <option value="">Tất cả trạng thái</option>
                <option value="active" @selected($currentStatus === 'active')>Hoạt động</option>
                <option value="suspended" @selected($currentStatus === 'suspended')>Tạm khóa</option>
                <option value="banned" @selected($currentStatus === 'banned')>Cấm vĩnh viễn</option>
            </select>

            <select name="sort" id="sort" aria-label="Sắp xếp" class="hyper-select lg:w-44">
                <option value="id_desc" @selected($currentSort === 'id_desc')>Mới nhất (ID ↓)</option>
                <option value="id_asc" @selected($currentSort === 'id_asc')>Cũ nhất (ID ↑)</option>
                <option value="name_asc" @selected($currentSort === 'name_asc')>Tên A → Z</option>
                <option value="name_desc" @selected($currentSort === 'name_desc')>Tên Z → A</option>
            </select>
        </form>
    </div>

    <!-- Users Table -->
    <div id="usersTableContainer" class="hyperos-table-wrap transition-opacity duration-150">
        @include('admin.users._table')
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

    (function initRealtimeUserFilter() {
        const form = document.getElementById('userFilterForm');
        const searchInput = document.getElementById('search');
        const roleSelect = document.getElementById('role');
        const statusSelect = document.getElementById('status');
        const sortSelect = document.getElementById('sort');
        const tableContainer = document.getElementById('usersTableContainer');
        const spinner = document.getElementById('searchSpinner');
        const quickTabs = document.querySelectorAll('[data-quick-tab]');

        if (!form || !tableContainer) {
            return;
        }

        const baseUrl = form.getAttribute('action');
        let debounceTimer = null;
        let activeController = null;

        function buildFilterUrl() {
            const params = new URLSearchParams();
            const searchVal = searchInput.value.trim();
            const roleVal = roleSelect.value;
            const statusVal = statusSelect.value;
            const sortVal = sortSelect.value;

            if (searchVal !== '') params.set('search', searchVal);
            if (roleVal !== '') params.set('role', roleVal);
            if (statusVal !== '') params.set('status', statusVal);
            if (sortVal && sortVal !== 'id_desc') params.set('sort', sortVal);

            const qs = params.toString();
            return qs ? `${baseUrl}?${qs}` : baseUrl;
        }

        function syncQuickTabsState() {
            const roleVal = roleSelect.value;
            const statusVal = statusSelect.value;

            quickTabs.forEach((tab) => {
                const tabRole = tab.dataset.tabRole || '';
                const tabStatus = tab.dataset.tabStatus || '';
                const isActive = tabStatus !== ''
                    ? statusVal === tabStatus
                    : (statusVal === '' && roleVal === tabRole);

                tab.classList.toggle('bg-[#2A81CB]', isActive);
                tab.classList.toggle('text-white', isActive);
                tab.classList.toggle('shadow-sm', isActive);
                tab.classList.toggle('bg-[#EAF2FA]/85', !isActive);
                tab.classList.toggle('text-[#142B47]', !isActive);
                tab.classList.toggle('hover:bg-[#E6F0FA]', !isActive);

                const badge = tab.querySelector('[data-tab-count]');
                if (badge) {
                    badge.classList.toggle('bg-white/20', isActive);
                    badge.classList.toggle('text-white', isActive);
                    badge.classList.toggle('bg-white', !isActive);
                    badge.classList.toggle('text-[#2A81CB]', !isActive);
                }
            });
        }

        async function fetchUsers(targetUrl) {
            if (activeController) {
                activeController.abort();
            }
            activeController = new AbortController();

            tableContainer.classList.add('opacity-60');
            spinner?.classList.remove('hidden');

            try {
                const response = await fetch(targetUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html',
                    },
                    signal: activeController.signal,
                });

                if (!response.ok) {
                    throw new Error('Filter request failed');
                }

                tableContainer.innerHTML = await response.text();
                window.history.replaceState(null, '', targetUrl);
                syncQuickTabsState();
            } catch (error) {
                if (error.name !== 'AbortError') {
                    window.location.href = targetUrl;
                }
            } finally {
                tableContainer.classList.remove('opacity-60');
                spinner?.classList.add('hidden');
            }
        }

        function triggerFilterNow() {
            clearTimeout(debounceTimer);
            fetchUsers(buildFilterUrl());
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            triggerFilterNow();
        });

        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                fetchUsers(buildFilterUrl());
            }, 220);
        });

        [roleSelect, statusSelect, sortSelect].forEach((selectEl) => {
            selectEl.addEventListener('change', triggerFilterNow);
        });

        quickTabs.forEach((tab) => {
            tab.addEventListener('click', function (event) {
                event.preventDefault();
                roleSelect.value = tab.dataset.tabRole || '';
                statusSelect.value = tab.dataset.tabStatus || '';
                triggerFilterNow();
            });
        });

        tableContainer.addEventListener('click', function (event) {
            const resetBtn = event.target.closest('[data-reset-filters]');
            if (resetBtn) {
                event.preventDefault();
                searchInput.value = '';
                roleSelect.value = '';
                statusSelect.value = '';
                sortSelect.value = 'id_desc';
                triggerFilterNow();
                return;
            }

            const sortLink = event.target.closest('[data-sort-link]');
            if (sortLink) {
                event.preventDefault();
                if (sortLink.dataset.sortValue) {
                    sortSelect.value = sortLink.dataset.sortValue;
                }
                fetchUsers(sortLink.href);
                return;
            }

            const pageLink = event.target.closest('[data-pagination-wrap] a');
            if (pageLink) {
                event.preventDefault();
                fetchUsers(pageLink.href);
            }
        });
    })();
</script>
</x-app-layout>

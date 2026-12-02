@if($users->isEmpty())
    <div class="p-12 text-center">
        <p class="text-base font-extrabold text-[#142B47]">Không tìm thấy tài khoản người dùng phù hợp</p>
        <p class="text-sm text-[#142B47]/65 mt-1">Vui lòng kiểm tra lại từ khóa hoặc các điều kiện lọc đang chọn.</p>
        <div class="mt-4">
            <a href="{{ route('admin.users.index') }}" data-reset-filters class="btn-hyper-secondary text-xs">
                Đặt lại tìm kiếm
            </a>
        </div>
    </div>
@else
    <div class="overflow-x-auto">
        <table class="hyperos-table min-w-full divide-y divide-white/60 text-sm">
            @php
                $baseFilterQuery = array_filter([
                    'search' => $currentSearch !== '' ? $currentSearch : null,
                    'role' => $currentRole !== '' ? $currentRole : null,
                    'status' => $currentStatus !== '' ? $currentStatus : null,
                ]);
                $nextIdSort = $currentSort === 'id_asc' ? 'id_desc' : 'id_asc';
                $nextNameSort = $currentSort === 'name_asc' ? 'name_desc' : 'name_asc';
            @endphp
            <thead>
                <tr>
                    <th class="px-4 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider w-20">
                        <a href="{{ route('admin.users.index', array_merge($baseFilterQuery, ['sort' => $nextIdSort])) }}"
                           data-sort-link
                           data-sort-value="{{ $nextIdSort }}"
                           class="inline-flex items-center gap-1 hover:text-[#2A81CB] transition"
                           title="Đổi thứ tự ID">
                            <span>ID</span>
                            <span class="text-[#2A81CB]">{{ $currentSort === 'id_asc' ? '↑' : ($currentSort === 'id_desc' ? '↓' : '↕') }}</span>
                        </a>
                    </th>
                    <th class="px-5 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider">
                        <a href="{{ route('admin.users.index', array_merge($baseFilterQuery, ['sort' => $nextNameSort])) }}"
                           data-sort-link
                           data-sort-value="{{ $nextNameSort }}"
                           class="inline-flex items-center gap-1 hover:text-[#2A81CB] transition"
                           title="Sắp xếp theo tên">
                            <span>Người dùng</span>
                            <span class="text-[#2A81CB]">{{ $currentSort === 'name_asc' ? '↑' : ($currentSort === 'name_desc' ? '↓' : '↕') }}</span>
                        </a>
                    </th>
                    <th class="px-4 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider">Email</th>
                    <th class="px-4 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider">Số điện thoại</th>
                    <th class="px-4 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider">Vai trò</th>
                    <th class="px-4 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider">Trạng thái</th>
                    <th class="px-4 py-3.5 text-left text-xs font-extrabold uppercase tracking-wider">Ngày tạo</th>
                    <th class="px-5 py-3.5 text-right text-xs font-extrabold uppercase tracking-wider">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/50">
                @foreach($users as $user)
                    <tr>
                        <td class="px-4 py-4 font-extrabold text-[#2A81CB] whitespace-nowrap">
                            #{{ $user->id }}
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-[#EAF2FA] text-[#2A81CB] font-extrabold flex items-center justify-center shrink-0 border border-white text-xs">
                                    {{ mb_strtoupper(mb_substr($user->name, 0, 1, 'UTF-8'), 'UTF-8') }}
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('admin.users.show', $user) }}" class="font-bold text-[#142B47] hover:text-[#2A81CB] transition">
                                        {{ $user->name }}
                                    </a>
                                    <div class="text-xs mt-0.5">
                                        @if($user->email_verified_at)
                                            <span class="text-emerald-700 font-bold">Đã xác minh</span>
                                        @else
                                            <span class="text-amber-600 font-bold">Chưa xác minh</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td class="px-4 py-4 whitespace-nowrap">
                            <span class="font-semibold text-[#142B47]">{{ $user->email }}</span>
                        </td>

                        <td class="px-4 py-4 whitespace-nowrap text-[#142B47]/80">
                            {{ $user->phone ?: 'Chưa cập nhật' }}
                        </td>

                        <td class="px-4 py-4 whitespace-nowrap">
                            @include('admin.users._role_badge', ['role' => $user->role])
                        </td>

                        <td class="px-4 py-4 whitespace-nowrap">
                            @include('admin.users._status_badge', ['status' => $user->account_status])
                        </td>

                        <td class="px-4 py-4 text-xs font-bold text-[#142B47]/80 whitespace-nowrap">
                            {{ $user->created_at->format('d/m/Y') }}
                        </td>

                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-2">
                                <a href="{{ route('admin.users.show', $user) }}"
                                   class="btn-hyper-secondary text-xs !min-h-[38px] !py-1.5 !px-3.5"
                                   title="Xem hồ sơ & khôi phục">
                                    <span>Chi tiết</span>
                                </a>

                                @if(!$user->isAdmin())
                                    <button type="button"
                                            data-user-id="{{ $user->id }}"
                                            data-user-name="{{ $user->name }}"
                                            data-user-status="{{ $user->account_status }}"
                                            onclick="openModerateModal(this)"
                                            class="btn-hyper-primary text-xs !min-h-[38px] !py-1.5 !px-3.5"
                                            title="Kiểm duyệt trạng thái">
                                        <span>Kiểm duyệt</span>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="px-5 py-4 border-t border-white/60 bg-white/40" data-pagination-wrap>
            {{ $users->links() }}
        </div>
    @endif
@endif

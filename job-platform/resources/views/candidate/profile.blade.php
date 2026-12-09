@extends('layouts.app')

@section('content')
<div class="hyperos-container py-6 space-y-6">

    <!-- Page Header -->
    <div class="glass-banner p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="hyper-tag hyper-tag-primary mb-2">Hồ sơ ứng viên</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#142B47]">Hồ Sơ Cá Nhân</h1>
            <p class="text-xs sm:text-sm text-[#142B47]/70 mt-1">Quản lý và hoàn thiện thông tin để thu hút các nhà tuyển dụng hàng đầu.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('candidate.cvs.index') }}" class="btn-hyper-secondary text-xs">
                <svg class="w-4 h-4 text-[#2A81CB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                <span>Quản lý CV ({{ $cvsCount }}/5)</span>
            </a>
            <a href="{{ route('candidate.applications.index') }}" class="btn-hyper-ghost text-xs">
                <svg class="w-4 h-4 text-[#2A81CB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                <span>Đơn ứng tuyển</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left: Completion % Score Card & Quick Tips (UC9) -->
        <div class="lg:col-span-4 space-y-6">

            <!-- Completion Card -->
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-extrabold text-xs text-[#142B47] uppercase tracking-wider">Độ hoàn thiện hồ sơ</h3>
                    <span class="text-2xl font-extrabold text-[#2A81CB]">{{ $score }}%</span>
                </div>

                <!-- Progress Bar -->
                <div class="w-full bg-[#EAF2FA] rounded-full h-3 mb-4 overflow-hidden">
                    <div class="bg-gradient-to-r from-[#2A81CB] to-[#142B47] h-3 rounded-full transition-all duration-700"
                         style="width: {{ $score }}%"></div>
                </div>

                @if($score < 100)
                    <div class="glass-inner p-4 text-xs space-y-2">
                        <p class="font-bold text-[#142B47] flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-[#2A81CB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Gợi ý để đạt 100% hồ sơ:
                        </p>
                        <ul class="space-y-1.5 text-[#142B47]/80">
                            @foreach($missingItems as $item)
                                <li class="flex items-start gap-1.5">
                                    <span class="text-[#2A81CB] font-bold">•</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div class="p-4 rounded-[16px] bg-emerald-50/90 border border-emerald-200 text-xs text-emerald-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                        <span class="font-semibold">Tuyệt vời! Hồ sơ của bạn đã hoàn thiện 100% và sẵn sàng cho nhà tuyển dụng tiếp cận.</span>
                    </div>
                @endif

                <!-- Checklist breakdown -->
                <div class="mt-6 pt-5 border-t border-white/70 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between {{ !empty($user->phone) ? 'text-emerald-600 font-semibold' : 'text-[#142B47]/45' }}">
                        <span>Thông tin cá nhân & SĐT</span>
                        <span>{{ !empty($user->phone) ? '✓ 15%' : '0%' }}</span>
                    </div>
                    <div class="flex items-center justify-between {{ !empty($profile->avatar_url) ? 'text-emerald-600 font-semibold' : 'text-[#142B47]/45' }}">
                        <span>Ảnh đại diện</span>
                        <span>{{ !empty($profile->avatar_url) ? '✓ 15%' : '0%' }}</span>
                    </div>
                    <div class="flex items-center justify-between {{ !empty(trim($profile->career_summary ?? '')) ? 'text-emerald-600 font-semibold' : 'text-[#142B47]/45' }}">
                        <span>Tóm tắt sự nghiệp</span>
                        <span>{{ !empty(trim($profile->career_summary ?? '')) ? '✓ 15%' : '0%' }}</span>
                    </div>
                    <div class="flex items-center justify-between {{ !empty(trim($profile->skills ?? '')) ? 'text-emerald-600 font-semibold' : 'text-[#142B47]/45' }}">
                        <span>Kỹ năng chuyên môn</span>
                        <span>{{ !empty(trim($profile->skills ?? '')) ? '✓ 15%' : '0%' }}</span>
                    </div>
                    <div class="flex items-center justify-between {{ !empty(trim($profile->experience ?? '')) ? 'text-emerald-600 font-semibold' : 'text-[#142B47]/45' }}">
                        <span>Kinh nghiệm làm việc</span>
                        <span>{{ !empty(trim($profile->experience ?? '')) ? '✓ 15%' : '0%' }}</span>
                    </div>
                    <div class="flex items-center justify-between {{ !empty(trim($profile->education ?? '')) ? 'text-emerald-600 font-semibold' : 'text-[#142B47]/45' }}">
                        <span>Học vấn & Bằng cấp</span>
                        <span>{{ !empty(trim($profile->education ?? '')) ? '✓ 10%' : '0%' }}</span>
                    </div>
                    <div class="flex items-center justify-between {{ $cvsCount > 0 ? 'text-emerald-600 font-semibold' : 'text-[#142B47]/45' }}">
                        <span>File CV đính kèm</span>
                        <span>{{ $cvsCount > 0 ? '✓ 15%' : '0%' }}</span>
                    </div>
                </div>
            </div>

            <!-- CV Quick Access Card -->
            <div class="glass-card glass-card-interactive p-6 flex items-center justify-between gap-3">
                <div>
                    <h4 class="font-extrabold text-sm text-[#142B47]">Kho CV cá nhân</h4>
                    <p class="text-xs text-[#142B47]/65 mt-0.5">Đã tải {{ $cvsCount }}/5 CV tối đa</p>
                </div>
                <a href="{{ route('candidate.cvs.index') }}" class="btn-hyper-secondary text-xs !min-h-[40px] !py-2 !px-4">
                    Xem CV
                </a>
            </div>

        </div>

        <!-- Right: Profile Form -->
        <div class="lg:col-span-8">
            <form action="{{ route('candidate.profile.update') }}" method="POST" enctype="multipart/form-data" class="glass-card p-6 sm:p-8 space-y-6">
                @csrf
                @method('PUT')

                <!-- Avatar & General Info Header -->
                <div class="flex flex-col sm:flex-row items-center gap-6 pb-6 border-b border-white/70">
                    <div class="relative group">
                        <div class="w-24 h-24 rounded-[20px] bg-[#EAF2FA] text-[#2A81CB] font-extrabold text-3xl flex items-center justify-center border-2 border-white overflow-hidden shadow-sm" id="avatarPreviewContainer">
                            @php $avatarFullUrl = $profile->avatar_full_url; @endphp
                            @if($avatarFullUrl)
                                <img src="{{ $avatarFullUrl }}" id="avatarPreview" alt="{{ $user->name }}" class="w-full h-full object-cover">
                            @else
                                <span id="avatarInitial">{{ mb_strtoupper(mb_substr($user->name, 0, 1, 'UTF-8'), 'UTF-8') }}</span>
                                <img src="" id="avatarPreview" class="hidden w-full h-full object-cover">
                            @endif
                        </div>
                        <label class="absolute -bottom-2 -right-2 bg-[#2A81CB] hover:bg-[#1F6BB0] text-white p-2.5 rounded-full shadow-md cursor-pointer transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            <input type="file" name="avatar" accept="image/*" class="hidden" onchange="previewAvatar(this)">
                        </label>
                    </div>

                    <div class="space-y-1 text-center sm:text-left flex-1">
                        <h3 class="font-extrabold text-lg text-[#142B47]">{{ $user->name }}</h3>
                        <p class="text-xs font-semibold text-[#2A81CB]">{{ $user->email }} • Ứng viên</p>
                        <p class="text-[11px] text-[#142B47]/55">Định dạng ảnh: JPG, PNG, WEBP. Dung lượng tối đa: 2MB.</p>
                        <p id="avatarClientError" class="hidden text-xs font-semibold text-rose-600 mt-1"></p>
                    </div>
                </div>

                <!-- Input Fields: Name, Email, Phone -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                            Họ và tên <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="hyper-input">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                            Số điện thoại
                        </label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Ví dụ: 0987654321" class="hyper-input">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                            Địa chỉ Email (Định danh tài khoản)
                        </label>
                        <input type="email" value="{{ $user->email }}" disabled class="hyper-input opacity-65 cursor-not-allowed">
                    </div>
                </div>

                <!-- Career Summary -->
                <div class="pt-4 border-t border-white/70">
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                        Tóm tắt sự nghiệp & Mục tiêu nghề nghiệp
                    </label>
                    <textarea name="career_summary" rows="4"
                              placeholder="Mô tả ngắn gọn về định hướng nghề nghiệp, thế mạnh chuyên môn của bạn..."
                              class="hyper-textarea">{{ old('career_summary', $profile->career_summary) }}</textarea>
                </div>

                <!-- Skills -->
                <div class="pt-4 border-t border-white/70">
                    <label for="skills-input" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                        Kỹ năng chuyên môn (cách nhau bởi dấu phẩy)
                    </label>
                    <input id="skills-input" type="text" name="skills" value="{{ old('skills', $profile->skills) }}"
                           placeholder="Ví dụ: PHP, Laravel, Tailwind CSS, MySQL, Git, Tiếng Anh giao tiếp..."
                           class="hyper-input">
                    <div class="mt-2.5 flex flex-wrap items-center gap-1.5 text-xs">
                        <span class="font-semibold text-[#142B47]/70 mr-1">Thêm nhanh:</span>
                        @foreach(['Giao tiếp', 'Tin học văn phòng', 'Tiếng Anh', 'Làm việc nhóm', 'PHP', 'Laravel', 'JavaScript', 'UI/UX', 'Marketing', 'Kế toán'] as $suggestedSkill)
                            <button type="button"
                                    onclick="addQuickSkill('{{ $suggestedSkill }}')"
                                    class="px-2.5 py-1 rounded-full bg-[#EAF2FA] hover:bg-[#2A81CB] text-[#142B47] hover:text-white font-semibold transition border border-[#2A81CB]/15">
                                + {{ $suggestedSkill }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Experience -->
                <div class="pt-4 border-t border-white/70">
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                        Kinh nghiệm làm việc & Dự án đã tham gia
                    </label>
                    <textarea name="experience" rows="5"
                              placeholder="Liệt kê các vị trí, công ty hoặc dự án bạn từng tham gia (Tên công ty, vị trí, thời gian, nhiệm vụ chính)..."
                              class="hyper-textarea">{{ old('experience', $profile->experience) }}</textarea>
                </div>

                <!-- Education -->
                <div class="pt-4 border-t border-white/70">
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                        Học vấn & Trình độ học vấn
                    </label>
                    <textarea name="education" rows="3"
                              placeholder="Trường Đại học/Cao đẳng, Chuyên ngành, Niên khóa, Bằng cấp hoặc Chứng chỉ liên quan..."
                              class="hyper-textarea">{{ old('education', $profile->education) }}</textarea>
                </div>

                <!-- Searchable Toggle -->
                <div class="glass-inner flex items-center justify-between p-4 gap-4">
                    <div>
                        <span class="block font-bold text-xs text-[#142B47]">Cho phép nhà tuyển dụng tìm kiếm hồ sơ</span>
                        <span class="block text-[11px] text-[#142B47]/65 mt-0.5">Bật tính năng này giúp các nhà tuyển dụng chủ động xem xét hồ sơ và liên hệ với bạn.</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                        <input type="checkbox" name="is_searchable" value="1" {{ old('is_searchable', $profile->is_searchable) ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-white/80 border border-[#2A81CB]/25 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#2A81CB]"></div>
                    </label>
                </div>

                <!-- Action Button -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/70">
                    <button type="submit" class="btn-hyper-primary px-8 text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        <span>Lưu thay đổi hồ sơ</span>
                    </button>
                </div>

            </form>
        </div>

    </div>

</div>

<script>
function previewAvatar(input) {
    var errorEl = document.getElementById('avatarClientError');
    if (errorEl) {
        errorEl.textContent = '';
        errorEl.classList.add('hidden');
    }

    if (input.files && input.files[0]) {
        var file = input.files[0];
        var maxBytes = 2 * 1024 * 1024;
        if (file.size > maxBytes) {
            input.value = '';
            if (errorEl) {
                errorEl.textContent = 'Ảnh vượt quá 2MB. Vui lòng chọn ảnh có dung lượng tối đa 2MB.';
                errorEl.classList.remove('hidden');
            }
            return;
        }

        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.getElementById('avatarPreview');
            var initial = document.getElementById('avatarInitial');
            if (preview) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }
            if (initial) {
                initial.classList.add('hidden');
            }
        }
        reader.readAsDataURL(file);
    }
}

function addQuickSkill(skill) {
    var input = document.getElementById('skills-input');
    if (!input) return;
    var existing = input.value.split(',').map(function(s) { return s.trim(); }).filter(Boolean);
    if (!existing.some(function(s) { return s.toLowerCase() === skill.toLowerCase(); })) {
        existing.push(skill);
        input.value = existing.join(', ');
    }
    input.focus();
}
</script>
@endsection

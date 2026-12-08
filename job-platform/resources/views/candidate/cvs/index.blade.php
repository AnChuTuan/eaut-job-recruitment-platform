@extends('layouts.app')

@section('content')
<div class="hyperos-container py-6 space-y-6">

    <!-- Header -->
    <div class="glass-banner p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#142B47]">Quản Lý CV</h1>
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $cvCount >= 5 ? 'bg-rose-100 text-rose-700 border border-rose-200' : 'hyper-tag hyper-tag-primary' }}">
                    {{ $cvCount }}/5 CV đã lưu
                </span>
            </div>
            <p class="text-xs sm:text-sm text-[#142B47]/70 mt-1">
                Tải lên tối đa 5 phiên bản CV phù hợp với từng vị trí ứng tuyển khác nhau.
            </p>
        </div>

        <a href="{{ route('candidate.profile') }}" class="btn-hyper-ghost text-xs w-fit">
            <svg class="w-4 h-4 text-[#2A81CB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            <span>Quay lại hồ sơ</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left: Upload New CV Form -->
        <div class="lg:col-span-5">
            <div class="glass-card p-6 sm:p-7">
                <h3 class="font-extrabold text-xs text-[#142B47] uppercase tracking-wider mb-4 pb-3 border-b border-white/70 flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#2A81CB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                    Tải lên CV mới
                </h3>

                @if(!$canUpload)
                    <div class="p-4 rounded-[16px] bg-rose-50/90 border border-rose-200 text-rose-800 text-xs space-y-2">
                        <div class="flex items-center gap-2 font-bold">
                            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>
                            <span>Đã đạt giới hạn tối đa 5 CV</span>
                        </div>
                        <p class="leading-relaxed">
                            Mỗi ứng viên được lưu tối đa 5 tệp CV trên hệ thống. Để tải lên phiên bản mới, vui lòng xóa bớt 1 CV cũ không còn sử dụng ở danh sách bên cạnh.
                        </p>
                    </div>
                @else
                    <form action="{{ route('candidate.cvs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                                Tên gợi nhớ CV <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="cv_title" value="{{ old('cv_title') }}" required
                                   placeholder="Ví dụ: CV Lập trình viên PHP, CV Marketing 2026..."
                                   class="hyper-input">
                        </div>

                        <div>
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                                Tệp đính kèm <span class="text-rose-500">*</span>
                            </label>
                            <div class="border-2 border-dashed border-[#2A81CB]/35 hover:border-[#2A81CB] rounded-[16px] p-5 text-center transition bg-[#F7FAFC]/80">
                                <svg class="w-8 h-8 mx-auto text-[#2A81CB] mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                                <label class="cursor-pointer">
                                    <span class="text-xs font-bold text-[#2A81CB] hover:underline">Chọn file CV từ máy tính</span>
                                    <input type="file" name="cv_file" required accept=".pdf,.doc,.docx" class="hidden"
                                           onchange="document.getElementById('uploadFileName').innerText = this.files[0] ? this.files[0].name + ' (' + (this.files[0].size/1024).toFixed(0) + ' KB)' : ''">
                                </label>
                                <p class="text-[11px] text-[#142B47]/55 mt-1">Định dạng: PDF, DOC, DOCX. Tối đa 5MB.</p>
                                <p id="uploadFileName" class="text-xs font-bold text-[#2A81CB] mt-2"></p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <input type="checkbox" name="is_default" id="is_default" value="1" {{ $cvCount === 0 ? 'checked' : '' }} class="rounded text-[#2A81CB] focus:ring-[#2A81CB]">
                            <label for="is_default" class="text-xs text-[#142B47] cursor-pointer font-semibold">
                                Đặt làm CV chính mặc định khi ứng tuyển
                            </label>
                        </div>

                        <div class="pt-3">
                            <button type="submit" class="btn-hyper-primary w-full text-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                                <span>Tải lên hệ thống</span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <!-- Right: CV List -->
        <div class="lg:col-span-7">
            <div class="glass-card p-6 sm:p-7">
                <div class="flex items-center justify-between pb-4 border-b border-white/70 mb-6">
                    <h3 class="font-extrabold text-xs text-[#142B47] uppercase tracking-wider">
                        Danh sách CV đã lưu ({{ $cvCount }}/5)
                    </h3>
                    <span class="text-xs text-[#142B47]/55 font-semibold">Tối đa 5 CV</span>
                </div>
                <p class="text-[11px] text-[#142B47]/60 -mt-4 mb-5">Bấm tên CV để mở PDF trong tab mới; DOC/DOCX sẽ được tải xuống.</p>

                @if($cvs->isEmpty())
                    <div class="text-center py-10">
                        <div class="w-14 h-14 rounded-[16px] bg-[#EAF2FA] text-[#2A81CB] flex items-center justify-center mx-auto mb-3">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        </div>
                        <h4 class="font-bold text-sm text-[#142B47] mb-1">Chưa có CV nào được lưu</h4>
                        <p class="text-xs text-[#142B47]/65 max-w-sm mx-auto">
                            Hãy tải lên ít nhất 1 file CV để nộp đơn ứng tuyển nhanh chóng và tăng điểm hoàn thiện hồ sơ.
                        </p>
                    </div>
                @else
                    <div class="space-y-3.5">
                        @foreach($cvs as $cv)
                            <div class="p-4 sm:p-5 rounded-[20px] border {{ $cv->is_default ? 'border-[#2A81CB]/50 bg-[#EAF2FA]/75' : 'border-white bg-white/70' }} hover:shadow-sm transition flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">

                                <div class="flex items-start gap-3.5 flex-1">
                                    <div class="w-11 h-11 rounded-[14px] {{ $cv->is_default ? 'bg-[#2A81CB] text-white' : 'bg-[#EAF2FA] text-[#2A81CB]' }} flex items-center justify-center shrink-0 shadow-sm">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    </div>

                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <a href="{{ route('candidate.cvs.preview', $cv) }}" target="_blank" rel="noopener"
                                               title="Mở hoặc tải CV trong tab mới"
                                               class="font-bold text-sm text-[#142B47] hover:text-[#2A81CB] hover:underline">
                                                {{ $cv->cv_title }}
                                            </a>
                                            @if($cv->is_default)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#2A81CB] text-white">
                                                    CV Mặc định
                                                </span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-2 text-[11px] text-[#142B47]/65">
                                            <span>Dung lượng: {{ $cv->formatted_file_size }}</span>
                                            <span>•</span>
                                            <span>Cập nhật: {{ $cv->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 w-full sm:w-auto justify-end pt-3 sm:pt-0 border-t sm:border-t-0 border-white/70">
                                    @if(!$cv->is_default)
                                        <form action="{{ route('candidate.cvs.default', $cv) }}" method="POST">
                                            @csrf
                                            <button type="submit" title="Đặt làm CV chính" class="btn-hyper-secondary text-[11px] !min-h-[38px] !py-1.5 !px-3">
                                                Đặt mặc định
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('candidate.cvs.download', $cv) }}" title="Tải xuống CV"
                                       class="w-10 h-10 rounded-full bg-[#EAF2FA] hover:bg-[#2A81CB] text-[#2A81CB] hover:text-white flex items-center justify-center transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                    </a>

                                    <form action="{{ route('candidate.cvs.destroy', $cv) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa file CV này? Thao tác này không thể hoàn tác.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Xóa CV"
                                                class="w-10 h-10 rounded-full bg-white/80 hover:bg-rose-50 text-[#142B47]/70 hover:text-rose-600 flex items-center justify-center transition border border-white">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </div>

                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection

@if ($errors->any())
    <div class="mb-6 rounded-[20px] border border-rose-200 bg-rose-50/90 p-4 text-sm text-rose-800">
        <p class="font-bold text-rose-900 mb-1">Vui lòng kiểm tra lại thông tin:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-6">
    <!-- Quick Step Indicator -->
    <div class="glass-inner p-4 flex flex-wrap items-center justify-between gap-3 text-xs">
        <span class="font-bold text-[#142B47]">Hướng dẫn điền tin nhanh:</span>
        <div class="flex flex-wrap items-center gap-2 font-semibold text-[#142B47]/80">
            <span class="px-2.5 py-1 rounded-full bg-white">1. Thông tin cơ bản</span>
            <span aria-hidden="true">→</span>
            <span class="px-2.5 py-1 rounded-full bg-white">2. Mức lương</span>
            <span aria-hidden="true">→</span>
            <span class="px-2.5 py-1 rounded-full bg-white">3. Mô tả &amp; Yêu cầu</span>
            <span aria-hidden="true">→</span>
            <span class="px-2.5 py-1 rounded-full bg-[#EAF2FA] text-[#2A81CB]">4. Lưu hoặc Gửi duyệt</span>
        </div>
    </div>

    {{-- Thông tin cơ bản --}}
    <div class="glass-card p-6 sm:p-7">
        <h3 class="text-base font-extrabold text-[#142B47] mb-5 flex items-center gap-2.5">
            <span class="w-6 h-6 rounded-full bg-[#2A81CB] text-white text-xs font-extrabold inline-flex items-center justify-center">1</span>
            Thông tin chung
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label for="title" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                    Tiêu đề tin tuyển dụng <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="title" name="title"
                    value="{{ old('title', $job->title) }}"
                    maxlength="200" required
                    placeholder="VD: Lập trình viên Laravel (Mid/Senior)"
                    class="hyper-input">
            </div>

            <div>
                <label for="category" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                    Ngành nghề <span class="text-rose-500">*</span>
                </label>
                @php
                    $categoryOptions = \App\Models\Job::CATEGORIES;
                    $selectedCategory = old('category', $job->category);
                @endphp
                <select id="category" name="category" required class="hyper-select">
                    <option value="">-- Chọn ngành nghề --</option>
                    @foreach ($categoryOptions as $category)
                        <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
                    @endforeach
                    @if ($job->exists && $selectedCategory === $job->category && $selectedCategory && ! in_array($selectedCategory, $categoryOptions, true))
                        <option value="{{ $selectedCategory }}" selected>{{ $selectedCategory }} (giá trị hiện tại)</option>
                    @endif
                </select>
            </div>

            <div>
                <label for="location" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                    Địa điểm làm việc <span class="text-rose-500">*</span>
                </label>
                @php
                    $locationOptions = \App\Models\Job::LOCATIONS;
                    $selectedLocation = old('location', $job->location);
                @endphp
                <select id="location" name="location" required class="hyper-select">
                    <option value="">-- Chọn địa điểm --</option>
                    @foreach ($locationOptions as $location)
                        <option value="{{ $location }}" @selected($selectedLocation === $location)>{{ $location }}</option>
                    @endforeach
                    @if ($job->exists && $selectedLocation === $job->location && $selectedLocation && ! in_array($selectedLocation, $locationOptions, true))
                        <option value="{{ $selectedLocation }}" selected>{{ $selectedLocation }} (giá trị hiện tại)</option>
                    @endif
                </select>
            </div>

            <div>
                <label for="job_level" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                    Cấp bậc
                </label>
                @php
                    $jobLevelOptions = [
                        'Intern' => 'Thực tập sinh (Intern)',
                        'Fresher' => 'Fresher',
                        'Junior' => 'Junior',
                        'Middle' => 'Middle',
                        'Senior' => 'Senior',
                        'Leader' => 'Trưởng nhóm (Leader)',
                        'Manager' => 'Quản lý (Manager)',
                    ];
                    $selectedJobLevel = old('job_level', $job->job_level);
                @endphp
                <select id="job_level" name="job_level" class="hyper-select">
                    <option value="">-- Chọn cấp bậc --</option>
                    @foreach ($jobLevelOptions as $value => $label)
                        <option value="{{ $value }}" @selected($selectedJobLevel === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                    @if ($selectedJobLevel && ! array_key_exists($selectedJobLevel, $jobLevelOptions))
                        <option value="{{ $selectedJobLevel }}" selected>{{ $selectedJobLevel }}</option>
                    @endif
                </select>
            </div>

            <div>
                <label for="employment_type" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                    Hình thức làm việc
                </label>
                @php
                    $employmentTypeOptions = [
                        'Full-time' => 'Toàn thời gian (Full-time)',
                        'Part-time' => 'Bán thời gian (Part-time)',
                        'Remote' => 'Làm việc từ xa (Remote)',
                        'Hybrid' => 'Linh hoạt (Hybrid)',
                        'Internship' => 'Thực tập (Internship)',
                    ];
                    $selectedEmploymentType = old('employment_type', $job->employment_type);
                @endphp
                <select id="employment_type" name="employment_type" class="hyper-select">
                    <option value="">-- Chọn hình thức --</option>
                    @foreach ($employmentTypeOptions as $value => $label)
                        <option value="{{ $value }}" @selected($selectedEmploymentType === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                    @if ($selectedEmploymentType && ! array_key_exists($selectedEmploymentType, $employmentTypeOptions))
                        <option value="{{ $selectedEmploymentType }}" selected>{{ $selectedEmploymentType }}</option>
                    @endif
                </select>
            </div>

            <div>
                <label for="quantity" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                    Số lượng tuyển <span class="text-rose-500">*</span>
                </label>
                <input type="number" id="quantity" name="quantity" min="1" max="1000" required
                    value="{{ old('quantity', $job->quantity ?? 1) }}"
                    class="hyper-input">
            </div>

            <div>
                <label for="deadline" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                    Hạn nộp hồ sơ <span class="text-rose-500">*</span>
                </label>
                <input type="date" id="deadline" name="deadline" required
                    value="{{ old('deadline', $job->deadline ? \Illuminate\Support\Carbon::parse($job->deadline)->format('Y-m-d') : '') }}"
                    class="hyper-input">
            </div>
        </div>
    </div>

    {{-- Mức lương --}}
    <div class="glass-card p-6 sm:p-7">
        <h3 class="text-base font-extrabold text-[#142B47] mb-1 flex items-center gap-2.5">
            <span class="w-6 h-6 rounded-full bg-[#2A81CB] text-white text-xs font-extrabold inline-flex items-center justify-center">2</span>
            Mức lương dự kiến
        </h3>
        <p class="text-xs text-[#142B47]/65 mb-4">Để trống lương tối thiểu & tối đa nếu muốn hiển thị "Thỏa thuận".</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label for="salary_min" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                    Lương tối thiểu
                </label>
                <input type="number" id="salary_min" name="salary_min" min="0" step="any"
                    value="{{ old('salary_min', $job->salary_min) }}"
                    placeholder="VD: 12000000"
                    class="hyper-input">
            </div>

            <div>
                <label for="salary_max" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                    Lương tối đa
                </label>
                <input type="number" id="salary_max" name="salary_max" min="0" step="any"
                    value="{{ old('salary_max', $job->salary_max) }}"
                    placeholder="VD: 20000000"
                    class="hyper-input">
            </div>

            <div>
                <label for="currency" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                    Đơn vị tiền tệ <span class="text-rose-500">*</span>
                </label>
                <select id="currency" name="currency" required class="hyper-select">
                    <option value="VND" @selected(old('currency', $job->currency ?? 'VND') === 'VND')>VND</option>
                    <option value="USD" @selected(old('currency', $job->currency ?? 'VND') === 'USD')>USD</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Chi tiết tuyển dụng --}}
    <div class="glass-card p-6 sm:p-7 space-y-5">
        <h3 class="text-base font-extrabold text-[#142B47] flex items-center gap-2.5">
            <span class="w-6 h-6 rounded-full bg-[#2A81CB] text-white text-xs font-extrabold inline-flex items-center justify-center">3</span>
            Chi tiết công việc
        </h3>

        <div>
            <label for="description" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                Mô tả công việc <span class="text-rose-500">*</span>
            </label>
            <textarea id="description" name="description" rows="5" required
                placeholder="Mô tả chi tiết trách nhiệm, nhiệm vụ chính của vị trí..."
                class="hyper-textarea">{{ old('description', $job->description) }}</textarea>
        </div>

        <div>
            <label for="requirements" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                Yêu cầu ứng viên
            </label>
            <textarea id="requirements" name="requirements" rows="4"
                placeholder="Trình độ, kinh nghiệm, kiến thức chuyên môn cần có..."
                class="hyper-textarea">{{ old('requirements', $job->requirements) }}</textarea>
        </div>

        <div>
            <label for="benefits" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                Quyền lợi & Phúc lợi
            </label>
            <textarea id="benefits" name="benefits" rows="4"
                placeholder="Chế độ lương thưởng, bảo hiểm, đào tạo, du lịch..."
                class="hyper-textarea">{{ old('benefits', $job->benefits) }}</textarea>
        </div>

        <div>
            <label for="skills" class="block text-xs font-extrabold uppercase tracking-wider text-[#142B47] mb-1.5">
                Kỹ năng yêu cầu (phân tách bằng dấu phẩy)
            </label>
            <input type="text" id="skills" name="skills"
                value="{{ old('skills', $job->skills) }}"
                placeholder="VD: PHP, Laravel, Tailwind CSS, MySQL, Git"
                class="hyper-input">
        </div>
    </div>

    {{-- Thanh nút hành động --}}
    <div class="glass-banner p-4 sm:p-5 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('employer.jobs.index') }}" class="btn-hyper-ghost text-xs sm:text-sm">
                Hủy &amp; Quay lại
            </a>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" name="action_type" value="draft" formnovalidate class="btn-hyper-ghost text-xs sm:text-sm">
                    Lưu nháp
                </button>

                <button type="submit" name="action_type" value="preview" class="btn-hyper-secondary text-xs sm:text-sm">
                    Lưu &amp; Xem trước
                </button>

                <button type="submit" name="action_type" value="submit" class="btn-hyper-primary text-xs sm:text-sm">
                    Gửi duyệt ngay
                </button>
            </div>
        </div>
        <p class="text-[11px] text-[#142B47]/70 text-right">
            <strong>Lưu nháp:</strong> chỉ mình bạn xem • <strong>Lưu &amp; Xem trước:</strong> kiểm tra giao diện • <strong>Gửi duyệt ngay:</strong> chuyển Admin duyệt đăng công khai.
        </p>
    </div>
</div>

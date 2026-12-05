<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-extrabold leading-tight text-[#142B47]">Hồ sơ công ty</h2>
    </x-slot>

    <div class="hyperos-container py-6">
        <div class="max-w-4xl space-y-6">
            <div class="glass-card p-6 sm:p-8">
                <form method="POST" action="{{ route('employer.company.update') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="company_name" value="Tên công ty *" />
                        <x-text-input id="company_name" name="company_name" class="mt-1 block w-full" :value="old('company_name', $company?->company_name)" required maxlength="200" />
                        <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <x-input-label for="tax_code" value="Mã số thuế" />
                            <x-text-input id="tax_code" name="tax_code" class="mt-1 block w-full" :value="old('tax_code', $company?->tax_code)" maxlength="50" />
                            <x-input-error :messages="$errors->get('tax_code')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="industry" value="Lĩnh vực" />
                            <x-text-input id="industry" name="industry" class="mt-1 block w-full" :value="old('industry', $company?->industry)" maxlength="100" />
                            <x-input-error :messages="$errors->get('industry')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="email" value="Email công ty" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $company?->email)" maxlength="150" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="phone" value="Số điện thoại" />
                            <x-text-input id="phone" name="phone" type="tel" class="mt-1 block w-full" :value="old('phone', $company?->phone)" maxlength="20" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="website" value="Website" />
                            <x-text-input id="website" name="website" type="text" inputmode="url" autocomplete="url" autocapitalize="off" spellcheck="false" maxlength="255" class="mt-1 block w-full" :value="old('website', $company?->website)" placeholder="congty.vn hoặc https://congty.vn" />
                            <p class="mt-1 text-[11px] text-[#142B47]/60">Có thể nhập tên miền không cần https://; hệ thống sẽ tự bổ sung.</p>
                            <x-input-error :messages="$errors->get('website')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="company_size" value="Quy mô công ty" />
                            <x-text-input id="company_size" name="company_size" class="mt-1 block w-full" :value="old('company_size', $company?->company_size)" maxlength="50" placeholder="Ví dụ: 50-100 nhân viên" />
                            <x-input-error :messages="$errors->get('company_size')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="address" value="Địa chỉ" />
                        <x-text-input id="address" name="address" class="mt-1 block w-full" :value="old('address', $company?->address)" maxlength="255" />
                        <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Giới thiệu công ty" />
                        <textarea id="description" name="description" rows="5" class="hyper-textarea mt-1">{{ old('description', $company?->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="logo" value="Logo công ty (PNG/JPG, tối đa 2 MB)" />
                        <div class="mt-2 flex flex-wrap items-center gap-4">
                            <div class="h-20 w-20 rounded-[16px] border border-white bg-[#EAF2FA] flex items-center justify-center overflow-hidden shadow-sm shrink-0">
                                @if ($company?->logo_full_url)
                                    <img id="companyLogoPreview" src="{{ $company->logo_full_url }}" alt="Logo {{ $company->company_name }}" class="h-full w-full object-contain bg-white/90 p-1">
                                @else
                                    <img id="companyLogoPreview" src="" alt="Xem trước logo" class="hidden h-full w-full object-contain bg-white/90 p-1">
                                    <span id="companyLogoPlaceholder" class="text-xs font-bold text-[#2A81CB] text-center px-2">Chưa có logo</span>
                                @endif
                            </div>
                            <div class="flex-1 min-w-[200px]">
                                <input id="logo" name="logo" type="file" accept="image/*"
                                       onchange="if (this.files && this.files[0]) { var r = new FileReader(); r.onload = function(e) { var img = document.getElementById('companyLogoPreview'); var ph = document.getElementById('companyLogoPlaceholder'); if(img){ img.src = e.target.result; img.classList.remove('hidden'); } if(ph){ ph.classList.add('hidden'); } }; r.readAsDataURL(this.files[0]); }"
                                       class="block w-full text-xs sm:text-sm text-[#142B47] file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#EAF2FA] file:text-[#2A81CB] hover:file:bg-[#E1EEFA] cursor-pointer">
                                <p class="text-[11px] text-[#142B47]/65 mt-1">Chọn ảnh vuông hoặc ngang rõ nét để hiển thị đẹp trên tin tuyển dụng.</p>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('logo')" class="mt-2" />
                    </div>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <x-primary-button>Lưu hồ sơ</x-primary-button>
                        <a href="{{ route('employer.verification.create') }}" class="btn-hyper-secondary text-xs sm:text-sm">Xác minh công ty</a>
                        <a href="{{ route('employer.applicants.index') }}" class="btn-hyper-ghost text-xs sm:text-sm">Quản lý ứng viên</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

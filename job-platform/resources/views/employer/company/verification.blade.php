<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-extrabold leading-tight text-[#142B47]">Xác minh công ty</h2>
    </x-slot>

    <div class="hyperos-container py-6">
        <div class="max-w-3xl space-y-6">
            <div class="glass-card p-6 sm:p-8">
                <h3 class="text-xl font-extrabold text-[#142B47]">{{ $company->company_name }}</h3>
                <p class="mt-2 text-sm text-[#142B47]/75">Trạng thái công ty:
                    <span class="hyper-tag hyper-tag-primary ml-1">{{ ['pending' => 'Đang chờ duyệt', 'verified' => 'Đã xác minh', 'rejected' => 'Bị từ chối'][$company->verification_status] ?? $company->verification_status }}</span>
                </p>

                @if ($verification?->status === 'rejected' && $verification->rejection_reason)
                    <div class="mt-4 rounded-[16px] bg-rose-50/90 border border-rose-200 p-4 text-sm text-rose-800">
                        Lý do từ chối: {{ $verification->rejection_reason }}
                    </div>
                @endif

                <form method="POST" action="{{ route('employer.verification.submit') }}" enctype="multipart/form-data" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <x-input-label for="supporting_document" value="Giấy phép kinh doanh (PDF, JPG hoặc PNG; tối đa 10 MB)" />
                        <input id="supporting_document" name="supporting_document" type="file" accept=".pdf,.jpg,.jpeg,.png" required class="mt-1 block w-full text-sm text-[#142B47]">
                        <x-input-error :messages="$errors->get('supporting_document')" class="mt-2" />
                    </div>
                    <x-primary-button>{{ $verification?->status === 'pending' ? 'Cập nhật giấy tờ' : 'Gửi xác minh' }}</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

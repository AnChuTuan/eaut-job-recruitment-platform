<x-app-layout>
    <div class="hyperos-container py-6">
        <div class="max-w-5xl mx-auto space-y-6">
            <div class="glass-banner p-6 flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#2A81CB]">CVMOI • {{ $company->company_name }}</p>
                    <h1 class="text-2xl font-extrabold text-[#142B47] mt-1">Đăng tin tuyển dụng mới</h1>
                    <p class="text-sm text-[#142B47]/70 mt-1">Bạn có thể lưu nháp, xem trước hoặc gửi duyệt ngay.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('employer.jobs.store') }}">
                @csrf
                @include('employer.jobs._form')
            </form>
        </div>
    </div>
</x-app-layout>

@php
    $roleMap = [
        'admin' => [
            'label' => 'Quản trị viên',
            'classes' => 'bg-rose-50 text-rose-700 border border-rose-200',
        ],
        'employer' => [
            'label' => 'Nhà tuyển dụng',
            'classes' => 'bg-indigo-50 text-indigo-700 border border-indigo-200',
        ],
        'candidate' => [
            'label' => 'Ứng viên',
            'classes' => 'bg-[#EAF2FA] text-[#2A81CB] border border-[#2A81CB]/30',
        ],
    ];

    $meta = $roleMap[$role ?? 'candidate'] ?? $roleMap['candidate'];
@endphp

<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $meta['classes'] }}">
    {{ $meta['label'] }}
</span>

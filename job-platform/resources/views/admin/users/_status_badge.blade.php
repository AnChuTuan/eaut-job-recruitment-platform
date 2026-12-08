@php
    $statusMap = [
        'active' => [
            'label' => 'Hoạt động',
            'classes' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
        ],
        'suspended' => [
            'label' => 'Tạm khóa',
            'classes' => 'bg-amber-50 text-amber-700 border border-amber-200',
        ],
        'banned' => [
            'label' => 'Cấm vĩnh viễn',
            'classes' => 'bg-[#142B47] text-white border border-[#142B47]',
        ],
    ];

    $meta = $statusMap[$status ?? 'active'] ?? $statusMap['active'];
@endphp

<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $meta['classes'] }}">
    {{ isset($prefix) ? $prefix . ': ' : '' }}{{ $meta['label'] }}
</span>

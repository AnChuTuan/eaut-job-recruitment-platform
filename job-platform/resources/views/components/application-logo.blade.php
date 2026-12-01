@props(['variant' => 'full'])

@if ($variant === 'mark')
    <img src="{{ asset('images/cvmoi-mark.png') }}"
         alt="CVMOI"
         {{ $attributes->merge(['class' => 'h-10 w-10 object-contain select-none']) }}>
@elseif ($variant === 'pill')
    <span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-[14px] bg-white/95 px-3.5 py-2 shadow-sm']) }}>
        <img src="{{ asset('images/cvmoi-logo.png') }}"
             alt="CVMOI"
             class="h-8 w-auto object-contain select-none">
    </span>
@else
    <img src="{{ asset('images/cvmoi-logo.png') }}"
         alt="CVMOI"
         {{ $attributes->merge(['class' => 'h-9 w-auto object-contain select-none']) }}>
@endif

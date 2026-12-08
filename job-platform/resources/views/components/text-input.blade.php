@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'hyper-input disabled:opacity-60 disabled:cursor-not-allowed']) }}>

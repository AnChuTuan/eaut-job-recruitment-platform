@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs font-bold uppercase tracking-wider text-[#142B47] mb-1.5']) }}>
    {{ $value ?? $slot }}
</label>

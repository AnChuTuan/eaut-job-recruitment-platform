<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn-hyper-secondary text-xs sm:text-sm disabled:opacity-40']) }}>
    {{ $slot }}
</button>

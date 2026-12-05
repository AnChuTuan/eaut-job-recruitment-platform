<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-hyper-primary text-xs sm:text-sm']) }}>
    {{ $slot }}
</button>

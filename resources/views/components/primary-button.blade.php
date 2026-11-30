<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-pri min-h-[56px] text-[18px]']) }}>
    {{ $slot }}
</button>

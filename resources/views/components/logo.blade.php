@props(['size' => 36])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 font-semibold text-[26px] text-ink']) }}>
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 36 36" aria-hidden="true" focusable="false">
        <circle cx="18" cy="18" r="15" fill="none" stroke="rgb(var(--pri))" stroke-width="3"/>
        <circle cx="18" cy="18" r="6.5" fill="rgb(var(--pri))"/>
    </svg>
    <span>Atemraum</span>
</span>

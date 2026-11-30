@props(['name', 'size' => 24, 'stroke' => 2])
{{-- Einfache Strich-Icons (24×24, runde Enden) – dekorativ, daher aria-hidden --}}
<svg {{ $attributes->merge(['class' => 'shrink-0']) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('sun')
            <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
            @break
        @case('radar')
            <circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/>
            @break
        @case('pulse')
            <path d="M2 12h4l2.5-5 4 10 2.5-5H22"/>
            @break
        @case('flag')
            <path d="M5 21V4M5 4h11l-2 4 2 4H5"/>
            @break
        @case('arrow')
            <path d="M5 12h14M13 6l6 6-6 6"/>
            @break
        @case('back')
            <path d="M15 18l-6-6 6-6"/>
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14"/>
            @break
        @case('minus')
            <path d="M5 12h14"/>
            @break
        @case('up')
            <path d="M6 15l6-6 6 6"/>
            @break
        @case('down')
            <path d="M6 9l6 6 6-6"/>
            @break
        @case('check')
            <path d="M5 12.5l4.5 4.5L19 7.5"/>
            @break
        @case('close')
            <path d="M6 6l12 12M18 6L6 18"/>
            @break
        @case('trash')
            <path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/>
            @break
        @case('user')
            <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
            @break
        @case('logout')
            <path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10"/>
            @break
        @case('breath')
            <circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/>
            @break
    @endswitch
</svg>

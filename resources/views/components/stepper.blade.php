@props(['label', 'value', 'minus', 'plus', 'size' => 44])
{{-- Stepper (− Wert +): $value ist ein Alpine-Ausdruck für die Anzeige, $minus/$plus Alpine-Aktionen --}}
<div {{ $attributes->merge(['class' => 'flex items-center gap-2']) }} role="group" aria-label="{{ $label }}">
    <button type="button" class="btn-outline !px-0" style="width: {{ $size }}px; min-height: {{ $size }}px" x-on:click="{{ $minus }}" aria-label="{{ $label }} verringern">
        <x-app-icon name="minus" size="20"/>
    </button>
    <output class="min-w-[72px] text-center text-[19px] font-semibold" aria-live="polite" x-text="{{ $value }}"></output>
    <button type="button" class="btn-outline !px-0" style="width: {{ $size }}px; min-height: {{ $size }}px" x-on:click="{{ $plus }}" aria-label="{{ $label }} erhöhen">
        <x-app-icon name="plus" size="20"/>
    </button>
</div>

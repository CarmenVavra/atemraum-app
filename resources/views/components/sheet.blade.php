@props(['show', 'close', 'title', 'labelId' => null])
{{--
    Bottom-Sheet (Smartphone) bzw. zentrierter Dialog (Tablet/Desktop).
    $show  – Alpine-Ausdruck, der das Sheet sichtbar macht
    $close – Alpine-Ausdruck zum Schließen (Scrim, Esc, Schließen-Button)
--}}
@php($labelId ??= 'sheet-'.\Illuminate\Support\Str::random(6))
<div x-cloak x-show="{{ $show }}" class="fixed inset-0 z-50 flex items-end tablet:items-center justify-center" x-on:keydown.escape.window="if ({{ $show }}) { {{ $close }} }">
    <div class="absolute inset-0" style="background: var(--scrim)" x-on:click="{{ $close }}" aria-hidden="true"></div>
    <div role="dialog" aria-modal="true" aria-labelledby="{{ $labelId }}" x-trap.noscroll="{{ $show }}"
         {{ $attributes->merge(['class' => 'relative w-full tablet:w-[min(92%,520px)] max-h-[92vh] overflow-y-auto bg-surface border border-line rounded-t-sheet tablet:rounded-sheet px-5 pt-3 pb-6 tablet:p-7 pb-safe']) }}
         style="box-shadow: var(--shadow)">
        <div class="mx-auto mb-4 h-[5px] w-[44px] rounded-full bg-track tablet:hidden" aria-hidden="true"></div>
        <div class="flex items-start justify-between gap-3 mb-3">
            <h2 id="{{ $labelId }}" class="text-[22px] font-semibold">{{ $title }}</h2>
            <button type="button" class="btn-outline !min-h-[44px] !w-[44px] !px-0" x-on:click="{{ $close }}" aria-label="Schließen">
                <x-app-icon name="close" size="20"/>
            </button>
        </div>
        {{ $slot }}
    </div>
</div>

@props(['messages'])
{{-- Ruhige Hinweise – bewusst ohne Alarm-Rot --}}
@if ($messages)
    <ul {{ $attributes->merge(['class' => 'mt-2 space-y-1 text-[15px] text-ink']) }} role="alert">
        @foreach ((array) $messages as $message)
            <li class="flex gap-2"><span class="mt-[7px] h-2 w-2 shrink-0 rounded-full bg-acc" aria-hidden="true"></span><span>{{ $message }}</span></li>
        @endforeach
    </ul>
@endif

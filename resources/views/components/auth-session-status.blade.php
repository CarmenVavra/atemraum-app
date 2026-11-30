@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-[14px] bg-pri-soft px-4 py-3 text-[15px] font-semibold text-pri']) }} role="status">
        {{ $status }}
    </div>
@endif

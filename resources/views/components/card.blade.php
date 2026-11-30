@props(['title' => null, 'subtitle' => null, 'as' => 'section'])
@php($headingId = $title ? 'h-'.\Illuminate\Support\Str::slug($title).'-'.substr(md5($title), 0, 4) : null)
<{{ $as }} {{ $attributes->merge(['class' => 'card']) }} @if($headingId) aria-labelledby="{{ $headingId }}" @endif>
    @if($title || isset($action))
        <div class="flex items-start justify-between gap-3">
            <div>
                @if($title)
                    <h2 id="{{ $headingId }}" class="card-title">{{ $title }}</h2>
                @endif
                @if($subtitle)
                    <p class="hint mt-1">{{ $subtitle }}</p>
                @endif
            </div>
            {{ $action ?? '' }}
        </div>
    @endif
    {{ $slot }}
</{{ $as }}>

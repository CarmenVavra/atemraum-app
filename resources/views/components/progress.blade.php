@props(['percent' => null, 'bind' => null, 'height' => 12, 'label' => 'Fortschritt'])
{{-- Fortschrittsbalken: statisch über $percent oder live über Alpine-Ausdruck $bind (0–100) --}}
<div {{ $attributes->merge(['class' => 'progress']) }} style="height: {{ $height }}px" role="progressbar" aria-label="{{ $label }}" aria-valuemin="0" aria-valuemax="100"
     @if($bind) x-bind:aria-valuenow="Math.round({{ $bind }})" @else aria-valuenow="{{ (int) $percent }}" @endif>
    <span class="bg-pri" @if($bind) x-bind:style="'width:' + Math.min(100, {{ $bind }}) + '%'" @else style="width: {{ min(100, (float) $percent) }}%" @endif></span>
</div>

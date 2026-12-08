@props([
    'color' => '',
    'class' => '',
])
<span {{ $attributes->merge(['class' => $class]) }} @if($color !== '') style="color: {{ $color }}" @endif><i class="{{ $slot }}"></i></span>

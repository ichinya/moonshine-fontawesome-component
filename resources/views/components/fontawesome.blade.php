@props([
    'color' => 'black',
    'class' => '',
])
<span {{ $attributes->merge(['class' => $class]) }} style="color: {{ $color }}"><i class="{{ $slot }}"></i></span>

@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
    'size' => 'md',
    'block' => false,
    'accent' => false,
    'dark' => false,
    'underline' => false,
])

@php
    $classes = [
        'btn',
        'btn--'.$variant,
        'btn--'.$size,
        'btn--block' => $block,
        'btn--accent' => $accent,
        'btn--dark' => $dark,
        'btn--underline' => $underline,
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif

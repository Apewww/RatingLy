@props([
    'compact' => false,
    'size' => 'sm',
    'inverted' => false,
])

<x-ratingly-logo :compact="$compact" :size="$size" :inverted="$inverted" {{ $attributes }} />

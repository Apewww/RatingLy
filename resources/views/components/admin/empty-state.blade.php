@props([
    'icon' => 'inbox',
    'title',
    'description' => null,
    'tone' => 'neutral',
])

@php
    $iconColor = match ($tone) {
        'verified' => 'text-[#047857]',
        'destructive' => 'text-[#DC2626]',
        default => 'text-[#71717A]',
    };
@endphp

<div {{ $attributes->merge(['class' => 'p-10 text-center space-y-2']) }}>
    <i data-lucide="{{ $icon }}" class="w-7 h-7 {{ $iconColor }} mx-auto"></i>
    <div class="text-sm font-semibold text-[#09090B]">{{ $title }}</div>
    @if($description)
        <p class="text-xs text-[#71717A] max-w-sm mx-auto">{{ $description }}</p>
    @endif
</div>

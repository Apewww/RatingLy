@props([
    'label',
    'value',
    'subtitle' => null,
    'href' => null,
    'urgent' => false,
    'icon' => null,
])

@php
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'group block text-left bg-white border border-[#E4E4E7] hover:border-[#D4D4D8] rounded-lg p-4 transition-colors']) }}
>
    <div class="flex items-center justify-between gap-2">
        <span class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
            {{ $label }}
        </span>
        @if($icon)
            <i data-lucide="{{ $icon }}" class="w-3.5 h-3.5 {{ $urgent ? 'text-[#B84A27]' : 'text-[#71717A]' }} shrink-0"></i>
        @endif
    </div>
    <div class="font-mono-tabular text-2xl font-semibold mt-1.5 {{ $urgent ? 'text-[#B84A27]' : 'text-[#09090B]' }}">
        {{ $value }}
    </div>
    @if($subtitle)
        <p class="text-[11px] text-[#71717A] mt-1 truncate">
            {{ $subtitle }}
        </p>
    @endif
</{{ $tag }}>

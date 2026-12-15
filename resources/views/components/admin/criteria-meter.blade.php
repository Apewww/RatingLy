@props([
    'label',
    'value' => 0,
    'icon' => null,
])

@php
    $numeric = (float) $value;
    $pct = min(100, max(0, ($numeric / 5) * 100));
@endphp

<div class="flex items-center gap-2.5 text-xs">
    <div class="flex items-center gap-1.5 shrink-0 text-[#52525B] w-36">
        @if($icon)
            <i data-lucide="{{ $icon }}" class="w-3.5 h-3.5 text-[#71717A] shrink-0"></i>
        @endif
        <span class="truncate">{{ $label }}</span>
    </div>
    <div class="flex-1 h-1.5 bg-[#F4F4F5] rounded-full overflow-hidden">
        <div class="h-full bg-[#18181B] rounded-full transition-all duration-300" style="width: {{ $pct }}%"></div>
    </div>
    <span class="font-mono-tabular font-medium text-[#09090B] w-7 text-right shrink-0">
        {{ $numeric > 0 ? number_format($numeric, 1) : '—' }}
    </span>
</div>

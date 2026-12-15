@props([
    'variant' => 'neutral',
])

@php
    $styles = [
        'neutral' => 'bg-[#F4F4F5] text-[#52525B] border border-[#E4E4E7]',
        'verified' => 'bg-[#ECFDF5] text-[#047857] border border-[#A7F3D0]',
        'pending' => 'bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]',
        'destructive' => 'bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA]',
        'ink' => 'bg-[#18181B] text-white border border-[#18181B]',
    ];
    $styleClass = $styles[$variant] ?? $styles['neutral'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[11px] font-medium tracking-tight {$styleClass}"]) }}>
    {{ $slot }}
</span>

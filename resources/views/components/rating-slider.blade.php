@props([
    'name',
    'label',
    'description' => null,
    'value' => 4.0,
    'color' => null,
    'icon' => 'utensils',
    'model' => null,
])

@php
    $iconMap = [
        'utensils' => 'utensils',
        'armchair' => 'armchair',
        'wifi' => 'wifi',
        'price' => 'tag',
        'tag' => 'tag',
    ];
    $lucideIcon = $iconMap[$icon] ?? 'star';
    $initialScore = old($name, $value);
@endphp

<div @if(! $model) x-data="{ localScore: {{ (float) $initialScore }} }" @endif
     class="p-3.5 sm:p-4 rounded-xl bg-[#FAFAFA] border border-[#E4E4E7] hover:border-[#D4D4D8] transition-colors space-y-2.5">
    <div class="flex items-center justify-between gap-2">
        <label for="slider_{{ $name }}" class="text-xs font-medium text-[#09090B] inline-flex items-center gap-1.5 min-w-0">
            <i data-lucide="{{ $lucideIcon }}" class="w-3.5 h-3.5 text-[#71717A] shrink-0"></i>
            <span class="truncate">{{ $label }}</span>
        </label>

        <span class="font-mono-tabular px-2 py-0.5 rounded-md bg-white border border-[#E4E4E7] text-xs font-semibold text-[#09090B] shrink-0"
              x-text="Number({{ $model ?: 'localScore' }}).toFixed(1)">
            {{ number_format((float) $initialScore, 1) }}
        </span>
    </div>

    <div class="space-y-1.5">
        <input id="slider_{{ $name }}"
               type="range"
               name="{{ $name }}"
               min="1.0"
               max="5.0"
               step="0.5"
               value="{{ $initialScore }}"
               x-model.number="{{ $model ?: 'localScore' }}"
               class="shadcn-slider">

        <div class="flex items-center justify-between text-[10px] font-mono-tabular text-[#71717A]">
            <span>1.0</span>
            <span>2.0</span>
            <span>3.0</span>
            <span>4.0</span>
            <span>5.0</span>
        </div>
    </div>

    @if($description)
        <p class="text-[11px] text-[#71717A] leading-snug">{{ $description }}</p>
    @endif

    @error($name)
        <p class="text-[11px] font-medium text-[#DC2626]">{{ $message }}</p>
    @enderror
</div>

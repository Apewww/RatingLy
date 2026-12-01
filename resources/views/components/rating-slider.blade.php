@props([
    'name',
    'label',
    'description' => null,
    'value' => 4.0,
    'color' => 'indigo',
    'icon' => 'utensils',
    'model' => null,
])

@php
    $themeMap = [
        'amber' => [
            'icon' => 'text-amber-500',
            'badge' => 'bg-amber-50 text-amber-800 border-amber-200',
            'accent' => 'accent-amber-500',
        ],
        'indigo' => [
            'icon' => 'text-indigo-500',
            'badge' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'accent' => 'accent-indigo-600',
        ],
        'sky' => [
            'icon' => 'text-sky-500',
            'badge' => 'bg-sky-50 text-sky-800 border-sky-200',
            'accent' => 'accent-sky-500',
        ],
        'emerald' => [
            'icon' => 'text-emerald-500',
            'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'accent' => 'accent-emerald-600',
        ],
    ];
    $palette = $themeMap[$color] ?? $themeMap['indigo'];
    $initialScore = old($name, $value);
@endphp

<div @if(! $model) x-data="{ localScore: {{ (float) $initialScore }} }" @endif
     class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2.5">
    <div class="flex items-center justify-between gap-3">
        <label for="slider_{{ $name }}" class="text-xs font-bold text-slate-800 flex items-center gap-2">
            @if($icon === 'utensils')
                <svg class="w-4 h-4 {{ $palette['icon'] }} shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 002-2V2M7 2v20M21 15V2a5 5 0 00-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"/>
                </svg>
            @elseif($icon === 'armchair')
                <svg class="w-4 h-4 {{ $palette['icon'] }} shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9V6a2 2 0 00-2-2H7a2 2 0 00-2 2v3M3 16a2 2 0 002 2h14a2 2 0 002-2v-5a2 2 0 00-4 0v2H7v-2a2 2 0 00-4 0v5zM5 18v2M19 18v2"/>
                </svg>
            @elseif($icon === 'wifi')
                <svg class="w-4 h-4 {{ $palette['icon'] }} shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>
                </svg>
            @else
                <svg class="w-4 h-4 {{ $palette['icon'] }} shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            @endif
            <span>{{ $label }}</span>
        </label>

        <span class="font-mono-score px-2.5 py-0.5 rounded-lg text-xs font-bold border {{ $palette['badge'] }}"
              x-text="Number({{ $model ?: 'localScore' }}).toFixed(1)">
            {{ number_format((float) $initialScore, 1) }}
        </span>
    </div>

    <div class="space-y-1">
        <input id="slider_{{ $name }}"
               type="range"
               name="{{ $name }}"
               min="1.0"
               max="5.0"
               step="0.5"
               value="{{ $initialScore }}"
               x-model.number="{{ $model ?: 'localScore' }}"
               class="w-full h-2 bg-slate-200 rounded-lg cursor-pointer {{ $palette['accent'] }}">

        <div class="flex items-center justify-between text-[11px] font-mono-score text-slate-400">
            <span>1.0</span>
            <span>2.0</span>
            <span>3.0</span>
            <span>4.0</span>
            <span>5.0</span>
        </div>
    </div>

    @if($description)
        <p class="text-xs text-slate-500">{{ $description }}</p>
    @endif

    @error($name)
        <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
    @enderror
</div>

@props([
    'compact' => false,
    'size' => 'md',
    'inverted' => false,
])

@php
    $iconHeights = [
        'sm' => 'h-5 w-auto',
        'md' => 'h-6 w-auto',
        'lg' => 'h-7 w-auto',
    ];
    $textSizes = [
        'sm' => 'text-[15px]',
        'md' => 'text-[17px]',
        'lg' => 'text-[19px]',
    ];

    $fgStroke = $inverted ? '#FAFAFA' : '#09090B';
    $bgGapStroke = $inverted ? '#09090B' : '#FFFFFF';
    $textColor = $inverted ? 'text-[#FAFAFA]' : 'text-[#09090B]';
    $iconClass = $iconHeights[$size] ?? $iconHeights['md'];
    $textClass = $textSizes[$size] ?? $textSizes['md'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 select-none']) }}>
    <svg
        viewBox="0 0 42 36"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
        class="{{ $iconClass }} shrink-0"
    >
        <path
            d="M 15.5 17.5 L 24.8 29.5 L 37.8 15.2"
            stroke="{{ $fgStroke }}"
            stroke-width="4.4"
            stroke-linecap="butt"
            stroke-linejoin="miter"
        />
        <path
            d="M 9.6 14.4 C 7.8 13.1 7 11.4 7 9.4 C 7 6.1 9.6 4.2 13.6 4.2 L 19 4.2 C 23.4 4.2 26.2 7 26.2 11 C 26.2 15 23.4 17.8 19 17.8 L 13.6 17.8 C 9.6 17.8 7 20.2 7 24.2 L 7 31.8"
            stroke="{{ $bgGapStroke }}"
            stroke-width="7.4"
            stroke-linecap="butt"
            stroke-linejoin="round"
        />
        <path
            d="M 9.6 14.4 C 7.8 13.1 7 11.4 7 9.4 C 7 6.1 9.6 4.2 13.6 4.2 L 19 4.2 C 23.4 4.2 26.2 7 26.2 11 C 26.2 15 23.4 17.8 19 17.8 L 13.6 17.8 C 9.6 17.8 7 20.2 7 24.2 L 7 31.8"
            stroke="{{ $fgStroke }}"
            stroke-width="4.4"
            stroke-linecap="butt"
            stroke-linejoin="round"
        />
    </svg>

    @unless($compact)
        <span class="font-bold tracking-[-0.035em] leading-none {{ $textColor }} {{ $textClass }}">RatingLy</span>
    @endunless
</span>

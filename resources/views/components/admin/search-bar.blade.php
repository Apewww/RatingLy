@props([
    'action',
    'value' => '',
    'placeholder' => 'Cari...',
    'resetUrl' => null,
    'hidden' => [],
])

<form method="GET" action="{{ $action }}" {{ $attributes->merge(['class' => 'flex items-center gap-2 w-full lg:w-auto']) }}>
    @foreach($hidden as $key => $val)
        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
    @endforeach

    <div class="relative flex-1 lg:w-72">
        <i data-lucide="search" class="w-3.5 h-3.5 text-[#71717A] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
        <input
            type="text"
            name="q"
            value="{{ $value }}"
            placeholder="{{ $placeholder }}"
            class="w-full h-9 pl-8 pr-3 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B] transition-colors"
        >
    </div>

    <button
        type="submit"
        class="inline-flex items-center justify-center h-9 px-3.5 rounded-md text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A] border border-[#18181B] transition-colors cursor-pointer shrink-0"
    >
        Cari
    </button>

    @if($value && $resetUrl)
        <a
            href="{{ $resetUrl }}"
            class="inline-flex items-center justify-center h-9 px-2.5 rounded-md text-xs font-medium text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B] transition-colors shrink-0"
        >
            Reset
        </a>
    @endif
</form>

@props([
    'show',
    'title',
    'subtitle' => null,
    'maxWidth' => 'max-w-md',
])

<div
    x-show="{{ $show }}"
    x-cloak
    x-transition.opacity.duration.150ms
    class="fixed inset-0 z-50 bg-black/45 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto"
    @click.self="{{ $show }} = false"
>
    <div class="bg-white border border-[#E4E4E7] rounded-lg w-full {{ $maxWidth }} overflow-hidden my-auto shadow-xs">
        <div class="px-5 py-4 border-b border-[#E4E4E7] flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h3 class="text-sm font-semibold text-[#09090B]">{{ $title }}</h3>
                @if($subtitle)
                    <p class="text-xs text-[#71717A] mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            <button
                type="button"
                @click="{{ $show }} = false"
                aria-label="Tutup modal"
                class="p-1 rounded-md text-[#71717A] hover:text-[#09090B] hover:bg-[#F4F4F5] transition-colors cursor-pointer shrink-0"
            >
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="p-5">
            {{ $slot }}
        </div>
    </div>
</div>

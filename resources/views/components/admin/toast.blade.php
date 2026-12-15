@php
    $toasts = [];
    if (session('success')) {
        $toasts[] = ['tone' => 'verified', 'title' => 'Berhasil', 'message' => session('success')];
    }
    if (session('error')) {
        $toasts[] = ['tone' => 'destructive', 'title' => 'Tindakan Ditolak', 'message' => session('error')];
    }
    if (session('info')) {
        $toasts[] = ['tone' => 'default', 'title' => 'Informasi', 'message' => session('info')];
    }
@endphp

@if(! empty($toasts))
    <div
        id="toast-root"
        class="fixed bottom-4 right-4 z-50 flex flex-col gap-2 max-w-sm w-[calc(100vw-2rem)] pointer-events-none"
    >
        @foreach($toasts as $toast)
            <div
                x-data="{ open: true }"
                x-init="setTimeout(() => open = false, 4500)"
                x-show="open"
                x-transition.opacity.duration.150ms
                class="pointer-events-auto animate-toast-in bg-white border border-[#E4E4E7] rounded-lg p-3.5 shadow-xs flex items-start gap-2.5"
            >
                @if($toast['tone'] === 'verified')
                    <i data-lucide="shield-check" class="w-4 h-4 text-[#047857] mt-0.5 shrink-0"></i>
                @elseif($toast['tone'] === 'destructive')
                    <i data-lucide="triangle-alert" class="w-4 h-4 text-[#DC2626] mt-0.5 shrink-0"></i>
                @else
                    <i data-lucide="circle-check" class="w-4 h-4 text-[#09090B] mt-0.5 shrink-0"></i>
                @endif
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-semibold text-[#09090B]">{{ $toast['title'] }}</div>
                    <div class="text-xs text-[#52525B] mt-0.5 leading-snug">{{ $toast['message'] }}</div>
                </div>
                <button
                    type="button"
                    @click="open = false"
                    aria-label="Tutup notifikasi"
                    class="text-[#71717A] hover:text-[#09090B] cursor-pointer shrink-0"
                >
                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        @endforeach
    </div>
@endif

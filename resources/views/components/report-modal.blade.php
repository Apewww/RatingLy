@props(['review'])

@php
    $reviewId = $review->id ?? 0;
    $reportUrl = ($reviewId > 0 && \Illuminate\Support\Facades\Route::has('reviews.report'))
        ? route('reviews.report', $reviewId)
        : '#';
    $reasons = [
        'Spam atau Promosi Berlebihan',
        'Informasi Palsu atau Menyesatkan',
        'Ujaran Kebencian atau SARA',
        'Konten Kasar atau Tidak Pantas',
        'Bukti Struk Tidak Relevan',
    ];
@endphp

<div x-data="{ open: false, selectedReason: '{{ $reasons[0] }}' }" class="inline-block">
    @if(auth()->check() && $reportUrl !== '#')
        <button
            type="button"
            @click="open = true"
            class="inline-flex items-center gap-1 text-xs text-[#71717A] hover:text-[#DC2626] transition-colors cursor-pointer"
        >
            <i data-lucide="flag" class="w-3.5 h-3.5"></i>
            Laporkan
        </button>

        <div
            x-show="open"
            x-cloak
            @keydown.escape.window="open = false"
            @click.self="open = false"
            class="fixed inset-0 z-50 bg-black/45 backdrop-blur-xs flex items-center justify-center p-4"
        >
            <div class="bg-white border border-[#E4E4E7] rounded-lg w-full max-w-md p-5 space-y-4 text-left shadow-xs">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-[#09090B]">Laporkan Ulasan</h3>
                    <button type="button" @click="open = false" class="text-[#71717A] hover:text-[#09090B] cursor-pointer">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <form method="POST" action="{{ $reportUrl }}" class="space-y-3.5">
                    @csrf
                    <div class="space-y-1.5">
                        @foreach($reasons as $reason)
                            <label
                                :class="selectedReason === '{{ $reason }}' ? 'border-[#18181B] bg-[#F4F4F5] font-medium text-[#09090B]' : 'border-[#E4E4E7] text-[#52525B]'"
                                class="flex items-center gap-2.5 p-2.5 rounded-md border text-xs cursor-pointer transition-colors"
                            >
                                <input
                                    type="radio"
                                    name="reason"
                                    value="{{ $reason }}"
                                    x-model="selectedReason"
                                    required
                                    class="accent-[#18181B]"
                                >
                                <span>{{ $reason }}</span>
                            </label>
                        @endforeach
                    </div>

                    <textarea
                        rows="2"
                        name="notes"
                        placeholder="Catatan tambahan (opsional)..."
                        class="w-full rounded-md border border-[#E4E4E7] p-2.5 text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
                    ></textarea>

                    <div class="flex justify-end gap-2">
                        <button
                            type="button"
                            @click="open = false"
                            class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] cursor-pointer"
                        >
                            Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

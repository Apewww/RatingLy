@props(['review'])

@php
    $reviewId = $review->id ?? 0;
    $reportUrl = ($reviewId > 0 && \Illuminate\Support\Facades\Route::has('reviews.report'))
        ? route('reviews.report', $reviewId)
        : '#';
@endphp

<div x-data="{ open: false }" class="inline-block">
    @if(auth()->check() && $reportUrl !== '#')
        <button type="button" @click="open = true"
                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-500 hover:text-rose-700 hover:bg-rose-50 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1zM4 22v-7"/>
            </svg>
            Laporkan
        </button>

        <div x-show="open" x-transition.opacity style="display: none;"
             @keydown.escape.window="open = false"
             @click.self="open = false"
             class="fixed inset-0 z-50 bg-slate-900/70 flex items-center justify-center p-4">
            <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 p-6 shadow-xl space-y-4 text-left">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-bold text-slate-900">Laporkan Ulasan Bermasalah</h3>
                    <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-700 font-bold">X</button>
                </div>

                <form method="POST" action="{{ $reportUrl }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Alasan Pelanggaran</label>
                        <select name="reason" required
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            <option value="">-- Pilih alasan pelanggaran --</option>
                            <option value="Spam atau Promosi Berlebihan">Spam atau Promosi Berlebihan</option>
                            <option value="Informasi Palsu atau Menyesatkan">Informasi Palsu atau Menyesatkan</option>
                            <option value="Ujaran Kebencian atau SARA">Ujaran Kebencian atau SARA</option>
                            <option value="Konten Kasar atau Tidak Pantas">Konten Kasar atau Tidak Pantas</option>
                            <option value="Bukti Struk Tidak Relevan">Bukti Struk Tidak Relevan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan Tambahan (Opsional)</label>
                        <textarea name="notes" rows="3" placeholder="Tuliskan detail pelanggaran jika diperlukan..."
                                  class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" @click="open = false"
                                class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">
                            Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

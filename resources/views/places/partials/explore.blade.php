@extends('layouts.app')

@section('title', 'Eksplorasi & Filter Multi-Kriteria - RatingLy')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Panel Filter Kiri -->
    <aside class="lg:col-span-4 xl:col-span-3 rounded-2xl surface-card p-5 h-fit"
           x-data="{ minScore: 0, minWifi: 0, minSocket: 0 }">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-white">Filter Pencarian</h2>
            <button type="button" @click="minScore = 0; minWifi = 0; minSocket = 0" class="text-xs font-semibold text-[#438BFF] hover:underline">Reset</button>
        </div>

        <div class="space-y-5">
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Kata Kunci</label>
                <input type="text" placeholder="Nama tempat / alamat..."
                       class="w-full rounded-xl bg-[#080B12] border border-[#263149] px-3 py-2 text-xs text-white">
            </div>

            <div>
                <p class="text-xs font-semibold text-slate-300 mb-2">Kategori</p>
                <div class="space-y-1.5 text-xs text-slate-300">
                    @foreach($categories as $category)
                        <label class="flex items-center justify-between cursor-pointer">
                            <span class="flex items-center gap-2">
                                <input type="checkbox" class="rounded border-[#263149] bg-[#080B12]">
                                <span>{{ $category['name'] }}</span>
                            </span>
                            <span class="text-slate-500">({{ $category['places_count'] }})</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="space-y-3 pt-2 border-t border-[#263149]">
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-slate-300">Skor Minimum</span>
                        <span class="font-bold text-[#438BFF]" x-text="Number(minScore).toFixed(1)"></span>
                    </div>
                    <input type="range" min="0" max="5" step="0.5" x-model="minScore" class="w-full accent-[#438BFF]">
                </div>

                <div>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="text-slate-300">Min. Wi-Fi</span>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="minWifi = 4.0" class="px-1.5 py-0.5 rounded bg-[#438BFF]/20 text-[#438BFF] text-[10px] font-semibold">&ge; 4.0</button>
                            <span class="font-bold text-[#438BFF]" x-text="Number(minWifi).toFixed(1)"></span>
                        </div>
                    </div>
                    <input type="range" min="0" max="5" step="0.5" x-model="minWifi" class="w-full accent-[#438BFF]">
                </div>

                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-slate-300">Min. Stopkontak</span>
                        <span class="font-bold text-[#438BFF]" x-text="Number(minSocket).toFixed(1)"></span>
                    </div>
                    <input type="range" min="0" max="5" step="0.5" x-model="minSocket" class="w-full accent-[#438BFF]">
                </div>
            </div>

            <div class="pt-2 border-t border-[#263149]">
                <p class="text-xs font-semibold text-slate-300 mb-2">Rentang Harga</p>
                <div class="space-y-1.5 text-xs text-slate-300">
                    @foreach(['15k-40k', '25k-50k', '50k-100k', '100k+'] as $range)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" class="rounded border-[#263149] bg-[#080B12]">
                            <span>Rp {{ $range }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <button type="button" class="w-full py-2.5 rounded-xl btn-accent text-xs font-semibold text-white">Terapkan Filter</button>
        </div>
    </aside>

    <!-- Grid Kartu Tempat Terurut Skor Agregat Terbobot -->
    <section class="lg:col-span-8 xl:col-span-9">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-bold text-white">Direktori Tempat Kuliner (Terurut Skor Agregat)</h1>
            <span class="text-xs text-slate-400">{{ count($places) }} tempat</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($places as $place)
                <div class="rounded-2xl surface-card p-5 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#438BFF]/15 text-[#438BFF]">{{ $place['category'] }}</span>
                            <span class="text-sm font-bold text-amber-400">&#9733; {{ number_format($place['avg_total_score'], 2) }}</span>
                        </div>
                        <h3 class="text-base font-bold text-white">{{ $place['name'] }}</h3>
                        <p class="text-xs text-slate-400 mt-1">{{ $place['address'] }}</p>
                        <p class="text-xs text-slate-300 mt-2">Harga: Rp {{ $place['price_range'] }} &bull; {{ $place['reviews_count'] }} ulasan</p>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-[#263149]">
                        <a href="{{ route('places.show', $place['slug']) }}" class="text-xs font-semibold text-[#438BFF] hover:underline">Lihat Detail &rarr;</a>
                        <button type="button" @click="toggleBookmark({{ $place['id'] }})"
                                :class="bookmarkedIds.includes({{ $place['id'] }}) ? 'text-rose-400 border-rose-500/40' : 'text-slate-300 border-[#263149]'"
                                class="px-3 py-1 rounded-lg border text-xs font-medium"
                                x-text="bookmarkedIds.includes({{ $place['id'] }}) ? 'Tersimpan' : 'Simpan'"></button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
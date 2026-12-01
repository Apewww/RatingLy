@extends('layouts.app')

@section('title', 'Eksplorasi & Filter Multi-Kriteria - RatingLy')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Panel Filter Kiri -->
    <aside class="lg:col-span-4 xl:col-span-3 rounded-2xl surface-card p-5 h-fit"
           x-data="{
               minScore: {{ request('min_score', 0) }},
               minWifi: {{ request('min_wifi', 0) }},
               minSocket: {{ request('min_socket', 0) }}
           }">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-white">Filter Pencarian</h2>
            <a href="{{ route('explore') }}" class="text-xs font-semibold text-[#438BFF] hover:underline">Reset</a>
        </div>

        <form method="GET" action="{{ route('explore') }}" class="space-y-5">
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Kata Kunci</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama tempat / alamat..."
                       class="w-full rounded-xl bg-[#080B12] border border-[#263149] px-3 py-2 text-xs text-white focus:border-[#438BFF] focus:outline-none">
            </div>

            <!-- Pilihan Kategori -->
            <div>
                <p class="text-xs font-semibold text-slate-300 mb-2">Kategori</p>
                <div class="space-y-1.5">
                    @php $selectedCategories = (array) request('category', []); @endphp
                    @foreach($categories as $category)
                        <label class="flex items-center justify-between text-xs text-slate-300 cursor-pointer">
                            <span class="flex items-center gap-2">
                                <input type="checkbox" name="category[]" value="{{ $category->slug }}"
                                       {{ in_array($category->slug, $selectedCategories) ? 'checked' : '' }}
                                       class="rounded border-[#263149] bg-[#080B12] text-[#438BFF]">
                                <span>{{ $category->name }}</span>
                            </span>
                            <span class="text-slate-500">({{ $category->places_count }})</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Slider Skor Minimum & Wi-Fi >= 4.0 & Stopkontak -->
            <div class="space-y-3 pt-2 border-t border-[#263149]">
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-slate-300">Skor Minimum</span>
                        <span class="font-bold text-[#438BFF]" x-text="Number(minScore).toFixed(1)"></span>
                    </div>
                    <input type="range" name="min_score" min="0" max="5" step="0.5" x-model="minScore"
                           class="w-full accent-[#438BFF]">
                </div>

                <div>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="text-slate-300">Min. Wi-Fi</span>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="minWifi = 4.0"
                                    class="px-1.5 py-0.5 rounded bg-[#438BFF]/20 text-[#438BFF] text-[10px] font-semibold">
                                &ge; 4.0
                            </button>
                            <span class="font-bold text-[#438BFF]" x-text="Number(minWifi).toFixed(1)"></span>
                        </div>
                    </div>
                    <input type="range" name="min_wifi" min="0" max="5" step="0.5" x-model="minWifi"
                           class="w-full accent-[#438BFF]">
                </div>

                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-slate-300">Min. Stopkontak</span>
                        <span class="font-bold text-[#438BFF]" x-text="Number(minSocket).toFixed(1)"></span>
                    </div>
                    <input type="range" name="min_socket" min="0" max="5" step="0.5" x-model="minSocket"
                           class="w-full accent-[#438BFF]">
                </div>
            </div>

            <!-- Rentang Harga -->
            <div class="pt-2 border-t border-[#263149]">
                <p class="text-xs font-semibold text-slate-300 mb-2">Rentang Harga</p>
                @php $selectedPrices = (array) request('price_ranges', []); @endphp
                <div class="space-y-1.5 text-xs text-slate-300">
                    @foreach(['15k-40k', '25k-50k', '50k-100k', '100k+'] as $range)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="price_ranges[]" value="{{ $range }}"
                                   {{ in_array($range, $selectedPrices) ? 'checked' : '' }}
                                   class="rounded border-[#263149] bg-[#080B12] text-[#438BFF]">
                            <span>Rp {{ $range }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Urutkan</label>
                <select name="sort" class="w-full rounded-xl bg-[#080B12] border border-[#263149] px-3 py-2 text-xs text-white">
                    <option value="weighted_score" {{ request('sort', 'weighted_score') === 'weighted_score' ? 'selected' : '' }}>
                        Skor Agregat Terbobot
                    </option>
                    <option value="most_reviewed" {{ request('sort') === 'most_reviewed' ? 'selected' : '' }}>
                        Ulasan Terbanyak
                    </option>
                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>
                        Terbaru
                    </option>
                </select>
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl btn-accent text-xs font-semibold text-white">
                Terapkan Filter
            </button>
        </form>
    </aside>

    <!-- Grid Kartu Tempat Kuliner Terurut Skor Agregat Terbobot -->
    <section class="lg:col-span-8 xl:col-span-9">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-bold text-white">Direktori Tempat Kuliner</h1>
            <span class="text-xs text-slate-400">{{ $places->total() }} tempat ditemukan</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @forelse($places as $place)
                <div class="rounded-2xl surface-card p-5 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#438BFF]/15 text-[#438BFF]">
                                {{ $place->category->name ?? 'Kuliner' }}
                            </span>
                            <span class="text-sm font-bold text-amber-400">
                                &#9733; {{ number_format((float) $place->avg_total_score, 2) }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-white">{{ $place->name }}</h3>
                        <p class="text-xs text-slate-400 mt-1">{{ $place->address }}</p>
                        <p class="text-xs text-slate-300 mt-2">Harga: {{ $place->price_range }} &bull; {{ $place->reviews_count }} ulasan</p>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-[#263149]">
                        <a href="{{ route('places.show', $place->slug) }}"
                           class="text-xs font-semibold text-[#438BFF] hover:underline">
                            Lihat Detail &rarr;
                        </a>

                        @auth
                            <form method="POST" action="{{ route('places.bookmark.toggle', $place->id) }}">
                                @csrf
                                <button type="submit"
                                        class="px-3 py-1 rounded-lg border border-[#263149] text-xs font-medium {{ in_array($place->id, $bookmarkedIds) ? 'text-rose-400 border-rose-500/40' : 'text-slate-300' }}">
                                    {{ in_array($place->id, $bookmarkedIds) ? 'Tersimpan' : 'Simpan' }}
                                </button>
                            </form>
                        @else
                            <button type="button" @click="authPromptOpen = true"
                                    class="px-3 py-1 rounded-lg border border-[#263149] text-xs font-medium text-slate-300">
                                Simpan
                            </button>
                        @endauth
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl surface-card p-8 text-center text-sm text-slate-400">
                    Tidak ada tempat yang cocok dengan kriteria filter.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $places->links() }}
        </div>
    </section>
</div>
@endsection
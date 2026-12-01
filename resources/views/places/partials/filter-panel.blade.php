@php
    $selectedCategory = request('category');
    $selectedPriceRange = request('price_range');
    $minWifi = request('min_wifi', '');
    $minScore = request('min_score', '');
@endphp

<div
    x-data="{
        minWifiVal: '{{ $minWifi !== '' ? $minWifi : '0' }}',
        minScoreVal: '{{ $minScore !== '' ? $minScore : '0' }}'
    }"
    class="space-y-6"
>
    <div class="flex items-center justify-between border-b border-[#263149] pb-3">
        <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-200">Filter Multi-Kriteria</h2>
        <button
            type="button"
            @click="resetFilters()"
            class="text-xs font-medium text-[#438BFF] hover:underline"
        >
            Reset
        </button>
    </div>

    {{-- 1. Filter Kategori --}}
    <div class="space-y-2">
        <label for="category" class="block text-sm font-medium text-slate-200">Kategori Tempat</label>
        <select
            id="category"
            name="category"
            @change="submitFilter()"
            class="w-full rounded-xl border border-[#263149] bg-[#080B12] px-3 py-2.5 text-sm text-slate-100 focus:border-[#438BFF] focus:outline-none"
        >
            <option value="">Semua Kategori</option>
            @foreach(($categories ?? collect()) as $category)
                <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- 2. Filter Rentang Harga (Price Range) --}}
    <div class="space-y-2">
        <label for="price_range" class="block text-sm font-medium text-slate-200">Rentang Harga</label>
        <select
            id="price_range"
            name="price_range"
            @change="submitFilter()"
            class="w-full rounded-xl border border-[#263149] bg-[#080B12] px-3 py-2.5 text-sm text-slate-100 focus:border-[#438BFF] focus:outline-none"
        >
            <option value="">Semua Rentang Harga</option>
            @foreach(($priceRanges ?? ['15k-40k', '25k-50k', '50k-100k', '100k+']) as $range)
                <option value="{{ $range }}" @selected($selectedPriceRange === $range)>
                    {{ $range }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- 3. Filter Batas Minimum Skor Wi-Fi & Stopkontak (Contoh: >= 4.0) --}}
    <div class="space-y-2">
        <div class="flex items-center justify-between">
            <label for="min_wifi" class="text-sm font-medium text-slate-200">Min. Wi-Fi & Stopkontak</label>
            <span class="rounded-lg bg-[#438BFF]/15 px-2 py-0.5 text-xs font-semibold text-[#438BFF]">
                <span x-text="Number(minWifiVal) > 0 ? '>= ' + Number(minWifiVal).toFixed(1) : 'Semua'"></span>
            </span>
        </div>
        <input
            id="min_wifi"
            type="range"
            name="min_wifi"
            min="0"
            max="5"
            step="0.5"
            x-model="minWifiVal"
            @change="submitFilter()"
            class="w-full accent-[#438BFF] cursor-pointer"
        >
        <div class="flex justify-between text-[11px] text-slate-500">
            <span>0.0</span>
            <span>2.5</span>
            <span>4.0</span>
            <span>5.0</span>
        </div>
    </div>

    {{-- 4. Filter Batas Minimum Skor Agregat --}}
    <div class="space-y-2">
        <div class="flex items-center justify-between">
            <label for="min_score" class="text-sm font-medium text-slate-200">Min. Skor Keseluruhan</label>
            <span class="rounded-lg bg-[#7957FF]/15 px-2 py-0.5 text-xs font-semibold text-[#9B82FF]">
                <span x-text="Number(minScoreVal) > 0 ? '>= ' + Number(minScoreVal).toFixed(1) : 'Semua'"></span>
            </span>
        </div>
        <input
            id="min_score"
            type="range"
            name="min_score"
            min="0"
            max="5"
            step="0.5"
            x-model="minScoreVal"
            @change="submitFilter()"
            class="w-full accent-[#7957FF] cursor-pointer"
        >
        <div class="flex justify-between text-[11px] text-slate-500">
            <span>0.0</span>
            <span>2.5</span>
            <span>4.0</span>
            <span>5.0</span>
        </div>
    </div>

    {{-- Tombol Terapkan Filter --}}
    <div class="pt-2 flex flex-col gap-2">
        <button
            type="submit"
            class="w-full rounded-xl bg-gradient-to-r from-[#438BFF] to-[#7957FF] px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-[#438BFF]/20 hover:opacity-95 transition"
        >
            Terapkan Filter
        </button>
    </div>
</div>
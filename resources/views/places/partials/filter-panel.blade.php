@php
    $selectedArea = request('area', '');
    $selectedCategory = request('category', '');
    $selectedPriceRange = request('price_range', '');
    $selectedFacilities = array_values(array_filter((array) request('facilities', [])));
    $minWifi = (float) request('min_wifi', 0);
    $minTaste = (float) request('min_taste', 0);
    $minAmbience = (float) request('min_ambience', 0);
    $minScore = (float) request('min_score', 0);
    $onlyVerified = (bool) request('only_verified');
@endphp

<div
    x-data="{
        minWifiVal: {{ $minWifi }},
        minTasteVal: {{ $minTaste }},
        minAmbienceVal: {{ $minAmbience }},
        minScoreVal: {{ $minScore }}
    }"
    class="space-y-5"
>
    <!-- Keyword Search -->
    <div class="space-y-1.5">
        <label for="filter_q" class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Kata Kunci</label>
        <div class="relative">
            <i data-lucide="search" class="w-3.5 h-3.5 text-[#71717A] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input
                id="filter_q"
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari nama atau alamat..."
                class="w-full h-9 pl-8 pr-3 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
            >
        </div>
    </div>

    <!-- Area -->
    @if(($areas ?? collect())->isNotEmpty())
        <div class="space-y-1.5">
            <label for="filter_area" class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Area Bandung &amp; Cimahi</label>
            <select
                id="filter_area"
                name="area"
                @change="submitFilter()"
                class="w-full h-9 px-3 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B] focus:outline-none focus:border-[#18181B]"
            >
                <option value="">Semua Area</option>
                @foreach($areas as $area)
                    <option value="{{ $area }}" @selected(mb_strtolower($selectedArea) === mb_strtolower($area))>{{ $area }}</option>
                @endforeach
            </select>
        </div>
    @endif

    <!-- Category -->
    <div class="space-y-1.5">
        <label for="filter_category" class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Kategori</label>
        <select
            id="filter_category"
            name="category"
            @change="submitFilter()"
            class="w-full h-9 px-3 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B] focus:outline-none focus:border-[#18181B]"
        >
            <option value="">Semua Kategori</option>
            @foreach(($categories ?? collect()) as $category)
                <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id || $selectedCategory === $category->slug)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Minimum Criteria Sliders -->
    <div class="space-y-3.5 pt-3 border-t border-[#E4E4E7]">
        <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Minimum Skor Kriteria</div>

        <div class="space-y-1.5">
            <div class="flex items-center justify-between text-xs">
                <span class="text-[#09090B] inline-flex items-center gap-1.5">
                    <i data-lucide="wifi" class="w-3.5 h-3.5 text-[#71717A]"></i>
                    Wi-Fi &amp; Colokan
                </span>
                <span class="font-mono-tabular font-medium text-[#09090B]" x-text="Number(minWifiVal) > 0 ? '>= ' + Number(minWifiVal).toFixed(1) : 'Semua'"></span>
            </div>
            <input type="range" name="min_wifi" min="0" max="5" step="0.5" x-model="minWifiVal" @change="submitFilter()" class="shadcn-slider">
        </div>

        <div class="space-y-1.5">
            <div class="flex items-center justify-between text-xs">
                <span class="text-[#09090B] inline-flex items-center gap-1.5">
                    <i data-lucide="utensils" class="w-3.5 h-3.5 text-[#71717A]"></i>
                    Rasa
                </span>
                <span class="font-mono-tabular font-medium text-[#09090B]" x-text="Number(minTasteVal) > 0 ? '>= ' + Number(minTasteVal).toFixed(1) : 'Semua'"></span>
            </div>
            <input type="range" name="min_taste" min="0" max="5" step="0.5" x-model="minTasteVal" @change="submitFilter()" class="shadcn-slider">
        </div>

        <div class="space-y-1.5">
            <div class="flex items-center justify-between text-xs">
                <span class="text-[#09090B] inline-flex items-center gap-1.5">
                    <i data-lucide="armchair" class="w-3.5 h-3.5 text-[#71717A]"></i>
                    Suasana
                </span>
                <span class="font-mono-tabular font-medium text-[#09090B]" x-text="Number(minAmbienceVal) > 0 ? '>= ' + Number(minAmbienceVal).toFixed(1) : 'Semua'"></span>
            </div>
            <input type="range" name="min_ambience" min="0" max="5" step="0.5" x-model="minAmbienceVal" @change="submitFilter()" class="shadcn-slider">
        </div>

        <div class="space-y-1.5">
            <div class="flex items-center justify-between text-xs">
                <span class="text-[#09090B] inline-flex items-center gap-1.5">
                    <i data-lucide="star" class="w-3.5 h-3.5 text-[#71717A]"></i>
                    Skor Agregat
                </span>
                <span class="font-mono-tabular font-medium text-[#09090B]" x-text="Number(minScoreVal) > 0 ? '>= ' + Number(minScoreVal).toFixed(1) : 'Semua'"></span>
            </div>
            <input type="range" name="min_score" min="0" max="5" step="0.5" x-model="minScoreVal" @change="submitFilter()" class="shadcn-slider">
        </div>
    </div>

    <!-- Price Range -->
    @if(($priceRanges ?? collect())->isNotEmpty())
        <div class="space-y-1.5 pt-3 border-t border-[#E4E4E7]">
            <label for="filter_price_range" class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Rentang Harga</label>
            <select
                id="filter_price_range"
                name="price_range"
                @change="submitFilter()"
                class="w-full h-9 px-3 rounded-md bg-white border border-[#E4E4E7] text-xs font-mono-tabular text-[#09090B] focus:outline-none focus:border-[#18181B]"
            >
                <option value="">Semua Rentang</option>
                @foreach($priceRanges as $range)
                    <option value="{{ $range }}" @selected($selectedPriceRange === $range)>{{ $range }}</option>
                @endforeach
            </select>
        </div>
    @endif

    <!-- Facilities Multi-Select (sourced dynamically from places) -->
    @if(($availableFacilities ?? collect())->isNotEmpty())
        <div class="space-y-2 pt-3 border-t border-[#E4E4E7]">
            <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Fasilitas</div>
            <div class="grid grid-cols-1 gap-1.5 max-h-44 overflow-y-auto pr-1">
                @foreach($availableFacilities as $facility)
                    <label class="flex items-center gap-2 px-2.5 py-1.5 rounded-md border text-xs cursor-pointer transition-colors {{ in_array($facility, $selectedFacilities, true) ? 'bg-[#F4F4F5] border-[#18181B] text-[#09090B] font-medium' : 'bg-[#FAFAFA] border-[#E4E4E7] text-[#52525B] hover:border-[#D4D4D8]' }}">
                        <input
                            type="checkbox"
                            name="facilities[]"
                            value="{{ $facility }}"
                            @checked(in_array($facility, $selectedFacilities, true))
                            @change="submitFilter()"
                            class="rounded accent-[#18181B]"
                        >
                        <span class="truncate">{{ $facility }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Verified >= 50% Toggle -->
    <div class="pt-3 border-t border-[#E4E4E7]">
        <label class="w-full p-3 rounded-md border flex items-center justify-between gap-2 transition-colors cursor-pointer {{ $onlyVerified ? 'bg-[#ECFDF5] border-[#A7F3D0] text-[#047857]' : 'bg-[#FAFAFA] border-[#E4E4E7] text-[#52525B]' }}">
            <span class="text-xs font-medium inline-flex items-center gap-1.5">
                <i data-lucide="shield-check" class="w-3.5 h-3.5 shrink-0"></i>
                Mayoritas Verified (&ge; 50%)
            </span>
            <input
                type="checkbox"
                name="only_verified"
                value="1"
                @checked($onlyVerified)
                @change="submitFilter()"
                class="rounded accent-[#047857]"
            >
        </label>
    </div>

    <!-- Actions -->
    <div class="pt-2 space-y-2">
        <button
            type="submit"
            class="inline-flex items-center justify-center w-full h-9 px-4 rounded-md text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A] border border-[#18181B] transition-colors cursor-pointer"
        >
            Terapkan Filter
        </button>

        @if(request()->hasAny(['q', 'area', 'category', 'price_range', 'facilities', 'min_wifi', 'min_taste', 'min_ambience', 'min_score', 'only_verified']))
            <a
                href="{{ route('places.index', ['view' => $displayMode ?? 'grid']) }}"
                class="inline-flex items-center justify-center gap-1.5 w-full h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] transition-colors"
            >
                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                Reset Semua Filter
            </a>
        @endif
    </div>
</div>

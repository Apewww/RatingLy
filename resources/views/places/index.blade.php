@extends('layouts.app')

@section('title', 'Katalog Tempat')

@section('content')
@php
    $selectedFacilities = array_values(array_filter((array) request('facilities', [])));
    $activeFiltersCount = collect([
        request('q'),
        request('area'),
        request('category'),
        request('price_range'),
        (float) request('min_wifi', 0) > 0 ? request('min_wifi') : null,
        (float) request('min_taste', 0) > 0 ? request('min_taste') : null,
        (float) request('min_ambience', 0) > 0 ? request('min_ambience') : null,
        (float) request('min_score', 0) > 0 ? request('min_score') : null,
        request('only_verified') ? '1' : null,
    ])->filter()->count() + count($selectedFacilities);
@endphp

<div
    x-data="{
        mobileFilterOpen: false,
        submitFilter() {
            this.$refs.catalogFilterForm.submit();
        }
    }"
    @keydown.escape.window="mobileFilterOpen = false"
    class="space-y-5"
>
    <!-- Catalog Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 border-b border-[#E4E4E7]">
        <div>
            <div class="font-mono-tabular text-[11px] uppercase tracking-wider text-[#71717A]">KATALOG DIREKTORI</div>
            <h1 class="text-2xl font-semibold tracking-tight text-[#09090B] mt-0.5">
                Semua Tempat Kuliner &amp; Spot WFC
            </h1>
            <p class="text-xs text-[#71717A] mt-0.5">
                Menampilkan <span class="font-mono-tabular font-medium text-[#09090B]">{{ $places->total() }}</span> dari
                <span class="font-mono-tabular">{{ $totalPlacesCount ?? $places->total() }}</span> lokasi Bandung &amp; Cimahi.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Mobile Filter Button -->
            <button
                type="button"
                @click="mobileFilterOpen = true"
                class="lg:hidden inline-flex items-center justify-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] cursor-pointer"
            >
                <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
                Filter
                @if($activeFiltersCount > 0)
                    <span class="font-mono-tabular text-[10px] px-1.5 py-0.5 rounded bg-[#18181B] text-white">{{ $activeFiltersCount }}</span>
                @endif
            </button>

            <!-- Sort Select -->
            <select
                name="sort"
                form="catalogFilterForm"
                @change="submitFilter()"
                class="h-8 px-2.5 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B] focus:outline-none focus:border-[#18181B]"
            >
                <option value="score_desc" @selected(request('sort', 'score_desc') === 'score_desc')>Urutkan: Skor Tertinggi</option>
                <option value="wifi_desc" @selected(request('sort') === 'wifi_desc')>Urutkan: Wi-Fi Terbaik</option>
                <option value="taste_desc" @selected(request('sort') === 'taste_desc')>Urutkan: Rasa Terbaik</option>
                <option value="verified_desc" @selected(request('sort') === 'verified_desc')>Urutkan: Terbanyak Verified</option>
                <option value="latest" @selected(request('sort') === 'latest')>Urutkan: Terbaru</option>
            </select>

            <!-- Grid / Table Comparison Toggle -->
            <div class="inline-flex bg-white border border-[#E4E4E7] rounded-md p-0.5">
                <a
                    href="{{ route('places.index', array_merge(request()->query(), ['view' => 'grid'])) }}"
                    title="Tampilan Grid"
                    class="h-7 px-2.5 rounded text-xs inline-flex items-center gap-1 transition-colors {{ ($displayMode ?? 'grid') === 'grid' ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]' }}"
                >
                    <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i>
                    <span class="hidden sm:inline">Grid</span>
                </a>
                <a
                    href="{{ route('places.index', array_merge(request()->query(), ['view' => 'table'])) }}"
                    title="Tabel Perbandingan 4 Kriteria"
                    class="h-7 px-2.5 rounded text-xs inline-flex items-center gap-1 transition-colors {{ ($displayMode ?? 'grid') === 'table' ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]' }}"
                >
                    <i data-lucide="table-2" class="w-3.5 h-3.5"></i>
                    <span class="hidden sm:inline">Bandingkan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Active Filter Chips -->
    @if($activeFiltersCount > 0)
        <div class="flex flex-wrap items-center gap-1.5">
            @if(request()->filled('q'))
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B]">
                    "{{ request('q') }}"
                </span>
            @endif
            @if(request()->filled('area'))
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B]">
                    Area: {{ request('area') }}
                </span>
            @endif
            @if(request()->filled('price_range'))
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-white border border-[#E4E4E7] text-xs font-mono-tabular text-[#09090B]">
                    {{ request('price_range') }}
                </span>
            @endif
            @if(request()->filled('category'))
                @php
                    $selectedCatObj = ($categories ?? collect())->first(fn ($c) => (string) $c->id === (string) request('category') || $c->slug === request('category'));
                @endphp
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B]">
                    {{ $selectedCatObj->name ?? request('category') }}
                </span>
            @endif
            @if((float) request('min_score', 0) > 0)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-white border border-[#E4E4E7] text-xs font-mono-tabular text-[#09090B]">
                    Skor &ge; {{ number_format((float) request('min_score'), 1) }}
                </span>
            @endif
            @if((float) request('min_wifi', 0) > 0)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-white border border-[#E4E4E7] text-xs font-mono-tabular text-[#09090B]">
                    Wi-Fi &ge; {{ number_format((float) request('min_wifi'), 1) }}
                </span>
            @endif
            @if((float) request('min_taste', 0) > 0)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-white border border-[#E4E4E7] text-xs font-mono-tabular text-[#09090B]">
                    Rasa &ge; {{ number_format((float) request('min_taste'), 1) }}
                </span>
            @endif
            @if((float) request('min_ambience', 0) > 0)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-white border border-[#E4E4E7] text-xs font-mono-tabular text-[#09090B]">
                    Suasana &ge; {{ number_format((float) request('min_ambience'), 1) }}
                </span>
            @endif
            @foreach($selectedFacilities as $facilityChip)
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B]">
                    {{ $facilityChip }}
                </span>
            @endforeach
            @if(request('only_verified'))
                <x-admin.badge variant="verified">&ge; 50% Verified</x-admin.badge>
            @endif
            <a href="{{ route('places.index', ['view' => $displayMode ?? 'grid']) }}" class="text-xs text-[#B84A27] hover:underline px-2 py-1">
                Hapus semua
            </a>
        </div>
    @endif

    <!-- Main Grid: Sticky Filter Sidebar + Results -->
    <form
        id="catalogFilterForm"
        x-ref="catalogFilterForm"
        method="GET"
        action="{{ route('places.index') }}"
        class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
    >
        <input type="hidden" name="view" value="{{ $displayMode ?? 'grid' }}">

        <!-- Mobile Drawer Backdrop -->
        <div
            x-show="mobileFilterOpen"
            x-cloak
            @click="mobileFilterOpen = false"
            class="fixed inset-0 z-40 bg-black/40 lg:hidden"
        ></div>

        <!-- Single Responsive Filter Panel (Slide-Over on <lg, Sticky Sidebar on lg+) -->
        <aside
            @resize.window="if (window.innerWidth >= 1024) mobileFilterOpen = false"
            :class="mobileFilterOpen ? 'fixed inset-y-0 left-0 z-50 w-80 max-w-[85vw] overflow-y-auto p-5 block bg-white border-r border-[#E4E4E7]' : 'hidden lg:block lg:col-span-3 bg-white border border-[#E4E4E7] rounded-lg p-5 lg:sticky lg:top-20'"
        >
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#E4E4E7]">
                <span class="text-xs font-semibold text-[#09090B] inline-flex items-center gap-1.5">
                    <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 text-[#71717A]"></i>
                    Filter Multi-Kriteria
                </span>
                <div class="flex items-center gap-2">
                    @if($activeFiltersCount > 0)
                        <span class="font-mono-tabular text-[10px] px-1.5 py-0.5 rounded bg-[#F4F4F5] text-[#09090B]">
                            {{ $activeFiltersCount }} aktif
                        </span>
                    @endif
                    <button
                        type="button"
                        @click="mobileFilterOpen = false"
                        aria-label="Tutup filter"
                        class="lg:hidden p-1 text-[#71717A] hover:text-[#09090B] cursor-pointer"
                    >
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            @include('places.partials.filter-panel')
        </aside>

        <!-- Results Container (9 cols) -->
        <div class="lg:col-span-9 space-y-5">
            @if($places->isEmpty())
                <div class="bg-white border border-[#E4E4E7] rounded-lg p-12 text-center space-y-3">
                    <i data-lucide="compass" class="w-7 h-7 text-[#71717A] mx-auto"></i>
                    <div class="space-y-1">
                        <h3 class="text-sm font-semibold text-[#09090B]">Tidak ada tempat yang cocok dengan filter</h3>
                        <p class="text-xs text-[#71717A]">Coba longgarkan batas skor kriteria atau hapus sebagian filter.</p>
                    </div>
                    <a
                        href="{{ route('places.index') }}"
                        class="inline-flex items-center justify-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5]"
                    >
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        Reset Filter
                    </a>
                </div>
            @elseif(($displayMode ?? 'grid') === 'table')
                <!-- Comparison Table Mode -->
                <div class="bg-white border border-[#E4E4E7] rounded-lg overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] font-mono-tabular text-[10px] uppercase text-[#71717A]">
                                <th class="py-3 px-4">Tempat</th>
                                <th class="py-3 px-3">Skor</th>
                                <th class="py-3 px-3">Rasa</th>
                                <th class="py-3 px-3">Suasana</th>
                                <th class="py-3 px-3">Wi-Fi</th>
                                <th class="py-3 px-3">Harga</th>
                                <th class="py-3 px-3">Verified</th>
                                <th class="py-3 px-4 text-right">Rentang</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4E4E7]">
                            @foreach($places as $place)
                                <tr class="hover:bg-[#FAFAFA] transition-colors">
                                    <td class="py-3 px-4">
                                        <a href="{{ route('places.show', $place->id) }}" class="font-semibold text-[#09090B] hover:text-[#B84A27] block">
                                            {{ $place->name }}
                                        </a>
                                        <div class="text-[11px] text-[#71717A]">{{ $place->category->name ?? 'Kuliner' }} · {{ $place->city }}</div>
                                    </td>
                                    <td class="py-3 px-3 font-mono-tabular font-semibold text-[#09090B]">{{ number_format((float) $place->avg_total_score, 2) }}</td>
                                    <td class="py-3 px-3 font-mono-tabular text-[#52525B]">{{ number_format((float) $place->avg_taste_score, 1) }}</td>
                                    <td class="py-3 px-3 font-mono-tabular text-[#52525B]">{{ number_format((float) $place->avg_ambience_score, 1) }}</td>
                                    <td class="py-3 px-3 font-mono-tabular font-medium text-[#09090B]">{{ number_format((float) $place->avg_wifi_socket_score, 1) }}</td>
                                    <td class="py-3 px-3 font-mono-tabular text-[#52525B]">{{ number_format((float) $place->avg_price_value_score, 1) }}</td>
                                    <td class="py-3 px-3">
                                        <x-admin.badge :variant="($place->verified_pct ?? 0) >= 50 ? 'verified' : 'neutral'">
                                            {{ $place->verified_pct ?? 0 }}%
                                        </x-admin.badge>
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono-tabular text-[#52525B]">{{ $place->price_range ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- Grid Cards Mode -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($places as $place)
                        @include('places.partials.place-card', ['place' => $place, 'bookmarkedIds' => $bookmarkedIds ?? []])
                    @endforeach
                </div>
            @endif

            @if($places->hasPages())
                <div class="bg-white border border-[#E4E4E7] rounded-lg px-4 py-3">
                    {{ $places->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </form>
</div>
@endsection

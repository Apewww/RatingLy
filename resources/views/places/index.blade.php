<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Katalog Tempat — RatingLy</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .font-mono-tabular {
            font-variant-numeric: tabular-nums;
        }

        input[type="range"].shadcn-slider {
            -webkit-appearance: none;
            appearance: none;
            width: 100%;
            height: 6px;
            background: #E4E4E7;
            border-radius: 9999px;
            outline: none;
            cursor: pointer;
        }

        input[type="range"].shadcn-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 9999px;
            background: #FFFFFF;
            border: 2px solid #09090B;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
            cursor: pointer;
            transition: transform 120ms ease, border-color 120ms ease;
        }

        input[type="range"].shadcn-slider::-webkit-slider-thumb:hover {
            transform: scale(1.08);
            border-color: #B84A27;
        }

        input[type="range"].shadcn-slider::-moz-range-thumb {
            width: 16px;
            height: 16px;
            border-radius: 9999px;
            background: #FFFFFF;
            border: 2px solid #09090B;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
            cursor: pointer;
        }
    </style>
</head>
<body class="bg-[#FAFAFA] text-[#09090B] antialiased min-h-screen flex flex-col">
    @php
        $areasList = $areas ?? ['Semua Area', 'Cimahi', 'Dago', 'Braga', 'Ciumbuleuit', 'Riau', 'Buah Batu'];
        $categoriesList = $categories ?? collect(['Spot WFC', 'Kafe', 'Restoran', 'Kaki Lima']);
        $facilitiesList = $allFacilities ?? ['Wi-Fi Cepat', 'Banyak Stopkontak', 'Ruang AC', 'Area Outdoor', 'Mushola', 'Parkir Luas'];

        $currentQ = is_string($q ?? null) ? $q : (is_string(request('q')) ? request('q') : '');
        $currentArea = is_string($area ?? null) ? $area : (is_string(request('area')) ? request('area') : 'Semua Area');
        $currentCategories = array_values(array_filter((array) ($selectedCategories ?? request('categories', [])), fn($v) => is_scalar($v) && (string) $v !== ''));
        $currentMinWifi = (float) ($minWifi ?? request('min_wifi', 0));
        $currentMinTaste = (float) ($minTaste ?? request('min_taste', 0));
        $currentMinAmbience = (float) ($minAmbience ?? request('min_ambience', 0));
        $currentPriceTier = is_string($priceTier ?? null) ? $priceTier : (is_string(request('price_tier')) ? request('price_tier') : 'all');
        $currentFacilities = array_values(array_filter((array) ($selectedFacilities ?? request('facilities', [])), fn($v) => is_scalar($v) && (string) $v !== ''));
        $currentOnlyVerified50 = (bool) ($onlyVerified50 ?? request()->boolean('only_verified_50'));
        $currentSort = is_string($sort ?? null) ? $sort : (is_string(request('sort')) ? request('sort') : 'rating');
        $currentDisplayMode = is_string($displayMode ?? null) ? $displayMode : (is_string(request('view')) ? request('view') : 'grid');

        $totalCatalogCount = $totalPlacesCount ?? (method_exists($places, 'total') ? $places->total() : $places->count());
        $displayedTotal = method_exists($places, 'total') ? $places->total() : $places->count();

        $hasActiveFilters =
            $currentQ !== '' ||
            $currentArea !== 'Semua Area' ||
            count($currentCategories) > 0 ||
            $currentMinWifi > 0 ||
            $currentMinTaste > 0 ||
            $currentMinAmbience > 0 ||
            $currentPriceTier !== 'all' ||
            count($currentFacilities) > 0 ||
            $currentOnlyVerified50;

        $activeFilterCount =
            ($currentQ !== '' ? 1 : 0) +
            ($currentArea !== 'Semua Area' ? 1 : 0) +
            count($currentCategories) +
            ($currentMinWifi > 0 ? 1 : 0) +
            ($currentMinTaste > 0 ? 1 : 0) +
            ($currentMinAmbience > 0 ? 1 : 0) +
            ($currentPriceTier !== 'all' ? 1 : 0) +
            count($currentFacilities) +
            ($currentOnlyVerified50 ? 1 : 0);

        $resolveCategoryLabel = function ($cat): string {
            if (is_object($cat)) {
                return (string) ($cat->name ?? $cat->slug ?? 'Umum');
            }
            if (is_array($cat)) {
                return (string) ($cat['name'] ?? $cat['slug'] ?? 'Umum');
            }
            return (string) ($cat ?? 'Umum');
        };
    @endphp

        {{-- Navbar Terang Editorial --}}
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-[#E4E4E7]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between gap-4">
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="inline-flex items-center">
                        <x-ratingly-logo size="md" />
                    </a>
    
                    <nav class="hidden md:flex items-center gap-1.5 text-xs">
                        <a
                            href="{{ route('home') }}"
                            class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('home') ? 'bg-[#F4F4F5] text-[#09090B] font-semibold' : 'text-[#52525B] hover:text-[#09090B] hover:bg-[#FAFAFA]' }}"
                        >
                            Beranda
                        </a>
                        <a
                            href="{{ route('places.index') }}"
                            class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('places.index') ? 'bg-[#F4F4F5] text-[#09090B] font-semibold' : 'text-[#52525B] hover:text-[#09090B] hover:bg-[#FAFAFA]' }}"
                        >
                            Katalog
                        </a>
                        @if(Route::has('bookmarks.index'))
                            <a
                                href="{{ route('bookmarks.index') }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('bookmarks.*') ? 'bg-[#F4F4F5] text-[#09090B] font-semibold' : 'text-[#52525B] hover:text-[#09090B] hover:bg-[#FAFAFA]' }}"
                            >
                                <span>Tersimpan</span>
                                <span id="nav-saved-count" class="px-1.5 py-0.5 rounded bg-[#F4F4F5] text-[#52525B] font-mono-tabular text-[10px] font-medium">2</span>
                            </a>
                        @endif
                    </nav>
                </div>
    
                <div class="flex items-center gap-3 text-xs">
                    {{-- Switcher Peran: Guest | Member | Admin --}}
                    <div id="role-switcher" role="group" aria-label="Pilih mode peran" class="inline-flex items-center p-0.5 rounded-lg bg-[#F4F4F5] border border-[#E4E4E7]">
                        @foreach(['guest' => 'Guest', 'member' => 'Member', 'admin' => 'Admin'] as $roleKey => $roleText)
                            <button
                                type="button"
                                data-role-option="{{ $roleKey }}"
                                class="role-switch-btn h-7 px-2.5 rounded-md text-xs transition-all cursor-pointer {{ $roleKey === 'member' ? 'bg-white text-[#09090B] font-semibold border border-[#E4E4E7]/80 shadow-2xs' : 'text-[#71717A] hover:text-[#09090B] font-medium border border-transparent' }}"
                            >
                                {{ $roleText }}
                            </button>
                        @endforeach
                    </div>
    
                    {{-- Tampilan Saat Role = Guest (Masuk & Daftar) --}}
                    <div id="nav-guest-actions" class="hidden items-center gap-3">
                        @if(Route::has('login'))
                            <a href="{{ route('login') }}" class="text-xs font-medium text-[#52525B] hover:text-[#09090B] transition-colors">
                                Masuk
                            </a>
                        @else
                            <a href="#masuk" class="text-xs font-medium text-[#52525B] hover:text-[#09090B] transition-colors">
                                Masuk
                            </a>
                        @endif
    
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="h-8 px-3.5 rounded-lg bg-[#18181B] text-white hover:bg-[#27272A] text-xs font-semibold inline-flex items-center transition-colors">
                                Daftar
                            </a>
                        @else
                            <a href="#daftar" class="h-8 px-3.5 rounded-lg bg-[#18181B] text-white hover:bg-[#27272A] text-xs font-semibold inline-flex items-center transition-colors">
                                Daftar
                            </a>
                        @endif
                    </div>
    
                    {{-- Tampilan Saat Role = Member / Admin (Chip Profil + Dropdown) --}}
                    <div id="nav-member-menu" class="relative inline-flex items-center">
                        <button
                            type="button"
                            id="nav-profile-trigger"
                            aria-expanded="false"
                            aria-haspopup="menu"
                            class="inline-flex items-center gap-2 h-8 pl-1.5 pr-2.5 rounded-lg bg-white hover:bg-[#FAFAFA] border border-[#E4E4E7] text-xs text-[#09090B] transition-colors cursor-pointer"
                        >
                            <span id="nav-user-avatar" class="w-5 h-5 rounded-full bg-[#18181B] text-white font-mono-tabular text-[10px] font-semibold inline-flex items-center justify-center">
                                {{ auth()->check() ? strtoupper(mb_substr(auth()->user()->name, 0, 1)) : 'R' }}
                            </span>
                            <span id="nav-user-label" class="font-medium text-[#09090B]">
                                {{ auth()->check() ? auth()->user()->name : 'Rafly A.' }}
                            </span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-[#71717A]"></i>
                        </button>
    
                        <div
                            id="nav-profile-dropdown"
                            role="menu"
                            class="hidden absolute right-0 top-full mt-2 w-56 rounded-xl bg-white border border-[#E4E4E7] shadow-lg py-1.5 z-40 text-left"
                        >
                            <div class="px-3.5 py-2 border-b border-[#F4F4F5]">
                                <div id="nav-dropdown-name" class="text-xs font-semibold text-[#09090B]">
                                    {{ auth()->check() ? auth()->user()->name : 'Rafly A.' }}
                                </div>
                                <div id="nav-dropdown-email" class="text-[11px] text-[#71717A] truncate mt-0.5">
                                    {{ auth()->check() ? auth()->user()->email : 'rafly@ratingly.id' }}
                                </div>
                            </div>
    
                            <div class="py-1 border-b border-[#F4F4F5]">
                                <a
                                    href="{{ Route::has('reviews.index') ? route('reviews.index') : (Route::has('reviews.create') ? route('reviews.create') : '#ulasan-saya') }}"
                                    role="menuitem"
                                    class="flex items-center gap-2.5 px-3.5 py-2 text-xs text-[#09090B] hover:bg-[#FAFAFA] transition-colors"
                                >
                                    <i data-lucide="message-square-text" class="w-3.5 h-3.5 text-[#52525B] shrink-0"></i>
                                    <span>Ulasan Saya</span>
                                </a>
    
                                <a
                                    href="{{ Route::has('bookmarks.index') ? route('bookmarks.index') : '#tersimpan' }}"
                                    role="menuitem"
                                    class="flex items-center gap-2.5 px-3.5 py-2 text-xs text-[#09090B] hover:bg-[#FAFAFA] transition-colors"
                                >
                                    <i data-lucide="bookmark" class="w-3.5 h-3.5 text-[#52525B] shrink-0"></i>
                                    <span id="nav-dropdown-saved">Tersimpan (2)</span>
                                </a>
    
                                <a
                                    id="nav-admin-moderation-link"
                                    href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#moderasi' }}"
                                    role="menuitem"
                                    class="hidden items-center gap-2.5 px-3.5 py-2 text-xs text-[#09090B] hover:bg-[#FAFAFA] transition-colors"
                                >
                                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#52525B] shrink-0"></i>
                                    <span>Dashboard Moderasi</span>
                                </a>
                            </div>
    
                            <div class="pt-1">
                                @if(Route::has('logout'))
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            role="menuitem"
                                            class="w-full flex items-center gap-2.5 px-3.5 py-2 text-xs font-medium text-[#DC2626] hover:bg-[#FEF2F2] transition-colors cursor-pointer text-left"
                                        >
                                            <i data-lucide="log-out" class="w-3.5 h-3.5 text-[#DC2626] shrink-0"></i>
                                            <span>Keluar</span>
                                        </button>
                                    </form>
                                @else
                                    <button
                                        type="button"
                                        id="nav-simulated-logout"
                                        role="menuitem"
                                        class="w-full flex items-center gap-2.5 px-3.5 py-2 text-xs font-medium text-[#DC2626] hover:bg-[#FEF2F2] transition-colors cursor-pointer text-left"
                                    >
                                        <i data-lucide="log-out" class="w-3.5 h-3.5 text-[#DC2626] shrink-0"></i>
                                        <span>Keluar</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>    
            </div>
        </header>
    

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">
                {{-- Header Katalog & Kontrol Urutan / Tampilan --}}
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-6 border-b border-[#E4E4E7]">
                    <div>
                        <div class="font-mono-tabular text-[11px] uppercase tracking-[0.08em] text-[#71717A] mb-1.5">
                            KATALOG DIREKTORI
                        </div>
                        <h1 class="text-[15px] sm:text-[24px] font-bold tracking-[-0.02em] leading-[1.15] text-[#09090B]">
                            Semua Tempat Kuliner &amp; Spot WFC
                        </h1>
                        <p id="catalog-count-subtitle" class="text-[13px] text-[#71717A] mt-2">
                            Menampilkan <span class="font-semibold text-[#09090B]">{{ $displayedTotal }}</span> dari
                            <span>{{ $totalCatalogCount }}</span> lokasi Bandung &amp; Cimahi.
                        </p>
                    </div>
        
                    <div class="flex flex-wrap items-center gap-2">
                        <select
                            name="sort"
                            form="catalog-filter-form"
                            aria-label="Urutkan tempat"
                            class="h-8 px-2.5 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B] focus:outline-none focus:border-[#18181B]"
                        >
                            <option value="rating" @selected($currentSort === 'rating')>Urutkan: Skor Tertinggi</option>
                            <option value="wifi" @selected(in_array($currentSort, ['wifi', 'wifi_desc'], true))>Urutkan: Wi-Fi Terbaik</option>
                            <option value="verified" @selected($currentSort === 'verified')>Urutkan: % Verified Tertinggi</option>
                            <option value="price" @selected($currentSort === 'price')>Urutkan: Harga Terendah</option>
                        </select>
        
                        <div class="inline-flex bg-white border border-[#E4E4E7] rounded-md p-0.5">
                            <a
                                href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}"
                                class="h-7 px-2.5 rounded text-xs inline-flex items-center gap-1.5 {{ $currentDisplayMode === 'grid' ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]' }}"
                            >
                                <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i>
                                <span>Grid</span>
                            </a>
                            <a
                                href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}"
                                class="h-7 px-2.5 rounded text-xs inline-flex items-center gap-1.5 {{ $currentDisplayMode === 'table' ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]' }}"
                            >
                                <i data-lucide="table-2" class="w-3.5 h-3.5"></i>
                                <span>Bandingkan</span>
                            </a>
                        </div>
                    </div>
                </div>
        

        {{-- Baris Active Filter Chips Membentang Penuh di Bawah Header --}}
        <div id="catalog-active-chips" class="pt-4 {{ $hasActiveFilters ? '' : 'hidden' }}">
            @if($hasActiveFilters)
                <div class="flex flex-wrap items-center gap-2">
                    @if($currentQ !== '')
                        <a
                            href="{{ request()->fullUrlWithQuery(['q' => null, 'page' => null]) }}"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-[#E4E4E7] hover:border-[#D4D4D8] text-xs font-medium text-[#09090B] transition-colors"
                        >
                            <span>"{{ $currentQ }}"</span>
                            <span class="text-[#71717A] font-mono-tabular leading-none">&times;</span>
                        </a>
                    @endif

                    @if($currentArea !== 'Semua Area')
                        <a
                            href="{{ request()->fullUrlWithQuery(['area' => null, 'page' => null]) }}"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-[#E4E4E7] hover:border-[#D4D4D8] text-xs font-medium text-[#09090B] transition-colors"
                        >
                            <span>Area: {{ $currentArea }}</span>
                            <span class="text-[#71717A] font-mono-tabular leading-none">&times;</span>
                        </a>
                    @endif

                    @foreach($currentCategories as $catItem)
                        @php
                            $remainingCats = array_values(array_filter($currentCategories, fn ($c) => (string) $c !== (string) $catItem));
                        @endphp
                        <a
                            href="{{ request()->fullUrlWithQuery(['categories' => count($remainingCats) > 0 ? $remainingCats : null, 'page' => null]) }}"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-[#E4E4E7] hover:border-[#D4D4D8] text-xs font-medium text-[#09090B] transition-colors"
                        >
                            <span>{{ (string) $catItem }}</span>
                            <span class="text-[#71717A] font-mono-tabular leading-none">&times;</span>
                        </a>
                    @endforeach

                    @if($currentMinWifi > 0)
                        <a
                            href="{{ request()->fullUrlWithQuery(['min_wifi' => null, 'page' => null]) }}"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-[#E4E4E7] hover:border-[#D4D4D8] text-xs font-medium text-[#09090B] transition-colors"
                        >
                            <span>Wi-Fi &ge; {{ number_format($currentMinWifi, 1) }}</span>
                            <span class="text-[#71717A] font-mono-tabular leading-none">&times;</span>
                        </a>
                    @endif

                    @if($currentMinTaste > 0)
                        <a
                            href="{{ request()->fullUrlWithQuery(['min_taste' => null, 'page' => null]) }}"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-[#E4E4E7] hover:border-[#D4D4D8] text-xs font-medium text-[#09090B] transition-colors"
                        >
                            <span>Rasa &ge; {{ number_format($currentMinTaste, 1) }}</span>
                            <span class="text-[#71717A] font-mono-tabular leading-none">&times;</span>
                        </a>
                    @endif

                    @if($currentMinAmbience > 0)
                        <a
                            href="{{ request()->fullUrlWithQuery(['min_ambience' => null, 'page' => null]) }}"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-[#E4E4E7] hover:border-[#D4D4D8] text-xs font-medium text-[#09090B] transition-colors"
                        >
                            <span>Suasana &ge; {{ number_format($currentMinAmbience, 1) }}</span>
                            <span class="text-[#71717A] font-mono-tabular leading-none">&times;</span>
                        </a>
                    @endif

                    @if($currentPriceTier !== 'all')
                        <a
                            href="{{ request()->fullUrlWithQuery(['price_tier' => null, 'page' => null]) }}"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-[#E4E4E7] hover:border-[#D4D4D8] text-xs font-medium text-[#09090B] transition-colors"
                        >
                            <span>{{ $currentPriceTier === 'low' ? '< Rp 35k' : ($currentPriceTier === 'mid' ? 'Rp 35k - 55k' : '> Rp 55k') }}</span>
                            <span class="text-[#71717A] font-mono-tabular leading-none">&times;</span>
                        </a>
                    @endif

                    @foreach($currentFacilities as $facItem)
                        @php
                            $remainingFacs = array_values(array_filter($currentFacilities, fn ($f) => (string) $f !== (string) $facItem));
                        @endphp
                        <a
                            href="{{ request()->fullUrlWithQuery(['facilities' => count($remainingFacs) > 0 ? $remainingFacs : null, 'page' => null]) }}"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-[#E4E4E7] hover:border-[#D4D4D8] text-xs font-medium text-[#09090B] transition-colors"
                        >
                            <span>{{ (string) $facItem }}</span>
                            <span class="text-[#71717A] font-mono-tabular leading-none">&times;</span>
                        </a>
                    @endforeach

                    @if($currentOnlyVerified50)
                        <a
                            href="{{ request()->fullUrlWithQuery(['only_verified_50' => null, 'page' => null]) }}"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[#ECFDF5] border border-[#A7F3D0] text-xs font-medium text-[#047857] transition-colors"
                        >
                            <span>&ge; 50% Verified</span>
                            <span class="font-mono-tabular leading-none">&times;</span>
                        </a>
                    @endif

                    <a href="{{ route('places.index') }}" class="text-xs font-medium text-[#B84A27] hover:underline px-2 py-1">
                        Hapus semua
                    </a>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-6 items-start">
            {{-- Sidebar Filter --}}
            <aside class="lg:col-span-3 bg-white border border-[#E4E4E7] rounded-lg p-5 lg:sticky lg:top-20">
                <div id="sidebar-filter-header" class="flex items-center justify-between pb-3 mb-4 border-b border-[#E4E4E7]">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#09090B]">
                        <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 text-[#52525B]"></i>
                        <span>Filter Multi-Kriteria</span>
                    </span>
                    @if($activeFilterCount > 0)
                        <span class="px-1.5 py-0.5 rounded bg-[#F4F4F5] font-mono-tabular text-[10px] font-medium text-[#52525B]">
                            {{ $activeFilterCount }} aktif
                        </span>
                    @endif
                </div>

                <form id="catalog-filter-form" method="GET" action="{{ route('places.index') }}" class="space-y-5">
                    <input type="hidden" name="view" value="{{ $currentDisplayMode }}" />

                    {{-- Kata Kunci --}}
                    <div class="space-y-1.5">
                        <label for="filter-q" class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Kata Kunci</label>
                        <div class="relative">
                            <i data-lucide="search" class="w-3.5 h-3.5 text-[#71717A] absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <input
                                id="filter-q"
                                type="text"
                                name="q"
                                value="{{ $currentQ }}"
                                placeholder="Cari nama atau alamat..."
                                class="w-full h-9 pl-8 pr-3 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
                            />
                        </div>
                    </div>

                    {{-- Area Bandung & Cimahi --}}
                    <div class="space-y-1.5">
                        <label for="filter-area" class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Area Bandung &amp; Cimahi</label>
                        <select
                            id="filter-area"
                            name="area"
                            class="w-full h-9 px-3 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B] focus:outline-none focus:border-[#18181B]"
                        >
                            @foreach($areasList as $areaOption)
                                @php $areaLabel = is_object($areaOption) ? ($areaOption->name ?? '') : (string) $areaOption; @endphp
                                <option value="{{ $areaLabel }}" @selected($currentArea === $areaLabel)>{{ $areaLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Kategori dengan Checkbox Terlihat --}}
                    <div class="space-y-2">
                        <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Kategori</div>
                        <div class="grid grid-cols-2 gap-1.5">
                            @foreach($categoriesList as $catOption)
                                @php
                                    $catLabel = $resolveCategoryLabel($catOption);
                                    $checked = in_array($catLabel, $currentCategories, true);
                                @endphp
                                <label class="h-8 px-2.5 rounded-md border text-xs flex items-center gap-2 cursor-pointer transition-colors {{ $checked ? 'bg-white text-[#09090B] border-[#09090B] font-semibold' : 'bg-white text-[#52525B] border-[#E4E4E7] hover:border-[#D4D4D8]' }}">
                                    <input
                                        type="checkbox"
                                        name="categories[]"
                                        value="{{ $catLabel }}"
                                        @checked($checked)
                                        class="w-3.5 h-3.5 rounded-[3px] border-[#09090B] accent-[#09090B] shrink-0 cursor-pointer"
                                    />
                                    <span class="truncate">{{ $catLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Minimum Skor Kriteria --}}
                    <div class="space-y-3.5 pt-3 border-t border-[#E4E4E7]">
                        <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Minimum Skor Kriteria</div>

                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="inline-flex items-center gap-1.5 text-[#09090B]">
                                    <i data-lucide="wifi" class="w-3.5 h-3.5 text-[#52525B]"></i>
                                    <span>Wi-Fi &amp; Colokan</span>
                                </span>
                                <span id="lbl-min-wifi" class="font-mono-tabular font-medium text-[#09090B]">
                                    {{ $currentMinWifi > 0 ? '≥ ' . number_format($currentMinWifi, 1) : 'Semua' }}
                                </span>
                            </div>
                            <input
                                type="range"
                                name="min_wifi"
                                min="0"
                                max="5"
                                step="0.5"
                                value="{{ $currentMinWifi }}"
                                oninput="document.getElementById('lbl-min-wifi').textContent = parseFloat(this.value) > 0 ? '≥ ' + parseFloat(this.value).toFixed(1) : 'Semua'"
                                class="shadcn-slider"
                            />
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="inline-flex items-center gap-1.5 text-[#09090B]">
                                    <i data-lucide="utensils" class="w-3.5 h-3.5 text-[#52525B]"></i>
                                    <span>Rasa</span>
                                </span>
                                <span id="lbl-min-taste" class="font-mono-tabular font-medium text-[#09090B]">
                                    {{ $currentMinTaste > 0 ? '≥ ' . number_format($currentMinTaste, 1) : 'Semua' }}
                                </span>
                            </div>
                            <input
                                type="range"
                                name="min_taste"
                                min="0"
                                max="5"
                                step="0.5"
                                value="{{ $currentMinTaste }}"
                                oninput="document.getElementById('lbl-min-taste').textContent = parseFloat(this.value) > 0 ? '≥ ' + parseFloat(this.value).toFixed(1) : 'Semua'"
                                class="shadcn-slider"
                            />
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="inline-flex items-center gap-1.5 text-[#09090B]">
                                    <i data-lucide="armchair" class="w-3.5 h-3.5 text-[#52525B]"></i>
                                    <span>Suasana</span>
                                </span>
                                <span id="lbl-min-ambience" class="font-mono-tabular font-medium text-[#09090B]">
                                    {{ $currentMinAmbience > 0 ? '≥ ' . number_format($currentMinAmbience, 1) : 'Semua' }}
                                </span>
                            </div>
                            <input
                                type="range"
                                name="min_ambience"
                                min="0"
                                max="5"
                                step="0.5"
                                value="{{ $currentMinAmbience }}"
                                oninput="document.getElementById('lbl-min-ambience').textContent = parseFloat(this.value) > 0 ? '≥ ' + parseFloat(this.value).toFixed(1) : 'Semua'"
                                class="shadcn-slider"
                            />
                        </div>
                    </div>

                    {{-- Rentang Harga --}}
                    <div class="space-y-2 pt-3 border-t border-[#E4E4E7]">
                        <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Rentang Harga</div>
                        <div class="grid grid-cols-2 gap-1.5">
                            @foreach(['all' => 'Semua', 'low' => '< Rp 35k', 'mid' => 'Rp 35k - 55k', 'high' => '> Rp 55k'] as $tierKey => $tierLabel)
                                <label class="h-8 px-2 rounded-md border text-xs font-mono-tabular flex items-center justify-center cursor-pointer transition-colors {{ $currentPriceTier === $tierKey ? 'bg-[#18181B] text-white border-[#18181B]' : 'bg-white text-[#52525B] border-[#E4E4E7] hover:border-[#D4D4D8]' }}">
                                    <input
                                        type="radio"
                                        name="price_tier"
                                        value="{{ $tierKey }}"
                                        @checked($currentPriceTier === $tierKey)
                                        class="hidden"
                                    />
                                    <span>{{ $tierLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Fasilitas --}}
                    <div class="space-y-2 pt-3 border-t border-[#E4E4E7]">
                        <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Fasilitas</div>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($facilitiesList as $facOption)
                                @php
                                    $facLabel = (string) $facOption;
                                    $facActive = in_array($facLabel, $currentFacilities, true);
                                @endphp
                                <label class="px-2.5 py-1 rounded-md border text-[11px] cursor-pointer transition-colors {{ $facActive ? 'bg-[#18181B] text-white border-[#18181B]' : 'bg-white text-[#52525B] border-[#E4E4E7] hover:border-[#D4D4D8]' }}">
                                    <input
                                        type="checkbox"
                                        name="facilities[]"
                                        value="{{ $facLabel }}"
                                        @checked($facActive)
                                        class="hidden"
                                    />
                                    <span>{{ $facLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Mayoritas Verified --}}
                    <div class="pt-3 border-t border-[#E4E4E7]">
                        <label class="w-full p-3 rounded-md border text-left flex items-center justify-between gap-2 cursor-pointer transition-colors {{ $currentOnlyVerified50 ? 'bg-[#ECFDF5] border-[#A7F3D0] text-[#047857]' : 'bg-[#FAFAFA] border-[#E4E4E7] text-[#52525B]' }}">
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 {{ $currentOnlyVerified50 ? 'text-[#047857]' : 'text-[#52525B]' }}"></i>
                                <span>Mayoritas Verified (&ge; 50%)</span>
                            </span>
                            <input
                                type="checkbox"
                                name="only_verified_50"
                                value="1"
                                @checked($currentOnlyVerified50)
                                class="w-3.5 h-3.5 rounded accent-[#047857] shrink-0"
                            />
                        </label>
                    </div>

                    @if($hasActiveFilters)
                        <div class="pt-1">
                            <a href="{{ route('places.index') }}" class="h-8 px-3 rounded-md bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] text-xs font-medium inline-flex items-center justify-center w-full">
                                Reset Semua Filter
                            </a>
                        </div>
                    @endif
                </form>
            </aside>

            {{-- Hasil Katalog (Grid / Tabel Bandingkan) --}}
            <section id="catalog-results-container" class="lg:col-span-9 space-y-4">
                @if($places->count() === 0)
                    <div class="bg-white border border-[#E4E4E7] rounded-lg p-12 text-center space-y-3">
                        <div class="text-sm font-semibold text-[#09090B]">Tidak ada tempat yang cocok dengan filter</div>
                        <p class="text-xs text-[#52525B] max-w-sm mx-auto">
                            Coba longgarkan batas minimum skor kriteria atau reset filter untuk melihat kembali seluruh katalog.
                        </p>
                        <a href="{{ route('places.index') }}" class="h-8 px-3 rounded-md bg-[#18181B] text-white hover:bg-[#27272A] text-xs font-medium inline-flex items-center">
                            Reset Semua Filter
                        </a>
                    </div>
                @elseif($currentDisplayMode === 'table')
                    <div class="bg-white border border-[#E4E4E7] rounded-lg overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
                                    <th class="py-3 px-4">Tempat</th>
                                    <th class="py-3 px-3">Area</th>
                                    <th class="py-3 px-3">Harga</th>
                                    <th class="py-3 px-3 text-right">Rasa</th>
                                    <th class="py-3 px-3 text-right">Suasana</th>
                                    <th class="py-3 px-3 text-right">Wi-Fi</th>
                                    <th class="py-3 px-3 text-right">Harga</th>
                                    <th class="py-3 px-3 text-right">Skor</th>
                                    <th class="py-3 px-4 text-right">Verified</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E4E4E7]">
                                @foreach($places as $place)
                                    @php
                                        $rowName = (string) ($place->name ?? 'Tempat');
                                        $rowArea = (string) ($place->area ?? '-');
                                        $rowPrice = (string) ($place->price_label ?? '-');
                                        $rowTaste = (float) ($place->taste_score ?? $place->avg_taste_score ?? 0);
                                        $rowAmbience = (float) ($place->ambience_score ?? $place->avg_ambience_score ?? 0);
                                        $rowWifi = (float) ($place->wifi_score ?? $place->avg_wifi_socket_score ?? 0);
                                        $rowValue = (float) ($place->value_score ?? $place->avg_price_value_score ?? 0);
                                        $rowOverall = (float) ($place->overall_score ?? $place->avg_total_score ?? 0);
                                        $rowVerified = (int) round((float) ($place->verified_pct ?? 0));
                                    @endphp
                                    <tr class="hover:bg-[#FAFAFA]">
                                        <td class="py-3 px-4 font-medium text-[#09090B]">
                                            <a href="{{ route('places.show', $place->id) }}" class="hover:text-[#B84A27] transition-colors">
                                                {{ $rowName }}
                                            </a>
                                        </td>
                                        <td class="py-3 px-3 text-[#52525B]">{{ $rowArea }}</td>
                                        <td class="py-3 px-3 font-mono-tabular text-[#52525B] whitespace-nowrap">{{ $rowPrice }}</td>
                                        <td class="py-3 px-3 font-mono-tabular text-right">{{ number_format($rowTaste, 1) }}</td>
                                        <td class="py-3 px-3 font-mono-tabular text-right">{{ number_format($rowAmbience, 1) }}</td>
                                        <td class="py-3 px-3 font-mono-tabular text-right">{{ number_format($rowWifi, 1) }}</td>
                                        <td class="py-3 px-3 font-mono-tabular text-right">{{ number_format($rowValue, 1) }}</td>
                                        <td class="py-3 px-3 font-mono-tabular font-semibold text-right text-[#09090B]">{{ number_format($rowOverall, 2) }}</td>
                                        <td class="py-3 px-4 font-mono-tabular text-right">
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-medium {{ $rowVerified >= 50 ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#F4F4F5] text-[#52525B]' }}">
                                                {{ $rowVerified }}%
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                        @foreach($places as $place)
                            @php
                                $placeName = (string) ($place->name ?? 'Tempat');
                                $placeArea = (string) ($place->area ?? 'Bandung');
                                $priceLabelVal = (string) ($place->price_label ?? 'Rp 25k - 50k');
                                $catObj = $place->category ?? null;
                                $placeCategory = is_object($catObj)
                                    ? (string) ($catObj->name ?? 'Umum')
                                    : (is_string($catObj) && $catObj !== '' ? $catObj : 'Umum');

                                $overallVal = (float) ($place->overall_score ?? $place->avg_total_score ?? 0);
                                $tasteVal = (float) ($place->taste_score ?? $place->avg_taste_score ?? 0);
                                $ambienceVal = (float) ($place->ambience_score ?? $place->avg_ambience_score ?? 0);
                                $wifiVal = (float) ($place->wifi_score ?? $place->avg_wifi_socket_score ?? 0);
                                $valueVal = (float) ($place->value_score ?? $place->avg_price_value_score ?? 0);
                                $verifiedPctVal = (int) round((float) ($place->verified_pct ?? 0));
                                $totalReviewsVal = (int) ($place->total_reviews ?? 0);

                                $rawImg = $place->image_url ?? $place->cover_image ?? null;
                                $imageSrc = null;
                                if (is_string($rawImg) && $rawImg !== '') {
                                    $imageSrc = \Illuminate\Support\Str::startsWith($rawImg, ['http://', 'https://', '/'])
                                        ? $rawImg
                                        : \Illuminate\Support\Facades\Storage::url($rawImg);
                                }

                                $criteriaMeters = [
                                    ['label' => 'Rasa', 'val' => $tasteVal],
                                    ['label' => 'Suasana', 'val' => $ambienceVal],
                                    ['label' => 'Wi-Fi', 'val' => $wifiVal],
                                    ['label' => 'Harga', 'val' => $valueVal],
                                ];
                            @endphp

                            <article class="group h-full bg-white border border-[#E4E4E7] hover:border-[#D4D4D8] rounded-lg overflow-hidden transition-colors flex flex-col justify-between">
                                <div>
                                    <div class="relative h-44 w-full bg-[#F4F4F5] overflow-hidden">
                                        <a href="{{ route('places.show', $place->id) }}" class="block w-full h-full">
                                            @if($imageSrc)
                                                <img
                                                    src="{{ $imageSrc }}"
                                                    alt="{{ $placeName }}"
                                                    class="w-full h-full object-cover object-center group-hover:scale-[1.02] transition-transform duration-300"
                                                />
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-[11px] font-mono-tabular uppercase text-[#71717A]">
                                                    Foto Tempat
                                                </div>
                                            @endif
                                        </a>

                                        @if($verifiedPctVal > 0)
                                            <div class="absolute top-2.5 left-2.5 pointer-events-none">
                                                <span class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-[11px] font-medium bg-[#ECFDF5]/95 text-[#047857] border border-[#A7F3D0]">
                                                    <i data-lucide="shield-check" class="w-3 h-3 text-[#047857]"></i>
                                                    <span>{{ $verifiedPctVal }}% Verified</span>
                                                </span>
                                            </div>
                                        @endif

                                        <button
                                            type="button"
                                            aria-label="Simpan {{ $placeName }}"
                                            class="absolute top-2.5 right-2.5 w-7 h-7 rounded-md bg-white/95 hover:bg-white border border-[#E4E4E7] inline-flex items-center justify-center text-[#09090B] transition-colors cursor-pointer"
                                        >
                                            <i data-lucide="bookmark" class="w-3.5 h-3.5"></i>
                                        </button>

                                        <div class="absolute bottom-2.5 right-2.5 px-2 py-1 rounded-md bg-white/95 border border-[#E4E4E7] inline-flex items-center gap-1 font-mono-tabular text-xs font-semibold text-[#09090B] pointer-events-none">
                                            <span class="text-[#D97706]">&#9733;</span>
                                            <span>{{ $overallVal > 0 ? number_format($overallVal, 2) : '—' }}</span>
                                        </div>
                                    </div>

                                    <div class="p-4 space-y-1.5">
                                        <div class="flex items-center justify-between gap-2 text-[11px] text-[#71717A]">
                                            <span class="inline-flex items-center gap-1 truncate">
                                                <i data-lucide="map-pin" class="w-3 h-3 text-[#71717A] shrink-0"></i>
                                                <span class="truncate">{{ $placeArea }}</span>
                                            </span>
                                            <span class="font-mono-tabular shrink-0">{{ $priceLabelVal }}</span>
                                        </div>

                                        <h3 class="text-sm font-semibold text-[#09090B] group-hover:text-[#B84A27] transition-colors line-clamp-1">
                                            <a href="{{ route('places.show', $place->id) }}">{{ $placeName }}</a>
                                        </h3>

                                        <div class="flex flex-wrap items-center gap-1.5 pt-0.5">
                                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[11px] font-medium bg-[#F4F4F5] text-[#52525B] border border-[#E4E4E7]">
                                                {{ $placeCategory }}
                                            </span>
                                            <span class="font-mono-tabular text-[10px] text-[#71717A]">
                                                {{ $totalReviewsVal }} ulasan
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="px-4 pb-4 pt-3 border-t border-[#F4F4F5] grid grid-cols-2 gap-x-3 gap-y-1.5">
                                    @foreach($criteriaMeters as $meter)
                                        @php $pct = min(100, max(0, ($meter['val'] / 5) * 100)); @endphp
                                        <div class="flex items-center gap-2 text-[11px]">
                                            <span class="text-[#52525B] w-12 truncate shrink-0">{{ $meter['label'] }}</span>
                                            <div class="flex-1 h-1.5 bg-[#F4F4F5] rounded-full overflow-hidden">
                                                <div class="h-full bg-[#18181B] rounded-full" style="width: {{ $pct }}%"></div>
                                            </div>
                                            <span class="font-mono-tabular font-medium text-[#09090B] w-6 text-right shrink-0">
                                                {{ $meter['val'] > 0 ? number_format($meter['val'], 1) : '—' }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                @if(method_exists($places, 'hasPages') && $places->hasPages())
                    <div class="pt-4">
                        {{ $places->links() }}
                    </div>
                @endif
            </section>
        </div>
    </main>

    {{-- Footer Multi-Kolom --}}
    <footer class="bg-white border-t border-[#E4E4E7] mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 pb-10 border-b border-[#E4E4E7]">
                <div class="lg:col-span-5 space-y-3">
                    <a href="{{ route('home') }}" class="inline-flex items-center">
                        <x-ratingly-logo size="md" />
                    </a>
                    <p class="text-xs leading-relaxed text-[#71717A] max-w-sm">
                        Direktori independen untuk menemukan tempat makan, kafe, dan spot WFC terbaik di Bandung &amp; Cimahi melalui 4 kriteria terukur dan verifikasi struk transaksi.
                    </p>
                </div>

                <div class="lg:col-span-2 space-y-2.5">
                    <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
                        PLATFORM
                    </div>
                    <ul class="space-y-2 text-xs text-[#52525B]">
                        <li>
                            <a href="{{ route('home') }}" class="hover:text-[#09090B] transition-colors">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('places.index') }}" class="hover:text-[#09090B] transition-colors">
                                Katalog Tempat
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('places.index', ['sort' => 'verified']) }}" class="hover:text-[#09090B] transition-colors">
                                Metodologi Bobot 1.5&times;
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-3 space-y-2.5">
                    <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
                        PINTASAN KATALOG
                    </div>
                    <ul class="space-y-2 text-xs text-[#52525B]">
                        <li>
                            <a href="{{ route('places.index', ['min_wifi' => '4.5', 'sort' => 'wifi']) }}" class="hover:text-[#09090B] transition-colors">
                                Spot WFC Wi-Fi &ge; 4.5
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('places.index', ['price_tier' => 'low', 'sort' => 'price']) }}" class="hover:text-[#09090B] transition-colors">
                                Pilihan Hemat &lt; Rp 35k
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('places.index', ['only_verified_50' => '1', 'sort' => 'verified']) }}" class="hover:text-[#09090B] transition-colors">
                                Mayoritas Verified Struk
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-2 space-y-2.5">
                    <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
                        AKSES CEPAT
                    </div>
                    <ul class="space-y-2 text-xs text-[#52525B]">
                        @if(Route::has('reviews.create'))
                            <li>
                                <a href="{{ route('reviews.create') }}" class="hover:text-[#09090B] transition-colors">
                                    Tulis Ulasan
                                </a>
                            </li>
                        @endif
                        @if(Route::has('bookmarks.index'))
                            <li>
                                <a href="{{ route('bookmarks.index') }}" class="hover:text-[#09090B] transition-colors">
                                    Tempat Tersimpan
                                </a>
                            </li>
                        @endif
                        @if(Route::has('admin.dashboard'))
                            <li>
                                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#09090B] transition-colors">
                                    Dashboard Moderasi
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="pt-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-[#71717A]">
                <div>
                    &copy; {{ date('Y') }} RatingLy &middot; Direktori Kuliner &amp; Spot WFC Independen
                </div>
                <div class="font-mono-tabular">
                    Bandung &middot; Cimahi &middot; Indonesia
                </div>
            </div>
        </div>
    </footer>

    <script>
        const roleButtons = document.querySelectorAll('.role-switch-btn');
const userChip = document.getElementById('nav-user-chip');
const userAvatar = document.getElementById('nav-user-avatar');
const userLabel = document.getElementById('nav-user-label');

const roleProfiles = {
    guest: { initial: 'G', label: 'Tamu' },
    member: { initial: '{{ auth()->check() ? strtoupper(mb_substr(auth()->user()->name, 0, 1)) : 'R' }}', label: '{{ auth()->check() ? auth()->user()->name : 'Rafly A.' }}' },
    admin: { initial: 'A', label: 'Admin' },
};

function applyRoleState(role) {
    const validRole = ['guest', 'member', 'admin'].includes(role) ? role : 'member';

    roleButtons.forEach((btn) => {
        const isActive = btn.getAttribute('data-role-option') === validRole;
        btn.className = isActive
            ? 'role-switch-btn h-7 px-2.5 rounded-md text-xs font-semibold bg-white text-[#09090B] border border-[#E4E4E7] shadow-2xs transition-all cursor-pointer'
            : 'role-switch-btn h-7 px-2.5 rounded-md text-xs font-medium text-[#71717A] hover:text-[#09090B] border border-transparent transition-all cursor-pointer';
    });

    const profile = roleProfiles[validRole];
    if (userAvatar && profile) {
        userAvatar.textContent = profile.initial;
    }
    if (userLabel && profile) {
        userLabel.textContent = profile.label;
    }
    if (userChip) {
        userChip.classList.toggle('opacity-75', validRole === 'guest');
    }

    document.documentElement.setAttribute('data-ratingly-role', validRole);
    try {
        localStorage.setItem('ratingly_role', validRole);
    } catch (e) {}

    window.dispatchEvent(new CustomEvent('ratingly:role-changed', { detail: { role: validRole } }));
}

roleButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
        applyRoleState(btn.getAttribute('data-role-option'));
    });
});

let savedRole = 'member';
try {
    savedRole = localStorage.getItem('ratingly_role') || 'member';
} catch (e) {}
applyRoleState(savedRole);

    document.addEventListener('DOMContentLoaded', () => {
        const roleButtons = document.querySelectorAll('.role-switch-btn');
const guestActions = document.getElementById('nav-guest-actions');
const memberMenu = document.getElementById('nav-member-menu');
const profileTrigger = document.getElementById('nav-profile-trigger');
const profileDropdown = document.getElementById('nav-profile-dropdown');
const userAvatar = document.getElementById('nav-user-avatar');
const userLabel = document.getElementById('nav-user-label');
const dropdownName = document.getElementById('nav-dropdown-name');
const dropdownEmail = document.getElementById('nav-dropdown-email');
const adminModerationLink = document.getElementById('nav-admin-moderation-link');
const simulatedLogoutBtn = document.getElementById('nav-simulated-logout');

const roleProfiles = {
    guest: {
        initial: 'G',
        label: 'Guest',
        name: 'Guest',
        email: 'guest@ratingly.id',
    },
    member: {
        initial: '{{ auth()->check() ? strtoupper(mb_substr(auth()->user()->name, 0, 1)) : 'R' }}',
        label: '{{ auth()->check() ? auth()->user()->name : 'Rafly A.' }}',
        name: '{{ auth()->check() ? auth()->user()->name : 'Rafly A.' }}',
        email: '{{ auth()->check() ? auth()->user()->email : 'rafly@ratingly.id' }}',
    },
    admin: {
        initial: 'A',
        label: 'Admin',
        name: 'Admin RatingLy',
        email: 'admin@ratingly.id',
    },
};

function closeProfileDropdown() {
    if (!profileDropdown || !profileTrigger) return;
    profileDropdown.classList.add('hidden');
    profileTrigger.setAttribute('aria-expanded', 'false');
}

function applyRoleState(role) {
    const validRole = ['guest', 'member', 'admin'].includes(role) ? role : 'member';

    roleButtons.forEach((btn) => {
        const isActive = btn.getAttribute('data-role-option') === validRole;
        btn.className = isActive
            ? 'role-switch-btn h-7 px-2.5 rounded-md text-xs font-semibold bg-white text-[#09090B] border border-[#E4E4E7]/80 shadow-2xs transition-all cursor-pointer'
            : 'role-switch-btn h-7 px-2.5 rounded-md text-xs font-medium text-[#71717A] hover:text-[#09090B] border border-transparent transition-all cursor-pointer';
    });

    if (validRole === 'guest') {
        guestActions?.classList.remove('hidden');
        guestActions?.classList.add('inline-flex');
        memberMenu?.classList.add('hidden');
        memberMenu?.classList.remove('inline-flex');
        closeProfileDropdown();
    } else {
        guestActions?.classList.add('hidden');
        guestActions?.classList.remove('inline-flex');
        memberMenu?.classList.remove('hidden');
        memberMenu?.classList.add('inline-flex');
    }

    const profile = roleProfiles[validRole];
    if (userAvatar && profile) userAvatar.textContent = profile.initial;
    if (userLabel && profile) userLabel.textContent = profile.label;
    if (dropdownName && profile) dropdownName.textContent = profile.name;
    if (dropdownEmail && profile) dropdownEmail.textContent = profile.email;

    if (adminModerationLink) {
        if (validRole === 'admin') {
            adminModerationLink.classList.remove('hidden');
            adminModerationLink.classList.add('flex');
        } else {
            adminModerationLink.classList.add('hidden');
            adminModerationLink.classList.remove('flex');
        }
    }

    document.documentElement.setAttribute('data-ratingly-role', validRole);
    try {
        localStorage.setItem('ratingly_role', validRole);
    } catch (e) {}

    if (typeof window.refreshIcons === 'function') {
        window.refreshIcons(document);
    }

    window.dispatchEvent(new CustomEvent('ratingly:role-changed', { detail: { role: validRole } }));
}

profileTrigger?.addEventListener('click', (e) => {
    e.stopPropagation();
    if (!profileDropdown) return;
    const isHidden = profileDropdown.classList.contains('hidden');
    if (isHidden) {
        profileDropdown.classList.remove('hidden');
        profileTrigger.setAttribute('aria-expanded', 'true');
        if (typeof window.refreshIcons === 'function') {
            window.refreshIcons(profileDropdown);
        }
    } else {
        closeProfileDropdown();
    }
});

document.addEventListener('click', (e) => {
    if (!e.target.closest('#nav-member-menu')) {
        closeProfileDropdown();
    }
});

simulatedLogoutBtn?.addEventListener('click', () => {
    applyRoleState('guest');
});

roleButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
        applyRoleState(btn.getAttribute('data-role-option'));
    });
});

let savedRole = 'member';
try {
    savedRole = localStorage.getItem('ratingly_role') || 'member';
} catch (e) {}
applyRoleState(savedRole);

        const form = document.getElementById('catalog-filter-form');
        if (!form) return;

        let debounceTimer = null;
        let currentController = null;

        function syncSidebarVisualStates() {
            const activeForm = document.getElementById('catalog-filter-form');
            if (!activeForm) return;

            activeForm.querySelectorAll('input[name="categories[]"]').forEach((cb) => {
                const label = cb.closest('label');
                if (!label) return;
                if (cb.checked) {
                    label.classList.remove('text-[#52525B]', 'border-[#E4E4E7]', 'hover:border-[#D4D4D8]');
                    label.classList.add('bg-white', 'text-[#09090B]', 'border-[#09090B]', 'font-semibold');
                } else {
                    label.classList.remove('text-[#09090B]', 'border-[#09090B]', 'font-semibold');
                    label.classList.add('bg-white', 'text-[#52525B]', 'border-[#E4E4E7]', 'hover:border-[#D4D4D8]');
                }
            });

            activeForm.querySelectorAll('input[name="price_tier"]').forEach((radio) => {
                const label = radio.closest('label');
                if (!label) return;
                if (radio.checked) {
                    label.classList.remove('bg-white', 'text-[#52525B]', 'border-[#E4E4E7]', 'hover:border-[#D4D4D8]');
                    label.classList.add('bg-[#18181B]', 'text-white', 'border-[#18181B]');
                } else {
                    label.classList.remove('bg-[#18181B]', 'text-white', 'border-[#18181B]');
                    label.classList.add('bg-white', 'text-[#52525B]', 'border-[#E4E4E7]', 'hover:border-[#D4D4D8]');
                }
            });

            activeForm.querySelectorAll('input[name="facilities[]"]').forEach((cb) => {
                const label = cb.closest('label');
                if (!label) return;
                if (cb.checked) {
                    label.classList.remove('bg-white', 'text-[#52525B]', 'border-[#E4E4E7]', 'hover:border-[#D4D4D8]');
                    label.classList.add('bg-[#18181B]', 'text-white', 'border-[#18181B]');
                } else {
                    label.classList.remove('bg-[#18181B]', 'text-white', 'border-[#18181B]');
                    label.classList.add('bg-white', 'text-[#52525B]', 'border-[#E4E4E7]', 'hover:border-[#D4D4D8]');
                }
            });

            const verifiedCb = activeForm.querySelector('input[name="only_verified_50"]');
            if (verifiedCb) {
                const label = verifiedCb.closest('label');
                const icon = label?.querySelector('svg, i');
                if (label) {
                    if (verifiedCb.checked) {
                        label.classList.remove('bg-[#FAFAFA]', 'border-[#E4E4E7]', 'text-[#52525B]');
                        label.classList.add('bg-[#ECFDF5]', 'border-[#A7F3D0]', 'text-[#047857]');
                        icon?.classList.remove('text-[#52525B]');
                        icon?.classList.add('text-[#047857]');
                    } else {
                        label.classList.remove('bg-[#ECFDF5]', 'border-[#A7F3D0]', 'text-[#047857]');
                        label.classList.add('bg-[#FAFAFA]', 'border-[#E4E4E7]', 'text-[#52525B]');
                        icon?.classList.remove('text-[#047857]');
                        icon?.classList.add('text-[#52525B]');
                    }
                }
            }
        }

        async function applyFilterWithoutReload(targetUrl = null, syncFormFromUrl = false) {
            if (currentController) {
                currentController.abort();
            }
            currentController = new AbortController();

            const activeForm = document.getElementById('catalog-filter-form');
            const resultsContainer = document.getElementById('catalog-results-container');
            if (resultsContainer) {
                resultsContainer.style.opacity = '0.55';
                resultsContainer.style.transition = 'opacity 120ms ease';
            }

            let url;
            if (targetUrl) {
                url = new URL(targetUrl, window.location.origin);
            } else {
                url = new URL(activeForm.action, window.location.origin);
                const formData = new FormData(activeForm);

                document.querySelectorAll(`[form="${activeForm.id}"]`).forEach((el) => {
                    if (el.name && !el.disabled) {
                        formData.set(el.name, el.value);
                    }
                });

                for (const [key, value] of formData.entries()) {
                    if (
                        value === '' ||
                        value === '0' ||
                        (key === 'area' && value === 'Semua Area') ||
                        (key === 'price_tier' && value === 'all')
                    ) {
                        continue;
                    }
                    url.searchParams.append(key, value);
                }
            }

            try {
                const response = await fetch(url.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    signal: currentController.signal,
                });
                const htmlText = await response.text();
                const doc = new DOMParser().parseFromString(htmlText, 'text/html');

                const currentChips = document.getElementById('catalog-active-chips');
                const nextChips = doc.getElementById('catalog-active-chips');
                if (currentChips && nextChips) {
                    currentChips.innerHTML = nextChips.innerHTML;
                    currentChips.className = nextChips.className;
                }

                const nextResults = doc.getElementById('catalog-results-container');
                if (resultsContainer && nextResults) {
                    resultsContainer.innerHTML = nextResults.innerHTML;
                }

                const currentHeader = document.getElementById('sidebar-filter-header');
                const nextHeader = doc.getElementById('sidebar-filter-header');
                if (currentHeader && nextHeader) {
                    currentHeader.innerHTML = nextHeader.innerHTML;
                }

                const currentSubtitle = document.getElementById('catalog-count-subtitle');
                const nextSubtitle = doc.getElementById('catalog-count-subtitle');
                if (currentSubtitle && nextSubtitle) {
                    currentSubtitle.innerHTML = nextSubtitle.innerHTML;
                }

                if (syncFormFromUrl) {
                    const nextAside = doc.querySelector('aside');
                    const currentAside = document.querySelector('aside');
                    if (currentAside && nextAside) {
                        currentAside.innerHTML = nextAside.innerHTML;
                        bindFormEvents();
                    }
                } else {
                    syncSidebarVisualStates();
                }

                window.history.pushState({}, '', url.toString());
                if (typeof window.refreshIcons === 'function') {
                    window.refreshIcons(document);
                }
            } catch (err) {
                if (err.name !== 'AbortError') {
                    window.location.href = url.toString();
                }
            } finally {
                if (resultsContainer) {
                    resultsContainer.style.opacity = '1';
                }
            }
        }

        function bindFormEvents() {
            const activeForm = document.getElementById('catalog-filter-form');
            if (!activeForm) return;

            activeForm.addEventListener('submit', (e) => {
                e.preventDefault();
                applyFilterWithoutReload();
            });

            const searchInput = activeForm.querySelector('input[name="q"]');
            if (searchInput) {
                searchInput.addEventListener('input', () => {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => applyFilterWithoutReload(), 250);
                });
            }

            activeForm.querySelectorAll('select, input[type="checkbox"], input[type="radio"], input[type="range"]').forEach((el) => {
                el.addEventListener('change', () => {
                    syncSidebarVisualStates();
                    applyFilterWithoutReload();
                });
            });
        }

        bindFormEvents();

        document.querySelectorAll(`[form="${form.id}"]`).forEach((el) => {
            el.addEventListener('change', () => applyFilterWithoutReload());
        });

        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[href]');
            if (!link) return;

            const isResetOrChip =
                (link.closest('#catalog-results-container') || link.closest('#catalog-active-chips')) &&
                (link.href.includes('/places') && !link.href.match(/\/places\/\d+/));
            const isSidebarReset = link.closest('aside') && link.href.includes('/places');

            if (isResetOrChip || isSidebarReset) {
                e.preventDefault();
                applyFilterWithoutReload(link.href, true);
            }
        });
    });
    </script>
</body>
</html>

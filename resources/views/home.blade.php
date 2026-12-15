@extends('layouts.app')

@section('title', 'Beranda')

@section('full_width')
@php
    $popularPlaces = $popularPlaces ?? collect();
    $categories = $categories ?? collect();
    $recentVerifiedReviews = $recentVerifiedReviews ?? collect();
    $areas = $areas ?? collect();
    $totals = $totals ?? [
        'totalPlaces' => $popularPlaces->count(),
        'totalReviews' => 0,
        'verifiedCount' => 0,
        'verifiedPct' => 0,
    ];
    $bookmarkedIds = $bookmarkedIds ?? [];
    $spotlightPlaces = $popularPlaces->take(3)->values();
    $firstPlace = $popularPlaces->first();
    $faqs = [
        [
            'q' => 'Apa bedanya ulasan Verified (1.5x) dengan ulasan reguler (1.0x)?',
            'a' => 'Ulasan Verified melampirkan foto bukti transaksi/struk yang telah diverifikasi Admin. Bobotnya 1.5x dalam perhitungan skor agregat sehingga lebih kuat menahan spam atau ulasan palsu.',
        ],
        [
            'q' => 'Apakah foto struk yang saya unggah ditampilkan ke publik?',
            'a' => 'Tidak. Foto bukti struk bersifat privat dan hanya dapat dilihat oleh Admin moderasi untuk memverifikasi keaslian kunjungan Anda.',
        ],
        [
            'q' => 'Kenapa skor RatingLy dipecah menjadi 4 kriteria?',
            'a' => 'Satu angka bintang tidak menjelaskan apakah kafe enak tapi tanpa colokan, atau Wi-Fi cepat tapi mahal. Dengan 4 kriteria (Rasa, Suasana, Wi-Fi & Colokan, Nilai Harga), Anda bisa memilih sesuai kebutuhan.',
        ],
        [
            'q' => 'Apa yang terjadi pada ulasan saya saat statusnya masih Pending?',
            'a' => 'Sesuai aturan sistem, ulasan berstatus Pending menunggu verifikasi struk Admin dan belum dihitung ke skor tempat sampai disetujui (Verified 1.5x) atau ditolak (Unverified 1.0x).',
        ],
    ];
@endphp

<div
    class="w-full"
    x-data="{
        spotlightIdx: 0,
        personaTab: 'wfc',
        trustScenario: 'spam',
        openFaq: 0
    }"
>
    <!-- BAND 1: FLAGSHIP EDITORIAL HERO (1:1 ratingly-web) -->
    <section class="relative bg-white border-b border-[#E4E4E7] overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.35] hero-dot-grid"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Left Column -->
                <div class="lg:col-span-6 space-y-7">
                    <div class="space-y-4">
                        <h1 class="text-4xl sm:text-5xl lg:text-[52px] font-semibold tracking-[-0.035em] leading-[1.06] text-[#09090B]">
                            Standar baru menilai tempat makan &amp; spot WFC.
                        </h1>
                        <p class="text-sm sm:text-base text-[#52525B] leading-relaxed max-w-lg">
                            RatingLy memecah penilaian menjadi 4 kriteria terukur—Rasa, Suasana, Wi-Fi &amp; Colokan, dan Nilai Harga—dengan bobot
                            <span class="font-mono-tabular font-semibold text-[#047857]">1.5x</span> bagi pengunjung yang melampirkan bukti struk transaksi.
                        </p>
                    </div>

                    <form action="{{ route('places.index') }}" method="GET" class="space-y-3.5 max-w-xl">
                        <div class="flex flex-col sm:flex-row gap-2 p-1.5 bg-white border border-[#E4E4E7] focus-within:border-[#18181B] rounded-xl shadow-[0_2px_10px_rgba(9,9,11,0.04)] transition-colors">
                            <div class="flex-1 flex items-center px-2.5">
                                <i data-lucide="search" class="w-4 h-4 text-[#71717A] shrink-0"></i>
                                <input
                                    type="text"
                                    name="q"
                                    value="{{ request('q') }}"
                                    placeholder="Cari nama kafe, area Dago/Cimahi, atau spot WFC..."
                                    class="w-full h-10 px-2.5 bg-transparent text-sm text-[#09090B] placeholder:text-[#71717A] focus:outline-none"
                                >
                            </div>
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-1.5 h-10 px-5 rounded-lg text-sm font-medium bg-[#18181B] text-white hover:bg-[#27272A] border border-[#18181B] transition-colors cursor-pointer shrink-0"
                            >
                                Cari di Katalog
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="text-[11px] text-[#71717A] mr-1">Pintasan kategori:</span>
                            @foreach($categories as $cat)
                                <a
                                    href="{{ route('places.index', ['category' => $cat->id]) }}"
                                    class="inline-flex items-center h-7 px-2.5 rounded-md bg-white border border-[#E4E4E7] hover:border-[#18181B] text-xs text-[#52525B] hover:text-[#09090B] transition-colors"
                                >
                                    {{ $cat->name }}
                                </a>
                            @endforeach
                        </div>
                    </form>

                    <!-- Hero Stats -->
                    <div class="pt-4 border-t border-[#E4E4E7] grid grid-cols-3 gap-4 max-w-md">
                        <div>
                            <div class="font-mono-tabular text-xl font-semibold text-[#09090B]">{{ $totals['totalPlaces'] }}</div>
                            <div class="text-[11px] text-[#71717A]">Lokasi Terkurasi</div>
                        </div>
                        <div>
                            <div class="font-mono-tabular text-xl font-semibold text-[#047857]">{{ $totals['verifiedPct'] }}%</div>
                            <div class="text-[11px] text-[#71717A]">Ulasan Berstruk</div>
                        </div>
                        <div>
                            <div class="font-mono-tabular text-xl font-semibold text-[#09090B]">
                                4 <span class="text-xs font-normal text-[#71717A]">Kriteria</span>
                            </div>
                            <div class="text-[11px] text-[#71717A]">Skor Transparan</div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Interactive Spotlight Showcase (real DB places) -->
                @if($spotlightPlaces->isNotEmpty())
                    <div class="lg:col-span-6">
                        <div class="relative bg-[#FAFAFA] border border-[#E4E4E7] rounded-2xl p-3 sm:p-4 shadow-[0_12px_36px_rgba(9,9,11,0.06)]">
                            @foreach($spotlightPlaces as $idx => $spot)
                                @php
                                    $spotImg = ! empty($spot->cover_image)
                                        ? (str_starts_with($spot->cover_image, 'http') ? $spot->cover_image : asset('storage/' . ltrim($spot->cover_image, '/')))
                                        : null;
                                @endphp
                                <div x-show="spotlightIdx === {{ $idx }}" @if($idx > 0) x-cloak @endif>
                                    <div class="relative h-64 sm:h-72 rounded-xl overflow-hidden bg-[#18181B] border border-[#E4E4E7]">
                                        @if($spotImg)
                                            <img src="{{ $spotImg }}" alt="{{ $spot->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-[#18181B] via-[#27272A] to-[#09090B] flex flex-col items-center justify-center text-white/40">
                                                <i data-lucide="coffee" class="w-10 h-10 mb-2"></i>
                                                <span class="font-mono-tabular text-xs uppercase tracking-widest">{{ $spot->city ?? 'Bandung & Cimahi' }}</span>
                                            </div>
                                        @endif
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/15 to-transparent"></div>

                                        <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                            <span class="px-2.5 py-1 rounded-md bg-white/95 backdrop-blur-xs border border-[#E4E4E7] font-mono-tabular text-[10px] uppercase tracking-wider text-[#09090B]">
                                                {{ $spot->category->name ?? 'Kuliner' }} · {{ $spot->city ?? 'Bandung' }}
                                            </span>
                                            @if($spot->verified_pct > 0)
                                                <x-admin.badge variant="verified" class="bg-[#ECFDF5]/95">
                                                    <i data-lucide="shield-check" class="w-3 h-3"></i>
                                                    {{ $spot->verified_pct }}% Verified
                                                </x-admin.badge>
                                            @endif
                                        </div>

                                        <div class="absolute bottom-3.5 left-4 right-4 flex items-end justify-between gap-3 text-white">
                                            <div class="min-w-0">
                                                <h2 class="text-lg sm:text-xl font-semibold tracking-tight leading-snug truncate">
                                                    {{ $spot->name }}
                                                </h2>
                                                <div class="text-xs text-white/80 font-mono-tabular">
                                                    {{ $spot->price_range ?? 'Harga bervariasi' }} · {{ $spot->total_reviews }} ulasan komunitas
                                                </div>
                                            </div>
                                            <a
                                                href="{{ route('places.show', $spot->id) }}"
                                                class="h-8 px-3 rounded-md bg-white text-[#09090B] hover:bg-[#F4F4F5] text-xs font-medium inline-flex items-center gap-1 shrink-0 transition-colors"
                                            >
                                                Detail
                                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="mt-3 bg-white border border-[#E4E4E7] rounded-xl p-4 sm:p-5 space-y-4">
                                        <div class="flex items-center justify-between gap-3 pb-3 border-b border-[#F4F4F5]">
                                            <div class="flex items-center gap-2.5">
                                                <div class="font-mono-tabular text-2xl font-semibold text-[#09090B] leading-none">
                                                    {{ number_format((float) $spot->avg_total_score, 2) }}
                                                </div>
                                                <div class="text-[11px] leading-tight">
                                                    <div class="font-medium text-[#09090B]">Skor Terbobot</div>
                                                    <div class="text-[#71717A] font-mono-tabular">{{ $spot->total_reviews }} ulasan aktif</div>
                                                </div>
                                            </div>
                                            <span class="inline-flex items-center gap-1 font-mono-tabular text-[11px] px-2 py-1 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] text-[#52525B]">
                                                <i data-lucide="receipt-text" class="w-3.5 h-3.5 text-[#047857]"></i>
                                                Struk 1.5x
                                            </span>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-2.5">
                                            <x-admin.criteria-meter label="Rasa" :value="$spot->avg_taste_score" icon="utensils" />
                                            <x-admin.criteria-meter label="Suasana" :value="$spot->avg_ambience_score" icon="armchair" />
                                            <x-admin.criteria-meter label="Wi-Fi & Colokan" :value="$spot->avg_wifi_socket_score" icon="wifi" />
                                            <x-admin.criteria-meter label="Nilai Harga" :value="$spot->avg_price_value_score" icon="tag" />
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            <!-- Spotlight Switcher Pills -->
                            @if($spotlightPlaces->count() > 1)
                                <div class="mt-3 grid grid-cols-{{ min(3, $spotlightPlaces->count()) }} gap-1.5">
                                    @foreach($spotlightPlaces as $idx => $spot)
                                        <button
                                            type="button"
                                            @click="spotlightIdx = {{ $idx }}"
                                            :class="spotlightIdx === {{ $idx }} ? 'bg-[#18181B] text-white border-[#18181B]' : 'bg-white text-[#52525B] border-[#E4E4E7] hover:border-[#D4D4D8] hover:text-[#09090B]'"
                                            class="px-2.5 py-2 rounded-lg border text-left transition-colors cursor-pointer"
                                        >
                                            <div class="text-[11px] font-medium truncate">{{ $spot->name }}</div>
                                            <div
                                                class="font-mono-tabular text-[10px] mt-0.5 truncate inline-flex items-center gap-1"
                                                :class="spotlightIdx === {{ $idx }} ? 'text-white/70' : 'text-[#71717A]'"
                                            >
                                                <i data-lucide="star" class="w-2.5 h-2.5 text-[#D97706] fill-[#D97706] shrink-0"></i> {{ number_format((float) $spot->avg_total_score, 2) }} · {{ $spot->city }}
                                            </div>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- BAND 2: CURATED AREA COVERAGE BAR -->
    @if($areas->isNotEmpty())
        <section class="bg-[#FAFAFA] border-b border-[#E4E4E7]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div class="font-mono-tabular text-[11px] uppercase tracking-wider text-[#71717A] shrink-0">
                    Cakupan Area Kurasi
                </div>
                <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-0.5 md:pb-0">
                    @foreach($areas as $area)
                        <a
                            href="{{ route('places.index', ['area' => $area->city]) }}"
                            class="shrink-0 inline-flex items-center gap-1.5 h-8 px-3 rounded-md bg-white border border-[#E4E4E7] hover:border-[#18181B] text-xs text-[#09090B] transition-colors"
                        >
                            <i data-lucide="map-pin" class="w-3 h-3 text-[#71717A]"></i>
                            <span>{{ $area->city }}</span>
                            <span class="font-mono-tabular text-[10px] text-[#71717A]">{{ $area->count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- BAND 3: BENTO FEATURE ARCHITECTURE (1:1 ratingly-web) -->
    <section class="bg-white py-16 sm:py-20 border-b border-[#E4E4E7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="max-w-2xl space-y-2">
                <div class="font-mono-tabular text-[11px] uppercase tracking-wider text-[#B84A27] font-medium">
                    MENGAPA RATINGLY
                </div>
                <h2 class="text-2xl sm:text-3xl font-semibold tracking-[-0.025em] text-[#09090B]">
                    Satu angka bintang tidak pernah cukup menjelaskan sebuah tempat.
                </h2>
                <p class="text-sm sm:text-[15px] text-[#52525B] leading-relaxed">
                    Dirancang khusus untuk menjawab pertanyaan nyata sebelum Anda berangkat: apakah kopinya konsisten, kursinya nyaman, colokannya cukup, dan ulasannya dapat dipercaya?
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <!-- BENTO A: Interactive 4-Criteria by Occasion -->
                <div class="lg:col-span-7 bg-[#FAFAFA] border border-[#E4E4E7] rounded-2xl p-6 flex flex-col justify-between gap-6">
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-base font-semibold text-[#09090B]">4 Kriteria Terukur untuk Setiap Tujuan</h3>
                            <p class="text-xs text-[#52525B] mt-0.5" x-text="personaTab === 'wfc' ? 'Prioritas koneksi internet stabil dan ketersediaan stopkontak.' : (personaTab === 'culinary' ? 'Prioritas konsistensi rasa makanan & kualitas minuman.' : 'Prioritas porsi sepadan dan harga ramah kantong harian.')"></p>
                        </div>

                        <div class="inline-flex bg-white border border-[#E4E4E7] rounded-lg p-1 gap-1">
                            <button type="button" @click="personaTab = 'wfc'" :class="personaTab === 'wfc' ? 'bg-[#18181B] text-white' : 'text-[#52525B] hover:text-[#09090B]'" class="h-7 px-3 rounded-md text-xs font-medium transition-colors cursor-pointer">Kerja / WFC</button>
                            <button type="button" @click="personaTab = 'culinary'" :class="personaTab === 'culinary' ? 'bg-[#18181B] text-white' : 'text-[#52525B] hover:text-[#09090B]'" class="h-7 px-3 rounded-md text-xs font-medium transition-colors cursor-pointer">Kulineran</button>
                            <button type="button" @click="personaTab = 'budget'" :class="personaTab === 'budget' ? 'bg-[#18181B] text-white' : 'text-[#52525B] hover:text-[#09090B]'" class="h-7 px-3 rounded-md text-xs font-medium transition-colors cursor-pointer">Hemat Harian</button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <div :class="personaTab === 'culinary' ? 'bg-white border-[#18181B]' : 'bg-white/80 border-[#E4E4E7]'" class="rounded-xl p-3.5 border transition-colors">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#09090B]">
                                        <i data-lucide="utensils" class="w-3.5 h-3.5 text-[#71717A]"></i>
                                        Rasa
                                    </span>
                                    <span class="font-mono-tabular text-xs font-semibold text-[#09090B]" x-text="personaTab === 'culinary' ? '4.9' : '4.5'"></span>
                                </div>
                                <div class="h-1.5 bg-[#F4F4F5] rounded-full overflow-hidden">
                                    <div :class="personaTab === 'culinary' ? 'bg-[#B84A27]' : 'bg-[#18181B]'" class="h-full rounded-full transition-all duration-300" :style="'width:' + (personaTab === 'culinary' ? '98%' : '90%')"></div>
                                </div>
                            </div>

                            <div class="rounded-xl p-3.5 border bg-white/80 border-[#E4E4E7]">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#09090B]">
                                        <i data-lucide="armchair" class="w-3.5 h-3.5 text-[#71717A]"></i>
                                        Suasana
                                    </span>
                                    <span class="font-mono-tabular text-xs font-semibold text-[#09090B]">4.7</span>
                                </div>
                                <div class="h-1.5 bg-[#F4F4F5] rounded-full overflow-hidden">
                                    <div class="h-full rounded-full bg-[#18181B]" style="width: 94%"></div>
                                </div>
                            </div>

                            <div :class="personaTab === 'wfc' ? 'bg-white border-[#18181B]' : 'bg-white/80 border-[#E4E4E7]'" class="rounded-xl p-3.5 border transition-colors">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#09090B]">
                                        <i data-lucide="wifi" class="w-3.5 h-3.5 text-[#71717A]"></i>
                                        Wi-Fi &amp; Colokan
                                    </span>
                                    <span class="font-mono-tabular text-xs font-semibold text-[#09090B]" x-text="personaTab === 'wfc' ? '4.9' : '4.1'"></span>
                                </div>
                                <div class="h-1.5 bg-[#F4F4F5] rounded-full overflow-hidden">
                                    <div :class="personaTab === 'wfc' ? 'bg-[#B84A27]' : 'bg-[#18181B]'" class="h-full rounded-full transition-all duration-300" :style="'width:' + (personaTab === 'wfc' ? '98%' : '82%')"></div>
                                </div>
                            </div>

                            <div :class="personaTab === 'budget' ? 'bg-white border-[#18181B]' : 'bg-white/80 border-[#E4E4E7]'" class="rounded-xl p-3.5 border transition-colors">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#09090B]">
                                        <i data-lucide="tag" class="w-3.5 h-3.5 text-[#71717A]"></i>
                                        Nilai Harga
                                    </span>
                                    <span class="font-mono-tabular text-xs font-semibold text-[#09090B]" x-text="personaTab === 'budget' ? '4.9' : '4.4'"></span>
                                </div>
                                <div class="h-1.5 bg-[#F4F4F5] rounded-full overflow-hidden">
                                    <div :class="personaTab === 'budget' ? 'bg-[#B84A27]' : 'bg-[#18181B]'" class="h-full rounded-full transition-all duration-300" :style="'width:' + (personaTab === 'budget' ? '98%' : '88%')"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-[#E4E4E7] flex items-center justify-between gap-2">
                        <span class="text-xs text-[#71717A]">Filter kriteria penuh tersedia di halaman Katalog</span>
                        <a
                            href="{{ route('places.index', ['min_wifi' => '4.0', 'sort' => 'wifi_desc']) }}"
                            class="inline-flex items-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] transition-colors shrink-0"
                        >
                            Buka Katalog
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>

                <!-- BENTO B: Old Rating vs RatingLy -->
                <div class="lg:col-span-5 bg-[#FAFAFA] border border-[#E4E4E7] rounded-2xl p-6 flex flex-col justify-between gap-5">
                    <div class="space-y-1">
                        <h3 class="text-base font-semibold text-[#09090B]">Kejelasan yang Tidak Ada di Skor Tunggal</h3>
                        <p class="text-xs text-[#52525B]">Bandingkan informasi yang Anda terima sebelum datang ke lokasi.</p>
                    </div>

                    <div class="space-y-3">
                        <div class="bg-white/70 border border-dashed border-[#D4D4D8] rounded-xl p-4 space-y-1.5 opacity-80">
                            <div class="font-mono-tabular text-[10px] uppercase text-[#71717A]">Direktori Umum</div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-[#52525B]">Kedai Kopi X</span>
                                <span class="font-mono-tabular text-sm text-[#52525B] inline-flex items-center gap-1"><i data-lucide="star" class="w-3.5 h-3.5 text-[#D97706] fill-[#D97706]"></i> 4.6 (89)</span>
                            </div>
                            <div class="text-[11px] text-[#71717A]">
                                Tidak ada info Wi-Fi, ketersediaan colokan, maupun keaslian kunjungan.
                            </div>
                        </div>

                        <div class="bg-white border border-[#18181B] rounded-xl p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="font-mono-tabular text-[10px] uppercase font-semibold text-[#09090B]">Standar RatingLy</span>
                                <x-admin.badge variant="verified">
                                    <i data-lucide="shield-check" class="w-3 h-3"></i>
                                    Verified 1.5x
                                </x-admin.badge>
                            </div>
                            <div class="flex items-baseline justify-between">
                                <span class="text-sm font-semibold text-[#09090B]">{{ $firstPlace->name ?? 'Kopi Selasar Cimahi' }}</span>
                                <span class="font-mono-tabular text-base font-semibold text-[#09090B]">
                                    {{ number_format((float) ($firstPlace->avg_total_score ?? 4.65), 2) }}
                                    <span class="text-[11px] font-normal text-[#71717A]">/ 5.0</span>
                                </span>
                            </div>
                            <div class="grid grid-cols-2 gap-2 font-mono-tabular text-[11px]">
                                <div class="px-2 py-1 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between"><span class="text-[#71717A]">Rasa</span><span class="text-[#09090B] font-medium">{{ number_format((float) ($firstPlace->avg_taste_score ?? 4.8), 1) }}</span></div>
                                <div class="px-2 py-1 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between"><span class="text-[#71717A]">Suasana</span><span class="text-[#09090B] font-medium">{{ number_format((float) ($firstPlace->avg_ambience_score ?? 4.6), 1) }}</span></div>
                                <div class="px-2 py-1 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between"><span class="text-[#71717A]">Wi-Fi</span><span class="text-[#09090B] font-medium">{{ number_format((float) ($firstPlace->avg_wifi_socket_score ?? 4.5), 1) }}</span></div>
                                <div class="px-2 py-1 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between"><span class="text-[#71717A]">Harga</span><span class="text-[#09090B] font-medium">{{ number_format((float) ($firstPlace->avg_price_value_score ?? 4.5), 1) }}</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BAND 4: HIGH-CONTRAST DARK TRUST ARCHITECTURE (1:1 ratingly-web) -->
    <section class="bg-[#09090B] text-white py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-7">
                    <div class="space-y-3">
                        <h2 class="text-3xl sm:text-4xl font-semibold tracking-[-0.03em] leading-[1.12] text-white">
                            Setiap bukti struk melindungi keaslian skor tempat.
                        </h2>
                        <p class="text-sm sm:text-[15px] text-[#A1A1AA] leading-relaxed">
                            Siapa pun bisa menulis opini, tetapi kunjungan nyata meninggalkan jejak transaksi. Sistem pembobotan 1.5x memastikan suara pengunjung asli selalu lebih menentukan.
                        </p>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-start gap-3.5">
                            <span class="font-mono-tabular text-xs font-semibold px-2 py-1 rounded bg-[#18181B] border border-[#27272A] text-[#E4E4E7] shrink-0">01</span>
                            <div class="space-y-0.5">
                                <h3 class="text-sm font-semibold text-white">Nilai 4 Kriteria Secara Objektif</h3>
                                <p class="text-xs text-[#A1A1AA] leading-relaxed">Skor Rasa, Suasana, Wi-Fi &amp; Colokan, dan Nilai Harga dicatat terpisah pada skala 1.0–5.0.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5">
                            <span class="font-mono-tabular text-xs font-semibold px-2 py-1 rounded bg-[#18181B] border border-[#27272A] text-[#E4E4E7] shrink-0">02</span>
                            <div class="space-y-0.5">
                                <h3 class="text-sm font-semibold text-white">Lampirkan Foto Struk Fisik (Privat)</h3>
                                <p class="text-xs text-[#A1A1AA] leading-relaxed">Struk tidak pernah dipublikasikan. Hanya digunakan Admin untuk memastikan kunjungan terjadi di tempat tersebut.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5">
                            <span class="font-mono-tabular text-xs font-semibold px-2 py-1 rounded bg-[#18181B] border border-[#27272A] text-[#E4E4E7] shrink-0">03</span>
                            <div class="space-y-0.5">
                                <h3 class="text-sm font-semibold text-white">Audit Moderasi &amp; Aktivasi Bobot 1.5x</h3>
                                <p class="text-xs text-[#A1A1AA] leading-relaxed">Begitu disetujui, lencana Verified aktif dan skor agregat tempat langsung diperbarui secara otomatis.</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-1 flex flex-wrap items-center gap-3">
                        @if($firstPlace)
                            <a
                                href="{{ route('places.reviews.create', $firstPlace->id) }}"
                                class="h-10 px-5 rounded-md bg-white text-[#09090B] hover:bg-[#E4E4E7] text-sm font-medium inline-flex items-center gap-2 transition-colors"
                            >
                                <i data-lucide="pen-line" class="w-4 h-4"></i>
                                Tulis Ulasan &amp; Struk
                            </a>
                        @endif
                        <a
                            href="{{ route('places.index', ['only_verified' => 1]) }}"
                            class="h-10 px-4 rounded-md bg-transparent text-[#E4E4E7] border border-[#27272A] hover:bg-[#18181B] text-sm font-medium inline-flex items-center gap-1.5 transition-colors"
                        >
                            Lihat Tempat Verified
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>

                <!-- Interactive 1.5x Weighting Simulator Card -->
                <div class="lg:col-span-6">
                    <div class="bg-[#111113] border border-[#27272A] rounded-2xl p-5 sm:p-6 space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-[#27272A]">
                            <div>
                                <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#A1A1AA]">CONTOH DAMPAK BOBOT 1.5X</div>
                                <div class="text-sm font-medium text-white mt-0.5" x-text="trustScenario === 'spam' ? 'Saat ada 1 ulasan menjatuhkan tanpa bukti' : 'Saat pengalaman berstruk & reguler seimbang'"></div>
                            </div>
                            <div class="inline-flex bg-[#18181B] border border-[#27272A] rounded-lg p-0.5 text-[11px]">
                                <button type="button" @click="trustScenario = 'spam'" :class="trustScenario === 'spam' ? 'bg-white text-[#09090B] font-medium' : 'text-[#A1A1AA] hover:text-white'" class="px-2.5 py-1 rounded-md cursor-pointer transition-colors">Ulasan Anomali</button>
                                <button type="button" @click="trustScenario = 'balanced'" :class="trustScenario === 'balanced' ? 'bg-white text-[#09090B] font-medium' : 'text-[#A1A1AA] hover:text-white'" class="px-2.5 py-1 rounded-md cursor-pointer transition-colors">Seimbang</button>
                            </div>
                        </div>

                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-lg bg-[#18181B] border border-[#27272A] text-xs">
                                <div class="flex items-center gap-2"><i data-lucide="shield-check" class="w-4 h-4 text-[#34D399]"></i><span class="text-white font-medium">Pengunjung Berstruk #1</span></div>
                                <div class="flex items-center gap-2 font-mono-tabular"><span class="text-[#34D399] text-[11px]">1.5x</span><span class="px-2 py-0.5 rounded bg-[#09090B] border border-[#27272A] text-white">4.8</span></div>
                            </div>
                            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-lg bg-[#18181B] border border-[#27272A] text-xs">
                                <div class="flex items-center gap-2"><i data-lucide="shield-check" class="w-4 h-4 text-[#34D399]"></i><span class="text-white font-medium">Pengunjung Berstruk #2</span></div>
                                <div class="flex items-center gap-2 font-mono-tabular"><span class="text-[#34D399] text-[11px]">1.5x</span><span class="px-2 py-0.5 rounded bg-[#09090B] border border-[#27272A] text-white" x-text="trustScenario === 'spam' ? '4.9' : '4.7'"></span></div>
                            </div>
                            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-lg bg-[#18181B]/60 border border-[#27272A] text-xs">
                                <div class="flex items-center gap-2"><i data-lucide="user" class="w-4 h-4 text-[#71717A]"></i><span class="text-[#A1A1AA]">Ulasan Tanpa Struk</span></div>
                                <div class="flex items-center gap-2 font-mono-tabular"><span class="text-[#71717A] text-[11px]">1.0x</span><span class="px-2 py-0.5 rounded bg-[#09090B] border border-[#27272A] text-[#A1A1AA]" x-text="trustScenario === 'spam' ? '1.5' : '4.4'"></span></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 pt-2">
                            <div class="rounded-xl bg-[#18181B] border border-[#27272A] p-4">
                                <div class="font-mono-tabular text-[10px] text-[#71717A]">RATA-RATA BIASA</div>
                                <div class="font-mono-tabular text-2xl font-semibold text-[#A1A1AA] mt-1" x-text="trustScenario === 'spam' ? '3.73' : '4.63'"></div>
                                <div class="text-[11px] text-[#71717A] mt-1">Semua dianggap setara</div>
                            </div>
                            <div class="rounded-xl bg-[#047857]/15 border border-[#047857]/50 p-4">
                                <div class="font-mono-tabular text-[10px] text-[#34D399]">SKOR RATINGLY (1.5X)</div>
                                <div class="font-mono-tabular text-2xl font-semibold text-white mt-1" x-text="trustScenario === 'spam' ? '4.01' : '4.66'"></div>
                                <div class="text-[11px] text-[#34D399] mt-1" x-text="trustScenario === 'spam' ? '+0.28 lebih tahan manipulasi' : 'Mencerminkan kunjungan nyata'"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BAND 5: CURATED SHOWCASE TEASER (real DB places) -->
    <section class="bg-[#FAFAFA] py-16 sm:py-20 border-b border-[#E4E4E7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-7">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="font-mono-tabular text-[11px] uppercase tracking-wider text-[#71717A]">PILIHAN KATALOG</div>
                    <h2 class="text-2xl sm:text-3xl font-semibold tracking-[-0.025em] text-[#09090B]">
                        Sekilas kurasi terbaik minggu ini.
                    </h2>
                </div>
                <a
                    href="{{ route('places.index') }}"
                    class="inline-flex items-center justify-center gap-1.5 h-9 px-4 rounded-md text-sm font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] transition-colors shrink-0"
                >
                    Jelajahi Semua {{ $totals['totalPlaces'] }} Tempat di Katalog
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse($popularPlaces->take(3) as $place)
                    @include('places.partials.place-card', ['place' => $place, 'bookmarkedIds' => $bookmarkedIds])
                @empty
                    <div class="col-span-full bg-white border border-[#E4E4E7] rounded-lg">
                        <x-admin.empty-state icon="store" title="Belum ada data tempat kuliner" description="Tambahkan tempat melalui panel Admin untuk menampilkannya di sini." />
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- BAND 6: VERIFIED COMMUNITY VOICES + ACCORDION FAQ -->
    <section class="bg-white py-16 sm:py-20 border-b border-[#E4E4E7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            @if($recentVerifiedReviews->isNotEmpty())
                <div class="space-y-6">
                    <div class="space-y-1">
                        <div class="font-mono-tabular text-[11px] uppercase tracking-wider text-[#71717A]">SUARA KOMUNITAS</div>
                        <h2 class="text-2xl font-semibold tracking-[-0.025em] text-[#09090B]">
                            Catatan terbaru dengan bukti struk sah.
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach($recentVerifiedReviews as $rev)
                            <a
                                href="{{ route('places.show', $rev->place_id) }}"
                                class="bg-[#FAFAFA] hover:bg-white border border-[#E4E4E7] hover:border-[#D4D4D8] rounded-xl p-5 transition-colors flex flex-col justify-between gap-4"
                            >
                                <div class="space-y-3">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <div class="text-sm font-semibold text-[#09090B] truncate">{{ $rev->place->name ?? 'Tempat' }}</div>
                                            <div class="text-[11px] text-[#71717A]">{{ $rev->place->city ?? 'Bandung' }} · {{ $rev->created_at?->diffForHumans() }}</div>
                                        </div>
                                        <x-admin.badge variant="verified" class="shrink-0">
                                            <i data-lucide="shield-check" class="w-3 h-3"></i>
                                            1.5x
                                        </x-admin.badge>
                                    </div>
                                    <p class="text-xs sm:text-[13px] text-[#27272A] leading-relaxed line-clamp-3">"{{ $rev->content }}"</p>
                                </div>

                                <div class="pt-3 border-t border-[#E4E4E7] flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-6 h-6 rounded-full bg-white border border-[#E4E4E7] font-mono-tabular text-[10px] font-semibold text-[#09090B] flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($rev->user->name ?? 'U', 0, 1)) }}
                                        </span>
                                        <span class="text-xs font-medium text-[#09090B] truncate">{{ $rev->user->name ?? 'Pengguna' }}</span>
                                    </div>
                                    <span class="font-mono-tabular text-xs font-semibold text-[#09090B] shrink-0 inline-flex items-center gap-1">
                                        <i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706]"></i> {{ number_format((float) $rev->overall_rating, 1) }}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Accordion FAQ -->
            <div class="{{ $recentVerifiedReviews->isNotEmpty() ? 'pt-12 border-t border-[#E4E4E7]' : '' }} grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-4 space-y-2">
                    <div class="font-mono-tabular text-[11px] uppercase tracking-wider text-[#71717A]">PERTANYAAN UMUM</div>
                    <h2 class="text-2xl font-semibold tracking-[-0.025em] text-[#09090B]">Hal yang sering ditanyakan.</h2>
                    <p class="text-xs sm:text-sm text-[#52525B] leading-relaxed">
                        Transparansi cara kerja penilaian, privasi struk, dan moderasi di RatingLy.
                    </p>
                </div>

                <div class="lg:col-span-8 divide-y divide-[#E4E4E7] border-t border-b border-[#E4E4E7]">
                    @foreach($faqs as $idx => $item)
                        <div class="py-4">
                            <button
                                type="button"
                                @click="openFaq = openFaq === {{ $idx }} ? -1 : {{ $idx }}"
                                class="w-full flex items-center justify-between gap-4 text-left cursor-pointer"
                            >
                                <span class="text-sm font-medium text-[#09090B]">{{ $item['q'] }}</span>
                                <i x-show="openFaq === {{ $idx }}" data-lucide="chevron-up" class="w-4 h-4 text-[#71717A] shrink-0"></i>
                                <i x-show="openFaq !== {{ $idx }}" x-cloak data-lucide="chevron-down" class="w-4 h-4 text-[#71717A] shrink-0"></i>
                            </button>
                            <p x-show="openFaq === {{ $idx }}" @if($idx > 0) x-cloak @endif class="mt-2.5 text-xs sm:text-sm text-[#52525B] leading-relaxed pr-6">
                                {{ $item['a'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- BAND 7: REFINED CLOSING BRAND CTA -->
    <section class="bg-[#FAFAFA] py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#09090B] text-white rounded-2xl p-8 sm:p-10 lg:p-12 flex flex-col lg:flex-row lg:items-center justify-between gap-8 border border-[#18181B]">
                <div class="space-y-3 max-w-xl">
                    <x-admin.logo size="sm" :inverted="true" />
                    <h2 class="text-2xl sm:text-3xl font-semibold tracking-[-0.025em] leading-snug">
                        Temukan tempat yang tepat—atau bantu komunitas memilih dengan jujur.
                    </h2>
                    <p class="text-xs sm:text-sm text-[#A1A1AA] leading-relaxed">
                        Bandingkan seluruh lokasi Bandung &amp; Cimahi di Katalog, atau kirimkan ulasan berstruk pertamamu hari ini.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a
                        href="{{ route('places.index') }}"
                        class="h-10 px-5 rounded-md bg-white text-[#09090B] hover:bg-[#E4E4E7] text-sm font-medium inline-flex items-center gap-2 transition-colors"
                    >
                        Buka Katalog Lengkap
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    @if($firstPlace)
                        <a
                            href="{{ route('places.reviews.create', $firstPlace->id) }}"
                            class="h-10 px-5 rounded-md bg-[#18181B] text-white border border-[#27272A] hover:bg-[#27272A] text-sm font-medium inline-flex items-center gap-2 transition-colors"
                        >
                            <i data-lucide="pen-line" class="w-4 h-4"></i>
                            Tulis Ulasan
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

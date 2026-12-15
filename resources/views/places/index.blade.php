<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eksplorasi & Katalog Tempat — RatingLy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#080B12] text-slate-100 antialiased selection:bg-[#438BFF]/30 selection:text-white">
    <div
        x-data="{
            mobileFilterOpen: false,
            submitFilter() {
                this.$refs.filterForm.submit();
            },
            resetFilters() {
                window.location.href = '{{ route('places.index') }}';
            }
        }"
        class="min-h-screen flex flex-col"
    >
        {{-- Top Bar / Header Katalog --}}
        <header class="sticky top-0 z-30 border-b border-[#263149] bg-[#080B12]/95 backdrop-blur">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center justify-between">
                    <a href="{{ route('places.index') }}" class="flex items-center gap-2.5">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-[#438BFF] to-[#7957FF] font-bold text-white shadow-lg shadow-[#438BFF]/20">
                            R
                        </span>
                        <div>
                            <span class="text-lg font-bold tracking-tight text-white">RatingLy</span>
                            <p class="text-xs text-slate-400">Katalog & Filter Multi-Kriteria</p>
                        </div>
                    </a>

                    <button
                        type="button"
                        @click="mobileFilterOpen = !mobileFilterOpen"
                        class="md:hidden inline-flex items-center gap-2 rounded-xl border border-[#263149] bg-[#101624] px-3.5 py-2 text-sm font-medium text-slate-200 hover:border-[#438BFF]"
                    >
                        <span>Filter</span>
                    </button>
                </div>

                {{-- Search Instan Berdasarkan Nama Tempat & Alamat --}}
                <div class="w-full md:max-w-xl">
                    <div class="relative">
                        <input
                            type="text"
                            name="q"
                            form="filterForm"
                            value="{{ request('q') }}"
                            @input.debounce.350ms="submitFilter()"
                            placeholder="Cari nama tempat kuliner atau alamat (misal: Kafe, Jl. Jenderal Sudirman)..."
                            class="w-full rounded-xl border border-[#263149] bg-[#101624] pl-4 pr-24 py-2.5 text-sm text-white placeholder-slate-400 focus:border-[#438BFF] focus:outline-none focus:ring-2 focus:ring-[#438BFF]/25"
                        >
                        @if(request()->filled('q'))
                            <button
                                type="button"
                                onclick="document.querySelector('input[name=q]').value=''; document.getElementById('filterForm').submit();"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-lg px-2 py-1 text-xs text-slate-400 hover:bg-[#263149]/50 hover:text-white"
                            >
                                Hapus
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Akses Cepat Navigasi & Akun --}}
                <div class="hidden md:flex items-center gap-2 shrink-0">
                    <a href="{{ url('/') }}" class="px-3 py-2 rounded-xl border border-[#263149] bg-[#080B12] text-xs font-medium text-slate-300 hover:text-white transition">
                        Beranda
                    </a>
                    @auth
                        <a href="{{ route('bookmarks.index') }}" class="px-3 py-2 rounded-xl border border-[#263149] bg-[#101624] text-xs font-medium text-slate-200 hover:border-[#438BFF] transition">
                            Favorit
                        </a>
                        <a href="{{ route('profile.index') }}" class="px-3 py-2 rounded-xl border border-[#263149] bg-[#101624] text-xs font-medium text-slate-200 hover:border-[#438BFF] transition">
                            Profil
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-xl border border-[#263149] bg-[#101624] text-xs font-semibold text-white hover:border-[#438BFF] transition">
                                Panel Admin
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3.5 py-2 rounded-xl border border-[#263149] bg-[#080B12] text-xs font-medium text-slate-300 hover:text-white transition">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl border border-[#263149] bg-[#101624] text-xs font-semibold text-slate-200 hover:border-[#438BFF] hover:text-white transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-[#438BFF] to-[#7957FF] text-xs font-semibold text-white transition">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        {{-- Konten Utama: Sidebar Filter + Grid Kartu Tempat --}}
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <form
                id="filterForm"
                x-ref="filterForm"
                method="GET"
                action="{{ route('places.index') }}"
                class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
            >
                {{-- Panel Filter Multi-Kriteria (Desktop & Mobile Drawer) --}}
                <aside
                    :class="mobileFilterOpen ? 'block' : 'hidden lg:block'"
                    class="lg:col-span-4 xl:col-span-3 rounded-2xl border border-[#263149] bg-[#101624] p-5 lg:sticky lg:top-24"
                >
                    @include('places.partials.filter-panel')
                </aside>

                {{-- Area Katalog & Hasil --}}
                <section class="lg:col-span-8 xl:col-span-9 space-y-5">
                    {{-- Ringkasan Hasil & Urutan --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-2xl border border-[#263149] bg-[#101624] px-4 py-3.5">
                        <div>
                            <h1 class="text-base sm:text-lg font-semibold text-white">Direktori Tempat Kuliner</h1>
                            <p class="text-xs sm:text-sm text-slate-400">
                                Menampilkan
                                <span class="font-semibold text-white">
                                    {{ method_exists($places, 'total') ? $places->total() : $places->count() }}
                                </span>
                                tempat sesuai kriteria
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <label for="sort" class="text-xs text-slate-400 whitespace-nowrap">Urutkan:</label>
                            <select
                                id="sort"
                                name="sort"
                                @change="submitFilter()"
                                class="rounded-xl border border-[#263149] bg-[#080B12] px-3 py-2 text-xs sm:text-sm text-slate-200 focus:border-[#438BFF] focus:outline-none"
                            >
                                <option value="score_desc" @selected(request('sort', 'score_desc') === 'score_desc')>Skor Tertinggi</option>
                                <option value="wifi_desc" @selected(request('sort') === 'wifi_desc')>Wi-Fi & Stopkontak Terbaik</option>
                                <option value="taste_desc" @selected(request('sort') === 'taste_desc')>Rasa Terbaik</option>
                                <option value="latest" @selected(request('sort') === 'latest')>Terbaru</option>
                            </select>
                        </div>
                    </div>

                    {{-- Grid Kartu Tempat Responsif --}}
                    @if($places->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                            @foreach($places as $place)
                                @include('places.partials.place-card', ['place' => $place])
                            @endforeach
                        </div>

                        {{-- Pagination --}}
                        @if(method_exists($places, 'links'))
                            <div class="pt-2">
                                {{ $places->withQueryString()->links() }}
                            </div>
                        @endif
                    @else
                        {{-- Empty State --}}
                        <div class="rounded-2xl border border-dashed border-[#263149] bg-[#101624] p-10 text-center space-y-3">
                            <p class="text-base font-semibold text-white">Tidak ada tempat yang cocok dengan filter</p>
                            <p class="text-sm text-slate-400 max-w-md mx-auto">
                                Coba longgarkan batas minimum skor (misalnya Wi-Fi), ubah rentang harga, atau reset semua filter.
                            </p>
                            <button
                                type="button"
                                @click="resetFilters()"
                                class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-[#438BFF] to-[#7957FF] px-4 py-2 text-sm font-medium text-white hover:opacity-95"
                            >
                                Reset Filter
                            </button>
                        </div>
                    @endif
                </section>
            </form>
        </main>
    </div>
</body>
</html>
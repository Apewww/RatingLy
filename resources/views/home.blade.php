<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Beranda - RatingLy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #080B12; color: #F8FAFC; }
        .surface-card { background-color: #101624; border: 1px solid #263149; }
        .btn-accent { background: linear-gradient(135deg, #438BFF 0%, #7957FF 100%); }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased" x-data="{ authPromptOpen: false }">
    <!-- Top Navbar -->
    <header class="sticky top-0 z-40 border-b border-[#263149] bg-[#080B12]/95 backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-white flex items-center gap-2">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg btn-accent text-sm font-extrabold">R</span>
                    <span>RatingLy</span>
                </a>

                <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-300">
                    <a href="{{ route('home') }}" class="text-[#438BFF]">Beranda</a>
                    <a href="{{ route('places.index') }}" class="hover:text-white">Eksplorasi Katalog</a>
                    @auth
                        <a href="{{ route('bookmarks.index') }}" class="hover:text-white">Favorit</a>
                        <a href="{{ route('profile.index') }}" class="hover:text-white">Profil</a>
                    @endauth
                </nav>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('bookmarks.index') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-lg surface-card text-xs font-medium text-slate-200 hover:border-[#438BFF]">
                        <span>Favorit</span>
                        <span class="px-1.5 py-0.5 rounded-full bg-[#438BFF]/20 text-[#438BFF] font-bold">{{ count($bookmarkedIds) }}</span>
                    </a>

                    <a href="{{ route('profile.index') }}"
                       class="px-3 py-2 rounded-lg surface-card text-xs font-medium text-slate-200 hover:border-[#438BFF]">
                        {{ auth()->user()->name }}
                    </a>

                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-3 py-2 rounded-lg bg-amber-500/15 border border-amber-500/40 text-xs font-semibold text-amber-300">
                            Admin Panel
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="px-3 py-2 rounded-lg border border-[#263149] text-xs font-medium text-slate-300 hover:text-white hover:bg-white/5">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3.5 py-2 rounded-lg border border-[#263149] text-xs font-semibold text-slate-200 hover:bg-white/5">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-3.5 py-2 rounded-lg btn-accent text-xs font-semibold text-white">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Flash Alerts -->
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-4 space-y-2">
        @if(session('success'))
            <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">{{ session('success') }}</div>
        @endif
        @if(session('info'))
            <div class="rounded-xl border border-sky-500/40 bg-sky-500/10 px-4 py-3 text-sm text-sky-300">{{ session('info') }}</div>
        @endif
        @if(session('error'))
            <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">{{ session('error') }}</div>
        @endif
    </div>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Hero Search -->
        <section class="rounded-3xl surface-card p-6 sm:p-10 mb-10">
            <div class="max-w-2xl space-y-4">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-[#438BFF]/15 text-[#438BFF]">
                    Temukan &bull; Jelajahi &bull; Berbagi Ulasan
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight">
                    Temukan Tempat Terbaik untuk <span class="text-[#438BFF]">Setiap Momenmu</span>
                </h1>
                <p class="text-sm sm:text-base text-slate-300">
                    Platform ulasan tempat &amp; kuliner dengan penilaian multi-kriteria (Rasa, Suasana, Wi-Fi &amp; Stopkontak, Nilai Harga) dan verifikasi bukti struk 1.5x.
                </p>

                <form action="{{ route('places.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 pt-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari tempat, makanan, atau lokasi..."
                           class="flex-1 rounded-xl bg-[#080B12] border border-[#263149] px-4 py-3 text-sm text-white focus:border-[#438BFF] focus:outline-none">
                    <button type="submit" class="px-6 py-3 rounded-xl btn-accent text-sm font-semibold text-white">
                        Cari Tempat
                    </button>
                </form>

                <div class="flex flex-wrap gap-2 pt-2">
                    <a href="{{ route('places.index') }}" class="px-3.5 py-1.5 rounded-lg bg-[#080B12] border border-[#263149] text-xs font-medium hover:border-[#438BFF]">
                        Semua
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('places.index', ['category' => $category->id]) }}"
                           class="px-3.5 py-1.5 rounded-lg bg-[#080B12] border border-[#263149] text-xs font-medium hover:border-[#438BFF]">
                            {{ $category->name }} ({{ $category->places_count }})
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Popular Places -->
        <section>
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-xl font-bold text-white">Rekomendasi Tempat Populer</h2>
                    <p class="text-xs text-slate-400">Diurutkan berdasarkan skor agregat terbobot</p>
                </div>
                <a href="{{ route('places.index') }}" class="text-xs font-semibold text-[#438BFF] hover:underline">Lihat Katalog Lengkap &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse($popularPlaces as $place)
                    <div class="rounded-2xl surface-card p-5 flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#438BFF]/15 text-[#438BFF]">
                                    {{ $place->category->name ?? 'Kuliner' }}
                                </span>
                                <span class="text-sm font-bold text-amber-400">
                                    &#9733; {{ number_format((float) ($place->avg_rating ?? $place->avg_total_score ?? 0), 2) }}
                                </span>
                            </div>
                            <h3 class="text-lg font-bold text-white">{{ $place->name }}</h3>
                            <p class="text-xs text-slate-400 mt-1">{{ $place->address }}</p>
                            @if($place->price_range)
                                <p class="text-xs font-semibold text-slate-300 mt-2">Kisaran: {{ $place->price_range }}</p>
                            @endif
                        </div>

                        <div class="flex items-center justify-between pt-3 border-t border-[#263149]">
                            <a href="{{ route('places.show', $place->id) }}"
                               class="text-xs font-semibold text-[#438BFF] hover:underline">
                                Lihat Detail &rarr;
                            </a>

                            @auth
                                <form method="POST" action="{{ route('places.bookmark', $place->id) }}">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg border border-[#263149] text-xs font-medium {{ in_array($place->id, $bookmarkedIds) ? 'text-rose-400 border-rose-500/40' : 'text-slate-300' }}">
                                        {{ in_array($place->id, $bookmarkedIds) ? 'Tersimpan' : 'Simpan' }}
                                    </button>
                                </form>
                            @else
                                <button type="button" @click="authPromptOpen = true"
                                        class="px-3 py-1.5 rounded-lg border border-[#263149] text-xs font-medium text-slate-300">
                                    Simpan
                                </button>
                            @endauth
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400 col-span-full">Belum ada data tempat kuliner.</p>
                @endforelse
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-[#263149] bg-[#080B12] py-6 text-center text-xs text-slate-400">
        RatingLy &copy; {{ date('Y') }} &bull; Platform Aggregator Ulasan Tempat &amp; Kuliner Multi-Kriteria.
    </footer>

    <!-- Modal Prompt Login untuk Guest -->
    <div x-show="authPromptOpen" style="display: none;"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
        <div @click.outside="authPromptOpen = false" class="w-full max-w-md rounded-2xl surface-card p-6 space-y-4">
            <h3 class="text-lg font-bold text-white">Login Diperlukan</h3>
            <p class="text-sm text-slate-300">
                Masuk atau daftar sebagai Member terlebih dahulu untuk melakukan upvote ulasan, menyimpan tempat favorit, atau melaporkan ulasan.
            </p>
            <div class="flex justify-end gap-3 pt-2">
                <button @click="authPromptOpen = false" type="button"
                        class="px-4 py-2 rounded-lg border border-[#263149] text-sm text-slate-300">
                    Batal
                </button>
                <a href="{{ route('register') }}"
                   class="px-4 py-2 rounded-lg border border-[#438BFF]/50 text-sm font-semibold text-[#438BFF]">
                    Daftar
                </a>
                <a href="{{ route('login') }}"
                   class="px-4 py-2 rounded-lg btn-accent text-sm font-semibold text-white">
                    Masuk
                </a>
            </div>
        </div>
    </div>
</body>
</html>

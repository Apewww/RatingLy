<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RatingLy') — Direktori Ulasan Kuliner &amp; Spot WFC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Geist:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-full flex flex-col bg-[#FAFAFA] text-[#09090B] antialiased selection:bg-[#B84A27]/15 selection:text-[#09090B]"
      x-data="{ mobileMenuOpen: false, profileMenuOpen: false, formulaModalOpen: false }">
    @php
        $catalogUrl = \Illuminate\Support\Facades\Route::has('places.index')
            ? route('places.index')
            : (\Illuminate\Support\Facades\Route::has('catalog.index') ? route('catalog.index') : url('/'));
        $bookmarksUrl = \Illuminate\Support\Facades\Route::has('bookmarks.index') ? route('bookmarks.index') : '#';
        $profileUrl = \Illuminate\Support\Facades\Route::has('profile.index')
            ? route('profile.index')
            : (\Illuminate\Support\Facades\Route::has('profile.edit') ? route('profile.edit') : '#');
        $loginUrl = \Illuminate\Support\Facades\Route::has('login') ? route('login') : '#';
        $registerUrl = \Illuminate\Support\Facades\Route::has('register') ? route('register') : '#';
    @endphp

    <!-- Public Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-sm border-b border-[#E4E4E7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <!-- Brand Ribbon R Logo -->
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 select-none focus-visible:outline-none">
                    <svg viewBox="0 0 42 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="h-6 w-auto shrink-0">
                        <path d="M 15.5 17.5 L 24.8 29.5 L 37.8 15.2" stroke="#09090B" stroke-width="4.4" stroke-linecap="butt" stroke-linejoin="miter" />
                        <path d="M 9.6 14.4 C 7.8 13.1 7 11.4 7 9.4 C 7 6.1 9.6 4.2 13.6 4.2 L 19 4.2 C 23.4 4.2 26.2 7 26.2 11 C 26.2 15 23.4 17.8 19 17.8 L 13.6 17.8 C 9.6 17.8 7 20.2 7 24.2 L 7 31.8" stroke="#FFFFFF" stroke-width="7.4" stroke-linecap="butt" stroke-linejoin="round" />
                        <path d="M 9.6 14.4 C 7.8 13.1 7 11.4 7 9.4 C 7 6.1 9.6 4.2 13.6 4.2 L 19 4.2 C 23.4 4.2 26.2 7 26.2 11 C 26.2 15 23.4 17.8 19 17.8 L 13.6 17.8 C 9.6 17.8 7 20.2 7 24.2 L 7 31.8" stroke="#09090B" stroke-width="4.4" stroke-linecap="butt" stroke-linejoin="round" />
                    </svg>
                    <span class="font-bold tracking-[-0.035em] leading-none text-[#09090B] text-[17px]">RatingLy</span>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi utama">
                    <a href="{{ url('/') }}"
                       class="h-8 px-3 rounded-md inline-flex items-center gap-1.5 text-sm transition-colors {{ request()->is('/') ? 'bg-[#F4F4F5] text-[#09090B] font-medium' : 'text-[#52525B] hover:text-[#09090B] hover:bg-[#F4F4F5]/60' }}">
                        Beranda
                    </a>
                    <a href="{{ $catalogUrl }}"
                       class="h-8 px-3 rounded-md inline-flex items-center gap-1.5 text-sm transition-colors {{ request()->routeIs('places.*') || request()->routeIs('catalog.*') || request()->routeIs('reviews.*') ? 'bg-[#F4F4F5] text-[#09090B] font-medium' : 'text-[#52525B] hover:text-[#09090B] hover:bg-[#F4F4F5]/60' }}">
                        Katalog
                    </a>
                    @auth
                        <a href="{{ $bookmarksUrl }}"
                           class="h-8 px-3 rounded-md inline-flex items-center gap-1.5 text-sm transition-colors {{ request()->routeIs('bookmarks.*') ? 'bg-[#F4F4F5] text-[#09090B] font-medium' : 'text-[#52525B] hover:text-[#09090B] hover:bg-[#F4F4F5]/60' }}">
                            Tersimpan
                        </a>
                        <a href="{{ $profileUrl }}"
                           class="h-8 px-3 rounded-md inline-flex items-center gap-1.5 text-sm transition-colors {{ request()->routeIs('profile.*') ? 'bg-[#F4F4F5] text-[#09090B] font-medium' : 'text-[#52525B] hover:text-[#09090B] hover:bg-[#F4F4F5]/60' }}">
                            Profil
                        </a>
                    @endauth
                </nav>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-2">
                @auth
                    @if(auth()->user()->isAdmin() && \Illuminate\Support\Facades\Route::has('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}"
                           class="hidden sm:inline-flex items-center gap-1.5 h-8 px-3 rounded-md bg-[#18181B] text-white hover:bg-[#27272A] border border-[#18181B] text-xs font-medium transition-colors">
                            <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                            <span>Admin</span>
                        </a>
                    @endif

                    <div class="relative hidden sm:block" @click.outside="profileMenuOpen = false">
                        <button type="button"
                                @click="profileMenuOpen = !profileMenuOpen"
                                class="inline-flex items-center gap-2 h-8 px-2.5 rounded-md bg-white border border-[#E4E4E7] hover:bg-[#F4F4F5] transition-colors cursor-pointer">
                            <span class="w-5 h-5 rounded-full bg-[#18181B] text-white font-mono-tabular text-[10px] flex items-center justify-center">
                                {{ strtoupper(substr(auth()->user()->name ?? 'M', 0, 1)) }}
                            </span>
                            <span class="text-xs font-medium text-[#09090B] max-w-[120px] truncate">
                                {{ auth()->user()->name }}
                            </span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-[#71717A]"></i>
                        </button>

                        <div x-show="profileMenuOpen"
                             x-transition.opacity
                             style="display: none;"
                             class="absolute right-0 mt-1.5 w-48 bg-white border border-[#E4E4E7] rounded-lg py-1 z-30 shadow-xs">
                            <div class="px-3 py-2 border-b border-[#F4F4F5]">
                                <div class="text-xs font-semibold text-[#09090B] truncate">{{ auth()->user()->name }}</div>
                                <div class="text-[11px] text-[#71717A] truncate">{{ auth()->user()->email }}</div>
                            </div>
                            <a href="{{ $profileUrl }}" class="w-full text-left px-3 py-2 text-xs text-[#09090B] hover:bg-[#F4F4F5] flex items-center gap-2">
                                <i data-lucide="user" class="w-3.5 h-3.5 text-[#71717A]"></i>
                                Profil &amp; Ulasan Saya
                            </a>
                            <a href="{{ $bookmarksUrl }}" class="w-full text-left px-3 py-2 text-xs text-[#09090B] hover:bg-[#F4F4F5] flex items-center gap-2">
                                <i data-lucide="bookmark" class="w-3.5 h-3.5 text-[#71717A]"></i>
                                Tempat Tersimpan
                            </a>
                            @if(\Illuminate\Support\Facades\Route::has('logout'))
                                <div class="border-t border-[#F4F4F5] my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 text-xs text-[#DC2626] hover:bg-[#FEF2F2] flex items-center gap-2 cursor-pointer">
                                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                                        Keluar
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="hidden sm:flex items-center gap-1.5">
                        <a href="{{ $loginUrl }}"
                           class="h-8 px-3 rounded-md inline-flex items-center justify-center text-xs font-medium text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B] transition-colors">
                            Masuk
                        </a>
                        <a href="{{ $registerUrl }}"
                           class="h-8 px-3 rounded-md inline-flex items-center justify-center text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A] border border-[#18181B] transition-colors">
                            Daftar
                        </a>
                    </div>
                @endauth

                <!-- Mobile Menu Toggle -->
                <button type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        aria-label="Buka menu navigasi"
                        class="md:hidden h-8 w-8 rounded-md bg-white border border-[#E4E4E7] hover:bg-[#F4F4F5] text-[#09090B] inline-flex items-center justify-center transition-colors">
                    <span x-show="!mobileMenuOpen" class="inline-flex">
                        <i data-lucide="menu" class="w-4 h-4"></i>
                    </span>
                    <span x-show="mobileMenuOpen" style="display: none;" class="inline-flex">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </span>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileMenuOpen"
             x-transition
             style="display: none;"
             class="md:hidden border-t border-[#E4E4E7] bg-white px-4 py-3 space-y-2.5">
            <div class="flex flex-col gap-1">
                <a href="{{ url('/') }}"
                   class="px-3 py-2 rounded-md text-sm {{ request()->is('/') ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:bg-[#F4F4F5]' }}">
                    Beranda
                </a>
                <a href="{{ $catalogUrl }}"
                   class="px-3 py-2 rounded-md text-sm {{ request()->routeIs('places.*') || request()->routeIs('catalog.*') || request()->routeIs('reviews.*') ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:bg-[#F4F4F5]' }}">
                    Katalog
                </a>
                @auth
                    <a href="{{ $bookmarksUrl }}"
                       class="px-3 py-2 rounded-md text-sm {{ request()->routeIs('bookmarks.*') ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:bg-[#F4F4F5]' }}">
                        Tersimpan
                    </a>
                    <a href="{{ $profileUrl }}"
                       class="px-3 py-2 rounded-md text-sm {{ request()->routeIs('profile.*') ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:bg-[#F4F4F5]' }}">
                        Profil
                    </a>
                    @if(auth()->user()->isAdmin() && \Illuminate\Support\Facades\Route::has('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-3 py-2 rounded-md text-sm text-[#09090B] font-medium bg-[#F4F4F5]">
                            Panel Admin
                        </a>
                    @endif
                @endauth
            </div>

            @auth
                @if(\Illuminate\Support\Facades\Route::has('logout'))
                    <div class="pt-2 border-t border-[#E4E4E7] flex items-center justify-between gap-2">
                        <span class="text-xs text-[#52525B] truncate px-1">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-md bg-[#FEF2F2] border border-[#FECACA] text-[#DC2626] text-xs font-medium">
                                Keluar
                            </button>
                        </form>
                    </div>
                @endif
            @else
                <div class="grid grid-cols-2 gap-2 pt-2 border-t border-[#E4E4E7]">
                    <a href="{{ $loginUrl }}" class="h-8 rounded-md bg-white border border-[#E4E4E7] text-[#09090B] text-xs font-medium inline-flex items-center justify-center">
                        Masuk
                    </a>
                    <a href="{{ $registerUrl }}" class="h-8 rounded-md bg-[#18181B] text-white text-xs font-medium inline-flex items-center justify-center">
                        Daftar
                    </a>
                </div>
            @endauth
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <!-- Flash Alerts -->
        @if(session('success'))
            <div class="mb-6 px-4 py-3 rounded-lg bg-[#ECFDF5] border border-[#A7F3D0] text-[#047857] flex items-start gap-2.5 text-xs sm:text-sm">
                <i data-lucide="shield-check" class="w-4 h-4 shrink-0 mt-0.5"></i>
                <div class="font-medium leading-relaxed">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 px-4 py-3 rounded-lg bg-[#FEF2F2] border border-[#FECACA] text-[#DC2626] flex items-start gap-2.5 text-xs sm:text-sm">
                <i data-lucide="triangle-alert" class="w-4 h-4 shrink-0 mt-0.5"></i>
                <div class="font-medium leading-relaxed">{{ session('error') }}</div>
            </div>
        @endif

        @if(session('info'))
            <div class="mb-6 px-4 py-3 rounded-lg bg-white border border-[#E4E4E7] text-[#09090B] flex items-start gap-2.5 text-xs sm:text-sm shadow-xs">
                <i data-lucide="info" class="w-4 h-4 text-[#B84A27] shrink-0 mt-0.5"></i>
                <div class="font-medium leading-relaxed">{{ session('info') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Public Footer -->
    <footer class="border-t border-[#E4E4E7] bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8 border-b border-[#E4E4E7]">
                <div class="md:col-span-6 space-y-3">
                    <div class="inline-flex items-center gap-2 select-none">
                        <svg viewBox="0 0 42 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="h-6 w-auto shrink-0">
                            <path d="M 15.5 17.5 L 24.8 29.5 L 37.8 15.2" stroke="#09090B" stroke-width="4.4" stroke-linecap="butt" stroke-linejoin="miter" />
                            <path d="M 9.6 14.4 C 7.8 13.1 7 11.4 7 9.4 C 7 6.1 9.6 4.2 13.6 4.2 L 19 4.2 C 23.4 4.2 26.2 7 26.2 11 C 26.2 15 23.4 17.8 19 17.8 L 13.6 17.8 C 9.6 17.8 7 20.2 7 24.2 L 7 31.8" stroke="#FFFFFF" stroke-width="7.4" stroke-linecap="butt" stroke-linejoin="round" />
                            <path d="M 9.6 14.4 C 7.8 13.1 7 11.4 7 9.4 C 7 6.1 9.6 4.2 13.6 4.2 L 19 4.2 C 23.4 4.2 26.2 7 26.2 11 C 26.2 15 23.4 17.8 19 17.8 L 13.6 17.8 C 9.6 17.8 7 20.2 7 24.2 L 7 31.8" stroke="#09090B" stroke-width="4.4" stroke-linecap="butt" stroke-linejoin="round" />
                        </svg>
                        <span class="font-bold tracking-[-0.035em] leading-none text-[#09090B] text-[17px]">RatingLy</span>
                    </div>
                    <p class="text-xs sm:text-sm text-[#52525B] leading-relaxed max-w-sm">
                        Direktori independen untuk menemukan tempat makan, kafe, dan spot WFC terbaik di Bandung &amp; Cimahi melalui 4 kriteria terukur dan verifikasi struk transaksi.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-2.5">
                    <div class="font-mono-tabular text-[11px] uppercase tracking-wider text-[#71717A]">Platform</div>
                    <ul class="space-y-2 text-xs text-[#52525B]">
                        <li><a href="{{ url('/') }}" class="hover:text-[#09090B] transition-colors">Beranda</a></li>
                        <li><a href="{{ $catalogUrl }}" class="hover:text-[#09090B] transition-colors">Katalog Tempat</a></li>
                        <li>
                            <button type="button" @click="formulaModalOpen = true" class="hover:text-[#09090B] transition-colors cursor-pointer">
                                Metodologi Bobot 1.5&times;
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="md:col-span-3 space-y-2.5">
                    <div class="font-mono-tabular text-[11px] uppercase tracking-wider text-[#71717A]">Standar Penilaian</div>
                    <p class="text-xs text-[#52525B] leading-relaxed">
                        Setiap ulasan dibagi ke 4 kriteria terpisah (skala <span class="font-mono-tabular text-[#09090B]">1.0–5.0</span>) dengan bobot <span class="font-mono-tabular font-medium text-[#047857]">1.5&times;</span> bagi ulasan berstruk terverifikasi.
                    </p>
                </div>
            </div>

            <div class="pt-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-[11px] text-[#71717A] font-mono-tabular">
                <span>&copy; {{ date('Y') }} RatingLy &middot; Platform Ulasan Multi-Kriteria</span>
                <span>Bandung &middot; Cimahi &middot; Indonesia</span>
            </div>
        </div>
    </footer>

    <!-- Transparency Formula Modal -->
    <div x-show="formulaModalOpen"
         x-transition.opacity
         style="display: none;"
         @keydown.escape.window="formulaModalOpen = false"
         @click.self="formulaModalOpen = false"
         class="fixed inset-0 z-50 bg-black/45 backdrop-blur-[1px] flex items-center justify-center p-4">
        <div class="bg-white border border-[#E4E4E7] rounded-lg w-full max-w-md p-6 space-y-4 shadow-xs">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[11px] font-medium tracking-tight bg-[#ECFDF5] text-[#047857] border border-[#A7F3D0]">
                        Transparansi Penilaian
                    </span>
                    <h3 class="text-lg font-semibold text-[#09090B] mt-1.5">
                        Cara Kerja Bobot Struk 1.5&times;
                    </h3>
                </div>
                <button type="button" @click="formulaModalOpen = false" aria-label="Tutup modal" class="text-[#71717A] hover:text-[#09090B] cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <p class="text-xs text-[#52525B] leading-relaxed">
                Setiap ulasan di RatingLy dinilai berdasarkan 4 kriteria (Rasa, Suasana, Wi-Fi &amp; Colokan, Nilai Harga). Ulasan yang melampirkan bukti struk fisik dan disetujui admin mendapat bobot lebih tinggi agar skor tempat lebih objektif.
            </p>

            <div class="rounded-md bg-[#FAFAFA] border border-[#E4E4E7] p-3 font-mono-tabular text-[11px] text-[#09090B]">
                (&Sigma; Reguler &times; 1.0 + &Sigma; Verified &times; 1.5) / (N_reg &times; 1.0 + N_ver &times; 1.5)
            </div>

            <div class="grid grid-cols-2 gap-2.5 text-xs">
                <div class="p-3 rounded-md bg-[#ECFDF5] border border-[#A7F3D0]">
                    <div class="font-mono-tabular font-semibold text-[#047857]">1.5&times; Verified</div>
                    <div class="text-[11px] text-[#047857] mt-0.5">Dengan bukti struk sah</div>
                </div>
                <div class="p-3 rounded-md bg-[#F4F4F5] border border-[#E4E4E7]">
                    <div class="font-mono-tabular font-semibold text-[#09090B]">1.0&times; Reguler</div>
                    <div class="text-[11px] text-[#52525B] mt-0.5">Ulasan tanpa bukti struk</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

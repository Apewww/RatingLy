<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RatingLy') — Direktori Ulasan Kuliner &amp; Spot WFC</title>

    <!-- Google Fonts: Geist & Geist Mono (1:1 ratingly-web) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Geist:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/admin-ratingly.css') }}">

    <!-- Lucide Icons UMD 0.469.0 -->
    <script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js" defer></script>
    <script src="{{ asset('js/admin-icons.js') }}" defer></script>

    @stack('head')
</head>
<body
    class="min-h-screen flex flex-col bg-[#FAFAFA] text-[#09090B] antialiased selection:bg-[#B84A27]/15 selection:text-[#09090B]"
    x-data="{
        mobileMenuOpen: false,
        profileMenuOpen: false,
        formulaModal: false
    }"
    @open-formula.window="formulaModal = true"
    @keydown.escape.window="mobileMenuOpen = false; profileMenuOpen = false; formulaModal = false"
>
    @php
        $homeActive = request()->routeIs('home');
        $catalogActive = request()->routeIs('places.*');
        $savedActive = request()->routeIs('bookmarks.*') || request()->routeIs('profile.*');
    @endphp

    <!-- Public Navbar (1:1 ratingly-web renderPublicNavbar) -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-sm border-b border-[#E4E4E7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="focus-visible:outline-none">
                    <x-admin.logo size="md" />
                </a>

                <nav class="hidden md:flex items-center gap-1">
                    <a
                        href="{{ route('home') }}"
                        class="h-8 px-3 rounded-md inline-flex items-center gap-1.5 text-sm transition-colors {{ $homeActive ? 'bg-[#F4F4F5] text-[#09090B] font-medium' : 'text-[#52525B] hover:text-[#09090B] hover:bg-[#F4F4F5]/60' }}"
                    >
                        Beranda
                    </a>
                    <a
                        href="{{ route('places.index') }}"
                        class="h-8 px-3 rounded-md inline-flex items-center gap-1.5 text-sm transition-colors {{ $catalogActive ? 'bg-[#F4F4F5] text-[#09090B] font-medium' : 'text-[#52525B] hover:text-[#09090B] hover:bg-[#F4F4F5]/60' }}"
                    >
                        Katalog
                    </a>
                    @auth
                        <a
                            href="{{ route('bookmarks.index') }}"
                            class="h-8 px-3 rounded-md inline-flex items-center gap-1.5 text-sm transition-colors {{ $savedActive ? 'bg-[#F4F4F5] text-[#09090B] font-medium' : 'text-[#52525B] hover:text-[#09090B] hover:bg-[#F4F4F5]/60' }}"
                        >
                            Tersimpan
                        </a>
                    @endauth
                </nav>
            </div>

            <div class="flex items-center gap-2">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="hidden sm:inline-flex items-center gap-1.5 h-8 px-3 rounded-md bg-[#18181B] text-white hover:bg-[#27272A] border border-[#18181B] text-xs font-medium transition-colors"
                        >
                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                            <span>Panel Admin</span>
                        </a>
                    @endif

                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button
                            type="button"
                            @click="profileMenuOpen = !profileMenuOpen"
                            class="inline-flex items-center gap-2 h-8 px-2.5 rounded-md bg-white border border-[#E4E4E7] hover:bg-[#F4F4F5] transition-colors cursor-pointer"
                        >
                            <span class="w-5 h-5 rounded-full bg-[#18181B] text-white font-mono-tabular text-[10px] flex items-center justify-center">
                                {{ strtoupper(substr(auth()->user()->name ?? 'M', 0, 1)) }}
                            </span>
                            <span class="text-xs font-medium text-[#09090B] hidden sm:inline max-w-[120px] truncate">
                                {{ auth()->user()->name }}
                            </span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-[#71717A]"></i>
                        </button>

                        <div
                            x-show="profileMenuOpen"
                            x-cloak
                            @click.outside="profileMenuOpen = false"
                            class="absolute right-0 mt-1.5 w-52 bg-white border border-[#E4E4E7] rounded-lg py-1 z-30 shadow-xs"
                        >
                            <div class="px-3 py-2 border-b border-[#F4F4F5]">
                                <div class="text-xs font-semibold text-[#09090B] truncate">{{ auth()->user()->name }}</div>
                                <div class="text-[11px] text-[#71717A] truncate">{{ auth()->user()->email }}</div>
                            </div>
                            <a href="{{ route('profile.index') }}" class="w-full px-3 py-2 text-xs text-[#09090B] hover:bg-[#F4F4F5] flex items-center gap-2">
                                <i data-lucide="message-square-text" class="w-3.5 h-3.5 text-[#71717A]"></i>
                                Profil &amp; Ulasan Saya
                            </a>
                            <a href="{{ route('bookmarks.index') }}" class="w-full px-3 py-2 text-xs text-[#09090B] hover:bg-[#F4F4F5] flex items-center gap-2">
                                <i data-lucide="bookmark" class="w-3.5 h-3.5 text-[#71717A]"></i>
                                Tempat Tersimpan
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="w-full px-3 py-2 text-xs text-[#09090B] hover:bg-[#F4F4F5] flex items-center gap-2">
                                    <i data-lucide="layout-dashboard" class="w-3.5 h-3.5 text-[#71717A]"></i>
                                    Dashboard Moderasi
                                </a>
                            @endif
                            <div class="border-t border-[#F4F4F5] my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-3 py-2 text-xs text-[#DC2626] hover:bg-[#FEF2F2] flex items-center gap-2 cursor-pointer">
                                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-1.5">
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B] transition-colors"
                        >
                            Masuk
                        </a>
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A] border border-[#18181B] transition-colors"
                        >
                            Daftar
                        </a>
                    </div>
                @endauth

                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    aria-label="Buka menu navigasi"
                    class="md:hidden inline-flex items-center justify-center h-8 w-8 rounded-md bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] cursor-pointer"
                >
                    <i x-show="!mobileMenuOpen" data-lucide="menu" class="w-4 h-4"></i>
                    <i x-show="mobileMenuOpen" x-cloak data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileMenuOpen" x-cloak class="md:hidden border-t border-[#E4E4E7] bg-white px-4 py-3 space-y-2">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-sm {{ $homeActive ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:bg-[#F4F4F5]' }}">
                Beranda
            </a>
            <a href="{{ route('places.index') }}" class="block px-3 py-2 rounded-md text-sm {{ $catalogActive ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:bg-[#F4F4F5]' }}">
                Katalog
            </a>
            @auth
                <a href="{{ route('bookmarks.index') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('bookmarks.*') ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:bg-[#F4F4F5]' }}">
                    Tersimpan
                </a>
                <a href="{{ route('profile.index') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('profile.*') ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:bg-[#F4F4F5]' }}">
                    Profil &amp; Ulasan Saya
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md text-sm text-[#B84A27] font-medium hover:bg-[#F4F4F5]">
                        Dashboard Admin
                    </a>
                @endif
            @endauth
        </div>
    </header>

    <!-- Main Body -->
    @hasSection('full_width')
        <main class="flex-1 w-full">
            @yield('full_width')
        </main>
    @else
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            @yield('content')
        </main>
    @endif

    <!-- Public Editorial Footer (1:1 ratingly-web renderPublicFooter) -->
    <footer class="border-t border-[#E4E4E7] bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-[#E4E4E7]">
                <div class="md:col-span-5 space-y-3.5">
                    <x-admin.logo size="md" />
                    <p class="text-xs sm:text-sm text-[#52525B] leading-relaxed max-w-sm">
                        Direktori independen untuk menemukan tempat makan, kafe, dan spot WFC terbaik di
                        Bandung &amp; Cimahi melalui 4 kriteria terukur dan verifikasi struk transaksi.
                    </p>
                </div>

                <div class="md:col-span-2 space-y-3">
                    <div class="font-mono-tabular text-[11px] uppercase tracking-wider text-[#71717A]">Platform</div>
                    <ul class="space-y-2 text-xs text-[#52525B]">
                        <li><a href="{{ route('home') }}" class="hover:text-[#09090B]">Beranda</a></li>
                        <li><a href="{{ route('places.index') }}" class="hover:text-[#09090B]">Katalog Tempat</a></li>
                        <li>
                            <button type="button" @click="formulaModal = true" class="hover:text-[#09090B] cursor-pointer">
                                Metodologi Bobot 1.5x
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="md:col-span-3 space-y-3">
                    <div class="font-mono-tabular text-[11px] uppercase tracking-wider text-[#71717A]">Pintasan Katalog</div>
                    <ul class="space-y-2 text-xs text-[#52525B]">
                        <li><a href="{{ route('places.index', ['min_wifi' => '4.0', 'sort' => 'wifi_desc']) }}" class="hover:text-[#09090B]">Spot WFC · Wi-Fi ≥ 4.0</a></li>
                        <li><a href="{{ route('places.index', ['min_score' => '4.0']) }}" class="hover:text-[#09090B]">Skor Agregat ≥ 4.0</a></li>
                        <li><a href="{{ route('places.index', ['sort' => 'taste_desc']) }}" class="hover:text-[#09090B]">Rasa Terbaik</a></li>
                    </ul>
                </div>

                <div class="md:col-span-2 space-y-3">
                    <div class="font-mono-tabular text-[11px] uppercase tracking-wider text-[#71717A]">Akses Cepat</div>
                    <ul class="space-y-2 text-xs text-[#52525B]">
                        @auth
                            <li><a href="{{ route('profile.index') }}" class="hover:text-[#09090B]">Profil Saya</a></li>
                            @if(auth()->user()->isAdmin())
                                <li><a href="{{ route('admin.dashboard') }}" class="hover:text-[#09090B]">Dashboard Moderasi</a></li>
                            @endif
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-[#09090B]">Masuk Akun</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-[#09090B]">Daftar Member</a></li>
                        @endauth
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-[11px] text-[#71717A] font-mono-tabular">
                <span>© {{ date('Y') }} RatingLy · Direktori Kuliner &amp; Spot WFC Independen</span>
                <span>Bandung · Cimahi · Indonesia</span>
            </div>
        </div>
    </footer>

    <!-- Transparency 1.5x Modal (1:1 ratingly-web renderTransparencyModal) -->
    <div
        x-show="formulaModal"
        x-cloak
        class="fixed inset-0 z-50 bg-black/45 backdrop-blur-xs flex items-center justify-center p-4"
        @click.self="formulaModal = false"
    >
        <div class="bg-white border border-[#E4E4E7] rounded-lg w-full max-w-md p-6 space-y-4">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <x-admin.badge variant="verified">Transparansi Penilaian</x-admin.badge>
                    <h3 class="text-lg font-semibold text-[#09090B] mt-1.5">Cara Kerja Bobot Struk 1.5x</h3>
                </div>
                <button type="button" @click="formulaModal = false" class="text-[#71717A] hover:text-[#09090B] cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <p class="text-xs text-[#52525B] leading-relaxed">
                Setiap ulasan di RatingLy dinilai berdasarkan 4 kriteria (Rasa, Suasana, Wi-Fi &amp; Colokan, Nilai Harga).
                Ulasan yang melampirkan bukti struk fisik dan disetujui admin mendapat bobot lebih tinggi agar skor tempat lebih objektif.
            </p>

            <div class="rounded-md bg-[#FAFAFA] border border-[#E4E4E7] p-3 font-mono-tabular text-[11px] text-[#09090B]">
                (Σ Reguler × 1.0 + Σ Verified × 1.5) / (N_reg × 1.0 + N_ver × 1.5)
            </div>

            <div class="grid grid-cols-2 gap-2.5 text-xs">
                <div class="p-3 rounded-md bg-[#ECFDF5] border border-[#A7F3D0]">
                    <div class="font-mono-tabular font-semibold text-[#047857]">1.5x Verified</div>
                    <div class="text-[11px] text-[#047857] mt-0.5">Dengan bukti struk sah</div>
                </div>
                <div class="p-3 rounded-md bg-[#F4F4F5] border border-[#E4E4E7]">
                    <div class="font-mono-tabular font-semibold text-[#09090B]">1.0x Reguler</div>
                    <div class="text-[11px] text-[#52525B] mt-0.5">Ulasan tanpa bukti struk</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification Stack -->
    <x-admin.toast />

    @stack('scripts')
</body>
</html>

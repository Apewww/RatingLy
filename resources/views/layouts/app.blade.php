<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RatingLy') - Platform Ulasan Multi-Kriteria</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-mono-score { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="min-h-full flex flex-col antialiased text-slate-800 bg-slate-50" x-data="{ mobileMenuOpen: false }">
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

    <!-- Top Navbar -->
    <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto h-full px-4 sm:px-6 flex items-center justify-between gap-4">
            <!-- Brand -->
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold text-lg shadow-sm">
                    R
                </div>
                <div class="leading-tight">
                    <span class="text-slate-900 font-bold text-base tracking-tight block">RatingLy</span>
                    <span class="hidden sm:block text-[11px] text-slate-500 font-medium">Kuliner &amp; Spot Nugas Cimahi-Bandung</span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                <a href="{{ url('/') }}"
                   class="px-3.5 py-2 rounded-xl transition-colors {{ request()->is('/') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Beranda
                </a>
                <a href="{{ $catalogUrl }}"
                   class="px-3.5 py-2 rounded-xl transition-colors {{ request()->routeIs('places.*') || request()->routeIs('catalog.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Katalog Tempat
                </a>
                @auth
                    <a href="{{ $bookmarksUrl }}"
                       class="px-3.5 py-2 rounded-xl transition-colors {{ request()->routeIs('bookmarks.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Bookmark Saya
                    </a>
                    <a href="{{ $profileUrl }}"
                       class="px-3.5 py-2 rounded-xl transition-colors {{ request()->routeIs('profile.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Profil
                    </a>
                @endauth
            </nav>

            <!-- Right Actions -->
            <div class="flex items-center gap-2.5">
                @auth
                    @if(auth()->user()->isAdmin() && \Illuminate\Support\Facades\Route::has('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}"
                           class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-semibold transition-colors">
                            Panel Admin
                        </a>
                    @endif

                    <div class="hidden sm:flex items-center gap-2.5 pl-2 border-l border-slate-200">
                        <div class="w-8 h-8 rounded-full bg-indigo-50 border border-indigo-200 flex items-center justify-center text-indigo-700 font-bold text-xs">
                            {{ strtoupper(substr(auth()->user()->name ?? 'M', 0, 1)) }}
                        </div>
                        <span class="text-xs font-semibold text-slate-700 max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                        @if(\Illuminate\Support\Facades\Route::has('logout'))
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" title="Keluar"
                                        class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                </button>
                            </form>
                        @endif
                    </div>
                @else
                    <a href="{{ $loginUrl }}"
                       class="hidden sm:inline-flex items-center px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 rounded-xl text-xs font-semibold transition-colors">
                        Masuk
                    </a>
                    <a href="{{ $registerUrl }}"
                       class="hidden sm:inline-flex items-center px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-sm transition-colors">
                        Daftar
                    </a>
                @endauth

                <!-- Mobile Menu Toggle -->
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen"
                        aria-label="Buka menu navigasi"
                        class="md:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileMenuOpen" x-transition style="display: none;"
             class="md:hidden bg-white border-b border-slate-200 px-4 py-3 space-y-1.5 shadow-sm">
            <a href="{{ url('/') }}" class="block px-3 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100">Beranda</a>
            <a href="{{ $catalogUrl }}" class="block px-3 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100">Katalog Tempat</a>
            @auth
                <a href="{{ $bookmarksUrl }}" class="block px-3 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100">Bookmark Saya</a>
                <a href="{{ $profileUrl }}" class="block px-3 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100">Profil</a>
                @if(\Illuminate\Support\Facades\Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" class="pt-1 border-t border-slate-100">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-sm font-semibold text-rose-600 hover:bg-rose-50">
                            Keluar
                        </button>
                    </form>
                @endif
            @else
                <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                    <a href="{{ $loginUrl }}" class="text-center px-3 py-2 bg-slate-100 text-slate-700 border border-slate-200 rounded-xl text-xs font-semibold">Masuk</a>
                    <a href="{{ $registerUrl }}" class="text-center px-3 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold">Daftar</a>
                </div>
            @endauth
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-6 md:py-8">
        <!-- Flash Alerts (Consistent with admin.blade.php) -->
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-sm">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-sm font-medium">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-3 shadow-sm">
                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-sm font-medium">{{ session('error') }}</div>
            </div>
        @endif

        @if(session('info'))
            <div class="mb-6 p-4 rounded-xl bg-sky-50 border border-sky-200 text-sky-800 flex items-start gap-3 shadow-sm">
                <svg class="w-5 h-5 text-sky-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-sm font-medium">{{ session('info') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-4 px-6 border-t border-slate-200 text-center text-xs text-slate-500 bg-white">
        RatingLy &bull; Platform Aggregator Ulasan Tempat &amp; Kuliner Multi-Kriteria (Bobot Struk Terverifikasi 1.5x)
    </footer>
</body>
</html>

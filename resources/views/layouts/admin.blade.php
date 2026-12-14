<!DOCTYPE html>
<html lang="id" class="h-full bg-[#FAFAFA]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - RatingLy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js" defer></script>
    <style>
        body { font-family: 'Geist', ui-sans-serif, system-ui, sans-serif; }
        .font-mono, code { font-family: 'Geist Mono', ui-monospace, SFMono-Regular, monospace; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body
    class="h-full antialiased bg-[#FAFAFA] text-[#09090B]"
    x-data="{
        mobileOpen: false,
        collapsed: localStorage.getItem('ratingly_admin_sidebar') === 'collapsed',
        toggleCollapse() {
            this.collapsed = !this.collapsed;
            localStorage.setItem('ratingly_admin_sidebar', this.collapsed ? 'collapsed' : 'expanded');
            this.$nextTick(() => window.lucide && window.lucide.createIcons());
        }
    }"
    @keydown.escape.window="mobileOpen = false"
>
    @php
        $pendingReviewsCount = $sidebarPendingReviewsCount ?? 0;
        $pendingReportsCount = $sidebarPendingReportsCount ?? 0;
    @endphp

    <div class="min-h-full flex">
        <!-- Mobile Backdrop -->
        <div
            x-show="mobileOpen"
            x-cloak
            x-transition.opacity
            @click="mobileOpen = false"
            class="fixed inset-0 z-40 bg-[#09090B]/40 backdrop-blur-[2px] lg:hidden"
        ></div>

        <!-- Mobile Slide-Over Sidebar -->
        <aside
            x-show="mobileOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-[#E4E4E7] flex flex-col lg:hidden"
        >
            <div class="flex items-center justify-between h-16 px-5 border-b border-[#E4E4E7]">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-[#B84A27] flex items-center justify-center text-white font-bold text-sm">
                        R
                    </div>
                    <div class="leading-tight">
                        <span class="text-[#09090B] font-semibold text-sm tracking-tight block">RatingLy</span>
                        <span class="text-[11px] text-[#71717A] font-medium">Admin Moderasi</span>
                    </div>
                </a>
                <button
                    type="button"
                    @click="mobileOpen = false"
                    aria-label="Tutup menu"
                    class="p-1.5 rounded-lg text-[#71717A] hover:text-[#09090B] hover:bg-[#F4F4F5] transition-colors"
                >
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <p class="px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#71717A]">Moderasi</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#B84A27]/10 text-[#B84A27] border border-[#B84A27]/20' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                    <span class="flex items-center gap-2.5">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
                        <span>Dashboard</span>
                    </span>
                </a>

                <a href="{{ route('admin.moderation.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.moderation.*') ? 'bg-[#B84A27]/10 text-[#B84A27] border border-[#B84A27]/20' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                    <span class="flex items-center gap-2.5">
                        <i data-lucide="receipt-text" class="w-4 h-4 shrink-0"></i>
                        <span>Validasi Struk</span>
                    </span>
                    @if($pendingReviewsCount > 0)
                        <span class="font-mono text-[11px] font-semibold px-1.5 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200">
                            {{ $pendingReviewsCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.reviews.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.reviews.*') ? 'bg-[#B84A27]/10 text-[#B84A27] border border-[#B84A27]/20' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                    <span class="flex items-center gap-2.5">
                        <i data-lucide="message-square-text" class="w-4 h-4 shrink-0"></i>
                        <span>Semua Ulasan</span>
                    </span>
                </a>

                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-[#B84A27]/10 text-[#B84A27] border border-[#B84A27]/20' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                    <span class="flex items-center gap-2.5">
                        <i data-lucide="flag" class="w-4 h-4 shrink-0"></i>
                        <span>Laporan Ulasan</span>
                    </span>
                    @if($pendingReportsCount > 0)
                        <span class="font-mono text-[11px] font-semibold px-1.5 py-0.5 rounded-md bg-red-50 text-red-700 border border-red-200">
                            {{ $pendingReportsCount }}
                        </span>
                    @endif
                </a>

                <div class="pt-4">
                    <p class="px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#71717A]">Direktori</p>
                    <a href="{{ route('admin.places.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.places.*') ? 'bg-[#B84A27]/10 text-[#B84A27] border border-[#B84A27]/20' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                        <span class="flex items-center gap-2.5">
                            <i data-lucide="map-pin" class="w-4 h-4 shrink-0"></i>
                            <span>Kelola Tempat</span>
                        </span>
                    </a>
                    <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
                       class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B] transition-colors">
                        <span class="flex items-center gap-2.5">
                            <i data-lucide="external-link" class="w-4 h-4 shrink-0"></i>
                            <span>Lihat Situs</span>
                        </span>
                    </a>
                </div>
            </nav>

            <div class="p-3 border-t border-[#E4E4E7]">
                <div class="flex items-center gap-2.5 px-2 py-1.5">
                    <div class="w-8 h-8 rounded-full bg-[#09090B] text-white flex items-center justify-center font-semibold text-xs shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-[#09090B] truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                        <p class="text-[11px] text-[#71717A]">Administrator</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar" class="p-1.5 rounded-lg text-[#71717A] hover:text-red-600 hover:bg-red-50 transition-colors">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Desktop Collapsible Sidebar -->
        <aside
            :class="collapsed ? 'lg:w-[72px]' : 'lg:w-64'"
            class="hidden lg:flex lg:flex-col lg:fixed lg:inset-y-0 bg-white border-r border-[#E4E4E7] transition-[width] duration-200 z-30"
        >
            <!-- Brand & Collapse Toggle -->
            <div class="flex items-center h-16 px-4 border-b border-[#E4E4E7]" :class="collapsed ? 'justify-center' : 'justify-between'">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-lg bg-[#B84A27] flex items-center justify-center text-white font-bold text-sm shrink-0">
                        R
                    </div>
                    <div x-show="!collapsed" class="leading-tight truncate">
                        <span class="text-[#09090B] font-semibold text-sm tracking-tight block">RatingLy</span>
                        <span class="text-[11px] text-[#71717A] font-medium">Admin Console</span>
                    </div>
                </a>
                <button
                    x-show="!collapsed"
                    type="button"
                    @click="toggleCollapse()"
                    title="Ciutkan sidebar"
                    aria-label="Ciutkan sidebar"
                    class="p-1.5 rounded-lg text-[#71717A] hover:text-[#09090B] hover:bg-[#F4F4F5] transition-colors"
                >
                    <i data-lucide="panel-left-close" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <p x-show="!collapsed" class="px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#71717A]">
                    Moderasi
                </p>

                <a href="{{ route('admin.dashboard') }}"
                   :title="collapsed ? 'Dashboard' : ''"
                   :class="collapsed ? 'justify-center px-2' : 'justify-between px-3'"
                   class="flex items-center py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#B84A27]/10 text-[#B84A27] border border-[#B84A27]/20' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B] border border-transparent' }}">
                    <span class="flex items-center gap-2.5">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!collapsed" class="truncate">Dashboard</span>
                    </span>
                </a>

                <a href="{{ route('admin.moderation.index') }}"
                   :title="collapsed ? 'Validasi Struk' : ''"
                   :class="collapsed ? 'justify-center px-2 relative' : 'justify-between px-3'"
                   class="flex items-center py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.moderation.*') ? 'bg-[#B84A27]/10 text-[#B84A27] border border-[#B84A27]/20' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B] border border-transparent' }}">
                    <span class="flex items-center gap-2.5">
                        <i data-lucide="receipt-text" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!collapsed" class="truncate">Validasi Struk</span>
                    </span>
                    @if($pendingReviewsCount > 0)
                        <span x-show="!collapsed" class="font-mono text-[11px] font-semibold px-1.5 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200">
                            {{ $pendingReviewsCount }}
                        </span>
                        <span x-show="collapsed" class="w-2 h-2 rounded-full bg-amber-500 absolute top-1.5 right-1.5"></span>
                    @endif
                </a>

                <a href="{{ route('admin.reviews.index') }}"
                   :title="collapsed ? 'Semua Ulasan' : ''"
                   :class="collapsed ? 'justify-center px-2' : 'justify-between px-3'"
                   class="flex items-center py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.reviews.*') ? 'bg-[#B84A27]/10 text-[#B84A27] border border-[#B84A27]/20' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B] border border-transparent' }}">
                    <span class="flex items-center gap-2.5">
                        <i data-lucide="message-square-text" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!collapsed" class="truncate">Semua Ulasan</span>
                    </span>
                </a>

                <a href="{{ route('admin.reports.index') }}"
                   :title="collapsed ? 'Laporan Ulasan' : ''"
                   :class="collapsed ? 'justify-center px-2 relative' : 'justify-between px-3'"
                   class="flex items-center py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-[#B84A27]/10 text-[#B84A27] border border-[#B84A27]/20' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B] border border-transparent' }}">
                    <span class="flex items-center gap-2.5">
                        <i data-lucide="flag" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!collapsed" class="truncate">Laporan Ulasan</span>
                    </span>
                    @if($pendingReportsCount > 0)
                        <span x-show="!collapsed" class="font-mono text-[11px] font-semibold px-1.5 py-0.5 rounded-md bg-red-50 text-red-700 border border-red-200">
                            {{ $pendingReportsCount }}
                        </span>
                        <span x-show="collapsed" class="w-2 h-2 rounded-full bg-red-500 absolute top-1.5 right-1.5"></span>
                    @endif
                </a>

                <div class="pt-4">
                    <p x-show="!collapsed" class="px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#71717A]">
                        Direktori
                    </p>
                    <div x-show="collapsed" class="mx-2 mb-3 border-t border-[#E4E4E7]"></div>

                    <a href="{{ route('admin.places.index') }}"
                       :title="collapsed ? 'Kelola Tempat' : ''"
                       :class="collapsed ? 'justify-center px-2' : 'justify-between px-3'"
                       class="flex items-center py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.places.*') ? 'bg-[#B84A27]/10 text-[#B84A27] border border-[#B84A27]/20' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B] border border-transparent' }}">
                        <span class="flex items-center gap-2.5">
                            <i data-lucide="map-pin" class="w-4 h-4 shrink-0"></i>
                            <span x-show="!collapsed" class="truncate">Kelola Tempat</span>
                        </span>
                    </a>

                    <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
                       :title="collapsed ? 'Lihat Situs' : ''"
                       :class="collapsed ? 'justify-center px-2' : 'justify-between px-3'"
                       class="flex items-center py-2 rounded-lg text-sm font-medium text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B] border border-transparent transition-colors">
                        <span class="flex items-center gap-2.5">
                            <i data-lucide="external-link" class="w-4 h-4 shrink-0"></i>
                            <span x-show="!collapsed" class="truncate">Lihat Situs</span>
                        </span>
                    </a>
                </div>
            </nav>

            <!-- Expand Button when Collapsed -->
            <div x-show="collapsed" class="px-3 pb-2 flex justify-center">
                <button
                    type="button"
                    @click="toggleCollapse()"
                    title="Bentangkan sidebar"
                    aria-label="Bentangkan sidebar"
                    class="p-2 rounded-lg text-[#71717A] hover:text-[#09090B] hover:bg-[#F4F4F5] transition-colors"
                >
                    <i data-lucide="panel-left-open" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Admin Profile Footnote -->
            <div class="p-3 border-t border-[#E4E4E7]">
                <div class="flex items-center gap-2.5" :class="collapsed ? 'flex-col justify-center' : ''">
                    <div class="w-8 h-8 rounded-full bg-[#09090B] text-white flex items-center justify-center font-semibold text-xs shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div x-show="!collapsed" class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-[#09090B] truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                        <p class="text-[11px] text-[#71717A]">Administrator</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar" aria-label="Keluar" class="p-1.5 rounded-lg text-[#71717A] hover:text-red-600 hover:bg-red-50 transition-colors">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div
            :class="collapsed ? 'lg:pl-[72px]' : 'lg:pl-64'"
            class="flex-1 flex flex-col min-h-screen transition-[padding] duration-200 min-w-0"
        >
            <!-- Top Header -->
            <header class="h-16 bg-white/90 backdrop-blur-md border-b border-[#E4E4E7] sticky top-0 z-20 flex items-center justify-between px-4 sm:px-6 gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="mobileOpen = true"
                        aria-label="Buka menu"
                        class="lg:hidden p-2 rounded-lg border border-[#E4E4E7] text-[#52525B] hover:text-[#09090B] hover:bg-[#F4F4F5] transition-colors"
                    >
                        <i data-lucide="menu" class="w-4 h-4"></i>
                    </button>
                    <h1 class="text-base sm:text-lg font-semibold tracking-tight text-[#09090B] truncate">
                        @yield('page_title', 'Dashboard')
                    </h1>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <div class="hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[#FAFAFA] border border-[#E4E4E7] text-xs font-medium text-[#52525B]">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Verified</span>
                        <span class="font-mono font-semibold text-[#09090B]">1.5x</span>
                    </div>
                    <a href="{{ route('admin.moderation.index') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-[#B84A27] hover:bg-[#9E3E20] text-white transition-colors">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                        <span class="hidden sm:inline">Antrean Validasi</span>
                        <span class="sm:hidden">Validasi</span>
                    </a>
                </div>
            </header>

            <!-- Page Body -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                <!-- Flash Alerts -->
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <div class="text-sm font-medium">{{ session('success') }}</div>
                        </div>
                        <button type="button" @click="show = false" class="text-emerald-700/70 hover:text-emerald-900">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div x-data="{ show: true }" x-show="show" class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 shrink-0 mt-0.5"></i>
                            <div class="text-sm font-medium">{{ session('error') }}</div>
                        </div>
                        <button type="button" @click="show = false" class="text-red-700/70 hover:text-red-900">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div x-data="{ show: true }" x-show="show" class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600 shrink-0 mt-0.5"></i>
                            <div class="text-sm">
                                <p class="font-semibold">Validasi gagal:</p>
                                <ul class="list-disc list-inside mt-1 space-y-0.5 text-xs">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <button type="button" @click="show = false" class="text-red-700/70 hover:text-red-900">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif

                @if(session('info'))
                    <div x-data="{ show: true }" x-show="show" class="mb-6 p-4 rounded-xl bg-white border border-[#E4E4E7] text-[#09090B] flex items-start justify-between gap-3">
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="info" class="w-4 h-4 text-[#B84A27] shrink-0 mt-0.5"></i>
                            <div class="text-sm font-medium">{{ session('info') }}</div>
                        </div>
                        <button type="button" @click="show = false" class="text-[#71717A] hover:text-[#09090B]">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="py-4 px-6 border-t border-[#E4E4E7] bg-white text-center text-xs text-[#71717A]">
                RatingLy Modul 5 &bull; Panel Moderasi Admin &amp; Validasi Struk Pembayaran
            </footer>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
        document.addEventListener('alpine:initialized', function () {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
</body>
</html>

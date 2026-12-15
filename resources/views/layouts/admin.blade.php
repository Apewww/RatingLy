<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — RatingLy</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" sizes="any" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=2">

    <!-- Google Fonts: Geist & Geist Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Geist:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Sync sidebar collapse state BEFORE first paint (zero FOUC / jump) -->
    <script>
        if (localStorage.getItem('ratingly_admin_sidebar') === 'collapsed') {
            document.documentElement.setAttribute('data-sidebar', 'collapsed');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body
    class="min-h-screen bg-[#FAFAFA] text-[#09090B] antialiased selection:bg-[#B84A27]/15 selection:text-[#09090B]"
    x-data="{
        mobileOpen: false,
        collapsed: localStorage.getItem('ratingly_admin_sidebar') === 'collapsed',
        toggleCollapse() {
            document.documentElement.classList.add('sidebar-animate');
            this.collapsed = !this.collapsed;
            if (this.collapsed) {
                document.documentElement.setAttribute('data-sidebar', 'collapsed');
                localStorage.setItem('ratingly_admin_sidebar', 'collapsed');
            } else {
                document.documentElement.removeAttribute('data-sidebar');
                localStorage.setItem('ratingly_admin_sidebar', 'expanded');
            }
            this.$nextTick(() => window.refreshIcons && window.refreshIcons(document));
        }
    }"
    @keydown.escape.window="mobileOpen = false"
>
    @php
        $pendingReviewsCount = $sidebarPendingReviewsCount ?? 0;
        $pendingReportsCount = $sidebarPendingReportsCount ?? 0;
        $totalPlacesCount = $sidebarTotalPlacesCount ?? 0;
        $totalReviewsCount = $sidebarTotalReviewsCount ?? 0;
    @endphp

    <div class="min-h-screen flex bg-[#FAFAFA]">
        <!-- Desktop Collapsible Sidebar -->
        <aside class="admin-sidebar-desktop hidden lg:block shrink-0 border-r border-[#E4E4E7] sticky top-0 h-screen bg-white z-30">
            <x-admin.sidebar-nav
                :mobile="false"
                :pending-reviews-count="$pendingReviewsCount"
                :pending-reports-count="$pendingReportsCount"
                :total-places-count="$totalPlacesCount"
                :total-reviews-count="$totalReviewsCount"
            />
        </aside>

        <!-- Mobile Slide-Over Sidebar -->
        <div x-show="mobileOpen" x-cloak class="fixed inset-0 z-50 lg:hidden flex">
            <div
                x-show="mobileOpen"
                x-transition.opacity.duration.150ms
                @click="mobileOpen = false"
                class="fixed inset-0 bg-black/40"
            ></div>
            <aside
                x-show="mobileOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="relative z-10 w-64 max-w-[82vw] h-full border-r border-[#E4E4E7] bg-white"
            >
                <x-admin.sidebar-nav
                    :mobile="true"
                    :pending-reviews-count="$pendingReviewsCount"
                    :pending-reports-count="$pendingReportsCount"
                    :total-places-count="$totalPlacesCount"
                    :total-reviews-count="$totalReviewsCount"
                />
            </aside>
        </div>

        <!-- Main Workspace Column -->
        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Top Header -->
            <header class="sticky top-0 z-30 h-14 bg-white/95 backdrop-blur-xs border-b border-[#E4E4E7] px-4 sm:px-6 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <button
                        type="button"
                        @click="mobileOpen = true"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex items-center justify-center h-8 w-8 rounded-md bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] transition-colors cursor-pointer shrink-0"
                    >
                        <i data-lucide="menu" class="w-4 h-4"></i>
                    </button>

                    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs sm:text-sm min-w-0">
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline text-[#71717A] hover:text-[#09090B] transition-colors shrink-0">
                            Admin
                        </a>
                        <i data-lucide="chevron-right" class="hidden sm:inline w-3.5 h-3.5 text-[#D4D4D8] shrink-0"></i>
                        <h1 class="text-sm font-semibold text-[#09090B] truncate">
                            @yield('page_title', 'Overview')
                        </h1>
                    </nav>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <span class="hidden md:inline-flex items-center gap-1.5 h-8 px-2.5 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] font-mono-tabular text-[11px] text-[#52525B]">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#047857]"></i>
                        Struk 1.5&times;
                    </span>
                    <a
                        href="{{ route('admin.places.create') }}"
                        class="inline-flex items-center justify-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A] border border-[#18181B] transition-colors"
                    >
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span class="hidden sm:inline">Tambah Tempat</span>
                        <span class="sm:hidden">Tempat</span>
                    </a>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 p-4 sm:p-6 max-w-6xl w-full mx-auto space-y-6">
                @if($errors->any())
                    <div x-data="{ open: true }" x-show="open" class="p-3.5 rounded-lg bg-[#FEF2F2] border border-[#FECACA] text-[#DC2626] flex items-start justify-between gap-3">
                        <div class="flex items-start gap-2.5 text-xs">
                            <i data-lucide="triangle-alert" class="w-4 h-4 shrink-0 mt-0.5"></i>
                            <div>
                                <div class="font-semibold">Validasi gagal:</div>
                                <ul class="list-disc list-inside mt-1 space-y-0.5">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <button type="button" @click="open = false" class="text-[#DC2626]/70 hover:text-[#DC2626] cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Minimalist Editorial Footer -->
            <footer class="border-t border-[#E4E4E7] bg-white px-4 sm:px-6 py-3.5">
                <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 font-mono-tabular text-[11px] text-[#71717A]">
                    <span>&copy; {{ date('Y') }} RatingLy &middot; Panel Moderasi Admin</span>
                    <span>Bobot Verified 1.5&times; &middot; Reguler 1.0&times;</span>
                </div>
            </footer>
        </div>
    </div>

    <x-admin.toast />
    @stack('scripts')
</body>
</html>

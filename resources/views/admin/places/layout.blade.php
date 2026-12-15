<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kelola Tempat') — RatingLy Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Geist:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Geist', -apple-system, BlinkMacSystemFont, sans-serif; }
    </style>
    @stack('head')
</head>
<body class="min-h-full bg-[#FAFAFA] text-[#09090B] antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen lg:flex">
        <aside class="hidden h-screen w-64 shrink-0 border-r border-[#E4E4E7] bg-white lg:sticky lg:top-0 lg:flex lg:flex-col">
            <a href="{{ route('admin.places.index') }}" class="flex h-14 items-center justify-between border-b border-[#E4E4E7] px-4">
                <span class="flex items-center gap-2">
                    <svg viewBox="0 0 42 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="h-6 w-auto">
                        <path d="M 15.5 17.5 L 24.8 29.5 L 37.8 15.2" stroke="#09090B" stroke-width="4.4" stroke-linecap="butt" stroke-linejoin="miter" />
                        <path d="M 9.6 14.4 C 7.8 13.1 7 11.4 7 9.4 C 7 6.1 9.6 4.2 13.6 4.2 L 19 4.2 C 23.4 4.2 26.2 7 26.2 11 C 26.2 15 23.4 17.8 19 17.8 L 13.6 17.8 C 9.6 17.8 7 20.2 7 24.2 L 7 31.8" stroke="#09090B" stroke-width="4.4" stroke-linecap="butt" stroke-linejoin="round" />
                    </svg>
                    <span class="text-sm font-bold tracking-tight text-[#09090B]">RatingLy</span>
                </span>
                <span class="rounded border border-[#E4E4E7] bg-[#F4F4F5] px-1.5 py-0.5 font-mono-tabular text-[10px] text-[#52525B]">ADMIN</span>
            </a>

            <nav aria-label="Navigasi admin" class="flex-1 space-y-1 overflow-y-auto p-2.5">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex h-9 items-center gap-2.5 rounded-md px-2.5 text-[13px] transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#18181B] font-medium text-white' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                    <i data-lucide="layout-dashboard" class="h-4 w-4 shrink-0"></i>
                    Dashboard
                </a>
                <a href="{{ route('admin.moderation.index') }}"
                   class="flex h-9 items-center gap-2.5 rounded-md px-2.5 text-[13px] transition {{ request()->routeIs('admin.moderation.*') ? 'bg-[#18181B] font-medium text-white' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                    <i data-lucide="receipt-text" class="h-4 w-4 shrink-0"></i>
                    Validasi struk
                </a>
                <a href="{{ route('admin.reports.index') }}"
                   class="flex h-9 items-center gap-2.5 rounded-md px-2.5 text-[13px] transition {{ request()->routeIs('admin.reports.*') ? 'bg-[#18181B] font-medium text-white' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                    <i data-lucide="flag" class="h-4 w-4 shrink-0"></i>
                    Laporan ulasan
                </a>
                <a href="{{ route('admin.places.index') }}"
                   class="flex h-9 items-center gap-2.5 rounded-md px-2.5 text-[13px] transition {{ request()->routeIs('admin.places.*') ? 'bg-[#18181B] font-medium text-white' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                    <i data-lucide="store" class="h-4 w-4 shrink-0"></i>
                    Master tempat
                </a>
            </nav>

            <div class="flex items-center gap-2.5 border-t border-[#E4E4E7] p-3">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#E4E4E7] bg-[#F4F4F5] font-mono-tabular text-xs font-semibold text-[#09090B]">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-xs font-semibold text-[#09090B]">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <span class="block text-[11px] text-[#71717A]">Administrator</span>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar" aria-label="Keluar"
                            class="rounded p-1.5 text-[#71717A] transition hover:bg-[#FEF2F2] hover:text-[#DC2626]">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                    </button>
                </form>
            </div>
        </aside>

        <div x-show="sidebarOpen"
             x-transition.opacity
             style="display: none;"
             @keydown.escape.window="sidebarOpen = false"
             @click.self="sidebarOpen = false"
             class="fixed inset-0 z-50 bg-black/40 lg:hidden">
            <aside class="flex h-full w-64 max-w-[82vw] flex-col border-r border-[#E4E4E7] bg-white shadow-xl" @click.stop>
                <div class="flex h-14 items-center justify-between border-b border-[#E4E4E7] px-4">
                    <a href="{{ route('admin.places.index') }}" class="flex items-center gap-2 text-sm font-bold text-[#09090B]">
                        RatingLy <span class="font-mono-tabular text-[10px] font-normal text-[#71717A]">ADMIN</span>
                    </a>
                    <button type="button" @click="sidebarOpen = false" aria-label="Tutup menu"
                            class="rounded p-1.5 text-[#71717A] hover:bg-[#F4F4F5]">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>
                <nav aria-label="Navigasi admin mobile" class="flex-1 space-y-1 p-2.5">
                    <a href="{{ route('admin.dashboard') }}" class="flex h-10 items-center gap-2.5 rounded-md px-2.5 text-sm text-[#52525B] hover:bg-[#F4F4F5]">
                        <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.moderation.index') }}" class="flex h-10 items-center gap-2.5 rounded-md px-2.5 text-sm text-[#52525B] hover:bg-[#F4F4F5]">
                        <i data-lucide="receipt-text" class="h-4 w-4"></i>
                        Validasi struk
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="flex h-10 items-center gap-2.5 rounded-md px-2.5 text-sm text-[#52525B] hover:bg-[#F4F4F5]">
                        <i data-lucide="flag" class="h-4 w-4"></i>
                        Laporan ulasan
                    </a>
                    <a href="{{ route('admin.places.index') }}" class="flex h-10 items-center gap-2.5 rounded-md bg-[#18181B] px-2.5 text-sm font-medium text-white">
                        <i data-lucide="store" class="h-4 w-4"></i>
                        Master tempat
                    </a>
                </nav>
                <div class="border-t border-[#E4E4E7] p-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex h-10 w-full items-center gap-2 rounded-md px-2.5 text-sm text-[#DC2626] hover:bg-[#FEF2F2]">
                            <i data-lucide="log-out" class="h-4 w-4"></i>
                            Keluar
                        </button>
                    </form>
                </div>
            </aside>
        </div>

        <div class="flex min-h-screen min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-14 items-center justify-between gap-3 border-b border-[#E4E4E7] bg-white px-4 sm:px-6">
                <div class="flex min-w-0 items-center gap-2.5">
                    <button type="button" @click="sidebarOpen = true" aria-label="Buka menu admin"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-[#E4E4E7] text-[#52525B] hover:bg-[#F4F4F5] lg:hidden">
                        <i data-lucide="menu" class="h-4 w-4"></i>
                    </button>
                    <h1 class="truncate text-sm font-semibold text-[#09090B]">@yield('page_title', 'Kelola Tempat')</h1>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <span class="hidden items-center gap-1.5 rounded-md border border-[#E4E4E7] bg-[#FAFAFA] px-2.5 py-1.5 text-[11px] text-[#52525B] sm:inline-flex">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Sistem aktif
                    </span>
                    @if(request()->routeIs('admin.places.index'))
                        <a href="{{ route('admin.places.create') }}"
                           class="inline-flex h-8 items-center gap-1.5 rounded-md bg-[#18181B] px-3 text-xs font-medium text-white transition hover:bg-[#27272A]">
                            <i data-lucide="store" class="h-3.5 w-3.5"></i>
                            Tambah tempat
                        </a>
                    @endif
                </div>
            </header>

            <main class="mx-auto w-full max-w-6xl flex-1 space-y-5 p-4 sm:p-6">
                @if(session('success'))
                    <div role="status" class="flex items-start gap-2.5 rounded-lg border border-[#A7F3D0] bg-[#ECFDF5] px-4 py-3 text-sm text-[#047857]">
                        <i data-lucide="circle-check" class="mt-0.5 h-4 w-4 shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div role="alert" class="flex items-start gap-2.5 rounded-lg border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-sm text-[#DC2626]">
                        <i data-lucide="circle-alert" class="mt-0.5 h-4 w-4 shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-[#E4E4E7] bg-white px-4 py-3 text-center font-mono-tabular text-[10px] text-[#71717A]">
                RatingLy · Pengelolaan tempat · Bandung &amp; Cimahi
            </footer>
        </div>
    </div>
</body>
</html>

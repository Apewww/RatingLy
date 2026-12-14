@props([
    'mobile' => false,
    'pendingReviewsCount' => 0,
    'pendingReportsCount' => 0,
    'totalPlacesCount' => 0,
    'totalReviewsCount' => 0,
])

@php
    $navItems = [
        [
            'route' => 'admin.dashboard',
            'active' => request()->routeIs('admin.dashboard'),
            'label' => 'Overview',
            'icon' => 'layout-dashboard',
            'badge' => null,
            'urgent' => false,
        ],
        [
            'route' => 'admin.moderation.index',
            'active' => request()->routeIs('admin.moderation.*'),
            'label' => 'Validasi Struk',
            'icon' => 'receipt-text',
            'badge' => $pendingReviewsCount,
            'urgent' => $pendingReviewsCount > 0,
        ],
        [
            'route' => 'admin.reports.index',
            'active' => request()->routeIs('admin.reports.*'),
            'label' => 'Laporan Ulasan',
            'icon' => 'flag',
            'badge' => $pendingReportsCount,
            'urgent' => $pendingReportsCount > 0,
        ],
        [
            'route' => 'admin.places.index',
            'active' => request()->routeIs('admin.places.*'),
            'label' => 'Master Tempat',
            'icon' => 'store',
            'badge' => $totalPlacesCount,
            'urgent' => false,
        ],
        [
            'route' => 'admin.reviews.index',
            'active' => request()->routeIs('admin.reviews.*'),
            'label' => 'Semua Ulasan',
            'icon' => 'message-square-text',
            'badge' => $totalReviewsCount,
            'urgent' => false,
        ],
    ];
@endphp

<div class="flex flex-col h-full bg-white">
    <!-- Brand Bar (h-14 matching top header) -->
    <div
        @if(! $mobile)
            :class="collapsed ? 'justify-center' : 'justify-between'"
            class="h-14 border-b border-[#E4E4E7] px-3.5 flex items-center shrink-0"
        @else
            class="h-14 border-b border-[#E4E4E7] px-3.5 flex items-center justify-between shrink-0"
        @endif
    >
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 min-w-0">
            @if($mobile)
                <x-admin.logo size="sm" />
                <span class="font-mono-tabular text-[10px] px-1.5 py-0.5 rounded bg-[#F4F4F5] border border-[#E4E4E7] text-[#52525B]">
                    ADMIN
                </span>
            @else
                <span x-show="!collapsed" class="inline-flex items-center gap-2">
                    <x-admin.logo size="sm" />
                    <span class="font-mono-tabular text-[10px] px-1.5 py-0.5 rounded bg-[#F4F4F5] border border-[#E4E4E7] text-[#52525B]">
                        ADMIN
                    </span>
                </span>
                <span x-show="collapsed" x-cloak>
                    <x-admin.logo size="sm" :compact="true" />
                </span>
            @endif
        </a>

        @if($mobile)
            <button
                type="button"
                @click="mobileOpen = false"
                aria-label="Tutup menu"
                class="p-1 rounded-md text-[#71717A] hover:bg-[#F4F4F5] hover:text-[#09090B] cursor-pointer"
            >
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        @else
            <button
                x-show="!collapsed"
                type="button"
                @click="toggleCollapse()"
                title="Ciutkan Sidebar"
                aria-label="Ciutkan Sidebar"
                class="p-1 rounded-md text-[#71717A] hover:bg-[#F4F4F5] hover:text-[#09090B] cursor-pointer"
            >
                <i data-lucide="panel-left-close" class="w-4 h-4"></i>
            </button>
        @endif
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 p-2.5 space-y-1 overflow-y-auto">
        @if(! $mobile)
            <button
                x-show="collapsed"
                x-cloak
                type="button"
                @click="toggleCollapse()"
                title="Perluas Sidebar"
                aria-label="Perluas Sidebar"
                class="w-full h-9 mb-2 rounded-md flex items-center justify-center text-[#71717A] hover:bg-[#F4F4F5] hover:text-[#09090B] cursor-pointer"
            >
                <i data-lucide="panel-left-open" class="w-4 h-4"></i>
            </button>
        @endif

        @foreach($navItems as $item)
            <a
                href="{{ route($item['route']) }}"
                @if(! $mobile)
                    :title="collapsed ? '{{ $item['label'] }}' : ''"
                    :class="collapsed ? 'justify-center px-2 relative' : 'justify-between px-2.5'"
                @endif
                class="w-full h-9 rounded-md flex items-center {{ $mobile ? 'justify-between px-2.5' : '' }} text-[13px] transition-colors {{ $item['active'] ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}"
            >
                <span class="flex items-center gap-2.5 min-w-0">
                    <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0"></i>
                    <span @if(! $mobile) x-show="!collapsed" @endif class="truncate">{{ $item['label'] }}</span>
                </span>

                @if(is_int($item['badge']))
                    <span
                        @if(! $mobile) x-show="!collapsed" @endif
                        class="font-mono-tabular text-[10px] px-1.5 py-0.5 rounded leading-none {{ $item['active'] ? 'bg-white/20 text-white' : ($item['urgent'] ? 'bg-[#B84A27] text-white' : 'bg-[#F4F4F5] text-[#52525B]') }}"
                    >
                        {{ $item['badge'] }}
                    </span>

                    @if(! $mobile && $item['urgent'])
                        <span
                            x-show="collapsed"
                            x-cloak
                            class="w-2 h-2 rounded-full bg-[#B84A27] absolute top-1.5 right-1.5"
                        ></span>
                    @endif
                @endif
            </a>
        @endforeach
    </nav>

    <!-- Admin User & Back to Public Site Footer -->
    <div class="p-3 border-t border-[#E4E4E7] bg-[#FAFAFA] space-y-2.5 shrink-0">
        <div
            @if(! $mobile) x-show="!collapsed" @endif
            class="flex items-center justify-between gap-2 px-1"
        >
            <div class="min-w-0">
                <div class="text-xs font-semibold text-[#09090B] truncate">{{ auth()->user()->name ?? 'Admin Moderasi' }}</div>
                <div class="text-[11px] text-[#71717A] truncate">{{ auth()->user()->email ?? 'admin@ratingly.id' }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                @csrf
                <button
                    type="submit"
                    title="Keluar"
                    aria-label="Keluar"
                    class="h-7 w-7 rounded-md inline-flex items-center justify-center text-[#71717A] hover:bg-[#FEF2F2] hover:text-[#DC2626] transition-colors cursor-pointer"
                >
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                </button>
            </form>
        </div>

        @if(! $mobile)
            <form x-show="collapsed" x-cloak method="POST" action="{{ route('logout') }}" class="flex justify-center">
                @csrf
                <button
                    type="submit"
                    title="Keluar"
                    aria-label="Keluar"
                    class="h-8 w-8 rounded-md inline-flex items-center justify-center text-[#71717A] hover:bg-[#FEF2F2] hover:text-[#DC2626] transition-colors cursor-pointer"
                >
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                </button>
            </form>
        @endif

        <a
            href="{{ url('/') }}"
            title="Kembali ke Situs Publik"
            class="inline-flex items-center justify-center gap-1.5 w-full h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] transition-colors"
        >
            <i data-lucide="arrow-left" class="w-3.5 h-3.5 shrink-0"></i>
            <span @if(! $mobile) x-show="!collapsed" @endif class="truncate">Kembali ke Situs Publik</span>
        </a>
    </div>
</div>

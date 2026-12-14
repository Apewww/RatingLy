@extends('layouts.admin')

@section('title', 'Overview Moderasi')
@section('page_title', 'Ringkasan & Dashboard Moderasi')

@section('content')
<div class="space-y-6">
    <!-- KPI Grid (matching ratingly-web overview KPI cards) -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3.5">
        <x-admin.stat-card
            label="Validasi Pending"
            :value="$stats['pending_reviews']"
            subtitle="Menunggu audit struk"
            :href="route('admin.moderation.index', ['status' => 'pending'])"
            :urgent="$stats['pending_reviews'] > 0"
            icon="receipt-text"
        />

        <x-admin.stat-card
            label="Laporan Aktif"
            :value="$stats['active_reports']"
            subtitle="Tiket pelanggaran"
            :href="route('admin.reports.index', ['status' => 'pending'])"
            :urgent="$stats['active_reports'] > 0"
            icon="flag"
        />

        <x-admin.stat-card
            label="Tempat Kuliner"
            :value="$stats['total_places']"
            subtitle="Bandung & Cimahi"
            :href="route('admin.places.index')"
            icon="store"
        />

        <x-admin.stat-card
            label="Ulasan Verified"
            :value="$stats['verified_reviews']"
            subtitle="Bobot 1.5x dalam agregat"
            :href="route('admin.reviews.index', ['status' => 'verified'])"
            icon="shield-check"
        />

        <x-admin.stat-card
            label="Ulasan Unverified"
            :value="$stats['unverified_reviews']"
            subtitle="Bobot 1.0x reguler"
            :href="route('admin.reviews.index', ['status' => 'unverified'])"
            icon="message-square-text"
        />

        <x-admin.stat-card
            label="Disembunyikan"
            :value="$stats['hidden_reviews'] ?? 0"
            subtitle="Takedown (bisa pulih)"
            :href="route('admin.reviews.index', ['status' => 'hidden'])"
            icon="eye-off"
        />
    </div>

    <!-- Two-Column Queues (matching ratingly-web overview 2-column grid) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Antrean Validasi Struk Terbaru -->
        <section class="bg-white border border-[#E4E4E7] rounded-lg overflow-hidden flex flex-col">
            <div class="px-4 py-3 border-b border-[#E4E4E7] flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <i data-lucide="receipt-text" class="w-4 h-4 text-[#71717A]"></i>
                    <h2 class="text-xs font-semibold text-[#09090B]">Antrean Validasi Struk Terbaru</h2>
                </div>
                <a href="{{ route('admin.moderation.index', ['status' => 'pending']) }}" class="text-xs font-medium text-[#B84A27] hover:underline">
                    Buka Semua
                </a>
            </div>

            <div class="divide-y divide-[#E4E4E7] flex-1">
                @forelse($stats['recent_pending'] as $review)
                    <div class="p-3.5 flex items-center justify-between gap-3 hover:bg-[#FAFAFA] transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($review->receipt)
                                <img src="{{ $review->receipt->url }}" alt="Struk" class="w-9 h-9 rounded-md object-cover border border-[#E4E4E7] bg-[#F4F4F5] shrink-0">
                            @else
                                <div class="w-9 h-9 rounded-md border border-[#E4E4E7] bg-[#F4F4F5] flex items-center justify-center text-[#71717A] shrink-0">
                                    <i data-lucide="receipt-text" class="w-4 h-4"></i>
                                </div>
                            @endif

                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <x-admin.badge variant="pending">Pending</x-admin.badge>
                                    <span class="text-xs font-medium text-[#09090B] truncate">{{ $review->place->name }}</span>
                                </div>
                                <div class="text-[11px] text-[#71717A] mt-0.5 flex items-center gap-1.5">
                                    <span class="truncate">{{ $review->user->name }}</span>
                                    <span>·</span>
                                    <span class="font-mono-tabular text-[#09090B] font-medium inline-flex items-center gap-0.5">
                                        <i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706]"></i>
                                        {{ number_format($review->overall_rating, 1) }}
                                    </span>
                                    <span class="hidden sm:inline">· {{ $review->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>

                        <a
                            href="{{ route('admin.moderation.show', $review) }}"
                            class="inline-flex items-center justify-center h-7 px-2.5 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] transition-colors shrink-0"
                        >
                            Periksa
                        </a>
                    </div>
                @empty
                    <x-admin.empty-state
                        icon="circle-check"
                        tone="verified"
                        title="Antrean Validasi Struk Kosong"
                        description="Semua bukti transaksi pengguna sudah selesai diaudit."
                    />
                @endforelse
            </div>
        </section>

        <!-- Laporan Pelanggaran Terbaru -->
        <section class="bg-white border border-[#E4E4E7] rounded-lg overflow-hidden flex flex-col">
            <div class="px-4 py-3 border-b border-[#E4E4E7] flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <i data-lucide="flag" class="w-4 h-4 text-[#71717A]"></i>
                    <h2 class="text-xs font-semibold text-[#09090B]">Laporan Pelanggaran Terbaru</h2>
                </div>
                <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}" class="text-xs font-medium text-[#B84A27] hover:underline">
                    Buka Semua
                </a>
            </div>

            <div class="divide-y divide-[#E4E4E7] flex-1">
                @forelse($stats['recent_reports'] as $report)
                    <div class="p-3.5 flex items-center justify-between gap-3 hover:bg-[#FAFAFA] transition-colors">
                        <div class="min-w-0 space-y-1">
                            <div class="flex items-center gap-1.5">
                                <x-admin.badge variant="destructive">Laporan</x-admin.badge>
                                <span class="text-xs font-medium text-[#09090B] truncate">{{ $report->reason }}</span>
                            </div>
                            <div class="text-[11px] text-[#71717A] truncate">
                                Pelapor: <span class="text-[#52525B] font-medium">{{ $report->reporter->name ?? 'User' }}</span>
                                · {{ $report->review->place->name ?? 'Tempat' }}
                            </div>
                        </div>

                        <a
                            href="{{ route('admin.reports.index', ['status' => 'pending']) }}"
                            class="inline-flex items-center justify-center h-7 px-2.5 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] transition-colors shrink-0"
                        >
                            Tinjau
                        </a>
                    </div>
                @empty
                    <x-admin.empty-state
                        icon="circle-check"
                        tone="verified"
                        title="Tidak Ada Laporan Terbuka"
                        description="Seluruh tiket laporan komunitas telah ditangani."
                    />
                @endforelse
            </div>
        </section>
    </div>

    <!-- High-Contrast Dark Trust Architecture Banner (matching ratingly-web Band 4) -->
    <section class="bg-[#09090B] text-white border border-[#27272A] rounded-lg p-5 sm:p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
        <div class="space-y-2 max-w-2xl">
            <div class="flex flex-wrap items-center gap-2">
                <span class="font-mono-tabular text-[10px] uppercase tracking-wider px-2 py-0.5 rounded bg-[#18181B] border border-[#27272A] text-[#E4E4E7]">
                    Transparansi Skor · PRD §5.4
                </span>
                <span class="font-mono-tabular text-[11px] text-[#A1A1AA]">RatingCalculationService</span>
            </div>
            <h3 class="text-base font-semibold tracking-tight text-white">
                Rumus Agregat Rating: Verified Review Bernilai 1.5x Lebih Tinggi
            </h3>
            <p class="text-xs text-[#A1A1AA] leading-relaxed">
                Setiap keputusan Approve, Reject, Take Down, maupun Pulihkan otomatis memicu penghitungan ulang:
                <code class="text-[#FAFAFA] bg-[#18181B] border border-[#27272A] px-1.5 py-0.5 rounded">avg_rating = Σ(overall_rating × bobot) / Σ(bobot)</code>
                — bobot <span class="font-mono-tabular text-[#34D399]">1.5x</span> (Verified), <span class="font-mono-tabular text-white">1.0x</span> (Unverified), dan ulasan Pending tidak dihitung.
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a
                href="{{ route('admin.reviews.index') }}"
                class="inline-flex items-center justify-center gap-1.5 h-9 px-3.5 rounded-md text-xs font-medium bg-transparent text-[#E4E4E7] border border-[#27272A] hover:bg-[#18181B] transition-colors"
            >
                Semua Ulasan
            </a>
            <a
                href="{{ route('admin.moderation.index') }}"
                class="inline-flex items-center justify-center gap-1.5 h-9 px-4 rounded-md text-xs font-medium bg-white text-[#09090B] hover:bg-[#E4E4E7] transition-colors"
            >
                <span>Buka Antrean</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </section>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Overview')
@section('page_title', 'Ringkasan & Dashboard Moderasi')

@section('content')
<div class="space-y-6">
    <!-- 4 KPI Cards (1:1 ratingly-web Overview layout) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-admin.stat-card
            label="Validasi Pending"
            :value="$stats['pending_reviews']"
            subtitle="Struk menunggu audit"
            :href="route('admin.moderation.index', ['status' => 'pending'])"
            :urgent="$stats['pending_reviews'] > 0"
        />

        <x-admin.stat-card
            label="Laporan Terbuka"
            :value="$stats['active_reports']"
            subtitle="Tiket laporan aktif"
            :href="route('admin.reports.index', ['status' => 'pending'])"
            :urgent="$stats['active_reports'] > 0"
        />

        <x-admin.stat-card
            label="Tempat Kuliner"
            :value="$stats['total_places']"
            subtitle="Direktori seluruh Indonesia"
            :href="route('admin.places.index')"
        />

        <x-admin.stat-card
            label="Ulasan Verified"
            :value="$stats['verified_reviews']"
            subtitle="Bobot 1.5x dalam agregat"
            :href="route('admin.reviews.index', ['status' => 'verified'])"
        />
    </div>

    <!-- 2-Column Overview Grid (1:1 ratingly-web) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Left: Antrean Moderasi Cepat (Struk Pending + Laporan Terbuka) -->
        <section class="bg-white border border-[#E4E4E7] rounded-lg overflow-hidden">
            <div class="px-4 py-3 border-b border-[#E4E4E7] flex items-center justify-between">
                <span class="text-xs font-semibold text-[#09090B]">Antrean Moderasi Cepat</span>
                <a href="{{ route('admin.moderation.index', ['status' => 'pending']) }}" class="text-xs text-[#B84A27] hover:underline">
                    Buka Semua
                </a>
            </div>

            <div class="divide-y divide-[#E4E4E7]">
                @if($stats['recent_pending']->isEmpty() && $stats['recent_reports']->isEmpty())
                    <div class="p-6 text-center text-xs text-[#71717A]">
                        Semua antrean sudah selesai ditangani.
                    </div>
                @else
                    @foreach($stats['recent_pending'] as $review)
                        <div class="p-3.5 flex items-center justify-between gap-2 hover:bg-[#FAFAFA] transition-colors">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <x-admin.badge variant="pending">Struk</x-admin.badge>
                                    <span class="text-xs font-medium text-[#09090B] truncate">{{ $review->place->name }}</span>
                                </div>
                                <div class="text-[11px] text-[#71717A] mt-0.5 truncate">
                                    {{ $review->user->name }} ·
                                    <span class="font-mono-tabular text-[#09090B] inline-flex items-center gap-0.5"><i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706]"></i> {{ number_format($review->overall_rating, 1) }}</span>
                                    · {{ $review->created_at->diffForHumans() }}
                                </div>
                            </div>
                            <a
                                href="{{ route('admin.moderation.index', ['status' => 'pending', 'selected' => $review->id]) }}"
                                class="inline-flex items-center justify-center h-7 px-2.5 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] transition-colors shrink-0"
                            >
                                Periksa
                            </a>
                        </div>
                    @endforeach

                    @foreach($stats['recent_reports'] as $report)
                        <div class="p-3.5 flex items-center justify-between gap-2 hover:bg-[#FAFAFA] transition-colors">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <x-admin.badge variant="destructive">Laporan</x-admin.badge>
                                    <span class="text-xs font-medium text-[#09090B] truncate">{{ $report->reason }}</span>
                                </div>
                                <div class="text-[11px] text-[#71717A] mt-0.5 truncate">
                                    Pelapor: {{ $report->reporter->name ?? 'User' }} · {{ $report->review->place->name ?? 'Tempat' }}
                                </div>
                            </div>
                            <a
                                href="{{ route('admin.reports.index', ['status' => 'pending']) }}"
                                class="inline-flex items-center justify-center h-7 px-2.5 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] transition-colors shrink-0"
                            >
                                Tinjau
                            </a>
                        </div>
                    @endforeach
                @endif
            </div>
        </section>

        <!-- Right: Tempat Skor Terbobot Tertinggi (1:1 ratingly-web) -->
        <section class="bg-white border border-[#E4E4E7] rounded-lg overflow-hidden">
            <div class="px-4 py-3 border-b border-[#E4E4E7] flex items-center justify-between">
                <span class="text-xs font-semibold text-[#09090B]">Tempat Skor Terbobot Tertinggi</span>
                <span class="font-mono-tabular text-[10px] text-[#71717A]">Bobot 1.5x Verified</span>
            </div>

            <div class="divide-y divide-[#E4E4E7]">
                @forelse($stats['top_places'] as $place)
                    @php
                        $verifiedPct = $place->total_reviews > 0
                            ? (int) round(($place->verified_reviews_count / $place->total_reviews) * 100)
                            : 0;
                    @endphp
                    <div class="px-4 py-3 flex items-center justify-between gap-3 text-xs hover:bg-[#FAFAFA] transition-colors">
                        <div class="min-w-0">
                            <a
                                href="{{ route('places.show', $place) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="font-medium text-[#09090B] hover:text-[#B84A27] truncate block transition-colors"
                            >
                                {{ $place->name }}
                            </a>
                            <span class="text-[11px] text-[#71717A]">
                                {{ $place->city }} · {{ $verifiedPct }}% Verified ({{ $place->total_reviews }} ulasan)
                            </span>
                        </div>
                        <span class="font-mono-tabular font-semibold px-2 py-0.5 rounded bg-[#F4F4F5] text-[#09090B] shrink-0">
                            {{ number_format($place->avg_rating, 2) }}
                        </span>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-[#71717A]">
                        Belum ada data tempat kuliner.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <!-- Compact Trust & Weighting Strip -->
    <section class="bg-white border border-[#E4E4E7] rounded-lg px-4 py-3.5 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex items-start sm:items-center gap-2.5 min-w-0">
            <i data-lucide="shield-check" class="w-4 h-4 text-[#047857] shrink-0 mt-0.5 sm:mt-0"></i>
            <div class="text-xs text-[#52525B] leading-relaxed">
                <strong class="text-[#09090B]">Verified Review Bernilai 1.5x Lebih Tinggi</strong> —
                Rumus <code class="font-mono-tabular text-[11px] px-1.5 py-0.5 rounded bg-[#FAFAFA] border border-[#E4E4E7] text-[#09090B]">Σ(skor × bobot) / Σ(bobot)</code>
                (Verified 1.5x · Unverified 1.0x · Pending tidak dihitung).
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0 text-[11px] font-mono-tabular text-[#71717A]">
            <a href="{{ route('admin.reviews.index', ['status' => 'hidden']) }}" class="px-2 py-1 rounded bg-[#FAFAFA] border border-[#E4E4E7] hover:border-[#18181B] text-[#52525B] hover:text-[#09090B] transition-colors">
                Disembunyikan: {{ $stats['hidden_reviews'] ?? 0 }}
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="text-[#B84A27] font-sans font-medium text-xs hover:underline">
                Semua Ulasan →
            </a>
        </div>
    </section>
</div>
@endsection

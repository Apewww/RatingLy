@extends('layouts.admin')

@section('title', 'Dashboard Moderasi')
@section('page_title', 'Ringkasan & Dashboard Moderasi')

@section('content')
<div class="space-y-6">
    <!-- Editorial Intro Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <p class="text-xs font-mono uppercase tracking-wider text-[#B84A27] font-semibold">Ikhtisar Moderasi</p>
            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#09090B] mt-0.5">
                Kontrol Kualitas &amp; Validasi Ulasan
            </h2>
            <p class="text-sm text-[#71717A] mt-1">
                Pantau antrean verifikasi bukti struk, laporan komunitas, dan status publikasi ulasan secara terpusat.
            </p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('admin.reviews.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-medium bg-white hover:bg-[#F4F4F5] text-[#09090B] border border-[#E4E4E7] transition-colors">
                <i data-lucide="message-square-text" class="w-3.5 h-3.5 text-[#71717A]"></i>
                Semua Ulasan
            </a>
            <a href="{{ route('admin.moderation.index', ['status' => 'pending']) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-medium bg-[#B84A27] hover:bg-[#9E3E20] text-white transition-colors">
                <i data-lucide="receipt-text" class="w-3.5 h-3.5"></i>
                Periksa Antrean
            </a>
        </div>
    </div>

    <!-- 6 Minimalist Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <!-- 1. Total Tempat -->
        <a href="{{ route('admin.places.index') }}" class="group bg-white p-4 rounded-xl border border-[#E4E4E7] hover:border-[#09090B]/30 transition-colors flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#71717A]">Tempat Kuliner</span>
                <span class="w-8 h-8 rounded-lg bg-[#F4F4F5] text-[#09090B] flex items-center justify-center">
                    <i data-lucide="map-pin" class="w-4 h-4"></i>
                </span>
            </div>
            <div class="mt-4">
                <div class="font-mono text-2xl font-semibold text-[#09090B]">{{ $stats['total_places'] }}</div>
                <p class="text-xs text-[#71717A] mt-1">Cimahi &amp; Bandung</p>
            </div>
        </a>

        <!-- 2. Pending Reviews -->
        <a href="{{ route('admin.moderation.index', ['status' => 'pending']) }}" class="group bg-white p-4 rounded-xl border border-[#E4E4E7] hover:border-amber-400 transition-colors flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-amber-700">Validasi Pending</span>
                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 border border-amber-200/70 flex items-center justify-center">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                </span>
            </div>
            <div class="mt-4">
                <div class="font-mono text-2xl font-semibold text-[#09090B]">{{ $stats['pending_reviews'] }}</div>
                <p class="text-xs text-amber-700 font-medium mt-1 flex items-center gap-1">
                    <span>Menunggu struk</span>
                    <i data-lucide="arrow-right" class="w-3 h-3 group-hover:translate-x-0.5 transition-transform"></i>
                </p>
            </div>
        </a>

        <!-- 3. Active Reports -->
        <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}" class="group bg-white p-4 rounded-xl border border-[#E4E4E7] hover:border-red-300 transition-colors flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-red-700">Laporan Aktif</span>
                <span class="w-8 h-8 rounded-lg bg-red-50 text-red-700 border border-red-200/70 flex items-center justify-center">
                    <i data-lucide="flag" class="w-4 h-4"></i>
                </span>
            </div>
            <div class="mt-4">
                <div class="font-mono text-2xl font-semibold text-[#09090B]">{{ $stats['active_reports'] }}</div>
                <p class="text-xs text-red-700 font-medium mt-1 flex items-center gap-1">
                    <span>Perlu tinjauan</span>
                    <i data-lucide="arrow-right" class="w-3 h-3 group-hover:translate-x-0.5 transition-transform"></i>
                </p>
            </div>
        </a>

        <!-- 4. Verified Reviews -->
        <a href="{{ route('admin.reviews.index', ['status' => 'verified']) }}" class="group bg-white p-4 rounded-xl border border-[#E4E4E7] hover:border-emerald-300 transition-colors flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-emerald-700">Ulasan Verified</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/70 flex items-center justify-center">
                    <i data-lucide="badge-check" class="w-4 h-4"></i>
                </span>
            </div>
            <div class="mt-4">
                <div class="font-mono text-2xl font-semibold text-[#09090B]">{{ $stats['verified_reviews'] }}</div>
                <p class="text-xs text-emerald-700 font-medium mt-1">Bobot 1.5x dalam agregat</p>
            </div>
        </a>

        <!-- 5. Unverified Reviews -->
        <a href="{{ route('admin.reviews.index', ['status' => 'unverified']) }}" class="group bg-white p-4 rounded-xl border border-[#E4E4E7] hover:border-[#09090B]/30 transition-colors flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#71717A]">Unverified</span>
                <span class="w-8 h-8 rounded-lg bg-[#F4F4F5] text-[#52525B] flex items-center justify-center">
                    <i data-lucide="message-square" class="w-4 h-4"></i>
                </span>
            </div>
            <div class="mt-4">
                <div class="font-mono text-2xl font-semibold text-[#09090B]">{{ $stats['unverified_reviews'] }}</div>
                <p class="text-xs text-[#71717A] mt-1">Bobot 1.0x standar</p>
            </div>
        </a>

        <!-- 6. Hidden / Takedown Reviews -->
        <a href="{{ route('admin.reviews.index', ['status' => 'hidden']) }}" class="group bg-white p-4 rounded-xl border border-[#E4E4E7] hover:border-red-300 transition-colors flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#71717A]">Disembunyikan</span>
                <span class="w-8 h-8 rounded-lg bg-[#F4F4F5] text-[#52525B] flex items-center justify-center">
                    <i data-lucide="eye-off" class="w-4 h-4"></i>
                </span>
            </div>
            <div class="mt-4">
                <div class="font-mono text-2xl font-semibold text-[#09090B]">{{ $stats['hidden_reviews'] ?? 0 }}</div>
                <p class="text-xs text-[#71717A] mt-1">Dapat dipulihkan</p>
            </div>
        </a>
    </div>

    <!-- Rating Weighting Algorithm Explainer Card -->
    <div class="p-6 bg-[#09090B] rounded-xl border border-[#27272A] text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
        <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-mono font-medium bg-[#B84A27]/20 text-[#F3B099] border border-[#B84A27]/40">
                    <i data-lucide="scale" class="w-3 h-3"></i>
                    Algoritma Pembobotan Struk
                </span>
                <span class="text-xs text-[#A1A1AA]">PRD &sect;5.4 &bull; RatingCalculationService</span>
            </div>
            <h3 class="text-base font-semibold tracking-tight text-white">
                Rumus Agregat Rating: Verified Review Bernilai 1.5x Lebih Tinggi
            </h3>
            <p class="text-xs text-[#A1A1AA] max-w-2xl leading-relaxed">
                Skor rata-rata tempat diperbarui otomatis oleh <code class="text-[#FAFAFA] bg-white/10 px-1.5 py-0.5 rounded">RatingCalculationService</code> setiap kali ulasan disetujui, ditolak, di-takedown, atau dipulihkan:
                <span class="font-mono text-[#FAFAFA] font-medium">avg_rating = &sum;(overall_rating &times; bobot) / &sum;(bobot)</span>
                (Verified <span class="font-mono text-emerald-400">1.5x</span> vs Unverified <span class="font-mono text-[#FAFAFA]">1.0x</span>; Pending tidak dihitung).
            </p>
        </div>
        <a href="{{ route('admin.moderation.index') }}"
           class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2.5 bg-[#B84A27] hover:bg-[#9E3E20] text-white rounded-lg text-xs font-medium transition-colors">
            <span>Validasi Antrean Sekarang</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </a>
    </div>

    <!-- Tables Section: 2 Columns on Desktop -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Antrean Validasi Struk Terbaru -->
        <div class="bg-white rounded-xl border border-[#E4E4E7] overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-[#E4E4E7] flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <h2 class="text-sm font-semibold text-[#09090B]">Antrean Validasi Struk Terbaru</h2>
                </div>
                <a href="{{ route('admin.moderation.index', ['status' => 'pending']) }}"
                   class="inline-flex items-center gap-1 text-xs font-medium text-[#B84A27] hover:text-[#9E3E20]">
                    <span>Lihat Semua</span>
                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                </a>
            </div>

            <div class="flex-1 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#FAFAFA] text-[#71717A] text-[11px] font-semibold uppercase tracking-wider border-b border-[#E4E4E7]">
                        <tr>
                            <th class="px-4 py-3">Pengguna</th>
                            <th class="px-4 py-3">Tempat</th>
                            <th class="px-4 py-3">Struk</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E4E7]">
                        @forelse($stats['recent_pending'] as $review)
                            <tr class="hover:bg-[#FAFAFA] transition-colors">
                                <td class="px-4 py-3">
                                    <div class="font-medium text-[#09090B] text-xs sm:text-sm">{{ $review->user->name }}</div>
                                    <div class="font-mono text-[11px] text-[#71717A]">{{ $review->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-[#09090B] text-xs sm:text-sm">{{ $review->place->name }}</div>
                                    <div class="inline-flex items-center gap-1 font-mono text-xs text-amber-700 font-semibold mt-0.5">
                                        <i data-lucide="star" class="w-3 h-3 fill-amber-500 text-amber-500"></i>
                                        {{ number_format($review->overall_rating, 1) }}
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    @if($review->receipt)
                                        <img src="{{ $review->receipt->url }}" alt="Struk" class="w-10 h-10 object-cover rounded-lg border border-[#E4E4E7]">
                                    @else
                                        <span class="text-xs text-[#71717A]">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.moderation.show', $review) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-medium bg-[#FAFAFA] hover:bg-[#B84A27] text-[#09090B] hover:text-white border border-[#E4E4E7] hover:border-[#B84A27] transition-colors">
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center">
                                    <div class="flex flex-col items-center gap-2 text-[#71717A]">
                                        <i data-lucide="inbox" class="w-8 h-8 text-[#D4D4D8]"></i>
                                        <p class="text-xs font-medium text-[#52525B]">Antrean validasi kosong</p>
                                        <p class="text-[11px]">Tidak ada ulasan pending yang menunggu verifikasi struk.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Laporan Ulasan Terbaru -->
        <div class="bg-white rounded-xl border border-[#E4E4E7] overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-[#E4E4E7] flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-red-500"></span>
                    <h2 class="text-sm font-semibold text-[#09090B]">Laporan Pelanggaran Terbaru</h2>
                </div>
                <a href="{{ route('admin.reports.index') }}"
                   class="inline-flex items-center gap-1 text-xs font-medium text-[#B84A27] hover:text-[#9E3E20]">
                    <span>Lihat Semua</span>
                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                </a>
            </div>

            <div class="flex-1 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#FAFAFA] text-[#71717A] text-[11px] font-semibold uppercase tracking-wider border-b border-[#E4E4E7]">
                        <tr>
                            <th class="px-4 py-3">Pelapor</th>
                            <th class="px-4 py-3">Ulasan Dilaporkan</th>
                            <th class="px-4 py-3">Alasan</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E4E7]">
                        @forelse($stats['recent_reports'] as $report)
                            <tr class="hover:bg-[#FAFAFA] transition-colors">
                                <td class="px-4 py-3">
                                    <div class="font-medium text-[#09090B] text-xs sm:text-sm">{{ $report->reporter->name ?? 'User' }}</div>
                                    <div class="font-mono text-[11px] text-[#71717A]">{{ $report->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-[#09090B] text-xs sm:text-sm">{{ $report->review->place->name ?? 'Tempat' }}</div>
                                    <div class="text-xs text-[#71717A] line-clamp-1 italic">"{{ $report->review->content ?? '-' }}"</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-red-50 text-red-700 border border-red-200 max-w-[160px] truncate">
                                        {{ $report->reason }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.reports.index') }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-medium bg-red-50 hover:bg-red-600 text-red-700 hover:text-white border border-red-200 hover:border-red-600 transition-colors">
                                        Moderasi
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center">
                                    <div class="flex flex-col items-center gap-2 text-[#71717A]">
                                        <i data-lucide="shield-check" class="w-8 h-8 text-[#D4D4D8]"></i>
                                        <p class="text-xs font-medium text-[#52525B]">Tidak ada laporan aktif</p>
                                        <p class="text-[11px]">Seluruh laporan komunitas telah selesai ditangani.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

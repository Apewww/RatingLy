@extends('layouts.admin')

@section('title', 'Antrean Validasi Bukti Struk')
@section('page_title', 'Antrean Validasi Bukti Struk Pembayaran')

@section('content')
<div class="space-y-6">
    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-4 sm:p-5 rounded-xl border border-[#E4E4E7] flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <!-- Status Tabs -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0">
            <a href="{{ route('admin.moderation.index', ['status' => 'pending', 'q' => $search]) }}"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition-colors {{ $status === 'pending' ? 'bg-[#09090B] text-white' : 'bg-[#FAFAFA] text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                Pending
            </a>
            <a href="{{ route('admin.moderation.index', ['status' => 'verified', 'q' => $search]) }}"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition-colors {{ $status === 'verified' ? 'bg-[#09090B] text-white' : 'bg-[#FAFAFA] text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                <i data-lucide="badge-check" class="w-3.5 h-3.5"></i>
                Verified
            </a>
            <a href="{{ route('admin.moderation.index', ['status' => 'unverified', 'q' => $search]) }}"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition-colors {{ $status === 'unverified' ? 'bg-[#09090B] text-white' : 'bg-[#FAFAFA] text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                Ditolak (Unverified)
            </a>
            <a href="{{ route('admin.moderation.index', ['status' => 'all', 'q' => $search]) }}"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition-colors {{ $status === 'all' ? 'bg-[#09090B] text-white' : 'bg-[#FAFAFA] text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                Semua Berstruk
            </a>
        </div>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('admin.moderation.index') }}" class="flex items-center gap-2 w-full lg:w-auto">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="relative flex-1 lg:w-72">
                <i data-lucide="search" class="w-4 h-4 text-[#71717A] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari pengguna, tempat, atau isi..."
                    class="w-full pl-9 pr-3 py-2 text-xs rounded-lg border border-[#E4E4E7] bg-[#FAFAFA] text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:bg-white focus:border-[#B84A27] focus:ring-2 focus:ring-[#B84A27]/15 transition-colors"
                >
            </div>
            <button type="submit" class="px-3.5 py-2 bg-[#09090B] hover:bg-[#27272A] text-white rounded-lg text-xs font-medium transition-colors shrink-0">
                Cari
            </button>
            @if($search)
                <a href="{{ route('admin.moderation.index', ['status' => $status]) }}"
                   class="px-2.5 py-2 rounded-lg text-xs font-medium text-[#71717A] hover:text-[#09090B] hover:bg-[#F4F4F5] transition-colors shrink-0">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Moderation Table -->
    <div class="bg-white rounded-xl border border-[#E4E4E7] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAFAFA] text-[#71717A] text-[11px] font-semibold uppercase tracking-wider border-b border-[#E4E4E7]">
                    <tr>
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">Tempat Kuliner</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Rating</th>
                        <th class="px-5 py-3.5">Bukti Struk</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse($reviews as $review)
                        <tr class="hover:bg-[#FAFAFA] transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#09090B]">{{ $review->user->name }}</div>
                                <div class="text-xs text-[#71717A]">{{ $review->user->email }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#09090B]">{{ $review->place->name }}</div>
                                <div class="text-xs text-[#71717A]">{{ $review->place->city }}</div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="font-mono text-xs text-[#09090B]">{{ $review->created_at->format('d M Y') }}</div>
                                <div class="font-mono text-[11px] text-[#71717A]">{{ $review->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-[#FAFAFA] text-[#09090B] font-mono font-semibold text-xs border border-[#E4E4E7]">
                                    <i data-lucide="star" class="w-3 h-3 fill-amber-500 text-amber-500"></i>
                                    {{ number_format($review->overall_rating, 1) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                @if($review->receipt)
                                    <a href="{{ route('admin.moderation.show', $review) }}" class="group block w-11 h-11 rounded-lg overflow-hidden border border-[#E4E4E7] bg-[#F4F4F5] hover:border-[#B84A27] transition-colors">
                                        <img src="{{ $review->receipt->url }}" alt="Struk #{{ $review->id }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                    </a>
                                @else
                                    <span class="text-xs text-[#71717A] italic">Tanpa struk</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if($review->status === 'verified')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i data-lucide="badge-check" class="w-3.5 h-3.5"></i>
                                        Verified (1.5x)
                                    </span>
                                @elseif($review->status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                        Pending
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-medium bg-[#F4F4F5] text-[#52525B] border border-[#E4E4E7]">
                                        <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                                        Unverified (1.0x)
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.moderation.show', $review) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-[#B84A27] hover:bg-[#9E3E20] text-white transition-colors">
                                    <span>Periksa Detail</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <div class="max-w-sm mx-auto flex flex-col items-center gap-2 text-[#71717A]">
                                    <div class="w-11 h-11 rounded-xl bg-[#F4F4F5] border border-[#E4E4E7] flex items-center justify-center">
                                        <i data-lucide="file-check-2" class="w-5 h-5 text-[#71717A]"></i>
                                    </div>
                                    <p class="text-sm font-semibold text-[#09090B]">Tidak ada ulasan ditemukan</p>
                                    <p class="text-xs text-[#71717A]">
                                        Tidak ada ulasan berstruk yang cocok dengan filter status atau kata kunci saat ini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reviews->hasPages())
            <div class="px-5 py-3.5 border-t border-[#E4E4E7] bg-[#FAFAFA]">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

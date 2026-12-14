@extends('layouts.admin')

@section('title', 'Validasi Bukti Struk')
@section('page_title', 'Antrean Validasi Bukti Struk Pembayaran')

@section('content')
<div class="space-y-5">
    <!-- Page Sub-header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-[#E4E4E7]">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-[#09090B]">Validasi Bukti Struk</h2>
            <p class="text-xs text-[#71717A] mt-0.5">
                Audit kecocokan foto struk transaksi dengan tempat dan ulasan untuk mengaktifkan bobot Verified (1.5x).
            </p>
        </div>
        <div class="font-mono-tabular text-xs text-[#71717A]">
            Total: <strong class="text-[#09090B]">{{ $reviews->total() }}</strong> ulasan berstruk
        </div>
    </div>

    <!-- Filter Tabs & Search Bar -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5">
            @php
                $tabs = [
                    'pending' => 'Pending',
                    'verified' => 'Verified',
                    'unverified' => 'Ditolak (Unverified)',
                    'all' => 'Semua Berstruk',
                ];
            @endphp
            @foreach($tabs as $key => $label)
                <a
                    href="{{ route('admin.moderation.index', ['status' => $key, 'q' => $search]) }}"
                    class="inline-flex items-center h-8 px-3 rounded-md border text-xs font-medium transition-colors {{ $status === $key ? 'bg-[#18181B] text-white border-[#18181B]' : 'bg-white text-[#52525B] border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <x-admin.search-bar
            :action="route('admin.moderation.index')"
            :value="$search"
            placeholder="Cari pengguna, tempat, atau isi..."
            :hidden="['status' => $status]"
            :reset-url="route('admin.moderation.index', ['status' => $status])"
        />
    </div>

    <!-- Moderation Table (matching ratingly-web table style) -->
    <div class="bg-white border border-[#E4E4E7] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
                        <th class="py-3 px-4">Pengguna</th>
                        <th class="py-3 px-4">Tempat Kuliner</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Rating</th>
                        <th class="py-3 px-4">Struk</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse($reviews as $review)
                        <tr class="hover:bg-[#FAFAFA] transition-colors">
                            <td class="py-3 px-4">
                                <div class="font-semibold text-[#09090B]">{{ $review->user->name }}</div>
                                <div class="text-[11px] text-[#71717A]">{{ $review->user->email }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-[#09090B]">{{ $review->place->name }}</div>
                                <div class="text-[11px] text-[#71717A]">{{ $review->place->city }}</div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap font-mono-tabular text-[#52525B]">
                                <div>{{ $review->created_at->format('d M Y') }}</div>
                                <div class="text-[10px] text-[#71717A]">{{ $review->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] font-mono-tabular font-semibold text-[#09090B]">
                                    <i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706]"></i>
                                    {{ number_format($review->overall_rating, 1) }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                @if($review->receipt)
                                    <a href="{{ route('admin.moderation.show', $review) }}" class="block w-10 h-10 rounded-md overflow-hidden border border-[#E4E4E7] bg-[#F4F4F5] hover:border-[#18181B] transition-colors">
                                        <img src="{{ $review->receipt->url }}" alt="Struk #{{ $review->id }}" class="w-full h-full object-cover">
                                    </a>
                                @else
                                    <span class="text-[11px] text-[#71717A]">Tanpa struk</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($review->status === 'verified')
                                    <x-admin.badge variant="verified">
                                        <i data-lucide="shield-check" class="w-3 h-3"></i>
                                        Verified (1.5x)
                                    </x-admin.badge>
                                @elseif($review->status === 'pending')
                                    <x-admin.badge variant="pending">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                        Pending
                                    </x-admin.badge>
                                @else
                                    <x-admin.badge variant="neutral">
                                        Unverified (1.0x)
                                    </x-admin.badge>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <a
                                    href="{{ route('admin.moderation.show', $review) }}"
                                    class="inline-flex items-center justify-center gap-1 h-7 px-2.5 rounded-md text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A] border border-[#18181B] transition-colors"
                                >
                                    <span>Periksa</span>
                                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-admin.empty-state
                                    icon="circle-check"
                                    tone="verified"
                                    title="Antrean Validasi Kosong"
                                    description="Tidak ada ulasan berstruk yang cocok dengan filter status atau kata kunci saat ini."
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reviews->hasPages())
            <div class="px-4 py-3 border-t border-[#E4E4E7] bg-[#FAFAFA]">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

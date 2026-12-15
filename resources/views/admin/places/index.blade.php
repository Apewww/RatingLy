@extends('layouts.admin')

@section('title', 'Master Tempat')
@section('page_title', 'Master Tempat')

@section('content')
<div
    x-data="{
        deleteModal: false,
        targetId: null,
        targetName: ''
    }"
    @keydown.escape.window="deleteModal = false"
    class="space-y-4"
>
    <!-- Header Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold text-[#09090B]">Master Data Tempat Kuliner</h2>
            <p class="text-xs text-[#71717A] mt-0.5">Kelola daftar tempat, kategori, kisaran harga, koordinat lokasi, fasilitas, dan galeri foto.</p>
        </div>
        <a
            href="{{ route('admin.places.create') }}"
            class="inline-flex items-center justify-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A] border border-[#18181B] transition-colors shrink-0 self-start sm:self-auto"
        >
            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
            Tambah Tempat
        </a>
    </div>

    <!-- Filter & Search Bar -->
    <form method="GET" action="{{ route('admin.places.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2.5 bg-white border border-[#E4E4E7] rounded-lg p-3">
        <div class="relative flex-1">
            <i data-lucide="search" class="w-3.5 h-3.5 text-[#71717A] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input
                type="text"
                name="q"
                value="{{ $search ?? '' }}"
                placeholder="Cari nama restoran, alamat, atau kota..."
                class="w-full h-9 pl-8 pr-3 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
            >
        </div>
        <select
            name="category"
            aria-label="Filter kategori tempat"
            class="h-9 px-3 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B] focus:outline-none focus:border-[#18181B] sm:w-56"
        >
            <option value="">Semua Kategori</option>
            @foreach(($categories ?? collect()) as $cat)
                <option value="{{ $cat->id }}" @selected(($selectedCategory ?? '') === (string) $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <div class="flex items-center gap-2 shrink-0">
            <button type="submit" class="inline-flex items-center justify-center h-9 px-3.5 rounded-md text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A] cursor-pointer">
                Cari
            </button>
            @if(!empty($search) || !empty($selectedCategory))
                <a href="{{ route('admin.places.index') }}" class="inline-flex items-center justify-center h-9 px-2.5 rounded-md text-xs font-medium text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B]">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <!-- Places Table (1:1 ratingly-web renderAdminPlacesRowsHtml) -->
    <div class="bg-white border border-[#E4E4E7] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] font-mono-tabular text-[10px] uppercase text-[#71717A]">
                        <th class="py-3 px-4">Tempat</th>
                        <th class="py-3 px-4">Kategori &amp; Area</th>
                        <th class="py-3 px-4">Harga</th>
                        <th class="py-3 px-4">Skor Terbobot</th>
                        <th class="py-3 px-4">Ulasan</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse($places as $place)
                        <tr class="hover:bg-[#FAFAFA] transition-colors">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    @if($place->cover_image_url)
                                        <img
                                            src="{{ $place->cover_image_url }}"
                                            alt="{{ $place->name }}"
                                            class="w-10 h-10 rounded-md object-cover border border-[#E4E4E7] shrink-0"
                                        >
                                    @else
                                        <div class="w-10 h-10 rounded-md bg-[#F4F4F5] border border-[#E4E4E7] flex items-center justify-center text-[#71717A] shrink-0">
                                            <i data-lucide="store" class="w-4 h-4"></i>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <a href="{{ route('places.show', $place->id) }}" target="_blank" class="font-semibold text-[#09090B] hover:text-[#B84A27] inline-flex items-center gap-1">
                                            <span>{{ $place->name }}</span>
                                            <i data-lucide="external-link" class="w-3 h-3 text-[#71717A]"></i>
                                        </a>
                                        <div class="text-[11px] text-[#71717A] line-clamp-1">{{ $place->address }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-[#52525B]">
                                {{ $place->category->name ?? '-' }} · {{ $place->city ?? '-' }}
                            </td>
                            <td class="py-3 px-4 font-mono-tabular text-[#52525B] whitespace-nowrap">
                                {{ $place->price_range ?? '—' }}
                            </td>
                            <td class="py-3 px-4 font-mono-tabular font-semibold text-[#09090B] whitespace-nowrap">
                                {{ number_format((float) ($place->avg_rating ?: $place->avg_total_score ?: 0), 2) }}
                            </td>
                            <td class="py-3 px-4 font-mono-tabular text-[#52525B] whitespace-nowrap">
                                {{ $place->total_reviews ?? 0 }}
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a
                                        href="{{ route('admin.places.edit', $place->id) }}"
                                        class="inline-flex items-center justify-center gap-1 h-7 px-2.5 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] transition-colors"
                                    >
                                        <i data-lucide="pencil" class="w-3 h-3"></i>
                                        Edit
                                    </a>
                                    <button
                                        type="button"
                                        @click="targetId = {{ $place->id }}; targetName = @js($place->name); deleteModal = true"
                                        title="Hapus Tempat"
                                        class="inline-flex items-center justify-center h-7 px-2.5 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] transition-colors cursor-pointer"
                                    >
                                        <i data-lucide="trash-2" class="w-3 h-3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <x-admin.empty-state
                                    icon="store"
                                    title="Belum Ada Data Tempat"
                                    description="Klik tombol Tambah Tempat untuk menambahkan lokasi kuliner atau spot WFC pertama."
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($places->hasPages())
            <div class="px-4 py-3 border-t border-[#E4E4E7] bg-[#FAFAFA]">
                {{ $places->links() }}
            </div>
        @endif
    </div>

    <!-- Delete Confirmation Modal (1:1 ratingly-web renderDeleteConfirmModal) -->
    <x-admin.modal show="deleteModal" title="Hapus Tempat?" max-width="max-w-sm">
        <div class="space-y-4">
            <p class="text-xs text-[#52525B] leading-relaxed">
                Anda yakin ingin menghapus <strong class="text-[#09090B]" x-text="targetName"></strong> dari master data? Tindakan ini tidak dapat dibatalkan.
            </p>
            <form :action="'/admin/places/' + targetId" method="POST" class="flex justify-end gap-2 pt-2 border-t border-[#E4E4E7]">
                @csrf
                @method('DELETE')
                <button type="button" @click="deleteModal = false" class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] cursor-pointer">
                    Hapus
                </button>
            </form>
        </div>
    </x-admin.modal>
</div>
@endsection

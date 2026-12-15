@extends('layouts.app')

@section('title', 'Tersimpan & Favorit')

@section('content')
<div class="space-y-6">
    <!-- Header with Tab Switcher (1:1 ratingly-web renderSavedAndActivityView) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-[#E4E4E7]">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-[#09090B]">
                Tersimpan &amp; Aktivitas Saya
            </h1>
            <p class="text-xs text-[#71717A] mt-0.5">
                Kelola tempat favorit dan pantau status verifikasi struk ulasan Anda.
            </p>
        </div>

        <div class="inline-flex bg-white border border-[#E4E4E7] rounded-md p-0.5 text-xs self-start sm:self-auto">
            <a
                href="{{ route('bookmarks.index') }}"
                class="px-3 py-1.5 rounded bg-[#18181B] text-white font-medium"
            >
                Tersimpan ({{ $places->count() }})
            </a>
            <a
                href="{{ route('profile.index') }}"
                class="px-3 py-1.5 rounded text-[#52525B] hover:text-[#09090B]"
            >
                Ulasan Saya
            </a>
        </div>
    </div>

    @if($places->isEmpty())
        <div class="bg-white border border-[#E4E4E7] rounded-lg p-12 text-center space-y-3">
            <i data-lucide="bookmark" class="w-6 h-6 text-[#71717A] mx-auto"></i>
            <div class="text-sm font-semibold text-[#09090B]">Belum ada tempat tersimpan</div>
            <p class="text-xs text-[#71717A] max-w-sm mx-auto">Klik tombol Simpan pada kartu atau halaman detail tempat untuk menambahkannya ke koleksi.</p>
            <a
                href="{{ route('places.index') }}"
                class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A]"
            >
                Eksplorasi Tempat
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($places as $place)
                <article class="group bg-white border border-[#E4E4E7] hover:border-[#D4D4D8] rounded-lg overflow-hidden transition-colors flex flex-col justify-between">
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <x-admin.badge variant="neutral">{{ $place->category->name ?? 'Kuliner' }}</x-admin.badge>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] font-mono-tabular text-xs font-semibold text-[#09090B]">
                                <i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706]"></i>
                                {{ number_format((float) $place->avg_rating, 2) }}
                            </span>
                        </div>
                        <a href="{{ route('places.show', $place->id) }}" class="block">
                            <h2 class="text-sm font-semibold text-[#09090B] group-hover:text-[#B84A27] transition-colors">
                                {{ $place->name }}
                            </h2>
                        </a>
                        <p class="text-xs text-[#71717A] line-clamp-2">{{ $place->address }}</p>
                        @if($place->price_range)
                            <div class="font-mono-tabular text-[11px] text-[#52525B]">{{ $place->price_range }}</div>
                        @endif
                    </div>

                    <div class="px-4 py-3 border-t border-[#F4F4F5] flex items-center justify-between gap-2">
                        <a
                            href="{{ route('places.show', $place->id) }}"
                            class="inline-flex items-center justify-center h-7 px-2.5 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5]"
                        >
                            Lihat Detail
                        </a>
                        <form method="POST" action="{{ route('places.bookmark', $place->id) }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-1 h-7 px-2.5 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] cursor-pointer"
                            >
                                <i data-lucide="bookmark-x" class="w-3 h-3"></i>
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection

@extends('layouts.app')

@section('title', 'Ulasan — ' . ($place->name ?? 'Tempat'))

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white border border-[#E4E4E7] rounded-lg p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('places.show', $place->id) }}" class="inline-flex items-center gap-1 text-xs text-[#71717A] hover:text-[#09090B] mb-1">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                Kembali ke Profil Tempat
            </a>
            <h1 class="text-lg font-semibold text-[#09090B]">{{ $place->name }}</h1>
            <p class="text-xs text-[#71717A] mt-0.5">
                Skor Agregat Terbobot:
                <strong class="font-mono-tabular text-[#09090B]">{{ number_format((float) $place->avg_rating, 2) }} / 5.0</strong>
                · {{ $place->total_reviews }} ulasan aktif
            </p>
        </div>

        <a
            href="{{ route('places.reviews.create', $place->id) }}"
            class="inline-flex items-center justify-center gap-1.5 h-9 px-4 rounded-md text-xs font-medium bg-[#B84A27] text-white hover:bg-[#9A3B1D] shrink-0"
        >
            <i data-lucide="pen-line" class="w-3.5 h-3.5"></i>
            Tulis Ulasan Baru
        </a>
    </div>

    <x-review-list :reviews="$reviews ?? null" :place="$place" />
</div>
@endsection

@extends('layouts.app')

@section('title', 'Ulasan Komunitas — ' . ($place->name ?? 'RatingLy'))

@section('content')
@php
    if (! isset($place) || ! is_object($place)) {
        $place = (object) [
            'id' => 1,
            'name' => 'Kopi Selasar Cimahi',
            'slug' => 'kopi-selasar-cimahi',
            'address' => 'Jl. Gandawijaya No. 88, Cimahi Tengah',
            'avg_rating' => 4.65,
            'total_reviews' => 3,
            'category' => (object) ['name' => 'Spot WFC'],
        ];
    }

    $catalogUrl = \Illuminate\Support\Facades\Route::has('places.index') ? route('places.index') : url('/');
    $placeShowUrl = \Illuminate\Support\Facades\Route::has('places.show')
        ? route('places.show', $place->id ?? 1)
        : '#';
    $createUrl = \Illuminate\Support\Facades\Route::has('places.reviews.create')
        ? route('places.reviews.create', $place->id ?? 1)
        : '#';
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs text-[#71717A]">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-1 text-[#09090B] font-medium hover:text-[#B84A27] transition-colors">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            Beranda
        </a>
        <span>/</span>
        <a href="{{ $catalogUrl }}" class="hover:text-[#09090B] transition-colors">Katalog</a>
        @if($placeShowUrl !== '#')
            <span>/</span>
            <a href="{{ $placeShowUrl }}" class="hover:text-[#09090B] transition-colors truncate max-w-[160px] sm:max-w-xs">{{ $place->name }}</a>
        @endif
        <span>/</span>
        <span class="text-[#09090B] font-medium">Ulasan</span>
    </nav>

    <!-- Place Summary Banner -->
    <div class="bg-white border border-[#E4E4E7] rounded-xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-2 min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <span class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
                    RINGKASAN SKOR TERBOBOT
                </span>
                @if(isset($place->category->name))
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[11px] font-medium bg-[#F4F4F5] text-[#52525B] border border-[#E4E4E7]">
                        {{ $place->category->name }}
                    </span>
                @endif
            </div>

            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#09090B] truncate">
                {{ $place->name }}
            </h1>

            <div class="flex flex-wrap items-center gap-3 text-xs text-[#52525B]">
                <span class="inline-flex items-center gap-1.5 font-mono-tabular font-semibold text-[#09090B]">
                    <i data-lucide="star" class="w-3.5 h-3.5 text-[#D97706] fill-[#D97706]"></i>
                    {{ number_format((float) ($place->avg_rating ?? 0), 2) }}
                    <span class="font-normal text-[#71717A]">/ 5.00</span>
                </span>
                <span class="text-[#D4D4D8]">&middot;</span>
                <span class="font-mono-tabular">{{ (int) ($place->total_reviews ?? 0) }} ulasan aktif</span>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-[#ECFDF5] border border-[#A7F3D0] text-[#047857] font-mono-tabular text-[11px] font-medium">
                    <i data-lucide="receipt-text" class="w-3 h-3"></i>
                    Struk 1.5&times;
                </span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if($placeShowUrl !== '#')
                <a href="{{ $placeShowUrl }}"
                   class="h-9 px-3.5 rounded-md bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] text-xs font-medium inline-flex items-center gap-1.5 transition-colors">
                    Detail Tempat
                </a>
            @endif

            <a href="{{ $createUrl }}"
               class="h-9 px-4 rounded-md bg-[#B84A27] hover:bg-[#9A3B1D] text-white border border-[#B84A27] text-xs font-medium inline-flex items-center gap-1.5 transition-colors">
                <i data-lucide="pen-line" class="w-3.5 h-3.5"></i>
                <span>Tulis Ulasan</span>
            </a>
        </div>
    </div>

    <x-review-list :reviews="$reviews ?? null" :place="$place" />
</div>
@endsection

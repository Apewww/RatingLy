@extends('layouts.app')

@section('title', 'Tulis Ulasan · ' . ($place->name ?? 'Kopi Selasar Cimahi'))

@section('content')
@php
    if (! isset($place) || ! is_object($place)) {
        $place = (object) [
            'id' => 1,
            'name' => 'Kopi Selasar Cimahi',
            'slug' => 'kopi-selasar-cimahi',
            'address' => 'Jl. Gandawijaya No. 88, Cimahi Tengah, Kota Cimahi',
            'city' => 'Cimahi',
            'category' => (object) ['name' => 'Coffee Shop & Cafe'],
        ];
    }

    $storeUrl = \Illuminate\Support\Facades\Route::has('places.reviews.store')
        ? route('places.reviews.store', $place->id ?? $place)
        : '#';
    $catalogUrl = \Illuminate\Support\Facades\Route::has('places.index') ? route('places.index') : url('/');
    $backUrl = \Illuminate\Support\Facades\Route::has('places.show')
        ? route('places.show', $place->id ?? $place)
        : (\Illuminate\Support\Facades\Route::has('places.reviews.index')
            ? route('places.reviews.index', $place->id ?? 1)
            : url('/'));
@endphp

<div class="max-w-3xl mx-auto space-y-5">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs text-[#71717A]">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-1 text-[#09090B] font-medium hover:text-[#B84A27] transition-colors">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            Beranda
        </a>
        <span>/</span>
        <a href="{{ $catalogUrl }}" class="hover:text-[#09090B] transition-colors">Katalog</a>
        <span>/</span>
        <a href="{{ $backUrl }}" class="hover:text-[#09090B] transition-colors truncate max-w-[160px] sm:max-w-xs">{{ $place->name }}</a>
        <span>/</span>
        <span class="text-[#09090B] font-medium">Tulis Ulasan</span>
    </nav>

    <!-- Place Summary Header Card -->
    <div class="bg-white border border-[#E4E4E7] rounded-xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3 min-w-0">
            <a href="{{ $backUrl }}"
               aria-label="Kembali ke detail tempat"
               class="w-8 h-8 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] hover:bg-[#F4F4F5] text-[#09090B] inline-flex items-center justify-center shrink-0 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div class="min-w-0 space-y-1">
                <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
                    LANGKAH 1 DARI 2 &middot; {{ $place->category->name ?? 'Kuliner' }}
                </div>
                <h1 class="text-lg sm:text-xl font-semibold tracking-tight text-[#09090B] truncate">
                    {{ $place->name }}
                </h1>
                <p class="text-xs text-[#52525B] inline-flex items-center gap-1.5">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-[#71717A] shrink-0"></i>
                    <span class="line-clamp-1">{{ $place->address }}</span>
                </p>
            </div>
        </div>

        <span class="inline-flex items-center gap-1.5 self-start sm:self-center px-2.5 py-1 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] font-mono-tabular text-[11px] font-medium text-[#09090B] shrink-0">
            <span class="w-1.5 h-1.5 rounded-full bg-[#B84A27]"></span>
            Langkah 1 / 2
        </span>
    </div>

    <!-- Main Form Card -->
    <div class="bg-white border border-[#E4E4E7] rounded-xl p-5 sm:p-6">
        <form method="POST" action="{{ $storeUrl }}" enctype="multipart/form-data">
            @csrf
            @include('reviews._form', [
                'formTitle' => 'Tulis Ulasan Multi-Kriteria',
                'submitLabel' => 'Lanjut Upload Struk',
                'review' => null,
                'place' => $place,
            ])
        </form>
    </div>
</div>
@endsection

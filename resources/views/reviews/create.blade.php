@extends('layouts.app')

@section('title', 'Tulis Ulasan - ' . ($place->name ?? 'Kopi Selasar Cimahi'))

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
    $backUrl = \Illuminate\Support\Facades\Route::has('places.show')
        ? route('places.show', $place->slug ?? $place)
        : (\Illuminate\Support\Facades\Route::has('places.reviews.index')
            ? route('places.reviews.index', $place->slug ?? 1)
            : url('/'));
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Place Summary Header Card -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <a href="{{ $backUrl }}"
               aria-label="Kembali ke detail tempat"
               class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                        {{ $place->category->name ?? 'Coffee Shop & Cafe' }}
                    </span>
                    <span class="text-xs text-slate-400">{{ $place->city ?? 'Cimahi' }}</span>
                </div>
                <h1 class="text-lg font-bold text-slate-900 mt-1">Tulis Ulasan: {{ $place->name }}</h1>
                <p class="text-xs text-slate-500">{{ $place->address }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2 px-3 py-1.5 bg-slate-50 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 shrink-0">
            <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
            Langkah 1 dari 2: Isi Skor Kriteria
        </div>
    </div>

    <!-- Main Form Card -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <form method="POST" action="{{ $storeUrl }}" enctype="multipart/form-data">
            @csrf
            @include('reviews._form', [
                'formTitle' => 'Beri Skor 4 Kriteria Terpisah',
                'submitLabel' => 'Simpan Ulasan & Lanjut Upload Struk',
                'review' => null,
                'place' => $place,
            ])
        </form>
    </div>
</div>
@endsection

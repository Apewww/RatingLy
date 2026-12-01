@extends('layouts.app')

@section('title', 'Daftar Ulasan Komunitas - RatingLy')

@section('content')
@php
    if (! isset($place) || ! is_object($place)) {
        $place = (object) [
            'id' => 1,
            'name' => 'Kopi Selasar Cimahi',
            'slug' => 'kopi-selasar-cimahi',
            'avg_rating' => 4.65,
            'total_reviews' => 3,
        ];
    }
    $createUrl = \Illuminate\Support\Facades\Route::has('places.reviews.create')
        ? route('places.reviews.create', $place->slug ?? 1)
        : '#';
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Place Summary Banner -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold text-indigo-600">Daftar Ulasan Tempat (Modul 4)</p>
            <h1 class="text-lg font-bold text-slate-900">{{ $place->name }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Skor Agregat Terbobot:
                <strong class="font-mono-score text-slate-800">{{ number_format($place->avg_rating, 2) }} / 5.0</strong>
                &bull; {{ $place->total_reviews }} ulasan contoh
            </p>
        </div>

        <a href="{{ $createUrl }}"
           class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-sm transition-colors self-start sm:self-auto">
            Tulis Ulasan Baru
        </a>
    </div>

    <x-review-list :reviews="$reviews ?? null" :place="$place" />
</div>
@endsection

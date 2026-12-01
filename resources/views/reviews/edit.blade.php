@extends('layouts.app')

@section('title', 'Ubah Ulasan #' . ($review->id ?? ''))

@section('content')
@php
    $place = $review->place ?? ($place ?? null);
    $updateUrl = (\Illuminate\Support\Facades\Route::has('reviews.update') && isset($review))
        ? route('reviews.update', $review)
        : '#';
    $receiptUrl = (\Illuminate\Support\Facades\Route::has('reviews.receipt') && isset($review))
        ? route('reviews.receipt', $review)
        : '#';
    $backUrl = (\Illuminate\Support\Facades\Route::has('places.show') && $place)
        ? route('places.show', $place)
        : url('/');
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Top Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ $backUrl }}"
               aria-label="Kembali"
               class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-base font-bold text-slate-900">Perbarui Ulasan &bull; {{ $place->name ?? 'Tempat Kuliner' }}</h1>
                <p class="text-xs text-slate-500">Perubahan skor otomatis menghitung ulang rata-rata tempat.</p>
            </div>
        </div>

        @if(isset($review) && ! $review->isVerified())
            <a href="{{ $receiptUrl }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-xl text-xs font-bold transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Upload / Ganti Bukti Struk
            </a>
        @endif
    </div>

    <!-- Edit Form Card -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <form method="POST" action="{{ $updateUrl }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('reviews._form', [
                'formTitle' => 'Perbarui Skor & Ulasan Anda',
                'submitLabel' => 'Simpan Perubahan Ulasan',
                'review' => $review ?? null,
                'place' => $place,
            ])
        </form>
    </div>
</div>
@endsection

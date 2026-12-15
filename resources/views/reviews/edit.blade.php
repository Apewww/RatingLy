@extends('layouts.app')

@section('title', 'Ubah Ulasan — RatingLy')

@section('content')
@php
    if (! isset($review) || ! is_object($review)) {
        $review = (object) [
            'id' => 1,
            'user_id' => 2,
            'content' => 'Tempatnya cozy banget buat nugas dan WFA. Kopinya rich, Wi-Fi stabil 40 Mbps dan ada colokan di tiap meja.',
            'overall_rating' => 4.5,
            'status' => 'pending',
            'place' => (object) [
                'id' => 1,
                'name' => 'Kopi Selasar Cimahi',
                'slug' => 'kopi-selasar-cimahi',
                'category' => (object) ['name' => 'Coffee Shop & Cafe'],
            ],
            'criteriaScore' => (object) [
                'taste_score' => 4.8,
                'ambience_score' => 4.5,
                'wifi_socket_score' => 4.2,
                'price_value_score' => 4.5,
            ],
            'receipt' => null,
            'media' => collect(),
        ];
    }

    $place = (isset($review->place) && is_object($review->place))
        ? $review->place
        : ((isset($place) && is_object($place)) ? $place : (object) ['id' => 1, 'name' => 'Kopi Selasar Cimahi', 'slug' => 'kopi-selasar-cimahi']);
    $isVerified = method_exists($review, 'isVerified') ? $review->isVerified() : (($review->status ?? '') === 'verified');
    $isPending = method_exists($review, 'isPending') ? $review->isPending() : (($review->status ?? '') === 'pending');
    $updateUrl = \Illuminate\Support\Facades\Route::has('reviews.update') ? route('reviews.update', $review->id ?? $review) : '#';
    $receiptUrl = \Illuminate\Support\Facades\Route::has('reviews.receipt')
        ? route('reviews.receipt', $review->id ?? 1)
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
        <span class="text-[#09090B] font-medium">Ubah Ulasan</span>
    </nav>

    <!-- Header Card -->
    <div class="bg-white border border-[#E4E4E7] rounded-xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3 min-w-0">
            <a href="{{ $backUrl }}"
               aria-label="Kembali"
               class="w-8 h-8 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] hover:bg-[#F4F4F5] text-[#09090B] inline-flex items-center justify-center shrink-0 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div class="min-w-0 space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
                        PERBARUI ULASAN
                    </span>
                    @if($isVerified)
                        <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[11px] font-medium bg-[#ECFDF5] text-[#047857] border border-[#A7F3D0]">
                            <i data-lucide="shield-check" class="w-3 h-3"></i>
                            Verified 1.5&times;
                        </span>
                    @elseif($isPending)
                        <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[11px] font-medium bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]">
                            Verifikasi Diproses
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[11px] font-medium bg-[#F4F4F5] text-[#52525B] border border-[#E4E4E7]">
                            Reguler 1.0&times;
                        </span>
                    @endif
                </div>
                <h1 class="text-lg sm:text-xl font-semibold tracking-tight text-[#09090B] truncate">
                    {{ $place->name }}
                </h1>
                <p class="text-xs text-[#52525B]">Perubahan skor otomatis menghitung ulang rata-rata terbobot tempat.</p>
            </div>
        </div>

        @if(! $isVerified)
            <a href="{{ $receiptUrl }}"
               class="h-8 px-3 rounded-md bg-[#ECFDF5] hover:bg-[#D1FAE5] text-[#047857] border border-[#A7F3D0] text-xs font-medium inline-flex items-center justify-center gap-1.5 transition-colors shrink-0 self-start sm:self-center">
                <i data-lucide="receipt-text" class="w-3.5 h-3.5"></i>
                <span>Upload / Ganti Bukti Struk</span>
            </a>
        @endif
    </div>

    <!-- Edit Form Card -->
    <div class="bg-white border border-[#E4E4E7] rounded-xl p-5 sm:p-6">
        <form method="POST" action="{{ $updateUrl }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('reviews._form', [
                'formTitle' => 'Perbarui Skor & Ulasan Anda',
                'submitLabel' => 'Simpan Perubahan',
                'review' => $review,
                'place' => $place,
            ])
        </form>
    </div>
</div>
@endsection

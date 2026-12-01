@extends('layouts.app')

@section('title', 'Upload Bukti Struk - RatingLy')

@section('content')
@php
    if (! isset($review) || ! is_object($review)) {
        $review = (object) [
            'id' => 1,
            'overall_rating' => 4.5,
            'status' => 'pending',
            'place' => (object) [
                'id' => 1,
                'name' => 'Kopi Selasar Cimahi',
                'slug' => 'kopi-selasar-cimahi',
            ],
            'receipt' => null,
        ];
    }

    $place = $review->place ?? null;
    $uploadAction = \Illuminate\Support\Facades\Route::has('reviews.receipt.store')
        ? route('reviews.receipt.store', $review->id ?? $review)
        : '#';
    $skipUrl = \Illuminate\Support\Facades\Route::has('places.show') && $place
        ? route('places.show', $place->slug ?? $place)
        : (\Illuminate\Support\Facades\Route::has('places.reviews.index')
            ? route('places.reviews.index', $place->slug ?? 1)
            : url('/'));
@endphp

<div class="max-w-3xl mx-auto space-y-6" x-data="{
    fileName: '',
    fileSizeText: '',
    previewUrl: '{{ $review->receipt?->url ?? '' }}',
    onFileChange(event) {
        const file = event.target.files[0];
        if (!file) return;
        this.fileName = file.name;
        this.fileSizeText = (file.size / 1024).toFixed(0) + ' KB';
        this.previewUrl = URL.createObjectURL(file);
    }
}">
    <!-- Step Progress Card -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <div class="flex flex-wrap items-center gap-2.5 text-xs font-semibold">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                1. Ulasan Disimpan ({{ number_format($review->overall_rating ?? 4.5, 1) }})
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 text-amber-800 border border-amber-200">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                2. Upload Bukti Struk
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-600 border border-slate-200">
                3. Validasi Admin (Bobot 1.5x)
            </span>
        </div>
    </div>

    <!-- Main Receipt Upload Card -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        <div class="border-b border-slate-100 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h1 class="text-lg font-bold text-slate-900">Unggah Foto Struk Pembayaran</h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Tempat: <strong class="text-slate-700">{{ $place->name ?? 'Kopi Selasar Cimahi' }}</strong> &bull;
                    Format JPG, PNG, atau WEBP maksimal 2 MB.
                </p>
            </div>
            @if(($review->status ?? '') === 'pending')
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 shrink-0">
                    Menunggu Review Admin
                </span>
            @endif
        </div>

        @if($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium space-y-1">
                @foreach($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ $uploadAction }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Dropzone -->
            <label for="receipt_input"
                   class="block rounded-2xl border-2 border-dashed border-slate-300 hover:border-indigo-400 bg-slate-50/80 hover:bg-indigo-50/30 p-6 sm:p-8 text-center cursor-pointer transition-colors">
                <input id="receipt_input" type="file" name="receipt" required
                       accept="image/jpeg,image/png,image/webp"
                       @change="onFileChange($event)" class="sr-only">

                <template x-if="!previewUrl">
                    <div class="space-y-2">
                        <div class="mx-auto w-11 h-11 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                        </div>
                        <p class="text-sm font-bold text-slate-800">Pilih file foto struk dari perangkat Anda</p>
                        <p class="text-xs text-slate-500">Pastikan nama tempat, tanggal, dan nominal pembayaran terbaca jelas.</p>
                    </div>
                </template>

                <template x-if="previewUrl">
                    <div class="space-y-3">
                        <img :src="previewUrl" alt="Pratinjau Struk Pembayaran"
                             class="mx-auto max-h-72 object-contain rounded-xl border border-slate-200 bg-white p-1.5 shadow-sm">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-white border border-slate-200 text-xs font-medium text-indigo-700 font-mono-score">
                            <span x-text="fileName || 'Struk terunggah'"></span>
                            <span x-show="fileSizeText" class="text-slate-400" x-text="'(' + fileSizeText + ')'"></span>
                        </div>
                        <p class="text-xs text-slate-500">Klik area ini untuk mengganti foto struk.</p>
                    </div>
                </template>
            </label>

            <!-- Guidance Box -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80 text-xs text-slate-600 space-y-1.5">
                <p class="font-bold text-slate-800">Syarat Lolos Verifikasi Struk (Bobot 1.5x):</p>
                <ul class="list-disc list-inside space-y-1 text-slate-500">
                    <li>Nama resto/kafe di struk sesuai dengan <strong class="text-slate-700">{{ $place->name ?? 'Kopi Selasar Cimahi' }}</strong>.</li>
                    <li>Foto tidak buram dan memperlihatkan status lunas / struk kasir / bukti QRIS.</li>
                    <li>Selama menunggu tinjauan Admin (<strong class="text-amber-700">Pending</strong>), ulasan belum masuk kalkulasi skor tempat.</li>
                </ul>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-2 border-t border-slate-100">
                <a href="{{ $skipUrl }}"
                   class="w-full sm:w-auto text-center px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 rounded-xl text-xs font-semibold transition-colors">
                    Lewati (Tetap Bobot 1.0x)
                </a>
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-sm transition-colors">
                    Kirim Bukti Struk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Ubah Ulasan')

@section('content')
@php
    $place = $review->place;
    $isVerified = method_exists($review, 'isVerified') ? $review->isVerified() : ($review->status === 'verified');
@endphp

<div class="max-w-2xl mx-auto">
    <div class="bg-white border border-[#E4E4E7] rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E4E4E7] flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
                    PERBARUI ULASAN · {{ $place->name }}
                </div>
                <h1 class="text-lg font-semibold text-[#09090B]">Ubah Skor &amp; Cerita Pengalaman</h1>
            </div>

            @if(! $isVerified)
                <a
                    href="{{ route('reviews.receipt', $review->id) }}"
                    class="inline-flex items-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-[#ECFDF5] text-[#047857] border border-[#A7F3D0] hover:bg-[#D1FAE5]"
                >
                    <i data-lucide="receipt-text" class="w-3.5 h-3.5"></i>
                    Upload Struk (1.5x)
                </a>
            @endif
        </div>

        <form method="POST" action="{{ route('reviews.update', $review->id) }}" enctype="multipart/form-data" class="p-5">
            @csrf
            @method('PUT')
            @include('reviews._form', [
                'submitLabel' => 'Simpan Perubahan',
                'review' => $review,
                'place' => $place,
            ])
        </form>
    </div>
</div>
@endsection

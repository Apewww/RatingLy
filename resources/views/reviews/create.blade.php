@extends('layouts.app')

@section('title', 'Tulis Ulasan — ' . ($place->name ?? 'Tempat'))

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white border border-[#E4E4E7] rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E4E4E7] flex items-center justify-between gap-3">
            <div>
                <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
                    LANGKAH 1 DARI 2 · {{ $place->name }}
                </div>
                <h1 class="text-lg font-semibold text-[#09090B]">Tulis Ulasan</h1>
            </div>
            <a
                href="{{ route('places.show', $place->id) }}"
                class="p-1.5 rounded-md text-[#71717A] hover:text-[#09090B] hover:bg-[#F4F4F5]"
                title="Kembali ke tempat"
            >
                <i data-lucide="x" class="w-4 h-4"></i>
            </a>
        </div>

        <form method="POST" action="{{ route('places.reviews.store', $place->id) }}" enctype="multipart/form-data" class="p-5">
            @csrf
            @include('reviews._form', [
                'submitLabel' => 'Lanjut Upload Struk',
                'review' => null,
                'place' => $place,
            ])
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Tempat Favorit - RatingLy')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-white">Tempat Favorit Tersimpan</h1>
    <p class="text-sm text-slate-400">Tampilan daftar tempat favorit (mode UI).</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-5">
    @foreach($places as $place)
        <div class="rounded-2xl surface-card p-5 flex flex-col justify-between gap-4"
             x-show="bookmarkedIds.includes({{ $place['id'] }})">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#438BFF]/15 text-[#438BFF]">{{ $place['category'] }}</span>
                    <span class="text-sm font-bold text-amber-400">&#9733; {{ number_format($place['avg_total_score'], 2) }}</span>
                </div>
                <h2 class="text-lg font-bold text-white">{{ $place['name'] }}</h2>
                <p class="text-xs text-slate-400 mt-1">{{ $place['address'] }}</p>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-[#263149]">
                <a href="{{ route('places.show', $place['slug']) }}" class="text-xs font-semibold text-[#438BFF] hover:underline">Lihat Detail &rarr;</a>
                <button type="button" @click="toggleBookmark({{ $place['id'] }})" class="text-xs font-semibold text-rose-400 hover:underline">Hapus</button>
            </div>
        </div>
    @endforeach
</div>
@endsection
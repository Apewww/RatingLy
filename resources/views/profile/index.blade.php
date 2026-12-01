@extends('layouts.app')

@section('title', 'Profil & Riwayat Ulasan - RatingLy')

@section('content')
<div class="space-y-6">
    <div class="rounded-2xl surface-card p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#438BFF]/15 text-[#438BFF] uppercase">{{ $user['role'] }}</span>
            <h1 class="text-2xl font-bold text-white mt-2">{{ $user['name'] }}</h1>
            <p class="text-sm text-slate-400">{{ $user['email'] }}</p>
        </div>
        <div class="flex gap-6 text-center">
            <div>
                <div class="text-xl font-extrabold text-white">{{ count($myReviews) }}</div>
                <div class="text-xs text-slate-400">Ulasan</div>
            </div>
            <div>
                <div class="text-xl font-extrabold text-white" x-text="bookmarkedIds.length"></div>
                <div class="text-xs text-slate-400">Favorit</div>
            </div>
        </div>
    </div>

    <div class="space-y-4">
        <h2 class="text-lg font-bold text-white">Riwayat Ulasan Saya</h2>
        @foreach($myReviews as $rev)
            <div class="rounded-2xl surface-card p-5 space-y-2">
                <div class="flex items-center justify-between">
                    <a href="{{ route('places.show', $rev['place_slug']) }}" class="text-base font-bold text-white hover:text-[#438BFF]">{{ $rev['place_name'] }}</a>
                    <span class="text-sm font-bold text-amber-400">&#9733; {{ number_format($rev['rating'], 1) }}</span>
                </div>
                <p class="text-sm text-slate-300">{{ $rev['content'] }}</p>
                <div class="flex items-center justify-between pt-2 text-xs text-slate-400">
                    <span>{{ $rev['created_at'] }}</span>
                    <span>{{ $rev['upvotes'] }} Helpful &bull; {{ $rev['status'] }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
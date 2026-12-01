@extends('layouts.app')

@section('title', $place['name'] . ' - RatingLy')

@section('content')
<div class="space-y-6">
    <div class="rounded-2xl surface-card p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-1.5">
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#438BFF]/15 text-[#438BFF]">{{ $place['category'] }}</span>
                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-500/15 text-emerald-300">{{ $place['verified_pct'] }}% Ulasan Terverifikasi</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-white">{{ $place['name'] }}</h1>
            <p class="text-sm text-slate-400">{{ $place['address'] }} &bull; Rp {{ $place['price_range'] }}</p>
        </div>

        <div class="flex items-center gap-3">
            <div class="text-right mr-2">
                <div class="text-2xl font-extrabold text-amber-400">&#9733; {{ number_format($place['avg_total_score'], 2) }}</div>
                <div class="text-xs text-slate-400">{{ $place['reviews_count'] }} ulasan</div>
            </div>
            <button type="button" @click="toggleBookmark({{ $place['id'] }})"
                    :class="bookmarkedIds.includes({{ $place['id'] }}) ? 'text-rose-400 border-rose-500/40 bg-rose-500/10' : 'text-slate-200 border-[#263149]'"
                    class="px-4 py-2.5 rounded-xl border text-xs font-semibold"
                    x-text="bookmarkedIds.includes({{ $place['id'] }}) ? 'Tersimpan di Favorit' : 'Simpan Favorit'"></button>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl surface-card p-4">
            <div class="text-xs text-slate-400">Rasa Makanan</div>
            <div class="text-xl font-bold text-white mt-1">{{ number_format($place['taste_score'], 1) }} / 5.0</div>
        </div>
        <div class="rounded-2xl surface-card p-4">
            <div class="text-xs text-slate-400">Suasana</div>
            <div class="text-xl font-bold text-white mt-1">{{ number_format($place['ambience_score'], 1) }} / 5.0</div>
        </div>
        <div class="rounded-2xl surface-card p-4">
            <div class="text-xs text-slate-400">Wi-Fi &amp; Stopkontak</div>
            <div class="text-xl font-bold text-white mt-1">{{ number_format(($place['wifi_score'] + $place['socket_score']) / 2, 1) }} / 5.0</div>
        </div>
        <div class="rounded-2xl surface-card p-4">
            <div class="text-xs text-slate-400">Nilai Harga</div>
            <div class="text-xl font-bold text-white mt-1">{{ number_format($place['price_value_score'], 1) }} / 5.0</div>
        </div>
    </div>

    <div class="space-y-4">
        <h2 class="text-lg font-bold text-white">Ulasan Pengunjung</h2>

        @foreach($place['reviews'] as $review)
            <article class="rounded-2xl surface-card p-5 space-y-3"
                     x-data="{
                         hasVoted: false,
                         votes: {{ $review['upvotes'] }},
                         toggleVote() {
                             if ($root.roleMode === 'guest') {
                                 $root.authPromptOpen = true;
                                 return;
                             }
                             if (this.hasVoted) {
                                 this.votes--;
                                 this.hasVoted = false;
                             } else {
                                 this.votes++;
                                 this.hasVoted = true;
                             }
                         }
                     }">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="font-semibold text-sm text-white">{{ $review['author'] }}</span>
                        @if($review['verified'])
                            <span class="ml-2 px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-500/15 text-emerald-300">Ulasan Terverifikasi</span>
                        @endif
                    </div>
                    <span class="text-xs font-bold text-amber-400">&#9733; {{ number_format($review['rating'], 1) }}</span>
                </div>

                <p class="text-sm text-slate-200">{{ $review['content'] }}</p>

                <div class="flex items-center justify-between pt-3 border-t border-[#263149]">
                    <button type="button" @click="toggleVote()"
                            :class="hasVoted ? 'border-[#438BFF] bg-[#438BFF]/15 text-[#438BFF]' : 'border-[#263149] text-slate-300'"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-xs font-semibold">
                        <span>Helpful</span>
                        <span x-text="votes"></span>
                    </button>

                    <button type="button"
                            @click="openReport('{{ addslashes($review['content']) }}')"
                            class="text-xs font-medium text-rose-400 hover:underline">
                        Laporkan
                    </button>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
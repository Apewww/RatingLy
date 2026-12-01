@extends('layouts.app')

@section('title', $place->name . ' - RatingLy')

@section('content')
<div class="space-y-6">
    <!-- Header Tempat -->
    <div class="rounded-2xl surface-card p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-1.5">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#438BFF]/15 text-[#438BFF]">
                    {{ $place->category->name ?? 'Kuliner' }}
                </span>
                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-500/15 text-emerald-300">
                    {{ $verifiedPercentage }}% Ulasan Terverifikasi
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-white">{{ $place->name }}</h1>
            <p class="text-sm text-slate-400">{{ $place->address }} &bull; Rentang Harga: {{ $place->price_range }}</p>
        </div>

        <div class="flex items-center gap-3">
            <div class="text-right mr-2">
                <div class="text-2xl font-extrabold text-amber-400">&#9733; {{ number_format((float) $place->avg_total_score, 2) }}</div>
                <div class="text-xs text-slate-400">{{ $reviews->count() }} ulasan</div>
            </div>

            @auth
                <form method="POST" action="{{ route('places.bookmark.toggle', $place->id) }}">
                    @csrf
                    <button type="submit"
                            class="px-4 py-2.5 rounded-xl border border-[#263149] text-xs font-semibold {{ $isBookmarked ? 'text-rose-400 border-rose-500/40 bg-rose-500/10' : 'text-slate-200 hover:border-[#438BFF]' }}">
                        {{ $isBookmarked ? 'Tersimpan di Favorit' : 'Simpan Favorit' }}
                    </button>
                </form>
            @else
                <button type="button" @click="authPromptOpen = true"
                        class="px-4 py-2.5 rounded-xl border border-[#263149] text-xs font-semibold text-slate-200 hover:border-[#438BFF]">
                    Simpan Favorit
                </button>
            @endauth
        </div>
    </div>

    <!-- Ringkasan 4 Kriteria -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl surface-card p-4">
            <div class="text-xs text-slate-400">Rasa Makanan</div>
            <div class="text-xl font-bold text-white mt-1">{{ number_format($avgTaste, 1) }} / 5.0</div>
        </div>
        <div class="rounded-2xl surface-card p-4">
            <div class="text-xs text-slate-400">Suasana</div>
            <div class="text-xl font-bold text-white mt-1">{{ number_format($avgAmbience, 1) }} / 5.0</div>
        </div>
        <div class="rounded-2xl surface-card p-4">
            <div class="text-xs text-slate-400">Wi-Fi &amp; Stopkontak</div>
            <div class="text-xl font-bold text-white mt-1">{{ number_format($avgWifiSocket, 1) }} / 5.0</div>
        </div>
        <div class="rounded-2xl surface-card p-4">
            <div class="text-xs text-slate-400">Nilai Harga</div>
            <div class="text-xl font-bold text-white mt-1">{{ number_format($avgPriceValue, 1) }} / 5.0</div>
        </div>
    </div>

    <!-- Daftar Ulasan Pengunjung -->
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-white">Ulasan Pengunjung</h2>

        @forelse($reviews as $review)
            @php $hasUpvoted = in_array($review->id, $upvotedReviewIds); @endphp
            <article class="rounded-2xl surface-card p-5 space-y-3"
                     x-data="{
                         upvoted: {{ $hasUpvoted ? 'true' : 'false' }},
                         votesCount: {{ $review->upvotes_count }},
                         loading: false,
                         async toggleUpvote() {
                             @guest
                                 authPromptOpen = true;
                                 return;
                             @endguest
                             if (this.loading) return;
                             this.loading = true;
                             try {
                                 const res = await fetch('{{ route('reviews.upvote', $review->id) }}', {
                                     method: 'POST',
                                     headers: {
                                         'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                         'Accept': 'application/json',
                                     }
                                 });
                                 if (res.ok) {
                                     const data = await res.json();
                                     this.upvoted = data.upvoted;
                                     this.votesCount = data.total_votes;
                                 }
                             } finally {
                                 this.loading = false;
                             }
                         }
                     }">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <span class="font-semibold text-sm text-white">{{ $review->user->name ?? 'Pengguna' }}</span>
                        @if($review->verification_status === 'verified')
                            <span class="ml-2 px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-500/15 text-emerald-300">
                                Ulasan Terverifikasi
                            </span>
                        @endif
                    </div>
                    <span class="text-xs font-bold text-amber-400">
                        &#9733; {{ number_format((float) $review->overall_rating, 1) }}
                    </span>
                </div>

                @if($review->multiCriteriaScore)
                    <div class="flex flex-wrap gap-3 text-xs text-slate-300">
                        <span>Rasa: <strong>{{ $review->multiCriteriaScore->taste_score }}</strong></span>
                        <span>Suasana: <strong>{{ $review->multiCriteriaScore->ambience_score }}</strong></span>
                        <span>Wi-Fi/Colokan: <strong>{{ $review->multiCriteriaScore->wifi_socket_score }}</strong></span>
                        <span>Harga: <strong>{{ $review->multiCriteriaScore->price_value_score }}</strong></span>
                    </div>
                @endif

                <p class="text-sm text-slate-200 leading-relaxed">{{ $review->content }}</p>

                <div class="flex items-center justify-between pt-3 border-t border-[#263149]">
                    <button type="button" @click="toggleUpvote()"
                            :class="upvoted ? 'border-[#438BFF] bg-[#438BFF]/15 text-[#438BFF]' : 'border-[#263149] text-slate-300 hover:border-[#438BFF]'"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-xs font-semibold transition">
                        <span>Helpful</span>
                        <span x-text="votesCount"></span>
                    </button>

                    <button type="button"
                            @click="openReport('{{ route('reviews.report', $review->id) }}', {{ json_encode(\Illuminate\Support\Str::limit($review->content, 140)) }})"
                            class="text-xs font-medium text-rose-400 hover:underline">
                        Laporkan
                    </button>
                </div>
            </article>
        @empty
            <div class="rounded-2xl surface-card p-6 text-sm text-slate-400">
                Belum ada ulasan untuk tempat ini.
            </div>
        @endforelse
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Beranda - RatingLy')

@section('content')
<section class="rounded-3xl surface-card p-6 sm:p-10 mb-10">
    <div class="max-w-2xl space-y-4">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-[#438BFF]/15 text-[#438BFF]">
            Temukan &bull; Jelajahi &bull; Berbagi Ulasan
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight">
            Temukan Tempat Terbaik untuk <span class="text-[#438BFF]">Setiap Momenmu</span>
        </h1>
        <p class="text-sm sm:text-base text-slate-300">
            Platform ulasan tempat &amp; kuliner dengan penilaian multi-kriteria dan verifikasi bukti struk.
        </p>

        <form action="{{ route('explore') }}" method="GET" class="flex flex-col sm:flex-row gap-3 pt-2">
            <input type="text" name="q" placeholder="Cari tempat, makanan, atau lokasi..."
                   class="flex-1 rounded-xl bg-[#080B12] border border-[#263149] px-4 py-3 text-sm text-white">
            <button type="submit" class="px-6 py-3 rounded-xl btn-accent text-sm font-semibold text-white">Cari</button>
        </form>

        <div class="flex flex-wrap gap-2 pt-2">
            <a href="{{ route('explore') }}" class="px-3.5 py-1.5 rounded-lg bg-[#080B12] border border-[#263149] text-xs font-medium hover:border-[#438BFF]">Semua</a>
            @foreach($categories as $category)
                <a href="{{ route('explore', ['category' => $category['slug']]) }}"
                   class="px-3.5 py-1.5 rounded-lg bg-[#080B12] border border-[#263149] text-xs font-medium hover:border-[#438BFF]">
                    {{ $category['name'] }}
                </a>
            @endforeach
        </div>
    </div>
</section>

<section>
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-xl font-bold text-white">Rekomendasi Tempat Populer</h2>
            <p class="text-xs text-slate-400">Diurutkan berdasarkan skor agregat terbobot</p>
        </div>
        <a href="{{ route('explore') }}" class="text-xs font-semibold text-[#438BFF] hover:underline">Lihat Semua &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @foreach($popularPlaces as $place)
            <div class="rounded-2xl surface-card p-5 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#438BFF]/15 text-[#438BFF]">{{ $place['category'] }}</span>
                        <span class="text-sm font-bold text-amber-400">&#9733; {{ number_format($place['avg_total_score'], 2) }}</span>
                    </div>
                    <h3 class="text-lg font-bold text-white">{{ $place['name'] }}</h3>
                    <p class="text-xs text-slate-400 mt-1">{{ $place['address'] }}</p>
                    <p class="text-xs text-slate-300 mt-2">Kisaran: Rp {{ $place['price_range'] }}</p>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-[#263149]">
                    <a href="{{ route('places.show', $place['slug']) }}" class="text-xs font-semibold text-[#438BFF] hover:underline">Lihat Detail &rarr;</a>
                    <button type="button" @click="toggleBookmark({{ $place['id'] }})"
                            :class="bookmarkedIds.includes({{ $place['id'] }}) ? 'text-rose-400 border-rose-500/40' : 'text-slate-300 border-[#263149]'"
                            class="px-3 py-1.5 rounded-lg border text-xs font-medium"
                            x-text="bookmarkedIds.includes({{ $place['id'] }}) ? 'Tersimpan' : 'Simpan'"></button>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
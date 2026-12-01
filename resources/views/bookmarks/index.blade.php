@extends('layouts.app')

@section('title', 'Tempat Favorit Tersimpan - RatingLy')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-white">Tempat Favorit Tersimpan</h1>
    <p class="text-sm text-slate-400">Daftar tempat kuliner yang telah Anda simpan.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($places as $place)
        <div class="rounded-2xl surface-card p-5 flex flex-col justify-between gap-4">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#438BFF]/15 text-[#438BFF]">
                        {{ $place->category->name ?? 'Kuliner' }}
                    </span>
                    <span class="text-sm font-bold text-amber-400">
                        &#9733; {{ number_format((float) $place->avg_total_score, 2) }}
                    </span>
                </div>
                <h2 class="text-lg font-bold text-white">{{ $place->name }}</h2>
                <p class="text-xs text-slate-400 mt-1">{{ $place->address }}</p>
                <p class="text-xs text-slate-300 mt-2">Harga: {{ $place->price_range }}</p>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-[#263149]">
                <a href="{{ route('places.show', $place->slug) }}" class="text-xs font-semibold text-[#438BFF] hover:underline">
                    Lihat Detail &rarr;
                </a>

                <form method="POST" action="{{ route('places.bookmark.toggle', $place->id) }}">
                    @csrf
                    <button type="submit"
                            class="px-3 py-1.5 rounded-lg border border-rose-500/40 text-xs font-semibold text-rose-400 hover:bg-rose-500/10">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-full rounded-2xl surface-card p-8 text-center text-sm text-slate-400">
            Anda belum menyimpan tempat favorit apa pun.
            <a href="{{ route('explore') }}" class="text-[#438BFF] font-semibold hover:underline ml-1">Jelajahi tempat</a>
        </div>
    @endforelse
</div>
@endsection
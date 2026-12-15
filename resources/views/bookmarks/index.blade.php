@extends('layouts.app')

@section('title', 'Bookmark Saya')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-lg font-bold text-slate-900">Tempat Favorit Saya</h1>
            <p class="text-xs text-slate-500">Daftar tempat kuliner &amp; spot nugas yang Anda simpan ({{ $places->count() }} tempat).</p>
        </div>
        <a href="{{ route('places.index') }}"
           class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-sm transition-colors self-start sm:self-auto">
            Cari Tempat Lain
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($places as $place)
            <article class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between gap-4">
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                            {{ $place->category->name ?? 'Kuliner' }}
                        </span>
                        <span class="font-mono-score px-2 py-0.5 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                            {{ number_format((float) $place->avg_rating, 2) }}
                        </span>
                    </div>
                    <h2 class="text-base font-bold text-slate-900">{{ $place->name }}</h2>
                    <p class="text-xs text-slate-500">{{ $place->address }}</p>
                    @if($place->price_range)
                        <p class="text-xs font-semibold text-emerald-700 font-mono-score">{{ $place->price_range }}</p>
                    @endif
                </div>

                <div class="flex items-center justify-between gap-2 pt-3 border-t border-slate-100">
                    <a href="{{ route('places.show', $place->id) }}"
                       class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition-colors">
                        Lihat Detail
                    </a>

                    <form method="POST" action="{{ route('places.bookmark', $place->id) }}">
                        @csrf
                        <button type="submit"
                                class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl text-xs font-semibold transition-colors">
                            Hapus Simpan
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white p-10 rounded-2xl border border-dashed border-slate-200 text-center space-y-3">
                <p class="text-sm font-bold text-slate-700">Belum ada tempat tersimpan</p>
                <p class="text-xs text-slate-500">Klik tombol Simpan Favorit pada halaman detail tempat untuk menyimpannya di sini.</p>
                <a href="{{ route('places.index') }}" class="inline-block px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold">
                    Jelajahi Katalog Tempat
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection

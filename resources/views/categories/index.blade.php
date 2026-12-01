@extends('layouts.app')

@section('title', 'Kategori - RatingLy')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-white">Kategori Tempat Kuliner</h1>
    <p class="text-sm text-slate-400">Pilih kategori untuk membuka halaman eksplorasi.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    @foreach($categories as $category)
        <a href="{{ route('explore', ['category' => $category['slug']]) }}"
           class="rounded-2xl surface-card p-6 hover:border-[#438BFF] transition">
            <h2 class="text-lg font-bold text-white">{{ $category['name'] }}</h2>
            <p class="text-xs text-slate-400 mt-1">{{ $category['places_count'] }} tempat tersedia</p>
        </a>
    @endforeach
</div>
@endsection
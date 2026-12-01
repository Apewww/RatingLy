@extends('layouts.app')

@section('title', 'Tentang Kami - RatingLy')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="rounded-2xl surface-card p-6 sm:p-8 space-y-3">
        <h1 class="text-2xl sm:text-3xl font-bold text-white">Tentang RatingLy</h1>
        <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
            RatingLy adalah platform aggregator ulasan tempat kuliner dan spot nongkrong multi-kriteria yang dirancang untuk membantu mahasiswa, pekerja lepas, dan masyarakat umum menemukan tempat makan maupun ruang kerja yang terpercaya berdasarkan pengalaman nyata komunitas.
        </p>
    </div>

    <div class="rounded-2xl surface-card p-6 sm:p-8 space-y-3">
        <h2 class="text-lg font-bold text-white">4 Kriteria &amp; Verifikasi Struk (Bobot 1.5x)</h2>
        <ul class="list-disc list-inside text-sm text-slate-300 space-y-1.5">
            <li><strong>Rasa Makanan/Minuman:</strong> Kualitas rasa menu yang disajikan.</li>
            <li><strong>Kenyamanan Suasana:</strong> Atmosfer tempat, pencahayaan, dan kenyamanan ruang.</li>
            <li><strong>Wi-Fi &amp; Stopkontak:</strong> Ketersediaan koneksi internet dan colokan untuk kebutuhan WFC/nugas.</li>
            <li><strong>Nilai Harga:</strong> Kesuaian harga dengan porsi, kualitas, dan fasilitas.</li>
        </ul>
        <p class="text-xs text-slate-400 pt-2">
            Ulasan yang disertai bukti struk transaksi valid akan memperoleh status terverifikasi dengan bobot skor 1.5x pada perhitungan agregat tempat.
        </p>
    </div>
</div>
@endsection
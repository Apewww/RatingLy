<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $place->name }} - RatingLy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-[#080B12] text-gray-100 antialiased min-h-screen">

    {{-- Top Navbar --}}
    <header class="border-b border-[#263149] bg-[#080B12]/90 backdrop-blur sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2 font-bold text-xl text-white">
                <span class="text-[#438BFF]">★</span> RatingLy
            </a>
            <nav class="hidden md:flex items-center gap-6 text-sm text-gray-300">
                <a href="{{ url('/') }}" class="hover:text-white">Beranda</a>
                <a href="{{ route('places.index') }}" class="text-[#438BFF] font-medium">Eksplorasi</a>
            </nav>
            <div class="flex items-center gap-3">
                @auth
                    <span class="text-sm text-gray-300">{{ auth()->user()->name }}</span>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm rounded-lg border border-[#263149] hover:bg-[#101624]">Masuk</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Breadcrumb --}}
        <nav class="text-xs text-gray-400 mb-6 flex items-center gap-2">
            <a href="{{ url('/') }}" class="hover:text-white">Beranda</a>
            <span>/</span>
            <a href="{{ route('places.index') }}" class="hover:text-white">{{ $place->category->name ?? 'Kategori' }}</a>
            <span>/</span>
            <span class="text-gray-200">{{ $place->name }}</span>
        </nav>

        {{-- Hero Section: Galeri Foto + Info Utama --}}
        @php
            $allPhotos = collect([$place->cover_image])
                ->merge($place->gallery ?? [])
                ->filter()
                ->values();
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-8">
            {{-- Kolom Kiri: Galeri Foto --}}
            <div class="lg:col-span-6" x-data="{ activePhoto: '{{ $allPhotos->first() ? asset('storage/' . $allPhotos->first()) : 'https://placehold.co/800x500/101624/438BFF?text=No+Image' }}' }">
                <div class="relative rounded-2xl overflow-hidden border border-[#263149] bg-[#101624] aspect-[16/10]">
                    <img :src="activePhoto" alt="{{ $place->name }}" class="w-full h-full object-cover">
                    <span class="absolute top-3 left-3 bg-[#080B12]/80 backdrop-blur px-3 py-1 rounded-lg text-xs border border-[#263149]">
                        📷 {{ $allPhotos->count() }} Foto
                    </span>
                </div>

                @if($allPhotos->count() > 1)
                    <div class="grid grid-cols-5 gap-2.5 mt-3">
                        @foreach($allPhotos->take(5) as $photo)
                            @php $photoUrl = asset('storage/' . $photo); @endphp
                            <button type="button"
                                    @click="activePhoto = '{{ $photoUrl }}'"
                                    :class="activePhoto === '{{ $photoUrl }}' ? 'ring-2 ring-[#438BFF]' : 'opacity-70 hover:opacity-100'"
                                    class="rounded-xl overflow-hidden border border-[#263149] aspect-square bg-[#101624] transition">
                                <img src="{{ $photoUrl }}" alt="Thumbnail" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Kolom Kanan: Detail Tempat & Rating Breakdown --}}
            <div class="lg:col-span-6 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h1 class="text-3xl font-bold text-white flex items-center gap-2">
                                {{ $place->name }}
                                @if($verifiedPercentage >= 50)
                                    <span class="text-xs bg-blue-500/20 text-blue-400 px-2.5 py-0.5 rounded-full border border-blue-500/30">✓ Terverifikasi</span>
                                @endif
                            </h1>
                            <div class="flex flex-wrap items-center gap-3 mt-2 text-sm">
                                <span class="text-yellow-400 font-bold text-lg">★ {{ number_format($place->avg_total_score ?? $place->avg_rating ?? 0, 1) }}</span>
                                <span class="text-gray-400">/ 5.0 ({{ $totalReviews }} ulasan)</span>
                                <span class="bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 px-2.5 py-0.5 rounded-full text-xs font-medium">
                                    ✓ {{ $verifiedPercentage }}% Ulasan Terverifikasi
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Tag Kategori --}}
                    <div class="flex flex-wrap gap-2 mt-4">
                        @if($place->category)
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-[#438BFF]/15 text-[#438BFF] border border-[#438BFF]/30">
                                {{ $place->category->name }}
                            </span>
                        @endif
                        @if($place->city)
                            <span class="px-3 py-1 rounded-full text-xs bg-[#101624] text-gray-300 border border-[#263149]">
                                {{ $place->city }}
                            </span>
                        @endif
                    </div>

                    {{-- Alamat, Jam Operasional, Kisaran Harga --}}
                    <div class="mt-4 space-y-2 text-sm text-gray-300">
                        <p class="flex items-center gap-2">
                            <span class="text-[#438BFF]">📍</span> {{ $place->address }}
                        </p>
                        <div class="flex flex-wrap items-center gap-4">
                            @if($place->operational_hours)
                                <span class="flex items-center gap-1.5">
                                    <span class="text-emerald-400">🕒</span> {{ $place->operational_hours }}
                                </span>
                            @endif
                            @if($place->price_range)
                                <span class="flex items-center gap-1.5">
                                    <span class="text-amber-400">💵</span> {{ $place->price_range }}
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Diagram Rating 4 Kriteria + Ringkasan Bintang --}}
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mt-6">
                        {{-- Rating Per Kriteria --}}
                        <div class="md:col-span-7 bg-[#101624] border border-[#263149] rounded-xl p-4">
                            <h3 class="text-sm font-semibold text-white mb-3">Rating per Kriteria</h3>
                            <div class="space-y-3 text-xs">
                                @php
                                    $criteriaLabels = [
                                        ['label' => 'Rasa Makanan', 'score' => $criteriaAverages['taste'], 'color' => 'bg-blue-500'],
                                        ['label' => 'Suasana', 'score' => $criteriaAverages['ambience'], 'color' => 'bg-indigo-500'],
                                        ['label' => 'Wi-Fi & Stopkontak', 'score' => $criteriaAverages['wifi_socket'], 'color' => 'bg-cyan-400'],
                                        ['label' => 'Nilai Harga', 'score' => $criteriaAverages['price_value'], 'color' => 'bg-amber-400'],
                                    ];
                                @endphp
                                @foreach($criteriaLabels as $item)
                                    <div>
                                        <div class="flex justify-between mb-1 text-gray-300">
                                            <span>{{ $item['label'] }}</span>
                                            <span class="font-semibold text-white">{{ number_format($item['score'], 1) }}</span>
                                        </div>
                                        <div class="w-full bg-[#080B12] rounded-full h-1.5">
                                            <div class="{{ $item['color'] }} h-1.5 rounded-full" style="width: {{ ($item['score'] / 5) * 100 }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Rating Keseluruhan --}}
                        <div class="md:col-span-5 bg-[#101624] border border-[#263149] rounded-xl p-4 flex flex-col justify-between">
                            <h3 class="text-sm font-semibold text-white mb-2">Rating Keseluruhan</h3>
                            <div class="flex items-center gap-3 my-1">
                                <div class="w-14 h-14 rounded-full border-4 border-[#438BFF] flex items-center justify-center font-bold text-lg text-white">
                                    {{ number_format($place->avg_total_score ?? $place->avg_rating ?? 0, 1) }}
                                </div>
                                <div class="text-xs text-gray-400">
                                    <div class="text-yellow-400 text-sm">★★★★★</div>
                                    <span>({{ $totalReviews }} ulasan)</span>
                                </div>
                            </div>
                            <div class="space-y-1 text-[11px] text-gray-400 mt-2">
                                @foreach($ratingDistribution as $star => $pct)
                                    <div class="flex items-center gap-2">
                                        <span class="w-5">{{ $star }}★</span>
                                        <div class="flex-1 bg-[#080B12] h-1.5 rounded-full">
                                            <div class="bg-amber-400 h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
                                        </div>
                                        <span class="w-7 text-right">{{ $pct }}%</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Fasilitas Tempat --}}
                    @if(!empty($place->facilities))
                        <div class="flex flex-wrap gap-2 mt-4">
                            @foreach($place->facilities as $facility)
                                <span class="px-3 py-1.5 rounded-lg bg-[#101624] border border-[#263149] text-xs text-gray-200">
                                    ✦ {{ $facility }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Tombol Aksi (Tulis Ulasan & Simpan Favorit) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-6">
                    @auth
                        <a href="{{ route('places.reviews.create', $place->id) }}"
                           class="w-full py-3 px-4 rounded-xl font-semibold text-sm text-center text-white bg-gradient-to-r from-[#438BFF] to-[#7957FF] hover:opacity-95 transition">
                            ✎ Tulis Ulasan
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="w-full py-3 px-4 rounded-xl font-semibold text-sm text-center text-white bg-gradient-to-r from-[#438BFF] to-[#7957FF] hover:opacity-95 transition">
                            ✎ Masuk untuk Tulis Ulasan
                        </a>
                    @endauth

                    <form action="{{ route('places.bookmark', $place->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full py-3 px-4 rounded-xl font-semibold text-sm border border-[#263149] bg-[#101624] hover:border-[#438BFF] transition">
                            {{ $isBookmarked ? '★ Tersimpan di Favorit' : '☆ Simpan Favorit' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Bagian Bawah: Feed Ulasan (Kiri) + Peta Lokasi & Info Tambahan (Kanan) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Kolom Kiri: Deskripsi & Daftar Ulasan --}}
            <div class="lg:col-span-8 space-y-6">
                @if($place->description)
                    <div class="bg-[#101624] border border-[#263149] rounded-2xl p-6">
                        <h2 class="text-lg font-semibold text-white mb-2">Tentang {{ $place->name }}</h2>
                        <p class="text-sm text-gray-300 leading-relaxed">{{ $place->description }}</p>
                    </div>
                @endif

                <div class="space-y-4">
                    <h2 class="text-xl font-bold text-white">Ulasan Pengunjung ({{ $totalReviews }})</h2>

                    @forelse($place->reviews as $review)
                        <article class="bg-[#101624] border border-[#263149] rounded-2xl p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[#438BFF]/20 text-[#438BFF] font-bold flex items-center justify-center">
                                        {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-white text-sm">{{ $review->user->name ?? 'Pengguna' }}</span>
                                            @if($review->status === 'verified')
                                                <span class="text-[11px] bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 px-2 py-0.5 rounded-full">
                                                    ✓ Ulasan Terverifikasi
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-gray-400 mt-0.5">
                                            <span class="text-yellow-400 font-semibold">★ {{ number_format($review->overall_rating, 1) }}</span>
                                            · {{ $review->created_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($review->criteriaScore)
                                <div class="flex flex-wrap gap-3 text-xs text-gray-400 mt-3 pb-3 border-b border-[#263149]">
                                    <span>Rasa: <strong class="text-gray-200">{{ $review->criteriaScore->taste_score }}</strong></span>
                                    <span>Suasana: <strong class="text-gray-200">{{ $review->criteriaScore->ambience_score }}</strong></span>
                                    <span>Wi-Fi: <strong class="text-gray-200">{{ $review->criteriaScore->wifi_socket_score }}</strong></span>
                                    <span>Harga: <strong class="text-gray-200">{{ $review->criteriaScore->price_value_score }}</strong></span>
                                </div>
                            @endif

                            <p class="text-sm text-gray-200 mt-3 leading-relaxed">{{ $review->content }}</p>

                            {{-- Foto Ulasan (Non-struk) --}}
                            @php
                                $reviewPhotos = $review->media->where('media_type', '!=', 'receipt');
                            @endphp
                            @if($reviewPhotos->isNotEmpty())
                                <div class="flex gap-2 mt-3 overflow-x-auto">
                                    @foreach($reviewPhotos as $media)
                                        <img src="{{ asset('storage/' . $media->file_path) }}"
                                             alt="Foto ulasan"
                                             class="w-20 h-20 rounded-lg object-cover border border-[#263149]">
                                    @endforeach
                                </div>
                            @endif

                            {{-- Aksi Sosial Member (Upvote Helpful & Report Review) --}}
                            <div class="mt-4 pt-3 border-t border-[#263149] flex flex-wrap items-center justify-between gap-2 text-xs">
                                @auth
                                    <form method="POST" action="{{ route('reviews.upvote', $review->id) }}">
                                        @csrf
                                        @php
                                            $hasUpvoted = $review->upvotes->contains('user_id', auth()->id());
                                        @endphp
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg border transition {{ $hasUpvoted ? 'border-[#438BFF] bg-[#438BFF]/15 text-[#438BFF]' : 'border-[#263149] text-gray-300 hover:border-[#438BFF]' }}">
                                            Helpful ({{ $review->upvotes->count() }})
                                        </button>
                                    </form>

                                    <details class="relative">
                                        <summary class="list-none cursor-pointer px-3 py-1.5 rounded-lg border border-[#263149] text-gray-400 hover:text-rose-400 hover:border-rose-500/40 transition">
                                            Laporkan Ulasan
                                        </summary>
                                        <form method="POST" action="{{ route('reviews.report', $review->id) }}"
                                              class="mt-2 p-3 rounded-xl bg-[#080B12] border border-[#263149] space-y-2 w-72">
                                            @csrf
                                            <select name="reason" required class="w-full rounded-lg bg-[#101624] border border-[#263149] px-2.5 py-1.5 text-xs text-white">
                                                <option value="">-- Pilih alasan --</option>
                                                <option value="Spam atau Promosi Berlebihan">Spam atau Promosi Berlebihan</option>
                                                <option value="Informasi Palsu atau Menyesatkan">Informasi Palsu atau Menyesatkan</option>
                                                <option value="Ujaran Kebencian atau SARA">Ujaran Kebencian atau SARA</option>
                                                <option value="Konten Kasar atau Tidak Pantas">Konten Kasar atau Tidak Pantas</option>
                                                <option value="Bukti Struk Tidak Relevan">Bukti Struk Tidak Relevan</option>
                                            </select>
                                            <input type="text" name="notes" placeholder="Catatan opsional..."
                                                   class="w-full rounded-lg bg-[#101624] border border-[#263149] px-2.5 py-1.5 text-xs text-white">
                                            <button type="submit" class="w-full py-1.5 rounded-lg bg-rose-600 hover:bg-rose-500 text-white font-semibold">
                                                Kirim Laporan
                                            </button>
                                        </form>
                                    </details>
                                @else
                                    <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg border border-[#263149] text-gray-300 hover:border-[#438BFF]">
                                        Helpful ({{ $review->upvotes->count() }})
                                    </a>
                                @endauth
                            </div>
                        </article>
                    @empty
                        <div class="bg-[#101624] border border-[#263149] rounded-2xl p-8 text-center text-gray-400 text-sm">
                            Belum ada ulasan untuk tempat ini. Jadilah yang pertama memberikan ulasan!
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Kolom Kanan: Peta Lokasi, Info Tambahan, & Jam Operasional --}}
            <div class="lg:col-span-4 space-y-6">
                {{-- Kartu Peta Lokasi --}}
                <div class="bg-[#101624] border border-[#263149] rounded-2xl p-5">
                    <h3 class="text-base font-semibold text-white mb-3">Lokasi</h3>

                    @if($place->latitude && $place->longitude)
                        <div id="place-map" class="w-full h-48 rounded-xl overflow-hidden border border-[#263149] mb-3 z-10"></div>
                        <a href="https://www.google.com/maps?q={{ $place->latitude }},{{ $place->longitude }}"
                           target="_blank"
                           rel="noopener"
                           class="block w-full text-center py-2.5 px-4 rounded-xl text-xs font-medium text-[#438BFF] border border-[#438BFF]/40 hover:bg-[#438BFF]/10 transition">
                            Buka di Google Maps ↗
                        </a>
                    @else
                        <p class="text-xs text-gray-400">Koordinat lokasi belum tersedia.</p>
                    @endif
                </div>

                {{-- Informasi Tambahan --}}
                <div class="bg-[#101624] border border-[#263149] rounded-2xl p-5 space-y-3">
                    <h3 class="text-base font-semibold text-white">Informasi Tambahan</h3>
                    <div class="text-xs text-gray-300 space-y-2">
                        <p>📞 {{ $place->phone ?? 'Belum tersedia' }}</p>
                        <p>📍 {{ $place->address }}</p>
                    </div>
                </div>

                {{-- Jam Operasional --}}
                <div class="bg-[#101624] border border-[#263149] rounded-2xl p-5">
                    <h3 class="text-base font-semibold text-white mb-2">Jam Operasional</h3>
                    <p class="text-xs text-gray-300">{{ $place->operational_hours ?? 'Informasi jam buka belum diatur.' }}</p>
                </div>
            </div>
        </div>
    </main>

    {{-- Inisialisasi Peta Leaflet.js --}}
    @if($place->latitude && $place->longitude)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const lat = {{ $place->latitude }};
                const lng = {{ $place->longitude }};
                const map = L.map('place-map').setView([lat, lng], 15);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                L.marker([lat, lng]).addTo(map)
                    .bindPopup(@json($place->name))
                    .openPopup();
            });
        </script>
    @endif

</body>
</html>
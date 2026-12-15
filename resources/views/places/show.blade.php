@extends('layouts.app')

@section('title', $place->name)

@section('content')
    @php
        $photoUrls = collect([$place->cover_image_url])
            ->merge($place->gallery_urls)
            ->filter()
            ->values()
            ->all();
        $hasCoordinates = filled($place->latitude) && filled($place->longitude);
        $overallRating = (float) ($overallRating ?? $place->avg_rating ?? 0);
    @endphp

    <div class="space-y-6">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-[#71717A]">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-1 hover:text-[#09090B]">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                Beranda
            </a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('places.index') }}" class="hover:text-[#09090B]">Katalog</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page" class="font-medium text-[#09090B]">{{ $place->name }}</span>
        </nav>

        <section class="grid grid-cols-1 items-start gap-5 lg:grid-cols-12">
            <div class="space-y-2.5 lg:col-span-7" x-data="{ activePhoto: @js($photoUrls[0] ?? null) }">
                <div class="relative aspect-[16/10] overflow-hidden rounded-xl border border-[#E4E4E7] bg-[#F4F4F5]">
                    @if($photoUrls)
                        <img x-show="activePhoto"
                             :src="activePhoto"
                             alt="{{ $place->name }}"
                             class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center text-[#A1A1AA]">
                            <i data-lucide="camera" class="h-10 w-10" aria-hidden="true"></i>
                            <span class="sr-only">Foto tempat belum tersedia</span>
                        </div>
                    @endif
                    <div class="absolute left-3 top-3 flex flex-wrap items-center gap-1.5">
                        @if($place->category)
                            <span class="rounded-md border border-white/70 bg-white/95 px-2.5 py-1 text-[11px] font-medium text-[#09090B] shadow-xs">
                                {{ $place->category->name }}
                            </span>
                        @endif
                        @if($verifiedPercentage > 0)
                            <span class="inline-flex items-center gap-1 rounded-md border border-emerald-200 bg-emerald-50/95 px-2.5 py-1 text-[11px] font-medium text-emerald-700 shadow-xs">
                                <i data-lucide="shield-check" class="h-3 w-3"></i>
                                {{ $verifiedPercentage }}% terverifikasi
                            </span>
                        @endif
                    </div>
                    @if($photoUrls)
                        <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-md border border-white/70 bg-white/95 px-2.5 py-1 text-[11px] font-medium text-[#09090B] shadow-xs">
                            <i data-lucide="camera" class="h-3.5 w-3.5"></i>
                            {{ count($photoUrls) }} foto
                        </span>
                    @endif
                </div>

                @if(count($photoUrls) > 1)
                    <div class="grid grid-cols-4 gap-2 sm:grid-cols-5">
                        @foreach($photoUrls as $index => $photoUrl)
                            <button type="button"
                                    @click="activePhoto = @js($photoUrl)"
                                    :class="activePhoto === @js($photoUrl) ? 'border-[#09090B] ring-1 ring-[#09090B]' : 'border-[#E4E4E7] opacity-75 hover:opacity-100'"
                                    aria-label="Tampilkan foto {{ $index + 1 }}"
                                    class="aspect-square overflow-hidden rounded-lg border transition">
                                <img src="{{ $photoUrl }}" alt="{{ $place->name }} - foto {{ $index + 1 }}" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="space-y-5 rounded-xl border border-[#E4E4E7] bg-white p-5 shadow-xs sm:p-6 lg:col-span-5">
                <div class="space-y-2">
                    <p class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
                        {{ $place->category->name ?? 'Tempat kuliner' }}@if($place->city) · {{ $place->city }}@endif
                    </p>
                    <h1 class="text-2xl font-semibold tracking-tight text-[#09090B]">{{ $place->name }}</h1>
                    @if($place->description)
                        <p class="text-sm leading-relaxed text-[#52525B]">{{ $place->description }}</p>
                    @endif
                </div>

                <div class="space-y-3 border-y border-[#E4E4E7] py-4 text-sm text-[#27272A]">
                    <div class="flex items-start gap-2.5">
                        <i data-lucide="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-[#71717A]"></i>
                        <span>{{ $place->address }}</span>
                    </div>
                    @if($place->operational_hours)
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="clock" class="h-4 w-4 shrink-0 text-[#71717A]"></i>
                            <span>{{ $place->operational_hours }}</span>
                        </div>
                    @endif
                    @if($place->price_range)
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="wallet" class="h-4 w-4 shrink-0 text-[#71717A]"></i>
                            <span>{{ $place->price_range }} <span class="text-[#71717A]">/ orang</span></span>
                        </div>
                    @endif
                    @if($place->phone)
                        <a href="tel:{{ $place->phone }}" class="inline-flex items-center gap-2.5 text-[#52525B] hover:text-[#09090B]">
                            {{ $place->phone }}
                        </a>
                    @endif
                </div>

                @if(!empty($place->facilities))
                    <div class="space-y-2">
                        <h2 class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Fasilitas tersedia</h2>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($place->facilities as $facility)
                                <span class="rounded-md border border-[#E4E4E7] bg-[#FAFAFA] px-2.5 py-1 text-xs text-[#52525B]">
                                    {{ $facility }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                    @auth
                        <form method="POST" action="{{ route('places.bookmark', $place->id) }}">
                            @csrf
                            <button type="submit"
                                    class="inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-md border border-[#E4E4E7] bg-white px-3 text-sm font-medium text-[#09090B] transition hover:bg-[#F4F4F5]">
                                <i data-lucide="bookmark" class="h-4 w-4"></i>
                                {{ $isBookmarked ? 'Tersimpan' : 'Simpan tempat' }}
                            </button>
                        </form>
                        <a href="{{ route('places.reviews.create', $place->id) }}"
                           class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md bg-[#18181B] px-3 text-sm font-medium text-white transition hover:bg-[#27272A]">
                            <i data-lucide="pen-line" class="h-4 w-4"></i>
                            Tulis ulasan
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md border border-[#E4E4E7] bg-white px-3 text-sm font-medium text-[#09090B] transition hover:bg-[#F4F4F5]">
                            <i data-lucide="bookmark" class="h-4 w-4"></i>
                            Masuk untuk menyimpan
                        </a>
                        <a href="{{ route('login') }}"
                           class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md bg-[#18181B] px-3 text-sm font-medium text-white transition hover:bg-[#27272A]">
                            <i data-lucide="pen-line" class="h-4 w-4"></i>
                            Tulis ulasan
                        </a>
                    @endauth
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 items-start gap-5 border-t border-[#E4E4E7] pt-5 lg:grid-cols-12">
            <aside class="space-y-5 lg:sticky lg:top-20 lg:col-span-4">
                <div class="space-y-4 rounded-xl border border-[#E4E4E7] bg-white p-5 shadow-xs">
                    <div>
                        <p class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Skor agregat terverifikasi</p>
                        <div class="mt-1 flex items-baseline gap-2">
                            <span class="font-mono-tabular text-4xl font-semibold text-[#09090B]">
                                {{ $totalReviews > 0 ? number_format($overallRating, 2) : '—' }}
                            </span>
                            <span class="font-mono-tabular text-sm text-[#71717A]">/ 5.00</span>
                        </div>
                        <p class="mt-1 text-xs text-[#71717A]">{{ $totalReviews }} ulasan komunitas</p>
                    </div>

                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3">
                        <div class="flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                            <i data-lucide="shield-check" class="h-4 w-4 shrink-0"></i>
                            {{ $verifiedPercentage }}% ulasan terverifikasi
                        </div>
                        <p class="mt-1 text-[11px] text-emerald-700">Ulasan dengan struk valid memiliki bobot 1.5×.</p>
                    </div>

                    <div class="space-y-3 border-t border-[#E4E4E7] pt-4">
                        @php
                            $criteria = [
                                ['label' => 'Rasa', 'score' => $criteriaAverages['taste']],
                                ['label' => 'Suasana', 'score' => $criteriaAverages['ambience']],
                                ['label' => 'Wi-Fi & stopkontak', 'score' => $criteriaAverages['wifi_socket']],
                                ['label' => 'Nilai harga', 'score' => $criteriaAverages['price_value']],
                            ];
                        @endphp
                        @foreach($criteria as $item)
                            @php $score = max(0, min(5, (float) $item['score'])); @endphp
                            <div>
                                <div class="mb-1 flex items-center justify-between gap-2 text-xs">
                                    <span class="text-[#52525B]">{{ $item['label'] }}</span>
                                    <span class="font-mono-tabular font-medium text-[#09090B]">{{ number_format($score, 1) }}</span>
                                </div>
                                <div class="h-1.5 overflow-hidden rounded-full bg-[#F4F4F5]" role="progressbar"
                                     aria-label="Skor {{ $item['label'] }}"
                                     aria-valuemin="0" aria-valuemax="5" aria-valuenow="{{ $score }}">
                                    <div class="h-full rounded-full bg-[#B84A27]" style="width: {{ ($score / 5) * 100 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($hasCoordinates || $place->maps_url)
                    <div class="space-y-3 rounded-xl border border-[#E4E4E7] bg-white p-5 shadow-xs">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-sm font-semibold text-[#09090B]">Lokasi</h2>
                            @if($place->maps_url)
                                <a href="{{ $place->maps_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1 text-xs font-medium text-[#52525B] hover:text-[#09090B]">
                                    Buka peta
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                </a>
                            @endif
                        </div>
                        @if($hasCoordinates)
                            <div id="place-map" class="z-0 h-48 overflow-hidden rounded-lg border border-[#E4E4E7]"
                                 role="img" aria-label="Peta lokasi {{ $place->name }}"></div>
                            <p class="font-mono-tabular text-[10px] text-[#71717A]">
                                {{ $place->latitude }}, {{ $place->longitude }}
                            </p>
                        @endif
                    </div>
                @endif
            </aside>

            <div class="space-y-5 lg:col-span-8">
                @if($place->description)
                    <article class="space-y-2 rounded-xl border border-[#E4E4E7] bg-white p-5 shadow-xs">
                        <h2 class="text-base font-semibold text-[#09090B]">Tentang {{ $place->name }}</h2>
                        <p class="text-sm leading-relaxed text-[#52525B]">{{ $place->description }}</p>
                    </article>
                @endif

                @include('components.review-list', [
                    'reviews' => $reviews ?? $place->reviews,
                    'place' => $place,
                    'activeStatus' => $activeStatus ?? 'all',
                    'activeSort' => $activeSort ?? 'latest',
                ])
            </div>
        </section>
    </div>
@endsection

@if($hasCoordinates)
    @push('head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <script defer src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const mapElement = document.getElementById('place-map');
                if (!mapElement || !window.L) return;

                const latitude = @js((float) $place->latitude);
                const longitude = @js((float) $place->longitude);
                const map = L.map(mapElement).setView([latitude, longitude], 15);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                L.marker([latitude, longitude])
                    .addTo(map)
                    .bindPopup(@js($place->name));
            });
        </script>
    @endpush
@endif

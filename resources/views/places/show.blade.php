@extends('layouts.app')

@section('title', $place->name)

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush

@section('content')
@php
    $allPhotos = collect([$place->cover_image])
        ->merge($place->gallery ?? [])
        ->filter()
        ->map(fn ($p) => str_starts_with($p, 'http') ? $p : asset('storage/' . ltrim($p, '/')))
        ->values();

    $overallScore = (float) ($place->avg_rating ?: $place->avg_total_score ?: 0);
@endphp

<div
    class="space-y-6"
    x-data="{
        activePhoto: '{{ $allPhotos->first() ?? '' }}',
        reviewFilter: 'all',
        copied: false,
        copyAddress() {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(@js($place->address));
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            }
        }
    }"
>
    <!-- Breadcrumb (1:1 ratingly-web renderPlaceDetailView) -->
    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[#71717A]">
        <div class="flex items-center gap-1.5">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-[#09090B] font-medium hover:text-[#B84A27]">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                Beranda
            </a>
            <span>/</span>
            <a href="{{ route('places.index') }}" class="hover:text-[#09090B]">Katalog</a>
            <span>/</span>
            <span class="text-[#09090B] font-medium">{{ $place->name }}</span>
        </div>
    </div>

    <!-- Top Hero Section: Gallery (7 cols) + Info Card (5 cols) -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left: Gallery -->
        <div class="lg:col-span-7 space-y-2.5">
            <div class="relative h-64 sm:h-80 rounded-xl overflow-hidden border border-[#E4E4E7] bg-[#F4F4F5]">
                @if($allPhotos->isNotEmpty())
                    <img :src="activePhoto" alt="{{ $place->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center text-[#71717A]">
                        <i data-lucide="coffee" class="w-10 h-10 mb-2"></i>
                        <span class="font-mono-tabular text-xs uppercase">{{ $place->name }}</span>
                    </div>
                @endif

                <div class="absolute top-3 left-3 flex items-center gap-1.5">
                    <x-admin.badge variant="ink">{{ $place->category->name ?? 'Kuliner' }}</x-admin.badge>
                    @if($verifiedPercentage > 0)
                        <x-admin.badge variant="verified" class="bg-[#ECFDF5]/95">
                            <i data-lucide="shield-check" class="w-3 h-3"></i>
                            {{ $verifiedPercentage }}% Verified
                        </x-admin.badge>
                    @endif
                </div>
            </div>

            @if($allPhotos->count() > 1)
                <div class="grid grid-cols-4 sm:grid-cols-5 gap-2.5">
                    @foreach($allPhotos->take(5) as $photoUrl)
                        <button
                            type="button"
                            @click="activePhoto = '{{ $photoUrl }}'"
                            :class="activePhoto === '{{ $photoUrl }}' ? 'border-[#18181B] ring-1 ring-[#18181B]' : 'border-[#E4E4E7] opacity-75 hover:opacity-100'"
                            class="h-20 rounded-lg overflow-hidden border transition-all cursor-pointer bg-[#F4F4F5]"
                        >
                            <img src="{{ $photoUrl }}" alt="{{ $place->name }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right: Place Info Card -->
        <div class="lg:col-span-5 bg-white border border-[#E4E4E7] rounded-xl p-5 sm:p-6 space-y-5">
            <div class="space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono-tabular text-[11px] uppercase tracking-wider text-[#71717A]">
                        {{ $place->category->name ?? 'Kuliner' }} · {{ $place->city ?? 'Bandung' }}
                    </span>
                    <x-admin.badge variant="verified">Buka Hari Ini</x-admin.badge>
                </div>
                <h1 class="text-2xl font-semibold tracking-tight text-[#09090B]">{{ $place->name }}</h1>
                @if($place->description)
                    <p class="text-xs sm:text-sm text-[#52525B] leading-relaxed">{{ $place->description }}</p>
                @endif
            </div>

            <div class="space-y-2.5 pt-3 border-t border-[#E4E4E7] text-xs text-[#27272A]">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-start gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4 text-[#71717A] shrink-0 mt-0.5"></i>
                        <span>{{ $place->address }}</span>
                    </div>
                    <button
                        type="button"
                        @click="copyAddress()"
                        title="Salin alamat"
                        class="p-1 rounded hover:bg-[#F4F4F5] text-[#71717A] hover:text-[#09090B] shrink-0 cursor-pointer"
                    >
                        <i x-show="!copied" data-lucide="copy" class="w-3.5 h-3.5"></i>
                        <i x-show="copied" x-cloak data-lucide="check" class="w-3.5 h-3.5 text-[#047857]"></i>
                    </button>
                </div>
                @if($place->operational_hours)
                    <div class="flex items-center gap-2">
                        <i data-lucide="clock" class="w-4 h-4 text-[#71717A] shrink-0"></i>
                        <span class="font-mono-tabular">{{ $place->operational_hours }}</span>
                    </div>
                @endif
                @if($place->price_range)
                    <div class="flex items-center gap-2">
                        <i data-lucide="wallet" class="w-4 h-4 text-[#71717A] shrink-0"></i>
                        <span class="font-mono-tabular font-medium">{{ $place->price_range }}</span>
                    </div>
                @endif
                @if($place->phone)
                    <div class="flex items-center gap-2">
                        <i data-lucide="phone" class="w-4 h-4 text-[#71717A] shrink-0"></i>
                        <span class="font-mono-tabular">{{ $place->phone }}</span>
                    </div>
                @endif
            </div>

            @if(! empty($place->facilities))
                <div class="space-y-2 pt-3 border-t border-[#E4E4E7]">
                    <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Fasilitas Tersedia</div>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($place->facilities as $fac)
                            <x-admin.badge variant="neutral">{{ $fac }}</x-admin.badge>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-2 gap-2.5 pt-2">
                @auth
                    <form action="{{ route('places.bookmark', $place->id) }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-1.5 w-full h-9 px-4 rounded-md text-xs font-medium border transition-colors cursor-pointer {{ $isBookmarked ? 'bg-[#18181B] text-white border-[#18181B] hover:bg-[#27272A]' : 'bg-white text-[#09090B] border-[#E4E4E7] hover:bg-[#F4F4F5]' }}"
                        >
                            <i data-lucide="bookmark" class="w-3.5 h-3.5 {{ $isBookmarked ? 'fill-white' : '' }}"></i>
                            {{ $isBookmarked ? 'Tersimpan' : 'Simpan' }}
                        </button>
                    </form>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center justify-center gap-1.5 w-full h-9 px-4 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] transition-colors"
                    >
                        <i data-lucide="bookmark" class="w-3.5 h-3.5"></i>
                        Simpan
                    </a>
                @endauth

                <a
                    href="{{ auth()->check() ? route('places.reviews.create', $place->id) : route('login') }}"
                    class="inline-flex items-center justify-center gap-1.5 w-full h-9 px-4 rounded-md text-xs font-medium bg-[#B84A27] text-white hover:bg-[#9A3B1D] border border-[#B84A27] transition-colors"
                >
                    <i data-lucide="pen-line" class="w-3.5 h-3.5"></i>
                    Tulis Ulasan
                </a>
            </div>
        </div>
    </section>

    <!-- Bottom Section: Score & Map (4 cols sticky) + Reviews Feed (8 cols) -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start pt-4 border-t border-[#E4E4E7]">
        <!-- Left 4 cols: Score Breakdown + Map -->
        <div class="lg:col-span-4 space-y-5 lg:sticky lg:top-20">
            <div class="bg-white border border-[#E4E4E7] rounded-xl p-5 space-y-5">
                <div class="space-y-1">
                    <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">SKOR AGREGAT TERBOBOT</div>
                    <div class="flex items-baseline gap-2">
                        <span class="font-mono-tabular text-4xl font-semibold text-[#09090B]">
                            {{ $overallScore > 0 ? number_format($overallScore, 2) : '—' }}
                        </span>
                        <span class="font-mono-tabular text-sm text-[#71717A]">/ 5.00</span>
                    </div>
                </div>

                <div class="rounded-lg bg-[#ECFDF5] border border-[#A7F3D0] p-3 space-y-1">
                    <div class="flex items-center gap-1.5 text-xs font-semibold text-[#047857]">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                        {{ $verifiedPercentage }}% Ulasan Verified (Bobot 1.5x)
                    </div>
                    <p class="text-[11px] text-[#047857]/80">
                        {{ $verifiedCount ?? 0 }} dari {{ $totalReviews }} ulasan menyertakan bukti struk tervalidasi Admin.
                    </p>
                </div>

                <div class="space-y-2.5">
                    <x-admin.criteria-meter label="Rasa" :value="$criteriaAverages['taste']" icon="utensils" />
                    <x-admin.criteria-meter label="Suasana" :value="$criteriaAverages['ambience']" icon="armchair" />
                    <x-admin.criteria-meter label="Wi-Fi & Colokan" :value="$criteriaAverages['wifi_socket']" icon="wifi" />
                    <x-admin.criteria-meter label="Nilai Harga" :value="$criteriaAverages['price_value']" icon="tag" />
                </div>

                @if($totalReviews > 0)
                    <div class="pt-3 border-t border-[#E4E4E7] space-y-1.5">
                        <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Distribusi Rating</div>
                        @foreach($ratingDistribution as $star => $pct)
                            <div class="flex items-center gap-2 font-mono-tabular text-[11px] text-[#52525B]">
                                <span class="w-5">{{ $star }}★</span>
                                <div class="flex-1 h-1.5 bg-[#F4F4F5] rounded-full overflow-hidden">
                                    <div class="h-full bg-[#18181B] rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="w-8 text-right">{{ $pct }}%</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Interactive Map Card -->
            @if($place->latitude && $place->longitude)
                <div class="bg-white border border-[#E4E4E7] rounded-xl p-5 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-[#09090B]">Peta Lokasi</span>
                        <span class="font-mono-tabular text-[10px] text-[#71717A]">{{ $place->latitude }}, {{ $place->longitude }}</span>
                    </div>
                    <div id="place-map" class="w-full h-48 rounded-lg overflow-hidden border border-[#E4E4E7] z-10"></div>
                    <a
                        href="https://www.google.com/maps?q={{ $place->latitude }},{{ $place->longitude }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-1.5 w-full h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] transition-colors"
                    >
                        <span>Buka di Google Maps</span>
                        <i data-lucide="external-link" class="w-3 h-3"></i>
                    </a>
                </div>
            @endif
        </div>

        <!-- Right 8 cols: Community Reviews -->
        <div class="lg:col-span-8 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-[#09090B]">Ulasan Pengunjung ({{ $totalReviews }})</h2>
                    <p class="text-xs text-[#71717A]">Ulasan berstruk tervalidasi berbobot 1.5x dalam skor tempat.</p>
                </div>

                <div class="inline-flex bg-white border border-[#E4E4E7] rounded-md p-0.5 text-xs">
                    <button
                        type="button"
                        @click="reviewFilter = 'all'"
                        :class="reviewFilter === 'all' ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]'"
                        class="px-3 py-1 rounded transition-colors cursor-pointer"
                    >Semua</button>
                    <button
                        type="button"
                        @click="reviewFilter = 'verified'"
                        :class="reviewFilter === 'verified' ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]'"
                        class="px-3 py-1 rounded transition-colors cursor-pointer"
                    >Verified (1.5x)</button>
                </div>
            </div>

            @forelse($place->reviews as $review)
                <article
                    x-show="reviewFilter === 'all' || reviewFilter === '{{ $review->status }}'"
                    class="bg-white border border-[#E4E4E7] rounded-xl p-5 space-y-3.5"
                >
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-full bg-[#F4F4F5] border border-[#E4E4E7] font-mono-tabular text-xs font-semibold text-[#09090B] flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                            </span>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-semibold text-[#09090B]">{{ $review->user->name ?? 'Pengguna' }}</span>
                                    @if($review->status === 'verified')
                                        <x-admin.badge variant="verified">
                                            <i data-lucide="shield-check" class="w-3 h-3"></i>
                                            Verified 1.5x
                                        </x-admin.badge>
                                    @elseif($review->status === 'pending')
                                        <x-admin.badge variant="pending">Pending</x-admin.badge>
                                    @else
                                        <x-admin.badge variant="neutral">Reguler 1.0x</x-admin.badge>
                                    @endif
                                </div>
                                <div class="text-[11px] text-[#71717A] mt-0.5">{{ $review->created_at?->diffForHumans() }}</div>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] font-mono-tabular text-xs font-semibold text-[#09090B]">
                            <i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706]"></i>
                            {{ number_format((float) $review->overall_rating, 1) }}
                        </span>
                    </div>

                    @if($review->criteriaScore)
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5 font-mono-tabular text-[11px]">
                            <div class="px-2.5 py-1 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between"><span class="text-[#71717A]">Rasa</span><span class="text-[#09090B] font-medium">{{ number_format((float) $review->criteriaScore->taste_score, 1) }}</span></div>
                            <div class="px-2.5 py-1 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between"><span class="text-[#71717A]">Suasana</span><span class="text-[#09090B] font-medium">{{ number_format((float) $review->criteriaScore->ambience_score, 1) }}</span></div>
                            <div class="px-2.5 py-1 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between"><span class="text-[#71717A]">Wi-Fi</span><span class="text-[#09090B] font-medium">{{ number_format((float) $review->criteriaScore->wifi_socket_score, 1) }}</span></div>
                            <div class="px-2.5 py-1 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between"><span class="text-[#71717A]">Harga</span><span class="text-[#09090B] font-medium">{{ number_format((float) $review->criteriaScore->price_value_score, 1) }}</span></div>
                        </div>
                    @endif

                    <p class="text-xs sm:text-sm text-[#27272A] leading-relaxed">{{ $review->content }}</p>

                    @php
                        $reviewPhotos = $review->media->where('media_type', '!=', 'receipt');
                    @endphp
                    @if($reviewPhotos->isNotEmpty())
                        <div class="flex gap-2 overflow-x-auto">
                            @foreach($reviewPhotos as $media)
                                <img src="{{ $media->url }}" alt="Foto ulasan" class="w-20 h-20 rounded-md object-cover border border-[#E4E4E7]">
                            @endforeach
                        </div>
                    @endif

                    <div class="pt-3 border-t border-[#F4F4F5] flex flex-wrap items-center justify-between gap-2">
                        @include('components.upvote-button', ['review' => $review])

                        <div class="flex items-center gap-2">
                            @if(auth()->check() && auth()->id() === $review->user_id)
                                @if($review->status === 'unverified')
                                    <a href="{{ route('reviews.receipt', $review) }}" class="inline-flex items-center gap-1 h-7 px-2.5 rounded-md text-xs font-medium bg-[#ECFDF5] text-[#047857] border border-[#A7F3D0] hover:bg-[#D1FAE5]">
                                        <i data-lucide="receipt-text" class="w-3 h-3"></i>
                                        Upload Struk
                                    </a>
                                @endif
                                <a href="{{ route('reviews.edit', $review) }}" class="inline-flex items-center h-7 px-2.5 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5]">
                                    Ubah
                                </a>
                            @endif

                            @include('components.report-modal', ['review' => $review])
                        </div>
                    </div>
                </article>
            @empty
                <div class="bg-white border border-[#E4E4E7] rounded-xl">
                    <x-admin.empty-state
                        icon="message-square-text"
                        title="Belum Ada Ulasan"
                        description="Jadilah yang pertama menulis ulasan 4 kriteria untuk tempat ini."
                    />
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection

@if($place->latitude && $place->longitude)
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const mapEl = document.getElementById('place-map');
                if (!mapEl || typeof L === 'undefined') return;
                const lat = {{ $place->latitude }};
                const lng = {{ $place->longitude }};
                const map = L.map('place-map').setView([lat, lng], 15);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);
                L.marker([lat, lng]).addTo(map).bindPopup(@json($place->name)).openPopup();
            });
        </script>
    @endpush
@endif

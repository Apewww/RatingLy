@props([
    'reviews' => null,
    'place' => null,
    'activeStatus' => 'all',
    'activeSort' => 'latest',
])

@php
    $displayReviews = $reviews ?? collect([
        (object) [
            'id' => 1,
            'user_id' => 4,
            'user' => (object) ['name' => 'Dian Pratama'],
            'status' => 'verified',
            'overall_rating' => 4.8,
            'content' => 'Pelayanan ramah sekali. Baristanya komunikatif dan merekomendasikan beans manual brew yang pas dengan selera saya.',
            'created_label' => '2 hari lalu',
            'upvotes_count' => 12,
            'rejection_reason' => null,
            'criteriaScore' => (object) [
                'taste_score' => 4.9,
                'ambience_score' => 4.7,
                'wifi_socket_score' => 4.8,
                'price_value_score' => 4.8,
            ],
            'media' => collect(),
        ],
        (object) [
            'id' => 2,
            'user_id' => 2,
            'user' => (object) ['name' => 'Budi Santoso'],
            'status' => 'pending',
            'overall_rating' => 4.5,
            'content' => 'Tempatnya cozy banget buat nugas dan WFA. Kopinya rich, Wi-Fi stabil 40 Mbps dan ada colokan di tiap meja.',
            'created_label' => '3 jam lalu',
            'upvotes_count' => 4,
            'rejection_reason' => null,
            'criteriaScore' => (object) [
                'taste_score' => 4.8,
                'ambience_score' => 4.5,
                'wifi_socket_score' => 4.2,
                'price_value_score' => 4.5,
            ],
            'media' => collect(),
        ],
        (object) [
            'id' => 3,
            'user_id' => 3,
            'is_owner' => true,
            'user' => (object) ['name' => 'Siti Rahmawati'],
            'status' => 'unverified',
            'overall_rating' => 4.0,
            'content' => 'Menu makanannya enak dan porsi cukup mengenyangkan. Suasana sore nyaman meski area indoor agak ramai.',
            'created_label' => 'Kemarin',
            'upvotes_count' => 2,
            'rejection_reason' => null,
            'criteriaScore' => (object) [
                'taste_score' => 4.2,
                'ambience_score' => 4.0,
                'wifi_socket_score' => 3.8,
                'price_value_score' => 4.0,
            ],
            'media' => collect(),
        ],
    ]);

    $hasServerRoute = isset($place->id) && \Illuminate\Support\Facades\Route::has('places.reviews.index');
    $reviewCount = is_countable($displayReviews) ? count($displayReviews) : 0;
@endphp

<div x-data="{ filterStatus: '{{ $hasServerRoute ? 'all' : $activeStatus }}', zoomModal: false, selectedImage: '' }" class="space-y-4">
    <!-- Section Header, Filter Tabs & Sort -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold text-[#09090B]">
                Ulasan Komunitas (<span class="font-mono-tabular">{{ $reviewCount }}</span>)
            </h2>
            <p class="text-xs text-[#71717A]">Setiap ulasan berstruk sah dihitung 1.5&times; dalam skor tempat.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if($hasServerRoute)
                <div class="inline-flex bg-white border border-[#E4E4E7] rounded-md p-0.5 text-xs">
                    <a href="{{ route('places.reviews.index', [$place->id, 'status' => 'all', 'sort' => $activeSort]) }}"
                       class="px-2.5 py-1 rounded transition-colors {{ $activeStatus === 'all' ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]' }}">
                        Semua
                    </a>
                    <a href="{{ route('places.reviews.index', [$place->id, 'status' => 'verified', 'sort' => $activeSort]) }}"
                       class="px-2.5 py-1 rounded transition-colors {{ $activeStatus === 'verified' ? 'bg-[#047857] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]' }}">
                        Verified (1.5&times;)
                    </a>
                    <a href="{{ route('places.reviews.index', [$place->id, 'status' => 'pending', 'sort' => $activeSort]) }}"
                       class="px-2.5 py-1 rounded transition-colors {{ $activeStatus === 'pending' ? 'bg-[#B45309] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]' }}">
                        Pending
                    </a>
                </div>

                <form method="GET" action="{{ route('places.reviews.index', $place->id) }}">
                    <input type="hidden" name="status" value="{{ $activeStatus }}">
                    <select name="sort"
                            aria-label="Urutkan ulasan"
                            onchange="this.form.submit()"
                            class="h-8 px-2.5 rounded-md bg-white border border-[#E4E4E7] text-xs text-[#09090B] focus:outline-none focus:border-[#18181B]">
                        <option value="latest" {{ $activeSort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="helpful" {{ $activeSort === 'helpful' ? 'selected' : '' }}>Paling Membantu</option>
                        <option value="highest" {{ $activeSort === 'highest' ? 'selected' : '' }}>Skor Tertinggi</option>
                    </select>
                </form>
            @else
                <div class="inline-flex bg-white border border-[#E4E4E7] rounded-md p-0.5 text-xs self-start">
                    <button type="button"
                            @click="filterStatus = 'all'"
                            :class="filterStatus === 'all' ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]'"
                            class="px-2.5 py-1 rounded transition-colors cursor-pointer">
                        Semua
                    </button>
                    <button type="button"
                            @click="filterStatus = 'verified'"
                            :class="filterStatus === 'verified' ? 'bg-[#047857] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]'"
                            class="px-2.5 py-1 rounded transition-colors cursor-pointer">
                        Verified (1.5&times;)
                    </button>
                    <button type="button"
                            @click="filterStatus = 'pending'"
                            :class="filterStatus === 'pending' ? 'bg-[#B45309] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]'"
                            class="px-2.5 py-1 rounded transition-colors cursor-pointer">
                        Pending
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Reviews Feed -->
    <div class="space-y-3">
        @forelse($displayReviews as $review)
            @php
                $scores = $review->criteriaScore ?? null;
                $placePhotos = collect($review->media ?? [])->filter(fn ($media) => ($media->media_type ?? '') === 'place_photo');
                $isOwner = $review->is_owner ?? (auth()->check() && auth()->id() === ($review->user_id ?? null));
                $reviewKey = $review->id ?? $review;
                $editUrl = \Illuminate\Support\Facades\Route::has('reviews.edit') ? route('reviews.edit', $reviewKey) : '#';
                $deleteUrl = \Illuminate\Support\Facades\Route::has('reviews.destroy') ? route('reviews.destroy', $reviewKey) : '#';
                $receiptUrl = \Illuminate\Support\Facades\Route::has('reviews.receipt') ? route('reviews.receipt', $reviewKey) : '#';
                $timeText = $review->created_label ?? ($review->created_at?->diffForHumans() ?? 'Baru saja');
                $authorName = $review->user->name ?? 'Pengguna';
            @endphp

            <article @if(! $hasServerRoute) x-show="filterStatus === 'all' || filterStatus === '{{ $review->status }}'" @endif
                     class="bg-white border border-[#E4E4E7] rounded-lg p-4 sm:p-5 space-y-3.5">
                <!-- Card Header -->
                <div class="flex flex-wrap items-start justify-between gap-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-8 h-8 rounded-full bg-[#F4F4F5] border border-[#E4E4E7] font-mono-tabular text-xs font-semibold text-[#09090B] flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($authorName, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-[#09090B] truncate">{{ $authorName }}</div>
                            <div class="text-[11px] text-[#71717A]">{{ $timeText }}</div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        @if($review->status === 'verified')
                            <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[11px] font-medium tracking-tight bg-[#ECFDF5] text-[#047857] border border-[#A7F3D0]">
                                <i data-lucide="shield-check" class="w-3 h-3"></i>
                                Verified 1.5&times;
                            </span>
                        @elseif($review->status === 'pending')
                            <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[11px] font-medium tracking-tight bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]">
                                Verifikasi Diproses
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[11px] font-medium tracking-tight bg-[#F4F4F5] text-[#52525B] border border-[#E4E4E7]">
                                Reguler 1.0&times;
                            </span>
                        @endif

                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] font-mono-tabular text-[11px] font-semibold text-[#09090B]">
                            <i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706]"></i>
                            <span>{{ number_format((float) $review->overall_rating, 1) }}</span>
                        </span>
                    </div>
                </div>

                <!-- 4-Criteria Pills -->
                @if($scores)
                    <div class="flex flex-wrap gap-1.5 font-mono-tabular text-[11px]">
                        <span class="px-2 py-0.5 rounded bg-[#FAFAFA] border border-[#E4E4E7] text-[#09090B]">
                            Rasa {{ number_format((float) $scores->taste_score, 1) }}
                        </span>
                        <span class="px-2 py-0.5 rounded bg-[#FAFAFA] border border-[#E4E4E7] text-[#09090B]">
                            Suasana {{ number_format((float) $scores->ambience_score, 1) }}
                        </span>
                        <span class="px-2 py-0.5 rounded bg-[#FAFAFA] border border-[#E4E4E7] text-[#09090B]">
                            Wi-Fi {{ number_format((float) $scores->wifi_socket_score, 1) }}
                        </span>
                        <span class="px-2 py-0.5 rounded bg-[#FAFAFA] border border-[#E4E4E7] text-[#09090B]">
                            Harga {{ number_format((float) $scores->price_value_score, 1) }}
                        </span>
                    </div>
                @endif

                <!-- Review Content -->
                <p class="text-xs sm:text-sm text-[#27272A] leading-relaxed">
                    {{ $review->content }}
                </p>

                <!-- Rejection Reason -->
                @if($review->status === 'unverified' && !empty($review->rejection_reason))
                    <div class="text-xs text-[#DC2626] bg-[#FEF2F2] border border-[#FECACA] rounded-md px-3 py-2 flex items-start gap-2">
                        <i data-lucide="circle-x" class="w-3.5 h-3.5 shrink-0 mt-0.5"></i>
                        <span>Alasan penolakan struk: {{ $review->rejection_reason }}</span>
                    </div>
                @endif

                <!-- Place Photos Attached to Review -->
                @if($placePhotos->isNotEmpty())
                    <div class="flex flex-wrap gap-2">
                        @foreach($placePhotos as $photo)
                            <button type="button"
                                    @click="selectedImage = '{{ $photo->url }}'; zoomModal = true"
                                    class="h-24 w-32 sm:h-28 sm:w-36 rounded-md overflow-hidden border border-[#E4E4E7] bg-[#F4F4F5] hover:border-[#18181B] transition-colors cursor-pointer">
                                <img src="{{ $photo->url }}" alt="Foto ulasan tempat" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif

                <!-- Footer: Social & Owner Actions -->
                <div class="pt-3 border-t border-[#F4F4F5] flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-2">
                        @if(\Illuminate\Support\Facades\View::exists('components.upvote-button'))
                            @include('components.upvote-button', ['review' => $review])
                        @else
                            <span class="inline-flex items-center gap-1.5 h-7 px-2.5 rounded-md bg-white border border-[#E4E4E7] text-[#52525B]">
                                <i data-lucide="thumbs-up" class="w-3.5 h-3.5"></i>
                                <span>Helpful</span>
                                <span class="font-mono-tabular">({{ $review->upvotes_count ?? 0 }})</span>
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        @if($isOwner)
                            @if($review->status === 'unverified')
                                <a href="{{ $receiptUrl }}"
                                   class="h-7 px-2.5 rounded-md bg-[#ECFDF5] hover:bg-[#D1FAE5] text-[#047857] border border-[#A7F3D0] font-medium inline-flex items-center gap-1 transition-colors">
                                    <i data-lucide="receipt-text" class="w-3 h-3"></i>
                                    <span>Upload Struk 1.5&times;</span>
                                </a>
                            @endif

                            <a href="{{ $editUrl }}"
                               class="h-7 px-2.5 rounded-md bg-white hover:bg-[#F4F4F5] text-[#09090B] border border-[#E4E4E7] font-medium inline-flex items-center gap-1 transition-colors">
                                <i data-lucide="pencil" class="w-3 h-3 text-[#71717A]"></i>
                                <span>Ubah</span>
                            </a>

                            <form method="POST" action="{{ $deleteUrl }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="h-7 px-2.5 rounded-md bg-[#FEF2F2] hover:bg-[#FEE2E2] text-[#DC2626] border border-[#FECACA] font-medium inline-flex items-center gap-1 transition-colors cursor-pointer">
                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        @endif

                        @includeIf('components.report-modal', ['review' => $review])
                    </div>
                </div>
            </article>
        @empty
            <div class="bg-white border border-[#E4E4E7] rounded-lg p-10 text-center space-y-2">
                <i data-lucide="message-square-text" class="w-6 h-6 text-[#71717A] mx-auto" data-stroke-width="1.5"></i>
                <p class="text-sm font-semibold text-[#09090B]">Belum ada ulasan untuk filter ini</p>
                <p class="text-xs text-[#71717A]">Jadilah yang pertama membagikan skor rasa, suasana, Wi-Fi, dan nilai harga.</p>
            </div>
        @endforelse
    </div>

    <!-- Image Zoom Lightbox Modal -->
    <div x-show="zoomModal"
         x-transition.opacity
         style="display: none;"
         @keydown.escape.window="zoomModal = false"
         @click.self="zoomModal = false"
         class="fixed inset-0 z-50 bg-black/55 backdrop-blur-[1px] flex items-center justify-center p-4">
        <div class="relative max-w-3xl w-full bg-white border border-[#E4E4E7] rounded-lg p-3 shadow-xs">
            <button type="button"
                    @click="zoomModal = false"
                    aria-label="Tutup gambar"
                    class="absolute top-3 right-3 w-8 h-8 rounded-md bg-[#18181B] text-white hover:bg-[#27272A] flex items-center justify-center cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
            <img :src="selectedImage" alt="Foto Ulasan" class="w-full max-h-[80vh] object-contain rounded-md bg-[#FAFAFA]">
        </div>
    </div>
</div>

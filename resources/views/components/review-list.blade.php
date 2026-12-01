@props([
    'reviews' => null,
    'place' => null,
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
            'criteriaScore' => (object) [
                'taste_score' => 4.2,
                'ambience_score' => 4.0,
                'wifi_socket_score' => 3.8,
                'price_value_score' => 4.0,
            ],
            'media' => collect(),
        ],
    ]);
@endphp

<div x-data="{ filterStatus: 'all', zoomModal: false, selectedImage: '' }" class="space-y-5">
    <!-- Section Header & Filter Tabs -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-bold text-slate-900">Ulasan Komunitas</h2>
            <p class="text-xs text-slate-500">Ulasan berstatus Verified membawa bukti struk valid dengan bobot 1.5x.</p>
        </div>

        <div class="inline-flex p-1 rounded-xl bg-slate-100 border border-slate-200 text-xs font-semibold self-start">
            <button type="button" @click="filterStatus = 'all'"
                    :class="filterStatus === 'all' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                    class="px-3 py-1.5 rounded-lg transition-all">
                Semua
            </button>
            <button type="button" @click="filterStatus = 'verified'"
                    :class="filterStatus === 'verified' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                    class="px-3 py-1.5 rounded-lg transition-all">
                Verified (1.5x)
            </button>
            <button type="button" @click="filterStatus = 'pending'"
                    :class="filterStatus === 'pending' ? 'bg-white text-amber-700 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                    class="px-3 py-1.5 rounded-lg transition-all">
                Pending
            </button>
        </div>
    </div>

    <!-- Reviews Feed -->
    <div class="space-y-4">
        @forelse($displayReviews as $review)
            @php
                $scores = $review->criteriaScore ?? null;
                $placePhotos = collect($review->media ?? [])->filter(fn ($media) => $media->media_type === 'place_photo');
                $isOwner = $review->is_owner ?? (auth()->check() && auth()->id() === ($review->user_id ?? null));
                $reviewKey = $review->id ?? $review;
                $editUrl = \Illuminate\Support\Facades\Route::has('reviews.edit')
                    ? route('reviews.edit', $reviewKey)
                    : (\Illuminate\Support\Facades\Route::has('preview.modul4.edit') ? route('preview.modul4.edit') : '#');
                $deleteUrl = \Illuminate\Support\Facades\Route::has('reviews.destroy') ? route('reviews.destroy', $reviewKey) : '#';
                $receiptUrl = \Illuminate\Support\Facades\Route::has('reviews.receipt')
                    ? route('reviews.receipt', $reviewKey)
                    : (\Illuminate\Support\Facades\Route::has('preview.modul4.receipt') ? route('preview.modul4.receipt') : '#');
                $timeText = $review->created_label ?? ($review->created_at?->diffForHumans() ?? 'Baru saja');
            @endphp

            <article x-show="filterStatus === 'all' || filterStatus === '{{ $review->status }}'"
                     class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <!-- Card Header: Author, Status Badge & Overall Score -->
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-50 border border-indigo-200 flex items-center justify-center text-indigo-700 font-bold text-sm shrink-0">
                            {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-sm font-bold text-slate-900">{{ $review->user->name ?? 'Pengguna' }}</h3>
                                @if($review->status === 'verified')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                        Verified Visit (1.5x)
                                    </span>
                                @elseif($review->status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Pending Validasi
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                        Unverified (1.0x)
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $timeText }}</p>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 font-bold text-xs self-start">
                        <svg class="w-3.5 h-3.5 text-amber-500 fill-current" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <span>Skor:</span>
                        <span class="font-mono-score">{{ number_format($review->overall_rating, 1) }} / 5.0</span>
                    </div>
                </div>

                <!-- Written Narrative -->
                <p class="text-sm text-slate-700 leading-relaxed bg-slate-50/70 p-3.5 rounded-xl border border-slate-100">
                    "{{ $review->content }}"
                </p>

                <!-- 4-Criteria Mini Breakdown -->
                @if($scores)
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        <div class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-600 font-medium">Rasa</span>
                            <span class="font-mono-score font-bold text-amber-700">{{ number_format($scores->taste_score, 1) }}</span>
                        </div>
                        <div class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-600 font-medium">Suasana</span>
                            <span class="font-mono-score font-bold text-indigo-700">{{ number_format($scores->ambience_score, 1) }}</span>
                        </div>
                        <div class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-600 font-medium">Wi-Fi</span>
                            <span class="font-mono-score font-bold text-sky-700">{{ number_format($scores->wifi_socket_score, 1) }}</span>
                        </div>
                        <div class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-600 font-medium">Harga</span>
                            <span class="font-mono-score font-bold text-emerald-700">{{ number_format($scores->price_value_score, 1) }}</span>
                        </div>
                    </div>
                @endif

                <!-- Place Photos Attached to Review -->
                @if($placePhotos->isNotEmpty())
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($placePhotos as $photo)
                            <button type="button"
                                    @click="selectedImage = '{{ $photo->url }}'; zoomModal = true"
                                    class="w-20 h-20 rounded-xl overflow-hidden border border-slate-200 bg-slate-100 hover:opacity-90 transition-opacity">
                                <img src="{{ $photo->url }}" alt="Foto ulasan tempat" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif

                <!-- Footer: Social Actions Slot + Owner Actions -->
                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-2">
                        @if(\Illuminate\Support\Facades\View::exists('components.upvote-button'))
                            @include('components.upvote-button', ['review' => $review])
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-600 font-semibold">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3"/>
                                </svg>
                                Helpful ({{ $review->upvotes_count ?? 0 }})
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if($isOwner)
                            @if($review->status === 'unverified')
                                <a href="{{ $receiptUrl }}"
                                   class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 font-semibold transition-colors">
                                    Upload Struk (1.5x)
                                </a>
                            @endif
                            <a href="{{ $editUrl }}"
                               class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold transition-colors">
                                Ubah
                            </a>
                            <form method="POST" action="{{ $deleteUrl }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold transition-colors">
                                    Hapus
                                </button>
                            </form>
                        @endif

                        @includeIf('components.report-modal', ['review' => $review])
                    </div>
                </div>
            </article>
        @empty
            <div class="bg-white p-10 rounded-2xl border border-dashed border-slate-200 text-center space-y-2">
                <p class="text-sm font-bold text-slate-700">Belum ada ulasan untuk tempat ini</p>
                <p class="text-xs text-slate-500">Jadilah yang pertama membagikan skor rasa, suasana, Wi-Fi, dan nilai harga.</p>
            </div>
        @endforelse
    </div>

    <!-- Image Zoom Lightbox Modal -->
    <div x-show="zoomModal" x-transition.opacity style="display: none;"
         @keydown.escape.window="zoomModal = false"
         class="fixed inset-0 z-50 bg-slate-900/80 flex items-center justify-center p-4"
         @click.self="zoomModal = false">
        <div class="relative max-w-3xl w-full bg-white rounded-2xl p-3 shadow-xl">
            <button type="button" @click="zoomModal = false" aria-label="Tutup gambar"
                    class="absolute -top-3 -right-3 w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs font-bold shadow">
                X
            </button>
            <img :src="selectedImage" alt="Foto Ulasan" class="w-full max-h-[80vh] object-contain rounded-xl bg-slate-50">
        </div>
    </div>
</div>

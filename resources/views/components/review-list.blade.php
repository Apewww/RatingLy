@props([
    'reviews' => null,
    'place' => null,
])

@php
    $displayReviews = $reviews ?? collect();
@endphp

<div x-data="{ filterStatus: 'all', zoomModal: false, selectedImage: '' }" class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold text-[#09090B]">Ulasan Komunitas</h2>
            <p class="text-xs text-[#71717A]">Ulasan berstatus Verified membawa bukti struk valid dengan bobot 1.5x.</p>
        </div>

        <div class="inline-flex bg-white border border-[#E4E4E7] rounded-md p-0.5 text-xs self-start">
            <button type="button" @click="filterStatus = 'all'" :class="filterStatus === 'all' ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]'" class="px-3 py-1 rounded transition-colors cursor-pointer">Semua</button>
            <button type="button" @click="filterStatus = 'verified'" :class="filterStatus === 'verified' ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]'" class="px-3 py-1 rounded transition-colors cursor-pointer">Verified (1.5x)</button>
            <button type="button" @click="filterStatus = 'pending'" :class="filterStatus === 'pending' ? 'bg-[#18181B] text-white font-medium' : 'text-[#52525B] hover:text-[#09090B]'" class="px-3 py-1 rounded transition-colors cursor-pointer">Pending</button>
        </div>
    </div>

    <div class="space-y-3">
        @forelse($displayReviews as $review)
            @php
                $scores = $review->criteriaScore ?? null;
                $placePhotos = collect($review->media ?? [])->filter(fn ($media) => $media->media_type === 'place_photo');
                $isOwner = auth()->check() && auth()->id() === ($review->user_id ?? null);
            @endphp

            <article
                x-show="filterStatus === 'all' || filterStatus === '{{ $review->status }}'"
                class="bg-white border border-[#E4E4E7] rounded-lg p-5 space-y-3.5"
            >
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-full bg-[#F4F4F5] border border-[#E4E4E7] font-mono-tabular text-xs font-semibold text-[#09090B] flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                        </span>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-xs font-semibold text-[#09090B]">{{ $review->user->name ?? 'Pengguna' }}</h3>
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
                            <p class="text-[11px] text-[#71717A] mt-0.5">{{ $review->created_at?->diffForHumans() ?? 'Baru saja' }}</p>
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] font-mono-tabular text-xs font-semibold text-[#09090B]">
                        <i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706]"></i>
                        {{ number_format((float) $review->overall_rating, 1) }}
                    </span>
                </div>

                <p class="text-xs sm:text-sm text-[#27272A] leading-relaxed">{{ $review->content }}</p>

                @if($scores)
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5 font-mono-tabular text-[11px]">
                        <div class="px-2.5 py-1 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between"><span class="text-[#71717A]">Rasa</span><span class="text-[#09090B] font-medium">{{ number_format((float) $scores->taste_score, 1) }}</span></div>
                        <div class="px-2.5 py-1 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between"><span class="text-[#71717A]">Suasana</span><span class="text-[#09090B] font-medium">{{ number_format((float) $scores->ambience_score, 1) }}</span></div>
                        <div class="px-2.5 py-1 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between"><span class="text-[#71717A]">Wi-Fi</span><span class="text-[#09090B] font-medium">{{ number_format((float) $scores->wifi_socket_score, 1) }}</span></div>
                        <div class="px-2.5 py-1 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between"><span class="text-[#71717A]">Harga</span><span class="text-[#09090B] font-medium">{{ number_format((float) $scores->price_value_score, 1) }}</span></div>
                    </div>
                @endif

                @if($placePhotos->isNotEmpty())
                    <div class="flex flex-wrap gap-2">
                        @foreach($placePhotos as $photo)
                            <button type="button" @click="selectedImage = '{{ $photo->url }}'; zoomModal = true" class="w-20 h-20 rounded-md overflow-hidden border border-[#E4E4E7] cursor-pointer">
                                <img src="{{ $photo->url }}" alt="Foto ulasan" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="pt-3 border-t border-[#F4F4F5] flex flex-wrap items-center justify-between gap-2">
                    @include('components.upvote-button', ['review' => $review])

                    <div class="flex flex-wrap items-center gap-2">
                        @if($isOwner)
                            @if($review->status === 'unverified')
                                <a href="{{ route('reviews.receipt', $review->id) }}" class="inline-flex items-center gap-1 h-7 px-2.5 rounded-md text-xs font-medium bg-[#ECFDF5] text-[#047857] border border-[#A7F3D0] hover:bg-[#D1FAE5]">
                                    Upload Struk (1.5x)
                                </a>
                            @endif
                            <a href="{{ route('reviews.edit', $review->id) }}" class="inline-flex items-center h-7 px-2.5 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5]">
                                Ubah
                            </a>
                            <form method="POST" action="{{ route('reviews.destroy', $review->id) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center h-7 px-2.5 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        @endif

                        @include('components.report-modal', ['review' => $review])
                    </div>
                </div>
            </article>
        @empty
            <div class="bg-white border border-[#E4E4E7] rounded-lg">
                <x-admin.empty-state icon="message-square-text" title="Belum ada ulasan" description="Jadilah yang pertama membagikan skor 4 kriteria untuk tempat ini." />
            </div>
        @endforelse
    </div>

    <x-admin.modal show="zoomModal" title="Foto Ulasan" max-width="max-w-3xl">
        <div class="max-h-[75vh] overflow-auto flex items-center justify-center bg-[#FAFAFA] border border-[#E4E4E7] rounded-md p-2">
            <img :src="selectedImage" alt="Foto Ulasan" class="max-w-full h-auto object-contain">
        </div>
    </x-admin.modal>
</div>

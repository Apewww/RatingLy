@extends('layouts.admin')

@section('title', 'Semua Ulasan')
@section('page_title', 'Semua Ulasan')

@section('content')
<div
    x-data="{
        restoreModal: false,
        takeDownModal: false,
        submitting: false,
        activeReviewId: null,
        targetPlace: '',
        targetAuthor: '',
        targetStatus: '',
        targetContent: ''
    }"
    @keydown.escape.window="restoreModal = false; takeDownModal = false"
    class="space-y-5"
>
    <!-- Page Sub-header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-[#E4E4E7]">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-[#09090B]">Direktori Semua Ulasan</h2>
            <p class="text-xs text-[#71717A] mt-0.5">
                Pantau seluruh ulasan Verified (1.5x), Pending, Unverified (1.0x), serta pulihkan ulasan yang pernah disembunyikan.
            </p>
        </div>
        <div class="font-mono-tabular text-xs text-[#71717A]">
            Total tampil: <strong class="text-[#09090B]">{{ $reviews->total() }}</strong> ulasan
        </div>
    </div>

    <!-- Filter Tabs & Search Bar (matching ratingly-web reviews section) -->
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5">
            @php
                $filterTabs = [
                    'all' => ['label' => 'Semua', 'count' => $counts['all']],
                    'verified' => ['label' => 'Verified', 'count' => $counts['verified']],
                    'pending' => ['label' => 'Pending', 'count' => $counts['pending']],
                    'unverified' => ['label' => 'Unverified', 'count' => $counts['unverified']],
                    'hidden' => ['label' => 'Disembunyikan', 'count' => $counts['hidden']],
                ];
            @endphp
            @foreach($filterTabs as $key => $tab)
                @php
                    $isActive = $status === $key || ($key === 'hidden' && in_array($status, ['hidden', 'trashed', 'disembunyikan'], true));
                @endphp
                <a
                    href="{{ route('admin.reviews.index', ['status' => $key, 'q' => $search]) }}"
                    class="inline-flex items-center gap-1.5 h-8 px-3 rounded-md border text-xs font-medium transition-colors {{ $isActive ? 'bg-[#18181B] text-white border-[#18181B]' : 'bg-white text-[#52525B] border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}"
                >
                    <span>{{ $tab['label'] }}</span>
                    <span class="font-mono-tabular text-[10px] {{ $isActive ? 'text-white/75' : 'text-[#71717A]' }}">
                        {{ $tab['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <x-admin.search-bar
            :action="route('admin.reviews.index')"
            :value="$search"
            placeholder="Cari penulis, tempat, atau isi ulasan..."
            :hidden="['status' => $status]"
            :reset-url="route('admin.reviews.index', ['status' => $status])"
        />
    </div>

    <!-- Review Rows Card (matching ratingly-web divide-y list) -->
    <div class="bg-white border border-[#E4E4E7] rounded-lg divide-y divide-[#E4E4E7] overflow-hidden">
        @forelse($reviews as $review)
            <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $review->trashed() ? 'bg-[#FAFAFA] opacity-85' : 'hover:bg-[#FAFAFA]/60' }} transition-colors">
                <div class="space-y-1.5 max-w-2xl min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-semibold text-[#09090B]">{{ $review->user->name ?? 'User' }}</span>
                        <span class="text-[11px] text-[#71717A]">
                            di <strong class="font-medium text-[#52525B]">{{ $review->place->name ?? 'Tempat' }}</strong>
                        </span>
                        <span class="font-mono-tabular text-[11px] text-[#09090B] inline-flex items-center gap-0.5">
                            <i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706]"></i>
                            {{ number_format($review->overall_rating, 1) }}
                        </span>

                        @if($review->trashed())
                            <x-admin.badge variant="destructive">Disembunyikan</x-admin.badge>
                            <span class="font-mono-tabular text-[10px] text-[#71717A]">
                                status asal: {{ $review->status }}
                            </span>
                        @elseif($review->status === 'verified')
                            <x-admin.badge variant="verified">Verified (1.5x)</x-admin.badge>
                        @elseif($review->status === 'pending')
                            <x-admin.badge variant="pending">Pending</x-admin.badge>
                        @else
                            <x-admin.badge variant="neutral">Unverified (1.0x)</x-admin.badge>
                        @endif
                    </div>

                    <p class="text-xs text-[#52525B] leading-relaxed">{{ $review->content }}</p>

                    <div class="font-mono-tabular text-[10px] text-[#71717A]">
                        #{{ $review->id }} · {{ $review->created_at->format('d M Y, H:i') }} WIB
                        @if($review->trashed())
                            · Di-takedown {{ $review->deleted_at->format('d M Y, H:i') }}
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-1.5 shrink-0">
                    <a
                        href="{{ route('admin.moderation.show', $review) }}"
                        class="inline-flex items-center justify-center gap-1 h-7 px-2.5 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] transition-colors"
                    >
                        <i data-lucide="eye" class="w-3 h-3 text-[#71717A]"></i>
                        Detail
                    </a>

                    @if($review->trashed())
                        <button
                            type="button"
                            @click="
                                activeReviewId = {{ $review->id }};
                                targetPlace = @js($review->place->name ?? 'Tempat');
                                targetAuthor = @js($review->user->name ?? 'User');
                                targetStatus = @js($review->status);
                                targetContent = @js($review->content);
                                restoreModal = true;
                            "
                            class="inline-flex items-center justify-center gap-1 h-7 px-2.5 rounded-md text-xs font-medium bg-[#047857] text-white hover:bg-[#065F46] border border-[#047857] transition-colors cursor-pointer"
                        >
                            <i data-lucide="rotate-ccw" class="w-3 h-3"></i>
                            Pulihkan
                        </button>
                    @else
                        <button
                            type="button"
                            @click="
                                activeReviewId = {{ $review->id }};
                                targetPlace = @js($review->place->name ?? 'Tempat');
                                targetAuthor = @js($review->user->name ?? 'User');
                                targetContent = @js($review->content);
                                takeDownModal = true;
                            "
                            class="inline-flex items-center justify-center gap-1 h-7 px-2.5 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] transition-colors cursor-pointer"
                        >
                            <i data-lucide="eye-off" class="w-3 h-3"></i>
                            Sembunyikan
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <x-admin.empty-state
                icon="message-square-text"
                title="Tidak Ada Ulasan pada Filter Ini"
                description="Belum ada ulasan yang cocok dengan filter status atau kata kunci pencarian."
            />
        @endforelse

        @if($reviews->hasPages())
            <div class="px-4 py-3 bg-[#FAFAFA]">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL 1: RESTORE CONFIRMATION -->
    <x-admin.modal show="restoreModal" title="Konfirmasi Pemulihan Ulasan" subtitle="Mengembalikan ulasan tanpa mengubah status moderasi asal">
        <div class="space-y-3.5">
            <div class="text-xs text-[#71717A]">
                <strong class="text-[#09090B]" x-text="targetAuthor"></strong> · <span x-text="targetPlace"></span>
            </div>
            <div class="p-3 bg-[#FAFAFA] rounded-md border border-[#E4E4E7] text-xs text-[#52525B] italic">
                "<span x-text="targetContent"></span>"
            </div>
            <p class="text-xs text-[#52525B] leading-relaxed">
                Status moderasi asal
                <strong class="font-mono-tabular text-[#09090B] px-1.5 py-0.5 rounded bg-[#F4F4F5] border border-[#E4E4E7]" x-text="targetStatus"></strong>
                tetap dipertahankan dan skor agregat tempat akan otomatis dihitung ulang.
            </p>
            <form :action="'/admin/reviews/' + activeReviewId + '/restore'" method="POST" @submit="submitting = true" class="flex justify-end gap-2 pt-2 border-t border-[#E4E4E7]">
                @csrf
                <button type="button" @click="restoreModal = false" class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] cursor-pointer">
                    Batal
                </button>
                <button type="submit" :disabled="submitting" class="inline-flex items-center justify-center gap-1.5 h-8 px-3.5 rounded-md text-xs font-medium bg-[#047857] text-white hover:bg-[#065F46] disabled:opacity-50 cursor-pointer">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    <span x-show="!submitting">Ya, Pulihkan</span>
                    <span x-show="submitting">Memulihkan...</span>
                </button>
            </form>
        </div>
    </x-admin.modal>

    <!-- MODAL 2: TAKE DOWN CONFIRMATION -->
    <x-admin.modal show="takeDownModal" title="Sembunyikan Ulasan Ini?" subtitle="Ulasan akan disembunyikan (soft-delete) dari publik">
        <div class="space-y-3.5">
            <div class="text-xs text-[#71717A]">
                <strong class="text-[#09090B]" x-text="targetAuthor"></strong> · <span x-text="targetPlace"></span>
            </div>
            <div class="p-3 bg-[#FAFAFA] rounded-md border border-[#E4E4E7] text-xs text-[#52525B] italic">
                "<span x-text="targetContent"></span>"
            </div>
            <form :action="'/admin/reviews/' + activeReviewId + '/takedown'" method="POST" @submit="submitting = true" class="space-y-3.5">
                @csrf
                <div class="space-y-1">
                    <label class="text-xs font-medium text-[#09090B]">Alasan Take Down</label>
                    <textarea
                        name="reason"
                        rows="3"
                        maxlength="500"
                        placeholder="Masukkan alasan penyembunyian ulasan..."
                        class="w-full rounded-md border border-[#E4E4E7] p-2.5 text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
                        required
                    ></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-[#E4E4E7]">
                    <button type="button" @click="takeDownModal = false" class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" :disabled="submitting" class="inline-flex items-center justify-center h-8 px-3.5 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] disabled:opacity-50 cursor-pointer">
                        <span x-show="!submitting">Sembunyikan Ulasan</span>
                        <span x-show="submitting">Memproses...</span>
                    </button>
                </div>
            </form>
        </div>
    </x-admin.modal>
</div>
@endsection

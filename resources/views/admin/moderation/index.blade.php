@extends('layouts.admin')

@section('title', 'Validasi Struk')
@section('page_title', 'Validasi Struk')

@section('content')
<div
    x-data="{
        zoomModal: false,
        approveModal: false,
        rejectModal: false,
        takeDownModal: false,
        submitting: false,
        rejectReason: '',
        selectedImage: '{{ $selectedReview?->receipt?->url ?? '' }}'
    }"
    @keydown.escape.window="zoomModal = false; approveModal = false; rejectModal = false; takeDownModal = false"
    class="space-y-5"
>
    <!-- Filter Tabs & Search Bar -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5">
            @php
                $tabs = [
                    'pending' => 'Pending',
                    'verified' => 'Verified',
                    'unverified' => 'Ditolak',
                    'all' => 'Semua Berstruk',
                ];
            @endphp
            @foreach($tabs as $key => $label)
                <a
                    href="{{ route('admin.moderation.index', ['status' => $key, 'q' => $search]) }}"
                    class="inline-flex items-center h-8 px-3 rounded-md border text-xs font-medium transition-colors {{ $status === $key ? 'bg-[#18181B] text-white border-[#18181B]' : 'bg-white text-[#52525B] border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <x-admin.search-bar
            :action="route('admin.moderation.index')"
            :value="$search"
            placeholder="Cari pengguna, tempat, atau isi..."
            :hidden="['status' => $status]"
            :reset-url="route('admin.moderation.index', ['status' => $status])"
        />
    </div>

    @if($reviews->isEmpty())
        <div class="bg-white border border-[#E4E4E7] rounded-lg">
            <x-admin.empty-state
                icon="circle-check"
                tone="verified"
                title="Antrean Validasi Struk Kosong"
                description="Semua bukti transaksi pengguna pada filter ini sudah selesai diaudit."
            />
        </div>
    @else
        <!-- 1:1 ratingly-web Split-Pane Receipt Inspector (xl:grid-cols-12: 4 cols queue + 8 cols inspector) -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
            <!-- Left Pane: Queue List (4 cols) -->
            <div class="xl:col-span-4 bg-white border border-[#E4E4E7] rounded-lg divide-y divide-[#E4E4E7] overflow-hidden">
                @foreach($reviews as $rev)
                    @php
                        $isSelected = $selectedReview && $selectedReview->id === $rev->id;
                    @endphp
                    <a
                        href="{{ route('admin.moderation.index', ['status' => $status, 'q' => $search, 'selected' => $rev->id, 'page' => $reviews->currentPage()]) }}"
                        class="block w-full text-left p-4 transition-colors {{ $isSelected ? 'bg-[#F4F4F5]' : 'hover:bg-[#FAFAFA]' }}"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-[#09090B] truncate">{{ $rev->place->name }}</span>
                            @if($rev->status === 'verified')
                                <x-admin.badge variant="verified">Verified (1.5x)</x-admin.badge>
                            @elseif($rev->status === 'pending')
                                <x-admin.badge variant="pending">Pending</x-admin.badge>
                            @else
                                <x-admin.badge variant="neutral">Unverified</x-admin.badge>
                            @endif
                        </div>
                        <div class="text-[11px] text-[#71717A] mt-1 flex items-center justify-between gap-2">
                            <span class="truncate">{{ $rev->user->name }} · {{ $rev->created_at->format('d M Y') }}</span>
                            <span class="font-mono-tabular text-[#09090B] shrink-0 inline-flex items-center gap-0.5"><i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706]"></i> {{ number_format($rev->overall_rating, 1) }}</span>
                        </div>
                    </a>
                @endforeach

                @if($reviews->hasPages())
                    <div class="p-3 bg-[#FAFAFA]">
                        {{ $reviews->links() }}
                    </div>
                @endif
            </div>

            <!-- Right Pane: Selected Receipt Inspector (8 cols) -->
            @if($selectedReview)
                <div class="xl:col-span-8 bg-white border border-[#E4E4E7] rounded-lg p-5 space-y-5">
                    <!-- Inspector Header -->
                    <div class="flex flex-wrap items-start justify-between gap-3 pb-3 border-b border-[#E4E4E7]">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-base font-semibold text-[#09090B]">{{ $selectedReview->place->name }}</h3>
                                @if($selectedReview->status === 'verified')
                                    <x-admin.badge variant="verified">
                                        <i data-lucide="shield-check" class="w-3 h-3"></i>
                                        Verified (1.5x)
                                    </x-admin.badge>
                                @elseif($selectedReview->status === 'pending')
                                    <x-admin.badge variant="pending">Pending</x-admin.badge>
                                @else
                                    <x-admin.badge variant="neutral">Unverified (1.0x)</x-admin.badge>
                                @endif
                            </div>
                            <p class="text-xs text-[#71717A] mt-0.5">
                                Pengulas: <span class="text-[#09090B] font-medium">{{ $selectedReview->user->name }}</span>
                                · Skor: <span class="font-mono-tabular text-[#09090B]">{{ number_format($selectedReview->overall_rating, 1) }} / 5.0</span>
                                · <span class="font-mono-tabular">{{ $selectedReview->created_at->format('d M Y, H:i') }} WIB</span>
                            </p>
                        </div>

                        <div class="flex items-center gap-1.5">
                            @if($selectedReview->receipt)
                                <button
                                    type="button"
                                    @click="selectedImage = '{{ $selectedReview->receipt->url }}'; zoomModal = true"
                                    class="inline-flex items-center justify-center gap-1.5 h-7 px-2.5 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] transition-colors cursor-pointer"
                                >
                                    <i data-lucide="zoom-in" class="w-3.5 h-3.5"></i>
                                    Perbesar Struk
                                </button>
                            @endif
                            <a
                                href="{{ route('admin.moderation.show', $selectedReview) }}"
                                class="inline-flex items-center justify-center gap-1 h-7 px-2.5 rounded-md text-xs font-medium bg-white text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B] transition-colors"
                            >
                                <span>Detail Penuh</span>
                                <i data-lucide="external-link" class="w-3 h-3"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Inspector Body (2 columns: Receipt Image vs Review & Decision) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
                        <!-- Receipt Visual Box -->
                        @if($selectedReview->receipt)
                            <div
                                @click="selectedImage = '{{ $selectedReview->receipt->url }}'; zoomModal = true"
                                class="w-full rounded-lg border border-[#E4E4E7] bg-[#FAFAFA] p-3 flex flex-col items-center cursor-pointer hover:border-[#18181B] transition-colors"
                            >
                                <img
                                    src="{{ $selectedReview->receipt->url }}"
                                    alt="Bukti Struk #{{ $selectedReview->id }}"
                                    class="max-h-72 rounded object-contain border border-[#E4E4E7] bg-white"
                                >
                                <span class="mt-2 text-[11px] font-mono-tabular text-[#71717A]">
                                    Foto Struk Unggahan Pengguna
                                </span>
                            </div>
                        @else
                            <div class="w-full rounded-lg border border-dashed border-[#D4D4D8] bg-[#FAFAFA] p-8 text-center space-y-1.5 text-[#71717A]">
                                <i data-lucide="image-off" class="w-6 h-6 mx-auto"></i>
                                <div class="text-xs">Tanpa lampiran bukti struk</div>
                            </div>
                        @endif

                        <!-- Right Details & Actions -->
                        <div class="space-y-4">
                            <div class="text-xs text-[#27272A] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md p-3 leading-relaxed">
                                "{{ $selectedReview->content }}"
                            </div>

                            @php
                                $scores = $selectedReview->criteriaScore;
                            @endphp
                            <div class="grid grid-cols-2 gap-1.5 font-mono-tabular text-xs">
                                <div class="px-2.5 py-1.5 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between">
                                    <span class="text-[#71717A]">Rasa</span>
                                    <span class="text-[#09090B] font-medium">{{ number_format($scores->taste_score ?? 1.0, 1) }}</span>
                                </div>
                                <div class="px-2.5 py-1.5 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between">
                                    <span class="text-[#71717A]">Suasana</span>
                                    <span class="text-[#09090B] font-medium">{{ number_format($scores->ambience_score ?? 1.0, 1) }}</span>
                                </div>
                                <div class="px-2.5 py-1.5 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between">
                                    <span class="text-[#71717A]">Wi-Fi</span>
                                    <span class="text-[#09090B] font-medium">{{ number_format($scores->wifi_socket_score ?? 1.0, 1) }}</span>
                                </div>
                                <div class="px-2.5 py-1.5 rounded bg-[#FAFAFA] border border-[#E4E4E7] flex justify-between">
                                    <span class="text-[#71717A]">Harga</span>
                                    <span class="text-[#09090B] font-medium">{{ number_format($scores->price_value_score ?? 1.0, 1) }}</span>
                                </div>
                            </div>

                            @if($selectedReview->isPending())
                                <div class="space-y-1">
                                    <label class="text-[11px] font-medium text-[#52525B]">Alasan Penolakan (jika ditolak)</label>
                                    <input
                                        type="text"
                                        x-model="rejectReason"
                                        maxlength="500"
                                        placeholder="Struk buram / nama tempat tidak sesuai..."
                                        class="w-full h-8 px-2.5 rounded-md border border-[#E4E4E7] text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
                                    >
                                </div>

                                <div class="flex flex-col gap-2">
                                    <button
                                        type="button"
                                        @click="approveModal = true"
                                        class="inline-flex items-center justify-center gap-1.5 w-full h-9 px-4 rounded-md text-xs font-medium bg-[#047857] text-white hover:bg-[#065F46] border border-[#047857] transition-colors cursor-pointer"
                                    >
                                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                                        Setujui (Aktifkan 1.5x)
                                    </button>
                                    <button
                                        type="button"
                                        @click="rejectModal = true"
                                        class="inline-flex items-center justify-center gap-1.5 w-full h-9 px-4 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] transition-colors cursor-pointer"
                                    >
                                        <i data-lucide="circle-x" class="w-4 h-4"></i>
                                        Tolak
                                    </button>
                                </div>
                            @else
                                @if($selectedReview->rejection_reason)
                                    <div class="text-xs text-[#DC2626] bg-[#FEF2F2] border border-[#FECACA] rounded-md px-3 py-2">
                                        <strong>Alasan penolakan:</strong> {{ $selectedReview->rejection_reason }}
                                    </div>
                                @endif

                                <div class="pt-2 border-t border-[#E4E4E7] flex items-center justify-between gap-2 text-xs text-[#71717A]">
                                    <span>
                                        Dimoderasi oleh <strong class="text-[#09090B]">{{ $selectedReview->verifier->name ?? 'Admin' }}</strong>
                                    </span>
                                    <button
                                        type="button"
                                        @click="takeDownModal = true"
                                        class="inline-flex items-center gap-1 h-7 px-2.5 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] cursor-pointer"
                                    >
                                        <i data-lucide="eye-off" class="w-3 h-3"></i>
                                        Take Down
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- MODALS FOR SELECTED REVIEW -->
                <x-admin.modal show="zoomModal" title="Pratinjau Struk" subtitle="{{ $selectedReview->place->name }}" max-width="max-w-3xl">
                    <div class="max-h-[75vh] overflow-auto flex items-center justify-center bg-[#FAFAFA] border border-[#E4E4E7] rounded-md p-3">
                        <img :src="selectedImage" alt="Pratinjau Struk" class="max-w-full h-auto object-contain">
                    </div>
                </x-admin.modal>

                <x-admin.modal show="approveModal" title="Setujui Bukti Struk?" subtitle="Aktivasi badge Verified (Bobot 1.5x)">
                    <div class="space-y-4">
                        <p class="text-xs text-[#52525B] leading-relaxed">
                            Ulasan <strong class="text-[#09090B]">#{{ $selectedReview->id }}</strong> oleh
                            <strong class="text-[#09090B]">{{ $selectedReview->user->name }}</strong> akan mendapat status
                            <strong class="text-[#09090B]">Verified (Bobot 1.5x)</strong> dan skor tempat
                            <strong class="text-[#09090B]">{{ $selectedReview->place->name }}</strong> akan otomatis dihitung ulang.
                        </p>
                        <form method="POST" action="{{ route('admin.moderation.approve', $selectedReview) }}" @submit="submitting = true" class="flex justify-end gap-2 pt-2 border-t border-[#E4E4E7]">
                            @csrf
                            <button type="button" @click="approveModal = false" class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" :disabled="submitting" class="inline-flex items-center justify-center gap-1.5 h-8 px-3.5 rounded-md text-xs font-medium bg-[#047857] text-white hover:bg-[#065F46] disabled:opacity-50 cursor-pointer">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                <span x-show="!submitting">Ya, Setujui Struk</span>
                                <span x-show="submitting">Memproses...</span>
                            </button>
                        </form>
                    </div>
                </x-admin.modal>

                <x-admin.modal show="rejectModal" title="Tolak Bukti Struk?" subtitle="Status berubah menjadi Unverified (Bobot 1.0x)">
                    <form method="POST" action="{{ route('admin.moderation.reject', $selectedReview) }}" @submit="submitting = true" class="space-y-3.5">
                        @csrf
                        <div class="space-y-1">
                            <label class="text-xs font-medium text-[#09090B]">Alasan Penolakan (Opsional)</label>
                            <textarea
                                name="reason"
                                x-model="rejectReason"
                                rows="3"
                                maxlength="500"
                                placeholder="Struk buram / nama tempat tidak sesuai..."
                                class="w-full rounded-md border border-[#E4E4E7] p-2.5 text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
                            ></textarea>
                        </div>
                        <div class="flex justify-end gap-2 pt-2 border-t border-[#E4E4E7]">
                            <button type="button" @click="rejectModal = false" class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" :disabled="submitting" class="inline-flex items-center justify-center h-8 px-3.5 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] disabled:opacity-50 cursor-pointer">
                                <span x-show="!submitting">Konfirmasi Tolak</span>
                                <span x-show="submitting">Memproses...</span>
                            </button>
                        </div>
                    </form>
                </x-admin.modal>

                <x-admin.modal show="takeDownModal" title="Take Down Ulasan Ini?" subtitle="Ulasan akan disembunyikan (soft-delete) dari publik">
                    <form method="POST" action="{{ route('admin.reviews.takedown', $selectedReview) }}" @submit="submitting = true" class="space-y-3.5">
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
                </x-admin.modal>
            @endif
        </div>
    @endif
</div>
@endsection

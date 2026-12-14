@extends('layouts.admin')

@section('title', 'Detail Validasi Ulasan #' . $review->id)
@section('page_title', 'Detail Validasi Ulasan #' . $review->id)

@section('content')
<div
    x-data="{
        zoomModal: false,
        approveModal: false,
        rejectModal: false,
        takeDownModal: false,
        restoreModal: false,
        submitting: false,
        selectedImage: '{{ $review->receipt ? $review->receipt->url : '' }}'
    }"
    @keydown.escape.window="zoomModal = false; approveModal = false; rejectModal = false; takeDownModal = false; restoreModal = false"
    class="space-y-5"
>
    <!-- Header Inspection Bar -->
    <div class="bg-white border border-[#E4E4E7] rounded-lg p-4 sm:p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-3 min-w-0">
            <a
                href="{{ $review->trashed() ? route('admin.reviews.index', ['status' => 'hidden']) : route('admin.moderation.index') }}"
                title="Kembali"
                class="inline-flex items-center justify-center h-8 w-8 rounded-md bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] transition-colors shrink-0"
            >
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base font-semibold text-[#09090B]">
                        <span class="font-mono-tabular text-[#71717A]">#{{ $review->id }}</span>
                        {{ $review->place->name }}
                    </h2>

                    @if($review->trashed())
                        <x-admin.badge variant="destructive">
                            <i data-lucide="eye-off" class="w-3 h-3"></i>
                            Disembunyikan
                        </x-admin.badge>
                    @endif

                    @if($review->status === 'verified')
                        <x-admin.badge variant="verified">
                            <i data-lucide="shield-check" class="w-3 h-3"></i>
                            Verified (Bobot 1.5x)
                        </x-admin.badge>
                    @elseif($review->status === 'pending')
                        <x-admin.badge variant="pending">
                            <i data-lucide="clock" class="w-3 h-3"></i>
                            Pending
                        </x-admin.badge>
                    @else
                        <x-admin.badge variant="neutral">
                            Unverified (Bobot 1.0x)
                        </x-admin.badge>
                    @endif
                </div>
                <p class="font-mono-tabular text-[11px] text-[#71717A] mt-0.5">
                    Diajukan {{ $review->created_at->format('d M Y, H:i') }} WIB · {{ $review->place->city }}
                </p>
            </div>
        </div>

        <!-- Quick Header Actions -->
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if($review->receipt)
                <button
                    type="button"
                    @click="selectedImage = '{{ $review->receipt->url }}'; zoomModal = true"
                    class="inline-flex items-center justify-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] transition-colors cursor-pointer"
                >
                    <i data-lucide="zoom-in" class="w-3.5 h-3.5"></i>
                    Perbesar Struk
                </button>
            @endif

            @if($review->trashed())
                <button
                    type="button"
                    @click="restoreModal = true"
                    class="inline-flex items-center justify-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-[#047857] text-white hover:bg-[#065F46] border border-[#047857] transition-colors cursor-pointer"
                >
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    Pulihkan Ulasan
                </button>
            @else
                <button
                    type="button"
                    @click="takeDownModal = true"
                    class="inline-flex items-center justify-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] transition-colors cursor-pointer"
                >
                    <i data-lucide="eye-off" class="w-3.5 h-3.5"></i>
                    Take Down
                </button>
            @endif
        </div>
    </div>

    <!-- Main 2-Column Inspector (matching ratingly-web receipt inspector) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <!-- Left Column: Receipt Evidence & Place Photos (5 cols) -->
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white border border-[#E4E4E7] rounded-lg p-5 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[#E4E4E7]">
                    <span class="text-xs font-semibold text-[#09090B] inline-flex items-center gap-1.5">
                        <i data-lucide="receipt-text" class="w-4 h-4 text-[#71717A]"></i>
                        Bukti Struk Pembayaran
                    </span>
                    <span class="font-mono-tabular text-[10px] uppercase text-[#71717A]">Privat Admin</span>
                </div>

                @if($review->receipt)
                    <div
                        @click="selectedImage = '{{ $review->receipt->url }}'; zoomModal = true"
                        class="w-full rounded-lg border border-[#E4E4E7] bg-[#FAFAFA] p-3 flex flex-col items-center cursor-pointer group hover:border-[#18181B] transition-colors"
                    >
                        <img
                            src="{{ $review->receipt->url }}"
                            alt="Bukti Struk #{{ $review->id }}"
                            class="max-h-80 rounded object-contain border border-[#E4E4E7] bg-white"
                        >
                        <span class="mt-2.5 text-[11px] font-mono-tabular text-[#71717A] group-hover:text-[#09090B] inline-flex items-center gap-1">
                            <i data-lucide="zoom-in" class="w-3 h-3"></i>
                            Klik untuk pratinjau penuh
                        </span>
                    </div>

                    <div class="p-3 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] text-xs text-[#52525B] space-y-1">
                        <div class="font-semibold text-[#09090B]">Checklist Audit Struk</div>
                        <ul class="list-disc list-inside space-y-0.5 text-[11px]">
                            <li>Nama merchant cocok dengan <strong class="text-[#09090B]">{{ $review->place->name }}</strong>.</li>
                            <li>Tanggal transaksi &amp; total pembayaran terbaca jelas.</li>
                            <li>Bukan struk duplikat atau hasil rekayasa.</li>
                        </ul>
                    </div>
                @else
                    <x-admin.empty-state
                        icon="image-off"
                        title="Tanpa Bukti Struk"
                        description="Ulasan ini tidak memiliki lampiran foto struk pembayaran."
                    />
                @endif
            </div>

            @php
                $placePhotos = $review->media->where('media_type', 'place_photo');
            @endphp
            @if($placePhotos->isNotEmpty())
                <div class="bg-white border border-[#E4E4E7] rounded-lg p-5 space-y-3">
                    <div class="text-xs font-semibold text-[#09090B] inline-flex items-center gap-1.5">
                        <i data-lucide="images" class="w-4 h-4 text-[#71717A]"></i>
                        Foto Suasana &amp; Menu ({{ $placePhotos->count() }})
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        @foreach($placePhotos as $photo)
                            <button
                                type="button"
                                @click="selectedImage = '{{ $photo->url }}'; zoomModal = true"
                                class="rounded-md overflow-hidden border border-[#E4E4E7] hover:border-[#18181B] bg-[#F4F4F5] transition-colors cursor-pointer"
                            >
                                <img src="{{ $photo->url }}" alt="Foto Tempat" class="w-full h-28 object-cover">
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column: Author, Place, Narrative, 4-Criteria, Actions (7 cols) -->
        <div class="lg:col-span-7 space-y-5">
            <!-- Author & Place Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white border border-[#E4E4E7] rounded-lg p-4 space-y-3">
                    <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Penulis Ulasan</div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-full bg-[#18181B] text-white font-mono-tabular text-xs font-semibold flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($review->user->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-[#09090B] truncate">{{ $review->user->name }}</div>
                            <div class="text-[11px] text-[#71717A] truncate">{{ $review->user->email }}</div>
                        </div>
                    </div>
                    <div class="pt-2.5 border-t border-[#F4F4F5] flex items-center justify-between text-xs text-[#71717A]">
                        <span>Riwayat Kontribusi</span>
                        <strong class="font-mono-tabular text-[#09090B]">{{ $review->user->reviews_count ?? 0 }} ulasan</strong>
                    </div>
                </div>

                <div class="bg-white border border-[#E4E4E7] rounded-lg p-4 space-y-3">
                    <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Tempat Kuliner</div>
                    <div>
                        <div class="text-xs font-semibold text-[#09090B]">{{ $review->place->name }}</div>
                        <div class="text-[11px] text-[#71717A] mt-0.5">
                            {{ $review->place->category->name ?? 'Kuliner' }} · {{ $review->place->city }}
                        </div>
                    </div>
                    <div class="pt-2.5 border-t border-[#F4F4F5] flex items-center justify-between text-xs text-[#71717A]">
                        <span>Skor Terbobot</span>
                        <span class="font-mono-tabular font-semibold text-[#09090B] inline-flex items-center gap-1">
                            <i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706]"></i>
                            {{ number_format($review->place->avg_rating, 2) }} ({{ $review->place->total_reviews }})
                        </span>
                    </div>
                </div>
            </div>

            <!-- Review Content & Multi-Criteria Breakdown -->
            <div class="bg-white border border-[#E4E4E7] rounded-lg p-5 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-[#E4E4E7]">
                    <span class="text-xs font-semibold text-[#09090B]">Isi Ulasan &amp; Penilaian 4 Kriteria</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] font-mono-tabular text-xs font-semibold text-[#09090B]">
                        <i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706]"></i>
                        {{ number_format($review->overall_rating, 1) }} / 5.0
                    </span>
                </div>

                <div class="text-xs text-[#27272A] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md p-3.5 leading-relaxed">
                    "{{ $review->content }}"
                </div>

                @if($review->rejection_reason)
                    <div class="text-xs text-[#DC2626] bg-[#FEF2F2] border border-[#FECACA] rounded-md px-3.5 py-2.5 flex items-start gap-2">
                        <i data-lucide="triangle-alert" class="w-4 h-4 shrink-0 mt-0.5"></i>
                        <div><strong>Catatan Penolakan:</strong> {{ $review->rejection_reason }}</div>
                    </div>
                @endif

                @php
                    $scores = $review->criteriaScore;
                @endphp
                <div class="space-y-2.5 pt-1">
                    <x-admin.criteria-meter label="Rasa" :value="$scores->taste_score ?? 1.0" icon="utensils" />
                    <x-admin.criteria-meter label="Suasana" :value="$scores->ambience_score ?? 1.0" icon="armchair" />
                    <x-admin.criteria-meter label="Wi-Fi & Colokan" :value="$scores->wifi_socket_score ?? 1.0" icon="wifi" />
                    <x-admin.criteria-meter label="Nilai Harga" :value="$scores->price_value_score ?? 1.0" icon="tag" />
                </div>

                <!-- Decision Panel (matching ratingly-web stacked action buttons) -->
                @if(! $review->trashed() && $review->isPending())
                    <div class="pt-4 border-t border-[#E4E4E7] flex flex-col sm:flex-row gap-2">
                        <button
                            type="button"
                            @click="approveModal = true"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 h-9 px-4 rounded-md text-xs font-medium bg-[#047857] text-white hover:bg-[#065F46] border border-[#047857] transition-colors cursor-pointer"
                        >
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                            Setujui (Aktifkan 1.5x)
                        </button>
                        <button
                            type="button"
                            @click="rejectModal = true"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 h-9 px-4 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] transition-colors cursor-pointer"
                        >
                            <i data-lucide="circle-x" class="w-4 h-4"></i>
                            Tolak Struk
                        </button>
                    </div>
                @elseif(! $review->trashed())
                    <div class="pt-3 border-t border-[#E4E4E7] flex items-center justify-between text-xs text-[#71717A]">
                        <span>Dimoderasi oleh <strong class="text-[#09090B]">{{ $review->verifier->name ?? 'Admin' }}</strong></span>
                        <span class="font-mono-tabular">{{ $review->verified_at ? $review->verified_at->format('d M Y, H:i') : '-' }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- MODAL 1: ZOOM RECEIPT -->
    <x-admin.modal show="zoomModal" title="Pratinjau Struk" subtitle="Resolusi penuh bukti unggahan pengguna" max-width="max-w-3xl">
        <div class="max-h-[75vh] overflow-auto flex items-center justify-center bg-[#FAFAFA] border border-[#E4E4E7] rounded-md p-3">
            <img :src="selectedImage" alt="Pratinjau Struk" class="max-w-full h-auto object-contain">
        </div>
    </x-admin.modal>

    <!-- MODAL 2: APPROVE CONFIRMATION -->
    <x-admin.modal show="approveModal" title="Setujui Bukti Struk Pembayaran?" subtitle="Aktivasi badge Verified dan bobot 1.5x">
        <div class="space-y-4">
            <p class="text-xs text-[#52525B] leading-relaxed">
                Ulasan ini akan mendapatkan lencana <strong class="text-[#09090B]">Verified (Bobot 1.5x)</strong>.
                Rating agregat tempat <strong class="text-[#09090B]">{{ $review->place->name }}</strong> akan otomatis dihitung ulang.
            </p>
            <form method="POST" action="{{ route('admin.moderation.approve', $review) }}" @submit="submitting = true" class="flex justify-end gap-2 pt-2 border-t border-[#E4E4E7]">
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

    <!-- MODAL 3: REJECT CONFIRMATION -->
    <x-admin.modal show="rejectModal" title="Tolak Bukti Struk Pembayaran" subtitle="Status ulasan berubah menjadi Unverified (Bobot 1.0x)">
        <form method="POST" action="{{ route('admin.moderation.reject', $review) }}" @submit="submitting = true" class="space-y-3.5">
            @csrf
            <div class="space-y-1">
                <label class="text-xs font-medium text-[#09090B]">Alasan Penolakan (Opsional)</label>
                <textarea
                    name="reason"
                    rows="3"
                    maxlength="500"
                    placeholder="Contoh: Struk buram, tanggal kedaluwarsa, atau nama tempat tidak sesuai..."
                    class="w-full rounded-md border border-[#E4E4E7] p-2.5 text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
                ></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-[#E4E4E7]">
                <button type="button" @click="rejectModal = false" class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] cursor-pointer">
                    Batal
                </button>
                <button type="submit" :disabled="submitting" class="inline-flex items-center justify-center gap-1.5 h-8 px-3.5 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] disabled:opacity-50 cursor-pointer">
                    <span x-show="!submitting">Konfirmasi Tolak</span>
                    <span x-show="submitting">Memproses...</span>
                </button>
            </div>
        </form>
    </x-admin.modal>

    <!-- MODAL 4: TAKE DOWN CONFIRMATION -->
    <x-admin.modal show="takeDownModal" title="Take Down Ulasan Ini?" subtitle="Ulasan akan disembunyikan (soft-delete) dari publik">
        <form method="POST" action="{{ route('admin.reviews.takedown', $review) }}" @submit="submitting = true" class="space-y-3.5">
            @csrf
            <div class="space-y-1">
                <label class="text-xs font-medium text-[#09090B]">Alasan Take Down</label>
                <textarea
                    name="reason"
                    rows="3"
                    maxlength="500"
                    placeholder="Contoh: Spam promosi, ujaran kebencian, atau melanggar pedoman komunitas..."
                    class="w-full rounded-md border border-[#E4E4E7] p-2.5 text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
                    required
                ></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-[#E4E4E7]">
                <button type="button" @click="takeDownModal = false" class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] cursor-pointer">
                    Batal
                </button>
                <button type="submit" :disabled="submitting" class="inline-flex items-center justify-center gap-1.5 h-8 px-3.5 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] disabled:opacity-50 cursor-pointer">
                    <span x-show="!submitting">Sembunyikan Ulasan</span>
                    <span x-show="submitting">Memproses...</span>
                </button>
            </div>
        </form>
    </x-admin.modal>

    <!-- MODAL 5: RESTORE CONFIRMATION -->
    <x-admin.modal show="restoreModal" title="Pulihkan Ulasan Ini?" subtitle="Status moderasi sebelumnya tetap dipertahankan">
        <div class="space-y-4">
            <p class="text-xs text-[#52525B] leading-relaxed">
                Ulasan akan dikembalikan ke publik dengan status asal
                <strong class="font-mono-tabular text-[#09090B] px-1.5 py-0.5 rounded bg-[#F4F4F5] border border-[#E4E4E7]">{{ $review->status }}</strong>
                tanpa diubah. Rating agregat tempat akan otomatis dihitung ulang.
            </p>
            <form method="POST" action="{{ route('admin.reviews.restore', $review) }}" @submit="submitting = true" class="flex justify-end gap-2 pt-2 border-t border-[#E4E4E7]">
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
</div>
@endsection

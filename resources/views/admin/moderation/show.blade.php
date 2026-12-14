@extends('layouts.admin')

@section('title', 'Detail Validasi Ulasan #' . $review->id)
@section('page_title', 'Pemeriksaan & Validasi Bukti Struk')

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
    class="space-y-6"
>
    <!-- Top Header Bar & Status -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-5 rounded-xl border border-[#E4E4E7]">
        <div class="flex items-start sm:items-center gap-3">
            <a href="{{ $review->trashed() ? route('admin.reviews.index', ['status' => 'hidden']) : route('admin.moderation.index') }}"
               class="p-2 rounded-lg bg-[#FAFAFA] hover:bg-[#F4F4F5] text-[#52525B] hover:text-[#09090B] border border-[#E4E4E7] transition-colors shrink-0">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base font-semibold text-[#09090B]">
                        <span class="font-mono text-[#71717A]">#{{ $review->id }}</span>
                        &bull; {{ $review->place->name }}
                    </h2>

                    @if($review->trashed())
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                            <i data-lucide="eye-off" class="w-3.5 h-3.5"></i>
                            Disembunyikan (Takedown)
                        </span>
                    @endif

                    @if($review->status === 'verified')
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <i data-lucide="badge-check" class="w-3.5 h-3.5"></i>
                            Verified (Bobot 1.5x)
                        </span>
                    @elseif($review->status === 'pending')
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                            <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                            Pending Validation
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F4F4F5] text-[#52525B] border border-[#E4E4E7]">
                            <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                            Unverified (Bobot 1.0x)
                        </span>
                    @endif
                </div>
                <p class="font-mono text-xs text-[#71717A] mt-1">
                    Diajukan pada {{ $review->created_at->format('d F Y, H:i') }} WIB
                </p>
            </div>
        </div>

        <!-- Moderation Quick Actions -->
        <div class="flex flex-wrap items-center gap-2">
            @if($review->trashed())
                <button
                    type="button"
                    @click="restoreModal = true"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-medium transition-colors"
                >
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    Pulihkan Ulasan
                </button>
            @else
                @if($review->isPending())
                    <button
                        type="button"
                        @click="rejectModal = true"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 rounded-lg text-xs font-medium transition-colors"
                    >
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        Tolak Struk
                    </button>
                    <button
                        type="button"
                        @click="approveModal = true"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-medium transition-colors"
                    >
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        Setujui Struk
                    </button>
                @else
                    <div class="text-xs text-[#52525B] bg-[#FAFAFA] px-3 py-2 rounded-lg border border-[#E4E4E7]">
                        Dimoderasi oleh <strong class="text-[#09090B]">{{ $review->verifier->name ?? 'Admin' }}</strong>
                        <span class="font-mono text-[11px] text-[#71717A]">
                            ({{ $review->verified_at ? $review->verified_at->format('d M Y, H:i') : '-' }})
                        </span>
                    </div>
                @endif

                <button
                    type="button"
                    @click="takeDownModal = true"
                    class="inline-flex items-center gap-1.5 px-3 py-2 text-[#52525B] hover:text-red-700 bg-[#FAFAFA] hover:bg-red-50 border border-[#E4E4E7] hover:border-red-200 rounded-lg text-xs font-medium transition-colors"
                    title="Take Down Ulasan"
                >
                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    <span>Take Down</span>
                </button>
            @endif
        </div>
    </div>

    <!-- 2 Columns Grid: Left (Evidence & Media) vs Right (Review & Place Detail) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column: Receipt & Media Inspection (5 Cols) -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white p-5 rounded-xl border border-[#E4E4E7] space-y-4">
                <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-3">
                    <div class="flex items-center gap-2">
                        <i data-lucide="receipt-text" class="w-4 h-4 text-[#B84A27]"></i>
                        <h3 class="text-sm font-semibold text-[#09090B]">Bukti Struk Pembayaran</h3>
                    </div>
                    <span class="text-[11px] text-[#71717A]">Klik untuk perbesar</span>
                </div>

                @if($review->receipt)
                    <div
                        class="relative group rounded-lg overflow-hidden border border-[#E4E4E7] bg-[#FAFAFA] cursor-pointer"
                        @click="selectedImage = '{{ $review->receipt->url }}'; zoomModal = true"
                    >
                        <img src="{{ $review->receipt->url }}" alt="Bukti Struk" class="w-full h-80 sm:h-96 object-contain p-3">
                        <div class="absolute inset-0 bg-[#09090B]/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white text-[#09090B] rounded-lg text-xs font-medium border border-[#E4E4E7]">
                                <i data-lucide="zoom-in" class="w-3.5 h-3.5"></i>
                                Resolusi Penuh
                            </span>
                        </div>
                    </div>
                    <div class="p-3.5 bg-[#FAFAFA] rounded-lg border border-[#E4E4E7] text-xs text-[#52525B] space-y-1.5">
                        <p class="font-semibold text-[#09090B]">Panduan Verifikasi Struk:</p>
                        <ul class="list-disc list-inside space-y-1 text-[#52525B]">
                            <li>Nama tempat sesuai dengan <strong class="text-[#09090B]">{{ $review->place->name }}</strong>.</li>
                            <li>Tanggal transaksi dan status pembayaran (Tunai/QRIS/Lunas) terbaca jelas.</li>
                            <li>Bukan struk hasil rekayasa, duplikat, atau dari merchant berbeda.</li>
                        </ul>
                    </div>
                @else
                    <div class="p-8 text-center bg-[#FAFAFA] rounded-lg border border-dashed border-[#D4D4D8] text-[#71717A] space-y-2">
                        <i data-lucide="image-off" class="w-7 h-7 mx-auto text-[#A1A1AA]"></i>
                        <p class="text-xs">Tidak ada bukti struk pembayaran terlampir pada ulasan ini.</p>
                    </div>
                @endif
            </div>

            <!-- Uploaded Place Photos -->
            @php
                $placePhotos = $review->media->where('media_type', 'place_photo');
            @endphp
            @if($placePhotos->isNotEmpty())
                <div class="bg-white p-5 rounded-xl border border-[#E4E4E7] space-y-3">
                    <div class="flex items-center gap-2">
                        <i data-lucide="images" class="w-4 h-4 text-[#B84A27]"></i>
                        <h3 class="text-sm font-semibold text-[#09090B]">Foto Suasana &amp; Menu</h3>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach($placePhotos as $photo)
                            <div
                                class="rounded-lg overflow-hidden border border-[#E4E4E7] bg-[#FAFAFA] cursor-pointer hover:opacity-90 transition-opacity"
                                @click="selectedImage = '{{ $photo->url }}'; zoomModal = true"
                            >
                                <img src="{{ $photo->url }}" alt="Foto Tempat" class="w-full h-32 object-cover">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column: User Info, Narrative & 4-Criteria Scores (7 Cols) -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Author & Place Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white p-4 rounded-xl border border-[#E4E4E7]">
                    <span class="text-[11px] font-semibold text-[#71717A] uppercase tracking-wider block mb-3">Penulis Ulasan</span>
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-[#B84A27]/10 border border-[#B84A27]/20 flex items-center justify-center text-[#B84A27] font-semibold text-xs shrink-0">
                            {{ strtoupper(substr($review->user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-semibold text-[#09090B] text-sm truncate">{{ $review->user->name }}</p>
                            <p class="text-xs text-[#71717A] truncate">{{ $review->user->email }}</p>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-[#E4E4E7] flex items-center justify-between text-xs text-[#71717A]">
                        <span>Total Ulasan User</span>
                        <strong class="font-mono text-[#09090B]">{{ $review->user->reviews_count ?? 0 }} ulasan</strong>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-xl border border-[#E4E4E7]">
                    <span class="text-[11px] font-semibold text-[#71717A] uppercase tracking-wider block mb-3">Tempat Kuliner</span>
                    <div>
                        <p class="font-semibold text-[#09090B] text-sm">{{ $review->place->name }}</p>
                        <p class="text-xs text-[#71717A] mt-0.5">{{ $review->place->category->name ?? 'Kuliner' }} &bull; {{ $review->place->city }}</p>
                    </div>
                    <div class="mt-3 pt-3 border-t border-[#E4E4E7] flex items-center justify-between text-xs text-[#71717A]">
                        <span>Rating Agregat Tempat</span>
                        <span class="inline-flex items-center gap-1 font-mono font-semibold text-[#09090B]">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-500 text-amber-500"></i>
                            {{ number_format($review->place->avg_rating, 2) }} ({{ $review->place->total_reviews }})
                        </span>
                    </div>
                </div>
            </div>

            <!-- Review Narrative Content -->
            <div class="bg-white p-5 rounded-xl border border-[#E4E4E7] space-y-3">
                <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-3">
                    <h3 class="text-sm font-semibold text-[#09090B]">Narasi Ulasan Pelanggan</h3>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] font-mono font-semibold text-xs text-[#09090B]">
                        <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-500 text-amber-500"></i>
                        {{ number_format($review->overall_rating, 1) }} / 5.0
                    </div>
                </div>
                <p class="text-sm text-[#09090B] leading-relaxed bg-[#FAFAFA] p-4 rounded-lg border border-[#E4E4E7]">
                    "{{ $review->content }}"
                </p>
                @if($review->rejection_reason)
                    <div class="p-3.5 bg-red-50 border border-red-200 rounded-lg text-xs text-red-800 flex items-start gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 shrink-0 mt-0.5"></i>
                        <div>
                            <strong>Catatan Penolakan:</strong> {{ $review->rejection_reason }}
                        </div>
                    </div>
                @endif
            </div>

            <!-- 4-Criteria Score Grid -->
            @php
                $scores = $review->criteriaScore;
            @endphp
            <div class="bg-white p-5 rounded-xl border border-[#E4E4E7] space-y-4">
                <div class="border-b border-[#E4E4E7] pb-3">
                    <h3 class="text-sm font-semibold text-[#09090B]">Rincian Multi-Criteria Rating (1.0 – 5.0)</h3>
                    <p class="text-xs text-[#71717A] mt-0.5">4 parameter terpisah pembentuk overall_rating</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="p-3.5 rounded-lg bg-[#FAFAFA] border border-[#E4E4E7] space-y-2">
                        <div class="flex items-center justify-between text-xs font-medium">
                            <span class="text-[#52525B] flex items-center gap-1.5">
                                <i data-lucide="utensils" class="w-3.5 h-3.5 text-[#B84A27]"></i>
                                Rasa Makanan &amp; Minuman
                            </span>
                            <span class="font-mono font-semibold text-[#09090B]">{{ number_format($scores->taste_score ?? 1.0, 1) }}</span>
                        </div>
                        <div class="w-full bg-[#E4E4E7] h-1.5 rounded-full overflow-hidden">
                            <div class="bg-[#B84A27] h-full rounded-full" style="width: {{ (($scores->taste_score ?? 1.0) / 5) * 100 }}%"></div>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-lg bg-[#FAFAFA] border border-[#E4E4E7] space-y-2">
                        <div class="flex items-center justify-between text-xs font-medium">
                            <span class="text-[#52525B] flex items-center gap-1.5">
                                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#B84A27]"></i>
                                Suasana &amp; Kenyamanan
                            </span>
                            <span class="font-mono font-semibold text-[#09090B]">{{ number_format($scores->ambience_score ?? 1.0, 1) }}</span>
                        </div>
                        <div class="w-full bg-[#E4E4E7] h-1.5 rounded-full overflow-hidden">
                            <div class="bg-[#09090B] h-full rounded-full" style="width: {{ (($scores->ambience_score ?? 1.0) / 5) * 100 }}%"></div>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-lg bg-[#FAFAFA] border border-[#E4E4E7] space-y-2">
                        <div class="flex items-center justify-between text-xs font-medium">
                            <span class="text-[#52525B] flex items-center gap-1.5">
                                <i data-lucide="wifi" class="w-3.5 h-3.5 text-[#B84A27]"></i>
                                Wi-Fi &amp; Colokan Listrik
                            </span>
                            <span class="font-mono font-semibold text-[#09090B]">{{ number_format($scores->wifi_socket_score ?? 1.0, 1) }}</span>
                        </div>
                        <div class="w-full bg-[#E4E4E7] h-1.5 rounded-full overflow-hidden">
                            <div class="bg-[#09090B] h-full rounded-full" style="width: {{ (($scores->wifi_socket_score ?? 1.0) / 5) * 100 }}%"></div>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-lg bg-[#FAFAFA] border border-[#E4E4E7] space-y-2">
                        <div class="flex items-center justify-between text-xs font-medium">
                            <span class="text-[#52525B] flex items-center gap-1.5">
                                <i data-lucide="banknote" class="w-3.5 h-3.5 text-[#B84A27]"></i>
                                Rasio Nilai Harga
                            </span>
                            <span class="font-mono font-semibold text-[#09090B]">{{ number_format($scores->price_value_score ?? 1.0, 1) }}</span>
                        </div>
                        <div class="w-full bg-[#E4E4E7] h-1.5 rounded-full overflow-hidden">
                            <div class="bg-emerald-600 h-full rounded-full" style="width: {{ (($scores->price_value_score ?? 1.0) / 5) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Footer for Pending Reviews -->
            @if(! $review->trashed() && $review->isPending())
                <div class="bg-white p-5 rounded-xl border border-[#E4E4E7] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="text-xs text-[#52525B]">
                        <strong class="text-[#09090B]">Keputusan Moderasi:</strong> Verifikasi struk agar bobot 1.5x berlaku pada agregat tempat.
                    </div>
                    <div class="flex items-center gap-2.5 w-full sm:w-auto">
                        <button type="button" @click="rejectModal = true" class="flex-1 sm:flex-initial px-4 py-2 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 rounded-lg text-xs font-medium transition-colors">
                            Tolak Bukti Struk
                        </button>
                        <button type="button" @click="approveModal = true" class="flex-1 sm:flex-initial px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-medium transition-colors">
                            Setujui &amp; Verifikasi
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- MODAL 1: ZOOM IMAGE -->
    <div x-show="zoomModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-[#09090B]/75 backdrop-blur-[2px] flex items-center justify-center p-4" @click.self="zoomModal = false">
        <div class="relative bg-white rounded-xl border border-[#E4E4E7] max-w-4xl w-full p-4 overflow-hidden">
            <div class="flex items-center justify-between border-b border-[#E4E4E7] pb-3 mb-3">
                <h4 class="text-sm font-semibold text-[#09090B]">Preview Resolusi Penuh</h4>
                <button type="button" @click="zoomModal = false" class="p-1.5 rounded-lg text-[#71717A] hover:text-[#09090B] hover:bg-[#F4F4F5]">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <div class="max-h-[80vh] overflow-auto flex items-center justify-center bg-[#FAFAFA] rounded-lg border border-[#E4E4E7] p-2">
                <img :src="selectedImage" alt="Preview Struk" class="max-w-full h-auto object-contain">
            </div>
        </div>
    </div>

    <!-- MODAL 2: APPROVE CONFIRMATION -->
    <div x-show="approveModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-[#09090B]/60 backdrop-blur-[2px] flex items-center justify-center p-4" @click.self="approveModal = false">
        <div class="relative bg-white rounded-xl border border-[#E4E4E7] max-w-md w-full p-6 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center shrink-0">
                    <i data-lucide="badge-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#09090B]">Setujui Bukti Struk Pembayaran?</h3>
                    <p class="text-xs text-[#52525B] mt-1 leading-relaxed">
                        Ulasan ini akan mendapatkan lencana <strong class="text-[#09090B]">Verified (Bobot 1.5x)</strong>. Rating agregat tempat <strong class="text-[#09090B]">{{ $review->place->name }}</strong> akan otomatis dihitung ulang.
                    </p>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.moderation.approve', $review) }}" @submit="submitting = true" class="flex items-center gap-2.5 pt-2">
                @csrf
                <button type="button" @click="approveModal = false" class="flex-1 px-4 py-2 bg-[#FAFAFA] hover:bg-[#F4F4F5] text-[#09090B] border border-[#E4E4E7] text-xs font-medium rounded-lg transition-colors">
                    Batal
                </button>
                <button type="submit" :disabled="submitting" class="flex-1 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 text-white text-xs font-medium rounded-lg transition-colors">
                    <span x-show="!submitting">Ya, Setujui Struk</span>
                    <span x-show="submitting">Memproses...</span>
                </button>
            </form>
        </div>
    </div>

    <!-- MODAL 3: REJECT CONFIRMATION -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-[#09090B]/60 backdrop-blur-[2px] flex items-center justify-center p-4" @click.self="rejectModal = false">
        <div class="relative bg-white rounded-xl border border-[#E4E4E7] max-w-md w-full p-6 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg bg-red-50 text-red-700 border border-red-200 flex items-center justify-center shrink-0">
                    <i data-lucide="x-circle" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#09090B]">Tolak Bukti Struk Pembayaran</h3>
                    <p class="text-xs text-[#52525B] mt-0.5">Status ulasan akan menjadi <strong class="text-[#09090B]">Unverified (Bobot 1.0x)</strong>.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.moderation.reject', $review) }}" @submit="submitting = true" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#09090B] mb-1.5">Alasan Penolakan (Opsional)</label>
                    <textarea
                        name="reason"
                        rows="3"
                        maxlength="500"
                        placeholder="Contoh: Foto struk buram, tanggal kedaluwarsa, atau tempat berbeda..."
                        class="w-full text-xs p-3 rounded-lg border border-[#E4E4E7] bg-[#FAFAFA] text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:bg-white focus:border-[#B84A27] focus:ring-2 focus:ring-[#B84A27]/15"
                    ></textarea>
                </div>
                <div class="flex items-center gap-2.5 pt-1">
                    <button type="button" @click="rejectModal = false" class="flex-1 px-4 py-2 bg-[#FAFAFA] hover:bg-[#F4F4F5] text-[#09090B] border border-[#E4E4E7] text-xs font-medium rounded-lg">
                        Batal
                    </button>
                    <button type="submit" :disabled="submitting" class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 disabled:opacity-60 text-white text-xs font-medium rounded-lg">
                        <span x-show="!submitting">Konfirmasi Tolak</span>
                        <span x-show="submitting">Memproses...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 4: TAKE DOWN CONFIRMATION -->
    <div x-show="takeDownModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-[#09090B]/60 backdrop-blur-[2px] flex items-center justify-center p-4" @click.self="takeDownModal = false">
        <div class="relative bg-white rounded-xl border border-[#E4E4E7] max-w-md w-full p-6 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg bg-[#09090B] text-white flex items-center justify-center shrink-0">
                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#09090B]">Take Down Ulasan Ini?</h3>
                    <p class="text-xs text-[#52525B] mt-0.5">Ulasan akan disembunyikan (soft-delete) dari publik dan dapat dipulihkan kembali.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.reviews.takedown', $review) }}" @submit="submitting = true" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#09090B] mb-1.5">Catatan Tindakan Moderasi</label>
                    <textarea
                        name="reason"
                        rows="3"
                        maxlength="500"
                        placeholder="Masukkan alasan take down (misal: spam, ujaran kebencian, tautan berbahaya)..."
                        class="w-full text-xs p-3 rounded-lg border border-[#E4E4E7] bg-[#FAFAFA] text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:bg-white focus:border-[#B84A27] focus:ring-2 focus:ring-[#B84A27]/15"
                        required
                    ></textarea>
                </div>
                <div class="flex items-center gap-2.5 pt-1">
                    <button type="button" @click="takeDownModal = false" class="flex-1 px-4 py-2 bg-[#FAFAFA] hover:bg-[#F4F4F5] text-[#09090B] border border-[#E4E4E7] text-xs font-medium rounded-lg">
                        Batal
                    </button>
                    <button type="submit" :disabled="submitting" class="flex-1 px-4 py-2 bg-[#09090B] hover:bg-[#27272A] disabled:opacity-60 text-white text-xs font-medium rounded-lg">
                        <span x-show="!submitting">Ya, Sembunyikan</span>
                        <span x-show="submitting">Memproses...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 5: RESTORE CONFIRMATION -->
    <div x-show="restoreModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-[#09090B]/60 backdrop-blur-[2px] flex items-center justify-center p-4" @click.self="restoreModal = false">
        <div class="relative bg-white rounded-xl border border-[#E4E4E7] max-w-md w-full p-6 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center shrink-0">
                    <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#09090B]">Pulihkan Ulasan Ini?</h3>
                    <p class="text-xs text-[#52525B] mt-1 leading-relaxed">
                        Ulasan akan dikembalikan ke daftar aktif dengan mempertahankan status moderasi sebelumnya
                        (<strong class="font-mono text-[#09090B]">{{ $review->status }}</strong>). Rating agregat tempat akan dihitung ulang otomatis.
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.reviews.restore', $review) }}" @submit="submitting = true" class="flex items-center gap-2.5 pt-2">
                @csrf
                <button type="button" @click="restoreModal = false" class="flex-1 px-4 py-2 bg-[#FAFAFA] hover:bg-[#F4F4F5] text-[#09090B] border border-[#E4E4E7] text-xs font-medium rounded-lg">
                    Batal
                </button>
                <button type="submit" :disabled="submitting" class="flex-1 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 text-white text-xs font-medium rounded-lg">
                    <span x-show="!submitting">Ya, Pulihkan Ulasan</span>
                    <span x-show="submitting">Memulihkan...</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

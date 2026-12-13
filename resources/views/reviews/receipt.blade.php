@extends('layouts.app')

@section('title', 'Upload Bukti Struk — RatingLy')

@section('content')
@php
    if (! isset($review) || ! is_object($review)) {
        $review = (object) [
            'id' => 1,
            'overall_rating' => 4.5,
            'status' => 'pending',
            'place' => (object) [
                'id' => 1,
                'name' => 'Kopi Selasar Cimahi',
                'slug' => 'kopi-selasar-cimahi',
            ],
            'receipt' => null,
        ];
    }

    $place = $review->place ?? null;
    $uploadAction = \Illuminate\Support\Facades\Route::has('reviews.receipt.store')
        ? route('reviews.receipt.store', $review->id ?? $review)
        : '#';
    $catalogUrl = \Illuminate\Support\Facades\Route::has('places.index') ? route('places.index') : url('/');
    $skipUrl = \Illuminate\Support\Facades\Route::has('places.show') && $place
        ? route('places.show', $place->id ?? $place)
        : (\Illuminate\Support\Facades\Route::has('places.reviews.index')
            ? route('places.reviews.index', $place->id ?? 1)
            : url('/'));
@endphp

<div class="max-w-3xl mx-auto space-y-5" x-data="{
    fileName: '',
    fileSizeText: '',
    previewUrl: '{{ $review->receipt?->url ?? '' }}',
    onFileChange(event) {
        const file = event.target.files[0];
        if (!file) return;
        this.fileName = file.name;
        this.fileSizeText = Math.max(1, Math.round(file.size / 1024)) + ' KB';
        this.previewUrl = URL.createObjectURL(file);
    }
}">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs text-[#71717A]">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-1 text-[#09090B] font-medium hover:text-[#B84A27] transition-colors">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            Beranda
        </a>
        <span>/</span>
        <a href="{{ $catalogUrl }}" class="hover:text-[#09090B] transition-colors">Katalog</a>
        <span>/</span>
        <a href="{{ $skipUrl }}" class="hover:text-[#09090B] transition-colors truncate max-w-[160px] sm:max-w-xs">{{ $place->name ?? 'Kopi Selasar Cimahi' }}</a>
        <span>/</span>
        <span class="text-[#09090B] font-medium">Upload Struk</span>
    </nav>

    <!-- Step Progress Bar -->
    <div class="bg-white border border-[#E4E4E7] rounded-xl p-3.5 sm:p-4">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-[#ECFDF5] text-[#047857] border border-[#A7F3D0] font-medium">
                <i data-lucide="check" class="w-3.5 h-3.5" data-stroke-width="2.25"></i>
                <span>1. Ulasan Disimpan (<span class="font-mono-tabular">{{ number_format((float) ($review->overall_rating ?? 4.5), 1) }}</span>)</span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-[#18181B] text-white border border-[#18181B] font-medium">
                <span class="w-1.5 h-1.5 rounded-full bg-[#B84A27]"></span>
                <span>2. Upload Bukti Struk</span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-[#FAFAFA] text-[#71717A] border border-[#E4E4E7] font-medium">
                <span>3. Validasi Admin (1.5&times;)</span>
            </span>
        </div>
    </div>

    <!-- Main Receipt Upload Card -->
    <div class="bg-white border border-[#E4E4E7] rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E4E4E7] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
                    VERIFIKASI STRUK ULASAN &middot; {{ $place->name ?? 'Kopi Selasar Cimahi' }}
                </div>
                <h1 class="text-lg font-semibold tracking-tight text-[#09090B]">
                    Upload Bukti Struk Pembayaran
                </h1>
            </div>

            @if(($review->status ?? '') === 'pending')
                <span class="inline-flex items-center gap-1 self-start sm:self-center rounded-md px-2 py-0.5 text-[11px] font-medium bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A] shrink-0">
                    Menunggu Review Admin
                </span>
            @endif
        </div>

        <form method="POST" action="{{ $uploadAction }}" enctype="multipart/form-data" class="p-5 sm:p-6 space-y-5">
            @csrf

            @if($errors->any())
                <div class="p-3.5 rounded-lg bg-[#FEF2F2] border border-[#FECACA] text-[#DC2626] text-xs space-y-1">
                    <p class="font-semibold flex items-center gap-1.5">
                        <i data-lucide="circle-alert" class="w-3.5 h-3.5 shrink-0"></i>
                        Upload struk gagal divalidasi:
                    </p>
                    @foreach($errors->all() as $error)
                        <p class="pl-5">&bull; {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
                <!-- Left Column: Dropzone & Verification Rules -->
                <div class="space-y-4">
                    <label for="receipt_input"
                           class="flex flex-col items-center justify-center gap-1.5 p-6 rounded-xl border border-dashed border-[#D4D4D8] bg-[#FAFAFA] hover:border-[#18181B] hover:bg-[#F4F4F5]/60 transition-colors cursor-pointer text-center">
                        <input id="receipt_input"
                               type="file"
                               name="receipt"
                               required
                               accept="image/jpeg,image/png,image/webp"
                               @change="onFileChange($event)"
                               class="sr-only">
                        <span class="w-9 h-9 rounded-lg bg-white border border-[#E4E4E7] flex items-center justify-center text-[#52525B] mb-1">
                            <i data-lucide="upload" class="w-4 h-4"></i>
                        </span>
                        <span class="text-xs font-semibold text-[#09090B]" x-text="previewUrl ? 'Ganti Foto Struk' : 'Unggah Foto Struk'">
                            Unggah Foto Struk
                        </span>
                        <span class="font-mono-tabular text-[11px] text-[#71717A]">JPG / PNG / WEBP &middot; Maks 2 MB</span>
                    </label>

                    <div class="p-3.5 rounded-lg bg-[#FAFAFA] border border-[#E4E4E7] text-xs text-[#52525B] space-y-2">
                        <div class="font-semibold text-[#09090B] flex items-center gap-1.5">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#047857] shrink-0"></i>
                            <span>Syarat Lolos Verifikasi (1.5&times;)</span>
                        </div>
                        <ul class="space-y-1 text-[11px] leading-relaxed text-[#52525B] list-disc list-inside">
                            <li>Nama tempat di struk sesuai dengan <strong class="text-[#09090B]">{{ $place->name ?? 'Kopi Selasar Cimahi' }}</strong>.</li>
                            <li>Foto terbaca jelas (struk kasir atau bukti transaksi QRIS lunas).</li>
                            <li>Struk bersifat privat dan tidak pernah dipublikasikan ke pengguna lain.</li>
                            <li>Selama status <strong class="text-[#B45309]">Pending</strong>, ulasan menunggu audit Admin sebelum masuk skor terbobot.</li>
                        </ul>
                    </div>
                </div>

                <!-- Right Column: Receipt Preview Box -->
                <div class="bg-[#FAFAFA] border border-[#E4E4E7] rounded-xl p-4 flex flex-col items-center justify-center min-h-[260px]">
                    <div x-show="previewUrl" style="display: none;" class="w-full flex flex-col items-center space-y-2.5">
                        <img :src="previewUrl"
                             alt="Pratinjau Struk Pembayaran"
                             class="max-h-64 w-auto rounded-md object-contain border border-[#E4E4E7] bg-white p-1">
                        <div class="inline-flex items-center max-w-full min-w-0 gap-1.5 px-2.5 py-1 rounded-md bg-white border border-[#E4E4E7] font-mono-tabular text-[11px] text-[#09090B]">
                            <span class="truncate" x-text="fileName || 'Foto Struk Unggahan Pengguna'"></span>
                            <span x-show="fileSizeText" class="text-[#71717A] shrink-0" x-text="'(' + fileSizeText + ')'"></span>
                        </div>
                    </div>

                    <div x-show="!previewUrl" class="w-full space-y-3 text-center">
                        <div class="space-y-1 text-[#71717A]">
                            <i data-lucide="receipt-text" class="w-6 h-6 mx-auto" data-stroke-width="1.5"></i>
                            <div class="text-xs font-medium text-[#52525B]">Pratinjau struk muncul di sini</div>
                            <div class="text-[11px]">Contoh elemen struk yang perlu terlihat jelas:</div>
                        </div>

                        <div class="w-full max-w-[240px] mx-auto bg-white border border-[#E4E4E7] rounded-md p-3.5 font-mono-tabular text-[10px] text-[#27272A] text-left opacity-80">
                            <div class="text-center border-b border-dashed border-[#D4D4D8] pb-2 mb-2">
                                <div class="font-semibold text-[11px] uppercase tracking-wider text-[#09090B] truncate">
                                    {{ $place->name ?? 'Kopi Selasar Cimahi' }}
                                </div>
                                <div class="text-[#71717A] mt-0.5">NO: RL-2026-092</div>
                            </div>
                            <div class="space-y-1 border-b border-dashed border-[#D4D4D8] pb-2 mb-2">
                                <div class="flex justify-between"><span>1x Manual Brew</span><span>32.000</span></div>
                                <div class="flex justify-between"><span>1x Croissant</span><span>28.000</span></div>
                            </div>
                            <div class="flex justify-between font-semibold text-[#09090B]">
                                <span>TOTAL &middot; LUNAS</span>
                                <span>Rp 60.000</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-2.5 pt-4 border-t border-[#E4E4E7]">
                <a href="{{ $skipUrl }}"
                   class="h-9 px-4 rounded-md bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] text-xs sm:text-sm font-medium inline-flex items-center justify-center transition-colors">
                    Lewati (Tetap Reguler 1.0&times;)
                </a>
                <button type="submit"
                        class="h-9 px-4 rounded-md bg-[#047857] hover:bg-[#065F46] text-white border border-[#047857] text-xs sm:text-sm font-medium inline-flex items-center justify-center gap-1.5 transition-colors cursor-pointer">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    <span>Kirim Ulasan &amp; Struk</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

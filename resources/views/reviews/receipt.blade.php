@extends('layouts.app')

@section('title', 'Upload Bukti Struk')

@section('content')
@php
    $place = $review->place;
    $skipUrl = $place ? route('places.show', $place->id) : url('/');
@endphp

<div
    class="max-w-2xl mx-auto"
    x-data="{
        fileName: '',
        fileSizeText: '',
        previewUrl: '{{ $review->receipt?->url ?? '' }}',
        onFileChange(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.fileName = file.name;
            this.fileSizeText = (file.size / 1024).toFixed(0) + ' KB';
            this.previewUrl = URL.createObjectURL(file);
        }
    }"
>
    <div class="bg-white border border-[#E4E4E7] rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E4E4E7] flex items-center justify-between gap-3">
            <div>
                <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
                    LANGKAH 2 DARI 2 · {{ $place->name ?? 'Tempat' }}
                </div>
                <h1 class="text-lg font-semibold text-[#09090B]">Upload Bukti Struk Pembayaran</h1>
            </div>
            @if($review->status === 'pending')
                <x-admin.badge variant="pending">Pending Verifikasi</x-admin.badge>
            @endif
        </div>

        <form method="POST" action="{{ route('reviews.receipt.store', $review->id) }}" enctype="multipart/form-data" class="p-5 space-y-5">
            @csrf

            @if($errors->any())
                <div class="p-3.5 rounded-md bg-[#FEF2F2] border border-[#FECACA] text-[#DC2626] text-xs space-y-0.5">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                <div class="space-y-3">
                    <label
                        for="receipt_input"
                        class="flex flex-col items-center justify-center gap-1.5 p-6 rounded-lg border border-dashed border-[#D4D4D8] bg-[#FAFAFA] hover:border-[#18181B] transition-colors cursor-pointer text-center"
                    >
                        <i data-lucide="upload" class="w-5 h-5 text-[#52525B]"></i>
                        <span class="text-xs font-medium text-[#09090B]">Unggah Foto Struk</span>
                        <span class="text-[11px] text-[#71717A]">JPG / PNG / WEBP · Maks 2MB</span>
                        <input
                            id="receipt_input"
                            type="file"
                            name="receipt"
                            required
                            accept="image/jpeg,image/png,image/webp"
                            @change="onFileChange($event)"
                            class="sr-only"
                        >
                    </label>

                    <div class="p-3 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] text-[#52525B] space-y-1">
                        <div class="font-semibold text-[#09090B]">Syarat Lolos Bobot 1.5x:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            <li>Nama tempat cocok dengan <strong class="text-[#09090B]">{{ $place->name ?? 'merchant' }}</strong>.</li>
                            <li>Tanggal &amp; total pembayaran terbaca jelas.</li>
                            <li>Struk bersifat privat (hanya dilihat Admin).</li>
                        </ul>
                    </div>
                </div>

                <!-- Live Preview Box (1:1 ratingly-web step 2) -->
                <div class="bg-[#FAFAFA] border border-[#E4E4E7] rounded-lg p-4 flex flex-col items-center justify-center min-h-[220px]">
                    <template x-if="previewUrl">
                        <div class="space-y-2 text-center w-full">
                            <img :src="previewUrl" alt="Pratinjau Struk" class="mx-auto max-h-56 rounded object-contain border border-[#E4E4E7] bg-white">
                            <div class="font-mono-tabular text-[11px] text-[#52525B] truncate">
                                <span x-text="fileName || 'Struk terunggah'"></span>
                                <span x-show="fileSizeText" x-text="'(' + fileSizeText + ')'"></span>
                            </div>
                        </div>
                    </template>
                    <template x-if="!previewUrl">
                        <div class="text-center space-y-1.5 text-[#71717A] p-4">
                            <i data-lucide="receipt-text" class="w-6 h-6 mx-auto"></i>
                            <div class="text-xs">Pratinjau struk muncul di sini</div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-2 pt-3 border-t border-[#E4E4E7]">
                <a
                    href="{{ $skipUrl }}"
                    class="inline-flex items-center justify-center h-9 px-3.5 rounded-md text-xs font-medium text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B] w-full sm:w-auto"
                >
                    Lewati (Tetap Bobot 1.0x)
                </a>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-1.5 h-9 px-4 rounded-md text-xs font-medium bg-[#047857] text-white hover:bg-[#065F46] border border-[#047857] cursor-pointer w-full sm:w-auto"
                >
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    Kirim Bukti Struk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

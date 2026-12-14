@php
    $scores = $review?->criteriaScore ?? null;
    $initTaste = (float) old('taste_score', $scores->taste_score ?? 4.5);
    $initAmbience = (float) old('ambience_score', $scores->ambience_score ?? 4.5);
    $initWifi = (float) old('wifi_socket_score', $scores->wifi_socket_score ?? 4.0);
    $initPrice = (float) old('price_value_score', $scores->price_value_score ?? 4.0);
    $isVerified = isset($review) && is_object($review)
        ? (method_exists($review, 'isVerified') ? $review->isVerified() : (($review->status ?? '') === 'verified'))
        : false;
    $existingPhotos = isset($review) && is_object($review)
        ? collect($review->media ?? [])->filter(fn ($media) => ($media->media_type ?? '') === 'place_photo')
        : collect();
    $placeDetailUrl = \Illuminate\Support\Facades\Route::has('places.show') && isset($place)
        ? route('places.show', $place->id ?? $place)
        : (\Illuminate\Support\Facades\Route::has('places.reviews.index')
            ? route('places.reviews.index', $place->id ?? 1)
            : url('/'));
@endphp

<div x-data="{
    scores: {
        taste_score: {{ $initTaste }},
        ambience_score: {{ $initAmbience }},
        wifi_socket_score: {{ $initWifi }},
        price_value_score: {{ $initPrice }}
    },
    photoPreviews: [],
    removedMediaIds: {{ json_encode(array_map('intval', (array) old('remove_media_ids', []))) }},
    get overall() {
        const sum = Number(this.scores.taste_score)
            + Number(this.scores.ambience_score)
            + Number(this.scores.wifi_socket_score)
            + Number(this.scores.price_value_score);
        return (sum / 4).toFixed(1);
    },
    handlePhotos(event) {
        this.photoPreviews = [];
        for (const file of Array.from(event.target.files || []).slice(0, 4)) {
            this.photoPreviews.push({ name: file.name, url: URL.createObjectURL(file) });
        }
    },
    clearPhotos() {
        this.photoPreviews = [];
        if (this.$refs.placePhotosInput) {
            this.$refs.placePhotosInput.value = '';
        }
    },
    toggleRemoveMedia(id) {
        if (this.removedMediaIds.includes(id)) {
            this.removedMediaIds = this.removedMediaIds.filter((item) => item !== id);
        } else {
            this.removedMediaIds.push(id);
        }
    }
}" class="space-y-5">

    <!-- Validation Summary -->
    @if($errors->any())
        <div class="p-3.5 rounded-lg bg-[#FEF2F2] border border-[#FECACA] text-[#DC2626] text-xs space-y-1">
            <p class="font-semibold flex items-center gap-1.5">
                <i data-lucide="circle-alert" class="w-3.5 h-3.5 shrink-0"></i>
                Periksa kembali isian formulir Anda:
            </p>
            @foreach($errors->all() as $error)
                <p class="pl-5">&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Live Overall Preview Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-[#E4E4E7]">
        <div>
            <h2 class="text-base font-semibold text-[#09090B]">{{ $formTitle ?? 'Penilaian 4 Kriteria' }}</h2>
            <p class="text-xs text-[#52525B] mt-0.5">Geser skor 1.0 sampai 5.0 per kriteria untuk pengalaman yang objektif.</p>
        </div>

        <div class="inline-flex items-center justify-between sm:justify-start gap-2.5 px-3 py-2 rounded-lg bg-[#FAFAFA] border border-[#E4E4E7] text-xs shrink-0">
            <span class="text-[#52525B]">Rata-rata Skor Ulasan</span>
            <span class="font-mono-tabular font-semibold text-[#09090B] inline-flex items-center gap-1">
                <i data-lucide="star" class="w-3.5 h-3.5 text-[#D97706] fill-[#D97706]"></i>
                <span x-text="overall">{{ number_format(($initTaste + $initAmbience + $initWifi + $initPrice) / 4, 1) }}</span>
                <span class="text-[#71717A] font-normal">/ 5.0</span>
            </span>
        </div>
    </div>

    <!-- 4 Criteria Sliders Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 sm:gap-4">
        <x-rating-slider
            name="taste_score"
            label="Rasa Makanan & Minuman"
            description="Cita rasa kopi, makanan, kesegaran bahan, dan penyajian."
            :value="$initTaste"
            icon="utensils"
            model="scores.taste_score"
        />
        <x-rating-slider
            name="ambience_score"
            label="Suasana & Kenyamanan"
            description="Kebersihan, tingkat kebisingan, pencahayaan, dan tempat duduk."
            :value="$initAmbience"
            icon="armchair"
            model="scores.ambience_score"
        />
        <x-rating-slider
            name="wifi_socket_score"
            label="Wi-Fi & Colokan Listrik"
            description="Stabilitas koneksi internet dan ketersediaan stopkontak meja."
            :value="$initWifi"
            icon="wifi"
            model="scores.wifi_socket_score"
        />
        <x-rating-slider
            name="price_value_score"
            label="Nilai Harga"
            description="Kesesuaian harga menu dengan porsi, rasa, dan fasilitas kerja."
            :value="$initPrice"
            icon="tag"
            model="scores.price_value_score"
        />
    </div>

    <!-- Written Review Narrative -->
    <div class="space-y-1.5">
        <div class="flex items-center justify-between gap-2">
            <label for="content" class="text-xs font-medium text-[#09090B]">
                Cerita Pengalaman <span class="text-[#DC2626]">*</span>
            </label>
            <span class="font-mono-tabular text-[10px] text-[#71717A]">Min. 10 karakter</span>
        </div>
        <textarea id="content"
                  name="content"
                  rows="4"
                  required
                  placeholder="Bagaimana rasa menu, kenyamanan duduk, kestabilan Wi-Fi, dan ketersediaan colokan?"
                  class="w-full rounded-md border border-[#E4E4E7] bg-white p-3 text-xs sm:text-sm text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B] transition-colors">{{ old('content', $review->content ?? '') }}</textarea>
        @error('content')
            <p class="text-[11px] font-medium text-[#DC2626]">{{ $message }}</p>
        @enderror
    </div>

    <!-- Optional Place Photos Upload (review_media: place_photo) -->
    <div class="space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label for="place_photos"
                   class="inline-flex items-center gap-1.5 min-h-[2rem] max-w-full px-3 py-1.5 rounded-md border border-[#E4E4E7] bg-[#FAFAFA] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] text-xs font-medium text-[#09090B] cursor-pointer transition-colors">
                <i data-lucide="image-plus" class="w-3.5 h-3.5 text-[#71717A]"></i>
                <span x-text="photoPreviews.length > 0 ? 'Ganti Foto Menu/Suasana' : 'Tambah Foto Suasana / Menu (Opsional)'">
                    Tambah Foto Suasana / Menu (Opsional)
                </span>
            </label>
            <span class="font-mono-tabular text-[11px] text-[#71717A]">JPG / PNG / WEBP &middot; Maks 4 foto &middot; 2 MB</span>
            <input id="place_photos"
                   x-ref="placePhotosInput"
                   type="file"
                   name="place_photos[]"
                   multiple
                   accept="image/jpeg,image/png,image/webp"
                   @change="handlePhotos($event)"
                   class="sr-only">
        </div>

        <div x-show="photoPreviews.length > 0"
             style="display: none;"
             class="p-3 rounded-lg border border-[#E4E4E7] bg-[#FAFAFA] space-y-2.5">
            <div class="flex items-center justify-between text-[11px]">
                <span class="font-medium text-[#09090B]">Pratinjau Foto Baru</span>
                <button type="button" @click="clearPhotos()" class="text-[#DC2626] hover:underline cursor-pointer">
                    Hapus Pilihan
                </button>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                <template x-for="item in photoPreviews" :key="item.name">
                    <div class="rounded-md overflow-hidden border border-[#E4E4E7] bg-white">
                        <img :src="item.url" :alt="item.name" class="w-full h-20 object-cover">
                        <p class="px-2 py-1 text-[10px] font-mono-tabular text-[#71717A] truncate" x-text="item.name"></p>
                    </div>
                </template>
            </div>
        </div>

        @if($existingPhotos->isNotEmpty())
            <div class="p-3 rounded-lg border border-[#E4E4E7] bg-[#FAFAFA] space-y-2.5">
                <div class="flex items-center justify-between text-[11px]">
                    <span class="font-medium text-[#52525B]">Foto Tersimpan Saat Ini</span>
                    <span class="text-[#71717A]">Klik hapus jika ingin mengganti foto</span>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    @foreach($existingPhotos as $photo)
                        <div class="relative rounded-md overflow-hidden border bg-white p-1 space-y-1 transition-opacity"
                             :class="removedMediaIds.includes({{ $photo->id }}) ? 'opacity-45 border-[#DC2626]' : 'border-[#E4E4E7]'">
                            <img src="{{ $photo->url }}" alt="Foto ulasan tersimpan" class="h-16 w-20 object-cover rounded">
                            <button type="button"
                                    @click="toggleRemoveMedia({{ $photo->id }})"
                                    class="w-full text-[10px] font-medium px-1.5 py-0.5 rounded border transition-colors cursor-pointer"
                                    :class="removedMediaIds.includes({{ $photo->id }}) ? 'bg-[#FEF2F2] text-[#DC2626] border-[#FECACA]' : 'bg-[#FAFAFA] text-[#52525B] border-[#E4E4E7] hover:text-[#DC2626]'">
                                <span x-text="removedMediaIds.includes({{ $photo->id }}) ? 'Batal Hapus' : 'Hapus Foto'">Hapus Foto</span>
                            </button>
                        </div>
                    @endforeach
                </div>
                <template x-for="id in removedMediaIds" :key="id">
                    <input type="hidden" name="remove_media_ids[]" :value="id">
                </template>
            </div>
        @endif

        @error('place_photos')
            <p class="text-[11px] font-medium text-[#DC2626]">{{ $message }}</p>
        @enderror
        @error('place_photos.*')
            <p class="text-[11px] font-medium text-[#DC2626]">{{ $message }}</p>
        @enderror
    </div>

    <!-- Verified Receipt Info Box -->
    @if($isVerified)
        <div class="p-3.5 rounded-lg bg-[#FFFBEB] border border-[#FDE68A] flex items-start gap-3">
            <i data-lucide="triangle-alert" class="w-4 h-4 text-[#B45309] shrink-0 mt-0.5"></i>
            <div class="text-xs space-y-0.5 leading-relaxed">
                <p class="font-semibold text-[#09090B]">Ulasan Saat Ini Berstatus Verified (Bobot 1.5&times;)</p>
                <p class="text-[11px] text-[#B45309]">Menyimpan perubahan pada ulasan terverifikasi akan mereset status untuk ditinjau ulang Admin agar bobot 1.5&times; tetap objektif.</p>
            </div>
        </div>
    @else
        <div class="p-3.5 rounded-lg bg-[#ECFDF5] border border-[#A7F3D0] flex items-start gap-3">
            <i data-lucide="shield-check" class="w-4 h-4 text-[#047857] shrink-0 mt-0.5"></i>
            <div class="text-xs space-y-0.5 leading-relaxed">
                <p class="font-semibold text-[#09090B]">Sertakan Bukti Struk Pembayaran (Badge Verified + Bobot 1.5&times;)</p>
                <p class="text-[11px] text-[#047857]">Setelah menyimpan ulasan ini, Anda dapat mengunggah foto struk transaksi pada langkah berikutnya agar terverifikasi Admin.</p>
            </div>
        </div>
    @endif

    <!-- Submit Footer -->
    <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2 pt-4 border-t border-[#E4E4E7]">
        <a href="{{ $placeDetailUrl }}"
           class="h-9 px-4 rounded-md bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] text-xs sm:text-sm font-medium inline-flex items-center justify-center transition-colors">
            Batal
        </a>
        <button type="submit"
                class="h-9 px-4 rounded-md bg-[#18181B] text-white hover:bg-[#27272A] border border-[#18181B] text-xs sm:text-sm font-medium inline-flex items-center justify-center gap-1.5 transition-colors cursor-pointer">
            <span>{{ $submitLabel ?? 'Simpan & Lanjut Upload Struk' }}</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </button>
    </div>
</div>

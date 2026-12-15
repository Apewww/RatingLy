@php
    $scores = $review?->criteriaScore ?? null;
    $initTaste = (float) old('taste_score', $scores->taste_score ?? 4.5);
    $initAmbience = (float) old('ambience_score', $scores->ambience_score ?? 4.5);
    $initWifi = (float) old('wifi_socket_score', $scores->wifi_socket_score ?? 4.0);
    $initPrice = (float) old('price_value_score', $scores->price_value_score ?? 4.0);
    $placeDetailUrl = isset($place)
        ? route('places.show', $place->id ?? $place)
        : url('/');
@endphp

<div x-data="{
    scores: {
        taste_score: {{ $initTaste }},
        ambience_score: {{ $initAmbience }},
        wifi_socket_score: {{ $initWifi }},
        price_value_score: {{ $initPrice }}
    },
    photoPreviews: [],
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
    }
}" class="space-y-5">

    @if($errors->any())
        <div class="p-3.5 rounded-md bg-[#FEF2F2] border border-[#FECACA] text-[#DC2626] text-xs space-y-0.5">
            <div class="font-semibold">Periksa kembali isian formulir Anda:</div>
            @foreach($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- 4 Criteria Sliders Grid (1:1 ratingly-web) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
        <x-rating-slider
            name="taste_score"
            label="Rasa"
            description="Cita rasa makanan, kopi, dan kesegaran bahan."
            :value="$initTaste"
            icon="utensils"
            model="scores.taste_score"
        />
        <x-rating-slider
            name="ambience_score"
            label="Suasana"
            description="Kebersihan, kenyamanan duduk, dan pencahayaan."
            :value="$initAmbience"
            icon="armchair"
            model="scores.ambience_score"
        />
        <x-rating-slider
            name="wifi_socket_score"
            label="Wi-Fi & Colokan"
            description="Kestabilan internet dan ketersediaan stopkontak."
            :value="$initWifi"
            icon="wifi"
            model="scores.wifi_socket_score"
        />
        <x-rating-slider
            name="price_value_score"
            label="Nilai Harga"
            description="Kesesuaian harga menu dengan porsi dan fasilitas."
            :value="$initPrice"
            icon="tag"
            model="scores.price_value_score"
        />
    </div>

    <!-- Live Overall Average Strip (1:1 ratingly-web renderWriteReviewModal) -->
    <div class="flex items-center justify-between px-3.5 py-2.5 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] text-xs">
        <span class="text-[#52525B]">Rata-rata Skor Ulasan</span>
        <span class="font-mono-tabular font-semibold text-[#09090B] inline-flex items-center gap-1">
            <i data-lucide="star" class="w-3.5 h-3.5 text-[#D97706] fill-[#D97706]"></i>
            <span x-text="overall">4.3</span> / 5.0
        </span>
    </div>

    <!-- Narrative Review -->
    <div class="space-y-1.5">
        <label for="content" class="text-xs font-medium text-[#09090B]">
            Cerita Pengalaman <span class="text-[#DC2626]">*</span>
        </label>
        <textarea
            id="content"
            name="content"
            rows="4"
            required
            placeholder="Bagaimana rasa menu, kenyamanan duduk, kestabilan Wi-Fi, dan ketersediaan colokan?"
            class="w-full rounded-md border border-[#E4E4E7] p-3 text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
        >{{ old('content', $review->content ?? '') }}</textarea>
        @error('content')
            <p class="text-[11px] text-[#DC2626]">{{ $message }}</p>
        @enderror
    </div>

    <!-- Optional Place Photos -->
    <div class="space-y-2.5">
        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
            <label for="place_photos" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-[#E4E4E7] bg-[#FAFAFA] hover:bg-[#F4F4F5] text-[#09090B] cursor-pointer transition-colors">
                <i data-lucide="image-plus" class="w-3.5 h-3.5 text-[#71717A]"></i>
                <span>Tambah Foto Suasana / Menu (Opsional)</span>
                <input id="place_photos" type="file" name="place_photos[]" multiple accept="image/jpeg,image/png,image/webp" @change="handlePhotos($event)" class="sr-only">
            </label>
            <span class="text-[11px] text-[#71717A]">JPG / PNG / WEBP · Maks 2MB</span>
        </div>

        <template x-if="photoPreviews.length > 0">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                <template x-for="item in photoPreviews" :key="item.name">
                    <div class="rounded-md overflow-hidden border border-[#E4E4E7] bg-white">
                        <img :src="item.url" :alt="item.name" class="w-full h-20 object-cover">
                        <p class="px-2 py-1 text-[10px] text-[#71717A] truncate" x-text="item.name"></p>
                    </div>
                </template>
            </div>
        </template>
        @error('place_photos.*')
            <p class="text-[11px] text-[#DC2626]">{{ $message }}</p>
        @enderror
    </div>

    <!-- Verified 1.5x Info Banner -->
    <div class="p-3.5 rounded-md bg-[#ECFDF5] border border-[#A7F3D0] flex items-start gap-2.5">
        <i data-lucide="shield-check" class="w-4 h-4 text-[#047857] shrink-0 mt-0.5"></i>
        <div>
            <div class="text-xs font-semibold text-[#09090B]">Sertakan Bukti Struk Pembayaran (Badge Verified + Bobot 1.5x)</div>
            <div class="text-[11px] text-[#047857] mt-0.5">
                Setelah menyimpan ulasan ini, Anda dapat langsung mengunggah foto struk di langkah berikutnya.
            </div>
        </div>
    </div>

    <!-- Submit Footer -->
    <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-3 border-t border-[#E4E4E7]">
        <a
            href="{{ $placeDetailUrl }}"
            class="inline-flex items-center justify-center h-9 px-4 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5]"
        >
            Batal
        </a>
        <button
            type="submit"
            class="inline-flex items-center justify-center gap-1.5 h-9 px-4 rounded-md text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A] border border-[#18181B] cursor-pointer"
        >
            <span>{{ $submitLabel ?? 'Simpan & Lanjut Upload Struk' }}</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </button>
    </div>
</div>

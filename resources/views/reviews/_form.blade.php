@php
    $scores = $review?->criteriaScore ?? null;
    $initTaste = (float) old('taste_score', $scores->taste_score ?? 4.5);
    $initAmbience = (float) old('ambience_score', $scores->ambience_score ?? 4.5);
    $initWifi = (float) old('wifi_socket_score', $scores->wifi_socket_score ?? 4.0);
    $initPrice = (float) old('price_value_score', $scores->price_value_score ?? 4.0);
    $placeDetailUrl = \Illuminate\Support\Facades\Route::has('places.show') && isset($place)
        ? route('places.show', $place->slug ?? $place)
        : (\Illuminate\Support\Facades\Route::has('places.reviews.index')
            ? route('places.reviews.index', $place->slug ?? 1)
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
}" class="space-y-6">

    <!-- Validation Summary -->
    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium space-y-1">
            <p class="font-bold">Periksa kembali isian formulir Anda:</p>
            @foreach($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Live Overall Preview Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
        <div>
            <h2 class="text-base font-bold text-slate-900">{{ $formTitle ?? 'Penilaian 4 Kriteria' }}</h2>
            <p class="text-xs text-slate-500">Geser skor 1.0 sampai 5.0 per kriteria untuk pengalaman yang objektif.</p>
        </div>
        <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 shrink-0">
            <svg class="w-4 h-4 text-amber-500 fill-current" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
            </svg>
            <span class="text-xs font-semibold">Rata-rata Ulasan:</span>
            <span class="font-mono-score text-sm font-bold" x-text="overall">4.3</span>
        </div>
    </div>

    <!-- 4 Criteria Sliders Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-rating-slider
            name="taste_score"
            label="1. Rasa Makanan & Minuman"
            description="Cita rasa kopi, makanan, kesegaran bahan, dan penyajian."
            :value="$initTaste"
            color="amber"
            icon="utensils"
            model="scores.taste_score"
        />
        <x-rating-slider
            name="ambience_score"
            label="2. Suasana & Kenyamanan"
            description="Kebersihan, tingkat kebisingan, pencahayaan, dan tempat duduk."
            :value="$initAmbience"
            color="indigo"
            icon="armchair"
            model="scores.ambience_score"
        />
        <x-rating-slider
            name="wifi_socket_score"
            label="3. Wi-Fi & Colokan Listrik"
            description="Stabilitas koneksi internet dan ketersediaan stopkontak meja."
            :value="$initWifi"
            color="sky"
            icon="wifi"
            model="scores.wifi_socket_score"
        />
        <x-rating-slider
            name="price_value_score"
            label="4. Rasio Nilai Harga"
            description="Kesesuaian harga menu dengan porsi, rasa, dan fasilitas kerja."
            :value="$initPrice"
            color="emerald"
            icon="price"
            model="scores.price_value_score"
        />
    </div>

    <!-- Written Review Narrative -->
    <div>
        <label for="content" class="block text-xs font-bold text-slate-700 mb-1.5">
            Ulasan Tertulis <span class="text-rose-500">*</span>
        </label>
        <textarea id="content" name="content" rows="4" required
                  placeholder="Ceritakan pengalaman Anda secara jujur (kecepatan Wi-Fi, letak colokan, menu andalan, atau jam ramai)..."
                  class="w-full text-sm px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 bg-slate-50 text-slate-800">{{ old('content', $review->content ?? '') }}</textarea>
        @error('content')
            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Optional Place Photos Upload (review_media: place_photo) -->
    <div class="p-4 rounded-xl bg-slate-50 border border-dashed border-slate-300 space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <label for="place_photos" class="text-xs font-bold text-slate-800 block">
                    Foto Suasana / Menu (Opsional)
                </label>
                <p class="text-xs text-slate-500">Format JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB per foto.</p>
            </div>
            <label for="place_photos"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-xl text-xs font-semibold cursor-pointer shadow-sm transition-colors shrink-0">
                <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                Pilih Foto Tempat
            </label>
            <input id="place_photos" type="file" name="place_photos[]" multiple accept="image/jpeg,image/png,image/webp"
                   @change="handlePhotos($event)" class="sr-only">
        </div>

        <template x-if="photoPreviews.length > 0">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                <template x-for="item in photoPreviews" :key="item.name">
                    <div class="rounded-xl overflow-hidden border border-slate-200 bg-white">
                        <img :src="item.url" :alt="item.name" class="w-full h-24 object-cover">
                        <p class="px-2 py-1 text-[11px] text-slate-500 truncate" x-text="item.name"></p>
                    </div>
                </template>
            </div>
        </template>
        @error('place_photos.*')
            <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Info Box: 1.5x Weighting -->
    <div class="p-4 rounded-xl bg-indigo-50/70 border border-indigo-200 flex items-start gap-3">
        <svg class="w-5 h-5 text-indigo-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
        <div class="text-xs text-indigo-900 space-y-0.5 leading-relaxed">
            <p class="font-bold">Ingin ulasan Anda mendapat badge Verified (Bobot 1.5x)?</p>
            <p class="text-indigo-800">Setelah menyimpan ulasan ini, Anda dapat mengunggah foto bukti struk kasir / QRIS pada langkah berikutnya agar terverifikasi Admin.</p>
        </div>
    </div>

    <!-- Submit Footer -->
    <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-2 border-t border-slate-100">
        <a href="{{ $placeDetailUrl }}"
           class="w-full sm:w-auto text-center px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 rounded-xl text-xs font-semibold transition-colors">
            Batal
        </a>
        <button type="submit"
                class="w-full sm:w-auto px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-sm transition-colors">
            {{ $submitLabel ?? 'Simpan Ulasan & Lanjut Upload Struk' }}
        </button>
    </div>
</div>

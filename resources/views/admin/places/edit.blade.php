@extends('admin.places.layout')

@section('title', 'Edit Tempat')
@section('page_title', 'Edit Tempat')

@section('content')
    <div class="mx-auto max-w-4xl space-y-5">
        <div class="flex items-start gap-3">
            <a href="{{ route('admin.places.index') }}"
               aria-label="Kembali ke daftar tempat"
               class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
            </a>
            <div class="min-w-0">
                <p class="font-mono-tabular text-[10px] uppercase tracking-wider text-slate-500">Katalog tempat</p>
                <h2 class="mt-1 truncate text-xl font-semibold tracking-tight text-slate-900">Edit {{ $place->name }}</h2>
                <p class="mt-1 text-sm text-slate-600">Perbarui profil, titik lokasi, fasilitas, atau foto tempat.</p>
            </div>
        </div>

        @if($errors->any())
            <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                <div class="flex items-center gap-2 font-semibold">
                    <i data-lucide="triangle-alert" class="h-4 w-4"></i>
                    Periksa kembali isian berikut
                </div>
                <ul class="mt-2 list-inside list-disc space-y-1 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.places.update', $place->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <section class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-semibold text-slate-900">Informasi dasar</h3>
                    <p class="mt-1 text-xs text-slate-500">Informasi ini membantu pengunjung mengenal tempat.</p>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label for="name" class="text-xs font-medium text-slate-700">Nama tempat <span class="text-rose-600">*</span></label>
                        <input id="name" type="text" name="name" value="{{ old('name', $place->name) }}" required maxlength="150"
                               class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-[#B84A27] focus:outline-none focus:ring-2 focus:ring-[#B84A27]/15">
                        @error('name') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label for="category_id" class="text-xs font-medium text-slate-700">Kategori <span class="text-rose-600">*</span></label>
                        <select id="category_id" name="category_id" required
                                class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-[#B84A27] focus:outline-none focus:ring-2 focus:ring-[#B84A27]/15">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $place->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label for="city" class="text-xs font-medium text-slate-700">Kota / kabupaten</label>
                        <input id="city" type="text" name="city" value="{{ old('city', $place->city) }}" maxlength="100"
                               class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-[#B84A27] focus:outline-none focus:ring-2 focus:ring-[#B84A27]/15">
                    </div>
                    <div class="space-y-1.5">
                        <label for="price_range" class="text-xs font-medium text-slate-700">Kisaran harga <span class="text-rose-600">*</span></label>
                        <input id="price_range" type="text" name="price_range" value="{{ old('price_range', $place->price_range) }}" required maxlength="30"
                               class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-[#B84A27] focus:outline-none focus:ring-2 focus:ring-[#B84A27]/15">
                        @error('price_range') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label for="operational_hours" class="text-xs font-medium text-slate-700">Jam operasional</label>
                        <input id="operational_hours" type="text" name="operational_hours" value="{{ old('operational_hours', $place->operational_hours) }}" maxlength="100"
                               class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-[#B84A27] focus:outline-none focus:ring-2 focus:ring-[#B84A27]/15">
                    </div>
                    <div class="space-y-1.5">
                        <label for="phone" class="text-xs font-medium text-slate-700">Telepon</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone', $place->phone) }}" maxlength="30"
                               class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-[#B84A27] focus:outline-none focus:ring-2 focus:ring-[#B84A27]/15">
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label for="address" class="text-xs font-medium text-slate-700">Alamat lengkap <span class="text-rose-600">*</span></label>
                    <textarea id="address" name="address" rows="2" required
                              class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-[#B84A27] focus:outline-none focus:ring-2 focus:ring-[#B84A27]/15">{{ old('address', $place->address) }}</textarea>
                    @error('address') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-1.5">
                    <label for="description" class="text-xs font-medium text-slate-700">Deskripsi</label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-[#B84A27] focus:outline-none focus:ring-2 focus:ring-[#B84A27]/15">{{ old('description', $place->description) }}</textarea>
                </div>
            </section>

            <section class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-semibold text-slate-900">Lokasi dan fasilitas</h3>
                    <p class="mt-1 text-xs text-slate-500">Pilih titik pada peta atau masukkan koordinat secara langsung.</p>
                </div>
                <div id="picker-map" class="z-0 h-64 overflow-hidden rounded-lg border border-slate-200 bg-slate-100" role="application" aria-label="Peta lokasi tempat"></div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label for="lat-input" class="text-xs font-medium text-slate-700">Latitude</label>
                        <input id="lat-input" type="number" step="any" name="latitude" value="{{ old('latitude', $place->latitude ?? '-6.8868') }}"
                               class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 font-mono-tabular text-sm text-slate-900 focus:border-[#B84A27] focus:outline-none focus:ring-2 focus:ring-[#B84A27]/15">
                        @error('latitude') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label for="lng-input" class="text-xs font-medium text-slate-700">Longitude</label>
                        <input id="lng-input" type="number" step="any" name="longitude" value="{{ old('longitude', $place->longitude ?? '107.5378') }}"
                               class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 font-mono-tabular text-sm text-slate-900 focus:border-[#B84A27] focus:outline-none focus:ring-2 focus:ring-[#B84A27]/15">
                        @error('longitude') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                @php
                    $availableFacilities = ['Wi-Fi Cepat', 'Stopkontak Tersedia', 'Area Indoor', 'Area Outdoor', 'Area Parkir', 'Mushola', 'AC', 'Ramah Laptop'];
                    $selectedFacilities = old('facilities', $place->facilities ?? []);
                    $selectedFacilities = is_array($selectedFacilities) ? $selectedFacilities : [];
                @endphp
                <fieldset class="space-y-2">
                    <legend class="text-xs font-medium text-slate-700">Fasilitas tersedia</legend>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach($availableFacilities as $facility)
                            <label class="flex min-h-10 cursor-pointer items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 text-xs text-slate-700 transition hover:border-[#B84A27]/40 hover:bg-[#B84A27]/5">
                                <input type="checkbox" name="facilities[]" value="{{ $facility }}" @checked(in_array($facility, $selectedFacilities))
                                       class="rounded border-slate-300 text-[#B84A27] focus:ring-[#B84A27]">
                                <span>{{ $facility }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            </section>

            <section class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-semibold text-slate-900">Foto tempat</h3>
                    <p class="mt-1 text-xs text-slate-500">Gunakan JPG, PNG, atau WebP dengan ukuran maksimal 2 MB per foto.</p>
                </div>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="space-y-2">
                        <label for="cover_image" class="text-xs font-medium text-slate-700">Foto cover baru</label>
                        @if($place->cover_image)
                            <img src="{{ asset('storage/' . $place->cover_image) }}" alt="Foto cover {{ $place->name }}"
                                 class="h-36 w-full rounded-lg border border-slate-200 object-cover">
                        @endif
                        <input id="cover_image" type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp"
                               class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-[#B84A27]/10 file:px-3 file:py-2 file:font-medium file:text-[#B84A27] hover:file:bg-[#B84A27]/15">
                        @error('cover_image') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                        <p class="text-[11px] text-slate-500">Kosongkan jika tidak ingin mengganti cover.</p>
                    </div>
                    <div class="space-y-2">
                        <label for="gallery" class="text-xs font-medium text-slate-700">Tambah foto galeri</label>
                        <input id="gallery" type="file" name="gallery[]" accept=".jpg,.jpeg,.png,.webp" multiple
                               class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                        <p class="text-[11px] text-slate-500">Boleh memilih beberapa foto sekaligus.</p>
                    </div>
                </div>

                @if(!empty($place->gallery))
                    <fieldset class="space-y-2 border-t border-slate-100 pt-4">
                        <legend class="text-xs font-medium text-slate-700">Galeri saat ini <span class="font-normal text-slate-500">— centang foto yang akan dihapus</span></legend>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                            @foreach($place->gallery as $photo)
                                <label class="group relative cursor-pointer overflow-hidden rounded-lg border border-slate-200">
                                    <img src="{{ asset('storage/' . $photo) }}" alt="Foto galeri {{ $loop->iteration }}"
                                         class="h-28 w-full object-cover transition group-hover:opacity-80">
                                    <span class="flex items-center gap-2 border-t border-slate-200 bg-white px-2.5 py-2 text-xs text-slate-600">
                                        <input type="checkbox" name="remove_gallery[]" value="{{ $photo }}"
                                               class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                        Hapus foto {{ $loop->iteration }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endif
            </section>

            <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.places.index') }}"
                   class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md bg-[#18181B] px-4 text-sm font-semibold text-white transition hover:bg-[#27272A] focus:outline-none focus:ring-2 focus:ring-[#B84A27] focus:ring-offset-2">
                    <i data-lucide="check" class="h-4 w-4"></i>
                    Simpan perubahan
                </button>
            </div>
        </form>
    </div>
@endsection

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script defer src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mapElement = document.getElementById('picker-map');
            const latitudeInput = document.getElementById('lat-input');
            const longitudeInput = document.getElementById('lng-input');
            if (!mapElement || !latitudeInput || !longitudeInput || !window.L) return;

            const defaultLocation = [-6.8868, 107.5378];
            const latitude = Number.parseFloat(latitudeInput.value);
            const longitude = Number.parseFloat(longitudeInput.value);
            const initialLocation = Number.isFinite(latitude) && Number.isFinite(longitude)
                ? [latitude, longitude]
                : defaultLocation;
            const map = L.map(mapElement).setView(initialLocation, 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const marker = L.marker(initialLocation, { draggable: true }).addTo(map);
            const updateInputs = function (location) {
                latitudeInput.value = location.lat.toFixed(6);
                longitudeInput.value = location.lng.toFixed(6);
            };

            marker.on('dragend', function () {
                updateInputs(marker.getLatLng());
            });
            map.on('click', function (event) {
                marker.setLatLng(event.latlng);
                updateInputs(event.latlng);
            });
        });
    </script>
@endpush

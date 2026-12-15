<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tempat Kuliner - Admin RatingLy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-[#080B12] text-gray-100 antialiased min-h-screen">

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Tambah Tempat Kuliner Baru</h1>
                <p class="text-sm text-gray-400">Lengkapi informasi profil tempat, koordinat lokasi GPS, dan galeri foto.</p>
            </div>
            <a href="{{ route('admin.places.index') }}" class="text-sm text-gray-400 hover:text-white">← Kembali</a>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-500/15 border border-red-500/30 text-red-400 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.places.store') }}" method="POST" enctype="multipart/form-data"
              class="bg-[#101624] border border-[#263149] rounded-2xl p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Nama Tempat --}}
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1.5">Nama Tempat Kuliner *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Titik Temu Coffee"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#080B12] border border-[#263149] text-sm text-white focus:border-[#438BFF] focus:outline-none">
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1.5">Kategori *</label>
                    <select name="category_id" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#080B12] border border-[#263149] text-sm text-white focus:border-[#438BFF] focus:outline-none">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Kisaran Harga --}}
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1.5">Kisaran Harga *</label>
                    <input type="text" name="price_range" value="{{ old('price_range') }}" required placeholder="Contoh: Rp 25.000 - 50.000"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#080B12] border border-[#263149] text-sm text-white focus:border-[#438BFF] focus:outline-none">
                </div>

                {{-- Jam Operasional --}}
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1.5">Jam Operasional</label>
                    <input type="text" name="operational_hours" value="{{ old('operational_hours') }}" placeholder="Contoh: 08.00 - 22.00 WIB"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#080B12] border border-[#263149] text-sm text-white focus:border-[#438BFF] focus:outline-none">
                </div>

                {{-- Kota --}}
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1.5">Kota / Kabupaten</label>
                    <input type="text" name="city" value="{{ old('city', 'Cimahi') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#080B12] border border-[#263149] text-sm text-white focus:border-[#438BFF] focus:outline-none">
                </div>

                {{-- Nomor Telepon --}}
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1.5">Kontak / Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812-xxxx-xxxx"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#080B12] border border-[#263149] text-sm text-white focus:border-[#438BFF] focus:outline-none">
                </div>
            </div>

            {{-- Alamat Lengkap --}}
            <div>
                <label class="block text-xs font-medium text-gray-300 mb-1.5">Alamat Lengkap *</label>
                <textarea name="address" rows="2" required placeholder="Jl. Jenderal Achmad Yani No.123, Cimahi"
                          class="w-full px-3.5 py-2.5 rounded-xl bg-[#080B12] border border-[#263149] text-sm text-white focus:border-[#438BFF] focus:outline-none">{{ old('address') }}</textarea>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-xs font-medium text-gray-300 mb-1.5">Deskripsi Tempat</label>
                <textarea name="description" rows="3" placeholder="Ceritakan keunggulan suasana, menu andalan, atau kenyamanan tempat untuk WFC..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-[#080B12] border border-[#263149] text-sm text-white focus:border-[#438BFF] focus:outline-none">{{ old('description') }}</textarea>
            </div>

            {{-- Koordinat GPS + Peta Klik Interaktif --}}
            <div class="space-y-3">
                <label class="block text-xs font-medium text-gray-300">Titik Koordinat Lokasi (Klik pada peta untuk menentukan pin)</label>
                <div id="picker-map" class="w-full h-56 rounded-xl border border-[#263149] z-10"></div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] text-gray-400 mb-1">Latitude</label>
                        <input type="text" id="lat-input" name="latitude" value="{{ old('latitude', '-6.8868') }}"
                               class="w-full px-3 py-2 rounded-xl bg-[#080B12] border border-[#263149] text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] text-gray-400 mb-1">Longitude</label>
                        <input type="text" id="lng-input" name="longitude" value="{{ old('longitude', '107.5378') }}"
                               class="w-full px-3 py-2 rounded-xl bg-[#080B12] border border-[#263149] text-xs text-white">
                    </div>
                </div>
            </div>

            {{-- Fasilitas Tersedia --}}
            <div>
                <label class="block text-xs font-medium text-gray-300 mb-2">Fasilitas Tersedia</label>
                @php
                    $availableFacilities = ['Wi-Fi Cepat', 'Stopkontak Tersedia', 'Area Indoor', 'Area Outdoor', 'Area Parkir', 'Mushola', 'AC', 'Ramah Laptop'];
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    @foreach($availableFacilities as $fac)
                        <label class="flex items-center gap-2 p-2.5 rounded-xl bg-[#080B12] border border-[#263149] text-xs cursor-pointer hover:border-[#438BFF]">
                            <input type="checkbox" name="facilities[]" value="{{ $fac }}"
                                   {{ in_array($fac, old('facilities', [])) ? 'checked' : '' }}
                                   class="rounded text-[#438BFF] bg-[#101624] border-[#263149]">
                            <span>{{ $fac }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Upload Foto Cover & Galeri --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2 border-t border-[#263149]">
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1.5">Foto Cover Utama * (Maks. 2MB)</label>
                    <input type="file" name="cover_image" accept="image/*" required
                           class="w-full text-xs text-gray-300 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-[#438BFF]/20 file:text-[#438BFF] hover:file:bg-[#438BFF]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-300 mb-1.5">Galeri Foto Tambahan (Bisa pilih banyak)</label>
                    <input type="file" name="gallery[]" accept="image/*" multiple
                           class="w-full text-xs text-gray-300 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-[#7957FF]/20 file:text-[#7957FF] hover:file:bg-[#7957FF]/30">
                </div>
            </div>

            {{-- Tombol Submit --}}
            <div class="flex justify-end gap-3 pt-4 border-t border-[#263149]">
                <a href="{{ route('admin.places.index') }}" class="px-5 py-2.5 rounded-xl text-sm border border-[#263149] hover:bg-[#080B12]">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-[#438BFF] to-[#7957FF] hover:opacity-95 transition">
                    Simpan Tempat
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const latInput = document.getElementById('lat-input');
            const lngInput = document.getElementById('lng-input');
            const initLat = parseFloat(latInput.value) || -6.8868;
            const initLng = parseFloat(lngInput.value) || 107.5378;

            const map = L.map('picker-map').setView([initLat, initLng], 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const marker = L.marker([initLat, initLng], { draggable: true }).addTo(map);

            marker.on('dragend', function (e) {
                const pos = marker.getLatLng();
                latInput.value = pos.lat.toFixed(6);
                lngInput.value = pos.lng.toFixed(6);
            });

            map.on('click', function (e) {
                marker.setLatLng(e.latlng);
                latInput.value = e.latlng.lat.toFixed(6);
                lngInput.value = e.latlng.lng.toFixed(6);
            });
        });
    </script>
</body>
</html>

@extends('layouts.admin')

@section('title', 'Tambah Tempat Baru')
@section('page_title', 'Tambah Tempat Baru')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush

@section('content')
<div class="max-w-3xl space-y-5">
    <div class="flex items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold text-[#09090B]">Tambah Tempat Kuliner Baru</h2>
            <p class="text-xs text-[#71717A] mt-0.5">Lengkapi profil tempat, koordinat lokasi GPS, fasilitas, dan foto.</p>
        </div>
        <a href="{{ route('admin.places.index') }}" class="inline-flex items-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5]">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            Kembali
        </a>
    </div>

    <form action="{{ route('admin.places.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-[#E4E4E7] rounded-lg p-5 sm:p-6 space-y-5 text-xs">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1">
                <label class="font-medium text-[#09090B]">Nama Tempat *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Titik Temu Coffee" class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] focus:outline-none focus:border-[#18181B]">
            </div>

            <div class="space-y-1">
                <label class="font-medium text-[#09090B]">Kategori *</label>
                <select name="category_id" required class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] bg-white focus:outline-none focus:border-[#18181B]">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1">
                <label class="font-medium text-[#09090B]">Kisaran Harga *</label>
                <input type="text" name="price_range" value="{{ old('price_range') }}" required placeholder="Contoh: Rp 25k - 50k" class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] font-mono-tabular focus:outline-none focus:border-[#18181B]">
            </div>

            <div class="space-y-1">
                <label class="font-medium text-[#09090B]">Jam Operasional</label>
                <input type="text" name="operational_hours" value="{{ old('operational_hours') }}" placeholder="Contoh: 08:00 - 22:00 WIB" class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] font-mono-tabular focus:outline-none focus:border-[#18181B]">
            </div>

            <div class="space-y-1">
                <label class="font-medium text-[#09090B]">Kota / Area</label>
                <input type="text" name="city" value="{{ old('city') }}" placeholder="Contoh: Bandung / Jakarta Selatan" class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] focus:outline-none focus:border-[#18181B]">
            </div>

            <div class="space-y-1">
                <label class="font-medium text-[#09090B]">Kontak / Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812-xxxx-xxxx" class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] font-mono-tabular focus:outline-none focus:border-[#18181B]">
            </div>
        </div>

        <div class="space-y-1">
            <label class="font-medium text-[#09090B]">Alamat Lengkap *</label>
            <textarea name="address" rows="2" required placeholder="Jl. Contoh Raya No. 123, Kota" class="w-full rounded-md border border-[#E4E4E7] p-2.5 focus:outline-none focus:border-[#18181B]">{{ old('address') }}</textarea>
        </div>

        <div class="space-y-1">
            <label class="font-medium text-[#09090B]">Deskripsi Tempat</label>
            <textarea name="description" rows="3" placeholder="Ceritakan keunggulan suasana, menu andalan, atau kenyamanan WFC..." class="w-full rounded-md border border-[#E4E4E7] p-2.5 focus:outline-none focus:border-[#18181B]">{{ old('description') }}</textarea>
        </div>

        <!-- Interactive Map Coordinate Picker -->
        <div class="space-y-2.5 pt-2 border-t border-[#E4E4E7]">
            <label class="font-medium text-[#09090B] block">Titik Koordinat Lokasi (Klik peta atau geser pin)</label>
            <div id="picker-map" class="w-full h-52 rounded-md border border-[#E4E4E7] z-10"></div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label class="text-[11px] text-[#71717A]">Latitude</label>
                    <input type="text" id="lat-input" name="latitude" value="{{ old('latitude', '-6.8868') }}" class="w-full h-8 px-2.5 rounded-md border border-[#E4E4E7] font-mono-tabular">
                </div>
                <div class="space-y-1">
                    <label class="text-[11px] text-[#71717A]">Longitude</label>
                    <input type="text" id="lng-input" name="longitude" value="{{ old('longitude', '107.5378') }}" class="w-full h-8 px-2.5 rounded-md border border-[#E4E4E7] font-mono-tabular">
                </div>
            </div>
            <div class="space-y-1">
                <label class="text-[11px] text-[#71717A]">Tautan Google Maps (Opsional)</label>
                <input type="url" name="google_maps_url" value="{{ old('google_maps_url') }}" placeholder="https://maps.google.com/maps?cid=..." class="w-full h-8 px-2.5 rounded-md border border-[#E4E4E7] font-mono-tabular">
            </div>
        </div>

        <!-- Facilities -->
        <div class="space-y-2 pt-2 border-t border-[#E4E4E7]">
            <label class="font-medium text-[#09090B] block">Fasilitas Tersedia</label>
            @php
                $availableFacilities = ['Wi-Fi Cepat', 'Stopkontak Tersedia', 'Area Indoor', 'Area Outdoor', 'Area Parkir', 'Mushola', 'AC', 'Ramah Laptop'];
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                @foreach($availableFacilities as $fac)
                    <label class="flex items-center gap-2 px-2.5 py-2 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] hover:border-[#18181B] cursor-pointer">
                        <input type="checkbox" name="facilities[]" value="{{ $fac }}" @checked(in_array($fac, old('facilities', []))) class="accent-[#18181B]">
                        <span class="text-[#09090B]">{{ $fac }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Cover & Gallery Upload -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-3 border-t border-[#E4E4E7]">
            <div class="space-y-1.5">
                <label class="font-medium text-[#09090B] block">Foto Cover Utama * (Maks. 2MB)</label>
                <input type="file" name="cover_image" accept="image/*" required class="w-full text-xs text-[#52525B] file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#E4E4E7] file:bg-[#FAFAFA] file:text-[#09090B] hover:file:bg-[#F4F4F5]">
            </div>
            <div class="space-y-1.5">
                <label class="font-medium text-[#09090B] block">Galeri Foto Tambahan</label>
                <input type="file" name="gallery[]" accept="image/*" multiple class="w-full text-xs text-[#52525B] file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#E4E4E7] file:bg-[#FAFAFA] file:text-[#09090B] hover:file:bg-[#F4F4F5]">
            </div>
        </div>

        <div class="flex justify-end gap-2 pt-3 border-t border-[#E4E4E7]">
            <a href="{{ route('admin.places.index') }}" class="inline-flex items-center justify-center h-9 px-4 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5]">Batal</a>
            <button type="submit" class="inline-flex items-center justify-center h-9 px-4 rounded-md text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A] cursor-pointer">
                Simpan Tempat
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof L === 'undefined') return;
            const latInput = document.getElementById('lat-input');
            const lngInput = document.getElementById('lng-input');
            const initLat = parseFloat(latInput.value) || -6.8868;
            const initLng = parseFloat(lngInput.value) || 107.5378;
            const map = L.map('picker-map').setView([initLat, initLng], 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
            const marker = L.marker([initLat, initLng], { draggable: true }).addTo(map);
            marker.on('dragend', function () {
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
@endpush

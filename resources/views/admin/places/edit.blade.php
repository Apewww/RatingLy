@extends('layouts.admin')

@section('title', 'Edit ' . $place->name)
@section('page_title', 'Edit Tempat')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush

@section('content')
<div class="max-w-3xl space-y-5">
    <div class="flex items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold text-[#09090B]">Edit Data Tempat: {{ $place->name }}</h2>
            <p class="text-xs text-[#71717A] mt-0.5">Perbarui detail informasi, koordinat peta, fasilitas, dan galeri foto.</p>
        </div>
        <a href="{{ route('admin.places.index') }}" class="inline-flex items-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5]">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            Kembali
        </a>
    </div>

    <form action="{{ route('admin.places.update', $place->id) }}" method="POST" enctype="multipart/form-data" class="bg-white border border-[#E4E4E7] rounded-lg p-5 sm:p-6 space-y-5 text-xs">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1">
                <label class="font-medium text-[#09090B]">Nama Tempat *</label>
                <input type="text" name="name" value="{{ old('name', $place->name) }}" required class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] focus:outline-none focus:border-[#18181B]">
            </div>

            <div class="space-y-1">
                <label class="font-medium text-[#09090B]">Kategori *</label>
                <select name="category_id" required class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] bg-white focus:outline-none focus:border-[#18181B]">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $place->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1">
                <label class="font-medium text-[#09090B]">Kisaran Harga *</label>
                <input type="text" name="price_range" value="{{ old('price_range', $place->price_range) }}" required class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] font-mono-tabular focus:outline-none focus:border-[#18181B]">
            </div>

            <div class="space-y-1">
                <label class="font-medium text-[#09090B]">Jam Operasional</label>
                <input type="text" name="operational_hours" value="{{ old('operational_hours', $place->operational_hours) }}" class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] font-mono-tabular focus:outline-none focus:border-[#18181B]">
            </div>

            <div class="space-y-1">
                <label class="font-medium text-[#09090B]">Kota / Area</label>
                <input type="text" name="city" value="{{ old('city', $place->city) }}" class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] focus:outline-none focus:border-[#18181B]">
            </div>

            <div class="space-y-1">
                <label class="font-medium text-[#09090B]">Kontak / Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $place->phone) }}" class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] font-mono-tabular focus:outline-none focus:border-[#18181B]">
            </div>
        </div>

        <div class="space-y-1">
            <label class="font-medium text-[#09090B]">Alamat Lengkap *</label>
            <textarea name="address" rows="2" required class="w-full rounded-md border border-[#E4E4E7] p-2.5 focus:outline-none focus:border-[#18181B]">{{ old('address', $place->address) }}</textarea>
        </div>

        <div class="space-y-1">
            <label class="font-medium text-[#09090B]">Deskripsi Tempat</label>
            <textarea name="description" rows="3" class="w-full rounded-md border border-[#E4E4E7] p-2.5 focus:outline-none focus:border-[#18181B]">{{ old('description', $place->description) }}</textarea>
        </div>

        <!-- Coordinate Picker -->
        <div class="space-y-2.5 pt-2 border-t border-[#E4E4E7]">
            <label class="font-medium text-[#09090B] block">Titik Koordinat Lokasi</label>
            <div id="picker-map" class="w-full h-52 rounded-md border border-[#E4E4E7] z-10"></div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label class="text-[11px] text-[#71717A]">Latitude</label>
                    <input type="text" id="lat-input" name="latitude" value="{{ old('latitude', $place->latitude ?? '-6.8868') }}" class="w-full h-8 px-2.5 rounded-md border border-[#E4E4E7] font-mono-tabular">
                </div>
                <div class="space-y-1">
                    <label class="text-[11px] text-[#71717A]">Longitude</label>
                    <input type="text" id="lng-input" name="longitude" value="{{ old('longitude', $place->longitude ?? '107.5378') }}" class="w-full h-8 px-2.5 rounded-md border border-[#E4E4E7] font-mono-tabular">
                </div>
            </div>
            <div class="space-y-1">
                <label class="text-[11px] text-[#71717A]">Tautan Google Maps (Opsional)</label>
                <input type="url" name="google_maps_url" value="{{ old('google_maps_url', $place->google_maps_url) }}" placeholder="https://maps.google.com/maps?cid=..." class="w-full h-8 px-2.5 rounded-md border border-[#E4E4E7] font-mono-tabular">
            </div>
        </div>

        <!-- Facilities -->
        <div class="space-y-2 pt-2 border-t border-[#E4E4E7]">
            <label class="font-medium text-[#09090B] block">Fasilitas Tersedia</label>
            @php
                $availableFacilities = ['Wi-Fi Cepat', 'Stopkontak Tersedia', 'Area Indoor', 'Area Outdoor', 'Area Parkir', 'Mushola', 'AC', 'Ramah Laptop'];
                $selectedFacilities = old('facilities', $place->facilities ?? []);
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                @foreach($availableFacilities as $fac)
                    <label class="flex items-center gap-2 px-2.5 py-2 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] hover:border-[#18181B] cursor-pointer">
                        <input type="checkbox" name="facilities[]" value="{{ $fac }}" @checked(in_array($fac, $selectedFacilities)) class="accent-[#18181B]">
                        <span class="text-[#09090B]">{{ $fac }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Cover & Gallery Management -->
        <div class="space-y-4 pt-3 border-t border-[#E4E4E7]">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="font-medium text-[#09090B] block">Ganti Foto Cover Utama</label>
                    @if($place->cover_image_url)
                        <img src="{{ $place->cover_image_url }}" alt="{{ $place->name }}" class="w-32 h-20 object-cover rounded-md border border-[#E4E4E7]">
                    @endif
                    <input type="file" name="cover_image" accept="image/*" class="w-full text-xs text-[#52525B] file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#E4E4E7] file:bg-[#FAFAFA] file:text-[#09090B]">
                </div>
                <div class="space-y-1.5">
                    <label class="font-medium text-[#09090B] block">Tambah Foto Galeri Baru</label>
                    <input type="file" name="gallery[]" accept="image/*" multiple class="w-full text-xs text-[#52525B] file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#E4E4E7] file:bg-[#FAFAFA] file:text-[#09090B]">
                </div>
            </div>

            @if(! empty($place->gallery))
                <div>
                    <p class="font-medium text-[#09090B] mb-2">Galeri Saat Ini (Centang untuk menghapus foto):</p>
                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-2.5">
                        @foreach($place->gallery as $photo)
                            <label class="relative group cursor-pointer block rounded-md overflow-hidden border border-[#E4E4E7]">
                                <img src="{{ \App\Models\Place::resolveImageUrl($photo) }}" alt="Galeri" class="w-full h-24 object-cover">
                                <div class="absolute inset-0 bg-black/55 flex items-center justify-center gap-1.5 text-xs text-white">
                                    <input type="checkbox" name="remove_gallery[]" value="{{ $photo }}" class="accent-[#DC2626]">
                                    <span>Hapus</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="flex justify-end gap-2 pt-3 border-t border-[#E4E4E7]">
            <a href="{{ route('admin.places.index') }}" class="inline-flex items-center justify-center h-9 px-4 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5]">Batal</a>
            <button type="submit" class="inline-flex items-center justify-center h-9 px-4 rounded-md text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A] cursor-pointer">
                Simpan Perubahan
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
            const map = L.map('picker-map').setView([initLat, initLng], 15);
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

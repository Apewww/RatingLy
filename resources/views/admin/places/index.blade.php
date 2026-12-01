<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Tempat - Admin RatingLy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#080B12] text-gray-100 antialiased min-h-screen">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-white">Manajemen Data Tempat Kuliner</h1>
                <p class="text-sm text-gray-400">Kelola daftar merchant, titik koordinat lokasi, fasilitas, dan galeri foto.</p>
            </div>
            <a href="{{ route('admin.places.create') }}"
               class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-[#438BFF] to-[#7957FF] hover:opacity-95 transition">
                + Tambah Tempat Baru
            </a>
        </div>

        {{-- Alert Sukses --}}
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">
                ✓ {{ session('success') }}
            </div>
        @endif

        {{-- Tabel Daftar Tempat --}}
        <div class="bg-[#101624] border border-[#263149] rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#263149] text-xs uppercase text-gray-400 bg-[#080B12]/50">
                            <th class="py-3.5 px-4">Tempat</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4">Kisaran Harga</th>
                            <th class="py-3.5 px-4">Skor Agregat</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#263149] text-sm">
                        @forelse($places as $place)
                            <tr class="hover:bg-[#080B12]/40 transition">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $place->cover_image ? asset('storage/' . $place->cover_image) : 'https://placehold.co/100x100/101624/438BFF?text=Place' }}"
                                             alt="{{ $place->name }}"
                                             class="w-12 h-12 rounded-xl object-cover border border-[#263149]">
                                        <div>
                                            <a href="{{ route('places.show', $place->id) }}" target="_blank" class="font-semibold text-white hover:text-[#438BFF]">
                                                {{ $place->name }} ↗
                                            </a>
                                            <p class="text-xs text-gray-400 line-clamp-1">{{ $place->address }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs bg-[#438BFF]/15 text-[#438BFF] border border-[#438BFF]/30">
                                        {{ $place->category->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-gray-300">{{ $place->price_range ?? '-' }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="text-yellow-400 font-semibold">★ {{ number_format($place->avg_total_score ?? 0, 2) }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.places.edit', $place->id) }}"
                                           class="px-3 py-1.5 rounded-lg text-xs font-medium bg-amber-500/15 text-amber-400 border border-amber-500/30 hover:bg-amber-500/25">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.places.destroy', $place->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus tempat ini beserta seluruh fotonya?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg text-xs font-medium bg-red-500/15 text-red-400 border border-red-500/30 hover:bg-red-500/25">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-400">
                                    Belum ada data tempat kuliner. Silakan klik <strong>Tambah Tempat Baru</strong>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($places->hasPages())
                <div class="p-4 border-t border-[#263149]">
                    {{ $places->links() }}
                </div>
            @endif
        </div>
    </div>

</body>
</html>

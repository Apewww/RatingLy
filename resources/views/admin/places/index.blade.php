@extends('admin.places.layout')

@section('title', 'Kelola Tempat')
@section('page_title', 'Kelola Tempat')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-1">
                <p class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Manajemen katalog</p>
                <h2 class="text-xl font-semibold tracking-tight text-[#09090B]">Data tempat kuliner</h2>
                <p class="max-w-2xl text-sm text-[#52525B]">Kelola profil, fasilitas, lokasi, dan foto tempat yang tampil di RatingLy.</p>
            </div>
        </div>

        <section class="overflow-hidden rounded-lg border border-[#E4E4E7] bg-white">
            <div class="flex flex-col gap-1 border-b border-[#E4E4E7] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <h3 class="text-sm font-semibold text-[#09090B]">Semua tempat</h3>
                <p class="font-mono-tabular text-[11px] text-[#71717A]">{{ $places->total() }} tempat terdaftar</p>
            </div>

            @if($places->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left">
                        <thead class="bg-[#FAFAFA] font-mono-tabular text-[10px] uppercase tracking-wide text-[#71717A]">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-semibold">Tempat</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Kategori &amp; area</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Harga</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Skor terbobot</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Ulasan</th>
                                <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4E4E7] text-xs">
                            @foreach($places as $place)
                                <tr class="transition hover:bg-[#FAFAFA]">
                                    <td class="px-5 py-3.5">
                                        <div class="flex min-w-0 items-center gap-3">
                                            @if($place->cover_image)
                                                <img src="{{ asset('storage/' . $place->cover_image) }}"
                                                     alt=""
                                                     class="h-12 w-12 shrink-0 rounded-md border border-[#E4E4E7] object-cover">
                                            @else
                                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md border border-[#E4E4E7] bg-[#F4F4F5] text-[#71717A]">
                                                    <i data-lucide="camera" class="h-4 w-4"></i>
                                                </span>
                                            @endif
                                            <div class="min-w-0">
                                                <a href="{{ route('places.show', $place->id) }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="inline-flex max-w-full items-center gap-1 font-semibold text-[#09090B] hover:text-[#B84A27]">
                                                    <span class="truncate">{{ $place->name }}</span>
                                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 shrink-0"></i>
                                                </a>
                                                <p class="mt-0.5 max-w-sm truncate text-[11px] text-[#71717A]">{{ $place->address }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex rounded border border-[#E4E4E7] bg-[#F4F4F5] px-2 py-1 text-[11px] font-medium text-[#52525B]">
                                            {{ $place->category->name ?? 'Tanpa kategori' }}
                                        </span>
                                        @if($place->city)
                                            <span class="mt-1 block text-[11px] text-[#71717A]">{{ $place->city }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 font-mono-tabular text-[11px] text-[#52525B]">{{ $place->price_range ?? '—' }}</td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-1.5 font-mono-tabular text-xs font-semibold text-[#09090B]">
                                            <i data-lucide="star" class="h-3.5 w-3.5 fill-amber-400 text-amber-500"></i>
                                            {{ number_format((float) ($place->avg_rating ?? 0), 2) }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 font-mono-tabular text-[11px] text-[#52525B]">
                                        {{ $place->total_reviews ?? 0 }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('admin.places.edit', $place->id) }}"
                                               class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#E4E4E7] bg-white px-2.5 text-xs font-medium text-[#52525B] transition hover:bg-[#F4F4F5] hover:text-[#09090B] focus:outline-none focus:ring-2 focus:ring-[#B84A27]"
                                               aria-label="Edit {{ $place->name }}">
                                                <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.places.destroy', $place->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus {{ addslashes($place->name) }} beserta fotonya?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#FECACA] bg-[#FEF2F2] px-2.5 text-xs font-medium text-[#DC2626] transition hover:bg-[#FEE2E2] focus:outline-none focus:ring-2 focus:ring-[#DC2626]"
                                                        aria-label="Hapus {{ $place->name }}">
                                                    <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($places->hasPages())
                    <div class="border-t border-[#E4E4E7] px-5 py-4">
                        {{ $places->links() }}
                    </div>
                @endif
            @else
                <div class="px-6 py-14 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#F4F4F5] text-[#71717A]">
                        <i data-lucide="store" class="h-5 w-5"></i>
                    </span>
                    <h3 class="mt-4 text-sm font-semibold text-[#09090B]">Belum ada tempat</h3>
                    <p class="mx-auto mt-1 max-w-sm text-sm text-[#71717A]">Tambahkan profil tempat agar pengunjung dapat menemukan dan menilainya.</p>
                    <a href="{{ route('admin.places.create') }}"
                       class="mt-5 inline-flex items-center gap-2 rounded-md bg-[#18181B] px-3.5 py-2 text-sm font-semibold text-white hover:bg-[#27272A]">
                        <i data-lucide="store" class="h-4 w-4"></i>
                        Tambah tempat pertama
                    </a>
                </div>
            @endif
        </section>
    </div>
@endsection

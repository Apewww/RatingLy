@extends('layouts.app')

@section('title', 'Profil & Ulasan Saya')

@section('content')
<div class="space-y-6" x-data="{ editOpen: @js($errors->any()) }">
    <!-- Header with Tab Switcher (1:1 ratingly-web renderSavedAndActivityView) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-[#E4E4E7]">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-[#09090B]">
                Tersimpan &amp; Aktivitas Saya
            </h1>
            <p class="text-xs text-[#71717A] mt-0.5">
                {{ $user->name }} · {{ $user->email }} · <span class="font-mono-tabular uppercase">{{ $user->role }}</span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
            <button
                type="button"
                @click="editOpen = !editOpen"
                class="inline-flex items-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] transition-colors cursor-pointer"
            >
                <i data-lucide="user-cog" class="w-3.5 h-3.5"></i>
                <span x-text="editOpen ? 'Tutup Edit Profil' : 'Edit Profil'">Edit Profil</span>
            </button>

            <div class="inline-flex bg-white border border-[#E4E4E7] rounded-md p-0.5 text-xs">
                <a
                    href="{{ route('bookmarks.index') }}"
                    class="px-3 py-1.5 rounded text-[#52525B] hover:text-[#09090B]"
                >
                    Tersimpan ({{ $bookmarksCount }})
                </a>
                <a
                    href="{{ route('profile.index') }}"
                    class="px-3 py-1.5 rounded bg-[#18181B] text-white font-medium"
                >
                    Ulasan Saya ({{ $reviews->count() }})
                </a>
            </div>
        </div>
    </div>

    <!-- 3 Minimalist KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-admin.stat-card label="Total Ulasan" :value="$reviews->count()" subtitle="Kontribusi Anda" icon="message-square-text" />
        <x-admin.stat-card label="Tempat Tersimpan" :value="$bookmarksCount" subtitle="Koleksi favorit" :href="route('bookmarks.index')" icon="bookmark" />
        <x-admin.stat-card label="Helpful Diberikan" :value="$upvotesGivenCount" subtitle="Dukungan ke komunitas" icon="thumbs-up" />
    </div>

    <!-- Profile Edit Form -->
    <section
        x-show="editOpen"
        x-cloak
        class="bg-white border border-[#E4E4E7] rounded-lg p-5 sm:p-6 space-y-4"
    >
        <div class="flex items-center justify-between gap-2 pb-3 border-b border-[#E4E4E7]">
            <div>
                <h2 class="text-sm font-semibold text-[#09090B]">Pengaturan Akun &amp; Kata Sandi</h2>
                <p class="text-xs text-[#71717A] mt-0.5">Perbarui nama tampilan, email, atau kata sandi akun Anda.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label for="profile-name" class="font-medium text-[#09090B]">Nama Lengkap *</label>
                    <input
                        id="profile-name"
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] text-[#09090B] focus:outline-none focus:border-[#18181B]"
                    >
                    @error('name')
                        <p class="text-[11px] text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1">
                    <label for="profile-email" class="font-medium text-[#09090B]">Alamat Email *</label>
                    <input
                        id="profile-email"
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] text-[#09090B] focus:outline-none focus:border-[#18181B]"
                    >
                    @error('email')
                        <p class="text-[11px] text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-3 border-t border-[#E4E4E7] grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="space-y-1">
                    <label for="profile-current-password" class="font-medium text-[#09090B]">Kata Sandi Saat Ini</label>
                    <input
                        id="profile-current-password"
                        type="password"
                        name="current_password"
                        placeholder="Diisi jika ganti kata sandi"
                        class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] text-[#09090B] focus:outline-none focus:border-[#18181B]"
                    >
                    @error('current_password')
                        <p class="text-[11px] text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1">
                    <label for="profile-password" class="font-medium text-[#09090B]">Kata Sandi Baru</label>
                    <input
                        id="profile-password"
                        type="password"
                        name="password"
                        placeholder="Minimal 8 karakter (opsional)"
                        class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] text-[#09090B] focus:outline-none focus:border-[#18181B]"
                    >
                    @error('password')
                        <p class="text-[11px] text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1">
                    <label for="profile-password-confirmation" class="font-medium text-[#09090B]">Konfirmasi Kata Sandi</label>
                    <input
                        id="profile-password-confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi kata sandi baru"
                        class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] text-[#09090B] focus:outline-none focus:border-[#18181B]"
                    >
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <button
                    type="button"
                    @click="editOpen = false"
                    class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-white text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-1.5 h-8 px-4 rounded-md text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A] cursor-pointer"
                >
                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>

    <!-- User Reviews List (1:1 ratingly-web) -->
    @if($reviews->isEmpty())
        <div class="bg-white border border-[#E4E4E7] rounded-lg p-12 text-center space-y-3">
            <i data-lucide="message-square-text" class="w-6 h-6 text-[#71717A] mx-auto"></i>
            <div class="text-sm font-semibold text-[#09090B]">Belum ada ulasan yang ditulis</div>
            <a
                href="{{ route('places.index') }}"
                class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A]"
            >
                Cari Tempat untuk Diulas
            </a>
        </div>
    @else
        <div class="space-y-3">
            @foreach($reviews as $review)
                <article class="bg-white border border-[#E4E4E7] rounded-lg p-5 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <a href="{{ route('places.show', $review->place_id) }}" class="text-sm font-semibold text-[#09090B] hover:text-[#B84A27] transition-colors">
                                {{ $review->place->name ?? 'Tempat Kuliner' }}
                            </a>
                            <div class="text-[11px] text-[#71717A]">
                                {{ $review->place->category->name ?? 'Kuliner' }} · {{ $review->created_at?->diffForHumans() }}
                                · <span class="font-mono-tabular text-[#09090B] font-medium inline-flex items-center gap-0.5"><i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706]"></i> {{ number_format((float) $review->overall_rating, 1) }}</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            @if($review->status === 'verified')
                                <x-admin.badge variant="verified">
                                    <i data-lucide="shield-check" class="w-3 h-3"></i>
                                    Verified 1.5x
                                </x-admin.badge>
                            @elseif($review->status === 'pending')
                                <x-admin.badge variant="pending">Menunggu Verifikasi</x-admin.badge>
                            @else
                                <x-admin.badge variant="neutral">Reguler 1.0x</x-admin.badge>
                                <a
                                    href="{{ route('reviews.receipt', $review) }}"
                                    class="inline-flex items-center justify-center gap-1 h-7 px-2.5 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5]"
                                >
                                    <i data-lucide="receipt-text" class="w-3 h-3"></i>
                                    Upload Struk Sekarang
                                </a>
                            @endif

                            <a
                                href="{{ route('reviews.edit', $review) }}"
                                class="inline-flex items-center justify-center h-7 px-2.5 rounded-md text-xs font-medium bg-white text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]"
                            >
                                Ubah
                            </a>
                        </div>
                    </div>

                    <p class="text-xs text-[#52525B] leading-relaxed">{{ $review->content }}</p>

                    @if($review->rejection_reason)
                        <div class="text-xs text-[#DC2626] bg-[#FEF2F2] border border-[#FECACA] rounded-md px-3 py-2">
                            Alasan penolakan: {{ $review->rejection_reason }}
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection

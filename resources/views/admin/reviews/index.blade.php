@extends('layouts.admin')

@section('title', 'Semua Ulasan')
@section('page_title', 'Manajemen Semua Ulasan')

@section('content')
<div
    x-data="{
        restoreModal: false,
        takeDownModal: false,
        submitting: false,
        activeReviewId: null,
        targetPlace: '',
        targetAuthor: '',
        targetStatus: '',
        targetContent: ''
    }"
    @keydown.escape.window="restoreModal = false; takeDownModal = false"
    class="space-y-6"
>
    <!-- Header Description -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <p class="text-xs font-mono uppercase tracking-wider text-[#B84A27] font-semibold">Direktori Ulasan</p>
            <h2 class="text-lg font-semibold tracking-tight text-[#09090B]">Seluruh Ulasan &amp; Pemulihan Takedown</h2>
            <p class="text-xs text-[#71717A] mt-0.5">
                Kelola ulasan Verified, Pending, Unverified, serta pulihkan ulasan yang pernah disembunyikan tanpa mengubah status moderasi asalnya.
            </p>
        </div>
        <div class="font-mono text-xs text-[#71717A]">
            Total tampil: <strong class="text-[#09090B]">{{ $reviews->total() }}</strong> ulasan
        </div>
    </div>

    <!-- Filter Tabs & Search Toolbar -->
    <div class="bg-white p-4 sm:p-5 rounded-xl border border-[#E4E4E7] flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 xl:pb-0">
            <a href="{{ route('admin.reviews.index', ['status' => 'all', 'q' => $search]) }}"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition-colors {{ $status === 'all' ? 'bg-[#09090B] text-white' : 'bg-[#FAFAFA] text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                <span>Semua</span>
                <span class="font-mono text-[11px] {{ $status === 'all' ? 'text-white/75' : 'text-[#71717A]' }}">{{ $counts['all'] }}</span>
            </a>

            <a href="{{ route('admin.reviews.index', ['status' => 'verified', 'q' => $search]) }}"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition-colors {{ $status === 'verified' ? 'bg-[#09090B] text-white' : 'bg-[#FAFAFA] text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                <i data-lucide="badge-check" class="w-3.5 h-3.5"></i>
                <span>Verified</span>
                <span class="font-mono text-[11px] {{ $status === 'verified' ? 'text-white/75' : 'text-[#71717A]' }}">{{ $counts['verified'] }}</span>
            </a>

            <a href="{{ route('admin.reviews.index', ['status' => 'pending', 'q' => $search]) }}"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition-colors {{ $status === 'pending' ? 'bg-[#09090B] text-white' : 'bg-[#FAFAFA] text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                <span>Pending</span>
                <span class="font-mono text-[11px] {{ $status === 'pending' ? 'text-white/75' : 'text-[#71717A]' }}">{{ $counts['pending'] }}</span>
            </a>

            <a href="{{ route('admin.reviews.index', ['status' => 'unverified', 'q' => $search]) }}"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition-colors {{ $status === 'unverified' ? 'bg-[#09090B] text-white' : 'bg-[#FAFAFA] text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                <span>Unverified</span>
                <span class="font-mono text-[11px] {{ $status === 'unverified' ? 'text-white/75' : 'text-[#71717A]' }}">{{ $counts['unverified'] }}</span>
            </a>

            <a href="{{ route('admin.reviews.index', ['status' => 'hidden', 'q' => $search]) }}"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition-colors {{ in_array($status, ['hidden', 'trashed', 'disembunyikan'], true) ? 'bg-[#B84A27] text-white' : 'bg-[#FAFAFA] text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                <i data-lucide="eye-off" class="w-3.5 h-3.5"></i>
                <span>Disembunyikan</span>
                <span class="font-mono text-[11px] {{ in_array($status, ['hidden', 'trashed', 'disembunyikan'], true) ? 'text-white/80' : 'text-[#71717A]' }}">{{ $counts['hidden'] }}</span>
            </a>
        </div>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="flex items-center gap-2 w-full xl:w-auto">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="relative flex-1 xl:w-72">
                <i data-lucide="search" class="w-4 h-4 text-[#71717A] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari penulis, tempat, atau isi ulasan..."
                    class="w-full pl-9 pr-3 py-2 text-xs rounded-lg border border-[#E4E4E7] bg-[#FAFAFA] text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:bg-white focus:border-[#B84A27] focus:ring-2 focus:ring-[#B84A27]/15 transition-colors"
                >
            </div>
            <button type="submit" class="px-3.5 py-2 bg-[#09090B] hover:bg-[#27272A] text-white rounded-lg text-xs font-medium transition-colors shrink-0">
                Cari
            </button>
            @if($search)
                <a href="{{ route('admin.reviews.index', ['status' => $status]) }}"
                   class="px-2.5 py-2 rounded-lg text-xs font-medium text-[#71717A] hover:text-[#09090B] hover:bg-[#F4F4F5] transition-colors shrink-0">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Reviews Table -->
    <div class="bg-white rounded-xl border border-[#E4E4E7] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAFAFA] text-[#71717A] text-[11px] font-semibold uppercase tracking-wider border-b border-[#E4E4E7]">
                    <tr>
                        <th class="px-5 py-3.5">Penulis</th>
                        <th class="px-5 py-3.5">Tempat &amp; Skor</th>
                        <th class="px-5 py-3.5">Ringkasan Ulasan</th>
                        <th class="px-5 py-3.5">Status Moderasi</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse($reviews as $review)
                        <tr class="hover:bg-[#FAFAFA] transition-colors {{ $review->trashed() ? 'bg-red-50/25' : '' }}">
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#09090B]">{{ $review->user->name ?? 'User' }}</div>
                                <div class="text-xs text-[#71717A]">{{ $review->user->email ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#09090B]">{{ $review->place->name ?? 'Tempat' }}</div>
                                <div class="inline-flex items-center gap-1 font-mono text-xs text-[#52525B] mt-0.5">
                                    <i data-lucide="star" class="w-3 h-3 fill-amber-500 text-amber-500"></i>
                                    {{ number_format($review->overall_rating, 1) }}
                                    @if($review->receipt)
                                        <span class="ml-1.5 inline-flex items-center gap-0.5 text-[11px] text-[#71717A]">
                                            <i data-lucide="paperclip" class="w-3 h-3"></i>
                                            Struk
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5 max-w-xs">
                                <p class="text-xs text-[#52525B] line-clamp-2">"{{ $review->content }}"</p>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="flex flex-col items-start gap-1">
                                    @if($review->trashed())
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                            <i data-lucide="eye-off" class="w-3 h-3"></i>
                                            Disembunyikan
                                        </span>
                                        <span class="font-mono text-[11px] text-[#71717A]">
                                            Status asal: {{ $review->status }}
                                        </span>
                                    @elseif($review->status === 'verified')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <i data-lucide="badge-check" class="w-3 h-3"></i>
                                            Verified (1.5x)
                                        </span>
                                    @elseif($review->status === 'pending')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                            <i data-lucide="clock" class="w-3 h-3"></i>
                                            Pending
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F4F4F5] text-[#52525B] border border-[#E4E4E7]">
                                            <i data-lucide="minus-circle" class="w-3 h-3"></i>
                                            Unverified (1.0x)
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="font-mono text-xs text-[#09090B]">{{ $review->created_at->format('d M Y') }}</div>
                                @if($review->trashed())
                                    <div class="font-mono text-[11px] text-red-600">Takedown {{ $review->deleted_at->format('d M') }}</div>
                                @else
                                    <div class="font-mono text-[11px] text-[#71717A]">{{ $review->created_at->format('H:i') }} WIB</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.moderation.show', $review) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-medium bg-[#FAFAFA] hover:bg-[#F4F4F5] text-[#09090B] border border-[#E4E4E7] transition-colors">
                                        <i data-lucide="eye" class="w-3.5 h-3.5 text-[#71717A]"></i>
                                        Detail
                                    </a>

                                    @if($review->trashed())
                                        <button
                                            type="button"
                                            @click="
                                                activeReviewId = {{ $review->id }};
                                                targetPlace = @js($review->place->name ?? 'Tempat');
                                                targetAuthor = @js($review->user->name ?? 'User');
                                                targetStatus = @js($review->status);
                                                targetContent = @js($review->content);
                                                restoreModal = true;
                                            "
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-medium bg-emerald-600 hover:bg-emerald-700 text-white transition-colors"
                                        >
                                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                            Pulihkan
                                        </button>
                                    @else
                                        <button
                                            type="button"
                                            @click="
                                                activeReviewId = {{ $review->id }};
                                                targetPlace = @js($review->place->name ?? 'Tempat');
                                                targetAuthor = @js($review->user->name ?? 'User');
                                                targetContent = @js($review->content);
                                                takeDownModal = true;
                                            "
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-medium bg-red-50 hover:bg-red-600 text-red-700 hover:text-white border border-red-200 hover:border-red-600 transition-colors"
                                        >
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            Takedown
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <div class="max-w-sm mx-auto flex flex-col items-center gap-2 text-[#71717A]">
                                    <div class="w-11 h-11 rounded-xl bg-[#F4F4F5] border border-[#E4E4E7] flex items-center justify-center">
                                        <i data-lucide="message-square-off" class="w-5 h-5 text-[#71717A]"></i>
                                    </div>
                                    <p class="text-sm font-semibold text-[#09090B]">Tidak ada ulasan ditemukan</p>
                                    <p class="text-xs text-[#71717A]">
                                        Belum ada ulasan yang sesuai dengan filter atau pencarian yang Anda pilih.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reviews->hasPages())
            <div class="px-5 py-3.5 border-t border-[#E4E4E7] bg-[#FAFAFA]">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL 1: RESTORE TAKEDOWN CONFIRMATION -->
    <div x-show="restoreModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-[#09090B]/60 backdrop-blur-[2px] flex items-center justify-center p-4" @click.self="restoreModal = false">
        <div class="relative bg-white rounded-xl border border-[#E4E4E7] max-w-md w-full p-6 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center shrink-0">
                    <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#09090B]">Konfirmasi Pemulihan Ulasan</h3>
                    <p class="text-xs text-[#52525B] mt-0.5">
                        <span class="font-medium text-[#09090B]" x-text="targetAuthor"></span> &bull; <span x-text="targetPlace"></span>
                    </p>
                </div>
            </div>

            <div class="p-3 bg-[#FAFAFA] rounded-lg border border-[#E4E4E7] text-xs text-[#52525B] italic">"<span x-text="targetContent"></span>"</div>

            <p class="text-xs text-[#52525B] leading-relaxed">
                Ulasan akan dipulihkan kembali ke publik dengan status moderasi asal
                <strong class="font-mono text-[#09090B] px-1.5 py-0.5 rounded bg-[#F4F4F5] border border-[#E4E4E7]" x-text="targetStatus"></strong>
                tanpa diubah. Rating agregat tempat akan otomatis dihitung ulang.
            </p>

            <form :action="'/admin/reviews/' + activeReviewId + '/restore'" method="POST" @submit="submitting = true" class="flex items-center gap-2.5 pt-1">
                @csrf
                <button type="button" @click="restoreModal = false" class="flex-1 px-4 py-2 bg-[#FAFAFA] hover:bg-[#F4F4F5] text-[#09090B] border border-[#E4E4E7] text-xs font-medium rounded-lg">
                    Batal
                </button>
                <button type="submit" :disabled="submitting" class="flex-1 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 text-white text-xs font-medium rounded-lg">
                    <span x-show="!submitting">Ya, Pulihkan</span>
                    <span x-show="submitting">Memulihkan...</span>
                </button>
            </form>
        </div>
    </div>

    <!-- MODAL 2: TAKE DOWN CONFIRMATION -->
    <div x-show="takeDownModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-[#09090B]/60 backdrop-blur-[2px] flex items-center justify-center p-4" @click.self="takeDownModal = false">
        <div class="relative bg-white rounded-xl border border-[#E4E4E7] max-w-md w-full p-6 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg bg-red-50 text-red-700 border border-red-200 flex items-center justify-center shrink-0">
                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#09090B]">Take Down Ulasan Ini?</h3>
                    <p class="text-xs text-[#52525B] mt-0.5">
                        <span class="font-medium text-[#09090B]" x-text="targetAuthor"></span> &bull; <span x-text="targetPlace"></span>
                    </p>
                </div>
            </div>

            <div class="p-3 bg-[#FAFAFA] rounded-lg border border-[#E4E4E7] text-xs text-[#52525B] italic">"<span x-text="targetContent"></span>"</div>

            <form :action="'/admin/reviews/' + activeReviewId + '/takedown'" method="POST" @submit="submitting = true" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#09090B] mb-1.5">Alasan Take Down</label>
                    <textarea
                        name="reason"
                        rows="3"
                        maxlength="500"
                        placeholder="Masukkan alasan penyembunyian ulasan..."
                        class="w-full text-xs p-3 rounded-lg border border-[#E4E4E7] bg-[#FAFAFA] text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:bg-white focus:border-[#B84A27] focus:ring-2 focus:ring-[#B84A27]/15"
                        required
                    ></textarea>
                </div>
                <div class="flex items-center gap-2.5 pt-1">
                    <button type="button" @click="takeDownModal = false" class="flex-1 px-4 py-2 bg-[#FAFAFA] hover:bg-[#F4F4F5] text-[#09090B] border border-[#E4E4E7] text-xs font-medium rounded-lg">
                        Batal
                    </button>
                    <button type="submit" :disabled="submitting" class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 disabled:opacity-60 text-white text-xs font-medium rounded-lg">
                        <span x-show="!submitting">Ya, Sembunyikan</span>
                        <span x-show="submitting">Memproses...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

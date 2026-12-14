@extends('layouts.admin')

@section('title', 'Laporan Ulasan Pengguna')
@section('page_title', 'Moderasi Laporan Pelanggaran Ulasan')

@section('content')
<div
    x-data="{
        takeDownModal: false,
        dismissModal: false,
        submitting: false,
        activeReviewId: null,
        activeReportId: null,
        targetPlace: '',
        targetReviewContent: ''
    }"
    @keydown.escape.window="takeDownModal = false; dismissModal = false"
    class="space-y-6"
>
    <!-- Header Filter & Search Bar -->
    <div class="bg-white p-4 sm:p-5 rounded-xl border border-[#E4E4E7] space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <!-- Status Filter Tabs -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0">
                <a href="{{ route('admin.reports.index', ['status' => 'pending', 'q' => $search]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition-colors {{ $status === 'pending' ? 'bg-[#B84A27] text-white' : 'bg-[#FAFAFA] text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                    <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                    Pending
                </a>
                <a href="{{ route('admin.reports.index', ['status' => 'resolved', 'q' => $search]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition-colors {{ $status === 'resolved' ? 'bg-[#09090B] text-white' : 'bg-[#FAFAFA] text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                    <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                    Resolved (Takedown)
                </a>
                <a href="{{ route('admin.reports.index', ['status' => 'dismissed', 'q' => $search]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition-colors {{ $status === 'dismissed' ? 'bg-[#09090B] text-white' : 'bg-[#FAFAFA] text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                    <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                    Dismissed
                </a>
                <a href="{{ route('admin.reports.index', ['status' => 'all', 'q' => $search]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition-colors {{ $status === 'all' ? 'bg-[#09090B] text-white' : 'bg-[#FAFAFA] text-[#52525B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}">
                    <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                    Semua Laporan
                </a>
            </div>

            <!-- Search Bar -->
            <form method="GET" action="{{ route('admin.reports.index') }}" class="flex items-center gap-2 w-full lg:w-auto">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="relative flex-1 lg:w-80">
                    <i data-lucide="search" class="w-4 h-4 text-[#71717A] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari pelapor, penulis, tempat, alasan..."
                        class="w-full pl-9 pr-3 py-2 text-xs rounded-lg border border-[#E4E4E7] bg-[#FAFAFA] text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:bg-white focus:border-[#B84A27] focus:ring-2 focus:ring-[#B84A27]/15 transition-colors"
                    >
                </div>
                <button type="submit" class="px-3.5 py-2 bg-[#09090B] hover:bg-[#27272A] text-white rounded-lg text-xs font-medium transition-colors shrink-0">
                    Cari
                </button>
                @if($search)
                    <a href="{{ route('admin.reports.index', ['status' => $status]) }}"
                       class="px-2.5 py-2 rounded-lg text-xs font-medium text-[#71717A] hover:text-[#09090B] hover:bg-[#F4F4F5] transition-colors shrink-0">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="flex items-center justify-between pt-3 border-t border-[#E4E4E7] text-xs text-[#71717A]">
            <span>
                Menampilkan <strong class="font-mono text-[#09090B]">{{ $reports->total() }}</strong> laporan
                @if($search)
                    untuk kata kunci <strong class="text-[#09090B]">"{{ $search }}"</strong>
                @endif
            </span>
        </div>
    </div>

    <!-- Table of Reported Reviews -->
    <div class="bg-white rounded-xl border border-[#E4E4E7] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAFAFA] text-[#71717A] text-[11px] font-semibold uppercase tracking-wider border-b border-[#E4E4E7]">
                    <tr>
                        <th class="px-5 py-3.5">Pelapor</th>
                        <th class="px-5 py-3.5">Tempat &amp; Penulis</th>
                        <th class="px-5 py-3.5">Isi Ulasan</th>
                        <th class="px-5 py-3.5">Alasan Pelanggaran</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse($reports as $report)
                        <tr class="hover:bg-[#FAFAFA] transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#09090B]">{{ $report->reporter->name ?? 'User' }}</div>
                                <div class="text-xs text-[#71717A]">{{ $report->reporter->email ?? '-' }}</div>
                                <div class="font-mono text-[11px] text-[#71717A] mt-1">{{ $report->created_at->format('d M Y, H:i') }} WIB</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#09090B]">{{ $report->review->place->name ?? 'Tempat' }}</div>
                                <div class="text-xs text-[#71717A]">
                                    Oleh: <strong class="text-[#09090B]">{{ $report->review->user->name ?? 'User' }}</strong>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 max-w-xs">
                                <div class="p-3 bg-[#FAFAFA] rounded-lg border border-[#E4E4E7] text-xs text-[#52525B] italic">
                                    "{{ $report->review->content ?? '[Ulasan telah dihapus]' }}"
                                </div>
                                @if($report->review && $report->review->trashed())
                                    <span class="inline-flex items-center gap-1 mt-1.5 text-[11px] font-medium text-red-700 bg-red-50 px-2 py-0.5 rounded-md border border-red-200">
                                        <i data-lucide="eye-off" class="w-3 h-3"></i>
                                        Disembunyikan (Takedown)
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 max-w-xs">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                    {{ $report->reason }}
                                </span>
                                @if($report->action_taken)
                                    <p class="text-xs text-[#71717A] mt-1.5">
                                        <strong class="text-[#09090B]">Tindakan:</strong> {{ $report->action_taken }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if($report->status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                        Pending
                                    </span>
                                @elseif($report->status === 'resolved')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i data-lucide="check-circle-2" class="w-3 h-3"></i>
                                        Resolved
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-medium bg-[#F4F4F5] text-[#52525B] border border-[#E4E4E7]">
                                        <i data-lucide="x-circle" class="w-3 h-3"></i>
                                        Dismissed
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                @if($report->isPending())
                                    <div class="inline-flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            @click="activeReportId = {{ $report->id }}; dismissModal = true"
                                            class="px-3 py-1.5 rounded-lg text-xs font-medium bg-[#FAFAFA] hover:bg-[#F4F4F5] text-[#09090B] border border-[#E4E4E7] transition-colors"
                                        >
                                            Abaikan
                                        </button>
                                        @if($report->review && ! $report->review->trashed())
                                            <button
                                                type="button"
                                                @click="
                                                    activeReviewId = {{ $report->review->id }};
                                                    targetPlace = @js($report->review->place->name ?? '');
                                                    targetReviewContent = @js($report->review->content ?? '');
                                                    takeDownModal = true;
                                                "
                                                class="px-3 py-1.5 rounded-lg text-xs font-medium bg-red-600 hover:bg-red-700 text-white transition-colors"
                                            >
                                                Take Down
                                            </button>
                                        @endif
                                    </div>
                                @else
                                    <div class="inline-flex items-center gap-2">
                                        @if($report->review)
                                            <a href="{{ route('admin.moderation.show', $report->review) }}"
                                               class="px-2.5 py-1.5 rounded-lg text-xs font-medium bg-[#FAFAFA] hover:bg-[#F4F4F5] text-[#52525B] border border-[#E4E4E7] transition-colors">
                                                Detail Ulasan
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <div class="max-w-sm mx-auto flex flex-col items-center gap-2 text-[#71717A]">
                                    <div class="w-11 h-11 rounded-xl bg-[#F4F4F5] border border-[#E4E4E7] flex items-center justify-center">
                                        <i data-lucide="shield-check" class="w-5 h-5 text-[#71717A]"></i>
                                    </div>
                                    <p class="text-sm font-semibold text-[#09090B]">Tidak ada laporan ditemukan</p>
                                    <p class="text-xs text-[#71717A]">
                                        Tidak ada tiket laporan yang cocok dengan filter status atau kata kunci pencarian saat ini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reports->hasPages())
            <div class="px-5 py-3.5 border-t border-[#E4E4E7] bg-[#FAFAFA]">
                {{ $reports->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL 1: TAKE DOWN FROM REPORT -->
    <div x-show="takeDownModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-[#09090B]/60 backdrop-blur-[2px] flex items-center justify-center p-4" @click.self="takeDownModal = false">
        <div class="relative bg-white rounded-xl border border-[#E4E4E7] max-w-md w-full p-6 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg bg-red-50 text-red-700 border border-red-200 flex items-center justify-center shrink-0">
                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#09090B]">Take Down Ulasan Melanggar?</h3>
                    <p class="text-xs text-[#52525B] mt-0.5">Tempat: <strong class="text-[#09090B]" x-text="targetPlace"></strong></p>
                </div>
            </div>

            <p class="text-xs text-[#52525B] p-3 bg-[#FAFAFA] rounded-lg border border-[#E4E4E7] italic">"<span x-text="targetReviewContent"></span>"</p>

            <form :action="'/admin/reviews/' + activeReviewId + '/takedown'" method="POST" @submit="submitting = true" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#09090B] mb-1.5">Alasan Take Down &amp; Catatan Moderasi</label>
                    <textarea
                        name="reason"
                        rows="3"
                        maxlength="500"
                        placeholder="Masukkan alasan take down (contoh: terbukti melanggar pedoman komunitas)..."
                        class="w-full text-xs p-3 rounded-lg border border-[#E4E4E7] bg-[#FAFAFA] text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:bg-white focus:border-[#B84A27] focus:ring-2 focus:ring-[#B84A27]/15"
                        required
                    ></textarea>
                </div>
                <div class="flex items-center gap-2.5 pt-1">
                    <button type="button" @click="takeDownModal = false" class="flex-1 px-4 py-2 bg-[#FAFAFA] hover:bg-[#F4F4F5] text-[#09090B] border border-[#E4E4E7] text-xs font-medium rounded-lg">
                        Batal
                    </button>
                    <button type="submit" :disabled="submitting" class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 disabled:opacity-60 text-white text-xs font-medium rounded-lg">
                        <span x-show="!submitting">Ya, Take Down Ulasan</span>
                        <span x-show="submitting">Memproses...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: DISMISS REPORT -->
    <div x-show="dismissModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-[#09090B]/60 backdrop-blur-[2px] flex items-center justify-center p-4" @click.self="dismissModal = false">
        <div class="relative bg-white rounded-xl border border-[#E4E4E7] max-w-md w-full p-6 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg bg-[#F4F4F5] text-[#09090B] border border-[#E4E4E7] flex items-center justify-center shrink-0">
                    <i data-lucide="x-circle" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#09090B]">Abaikan Laporan Ini?</h3>
                    <p class="text-xs text-[#52525B] mt-0.5">Laporan akan ditandai <strong class="text-[#09090B]">Dismissed</strong> tanpa mengubah ulasan.</p>
                </div>
            </div>

            <form :action="'/admin/reports/' + activeReportId + '/dismiss'" method="POST" @submit="submitting = true" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#09090B] mb-1.5">Alasan Penolakan Laporan (Opsional)</label>
                    <input
                        type="text"
                        name="reason"
                        maxlength="500"
                        placeholder="Contoh: Ulasan tidak terbukti melanggar aturan..."
                        class="w-full text-xs p-3 rounded-lg border border-[#E4E4E7] bg-[#FAFAFA] text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:bg-white focus:border-[#B84A27] focus:ring-2 focus:ring-[#B84A27]/15"
                    >
                </div>
                <div class="flex items-center gap-2.5 pt-1">
                    <button type="button" @click="dismissModal = false" class="flex-1 px-4 py-2 bg-[#FAFAFA] hover:bg-[#F4F4F5] text-[#09090B] border border-[#E4E4E7] text-xs font-medium rounded-lg">
                        Batal
                    </button>
                    <button type="submit" :disabled="submitting" class="flex-1 px-4 py-2 bg-[#09090B] hover:bg-[#27272A] disabled:opacity-60 text-white text-xs font-medium rounded-lg">
                        <span x-show="!submitting">Ya, Abaikan Laporan</span>
                        <span x-show="submitting">Memproses...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

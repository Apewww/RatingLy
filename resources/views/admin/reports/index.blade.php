@extends('layouts.admin')

@section('title', 'Laporan Ulasan')
@section('page_title', 'Laporan Pelanggaran Ulasan')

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
    class="space-y-5"
>
    <!-- Page Sub-header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-[#E4E4E7]">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-[#09090B]">Laporan Ulasan Komunitas</h2>
            <p class="text-xs text-[#71717A] mt-0.5">
                Tinjau tiket pelanggaran dari pengguna, tandai aman (dismiss), atau sembunyikan ulasan melanggar (takedown).
            </p>
        </div>
        <div class="font-mono-tabular text-xs text-[#71717A]">
            Menampilkan <strong class="text-[#09090B]">{{ $reports->total() }}</strong> laporan
            @if($search)
                untuk "<span class="text-[#09090B]">{{ $search }}</span>"
            @endif
        </div>
    </div>

    <!-- Filter Tabs & Search Bar -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5">
            @php
                $reportTabs = [
                    'pending' => 'Pending',
                    'resolved' => 'Resolved (Takedown)',
                    'dismissed' => 'Dismissed',
                    'all' => 'Semua Laporan',
                ];
            @endphp
            @foreach($reportTabs as $key => $label)
                <a
                    href="{{ route('admin.reports.index', ['status' => $key, 'q' => $search]) }}"
                    class="inline-flex items-center h-8 px-3 rounded-md border text-xs font-medium transition-colors {{ $status === $key ? 'bg-[#18181B] text-white border-[#18181B]' : 'bg-white text-[#52525B] border-[#E4E4E7] hover:bg-[#F4F4F5] hover:text-[#09090B]' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <x-admin.search-bar
            :action="route('admin.reports.index')"
            :value="$search"
            placeholder="Cari pelapor, penulis, tempat, alasan..."
            :hidden="['status' => $status]"
            :reset-url="route('admin.reports.index', ['status' => $status])"
        />
    </div>

    <!-- Reports List / Cards (matching ratingly-web report moderation cards) -->
    @if($reports->isEmpty())
        <div class="bg-white border border-[#E4E4E7] rounded-lg">
            <x-admin.empty-state
                icon="circle-check"
                tone="verified"
                title="Tidak Ada Laporan Ditemukan"
                description="Semua tiket laporan yang sesuai dengan filter atau pencarian saat ini sudah ditangani."
            />
        </div>
    @else
        <div class="space-y-3">
            @foreach($reports as $report)
                <article class="bg-white border border-[#E4E4E7] rounded-lg p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="space-y-2.5 max-w-3xl min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-admin.badge variant="destructive">
                                <i data-lucide="triangle-alert" class="w-3 h-3"></i>
                                {{ $report->reason }}
                            </x-admin.badge>

                            @if($report->status === 'pending')
                                <x-admin.badge variant="pending">Pending</x-admin.badge>
                            @elseif($report->status === 'resolved')
                                <x-admin.badge variant="verified">Resolved</x-admin.badge>
                            @else
                                <x-admin.badge variant="neutral">Dismissed</x-admin.badge>
                            @endif

                            <span class="text-xs text-[#71717A]">
                                <strong class="text-[#09090B]">{{ $report->review->place->name ?? 'Tempat' }}</strong>
                                · Pelapor: {{ $report->reporter->name ?? 'User' }}
                                <span class="font-mono-tabular text-[11px]">({{ $report->created_at->format('d M Y, H:i') }})</span>
                            </span>
                        </div>

                        <div class="p-3 rounded-md bg-[#FAFAFA] border border-[#E4E4E7] text-xs text-[#09090B] space-y-1.5">
                            <div>
                                <strong>{{ $report->review->user->name ?? 'User' }}:</strong>
                                "{{ $report->review->content ?? '[Ulasan telah dihapus]' }}"
                            </div>
                            @if($report->review && $report->review->trashed())
                                <div>
                                    <x-admin.badge variant="destructive">
                                        <i data-lucide="eye-off" class="w-3 h-3"></i>
                                        Disembunyikan (Takedown)
                                    </x-admin.badge>
                                </div>
                            @endif
                        </div>

                        @if($report->action_taken)
                            <p class="text-xs text-[#52525B]">
                                <strong class="text-[#09090B]">Catatan Moderasi:</strong> {{ $report->action_taken }}
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @if($report->isPending())
                            <button
                                type="button"
                                @click="activeReportId = {{ $report->id }}; dismissModal = true"
                                class="inline-flex items-center justify-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] transition-colors cursor-pointer"
                            >
                                Tandai Aman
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
                                    class="inline-flex items-center justify-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] transition-colors cursor-pointer"
                                >
                                    <i data-lucide="eye-off" class="w-3.5 h-3.5"></i>
                                    Sembunyikan Ulasan
                                </button>
                            @endif
                        @elseif($report->review)
                            <a
                                href="{{ route('admin.moderation.show', $report->review) }}"
                                class="inline-flex items-center justify-center gap-1.5 h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] transition-colors"
                            >
                                Detail Ulasan
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        @if($reports->hasPages())
            <div class="bg-white border border-[#E4E4E7] rounded-lg px-4 py-3">
                {{ $reports->links() }}
            </div>
        @endif
    @endif

    <!-- MODAL 1: TAKE DOWN FROM REPORT -->
    <x-admin.modal show="takeDownModal" title="Sembunyikan Ulasan Melanggar?" subtitle="Ulasan akan di-takedown dan tiket laporan ditandai Resolved">
        <div class="space-y-3.5">
            <div class="text-xs text-[#71717A]">
                Tempat: <strong class="text-[#09090B]" x-text="targetPlace"></strong>
            </div>
            <p class="text-xs text-[#52525B] p-3 bg-[#FAFAFA] rounded-md border border-[#E4E4E7] italic">
                "<span x-text="targetReviewContent"></span>"
            </p>

            <form :action="'/admin/reviews/' + activeReviewId + '/takedown'" method="POST" @submit="submitting = true" class="space-y-3.5">
                @csrf
                <div class="space-y-1">
                    <label class="text-xs font-medium text-[#09090B]">Alasan Take Down &amp; Catatan Moderasi</label>
                    <textarea
                        name="reason"
                        rows="3"
                        maxlength="500"
                        placeholder="Masukkan alasan take down (contoh: terbukti melanggar pedoman komunitas)..."
                        class="w-full rounded-md border border-[#E4E4E7] p-2.5 text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
                        required
                    ></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-[#E4E4E7]">
                    <button type="button" @click="takeDownModal = false" class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" :disabled="submitting" class="inline-flex items-center justify-center gap-1.5 h-8 px-3.5 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA] hover:bg-[#FEE2E2] disabled:opacity-50 cursor-pointer">
                        <span x-show="!submitting">Ya, Sembunyikan</span>
                        <span x-show="submitting">Memproses...</span>
                    </button>
                </div>
            </form>
        </div>
    </x-admin.modal>

    <!-- MODAL 2: DISMISS REPORT -->
    <x-admin.modal show="dismissModal" title="Tandai Laporan Aman (Dismiss)?" subtitle="Tiket ditutup tanpa mengubah ulasan">
        <form :action="'/admin/reports/' + activeReportId + '/dismiss'" method="POST" @submit="submitting = true" class="space-y-3.5">
            @csrf
            <div class="space-y-1">
                <label class="text-xs font-medium text-[#09090B]">Alasan Penolakan Laporan (Opsional)</label>
                <input
                    type="text"
                    name="reason"
                    maxlength="500"
                    placeholder="Contoh: Ulasan tidak terbukti melanggar aturan..."
                    class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
                >
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-[#E4E4E7]">
                <button type="button" @click="dismissModal = false" class="inline-flex items-center justify-center h-8 px-3 rounded-md text-xs font-medium bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] cursor-pointer">
                    Batal
                </button>
                <button type="submit" :disabled="submitting" class="inline-flex items-center justify-center h-8 px-3.5 rounded-md text-xs font-medium bg-[#18181B] text-white hover:bg-[#27272A] disabled:opacity-50 cursor-pointer">
                    <span x-show="!submitting">Ya, Tandai Aman</span>
                    <span x-show="submitting">Memproses...</span>
                </button>
            </div>
        </form>
    </x-admin.modal>
</div>
@endsection

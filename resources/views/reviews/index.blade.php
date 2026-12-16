@extends('layouts.app')

@section('title', 'Ulasan Komunitas · ' . ($place->name ?? 'RatingLy'))

@section('content')
@php
    if (! isset($place) || ! is_object($place)) {
        $place = (object) [
            'id' => 1,
            'name' => 'Kopi Selasar Cimahi',
            'slug' => 'kopi-selasar-cimahi',
            'address' => 'Jl. Gandawijaya No. 88, Cimahi Tengah',
            'avg_rating' => 4.65,
            'total_reviews' => 3,
            'category' => (object) ['name' => 'Spot WFC'],
        ];
    }

    $scoreSummary = $summary ?? [
        'overall' => (float) ($place->avg_rating ?? 0),
        'total_weight' => (float) ($place->total_reviews ?? 0),
        'criteria' => ['taste' => 0.0, 'ambience' => 0.0, 'wifi_socket' => 0.0, 'price_value' => 0.0],
        'total_reviews' => (int) ($place->total_reviews ?? 0),
        'verified_count' => 0,
        'unverified_count' => (int) ($place->total_reviews ?? 0),
        'pending_count' => 0,
        'verified_pct' => 0,
    ];

    $criteriaBars = [
        ['label' => 'Rasa', 'icon' => 'utensils', 'value' => (float) ($scoreSummary['criteria']['taste'] ?? 0)],
        ['label' => 'Suasana', 'icon' => 'armchair', 'value' => (float) ($scoreSummary['criteria']['ambience'] ?? 0)],
        ['label' => 'Wi-Fi & Colokan', 'icon' => 'wifi', 'value' => (float) ($scoreSummary['criteria']['wifi_socket'] ?? 0)],
        ['label' => 'Nilai Harga', 'icon' => 'tag', 'value' => (float) ($scoreSummary['criteria']['price_value'] ?? 0)],
    ];

    $catalogUrl = \Illuminate\Support\Facades\Route::has('places.index') ? route('places.index') : url('/');
    $placeShowUrl = \Illuminate\Support\Facades\Route::has('places.show')
        ? route('places.show', $place->id ?? 1)
        : '#';
    $createUrl = \Illuminate\Support\Facades\Route::has('places.reviews.create')
        ? route('places.reviews.create', $place->id ?? 1)
        : '#';
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs text-[#71717A]">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-1 text-[#09090B] font-medium hover:text-[#B84A27] transition-colors">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            Beranda
        </a>
        <span>/</span>
        <a href="{{ $catalogUrl }}" class="hover:text-[#09090B] transition-colors">Katalog</a>
        @if($placeShowUrl !== '#')
            <span>/</span>
            <a href="{{ $placeShowUrl }}" class="hover:text-[#09090B] transition-colors truncate max-w-[160px] sm:max-w-xs">{{ $place->name }}</a>
        @endif
        <span>/</span>
        <span class="text-[#09090B] font-medium">Ulasan</span>
    </nav>

    <!-- Place Summary & 4-Criteria Weighted Breakdown -->
    <section class="bg-white border border-[#E4E4E7] rounded-xl p-5 sm:p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-2 min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">
                        SKOR AGREGAT TERBOBOT
                    </span>
                    @if(isset($place->category->name))
                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[11px] font-medium bg-[#F4F4F5] text-[#52525B] border border-[#E4E4E7]">
                            {{ $place->category->name }}
                        </span>
                    @endif
                </div>

                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#09090B] truncate">
                    {{ $place->name }}
                </h1>

                <div class="flex flex-wrap items-center gap-2.5 text-xs text-[#52525B]">
                    <span class="inline-flex items-center gap-1.5 font-mono-tabular font-semibold text-[#09090B]">
                        <i data-lucide="star" class="w-3.5 h-3.5 text-[#D97706] fill-[#D97706]"></i>
                        {{ number_format((float) $scoreSummary['overall'], 2) }}
                        <span class="font-normal text-[#71717A]">/ 5.00</span>
                    </span>
                    <span class="text-[#D4D4D8]">&middot;</span>
                    <span class="font-mono-tabular">{{ (int) $scoreSummary['total_reviews'] }} ulasan aktif</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-[#ECFDF5] border border-[#A7F3D0] text-[#047857] font-mono-tabular text-[11px] font-medium">
                        <i data-lucide="shield-check" class="w-3 h-3"></i>
                        {{ (int) $scoreSummary['verified_pct'] }}% Verified (1.5&times;)
                    </span>
                    @if((int) ($scoreSummary['pending_count'] ?? 0) > 0)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-[#FFFBEB] border border-[#FDE68A] text-[#B45309] font-mono-tabular text-[11px]">
                            {{ (int) $scoreSummary['pending_count'] }} pending
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @if($placeShowUrl !== '#')
                    <a href="{{ $placeShowUrl }}"
                       class="h-9 px-3.5 rounded-md bg-white text-[#09090B] border border-[#E4E4E7] hover:bg-[#F4F4F5] hover:border-[#D4D4D8] text-xs font-medium inline-flex items-center gap-1.5 transition-colors">
                        Detail Tempat
                    </a>
                @endif

                <a href="{{ $createUrl }}"
                   class="h-9 px-4 rounded-md bg-[#B84A27] hover:bg-[#9A3B1D] text-white border border-[#B84A27] text-xs font-medium inline-flex items-center gap-1.5 transition-colors">
                    <i data-lucide="pen-line" class="w-3.5 h-3.5"></i>
                    <span>Tulis Ulasan</span>
                </a>
            </div>
        </div>

        <!-- Weighted 4-Criteria Meters -->
        <div class="pt-4 border-t border-[#F4F4F5] grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5">
            @foreach($criteriaBars as $bar)
                @php $pct = min(100, max(0, ($bar['value'] / 5) * 100)); @endphp
                <div class="flex items-center gap-2.5 text-xs">
                    <div class="flex items-center gap-1.5 w-32 shrink-0 text-[#52525B]">
                        <i data-lucide="{{ $bar['icon'] }}" class="w-3.5 h-3.5 text-[#71717A] shrink-0"></i>
                        <span class="truncate">{{ $bar['label'] }}</span>
                    </div>
                    <div class="flex-1 h-1.5 bg-[#F4F4F5] rounded-full overflow-hidden">
                        <div class="h-full bg-[#18181B] rounded-full transition-all duration-300" style="width: {{ $pct }}%"></div>
                    </div>
                    <span class="font-mono-tabular font-medium text-[#09090B] w-7 text-right shrink-0">
                        {{ $bar['value'] > 0 ? number_format($bar['value'], 1) : '—' }}
                    </span>
                </div>
            @endforeach
        </div>
    </section>

    <x-review-list
        :reviews="$reviews ?? null"
        :place="$place"
        :active-status="$activeStatus ?? 'all'"
        :active-sort="$activeSort ?? 'latest'"
    />
</div>
@endsection

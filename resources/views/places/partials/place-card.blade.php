@php
    $criteriaBreakdown = [
        [
            'label' => 'Rasa',
            'score' => (float) ($place->avg_taste_score ?? $place->taste_score ?? 0),
        ],
        [
            'label' => 'Suasana',
            'score' => (float) ($place->avg_ambience_score ?? $place->ambience_score ?? 0),
        ],
        [
            'label' => 'Wi-Fi & Stopkontak',
            'score' => (float) ($place->avg_wifi_socket_score ?? $place->wifi_socket_score ?? 0),
        ],
        [
            'label' => 'Nilai Harga',
            'score' => (float) ($place->avg_price_value_score ?? $place->price_value_score ?? 0),
        ],
    ];

    $aggregateScore = number_format((float) ($place->avg_total_score ?? 0), 2);
@endphp

<article class="group flex flex-col justify-between rounded-2xl border border-[#263149] bg-[#101624] overflow-hidden hover:border-[#438BFF]/70 transition">
    <div>
        {{-- Cover Foto & Badge Skor Agregat --}}
        <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#080B12]">
            @if(!empty($place->cover_image))
                <img
                    src="{{ asset('storage/' . ltrim($place->cover_image, '/')) }}"
                    alt="{{ $place->name }}"
                    class="h-full w-full object-cover group-hover:scale-[1.02] transition duration-300"
                >
            @else
                <div class="flex h-full w-full items-center justify-center text-xs text-slate-500">
                    Tidak ada foto cover
                </div>
            @endif

            <div class="absolute top-3 left-3">
                <span class="inline-flex items-center rounded-lg border border-[#263149] bg-[#080B12]/90 px-2.5 py-1 text-xs font-medium text-slate-200">
                    {{ $place->category->name ?? 'Umum' }}
                </span>
            </div>

            <div class="absolute top-3 right-3">
                <span class="inline-flex items-center gap-1 rounded-lg bg-gradient-to-r from-[#438BFF] to-[#7957FF] px-2.5 py-1 text-xs font-bold text-white shadow">
                    ★ {{ $aggregateScore }}
                </span>
            </div>
        </div>

        {{-- Informasi Utama Tempat --}}
        <div class="p-4 space-y-3">
            <div>
                <h3 class="text-base font-bold text-white line-clamp-1 group-hover:text-[#438BFF] transition">
                    {{ $place->name }}
                </h3>
                <p class="mt-1 text-xs text-slate-400 line-clamp-2">
                    {{ $place->address }}
                </p>
            </div>

            <div class="flex items-center justify-between text-xs border-t border-b border-[#263149]/80 py-2">
                <span class="text-slate-400">Rentang Harga</span>
                <span class="font-semibold text-slate-100">{{ $place->price_range ?? '-' }}</span>
            </div>

            {{-- Breakdown Rating 4 Kriteria (Progress Bar Horizontal) --}}
            <div class="space-y-2.5 pt-1">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    Breakdown 4 Kriteria
                </p>

                @foreach($criteriaBreakdown as $item)
                    @php
                        $clampedScore = max(0, min(5, $item['score']));
                        $percentage = ($clampedScore / 5) * 100;
                    @endphp
                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-300">{{ $item['label'] }}</span>
                            <span class="font-medium text-slate-200">{{ number_format($clampedScore, 1) }}/5.0</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-[#080B12] border border-[#263149]/60">
                            <div
                                class="h-full rounded-full bg-gradient-to-r from-[#438BFF] to-[#7957FF] transition-all duration-300"
                                style="width: {{ $percentage }}%"
                            ></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Footer Kartu --}}
    <div class="px-4 pb-4 pt-1">
        <a
            href="{{ route('places.show', $place->id) }}"
            class="block w-full rounded-xl border border-[#263149] bg-[#080B12] py-2 text-center text-xs font-semibold text-slate-200 hover:border-[#438BFF] hover:text-white transition"
        >
            Lihat Detail Tempat
        </a>
    </div>
</article>
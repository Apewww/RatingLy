@php
    $aggregateScore = (float) ($place->avg_rating ?: $place->avg_total_score ?: 0);
    $verifiedPct = (int) ($place->verified_pct ?? 0);
    $totalReviews = (int) ($place->total_reviews ?? 0);
    $isBookmarked = isset($bookmarkedIds) && in_array($place->id, $bookmarkedIds);

    $criteriaCompact = [
        ['label' => 'Rasa', 'value' => (float) ($place->avg_taste_score ?? 0)],
        ['label' => 'Suasana', 'value' => (float) ($place->avg_ambience_score ?? 0)],
        ['label' => 'Wi-Fi', 'value' => (float) ($place->avg_wifi_socket_score ?? 0)],
        ['label' => 'Harga', 'value' => (float) ($place->avg_price_value_score ?? 0)],
    ];

    $coverUrl = null;
    if (! empty($place->cover_image)) {
        $coverUrl = str_starts_with($place->cover_image, 'http')
            ? $place->cover_image
            : asset('storage/' . ltrim($place->cover_image, '/'));
    }
@endphp

<!-- 1:1 ratingly-web renderPlaceCard -->
<article class="group bg-white border border-[#E4E4E7] hover:border-[#D4D4D8] rounded-lg overflow-hidden transition-colors flex flex-col">
    <!-- Image Header -->
    <div class="relative h-44 bg-[#F4F4F5] overflow-hidden">
        <a href="{{ route('places.show', $place->id) }}" class="block w-full h-full">
            @if($coverUrl)
                <img
                    src="{{ $coverUrl }}"
                    alt="{{ $place->name }}"
                    class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300"
                >
            @else
                <div class="w-full h-full bg-[#F4F4F5] flex flex-col items-center justify-center text-[#71717A]">
                    <i data-lucide="coffee" class="w-6 h-6 mb-1"></i>
                    <span class="text-[11px] font-mono-tabular uppercase">Foto Tempat</span>
                </div>
            @endif
        </a>

        <!-- Top-Left Verified Pill -->
        @if($verifiedPct > 0)
            <div class="absolute top-2.5 left-2.5">
                <x-admin.badge variant="verified" class="bg-[#ECFDF5]/95">
                    <i data-lucide="shield-check" class="w-3 h-3"></i>
                    {{ $verifiedPct }}% Verified
                </x-admin.badge>
            </div>
        @endif

        <!-- Top-Right Bookmark Button -->
        @auth
            <form method="POST" action="{{ route('places.bookmark', $place->id) }}" class="absolute top-2.5 right-2.5">
                @csrf
                <button
                    type="submit"
                    aria-label="{{ $isBookmarked ? 'Hapus dari tersimpan' : 'Simpan tempat' }}"
                    class="w-8 h-8 rounded-md border flex items-center justify-center transition-colors cursor-pointer {{ $isBookmarked ? 'bg-[#18181B] text-white border-[#18181B]' : 'bg-white/95 text-[#52525B] border-[#E4E4E7] hover:text-[#09090B]' }}"
                >
                    <i data-lucide="bookmark" class="w-3.5 h-3.5 {{ $isBookmarked ? 'fill-white' : '' }}"></i>
                </button>
            </form>
        @else
            <a
                href="{{ route('login') }}"
                aria-label="Masuk untuk menyimpan tempat"
                class="absolute top-2.5 right-2.5 w-8 h-8 rounded-md border bg-white/95 text-[#52525B] border-[#E4E4E7] hover:text-[#09090B] flex items-center justify-center transition-colors"
            >
                <i data-lucide="bookmark" class="w-3.5 h-3.5"></i>
            </a>
        @endauth

        <!-- Bottom-Right Aggregate Score Pill -->
        <div class="absolute bottom-2.5 right-2.5 px-2 py-1 rounded-md bg-white/95 border border-[#E4E4E7] inline-flex items-center gap-1 font-mono-tabular text-xs font-semibold text-[#09090B]">
            <i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706]"></i>
            <span>{{ $aggregateScore > 0 ? number_format($aggregateScore, 2) : '—' }}</span>
        </div>
    </div>

    <!-- Card Body -->
    <div class="p-4 flex-1 flex flex-col justify-between gap-3.5">
        <div class="space-y-1.5">
            <div class="flex items-center justify-between gap-2 text-[11px] text-[#71717A]">
                <span class="inline-flex items-center gap-1 truncate">
                    <i data-lucide="map-pin" class="w-3 h-3 shrink-0"></i>
                    {{ $place->city ?? 'Bandung' }}
                </span>
                <span class="font-mono-tabular shrink-0">{{ $place->price_range ?? '—' }}</span>
            </div>

            <a href="{{ route('places.show', $place->id) }}" class="block">
                <h3 class="text-sm font-semibold text-[#09090B] group-hover:text-[#B84A27] transition-colors line-clamp-1">
                    {{ $place->name }}
                </h3>
            </a>

            <div class="flex flex-wrap items-center gap-1.5 pt-0.5">
                <x-admin.badge variant="neutral">{{ $place->category->name ?? 'Kuliner' }}</x-admin.badge>
                <span class="font-mono-tabular text-[10px] text-[#71717A]">
                    {{ $totalReviews }} ulasan
                </span>
            </div>
        </div>

        <!-- Compact 4-Criteria Progress Strip (2x2) -->
        <div class="pt-3 border-t border-[#F4F4F5] grid grid-cols-2 gap-x-3 gap-y-1.5">
            @foreach($criteriaCompact as $c)
                @php
                    $pct = min(100, max(0, ($c['value'] / 5) * 100));
                @endphp
                <div class="flex items-center gap-1.5 text-[11px]">
                    <span class="w-12 truncate text-[#52525B] shrink-0">{{ $c['label'] }}</span>
                    <div class="flex-1 h-1.5 bg-[#F4F4F5] rounded-full overflow-hidden">
                        <div class="h-full bg-[#18181B] rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                    <span class="font-mono-tabular font-medium text-[#09090B] w-6 text-right shrink-0">
                        {{ $c['value'] > 0 ? number_format($c['value'], 1) : '—' }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</article>

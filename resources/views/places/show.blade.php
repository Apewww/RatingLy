<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @php
        $placeName = (string) ($place->name ?? 'Detail Tempat');
        $placeArea = (string) ($place->area ?? ($place->city ?? 'Bandung'));
        $placeAddress = (string) ($place->address ?? '-');
        $placeDescription = (string) ($place->description ?? 'Belum ada deskripsi rinci untuk tempat ini.');
        $placePriceLabel = (string) ($place->price_label ?? ($place->price_range ?? 'Rp 25k - 50k'));
        $placeHours = (string) ($place->operational_hours ?? '08.00 - 22.00 WIB');
        $placePhone = (string) ($place->phone ?? '-');

        $catObj = $place->category ?? null;
        $placeCategory = is_object($catObj)
            ? (string) ($catObj->name ?? 'Umum')
            : (is_string($place->category_name ?? null) && $place->category_name !== ''
                ? (string) $place->category_name
                : 'Umum');

        $reviewsCollection = collect($reviews ?? []);
        $totalReviewCount = isset($totalReviewCount) ? (int) $totalReviewCount : $reviewsCollection->count();
        $verifiedReviewCount = isset($verifiedReviewCount)
            ? (int) $verifiedReviewCount
            : $reviewsCollection->where('status', 'verified')->count();

        $verifiedPercentage = isset($verifiedPercentage)
            ? (int) $verifiedPercentage
            : ($totalReviewCount > 0
                ? (int) round(($verifiedReviewCount / $totalReviewCount) * 100)
                : (int) round((float) ($place->verified_pct ?? 0)));

        $avgTasteScore = isset($avgTasteScore)
            ? (float) $avgTasteScore
            : (float) ($reviewsCollection->avg('taste_score') ?? ($place->taste_score ?? 0));

        $avgAmbienceScore = isset($avgAmbienceScore)
            ? (float) $avgAmbienceScore
            : (float) ($reviewsCollection->avg('ambience_score') ?? ($place->ambience_score ?? 0));

        $avgWifiScore = isset($avgWifiScore)
            ? (float) $avgWifiScore
            : (float) ($reviewsCollection->avg('wifi_socket_score') ?? ($place->wifi_score ?? 0));

        $avgValueScore = isset($avgValueScore)
            ? (float) $avgValueScore
            : (float) ($reviewsCollection->avg('price_value_score') ?? ($place->value_score ?? 0));

        $overallScore = (float) ($place->overall_score ?? $place->avg_total_score ?? $place->avg_rating ?? 0);
        $isBookmarked = (bool) ($isBookmarked ?? false);

        $facilitiesList = is_array($place->facilities ?? null) ? $place->facilities : [];

        $rawImg = trim((string) ($place->image_url ?? $place->cover_image ?? ''));
        $imageSrc = null;
        if ($rawImg !== '') {
            if (\Illuminate\Support\Str::startsWith($rawImg, ['http://', 'https://', '/'])) {
                $imageSrc = $rawImg;
            } elseif (file_exists(public_path($rawImg))) {
                $imageSrc = asset($rawImg);
            } elseif (file_exists(public_path('storage/' . ltrim($rawImg, '/')))) {
                $imageSrc = asset('storage/' . ltrim($rawImg, '/'));
            } else {
                $imageSrc = asset($rawImg);
            }
        }

        $criteriaRows = [
            ['label' => 'Rasa (Taste)', 'score' => $avgTasteScore, 'icon' => 'utensils'],
            ['label' => 'Suasana (Ambience)', 'score' => $avgAmbienceScore, 'icon' => 'armchair'],
            ['label' => 'Wi-Fi & Colokan', 'score' => $avgWifiScore, 'icon' => 'wifi'],
            ['label' => 'Harga / Nilai (Value)', 'score' => $avgValueScore, 'icon' => 'tag'],
        ];
    @endphp
    <title>{{ $placeName }} — RatingLy</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .font-mono-tabular {
            font-variant-numeric: tabular-nums;
        }
    </style>
</head>
<body class="bg-[#FAFAFA] text-[#09090B] antialiased min-h-screen flex flex-col">
    {{-- Navbar Terang Editorial --}}
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-[#E4E4E7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="inline-flex items-center">
                    <x-ratingly-logo size="md" />
                </a>

                <nav class="hidden md:flex items-center gap-1.5 text-xs">
                    <a
                        href="{{ route('home') }}"
                        class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('home') ? 'bg-[#F4F4F5] text-[#09090B] font-semibold' : 'text-[#52525B] hover:text-[#09090B] hover:bg-[#FAFAFA]' }}"
                    >
                        Beranda
                    </a>
                    <a
                        href="{{ route('places.index') }}"
                        class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('places.*') ? 'bg-[#F4F4F5] text-[#09090B] font-semibold' : 'text-[#52525B] hover:text-[#09090B] hover:bg-[#FAFAFA]' }}"
                    >
                        Katalog
                    </a>
                    @if(Route::has('bookmarks.index'))
                        <a
                            href="{{ route('bookmarks.index') }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('bookmarks.*') ? 'bg-[#F4F4F5] text-[#09090B] font-semibold' : 'text-[#52525B] hover:text-[#09090B] hover:bg-[#FAFAFA]' }}"
                        >
                            <span>Tersimpan</span>
                            <span class="px-1.5 py-0.5 rounded bg-[#F4F4F5] text-[#52525B] font-mono-tabular text-[10px] font-medium">2</span>
                        </a>
                    @endif
                </nav>
            </div>

            <div class="flex items-center gap-3 text-xs">
                <div id="role-switcher" role="group" aria-label="Pilih mode peran" class="inline-flex items-center p-0.5 rounded-lg bg-[#F4F4F5] border border-[#E4E4E7]">
                    @foreach(['guest' => 'Guest', 'member' => 'Member', 'admin' => 'Admin'] as $roleKey => $roleText)
                        <button
                            type="button"
                            data-role-option="{{ $roleKey }}"
                            class="role-switch-btn h-7 px-2.5 rounded-md text-xs transition-all cursor-pointer {{ $roleKey === 'member' ? 'bg-white text-[#09090B] font-semibold border border-[#E4E4E7]/80 shadow-2xs' : 'text-[#71717A] hover:text-[#09090B] font-medium border border-transparent' }}"
                        >
                            {{ $roleText }}
                        </button>
                    @endforeach
                </div>

                <div id="nav-guest-actions" class="hidden items-center gap-3">
                    <a
                        href="{{ Route::has('login') ? route('login') : '#masuk' }}"
                        class="text-xs font-medium text-[#52525B] hover:text-[#09090B] transition-colors"
                    >
                        Masuk
                    </a>
                    <a
                        href="{{ Route::has('register') ? route('register') : '#daftar' }}"
                        class="h-8 px-3.5 rounded-lg bg-[#18181B] text-white hover:bg-[#27272A] text-xs font-semibold inline-flex items-center transition-colors"
                    >
                        Daftar
                    </a>
                </div>

                <div id="nav-member-menu" class="relative inline-flex items-center">
                    <button
                        type="button"
                        id="nav-profile-trigger"
                        aria-expanded="false"
                        aria-haspopup="menu"
                        class="inline-flex items-center gap-2 h-8 pl-1.5 pr-2.5 rounded-lg bg-white hover:bg-[#FAFAFA] border border-[#E4E4E7] text-xs text-[#09090B] transition-colors cursor-pointer"
                    >
                        <span id="nav-user-avatar" class="w-5 h-5 rounded-full bg-[#18181B] text-white font-mono-tabular text-[10px] font-semibold inline-flex items-center justify-center">
                            {{ auth()->check() ? strtoupper(mb_substr(auth()->user()->name, 0, 1)) : 'R' }}
                        </span>
                        <span id="nav-user-label" class="font-medium text-[#09090B]">
                            {{ auth()->check() ? auth()->user()->name : 'Rafly A.' }}
                        </span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-[#71717A]"></i>
                    </button>

                    <div
                        id="nav-profile-dropdown"
                        role="menu"
                        class="hidden absolute right-0 top-full mt-2 w-56 rounded-xl bg-white border border-[#E4E4E7] shadow-lg py-1.5 z-40 text-left"
                    >
                        <div class="px-3.5 py-2 border-b border-[#F4F4F5]">
                            <div id="nav-dropdown-name" class="text-xs font-semibold text-[#09090B]">
                                {{ auth()->check() ? auth()->user()->name : 'Rafly A.' }}
                            </div>
                            <div id="nav-dropdown-email" class="text-[11px] text-[#71717A] truncate mt-0.5">
                                {{ auth()->check() ? auth()->user()->email : 'rafly@ratingly.id' }}
                            </div>
                        </div>

                        <div class="py-1 border-b border-[#F4F4F5]">
                            <a
                                href="{{ Route::has('reviews.index') ? route('reviews.index') : (Route::has('reviews.create') ? route('reviews.create') : '#ulasan-saya') }}"
                                role="menuitem"
                                class="flex items-center gap-2.5 px-3.5 py-2 text-xs text-[#09090B] hover:bg-[#FAFAFA] transition-colors"
                            >
                                <i data-lucide="message-square-text" class="w-3.5 h-3.5 text-[#52525B] shrink-0"></i>
                                <span>Ulasan Saya</span>
                            </a>

                            <a
                                href="{{ Route::has('bookmarks.index') ? route('bookmarks.index') : '#tersimpan' }}"
                                role="menuitem"
                                class="flex items-center gap-2.5 px-3.5 py-2 text-xs text-[#09090B] hover:bg-[#FAFAFA] transition-colors"
                            >
                                <i data-lucide="bookmark" class="w-3.5 h-3.5 text-[#52525B] shrink-0"></i>
                                <span>Tersimpan (2)</span>
                            </a>

                            <a
                                id="nav-admin-moderation-link"
                                href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#moderasi' }}"
                                role="menuitem"
                                class="hidden items-center gap-2.5 px-3.5 py-2 text-xs text-[#09090B] hover:bg-[#FAFAFA] transition-colors"
                            >
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#52525B] shrink-0"></i>
                                <span>Dashboard Moderasi</span>
                            </a>
                        </div>

                        <div class="pt-1">
                            @if(Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        role="menuitem"
                                        class="w-full flex items-center gap-2.5 px-3.5 py-2 text-xs font-medium text-[#DC2626] hover:bg-[#FEF2F2] transition-colors cursor-pointer text-left"
                                    >
                                        <i data-lucide="log-out" class="w-3.5 h-3.5 text-[#DC2626] shrink-0"></i>
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            @else
                                <button
                                    type="button"
                                    id="nav-simulated-logout"
                                    role="menuitem"
                                    class="w-full flex items-center gap-2.5 px-3.5 py-2 text-xs font-medium text-[#DC2626] hover:bg-[#FEF2F2] transition-colors cursor-pointer text-left"
                                >
                                    <i data-lucide="log-out" class="w-3.5 h-3.5 text-[#DC2626] shrink-0"></i>
                                    <span>Keluar</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full space-y-6">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-xs text-[#71717A]">
            <a href="{{ route('places.index') }}" class="inline-flex items-center gap-1 hover:text-[#09090B] transition-colors">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Katalog</span>
            </a>
            <span>/</span>
            <span class="text-[#09090B] font-medium truncate">{{ $placeName }}</span>
        </div>

        {{-- Header Detail Tempat --}}
        <section class="bg-white border border-[#E4E4E7] rounded-xl overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-5 relative min-h-64 bg-[#F4F4F5] overflow-hidden">
                    @if($imageSrc)
                        <img
                            src="{{ $imageSrc }}"
                            alt="{{ $placeName }}"
                            onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                            class="w-full h-full object-cover object-center"
                        />
                        <div class="hidden w-full h-full flex items-center justify-center text-[11px] font-mono-tabular uppercase text-[#71717A]">
                            FOTO TEMPAT
                        </div>
                    @else
                        <div class="w-full h-full flex items-center justify-center text-[11px] font-mono-tabular uppercase text-[#71717A]">
                            FOTO TEMPAT
                        </div>
                    @endif

                    @if($verifiedPercentage > 0)
                        <div class="absolute top-3 left-3">
                            <span class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-[11px] font-medium bg-[#ECFDF5] text-[#047857] border border-[#A7F3D0]">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#047857]"></i>
                                <span>{{ $verifiedPercentage }}% Verified</span>
                            </span>
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between gap-6">
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-1 rounded-md bg-[#F4F4F5] border border-[#E4E4E7] text-xs font-medium text-[#52525B]">
                                    {{ $placeCategory }}
                                </span>
                                <span class="inline-flex items-center gap-1 text-xs text-[#71717A]">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                                    <span>{{ $placeArea }}</span>
                                </span>
                            </div>

                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#FAFAFA] border border-[#E4E4E7] font-mono-tabular text-sm font-bold text-[#09090B]">
                                <span class="text-[#D97706]">&#9733;</span>
                                <span>{{ $overallScore > 0 ? number_format($overallScore, 2) : '—' }}</span>
                                <span class="text-[11px] font-normal text-[#71717A]">({{ $totalReviewCount }} ulasan)</span>
                            </div>
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#09090B]">
                            {{ $placeName }}
                        </h1>

                        <p class="text-xs text-[#52525B] leading-relaxed">
                            {{ $placeDescription }}
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 text-xs">
                            <div class="p-3 rounded-lg bg-[#FAFAFA] border border-[#E4E4E7]">
                                <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Rentang Harga</div>
                                <div class="font-mono-tabular font-semibold text-[#09090B] mt-1">{{ $placePriceLabel }}</div>
                            </div>
                            <div class="p-3 rounded-lg bg-[#FAFAFA] border border-[#E4E4E7]">
                                <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Jam Operasional</div>
                                <div class="font-medium text-[#09090B] mt-1">{{ $placeHours }}</div>
                            </div>
                            <div class="p-3 rounded-lg bg-[#FAFAFA] border border-[#E4E4E7]">
                                <div class="font-mono-tabular text-[10px] uppercase tracking-wider text-[#71717A]">Ulasan Terverifikasi</div>
                                <div class="font-mono-tabular font-semibold text-[#047857] mt-1">
                                    {{ $verifiedPercentage }}% ({{ $verifiedReviewCount }}/{{ $totalReviewCount }})
                                </div>
                            </div>
                        </div>

                        <div class="text-xs text-[#52525B] pt-1 flex items-start gap-1.5">
                            <i data-lucide="navigation" class="w-3.5 h-3.5 text-[#71717A] mt-0.5 shrink-0"></i>
                            <span>{{ $placeAddress }}</span>
                        </div>

                        @if(count($facilitiesList) > 0)
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                @foreach($facilitiesList as $fac)
                                    <span class="px-2.5 py-1 rounded-md bg-white border border-[#E4E4E7] text-[11px] text-[#52525B]">
                                        {{ $fac }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 pt-4 border-t border-[#E4E4E7]">
                        @if(Route::has('reviews.create'))
                            <a
                                href="{{ route('reviews.create', ['place_id' => $place->id]) }}"
                                class="h-9 px-4 rounded-lg bg-[#18181B] text-white hover:bg-[#27272A] text-xs font-semibold inline-flex items-center gap-1.5 transition-colors"
                            >
                                <i data-lucide="square-pen" class="w-3.5 h-3.5"></i>
                                <span>Tulis Ulasan</span>
                            </a>
                        @endif

                        @if(Route::has('bookmarks.toggle'))
                            <form method="POST" action="{{ route('bookmarks.toggle', $place->id) }}" class="inline">
                                @csrf
                                <button
                                    type="submit"
                                    class="h-9 px-3.5 rounded-lg bg-white border border-[#E4E4E7] hover:bg-[#F4F4F5] text-xs font-medium text-[#09090B] inline-flex items-center gap-1.5 transition-colors cursor-pointer"
                                >
                                    <i data-lucide="bookmark" class="w-3.5 h-3.5 {{ $isBookmarked ? 'text-[#B84A27]' : 'text-[#52525B]' }}"></i>
                                    <span>{{ $isBookmarked ? 'Tersimpan' : 'Simpan Tempat' }}</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- Rincian 4 Kriteria & Daftar Ulasan --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <aside class="lg:col-span-4 bg-white border border-[#E4E4E7] rounded-xl p-5 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[#E4E4E7]">
                    <span class="text-xs font-semibold text-[#09090B]">Rincian 4 Kriteria</span>
                    <span class="font-mono-tabular text-[11px] text-[#71717A]">Skala 0.0 - 5.0</span>
                </div>

                <div class="space-y-3.5">
                    @foreach($criteriaRows as $row)
                        @php
                            $val = (float) ($row['score'] ?? 0);
                            $pct = min(100, max(0, ($val / 5) * 100));
                        @endphp
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="inline-flex items-center gap-1.5 text-[#52525B]">
                                    <i data-lucide="{{ $row['icon'] }}" class="w-3.5 h-3.5 text-[#71717A]"></i>
                                    <span>{{ $row['label'] }}</span>
                                </span>
                                <span class="font-mono-tabular font-semibold text-[#09090B]">
                                    {{ $val > 0 ? number_format($val, 1) : '—' }}
                                </span>
                            </div>
                            <div class="h-1.5 bg-[#F4F4F5] rounded-full overflow-hidden">
                                <div class="h-full bg-[#18181B] rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </aside>

            <section class="lg:col-span-8 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-[#09090B]">
                        Ulasan Pengunjung ({{ $totalReviewCount }})
                    </h2>
                </div>

                @if($reviewsCollection->count() === 0)
                    <div class="bg-white border border-[#E4E4E7] rounded-xl p-8 text-center space-y-2">
                        <div class="text-sm font-semibold text-[#09090B]">Belum ada ulasan untuk tempat ini</div>
                        <p class="text-xs text-[#52525B]">Jadilah yang pertama membagikan pengalaman dan skor 4 kriteria.</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($reviewsCollection as $rev)
                            @php
                                $revStatus = (string) ($rev->status ?? 'unverified');
                                $revAuthor = (string) ($rev->reviewer_name ?? 'Pengguna');
                                $revRating = (float) ($rev->overall_rating ?? 0);
                                $revContent = (string) ($rev->content ?? '');
                            @endphp
                            <article class="bg-white border border-[#E4E4E7] rounded-xl p-5 space-y-2.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-full bg-[#18181B] text-white font-mono-tabular text-[10px] font-semibold inline-flex items-center justify-center">
                                            {{ strtoupper(mb_substr($revAuthor, 0, 1)) }}
                                        </span>
                                        <span class="text-xs font-semibold text-[#09090B]">{{ $revAuthor }}</span>
                                        @if($revStatus === 'verified')
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#ECFDF5] border border-[#A7F3D0] text-[10px] font-medium text-[#047857]">
                                                <i data-lucide="shield-check" class="w-3 h-3"></i>
                                                <span>Verified</span>
                                            </span>
                                        @elseif($revStatus === 'pending')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-[#FFFBEB] border border-[#FDE68A] text-[10px] font-medium text-[#B45309]">
                                                Pending Verifikasi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-[#F4F4F5] text-[10px] font-medium text-[#52525B]">
                                                Unverified
                                            </span>
                                        @endif
                                    </div>

                                    <div class="font-mono-tabular text-xs font-semibold text-[#09090B]">
                                        <span class="text-[#D97706]">&#9733;</span> {{ number_format($revRating, 1) }}
                                    </div>
                                </div>

                                <p class="text-xs text-[#52525B] leading-relaxed">
                                    {{ $revContent }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-[#E4E4E7] mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-[#71717A]">
            <div>&copy; {{ date('Y') }} RatingLy &middot; Direktori Kuliner &amp; Spot WFC Independen</div>
            <div class="font-mono-tabular">Bandung &middot; Cimahi &middot; Indonesia</div>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const roleButtons = document.querySelectorAll('.role-switch-btn');
        const guestActions = document.getElementById('nav-guest-actions');
        const memberMenu = document.getElementById('nav-member-menu');
        const profileTrigger = document.getElementById('nav-profile-trigger');
        const profileDropdown = document.getElementById('nav-profile-dropdown');
        const userAvatar = document.getElementById('nav-user-avatar');
        const userLabel = document.getElementById('nav-user-label');
        const dropdownName = document.getElementById('nav-dropdown-name');
        const dropdownEmail = document.getElementById('nav-dropdown-email');
        const adminModerationLink = document.getElementById('nav-admin-moderation-link');
        const simulatedLogoutBtn = document.getElementById('nav-simulated-logout');

        const roleProfiles = {
            guest: { initial: 'G', label: 'Guest', name: 'Guest', email: 'guest@ratingly.id' },
            member: {
                initial: '{{ auth()->check() ? strtoupper(mb_substr(auth()->user()->name, 0, 1)) : 'R' }}',
                label: '{{ auth()->check() ? auth()->user()->name : 'Rafly A.' }}',
                name: '{{ auth()->check() ? auth()->user()->name : 'Rafly A.' }}',
                email: '{{ auth()->check() ? auth()->user()->email : 'rafly@ratingly.id' }}',
            },
            admin: { initial: 'A', label: 'Admin', name: 'Admin RatingLy', email: 'admin@ratingly.id' },
        };

        function closeProfileDropdown() {
            if (!profileDropdown || !profileTrigger) return;
            profileDropdown.classList.add('hidden');
            profileTrigger.setAttribute('aria-expanded', 'false');
        }

        function applyRoleState(role) {
            const validRole = ['guest', 'member', 'admin'].includes(role) ? role : 'member';

            roleButtons.forEach((btn) => {
                const isActive = btn.getAttribute('data-role-option') === validRole;
                btn.className = isActive
                    ? 'role-switch-btn h-7 px-2.5 rounded-md text-xs font-semibold bg-white text-[#09090B] border border-[#E4E4E7]/80 shadow-2xs transition-all cursor-pointer'
                    : 'role-switch-btn h-7 px-2.5 rounded-md text-xs font-medium text-[#71717A] hover:text-[#09090B] border border-transparent transition-all cursor-pointer';
            });

            if (validRole === 'guest') {
                guestActions?.classList.remove('hidden');
                guestActions?.classList.add('inline-flex');
                memberMenu?.classList.add('hidden');
                memberMenu?.classList.remove('inline-flex');
                closeProfileDropdown();
            } else {
                guestActions?.classList.add('hidden');
                guestActions?.classList.remove('inline-flex');
                memberMenu?.classList.remove('hidden');
                memberMenu?.classList.add('inline-flex');
            }

            const profile = roleProfiles[validRole];
            if (userAvatar && profile) userAvatar.textContent = profile.initial;
            if (userLabel && profile) userLabel.textContent = profile.label;
            if (dropdownName && profile) dropdownName.textContent = profile.name;
            if (dropdownEmail && profile) dropdownEmail.textContent = profile.email;

            if (adminModerationLink) {
                if (validRole === 'admin') {
                    adminModerationLink.classList.remove('hidden');
                    adminModerationLink.classList.add('flex');
                } else {
                    adminModerationLink.classList.add('hidden');
                    adminModerationLink.classList.remove('flex');
                }
            }

            try {
                localStorage.setItem('ratingly_role', validRole);
            } catch (e) {}

            if (typeof window.refreshIcons === 'function') {
                window.refreshIcons(document);
            }
        }

        profileTrigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            if (!profileDropdown) return;
            const isHidden = profileDropdown.classList.contains('hidden');
            if (isHidden) {
                profileDropdown.classList.remove('hidden');
                profileTrigger.setAttribute('aria-expanded', 'true');
                if (typeof window.refreshIcons === 'function') {
                    window.refreshIcons(profileDropdown);
                }
            } else {
                closeProfileDropdown();
            }
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('#nav-member-menu')) {
                closeProfileDropdown();
            }
        });

        simulatedLogoutBtn?.addEventListener('click', () => applyRoleState('guest'));

        roleButtons.forEach((btn) => {
            btn.addEventListener('click', () => applyRoleState(btn.getAttribute('data-role-option')));
        });

        let savedRole = 'member';
        try {
            savedRole = localStorage.getItem('ratingly_role') || 'member';
        } catch (e) {}
        applyRoleState(savedRole);
    });
    </script>
</body>
</html>

<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MultiCriteriaScore;
use App\Models\Place;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RestaurantCatalogSeeder extends Seeder
{
    private const CITY_CENTERS = [
        'Cimahi' => [-6.8722, 107.5425],
        'Bandung' => [-6.9175, 107.6191],
        'Jakarta Selatan' => [-6.2615, 106.8106],
        'Jakarta Pusat' => [-6.1865, 106.8341],
        'Yogyakarta' => [-7.7956, 110.3695],
        'Surabaya' => [-7.2575, 112.7521],
        'Semarang' => [-6.9667, 110.4167],
        'Denpasar / Bali' => [-8.6705, 115.2126],
        'Malang' => [-7.9666, 112.6326],
        'Medan' => [3.5952, 98.6722],
        'Makassar' => [-5.1477, 119.4327],
        'Solo / Surakarta' => [-7.5755, 110.8243],
        'Bogor' => [-6.5971, 106.8060],
    ];

    private const CATEGORIES = [
        'coffee-shop-cafe' => 'Coffee Shop & Cafe',
        'resto-sunda' => 'Restoran Tradisional Sunda',
        'seafood-grill' => 'Seafood & Bakar-Bakaran',
        'asian-noodle' => 'Restoran Asia, Mie & Ramen',
        'steak-western' => 'Steak, Bistro & Modern',
        'nusantara-padang' => 'Restoran Nusantara & Padang',
    ];

    private array $categories = [];

    private array $reviewers = [];

    private User $verifier;

    public function run(): void
    {
        $payload = json_decode(File::get(database_path('seeders/data/restoran_indonesia_100.json')), true, 512, JSON_THROW_ON_ERROR);
        $this->bootstrapActorsAndCategories();

        foreach ($payload['restoran'] ?? [] as $item) {
            $this->seedInitialReviews($this->upsertPlace($item), $item);
        }
    }

    private function bootstrapActorsAndCategories(): void
    {
        $this->verifier = User::firstOrCreate(
            ['email' => 'admin@ratingly.com'],
            ['name' => 'Reqi Fauzan (Admin)', 'password' => Hash::make('password'), 'role' => 'admin']
        );
        foreach ([['budi@gmail.com', 'Budi Santoso'], ['siti@gmail.com', 'Siti Rahmawati'], ['dian@gmail.com', 'Dian Pratama']] as [$email, $name]) {
            $this->reviewers[] = User::firstOrCreate(['email' => $email], ['name' => $name, 'password' => Hash::make('password'), 'role' => 'member']);
        }
        foreach (self::CATEGORIES as $slug => $name) {
            $this->categories[$slug] = Category::firstOrCreate(['slug' => $slug], ['name' => $name])->id;
        }
    }

    private function upsertPlace(array $item): Place
    {
        $detail = $item['detail_google_maps'] ?? [];
        $city = $item['kota'] ?? 'Bandung';
        [$lat, $lng] = $this->coordinatesFor($city, (int) ($item['id'] ?? 1));
        $gallery = collect($item['menu_makanan'] ?? [])->pluck('gambar_makanan')->filter(fn ($p): bool => is_string($p) && $p !== '')->values()->all();

        $place = Place::firstOrCreate(
            ['slug' => Str::slug(((int) ($item['id'] ?? 0)).'-'.($item['nama_restoran'] ?? 'restoran'))],
            [
                'category_id' => $this->resolveCategoryId($item),
                'name' => $item['nama_restoran'],
                'address' => $detail['alamat'] ?? $city,
                'city' => $city,
                'description' => $this->buildDescription($item),
                'latitude' => $lat,
                'longitude' => $lng,
                'google_maps_url' => $item['url_google_maps'] ?? null,
                'price_range' => isset($detail['kisaran_harga']) ? Str::limit((string) $detail['kisaran_harga'], 30, '') : null,
                'cover_image' => $item['foto_thumbnail'] ?? ($gallery[0] ?? null),
                'gallery' => $gallery,
                'facilities' => array_values(array_filter((array) ($detail['layanan_dan_fasilitas'] ?? []))),
                'operational_hours' => $this->formatHours($detail['jam_buka'] ?? null),
                'phone' => isset($detail['nomor_telepon']) ? Str::limit((string) $detail['nomor_telepon'], 30, '') : null,
                'avg_rating' => round((float) ($detail['rating'] ?? 4.5), 2),
                'avg_total_score' => round((float) ($detail['rating'] ?? 4.5), 2),
                'total_reviews' => 0,
            ]
        );

        if (blank($place->google_maps_url) && filled($item['url_google_maps'] ?? null)) {
            $place->update(['google_maps_url' => $item['url_google_maps']]);
        }

        return $place;
    }

    private function resolveCategoryId(array $item): int
    {
        $menus = collect($item['menu_makanan'] ?? [])->pluck('nama')->implode(' ');
        $haystack = Str::lower(($item['nama_restoran'] ?? '').' '.($item['deskripsi'] ?? '').' '.$menus);
        $rules = [
            'coffee-shop-cafe' => '/kopi|coffee|cafe|kafe|bakery|pastry|matcha/',
            'resto-sunda' => '/sunda|saung|timbel|liwet|ampera|kluwih/',
            'seafood-grill' => '/seafood|udang|ikan|kepiting|cumi|bakar|iga|sate/',
            'asian-noodle' => '/ramen|bakmi|mie|dimsum|sushi|katsu|chinese|jepang|arab|kebab|bento/',
            'steak-western' => '/steak|western|pizza|pasta|bistro|eatery|brasserie|grill/',
        ];
        foreach ($rules as $slug => $pattern) {
            if (preg_match($pattern, $haystack) === 1) {
                return $this->categories[$slug];
            }
        }

        return $this->categories['nusantara-padang'];
    }

    private function formatHours(mixed $hours): ?string
    {
        if (blank($hours)) {
            return null;
        }
        if (is_string($hours)) {
            return Str::limit(trim($hours), 96, '...');
        }
        if (! is_array($hours)) {
            return null;
        }
        $times = collect($hours)->map(fn ($entry) => trim(Str::after((string) $entry, ':')))->filter()->unique()->values();

        return $times->count() === 1
            ? Str::limit('Setiap hari: '.$times->first(), 96, '...')
            : Str::limit(implode('; ', array_map('strval', $hours)), 96, '...');
    }

    private function buildDescription(array $item): string
    {
        $base = trim((string) ($item['deskripsi'] ?? '')) ?: "Restoran pilihan di {$item['kota']} dengan menu khas dan suasana bersantap yang nyaman.";
        $menus = collect($item['menu_makanan'] ?? [])->pluck('nama')->filter()->implode(', ');

        return $menus !== '' ? "{$base} Menu andalan: {$menus}." : $base;
    }

    private function seedInitialReviews(Place $place, array $item): void
    {
        if ($place->reviews()->exists()) {
            return;
        }
        $detail = $item['detail_google_maps'] ?? [];
        $target = max(3.5, min(5.0, (float) ($detail['rating'] ?? 4.5)));
        $fac = Str::lower(implode(' ', $place->facilities ?? []));
        $wifi = str_contains($fac, 'wi-fi') || str_contains($fac, 'wifi') ? min(5.0, round($target + 0.2, 1)) : max(3.0, round($target - 0.5, 1));
        $menuName = $item['menu_makanan'][0]['nama'] ?? 'menu andalan';
        $idx = (int) ($item['id'] ?? 1);
        $count = count($this->reviewers);

        $this->createReviewEntry($place, $this->reviewers[$idx % $count], [
            'status' => 'verified', 'taste' => min(5.0, round($target + 0.2, 1)), 'ambience' => min(5.0, round($target, 1)),
            'wifi_socket' => $wifi, 'price_value' => min(5.0, round($target - 0.1, 1)),
            'content' => "{$menuName} di {$place->name} rasanya konsisten enak dan porsinya pas. Struk kunjungan sudah dilampirkan.",
        ]);
        $this->createReviewEntry($place, $this->reviewers[($idx + 1) % $count], [
            'status' => 'unverified', 'taste' => max(3.0, round($target - 0.1, 1)), 'ambience' => max(3.0, round($target - 0.2, 1)),
            'wifi_socket' => $wifi, 'price_value' => min(5.0, round($target, 1)),
            'content' => "Kunjungan santai ke {$place->name} ({$place->city}). Pelayanan sigap dan area bersantap terjaga bersih.",
        ]);
    }

    private function createReviewEntry(Place $place, User $author, array $data): void
    {
        $review = Review::create([
            'user_id' => $author->id, 'place_id' => $place->id, 'content' => $data['content'], 'status' => $data['status'],
            'overall_rating' => round(($data['taste'] + $data['ambience'] + $data['wifi_socket'] + $data['price_value']) / 4, 1),
            'verified_by' => $data['status'] === 'verified' ? $this->verifier->id : null,
            'verified_at' => $data['status'] === 'verified' ? now()->subHours(12) : null,
        ]);
        MultiCriteriaScore::create([
            'review_id' => $review->id, 'taste_score' => $data['taste'], 'ambience_score' => $data['ambience'],
            'wifi_socket_score' => $data['wifi_socket'], 'price_value_score' => $data['price_value'],
        ]);
    }

    private function coordinatesFor(string $city, int $id): array
    {
        [$baseLat, $baseLng] = self::CITY_CENTERS[$city] ?? [-6.9175, 107.6191];

        return [
            round($baseLat + (($id % 9 - 4) * 0.0025), 6),
            round($baseLng + ((intdiv($id, 9) % 9 - 4) * 0.0025), 6),
        ];
    }
}

<?php

namespace Database\Seeders;

use App\Models\Bookmark;
use App\Models\Category;
use App\Models\MultiCriteriaScore;
use App\Models\Place;
use App\Models\Report;
use App\Models\Review;
use App\Models\ReviewMedia;
use App\Models\Upvote;
use App\Models\User;
use App\Services\RatingCalculationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class RatingLySeeder extends Seeder
{
    public function run(): void
    {
        $this->ensureSampleMediaFiles();
        $users = $this->seedUsers();
        $categories = $this->seedCategories();
        $places = $this->seedPlaces($categories);

        $this->seedShowcaseFeatures($users, $places);
    }

    /**
     * @return array<string, User>
     */
    private function seedUsers(): array
    {
        $admins = [
            'rafly' => ['Rafly Anggara Putra', 'rafly@ratingly.com'],
            'febrian' => ['Febrian Firmansyah', 'febrian@ratingly.com'],
            'reqi' => ['Reqi Fauzan', 'reqi@ratingly.com'],
            'diden' => ['Diden Diki Gustiar', 'diden@ratingly.com'],
            'ridwan' => ['Muhammad Ridwan Fauzi', 'ridwan@ratingly.com'],
        ];

        $users = [];
        foreach ($admins as $key => [$name, $email]) {
            $users[$key] = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make('admin'), 'role' => 'admin']
            );
        }

        $users['budi'] = User::updateOrCreate(
            ['email' => 'budi@gmail.com'],
            ['name' => 'Budi Santoso', 'password' => Hash::make('password'), 'role' => 'member']
        );

        return $users;
    }

    /**
     * @return array<string, Category>
     */
    private function seedCategories(): array
    {
        return [
            'cafe' => Category::firstOrCreate(['slug' => 'coffee-shop-cafe'], ['name' => 'Coffee Shop & Cafe']),
            'sunda' => Category::firstOrCreate(['slug' => 'resto-sunda'], ['name' => 'Restoran Tradisional Sunda']),
            'street' => Category::firstOrCreate(['slug' => 'street-food'], ['name' => 'Street Food & Kuliner Malam']),
        ];
    }

    /**
     * @param  array<string, Category>  $categories
     * @return array<string, Place>
     */
    private function seedPlaces(array $categories): array
    {
        $selasar = Place::firstOrCreate(
            ['slug' => 'kopi-selasar-cimahi'],
            [
                'category_id' => $categories['cafe']->id,
                'name' => 'Kopi Selasar Cimahi',
                'address' => 'Jl. Gandawijaya No. 88, Cimahi Tengah, Kota Cimahi',
                'city' => 'Cimahi',
                'description' => 'Tempat ngopi asri di pusat Kota Cimahi dengan konsep semi-outdoor, colokan melimpah, dan Wi-Fi cepat untuk WFC.',
                'latitude' => -6.872200,
                'longitude' => 107.542500,
                'price_range' => 'Rp 20.000 - 45.000',
                'cover_image' => 'places/selasar-cph-1.svg',
                'facilities' => ['Wi-Fi', 'Colokan', 'Area Indoor', 'Mushola'],
                'operational_hours' => 'Setiap hari: 08:00 - 22:00',
                'avg_rating' => 0.00,
                'avg_total_score' => 0.00,
                'total_reviews' => 0,
            ]
        );

        $ampera = Place::firstOrCreate(
            ['slug' => 'rm-ampera-dago'],
            [
                'category_id' => $categories['sunda']->id,
                'name' => 'RM Ampera Dago',
                'address' => 'Jl. Ir. H. Juanda No. 120, Dago, Coblong, Kota Bandung',
                'city' => 'Bandung',
                'description' => 'Masakan khas Sunda prasmanan di kawasan Dago Bandung dengan aneka pepes, ayam bakar, dan sambal khas.',
                'latitude' => -6.885600,
                'longitude' => 107.613400,
                'price_range' => 'Rp 25.000 - 60.000',
                'cover_image' => 'places/ampera-dago-1.svg',
                'facilities' => ['Parkir Luas', 'Mushola', 'Area Keluarga'],
                'operational_hours' => 'Setiap hari: 09:00 - 21:00',
                'avg_rating' => 0.00,
                'avg_total_score' => 0.00,
                'total_reviews' => 0,
            ]
        );

        $lamalera = Place::firstOrCreate(
            ['slug' => 'sei-sapi-lamalera'],
            [
                'category_id' => $categories['sunda']->id,
                'name' => 'Sei Sapi Lamalera',
                'address' => 'Jl. Bagusrangin No. 24A, Dipatiukur, Kota Bandung',
                'city' => 'Bandung',
                'description' => 'Pelopor sei sapi khas NTT dengan kuah kaldu gurih dan sambal lu\'at di Bandung.',
                'latitude' => -6.893500,
                'longitude' => 107.615200,
                'price_range' => 'Rp 30.000 - 65.000',
                'cover_image' => 'images/places/place-01.jpg',
                'facilities' => ['Wi-Fi', 'Makan di Tempat', 'Bawa Pulang'],
                'operational_hours' => 'Setiap hari: 10:00 - 22:00',
                'avg_rating' => 0.00,
                'avg_total_score' => 0.00,
                'total_reviews' => 0,
            ]
        );

        return ['selasar' => $selasar, 'ampera' => $ampera, 'lamalera' => $lamalera];
    }

    /**
     * Seed 1 representative example per feature for rapid demo without mass synthetic clutter.
     *
     * @param  array<string, User>  $users
     * @param  array<string, Place>  $places
     */
    private function seedShowcaseFeatures(array $users, array $places): void
    {
        // 1. Verified review (1.5x) + receipt + place photo
        $verifiedReview = $this->createSampleReview($users['budi'], $places['selasar'], [
            'content' => 'Manual brew-nya bersih dan seimbang, meja luas serta colokan tersedia di hampir semua sudut untuk WFC.',
            'overall_rating' => 4.8,
            'status' => 'verified',
            'verified_by' => $users['reqi']->id,
            'verified_at' => now()->subDay(),
            'scores' => [5.0, 4.8, 4.8, 4.5],
        ]);
        $this->attachMedia($verifiedReview, 'receipt', 'receipts/sample-receipt-1.svg', 'verified');
        $this->attachMedia($verifiedReview, 'place_photo', 'places/selasar-cph-1.svg', 'verified');

        // 2. Pending review + receipt (ready for Admin moderation Approve/Reject demo)
        $pendingReview = $this->createSampleReview($users['budi'], $places['ampera'], [
            'content' => 'Ayam bakar madu dan sayur asemnya segar. Struk pembayaran saya lampirkan untuk verifikasi kunjungan.',
            'overall_rating' => 4.0,
            'status' => 'pending',
            'scores' => [4.5, 3.5, 3.0, 4.8],
        ]);
        $this->attachMedia($pendingReview, 'receipt', 'receipts/sample-receipt-2.svg', 'pending');
        $this->attachMedia($pendingReview, 'place_photo', 'places/ampera-dago-1.svg', 'pending');

        // 3. Unverified review (1.0x) + Upvote (Helpful) + Bookmark
        $unverifiedReview = $this->createSampleReview($users['ridwan'], $places['selasar'], [
            'content' => 'Suasana sore nyaman dan tidak terlalu bising untuk rapat ringan bersama tim.',
            'overall_rating' => 4.0,
            'status' => 'unverified',
            'scores' => [4.0, 4.2, 4.0, 3.8],
        ]);
        Upvote::firstOrCreate(['user_id' => $users['budi']->id, 'review_id' => $unverifiedReview->id]);
        Bookmark::firstOrCreate(['user_id' => $users['budi']->id, 'place_id' => $places['selasar']->id]);

        // 4. Reported review (1 Pending report for Takedown/Dismiss demo + 1 Dismissed archive report)
        $flaggedReview = $this->createSampleReview($users['rafly'], $places['lamalera'], [
            'content' => 'Contoh ulasan spam promosi http://promo-tidak-relevan.example untuk simulasi antrean laporan admin.',
            'overall_rating' => 1.0,
            'status' => 'unverified',
            'scores' => [1.0, 1.0, 1.0, 1.0],
        ]);
        Report::firstOrCreate(
            ['review_id' => $flaggedReview->id, 'user_id' => $users['budi']->id],
            ['reason' => 'Spam atau Promosi Berlebihan - Memuat tautan eksternal tidak relevan.', 'status' => 'pending']
        );
        Report::firstOrCreate(
            ['review_id' => $verifiedReview->id, 'user_id' => $users['diden']->id],
            [
                'reason' => 'Contoh tiket laporan yang telah ditolak (dismissed).',
                'status' => 'dismissed',
                'action_taken' => 'Ulasan terverifikasi struk sah dan relevan.',
                'moderated_by' => $users['reqi']->id,
                'moderated_at' => now()->subHours(4),
            ]
        );

        $calculator = app(RatingCalculationService::class);
        foreach ($places as $place) {
            $calculator->recalculatePlaceRating($place);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function createSampleReview(User $author, Place $place, array $data): Review
    {
        $review = Review::firstOrCreate(
            ['user_id' => $author->id, 'place_id' => $place->id],
            [
                'content' => $data['content'],
                'overall_rating' => $data['overall_rating'],
                'status' => $data['status'],
                'verified_by' => $data['verified_by'] ?? null,
                'verified_at' => $data['verified_at'] ?? null,
            ]
        );

        [$taste, $ambience, $wifi, $price] = $data['scores'];
        MultiCriteriaScore::firstOrCreate(
            ['review_id' => $review->id],
            [
                'taste_score' => $taste,
                'ambience_score' => $ambience,
                'wifi_socket_score' => $wifi,
                'price_value_score' => $price,
            ]
        );

        return $review;
    }

    private function attachMedia(Review $review, string $type, string $filePath, string $status): void
    {
        ReviewMedia::firstOrCreate(
            ['review_id' => $review->id, 'media_type' => $type, 'file_path' => $filePath],
            ['status' => $status]
        );
    }

    private function ensureSampleMediaFiles(): void
    {
        $disk = Storage::disk('public');
        $files = [
            'receipts/sample-receipt-1.svg' => $this->buildReceiptSvg('KOPI SELASAR CIMAHI', 'Rp 48.000', '#INV-SLR-0412'),
            'places/selasar-cph-1.svg' => $this->buildPlacePhotoSvg('Kopi Selasar Cimahi', 'Coffee Shop & Spot WFC', '#047857'),
            'receipts/sample-receipt-2.svg' => $this->buildReceiptSvg('RM AMPERA DAGO', 'Rp 76.500', '#INV-AMP-0881'),
            'places/ampera-dago-1.svg' => $this->buildPlacePhotoSvg('RM Ampera Dago', 'Restoran Tradisional Sunda', '#B84A27'),
        ];

        foreach ($files as $path => $svg) {
            if (! $disk->exists($path)) {
                $disk->put($path, $svg);
            }
        }
    }

    private function buildReceiptSvg(string $merchant, string $total, string $invoice): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="420" height="560" viewBox="0 0 420 560">
  <rect width="420" height="560" fill="#FAFAFA"/>
  <rect x="24" y="24" width="372" height="512" rx="12" fill="#FFFFFF" stroke="#E4E4E7" stroke-width="2"/>
  <text x="210" y="74" text-anchor="middle" font-family="monospace" font-size="18" font-weight="700" fill="#09090B">{$merchant}</text>
  <text x="210" y="98" text-anchor="middle" font-family="monospace" font-size="12" fill="#71717A">BUKTI TRANSAKSI RESMI · {$invoice}</text>
  <line x1="48" y1="120" x2="372" y2="120" stroke="#E4E4E7" stroke-dasharray="6 4"/>
  <text x="48" y="160" font-family="monospace" font-size="13" fill="#27272A">Menu Utama / Beverage (2x)</text>
  <text x="372" y="160" text-anchor="end" font-family="monospace" font-size="13" fill="#09090B">{$total}</text>
  <line x1="48" y1="220" x2="372" y2="220" stroke="#E4E4E7" stroke-dasharray="6 4"/>
  <text x="48" y="260" font-family="monospace" font-size="15" font-weight="700" fill="#09090B">TOTAL BAYAR</text>
  <text x="372" y="260" text-anchor="end" font-family="monospace" font-size="16" font-weight="700" fill="#047857">{$total}</text>
  <rect x="48" y="310" width="324" height="44" rx="8" fill="#ECFDF5" stroke="#A7F3D0"/>
  <text x="210" y="337" text-anchor="middle" font-family="sans-serif" font-size="12" font-weight="600" fill="#047857">SAMPLE RECEIPT · RATINGLY MODERATION</text>
</svg>
SVG;
    }

    private function buildPlacePhotoSvg(string $title, string $subtitle, string $accent): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">
  <rect width="800" height="500" fill="#F4F4F5"/>
  <rect x="32" y="32" width="736" height="436" rx="16" fill="#FFFFFF" stroke="#E4E4E7" stroke-width="2"/>
  <rect x="64" y="64" width="672" height="240" rx="12" fill="{$accent}" fill-opacity="0.10"/>
  <circle cx="400" cy="184" r="46" fill="{$accent}" fill-opacity="0.22"/>
  <text x="400" y="356" text-anchor="middle" font-family="sans-serif" font-size="28" font-weight="700" fill="#09090B">{$title}</text>
  <text x="400" y="390" text-anchor="middle" font-family="monospace" font-size="15" fill="#52525B">{$subtitle}</text>
</svg>
SVG;
    }
}

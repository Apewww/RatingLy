<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MultiCriteriaScore;
use App\Models\Place;
use App\Models\Report;
use App\Models\Review;
use App\Models\ReviewMedia;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class RatingLySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->ensureSampleMediaFiles();

        // 1. Create Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@ratingly.com'],
            [
                'name' => 'Reqi Fauzan (Admin)',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $budi = User::firstOrCreate(
            ['email' => 'budi@gmail.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'member',
            ]
        );

        $siti = User::firstOrCreate(
            ['email' => 'siti@gmail.com'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('password'),
                'role' => 'member',
            ]
        );

        $dian = User::firstOrCreate(
            ['email' => 'dian@gmail.com'],
            [
                'name' => 'Dian Pratama',
                'password' => Hash::make('password'),
                'role' => 'member',
            ]
        );

        // 2. Create Categories
        $catCafe = Category::firstOrCreate(['slug' => 'coffee-shop-cafe'], ['name' => 'Coffee Shop & Cafe']);
        $catSunda = Category::firstOrCreate(['slug' => 'resto-sunda'], ['name' => 'Restoran Tradisional Sunda']);
        $catStreet = Category::firstOrCreate(['slug' => 'street-food'], ['name' => 'Street Food & Kuliner Malam']);

        // 3. Create Places
        $placeSelasar = Place::firstOrCreate(
            ['slug' => 'kopi-selasar-cimahi'],
            [
                'category_id' => $catCafe->id,
                'name' => 'Kopi Selasar Cimahi',
                'address' => 'Jl. Gandawijaya No. 88, Cimahi Tengah, Kota Cimahi',
                'city' => 'Cimahi',
                'description' => 'Tempat ngopi asri dan tenang di pusat Kota Cimahi dengan konsep semi-outdoor, colokan melimpah, dan Wi-Fi cepat.',
                'avg_rating' => 4.65,
                'total_reviews' => 2,
            ]
        );

        $placeAmpera = Place::firstOrCreate(
            ['slug' => 'rm-ampera-dago'],
            [
                'category_id' => $catSunda->id,
                'name' => 'RM Ampera Dago',
                'address' => 'Jl. Ir. H. Juanda No. 120, Dago, Coblong, Kota Bandung',
                'city' => 'Bandung',
                'description' => 'Masakan khas Sunda prasmanan legendaris di kawasan Dago Bandung dengan aneka pepes, ayam bakar, dan sambal khas.',
                'avg_rating' => 3.80,
                'total_reviews' => 2,
            ]
        );

        $placeLamalera = Place::firstOrCreate(
            ['slug' => 'sei-sapi-lamalera'],
            [
                'category_id' => $catSunda->id,
                'name' => 'Sei Sapi Lamalera',
                'address' => 'Jl. Bagusrangin No. 24A, Dipatiukur, Kota Bandung',
                'city' => 'Bandung',
                'description' => 'Pelopor sei sapi khas NTT dengan kuah kaldu gurih dan sambal lu\'at di Bandung.',
                'avg_rating' => 4.50,
                'total_reviews' => 0,
            ]
        );

        // 4. Create Reviews
        // Review 1: Pending with receipt from Budi on Kopi Selasar
        $review1 = Review::create([
            'user_id' => $budi->id,
            'place_id' => $placeSelasar->id,
            'content' => 'Tempatnya cozy banget buat nugas dan WFA. Kopinya rich, croissant almond-nya renyah. Wi-Fi stabil 40 Mbps dan ada colokan di tiap meja. Struk pembayaran saya sertakan.',
            'overall_rating' => 4.5,
            'status' => 'pending',
        ]);
        MultiCriteriaScore::create([
            'review_id' => $review1->id,
            'taste_score' => 4.8,
            'ambience_score' => 4.5,
            'wifi_socket_score' => 4.2,
            'price_value_score' => 4.5,
        ]);
        ReviewMedia::create([
            'review_id' => $review1->id,
            'media_type' => 'receipt',
            'file_path' => 'receipts/sample-receipt-1.svg',
            'status' => 'pending',
        ]);
        ReviewMedia::create([
            'review_id' => $review1->id,
            'media_type' => 'place_photo',
            'file_path' => 'places/selasar-cph-1.svg',
            'status' => 'pending',
        ]);

        // Review 2: Pending with receipt from Siti on RM Ampera
        $review2 = Review::create([
            'user_id' => $siti->id,
            'place_id' => $placeAmpera->id,
            'content' => 'Ayam bakar madunya enak bumbunya meresap sampai ke tulang. Sambel terasinya juara. Suasana agak ramai saat jam makan siang, Wi-Fi standar.',
            'overall_rating' => 4.0,
            'status' => 'pending',
        ]);
        MultiCriteriaScore::create([
            'review_id' => $review2->id,
            'taste_score' => 4.5,
            'ambience_score' => 3.5,
            'wifi_socket_score' => 3.0,
            'price_value_score' => 4.8,
        ]);
        ReviewMedia::create([
            'review_id' => $review2->id,
            'media_type' => 'receipt',
            'file_path' => 'receipts/sample-receipt-2.svg',
            'status' => 'pending',
        ]);
        ReviewMedia::create([
            'review_id' => $review2->id,
            'media_type' => 'place_photo',
            'file_path' => 'places/ampera-dago-1.svg',
            'status' => 'pending',
        ]);

        // Review 3: Verified Review from Dian on Kopi Selasar
        $review3 = Review::create([
            'user_id' => $dian->id,
            'place_id' => $placeSelasar->id,
            'content' => 'Pelayanan ramah sekali. Baristanya komunikatif dan merekomendasikan beans manual brew yang pas dengan selera saya. Sangat recommended.',
            'overall_rating' => 4.8,
            'status' => 'verified',
            'verified_by' => $admin->id,
            'verified_at' => now()->subDay(),
        ]);
        MultiCriteriaScore::create([
            'review_id' => $review3->id,
            'taste_score' => 5.0,
            'ambience_score' => 4.8,
            'wifi_socket_score' => 4.5,
            'price_value_score' => 4.5,
        ]);
        ReviewMedia::create([
            'review_id' => $review3->id,
            'media_type' => 'receipt',
            'file_path' => 'receipts/sample-receipt-1.svg',
            'status' => 'verified',
        ]);

        // Review 4: Unverified Review from Budi on RM Ampera
        $review4 = Review::create([
            'user_id' => $budi->id,
            'place_id' => $placeAmpera->id,
            'content' => 'Makan bareng keluarga. Pilihan lauk banyak, sayur asem seger. Sayang parkir mobil agak sempit.',
            'overall_rating' => 3.5,
            'status' => 'unverified',
        ]);
        MultiCriteriaScore::create([
            'review_id' => $review4->id,
            'taste_score' => 4.0,
            'ambience_score' => 3.0,
            'wifi_socket_score' => 2.5,
            'price_value_score' => 4.0,
        ]);

        // Review 5: Violating review with spam from Dian
        $review5 = Review::create([
            'user_id' => $dian->id,
            'place_id' => $placeSelasar->id,
            'content' => 'Tempat jelek dan mahal! Daripada jajan di sini mending gabung link judi slot gacor http://spam-jud1.xyz terbukti cuan ratusan juta per hari!!',
            'overall_rating' => 1.0,
            'status' => 'unverified',
        ]);
        MultiCriteriaScore::create([
            'review_id' => $review5->id,
            'taste_score' => 1.0,
            'ambience_score' => 1.0,
            'wifi_socket_score' => 1.0,
            'price_value_score' => 1.0,
        ]);

        // 5. Reports on Review 5
        Report::create([
            'review_id' => $review5->id,
            'user_id' => $budi->id,
            'reason' => 'Spam promosi situs judi online dan fitnah tidak relevan.',
            'status' => 'pending',
        ]);

        Report::create([
            'review_id' => $review5->id,
            'user_id' => $siti->id,
            'reason' => 'Ulasan memuat link berbahaya (phishing / scam judi).',
            'status' => 'pending',
        ]);

        // Resolved report on Review 4
        Report::create([
            'review_id' => $review4->id,
            'user_id' => $dian->id,
            'reason' => 'Dugaan ulasan tidak relevan dengan menu.',
            'status' => 'dismissed',
            'action_taken' => 'Laporan ditolak karena ulasan membahas pengalaman bersantap yang valid.',
            'moderated_by' => $admin->id,
            'moderated_at' => now()->subHours(5),
        ]);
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

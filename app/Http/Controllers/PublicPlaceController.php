<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicPlaceController extends Controller
{
    private function sampleCategories(): array
    {
        return [
            ['id' => 1, 'name' => 'Kafe', 'slug' => 'kafe', 'places_count' => 14],
            ['id' => 2, 'name' => 'Restoran', 'slug' => 'restoran', 'places_count' => 9],
            ['id' => 3, 'name' => 'Spot WFC', 'slug' => 'spot-wfc', 'places_count' => 7],
            ['id' => 4, 'name' => 'Kaki Lima', 'slug' => 'kaki-lima', 'places_count' => 11],
        ];
    }

    private function samplePlaces(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'titik-temu-coffee',
                'name' => 'Titik Temu Coffee',
                'category' => 'Kafe',
                'category_slug' => 'kafe',
                'address' => 'Jl. Jenderal Achmad Yani No. 123, Cimahi',
                'price_range' => '25k-50k',
                'avg_total_score' => 4.82,
                'wifi_score' => 4.7,
                'socket_score' => 4.6,
                'taste_score' => 4.7,
                'ambience_score' => 4.8,
                'price_value_score' => 4.5,
                'reviews_count' => 32,
                'verified_pct' => 78,
                'reviews' => [
                    [
                        'id' => 101,
                        'author' => 'Alfian Pratama',
                        'verified' => true,
                        'rating' => 5.0,
                        'taste' => 4.8,
                        'ambience' => 5.0,
                        'wifi_socket' => 4.8,
                        'price_value' => 4.6,
                        'content' => 'Tempat nyaman banget buat nugas, Wi-Fi kencang dan banyak stopkontak di tiap meja.',
                        'upvotes' => 12,
                        'created_at' => '12 Okt 2026',
                    ],
                    [
                        'id' => 102,
                        'author' => 'Sinta Aulia',
                        'verified' => false,
                        'rating' => 4.5,
                        'taste' => 4.5,
                        'ambience' => 4.6,
                        'wifi_socket' => 4.5,
                        'price_value' => 4.4,
                        'content' => 'Kopi susu dan croissant enak, suasana sore hari adem untuk diskusi kelompok.',
                        'upvotes' => 7,
                        'created_at' => '05 Okt 2026',
                    ],
                ],
            ],
            [
                'id' => 2,
                'slug' => 'nara-space-wfc',
                'name' => 'Nara Space WFC',
                'category' => 'Spot WFC',
                'category_slug' => 'spot-wfc',
                'address' => 'Jl. Kolonel Masturi No. 45, Cimahi',
                'price_range' => '15k-40k',
                'avg_total_score' => 4.71,
                'wifi_score' => 4.9,
                'socket_score' => 4.8,
                'taste_score' => 4.4,
                'ambience_score' => 4.8,
                'price_value_score' => 4.7,
                'reviews_count' => 21,
                'verified_pct' => 65,
                'reviews' => [
                    [
                        'id' => 201,
                        'author' => 'Dimas Nugroho',
                        'verified' => true,
                        'rating' => 4.7,
                        'taste' => 4.4,
                        'ambience' => 4.8,
                        'wifi_socket' => 4.9,
                        'price_value' => 4.7,
                        'content' => 'Colokan melimpah dan internet stabil seharian, harga ramah kantong mahasiswa.',
                        'upvotes' => 9,
                        'created_at' => '28 Sep 2026',
                    ],
                ],
            ],
            [
                'id' => 3,
                'slug' => 'sae-rasa-resto',
                'name' => 'Sae Rasa Resto',
                'category' => 'Restoran',
                'category_slug' => 'restoran',
                'address' => 'Jl. Amir Mahmud No. 88, Cimahi',
                'price_range' => '50k-100k',
                'avg_total_score' => 4.54,
                'wifi_score' => 3.8,
                'socket_score' => 3.5,
                'taste_score' => 4.8,
                'ambience_score' => 4.6,
                'price_value_score' => 4.3,
                'reviews_count' => 18,
                'verified_pct' => 80,
                'reviews' => [
                    [
                        'id' => 301,
                        'author' => 'Nadia Putri',
                        'verified' => true,
                        'rating' => 4.6,
                        'taste' => 4.8,
                        'ambience' => 4.6,
                        'wifi_socket' => 3.8,
                        'price_value' => 4.4,
                        'content' => 'Cocok untuk makan keluarga, menu Nusantara lengkap dan porsinya pas.',
                        'upvotes' => 5,
                        'created_at' => '19 Sep 2026',
                    ],
                ],
            ],
        ];
    }

    public function home()
    {
        $categories =$this->sampleCategories();
        $popularPlaces =$this->samplePlaces();

        return view('home', compact('categories', 'popularPlaces'));
    }

    public function explore(Request $request)
    {
        $categories =$this->sampleCategories();
        $places =$this->samplePlaces();

        usort($places, fn ($a,$b) => $b['avg_total_score'] <=>$a['avg_total_score']);

        return view('places.explore', compact('categories', 'places'));
    }

    public function categories()
    {
        $categories =$this->sampleCategories();

        return view('categories.index', compact('categories'));
    }

    public function about()
    {
        return view('about');
    }

    public function show(string $slug)
    {
        $places =$this->samplePlaces();
        $place = collect($places)->firstWhere('slug', $slug) ?? $places[0];

        return view('places.show', compact('place'));
    }

    public function profile()
    {
        $user = [
            'name' => 'Muhammad Ridwan Fauzi',
            'email' => 'ridwan.member@ratingly.id',
            'role' => 'member',
        ];

        $myReviews = [
            [
                'place_name' => 'Titik Temu Coffee',
                'place_slug' => 'titik-temu-coffee',
                'rating' => 4.8,
                'status' => 'verified',
                'content' => 'Tempat nyaman banget buat nugas, Wi-Fi kencang dan banyak stopkontak.',
                'upvotes' => 12,
                'created_at' => '12 Okt 2026',
            ],
            [
                'place_name' => 'Nara Space WFC',
                'place_slug' => 'nara-space-wfc',
                'rating' => 4.6,
                'status' => 'unverified',
                'content' => 'Suasana tenang untuk kerja remote dan harga terjangkau.',
                'upvotes' => 6,
                'created_at' => '02 Okt 2026',
            ],
        ];

        $allPlaces =$this->samplePlaces();

        return view('profile.index', compact('user', 'myReviews', 'allPlaces'));
    }

    public function bookmarks()
    {
        $places =$this->samplePlaces();

        return view('bookmarks.index', compact('places'));
    }
}
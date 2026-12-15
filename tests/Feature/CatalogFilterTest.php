<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MultiCriteriaScore;
use App\Models\Place;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogFilterTest extends TestCase
{
    use RefreshDatabase;

    protected User $member;

    protected Category $coffee;

    protected Category $eatery;

    protected Place $wfcSpot;

    protected Place $diningSpot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->member = User::create([
            'name' => 'Febrian Explorer',
            'email' => 'febrian@ratingly.test',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        $this->coffee = Category::create([
            'name' => 'Coffee Shop',
            'slug' => 'coffee-shop',
        ]);

        $this->eatery = Category::create([
            'name' => 'Rumah Makan',
            'slug' => 'rumah-makan',
        ]);

        $this->wfcSpot = $this->createReviewedPlace([
            'category_id' => $this->coffee->id,
            'name' => 'Kopi Dago Workhouse',
            'slug' => 'kopi-dago-workhouse',
            'address' => 'Jl. Ir. H. Juanda No. 12',
            'city' => 'Bandung',
            'price_range' => 'Rp 25.000 - 50.000',
            'facilities' => ['Wi-Fi Cepat', 'Stopkontak Tersedia', 'AC'],
            'avg_rating' => 4.80,
            'avg_total_score' => 4.80,
            'total_reviews' => 1,
        ], [
            'status' => 'verified',
            'overall_rating' => 4.8,
            'taste_score' => 4.5,
            'ambience_score' => 4.7,
            'wifi_socket_score' => 5.0,
            'price_value_score' => 4.8,
        ]);

        $this->diningSpot = $this->createReviewedPlace([
            'category_id' => $this->eatery->id,
            'name' => 'Warung Sederhana Cimahi',
            'slug' => 'warung-sederhana-cimahi',
            'address' => 'Jl. Amir Mahmud No. 45',
            'city' => 'Cimahi',
            'price_range' => 'Rp 15.000 - 30.000',
            'facilities' => ['Area Parkir', 'Wi-Fi Cepat'],
            'avg_rating' => 3.90,
            'avg_total_score' => 3.90,
            'total_reviews' => 1,
        ], [
            'status' => 'unverified',
            'overall_rating' => 3.9,
            'taste_score' => 4.6,
            'ambience_score' => 3.8,
            'wifi_socket_score' => 2.5,
            'price_value_score' => 4.7,
        ]);
    }

    public function test_catalog_filters_by_keyword_area_category_and_price_range(): void
    {
        $this->get('/places?q=Dago&area=Bandung&category='.$this->coffee->id.'&price_range='.urlencode('Rp 25.000 - 50.000'))
            ->assertOk()
            ->assertSee('Kopi Dago Workhouse')
            ->assertDontSee('Warung Sederhana Cimahi');
    }

    public function test_catalog_filters_by_multi_criteria_thresholds_and_verified_majority(): void
    {
        $this->get('/places?min_wifi=4.0&min_taste=4.0&min_ambience=4.0&only_verified=1')
            ->assertOk()
            ->assertSee('Kopi Dago Workhouse')
            ->assertDontSee('Warung Sederhana Cimahi');
    }

    public function test_catalog_filters_by_multiple_facilities_and_renders_table_view(): void
    {
        $this->get('/places?facilities[]=Wi-Fi%20Cepat&facilities[]=Stopkontak%20Tersedia&view=table')
            ->assertOk()
            ->assertSee('Kopi Dago Workhouse')
            ->assertSee('Stopkontak Tersedia')
            ->assertDontSee('Warung Sederhana Cimahi');
    }

    public function test_catalog_sorts_by_wifi_score_and_handles_empty_results_cleanly(): void
    {
        $response = $this->get('/places?sort=wifi_desc');
        $response->assertOk();
        $response->assertSeeInOrder(['Kopi Dago Workhouse', 'Warung Sederhana Cimahi']);

        $this->get('/places?q=TidakAdaTempatIni123')
            ->assertOk()
            ->assertSee('Tidak ada tempat yang cocok dengan filter');
    }

    public function test_catalog_paginates_12_places_per_page(): void
    {
        for ($index = 1; $index <= 13; $index++) {
            Place::create([
                'category_id' => $this->coffee->id,
                'name' => sprintf('Spot Katalog %02d', $index),
                'slug' => "spot-katalog-{$index}",
                'address' => "Jl. Katalog No. {$index}",
                'city' => 'Bandung',
                'avg_rating' => round(3.0 + ($index * 0.1), 2),
                'avg_total_score' => round(3.0 + ($index * 0.1), 2),
                'total_reviews' => 0,
            ]);
        }

        $pageOne = $this->get('/places');
        $pageOne->assertOk();
        $this->assertEquals(12, $pageOne->viewData('places')->count());

        $pageTwo = $this->get('/places?page=2');
        $pageTwo->assertOk();
        $this->assertEquals(3, $pageTwo->viewData('places')->count());
    }

    public function test_catalog_renders_single_filter_form_inputs_without_duplicate_ids(): void
    {
        $html = $this->get('/places')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'id="filter_q"'));
        $this->assertSame(1, substr_count($html, 'id="filter_category"'));
        $this->assertSame(1, substr_count($html, 'name="only_verified"'));
    }

    public function test_catalog_uses_weighted_15x_criteria_averages_for_cards_and_filters(): void
    {
        $weightedPlace = $this->createReviewedPlace([
            'category_id' => $this->coffee->id,
            'name' => 'Kopi Bobot Struk',
            'slug' => 'kopi-bobot-struk',
            'address' => 'Jl. Bobot No. 1',
            'city' => 'Bandung',
            'avg_rating' => 3.80,
            'avg_total_score' => 3.80,
            'total_reviews' => 2,
        ], [
            'status' => 'verified',
            'overall_rating' => 5.0,
            'taste_score' => 5.0,
            'ambience_score' => 4.0,
            'wifi_socket_score' => 4.0,
            'price_value_score' => 4.0,
        ]);

        $secondUser = User::create([
            'name' => 'Unverified Reviewer',
            'email' => 'unverified-bobot@ratingly.test',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);
        $unverified = Review::create([
            'user_id' => $secondUser->id,
            'place_id' => $weightedPlace->id,
            'content' => 'Biasa saja.',
            'overall_rating' => 2.0,
            'status' => 'unverified',
        ]);
        MultiCriteriaScore::create([
            'review_id' => $unverified->id,
            'taste_score' => 2.0,
            'ambience_score' => 4.0,
            'wifi_socket_score' => 4.0,
            'price_value_score' => 4.0,
        ]);

        $response = $this->get('/places?q=Kopi+Bobot+Struk')->assertOk();
        $cardPlace = $response->viewData('places')->first();
        $this->assertEquals(3.8, (float) $cardPlace->avg_taste_score);

        $this->get('/places?q=Kopi+Bobot+Struk&min_taste=3.7')
            ->assertOk()
            ->assertSee('Kopi Bobot Struk');

        $empty = $this->get('/places?q=Kopi+Bobot+Struk&min_taste=3.9')->assertOk();
        $empty->assertSee('Tidak ada tempat yang cocok dengan filter');
        $this->assertSame(0, $empty->viewData('places')->total());
    }

    public function test_catalog_pagination_renders_editorial_light_theme_without_dark_gray_classes(): void
    {
        for ($index = 1; $index <= 12; $index++) {
            Place::create([
                'category_id' => $this->coffee->id,
                'name' => sprintf('Spot Halaman %02d', $index),
                'slug' => "spot-halaman-{$index}",
                'address' => "Jl. Halaman No. {$index}",
                'city' => 'Bandung',
            ]);
        }

        $this->get('/places')
            ->assertOk()
            ->assertSee('aria-label="Navigasi halaman"', false)
            ->assertDontSee('dark:bg-gray-800')
            ->assertDontSee('dark:border-gray-600');
    }

    private function createReviewedPlace(array $placeData, array $reviewData): Place
    {
        $place = Place::create($placeData);

        $review = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $place->id,
            'content' => 'Ulasan referensi katalog.',
            'overall_rating' => $reviewData['overall_rating'],
            'status' => $reviewData['status'],
        ]);

        MultiCriteriaScore::create([
            'review_id' => $review->id,
            'taste_score' => $reviewData['taste_score'],
            'ambience_score' => $reviewData['ambience_score'],
            'wifi_socket_score' => $reviewData['wifi_socket_score'],
            'price_value_score' => $reviewData['price_value_score'],
        ]);

        return $place;
    }
}

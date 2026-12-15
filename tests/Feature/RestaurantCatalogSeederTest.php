<?php

namespace Tests\Feature;

use App\Models\Place;
use App\Models\Review;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class RestaurantCatalogSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_imports_100_restaurants_idempotently_with_local_images(): void
    {
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        Storage::disk('public')->assertExists('receipts/sample-receipt-1.svg');
        Storage::disk('public')->assertExists('places/selasar-cph-1.svg');
        Storage::disk('public')->assertExists('receipts/sample-receipt-2.svg');
        Storage::disk('public')->assertExists('places/ampera-dago-1.svg');

        $this->assertSame(103, Place::count());
        $this->assertGreaterThanOrEqual(13, Place::query()->distinct('city')->count('city'));

        $dataset = json_decode(File::get(database_path('seeders/data/restoran_indonesia_100.json')), true, 512, JSON_THROW_ON_ERROR);
        $expectedSlugs = collect($dataset['restoran'])
            ->map(fn (array $item): string => Str::slug($item['id'].'-'.$item['nama_restoran']))
            ->all();

        $seededPlaces = Place::whereIn('slug', $expectedSlugs)->with('reviews.criteriaScore')->get();
        $this->assertCount(100, $seededPlaces);

        foreach ($seededPlaces as $place) {
            $this->assertNotEmpty($place->cover_image);
            $this->assertStringStartsWith('images/places/thumb-', $place->cover_image);
            $this->assertFileExists(public_path($place->cover_image));

            $this->assertIsArray($place->gallery);
            $this->assertNotEmpty($place->gallery);
            foreach ($place->gallery as $galleryPath) {
                $this->assertStringStartsWith('images/places/', $galleryPath);
                $this->assertFileExists(public_path($galleryPath));
            }

            $this->assertNotEmpty($place->google_maps_url);
            $this->assertStringStartsWith('https://maps.google.com/', $place->google_maps_url);

            if ($place->operational_hours !== null) {
                $this->assertLessThanOrEqual(100, mb_strlen($place->operational_hours));
            }
            $this->assertGreaterThanOrEqual(1, $place->total_reviews);
            $this->assertGreaterThanOrEqual(4.0, (float) $place->avg_rating);
            $this->assertGreaterThanOrEqual(1, $place->reviews->count());
            $this->assertNotNull($place->reviews->first()->criteriaScore);
        }

        $this->assertGreaterThanOrEqual(100, Review::count());

        $sadrasa = Place::where('slug', '14-sadrasa-kitchen-bar')->firstOrFail();
        $this->assertEqualsWithDelta(-6.8997795, (float) $sadrasa->latitude, 0.00001);
        $this->assertEqualsWithDelta(107.6175052, (float) $sadrasa->longitude, 0.00001);
        $this->assertSame('images/places/thumb-014.jpg', $sadrasa->cover_image);
    }

    public function test_catalog_and_seeded_restaurant_detail_render_with_local_images(): void
    {
        $this->seed(DatabaseSeeder::class);

        $place = Place::where('city', 'Yogyakarta')->firstOrFail();

        $this->get('/places?area=Yogyakarta')
            ->assertOk()
            ->assertSee($place->name)
            ->assertSee($place->cover_image_url, false);

        $detail = $this->get("/places/{$place->id}")->assertOk();
        $detail->assertSee($place->name)
            ->assertSee($place->cover_image_url, false)
            ->assertSee($place->google_maps_url, false);
        $this->assertGreaterThan(0, (float) $detail->viewData('criteriaAverages')['taste']);
    }
}

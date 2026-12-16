<?php

namespace Tests\Feature;

use App\Models\Bookmark;
use App\Models\Place;
use App\Models\Report;
use App\Models\Review;
use App\Models\Upvote;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class RestaurantCatalogSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_imports_100_restaurants_idempotently_with_team_admins_and_feature_samples(): void
    {
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        Storage::disk('public')->assertExists('receipts/sample-receipt-1.svg');
        Storage::disk('public')->assertExists('places/selasar-cph-1.svg');
        Storage::disk('public')->assertExists('receipts/sample-receipt-2.svg');
        Storage::disk('public')->assertExists('places/ampera-dago-1.svg');

        // 5 team Admins (password: admin) + 1 Member demo (budi@gmail.com)
        $this->assertSame(6, User::count());
        foreach ([
            'rafly@ratingly.com' => 'Rafly Anggara Putra',
            'febrian@ratingly.com' => 'Febrian Firmansyah',
            'reqi@ratingly.com' => 'Reqi Fauzan',
            'diden@ratingly.com' => 'Diden Diki Gustiar',
            'ridwan@ratingly.com' => 'Muhammad Ridwan Fauzi',
        ] as $email => $name) {
            $admin = User::where('email', $email)->firstOrFail();
            $this->assertSame('admin', $admin->role);
            $this->assertSame($name, $admin->name);
            $this->assertTrue(Hash::check('admin', $admin->password));
        }

        $member = User::where('email', 'budi@gmail.com')->firstOrFail();
        $this->assertSame('member', $member->role);

        // 103 Places (3 showcase places + 100 Indonesian restaurants)
        $this->assertSame(103, Place::count());
        $this->assertGreaterThanOrEqual(13, Place::query()->distinct('city')->count('city'));

        // Feature showcase coverage without 200 synthetic catalog reviews
        $this->assertSame(4, Review::count());
        $this->assertSame(1, Review::where('status', 'verified')->count());
        $this->assertSame(1, Review::where('status', 'pending')->count());
        $this->assertSame(2, Review::where('status', 'unverified')->count());
        $this->assertSame(1, Report::where('status', 'pending')->count());
        $this->assertSame(1, Report::where('status', 'dismissed')->count());
        $this->assertSame(1, Bookmark::count());
        $this->assertSame(1, Upvote::count());

        $dataset = json_decode(File::get(database_path('seeders/data/restoran_indonesia_100.json')), true, 512, JSON_THROW_ON_ERROR);
        $expectedSlugs = collect($dataset['restoran'])
            ->map(fn (array $item): string => Str::slug($item['id'].'-'.$item['nama_restoran']))
            ->all();

        $seededPlaces = Place::whereIn('slug', $expectedSlugs)->get();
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
            $this->assertSame(0, $place->total_reviews);
            $this->assertGreaterThanOrEqual(4.0, (float) $place->avg_rating);
        }

        $sadrasa = Place::where('slug', '14-sadrasa-kitchen-bar')->firstOrFail();
        $this->assertEqualsWithDelta(-6.8997795, (float) $sadrasa->latitude, 0.00001);
        $this->assertEqualsWithDelta(107.6175052, (float) $sadrasa->longitude, 0.00001);
        $this->assertSame('images/places/thumb-014.jpg', $sadrasa->cover_image);
    }

    public function test_catalog_and_seeded_restaurant_detail_render_with_local_images_and_sample_scores(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $yogyakartaPlace = Place::where('city', 'Yogyakarta')->firstOrFail();
        $this->get('/places?area=Yogyakarta')
            ->assertOk()
            ->assertSee($yogyakartaPlace->name)
            ->assertSee($yogyakartaPlace->cover_image_url, false);

        $this->get("/places/{$yogyakartaPlace->id}")
            ->assertOk()
            ->assertSee($yogyakartaPlace->name)
            ->assertSee($yogyakartaPlace->cover_image_url, false)
            ->assertSee($yogyakartaPlace->google_maps_url, false);

        $showcase = Place::where('slug', 'kopi-selasar-cimahi')->firstOrFail();
        $detail = $this->get("/places/{$showcase->id}")->assertOk();
        $this->assertGreaterThan(0, (float) $detail->viewData('criteriaAverages')['taste']);
        $this->assertSame(2, $detail->viewData('totalReviews'));
    }
}

# Navbar Cleanup, Local Assets & 100-Restaurant Seeder Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Remove duplicate desktop navbar links (`Tersimpan`, `Profil`), localize all restaurant/menu photos into `public/images/places/` with zero external internet URLs, add `Place` image URL resolution, and seed all 100 Indonesian restaurants with initial multi-criteria reviews via `RestaurantCatalogSeeder`.

**Architecture:** Save 53 verified downloaded photos in Git-tracked `public/images/places/` + normalized `database/seeders/data/restoran_indonesia_100.json` (zero runtime dependency on untracked `ratingly-web/` or internet), centralize image URL resolution in `Place::resolveImageUrl()` for views, simplify desktop `<nav>` in `layouts/app.blade.php`, and seed 100 restaurants idempotently in `RestaurantCatalogSeeder`.

**Tech Stack:** Laravel 11, PHP 8.2+, Blade + Tailwind CSS + Vite, PHPUnit, Laravel Pint.

**Spec:** [2026-12-15-navbar-and-restaurant-seeder-design.md](../../specs/2026-12-15-navbar-and-restaurant-seeder-design.md)

## Global Constraints

- Do not modify `database/migrations/*`, `database/seeders/RatingLySeeder.php`, or untracked `ratingly-web/`.
- Zero `http://` / `https://` image URLs in `database/seeders/data/restoran_indonesia_100.json` or seeded `places` rows.
- `PlaceService`, `Place`, `RestaurantCatalogSeeder`: clean methods `<= 30` lines, Pint compliant, zero Blade DB queries.

## Review Focus

- Navbar regression vs mobile accessibility: authenticated desktop `<nav>` must show only `Beranda` and `Katalog`, while dropdown menu and mobile drawer retain `Tersimpan` and `Profil`.
- Deletion safety on shared seed images: deleting a seeded place whose `cover_image` / `gallery` starts with `images/` must NOT delete shared files from `public/images/places/`.
- Migration length safety: `operational_hours` (both `array` and `string` formats from JSON) must normalize safely to `<= 100` chars, `price_range` `<= 30`, `phone` `<= 30`.
- Idempotency & seeded integrity: running `DatabaseSeeder` twice creates no duplicate places/categories/reviews, and all 100 restaurants have local image paths whose files exist under `public/`.
- Admin image preview compatibility: both uploaded `storage/places/...` files and seeded `public/images/places/...` files must resolve correctly in `admin/places/{index,edit}` and public views.

---

### Task 1: Download Valid Restaurant Photos Locally & Build Normalized JSON Dataset

**Files:**
- Create: `public/images/places/place-01.*` .. `place-53.*`
- Create: `database/seeders/data/restoran_indonesia_100.json`

- [ ] **Step 1: Download all 53 valid unique image URLs from `ratingly-web/restoran_indonesia_100_google_maps.json` into `public/images/places/`**
  Verify MIME (`image/jpeg`, `image/png`, `image/webp`) and minimum size (`> 500` bytes). Deterministically map the 9 blocked/timed-out URLs across the 53 valid local files so every restaurant and menu item maps cleanly to an existing `images/places/place-XX.<ext>` path.
- [ ] **Step 2: Write `database/seeders/data/restoran_indonesia_100.json` and verify asset completeness**
  Assert 100 restaurants, 0 `http` image URLs inside `foto_thumbnail` / `gambar_makanan`, and 100% referenced local files exist under `public/`.
- [ ] **Step 3: Commit Task 1**
  Commit local image assets and normalized dataset (`assets(places): bundle 53 local culinary images and offline dataset`).

---

### Task 2: Clean Desktop Navbar, Area Labels & Local/Storage `Place` Image URLs

**Files:**
- Modify: `app/Models/Place.php`
- Modify: `app/Services/PlaceService.php`
- Modify: `resources/views/layouts/app.blade.php`
- Modify: `resources/views/places/index.blade.php`
- Modify: `resources/views/places/partials/filter-panel.blade.php`
- Modify: `resources/views/home.blade.php`
- Modify: `resources/views/places/partials/place-card.blade.php`
- Modify: `resources/views/places/show.blade.php`
- Modify: `resources/views/admin/places/{index,edit}.blade.php`
- Modify: `tests/Feature/MemberInteractionTest.php`, `tests/Feature/PlaceModuleTest.php`

**Interfaces:**
- Produces: `Place::resolveImageUrl(?string $path): ?string`, `$place->cover_image_url`, `$place->gallery_urls`, streamlined desktop `<nav>` (without `Tersimpan`/`Profil` links).

- [ ] **Step 1: Write RED tests for navbar deduplication and `Place` local vs storage image resolution**
  Add assertions in `MemberInteractionTest` (`test_authenticated_desktop_navbar_omits_duplicate_bookmarks_and_profile_links`) and `PlaceModuleTest` (`test_place_resolves_local_public_images_and_protects_them_on_delete`).
- [ ] **Step 2: Run tests to verify RED failures**
  Run: `php artisan test tests/Feature/MemberInteractionTest.php tests/Feature/PlaceModuleTest.php`
- [ ] **Step 3: Update `Place.php`, `PlaceService.php`, `layouts/app.blade.php`, catalog labels & views to use `cover_image_url` / `gallery_urls`**
- [ ] **Step 4: Run tests + Pint + Vite check (GREEN) and commit Task 2**

---

### Task 3: Build & Verify Idempotent `RestaurantCatalogSeeder` (100 Restaurants + Reviews)

**Files:**
- Create: `database/seeders/RestaurantCatalogSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`
- Create: `tests/Feature/RestaurantCatalogSeederTest.php`

**Interfaces:**
- Produces: Idempotent `RestaurantCatalogSeeder::run()` importing 100 Indonesian restaurants (`database/seeders/data/restoran_indonesia_100.json`), normalized fields (`operational_hours` <= 100 chars, categories, menu descriptions, city coordinates), and 1–2 seeded weighted reviews + `MultiCriteriaScore` per place.

- [ ] **Step 1: Write failing `tests/Feature/RestaurantCatalogSeederTest.php` (RED)**
  Assert `php artisan db:seed` (and running `DatabaseSeeder` twice) yields >= 100 places across 13 cities, every seeded restaurant has existing local `public/` files for `cover_image` and all `gallery` items with zero `http` strings, valid `avg_rating` and `total_reviews > 0`, and `GET /places` & `GET /places/{id}` render cleanly.
- [ ] **Step 2: Run `RestaurantCatalogSeederTest` to observe FAIL (RED)**
- [ ] **Step 3: Implement `RestaurantCatalogSeeder.php` (`<= 180` lines, clean helper methods `<= 30` lines) & call it from `DatabaseSeeder.php`**
- [ ] **Step 4: Run full verification suite (`php artisan test`, `pint --test`, `npm run build`, local `php artisan db:seed` check) and commit Task 3**

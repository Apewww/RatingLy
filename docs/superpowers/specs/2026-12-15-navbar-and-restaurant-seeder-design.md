# Navbar Cleanup, Local Assets & 100-Restaurant Seeder Specification

**Date:** 2026-12-15
**Branch:** `feat/navbar-cleanup-and-restaurant-seeder` (cut from `development` at `6b26f16`)
**Target Merge Base:** `development`

## 1. Objectives

1. **Remove redundant desktop navbar links (`layouts/app.blade.php`):** Authenticated users already have `Profil & Ulasan Saya` and `Tempat Tersimpan` inside the top-right user dropdown (`hidden sm:block`). Removing `Tersimpan` and `Profil` from desktop `<nav class="hidden md:flex">` leaves only `Beranda` and `Katalog`, while retaining `Tersimpan` and `Profil` inside the mobile drawer (`md:hidden`) for `< 640px` viewports where the dropdown is hidden. Update catalog area labels to reflect nationwide Indonesian coverage.
2. **Make all seeded restaurant images 100% local:** Download all 53 valid unique images from `ratingly-web/restoran_indonesia_100_google_maps.json` into tracked `public/images/places/`, map the 9 blocked/timed-out URLs deterministically across those 53 downloaded real culinary/restaurant photos, and store the normalized local JSON under `database/seeders/data/restoran_indonesia_100.json`.
3. **Unified local + storage image resolution (`Place` model & `PlaceService`):** Add `Place::resolveImageUrl(?string $path)` plus `cover_image_url` / `gallery_urls` accessors so public and admin views serve `images/...` via `asset()` and uploaded `places/...` via `asset('storage/...')`. Protect `images/...` paths in `PlaceService::deleteStoredFile()` so deleting a seeded place does not erase shared seed assets.
4. **Seed 100 restaurants with initial weighted reviews (`RestaurantCatalogSeeder`):** Preserve `RatingLySeeder.php` untouched, create `RestaurantCatalogSeeder.php` (called from `DatabaseSeeder.php`), import all 100 places idempotently (with normalized `operational_hours` <= 100 chars, category mapping, `menu_makanan` highlight in description, and city coordinates), and create 1–2 initial reviews (`verified` `1.5x` + `unverified` `1.0x`) + `MultiCriteriaScore` per place when no reviews exist yet, followed by accurate weighted place score calculation.

## 2. Constraints (`AGENTS.md` & `PRD.md`)

- Do not alter `database/migrations/*`, `database/seeders/RatingLySeeder.php`, or untracked `ratingly-web/`.
- Controllers `<= 100` lines, Services `<= 200` lines, methods `<= 30` lines; zero DB queries inside `.blade.php`; Lucide SVG icons only; zero external internet image URLs in seeded DB rows.
- Every task must be covered by Feature Tests, pass Laravel Pint (`pint --test`), and build cleanly with Vite (`npm run build`).

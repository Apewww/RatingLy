# Cross-Module Integration & Remaster Design Specification (RatingLy)

**Date:** 2026-12-15
**Integration Branch:** `feat/integrate-all-modules` (cut from `development` at `33983e4`)
**Target Merge Base:** `development`
**Superseded Open PRs:** PR #16 (`origin/feat/reqi`), PR #13 (`origin/ui-orang2-remake/Remastered`), PR #14 (`origin/fix/modul-2-place-ui-and-crud`)

---

## 1. Problem Statement & Architectural Goal

Three parallel team PRs (`#16`, `#13`, `#14`) implement Modul 5 (Admin & Member UI), Modul 3 (Catalog & Filter), and Modul 2 (Place CRUD & Profile) against `development`, but introduce cross-module conflicts and `AGENTS.md` / `PRD.md` violations if merged raw:

1. **Duplicate frontend pipelines:** PR #16 introduces static `public/css/admin-ratingly.css`, `public/js/admin-icons.js`, CDN `unpkg.com/lucide`, and overwrites Modul 4 views already finalized on `development` (`33983e4`). PR #13 uses a standalone 1,446-line HTML shell without `@extends('layouts.app')`. PR #14 adds an isolated `admin/places/layout.blade.php`.
2. **Backend/Schema mismatches:** PR #14's `PlaceService` and Form Requests reference non-existent `open_hours` and `$place->photos()` instead of the real schema (`operational_hours`, `phone`, `cover_image`, `gallery`, `facilities`, `latitude`, `longitude`). PR #13 replaces `PlaceController` Eloquent logic with raw `DB::table`, hardcodes cities/facilities, and deletes `home()` and `bookmark()`.
3. **`AGENTS.md` Clean Code violations:** PR #16's `PlaceController` grows to 133 lines (> 100-line controller hard limit), recomputes place scores inline inside `show()` (including `pending` reviews instead of calling `RatingCalculationService::summarizePlaceScores()`), and leaves Unicode `★` symbols in 5 Blade views instead of Lucide SVG icons.

**Goal:** Unify and fix all 3 PRs cleanly into a single cohesive codebase on `feat/integrate-all-modules` using **Approach A**: one unified Vite + Tailwind CSS + shadcn token + Alpine.js + npm `lucide` stack, strict `AGENTS.md` size/layer boundaries, full alignment with the existing DB migrations, and comprehensive Feature Test verification.

---

## 2. Global Technical Constraints (`AGENTS.md` & `PRD.md`)

- **No new database migrations** altering frozen core tables; no changes to `database/seeders/RatingLySeeder.php`.
- **Untracked workspace isolation:** `ratingly-web/` remains untracked and untouched.
- **Frozen Modul 4 baseline preserved:** `ReviewController`, `RatingCalculationService`, `StoreReviewRequest`, `UpdateReviewRequest`, `UploadReceiptRequest`, `components/rating-slider.blade.php`, `components/review-list.blade.php`, `reviews/*`, and `ReviewSubmissionTest` retain their behavior from `development` (`33983e4`).
- **Hard Code Size Limits:**
  - Controller class: `<= 100` lines (target `<= 80`). Zero `$request->validate(...)`; use Form Requests for validated writes.
  - Service class: `<= 200` lines (target `<= 150`). All weighted rating math, transactions, and file storage live in Services.
  - Method / Function: `<= 30` lines; parameters `<= 3`; nesting `<= 2` levels.
- **UI Standards:** Vite bundle only (`@vite(['resources/css/app.css', 'resources/js/app.js'])`), Tailwind tokens (`#FAFAFA`, `#FFFFFF`, `#E4E4E7`, `#09090B`, `#52525B`, `#B84A27`), Geist + Geist Mono fonts, Lucide SVG icons (`<i data-lucide="...">`), zero Unicode emojis/symbols (`★`) in UI controls/labels, zero Eloquent/DB queries inside `.blade.php`.
- **Verification:** `npm run build`, `php artisan test` (including Modul 2, 3, 4, 5 coverage), and `php vendor/bin/pint --test` on all modified/created PHP files.

---

## 3. Section-by-Section Architecture Design

### 3.1 Frontend Foundation & Layout Unification
- **Shared CSS (`resources/css/app.css`) & JS (`resources/js/app.js`):**
  - Merge `.admin-sidebar-desktop`, `.hero-dot-grid`, `.font-mono-tabular`, and `.shadcn-slider` rules from PR #16 cleanly into `resources/css/app.css`.
  - Keep `resources/js/app.js` bundled `lucide` icon renderer (`MutationObserver` + Alpine initialization).
  - Exclude/remove `public/css/admin-ratingly.css`, `public/js/admin-icons.js`, and all `<script src="https://unpkg.com/lucide...">` CDN tags.
- **Brand Logo Component (`resources/views/components/ratingly-logo.blade.php` & `components/admin/logo.blade.php`):**
  - Provide `<x-ratingly-logo />` as the single SVG brand mark component and have `<x-admin.logo />` wrap/delegate to it (zero duplicated SVG paths).
- **Public & Admin Layouts (`resources/views/layouts/app.blade.php`, `layouts/admin.blade.php`):**
  - Upgrade `layouts/app.blade.php` on `development` to include the PR #16 editorial navbar, profile/role dropdown, `@hasSection('full_width')` support, multi-column footer, `1.5x` weight transparency modal (`@open-formula.window`), and toast container `<x-admin.toast />`, while preserving `@vite(['resources/css/app.css', 'resources/js/app.js'])` and `<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js">` compatibility without CDN Lucide.
  - Include `layouts/admin.blade.php` and `components/admin/{badge,criteria-meter,empty-state,logo,modal,search-bar,sidebar-nav,stat-card,toast}.blade.php` using Vite Tailwind + Lucide.
- **Unicode Symbol Cleanup:** Replace all literal `★` characters in `home.blade.php`, `admin/dashboard.blade.php`, `admin/moderation/index.blade.php`, `places/show.blade.php`, and `profile/index.blade.php` with `<i data-lucide="star" ...>`.

### 3.2 Modul 5: Admin Moderation, Reports & Auth/Member UI (from PR #16)
- **Backend Models & Services:**
  - `app/Models/Review.php`: keep `development` baseline + add `scopeUnverified()` and `scopeSearch(string $keyword)`.
  - `app/Models/Report.php`: keep `development` baseline + add `scopeSearch(string $keyword)`.
  - `app/Services/ModerationService.php`: adopt PR #16 features (`getSidebarCounts()`, `getAllReviews()`, `getReviewStatusCounts()`, `getReports()`, `restoreReview()`, `top_places` dashboard metric) while refactoring any method > 30 lines so total class length stays `<= 180` lines.
  - `app/View/Composers/AdminSidebarComposer.php` + `app/Providers/AppServiceProvider.php`: compose `layouts.admin` sidebar counts cleanly (removing need for Blade queries).
- **Controllers, Form Requests & Routes:**
  - `app/Http/Requests/Admin/DismissReportRequest.php`: validate `action_taken`.
  - `app/Http/Controllers/Admin/ModerationController.php` (`<= 85` lines) & `Admin/ReportController.php` (`<= 50` lines).
  - `routes/web.php` (inside `// ==== Modul 5 ====`: add `admin.reviews.index`, `admin.reviews.restore` with `->withTrashed()`, move `admin.reviews.takedown` inside `/admin`, add `->withTrashed()` on `admin.moderation.show`).
- **Views & Tests:**
  - Adopt `admin/{dashboard,moderation/index,moderation/show,reports/index,reviews/index}.blade.php`, `home.blade.php`, `auth/{login,register}.blade.php`, `bookmarks/index.blade.php`, `profile/index.blade.php`, `components/{upvote-button,report-modal}.blade.php` (all using Vite + Lucide, zero Unicode stars, preserving Modul 4 upvote/report interactions).
  - Adopt expanded `tests/Feature/AdminModerationTest.php` covering pending queue search, review archive + soft-delete restore + rating recalculation, and report dismiss/takedown.

### 3.3 Modul 3: Catalog & Multi-Criteria Filter (PR #13 + PR #16 Combined)
- **Backend Architecture (`PlaceFilterService` & `PlaceController`):**
  - Move `enrichPlaces()`, dynamic filter option extraction (cities, price ranges, facilities), filtering, sorting, and 12-item `LengthAwarePaginator` pagination into `app/Services/PlaceFilterService.php` (`<= 180` lines, methods `<= 30` lines).
  - Support all filter keys: `q`, `area`, `category` (id or slug), `price_range`, `facilities[]` (matching places possessing all selected facility strings via `array_diff`), `min_wifi`, `min_taste`, `min_ambience`, `min_score`, `only_verified` (`>= 50%`), plus sorts `score_desc` (default), `wifi_desc`, `taste_desc`, `verified_desc`, `latest`. Also populate Eloquent `apply()` / `sortByCriteria()` cleanly or keep explicit service API matching tests.
  - Shrink `app/Http/Controllers/PlaceController.php` to `<= 70` lines containing only `home()` and `index(Request $request)` (keeping `/places/{place}/bookmark` handled by `Member\BookmarkController::toggle` so both HTML redirects and JSON AJAX assertions in `PlaceModuleTest` & `MemberInteractionTest` continue passing).
- **Views (`resources/views/places/index.blade.php`, `places/partials/filter-panel.blade.php`, `places/partials/place-card.blade.php`):**
  - Extend `layouts.app` using clean partials.
  - Provide PR #16's responsive filter sidebar/mobile drawer, active filter chips, grid cards, and `view=table` 4-criteria comparison table, enhanced with PR #13's `facilities[]` checkbox group sourced dynamically from DB places (never hardcoded).
- **Tests (`tests/Feature/CatalogFilterTest.php`):**
  - Verify filtering by keyword, area, category, `facilities[]`, minimum criteria (`min_wifi`, `min_taste`, `min_ambience`), `only_verified`, sorting (`score_desc`, `wifi_desc`, `verified_desc`), `view=table`, 12-per-page pagination, and empty-state rendering.

### 3.4 Modul 2: Place Management & Detail Profile (Fixing PR #14)
- **Schema-Aligned Requests & Service:**
  - `app/Http/Requests/Admin/StorePlaceRequest.php` & `UpdatePlaceRequest.php`: validate real DB columns (`category_id`, `name`, `address`, `city`, `description`, `latitude`, `longitude`, `price_range`, `operational_hours`, `phone`, `facilities.*`, `cover_image` nullable image `jpg,jpeg,png,webp` max 2048, `gallery.*` image `jpg,jpeg,png,webp` max 2048, `remove_gallery.*` on update). Enforce admin authorization via `authorize(): bool`.
  - `app/Services/PlaceService.php` (`<= 180` lines, methods `<= 30` lines):
    - `paginateAdminPlaces(?string $search = null, int $perPage = 12): LengthAwarePaginator`
    - `createPlace(array $data): Place` — handles unique slug, `cover_image` upload to `places/covers`, `gallery` uploads to `places/gallery`, defaults `avg_rating = 0`, `avg_total_score = 0`, `total_reviews = 0`.
    - `updatePlace(Place $place, array $data): Place` — removes checked `remove_gallery` files from `Storage::disk('public')` + filters JSON array, replaces `cover_image` (deleting old file), appends newly uploaded `gallery` photos.
    - `deletePlace(Place $place): void` — deletes `cover_image` and all `gallery` files from `public` disk before deleting the place record inside `DB::transaction`.
- **Skinny Controllers (`Admin\PlaceController` & `PlaceDetailController`):**
  - `app/Http/Controllers/Admin/PlaceController.php` (`<= 75` lines): injects `PlaceService`, uses `StorePlaceRequest` and `UpdatePlaceRequest`, handles `index`, `create`, `store`, `edit`, `update`, `destroy`.
  - `app/Http/Controllers/PlaceDetailController.php` (`<= 65` lines, mapped as `GET /places/{place}` -> `places.show` per `PRD.md §5.2`): injects `RatingCalculationService`, eager-loads `category`, calls `summarizePlaceScores($place)` (so `pending` reviews are excluded and verified weight `1.5x` is centralized), fetches filtered/sorted reviews via `listPlaceReviews($place, $filters, auth()->id())`, computes star distribution over active reviews, and checks `$isBookmarked`.
- **Admin & Detail Views:**
  - Delete standalone `resources/views/admin/places/layout.blade.php` if brought in; keep `admin/places/{index,create,edit}.blade.php` extending `layouts.admin` with Leaflet map coordinate picker, dynamic facilities checkboxes, cover preview, and `remove_gallery[]` deletion checkboxes.
  - Adopt PR #14's remastered `resources/views/places/show.blade.php` extending `layouts.app`, using interactive Alpine photo gallery switcher (`$place->cover_image` + `$place->gallery`), Lucide star icons (replacing any `★`), `summarizePlaceScores()` weighted summary + distribution bars, Leaflet location map, and `@include('components.review-list', ...)` respecting Modul 4's filter/sort & upvote/report UI.
- **Tests (`tests/Feature/PlaceModuleTest.php`):**
  - Keep all 4 existing tests passing and add coverage for: admin updating place (including `remove_gallery[]` and cover replacement), admin deleting place (removing stored files), non-admin forbidden from `/admin/places`, and `GET /places/{place}` excluding `pending` review scores from `criteriaAverages` / `overallRating`.

---

## 4. Integration Execution & Merge Flow

1. Implement cleanly in ordered tasks on `feat/integrate-all-modules` using TDD / failing-test-first where adding new behavior or fixing bugs.
2. Run verification suite:
   - `npm run build`
   - `php artisan test`
   - `php vendor/bin/pint --test` on all modified/created PHP files (plus manual check of method/controller/service line counts and Blade query scan).
3. Push `feat/integrate-all-modules`, open PR targeting `development`, merge to `development`, and close superseded PRs `#13`, `#14`, and `#16` with links referencing the merged integration PR. `main` and `ratingly-web/` remain untouched.

# Cross-Module Integration & UI/Backend Synchronization Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Integrate and fix PR #16 (`origin/feat/reqi`), PR #13 (`origin/ui-orang2-remake/Remastered`), and PR #14 (`origin/fix/modul-2-place-ui-and-crud`) onto `feat/integrate-all-modules` (cut from `development` at `33983e4`) with a single Vite Tailwind + shadcn + Lucide UI stack, schema-aligned backend services, and full Feature Test coverage.

**Architecture:** Preserve `development`'s Vite frontend foundation and Modul 4 backend/UI (`33983e4`) as baseline, merge Modul 5 Admin + Member views onto Vite/Lucide without CDN or static script duplicates, extract catalog enrichment/pagination from `PlaceController` into `PlaceFilterService` (`AGENTS.md` size limits) with dynamic `facilities[]` filtering, and align Modul 2 (`PlaceService`, Form Requests, `Admin\PlaceController`, `PlaceDetailController`, `places/show`) to real DB columns and `RatingCalculationService::summarizePlaceScores()`.

**Tech Stack:** Laravel 11, PHP 8.2+, Blade + Alpine.js, Tailwind CSS v3 + shadcn editorial palette, `lucide` npm (bundled via Vite), Leaflet.js, PHPUnit (`php artisan test`), Laravel Pint, Vite.

**Spec:** [docs/superpowers/specs/2026-12-15-cross-module-integration-design.md](../../superpowers/specs/2026-12-15-cross-module-integration-design.md)

## Global Constraints

- Do not add migrations modifying frozen tables or touch `database/seeders/RatingLySeeder.php` or untracked `ratingly-web/`.
- Preserve Modul 4 files (`ReviewController`, `RatingCalculationService`, `StoreReviewRequest`, `UpdateReviewRequest`, `UploadReceiptRequest`, `components/rating-slider.blade.php`, `components/review-list.blade.php`, `reviews/*`, `ReviewSubmissionTest`) without regression.
- Size limits (`AGENTS.md`): Controller `<= 100` lines (target `<= 80`), Service `<= 200` lines (target `<= 150`), method `<= 30` lines, parameters `<= 3`, nesting `<= 2`.
- No `$request->validate(...)` inside Controllers; no Eloquent/DB queries inside `.blade.php`.
- UI assets: Vite bundle only (`resources/css/app.css`, `resources/js/app.js`), Lucide SVG (`<i data-lucide="...">`), zero Unicode emojis/symbols (`★`) in Blade controls/labels, zero `public/css/admin-ratingly.css` / `public/js/admin-icons.js` / `unpkg.com/lucide`.

## Review Focus

- Pending review exclusion on place detail: `GET /places/{place}` (`PlaceDetailController::show`) must call `RatingCalculationService::summarizePlaceScores()` so `pending` review scores do not alter `criteriaAverages` or `overallRating`.
- Multi-facility catalog filtering & empty states: `GET /places` with `facilities[]`, minimum criteria sliders, `only_verified`, `view=table`, and zero-match filters must return `200 OK` without N+1 queries or SQL errors.
- Admin place media lifecycle & authorization: non-admin requests to `/admin/places*` return `403`; updating with `remove_gallery[]` and new `cover_image` deletes removed files from `public` disk; deleting a place cleans up `cover_image` and all `gallery` files.
- Anti-N+1 & Modul 4 contract stability: `/places/{place}/reviews` and `/places/{place}` must preserve upvote active state, owner edit/reset rules, and `ReviewSubmissionTest` assertions.
- Asset & icon hygiene: zero `★` literals, zero CDN `unpkg.com/lucide`, zero references to removed static admin assets across `resources/views/`, and `npm run build` exits 0.

---

### Task 1: Unify Vite Frontend Assets, Logo & Shared Layouts

**Files:**
- Modify: `resources/css/app.css`
- Modify: `resources/views/layouts/app.blade.php`
- Create: `resources/views/layouts/admin.blade.php`
- Create: `resources/views/components/ratingly-logo.blade.php`
- Create: `resources/views/components/admin/{badge,criteria-meter,empty-state,logo,modal,search-bar,sidebar-nav,stat-card,toast}.blade.php`
- Ensure absent/removed: `public/css/admin-ratingly.css`, `public/js/admin-icons.js`

**Interfaces:**
- Produces: `<x-ratingly-logo :compact="false" size="md" :inverted="false" />`, `<x-admin.logo />` wrapping it, `@extends('layouts.app')` (supporting `@section('full_width')` and `@section('content')`, plus `@open-formula.window` & `<x-admin.toast />`), `@extends('layouts.admin')` (consuming `$sidebarPendingReviewsCount`, `$sidebarPendingReportsCount`, `$sidebarTotalPlacesCount`, `$sidebarTotalReviewsCount` safely via defaults if composer not yet wired), and `<x-admin.*>` UI primitives.

- [ ] **Step 1: Update `resources/css/app.css` with shared editorial, slider, hero grid, and desktop admin sidebar styles**
  Merge `.admin-sidebar-desktop` and `.hero-dot-grid` rules from `origin/feat/reqi:public/css/admin-ratingly.css` into `resources/css/app.css` alongside existing `.font-mono-tabular`, `.shadcn-slider`, and `.card-editorial`. Verify `tailwind.config.js` includes `'./storage/framework/views/*.php'`, `'./resources/**/*.blade.php'`, `'./resources/**/*.js'`.

- [ ] **Step 2: Create unified `resources/views/components/ratingly-logo.blade.php` and `resources/views/components/admin/` components**
  Create `components/ratingly-logo.blade.php` (shared brand SVG mark) and copy `badge`, `criteria-meter`, `empty-state`, `modal`, `search-bar`, `sidebar-nav`, `stat-card`, `toast` from `origin/feat/reqi:resources/views/components/admin/`. Implement `components/admin/logo.blade.php` delegating directly to `<x-ratingly-logo :compact="$compact" :size="$size" :inverted="$inverted" {{ $attributes }} />`.

- [ ] **Step 3: Upgrade `resources/views/layouts/app.blade.php` and add `resources/views/layouts/admin.blade.php`**
  Adopt PR #16's editorial navbar, `@hasSection('full_width')` main wrapper, editorial footer, `1.5x` weight formula modal, and toast stack in `layouts/app.blade.php` using `@vite(['resources/css/app.css', 'resources/js/app.js'])` and Alpine CDN (removing `public/css/admin-ratingly.css`, `public/js/admin-icons.js`, and `unpkg.com/lucide`). Create `layouts/admin.blade.php` from `origin/feat/reqi` wired to `@vite(['resources/css/app.css', 'resources/js/app.js'])` and Alpine CDN (no static CSS/JS or CDN Lucide), with safe `?? 0` fallbacks on sidebar count variables.

- [ ] **Step 4: Verify frontend build and clean asset scan**
  Run: `npm run build` and check `git grep -n -E 'unpkg\.com/lucide|admin-ratingly\.css|admin-icons\.js' resources/`
  Expected: `npm run build` exits 0 (`public/build/manifest.json` updated), `git grep` finds 0 matches.

- [ ] **Step 5: Commit Task 1**
  Run: `git add package.json tailwind.config.js resources/css/app.css resources/views/layouts/ resources/views/components/` and `git commit -m "chore(ui): unify Vite Tailwind, logo, and shared layouts across modules"`

---

### Task 2: Integrate Modul 5 Admin Moderation, Reports & Auth/Member Views

**Files:**
- Modify: `app/Models/Review.php`, `app/Models/Report.php`, `app/Providers/AppServiceProvider.php`, `routes/web.php`
- Create: `app/View/Composers/AdminSidebarComposer.php`, `app/Http/Requests/Admin/DismissReportRequest.php`, `resources/views/admin/reviews/index.blade.php`
- Modify: `app/Services/ModerationService.php`, `app/Http/Controllers/Admin/ModerationController.php`, `app/Http/Controllers/Admin/ReportController.php`
- Modify: `resources/views/admin/{dashboard,moderation/index,moderation/show,reports/index}.blade.php`
- Modify: `resources/views/home.blade.php`, `resources/views/auth/{login,register}.blade.php`, `resources/views/bookmarks/index.blade.php`, `resources/views/profile/index.blade.php`
- Modify: `resources/views/components/{upvote-button,report-modal}.blade.php`
- Test: `tests/Feature/AdminModerationTest.php`

**Interfaces:**
- Produces: `Review::scopeUnverified`, `Review::scopeSearch`, `Report::scopeSearch`, `AdminSidebarComposer` sharing `$sidebarPendingReviewsCount`, `$sidebarPendingReportsCount`, `$sidebarTotalPlacesCount`, `$sidebarTotalReviewsCount` to `layouts.admin`, `ModerationService::getSidebarCounts/getAllReviews/getReviewStatusCounts/getReports/restoreReview`, admin routes `admin.reviews.index`, `admin.reviews.takedown`, `admin.reviews.restore` (`withTrashed`), and `admin.moderation.show` (`withTrashed`).

- [ ] **Step 1: Write/integrate Modul 5 tests first (`tests/Feature/AdminModerationTest.php`)**
  Bring in PR #16's expanded tests in `tests/Feature/AdminModerationTest.php` covering moderation queue filtering/search, invalid status approve/reject guards, missing receipt approve guard, soft-delete takedown & restore + rating recalculation, and report dismiss/takedown.

- [ ] **Step 2: Run `AdminModerationTest` to observe FAIL on unimplemented routes/methods (RED)**
  Run: `php artisan test tests/Feature/AdminModerationTest.php`
  Expected: FAIL (`Route [admin.reviews.index] not defined` / missing methods).

- [ ] **Step 3: Implement Modul 5 backend (Models, Composer, AppServiceProvider, Request, Service, Controllers, Routes)**
  Apply clean implementations matching `origin/feat/reqi` for `Review.php`, `Report.php`, `AdminSidebarComposer.php`, `AppServiceProvider.php`, `DismissReportRequest.php`, `ModerationService.php` (`<= 180` lines), `Admin\ModerationController.php` (`<= 90` lines), `Admin\ReportController.php` (`<= 45` lines), and `routes/web.php` (`// ==== Modul 5 ====`). Confirm `ModerationService`, `ModerationController`, `ReportController` obey `AGENTS.md` size limits (refactor any > 30-line method if needed).

- [ ] **Step 4: Integrate Modul 5 Admin, Home, Auth, Member & Social Views (with Lucide SVG star cleanup)**
  Checkout/write `admin/{dashboard,moderation/index,moderation/show,reports/index,reviews/index}.blade.php`, `home.blade.php`, `auth/{login,register}.blade.php`, `bookmarks/index.blade.php`, `profile/index.blade.php`, and `components/{upvote-button,report-modal}.blade.php` from `origin/feat/reqi`, replacing every literal `★` character in `admin/dashboard.blade.php`, `admin/moderation/index.blade.php`, `home.blade.php`, and `profile/index.blade.php` with `<i data-lucide="star" class="w-3 h-3 text-[#D97706] fill-[#D97706] inline-block align-middle"></i>` (sizing matched to context). Ensure zero Unicode emojis/symbols (`★`) and zero Blade queries.

- [ ] **Step 5: Run tests & Pint on Modul 5**
  Run: `php artisan test tests/Feature/AdminModerationTest.php tests/Feature/MemberInteractionTest.php tests/Feature/ReviewSubmissionTest.php` and `php vendor/bin/pint --test app/Models/Review.php app/Models/Report.php app/Providers/AppServiceProvider.php app/View/Composers/AdminSidebarComposer.php app/Http/Requests/Admin/DismissReportRequest.php app/Services/ModerationService.php app/Http/Controllers/Admin/ModerationController.php app/Http/Controllers/Admin/ReportController.php tests/Feature/AdminModerationTest.php routes/web.php`
  Expected: PASS (all assertions green; Pint clean after fixing any style issues).

- [ ] **Step 6: Commit Task 2**
  Stage Modul 5 files cleanly and commit: `feat(modul-5): integrate moderation archive, report workflow, and member/admin UI`

---

### Task 3: Integrate Modul 3 Catalog, Multi-Criteria & Facility Filters

**Files:**
- Modify: `app/Services/PlaceFilterService.php`
- Modify: `app/Http/Controllers/PlaceController.php`
- Create: `resources/views/places/partials/{filter-panel,place-card}.blade.php`
- Modify: `resources/views/places/index.blade.php`
- Create: `tests/Feature/CatalogFilterTest.php`

**Interfaces:**
- Consumes: `PlaceFilterService` (`getCatalogListing(array $filters, string $sort, string $url, array $query): array` or explicit `buildCatalogData(Request $request): array`, `enrichPlaces(Collection $places): Collection`, `filterCollection(Collection $places, array $filters): Collection`, `sortCollection(Collection $places, string $criteria): Collection`, `apply(Builder $query, array $filters): Builder`, `sortByCriteria(Builder $query, string $criteria): Builder`).
- Produces: Slim `PlaceController` (`<= 70` lines) handling `home()` and `index(Request $request)` with dynamic `$areas`, `$priceRanges`, `$availableFacilities`, `$bookmarkedIds`, `$displayMode`, `$totalPlacesCount`, paginated `$places` (12/page).

- [ ] **Step 1: Write failing `tests/Feature/CatalogFilterTest.php` (RED)**
  Write feature tests verifying:
  - `test_catalog_filters_by_keyword_area_category_and_price_range`
  - `test_catalog_filters_by_multi_criteria_thresholds_and_verified_majority`
  - `test_catalog_filters_by_multiple_facilities_and_renders_table_view`
  - `test_catalog_sorts_by_wifi_score_and_handles_empty_results_cleanly`
  - `test_catalog_paginates_12_places_per_page`

- [ ] **Step 2: Run `CatalogFilterTest` to observe failures (RED)**
  Run: `php artisan test tests/Feature/CatalogFilterTest.php`
  Expected: FAIL (`facilities[]` filter / missing views / `totalPlacesCount` / `view=table` assertions fail).

- [ ] **Step 3: Refactor `app/Services/PlaceFilterService.php` (`<= 180` lines) and `app/Http/Controllers/PlaceController.php` (`<= 70` lines)**
  - In `PlaceFilterService.php`: extract helper methods (`<= 30` lines each) for `matchesKeyword`, `matchesCriteriaThresholds`, `matchesFacilities` (`facilities[]` requires ALL checked facilities on `$place->facilities`), `enrichPlaces(Collection $places)` (using active reviews `verified`/`unverified`), `sortCollection()`, `extractFilterOptions()`, `buildHomeData(?int $userId)`, and `buildCatalogData(array $filters, string $sort, int $perPage = 12, array $query = [], ?int $userId = null): array` (plus non-empty Eloquent `apply()` & `sortByCriteria()` scopes so direct Builder callers work too).
  - Refactor `PlaceController.php` down to `<= 70` lines with `home()` and `index(Request $request)` delegating business logic & enrichment to `PlaceFilterService`. Remove dead/unused `show()`/`bookmark()` once Task 4 routes `PlaceDetailController::show` (or keep thin delegation safely between Task 3 and Task 4, then clean in Task 4).

- [ ] **Step 4: Integrate `places/index.blade.php`, `places/partials/filter-panel.blade.php`, and `places/partials/place-card.blade.php`**
  Adopt PR #16's responsive catalog + comparison table UI extending `layouts.app`, adding PR #13's `facilities[]` multi-select checkboxes (sourced dynamically from `$availableFacilities`), active filter chips for `price_range` and `facilities[]`, and Lucide SVG icons only.

- [ ] **Step 5: Run `CatalogFilterTest` and Pint**
  Run: `php artisan test tests/Feature/CatalogFilterTest.php` and `php vendor/bin/pint --test app/Services/PlaceFilterService.php app/Http/Controllers/PlaceController.php tests/Feature/CatalogFilterTest.php`
  Expected: PASS (5/5 tests green; Pint clean).

- [ ] **Step 6: Commit Task 3**
  Stage Modul 3 files and commit: `feat(modul-3): integrate catalog filters, comparison table, and slim PlaceController`

---

### Task 4: Fix & Integrate Modul 2 Place Management CRUD & Detail Profile

**Files:**
- Create: `app/Http/Requests/Admin/StorePlaceRequest.php`, `app/Http/Requests/Admin/UpdatePlaceRequest.php`, `app/Services/PlaceService.php`, `app/Http/Controllers/PlaceDetailController.php`
- Modify: `app/Http/Controllers/Admin/PlaceController.php`, `app/Http/Controllers/PlaceController.php` (remove unused `show`/`bookmark` once moved), `routes/web.php`
- Modify: `resources/views/admin/places/{index,create,edit}.blade.php`, `resources/views/places/show.blade.php` (ensure `resources/views/admin/places/layout.blade.php` is NOT added)
- Modify: `tests/Feature/PlaceModuleTest.php`

**Interfaces:**
- Consumes: `RatingCalculationService::summarizePlaceScores(Place $place)` and `RatingCalculationService::listPlaceReviews(Place $place, array $filters = [], ?int $userId = null)` in `PlaceDetailController::show`.
- Produces: Schema-accurate `PlaceService` (`paginateAdminPlaces`, `createPlace`, `updatePlace`, `deletePlace` operating on `cover_image`, `gallery`, `operational_hours`, `phone`, `latitude`, `longitude`, `facilities`), `StorePlaceRequest`, `UpdatePlaceRequest`, slim `Admin\PlaceController` (`<= 75` lines), slim `PlaceDetailController` (`<= 65` lines), and `places.show` route mapped to `PlaceDetailController::show`.

- [ ] **Step 1: Expand `tests/Feature/PlaceModuleTest.php` FIRST with failing update/delete/auth/pending-exclusion tests (RED)**
  Add tests alongside the 4 existing tests in `PlaceModuleTest.php`:
  - `test_non_admin_cannot_access_admin_place_management` (`403` for member on `GET /admin/places`, `POST /admin/places`)
  - `test_admin_can_update_place_replace_cover_and_remove_gallery_photos` (uploads initial cover + 2 gallery photos, updates with `remove_gallery` for 1st gallery + new cover + 1 new gallery, verifies old cover & removed gallery deleted from `Storage::disk('public')` and remaining/new gallery persisted)
  - `test_admin_can_delete_place_and_clean_stored_images` (`DELETE /admin/places/{id}` deletes DB row + cover + gallery files)
  - `test_place_detail_excludes_pending_reviews_from_weighted_criteria_summary` (1 verified rating 5.0 + 1 pending rating 1.0 -> verified percentage 100%, pending not mixed into weighted overall/criteria)

- [ ] **Step 2: Run `PlaceModuleTest` to observe failures (RED)**
  Run: `php artisan test tests/Feature/PlaceModuleTest.php`
  Expected: FAIL on new tests (e.g. `remove_gallery` not supported yet, old cover not deleted, or pending review included in `PlaceController::show`).

- [ ] **Step 3: Implement `StorePlaceRequest`, `UpdatePlaceRequest`, `PlaceService` (`<= 180` lines), `Admin\PlaceController` (`<= 75` lines), `PlaceDetailController` (`<= 65` lines) & `routes/web.php`**
  - Validate real columns (`category_id`, `name`, `address`, `city`, `description`, `latitude`, `longitude`, `price_range`, `operational_hours`, `phone`, `facilities.*`, `cover_image` nullable image `jpg,jpeg,png,webp` max 2048, `gallery.*`, `remove_gallery.*` on update).
  - Write `PlaceService.php` cleanly using `DB::transaction`, `Storage::disk('public')`, unique slug generator, and private helpers (`<= 30` lines/method).
  - Inject `PlaceService` into `Admin\PlaceController.php` (`<= 75` lines).
  - Implement `PlaceDetailController::show(Request $request, Place $place)` calling `RatingCalculationService::summarizePlaceScores($place)` + `listPlaceReviews($place, $request->only(['status', 'sort']), auth()->id())`, computing star distribution over active reviews (`verified`, `unverified`), checking `$isBookmarked`, and passing `$place`, `$reviews`, `$totalReviews`, `$verifiedCount`, `$verifiedPercentage`, `$criteriaAverages`, `$ratingDistribution`, `$isBookmarked`, `$activeStatus`, `$activeSort` to `places.show`.
  - Update `routes/web.php` line for `places.show` to `[PlaceDetailController::class, 'show']`, and trim unused `show()`/`bookmark()` methods from `App\Http\Controllers\PlaceController`.

- [ ] **Step 5: Integrate `admin/places/{index,create,edit}.blade.php` and `places/show.blade.php`**
  - Adopt PR #16's `admin/places/{index,create,edit}.blade.php` extending `layouts.admin` (preserving Tailwind/shadcn tokens, Leaflet map picker, facility checkboxes, `cover_image` preview, `remove_gallery[]` UI, plus clear inline validation errors from Form Requests).
  - Adopt PR #14's remastered `resources/views/places/show.blade.php` extending `layouts.app`, using Alpine photo gallery switcher, `$summary`/`$criteriaAverages`, weighted `1.5x` sidebar badge, Leaflet map, zero Unicode `★` (replace `{{ $star }}★` with Lucide `star` icon), and `@include('components.review-list', ['reviews' => $reviews, 'place' => $place, 'activeStatus' => $activeStatus, 'activeSort' => $activeSort])`.

- [ ] **Step 6: Run `PlaceModuleTest` and Pint**
  Run: `php artisan test tests/Feature/PlaceModuleTest.php` and `php vendor/bin/pint --test app/Http/Requests/Admin/StorePlaceRequest.php app/Http/Requests/Admin/UpdatePlaceRequest.php app/Services/PlaceService.php app/Http/Controllers/Admin/PlaceController.php app/Http/Controllers/PlaceDetailController.php app/Http/Controllers/PlaceController.php tests/Feature/PlaceModuleTest.php routes/web.php`
  Expected: PASS (8/8 tests green; Pint clean).

- [ ] **Step 7: Commit Task 4**
  Stage Modul 2 files cleanly and commit: `feat(modul-2): align PlaceService, FormRequests, PlaceDetailController, and remastered views`

---

### Task 5: Full-Repo Verification, Clean Code Audit, Review & Branch Finalization

**Files:**
- Audit all modified/added `.php` and `.blade.php` files across `development..HEAD`.

- [ ] **Step 1: Audit `AGENTS.md` size limits, Blade queries, and banned asset/symbol checks**
  Run PowerShell checks verifying:
  1. Line counts of every modified/created Controller (`<= 100`) and Service (`<= 200`).
  2. Zero `::where`, `::count`, `DB::` in `resources/views/`.
  3. Zero `★` Unicode stars or emoji controls (`[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]`) in `resources/views/`.
  4. Zero `unpkg.com/lucide`, `admin-ratingly.css`, `admin-icons.js`, or `admin/places/layout` references anywhere in `resources/` or `public/`.
  5. `git status` confirms `ratingly-web/` untouched and not staged.

- [ ] **Step 2: Run Laravel Pint check across all touched PHP files**
  Run `php vendor/bin/pint --test` on every PHP file touched across Tasks 1–4.
  Expected: PASS (`0` style issues).

- [ ] **Step 3: Run `npm run build` and full `php artisan test`**
  Run: `npm run build` and `php artisan test`
  Expected: `npm run build` exits 0; all PHPUnit feature + unit tests pass with 0 skips/failures.

- [ ] **Step 4: Independent Code Review & Fix Pass (if needed)**
  Run fresh review via subagent (`self`) inspecting `git diff development..HEAD`, spec compliance, and Review Focus items. Fix any Critical/Important findings with TDD before final commit, then re-run `npm run build`, `php artisan test`, and Pint.

- [ ] **Step 5: Push, Create Integration PR to `development`, Merge, and Close PR #13/#14/#16**
  Push `feat/integrate-all-modules` (or execute via user terminal/GitHub browser session), open PR targeting `development`, merge cleanly to `development`, verify `development` test state, and close superseded PRs #13, #14, and #16 referencing the merged integration PR.

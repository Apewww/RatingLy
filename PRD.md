# PRD — RatingLy

**Product Requirements Document · Platform Aggregator Ulasan Tempat & Kuliner Multi-Kriteria**

| Field | Isi |
| :--- | :--- |
| Produk | **RatingLy** (nama dokumen akademik lama: *Sistem Informasi Ulasin*) |
| Mata kuliah | Implementasi Perangkat Lunak (IPL) — Tugas Besar, Kelompok 4, Informatika C |
| Versi dokumen | 1.0 |
| Tanggal | 30 November 2026 |
| Pemilik produk | Kelompok 5 |
| Anggota Kelompok 4 | Rafly Anggara Putra, Febrian Firmansyah, Diden Diki Gustiar, Reqi Fauzan, Muhammad Ridwan Fauzi |
| Repo | `github.com/Apewww/RatingLy` (publik) |
| Domain live | `https://ratingly.raflylabs.com` (auto-deploy dari branch `production`) |
| Acuan | `SDD_RatingLy_Tugas_Besar_IPL` (30 Nov 2026), `SRS Sistem Informasi RatingLy` |
| Audiens dokumen | 5 anggota kelompok **dan AI coding agent** yang bekerja paralel |

> Dokumen ini adalah **single source of truth** untuk semua agent. Jika ada perbedaan antara PRD ini dan dokumen akademik (SRS/SDD), **PRD ini yang menang** (lihat §13 Perbedaan & Keputusan).

---

## 1. Deskripsi Project

**RatingLy** adalah aplikasi web agregator ulasan tempat makan dan spot nongkrong yang menilai tempat dari **4 kriteria terpisah**, bukan satu bintang rata-rata. Target awal: mahasiswa dan pekerja lepas (*freelancer*) di Cimahi/Bandung yang butuh tempat kerja nyaman, murah, dan ada colokan.

Masalahnya: ulasan tempat kuliner yang ada sekarang menilai tempat dengan satu angka saja, sehingga tidak ketahuan apakah tempat itu enak tapi tanpa Wi-Fi, atau Wi-Fi cepat tapi harga mahal. Selain itu ulasan palsu/anonim sulit disaring.

Solusi RatingLy:

1. **Multi-criteria rating** — 4 slider terpisah: Rasa, Suasana, Wi-Fi & Colokan, Nilai Harga.
2. **Verified review** — ulasan yang disertai bukti foto struk pembayaran mendapat bobot lebih tinggi (anti-spam).
3. **Filter multi-kriteria** — cari tempat berdasarkan skor minimum per kriteria (mis. "Wi-Fi ≥ 4.0, ada colokan, harga 15–40k").

---

## 2. Tujuan Project

| # | Tujuan | Indikator keberhasilan |
| :--- | :--- | :--- |
| G1 | Menyediakan rating yang jujur & granular | 4 skor kriteria tersimpan terpisah per ulasan, rata-rata agregat dihitung otomatis |
| G2 | Menekan ulasan palsu | Hanya ulasan berstatus `verified` yang terhitung dengan bobot 1.5× |
| G3 | Mempermudah pemilihan tempat kerja | Filter & pencarian kombinasi kriteria (kategori, Wi-Fi, colokan, harga) mengembalikan hasil < 2 detik |
| G4 | Menjaga komunitas | Ada upvote, bookmark, pelaporan ulasan, dan moderasi admin (takedown) |
| G5 | Memenuhi capaian pembelajaran mata kuliah | 5 modul fungsional selesai, ter-deploy di domain publik, lolos demo + laporan |

**Non-goals (di luar lingkup):** aplikasi mobile native, pemesanan/booking meja, pembayaran online, integrasi peta berbayar, mesin rekomendasi AI/ML, fitur sosial lanjutan (follow/chat).

---

## 3. Pengguna & Hak Akses

| Peran | Deskripsi | Hak akses |
| :--- | :--- | :--- |
| **guest** | Belum punya akun | Jelajah katalog, cari/filter, lihat detail tempat & feed ulasan |
| **member** | Akun terdaftar | Semua hak guest + tulis ulasan, upload struk, upvote, bookmark, laporkan ulasan |
| **admin** | Pengelola | Semua hak member + CRUD tempat, validasi/tolak bukti struk, moderasi ulasan, tangani tiket laporan |

Aturan teknis: kolom `users.role` enum `guest|member|admin`; otorisasi wajib **middleware/policy**, bukan pengecekan tersebar di Blade (`isAdmin()` di model + middleware alias `admin`).

---

## 4. Ruang Lingkup Modul & Pembagian Tugas Kelompok

| Orang & Anggota | Modul | Fokus & Fitur Utama | Status di repo |
| :--- | :--- | :--- | :--- |
| **Orang 1: Rafly Anggara Putra** (`@Apewww`) | **M4 — Review Multi-Kriteria & Pembobotan Struk** | Form & logic ulasan 4 kriteria (slider Alpine.js 1.0–5.0), upload gambar tempat & bukti struk (`review_media`), algoritma pembobotan verified (1.5×) vs unverified (1.0×), komponen list ulasan + Verified Visit Badge | **Selesai** (UI remaster + backend lengkap) |
| **Orang 2: Febrian Firmansyah** (`@pepvri`) | **M3 — Eksplorasi Tempat, Katalog & Filter Multi-Kriteria** | Halaman katalog + pagination 12 item + card responsif, search instan (nama & alamat), filter multi-kriteria (kategori, price range, skor minimum mis. Wi-Fi ≥ 4.0), breakdown 4 kriteria progress bar horizontal di kartu tempat | **Selesai** (termasuk 100 restoran & pagination editorial) |
| **Orang 3: Diden Diki Gustiar** (`@heauriee6367-spec`) | **M2 — Manajemen Data Tempat & Profil Detail** | CRUD tempat Admin (nama, alamat, lat/long, `google_maps_url`, kisaran harga, kategori, jam operasional, fasilitas), upload & manajemen galeri foto utama tempat, halaman profil detail tempat lengkap, re-kalkulasi otomatis `avg_rating` | **Selesai** |
| **Orang 4: Reqi Fauzan** (`@ReqiFauzan`) | **M5 (Admin) — Panel Moderasi Admin & Validasi Struk** | Dashboard admin (pending, total tempat, laporan aktif), antrean audit foto struk vs detail ulasan, Approve (`verified`) / Reject (`unverified`), panel Reported Reviews & aksi Take Down / Dismiss | **Selesai** |
| **Orang 5: Muhammad Ridwan Fauzi** (`@Ridwan3333`) | **M1 & M5 (Member) — Autentikasi & Interaksi Sosial** | Auth lengkap (Registrasi, Login, Logout, Tailwind/Blade), middleware rute (`guest`, `member`, `admin`), halaman profil pengguna, update profil & riwayat ulasan, Upvote (`Helpful`, 1 user 1×), Bookmark tempat favorit, Modal & form Report Review | **Selesai** |

**Urutan pengerjaan yang disarankan (dependency):** Orang 5 (M1) & Orang 3 (M2) jalan paralel terlebih dahulu → lalu Orang 2 (M3) & Orang 1 (M4) → terakhir integrasi Orang 5 (M5 Sosial). Orang 4 (M5 Admin) sudah tersedia di `development`.

---

## 5. Detail Fungsional & Kontrak Fungsi

Notasi status: ✅ sudah ada di repo · ⬜ harus dibuat.
**Nama kelas, method, route, dan file di tabel bawah ini bersifat beku (frozen) — agent dilarang mengarang nama lain.**

### 5.1 Modul 1 — Autentikasi & Profil Pengguna *(Orang 5)*

| Fungsi | Kelas / Method | File | Route | Status |
| :--- | :--- | :--- | :--- | :--- |
| Form login | `AuthController::showLogin` | `app/Http/Controllers/Auth/AuthController.php` | `GET /login` | ✅ |
| Proses login | `AuthController::login` | idem (`LoginRequest`) | `POST /login` | ✅ |
| Validasi login | `LoginRequest` | `app/Http/Requests/Auth/LoginRequest.php` | — | ✅ |
| Logout | `AuthController::logout` | `app/Http/Controllers/Auth/AuthController.php` | `POST /logout` | ✅ |
| Login cepat (demo) | `AuthController::quickLogin` | idem | `POST /quick-login` | ✅ |
| Form registrasi | `AuthController::showRegister` | idem | `GET /register` | ✅ |
| Simpan registrasi | `AuthController::register` | idem (`RegisterRequest`) | `POST /register` | ✅ |
| Validasi registrasi | `RegisterRequest` | `app/Http/Requests/Auth/RegisterRequest.php` | — | ✅ |
| Lihat profil & riwayat ulasan | `Member\ProfileController::index` | `app/Http/Controllers/Member/ProfileController.php` | `GET /profile` | ✅ |
| Update profil | `Member\ProfileController::update` | idem (`UpdateProfileRequest`) | `PUT /profile` | ✅ |
| Validasi update profil | `UpdateProfileRequest` | `app/Http/Requests/UpdateProfileRequest.php` | — | ✅ |
| Cek peran | `User::isAdmin()`, `User::isMember()` | `app/Models/User.php` | — | ✅ |
| Scope peran | `User::scopeRole($q, $role)` | idem | — | ✅ |

Aturan: menggunakan `AuthController` custom (Tailwind + Blade, tanpa menginstal Laravel Breeze tambahan); password wajib di-hash Bcrypt (cast `password => hashed`); `role` default `member`; registrasi maupun `PUT /profile` tidak boleh bisa menetapkan `role=admin`.

### 5.2 Modul 2 — Manajemen Data Tempat & Profil Detail *(Orang 3)*

| Fungsi | Kelas / Method | File | Route | Status |
| :--- | :--- | :--- | :--- | :--- |
| Daftar tempat (admin) | `Admin\PlaceController::index` | `app/Http/Controllers/Admin/PlaceController.php` | `GET /admin/places` | ✅ |
| Form tambah | `Admin\PlaceController::create` | idem | `GET /admin/places/create` | ✅ |
| Simpan tempat + galeri | `Admin\PlaceController::store` | idem | `POST /admin/places` | ✅ |
| Form edit | `Admin\PlaceController::edit` | idem | `GET /admin/places/{place}/edit` | ✅ |
| Update tempat + galeri | `Admin\PlaceController::update` | idem | `PUT /admin/places/{place}` | ✅ |
| Hapus tempat | `Admin\PlaceController::destroy` | idem | `DELETE /admin/places/{place}` | ✅ |
| Halaman Profil Detail Tempat | `PlaceDetailController::show(Place $place)` | `app/Http/Controllers/PlaceDetailController.php` | `GET /places/{place}` (mendukung ID & slug) | ✅ |
| Logika tempat & galeri | `PlaceService::createPlace(array $data): Place` | `app/Services/PlaceService.php` | — | ✅ |
| Logika update tempat | `PlaceService::updatePlace(Place $place, array $data): Place` | idem | — | ✅ |
| Logika hapus tempat | `PlaceService::deletePlace(Place $place): void` | idem | — | ✅ |
| Manajemen foto utama & galeri | `PlaceService::syncGallery` / `storeImage` | idem | — | ✅ |
| Slug unik | `PlaceService::generateUniqueSlug(string $name): string` | idem | — | ✅ |
| Validasi simpan/ubah | `StorePlaceRequest`, `UpdatePlaceRequest` | `app/Http/Requests/Admin/` | — | ✅ |

Aturan: halaman detail tempat (`resources/views/places/show.blade.php`) menampilkan informasi operasional (`operational_hours`), peta lokasi (`latitude`/`longitude` & tautan `google_maps_url` via `$place->maps_url`), fasilitas, galeri foto (`gallery`), dan menyematkan komponen list ulasan milik Orang 1. Re-kalkulasi otomatis `places.avg_rating` wajib memanggil `RatingCalculationService::recalculatePlaceRating($place)` (tidak menduplikasi rumus).

### 5.3 Modul 3 — Eksplorasi Tempat, Katalog & Filter Multi-Kriteria *(Orang 2)*

| Fungsi | Kelas / Method | File | Route | Status |
| :--- | :--- | :--- | :--- | :--- |
| Beranda & katalog + filter | `PlaceController::home`, `PlaceController::index` | `app/Http/Controllers/PlaceController.php` | `GET /`, `GET /places` | ✅ |
| Bangun data katalog & filter | `PlaceFilterService::buildCatalogData(Request $request)` | `app/Services/PlaceFilterService.php` | — | ✅ |
| Scope kategori | `Place::scopeCategory($q, $id)` | `app/Models/Place.php` | — | ✅ |
| Scope pencarian teks | `Place::scopeSearch($q, $term)` | idem | — | ✅ |
| Filter area, harga, Wi-Fi, fasilitas | `PlaceFilterService::apply` / `filterCollection` | `app/Services/PlaceFilterService.php` | — | ✅ |
| Kartu tempat + progress bar 4 kriteria | komponen `place-card` | `resources/views/places/partials/place-card.blade.php` | — | ✅ |

Aturan: pagination 12 item/halaman terurut `avg_total_score DESC` (atau `avg_rating DESC`); setiap kartu tempat menampilkan breakdown skor 4 kriteria berbobot 1.5×/1.0× dalam bentuk progress bar horizontal.

### 5.4 Modul 4 — Review Multi-Kriteria & Pembobotan Struk *(Orang 1)*

| Fungsi | Kelas / Method | File | Route | Status |
| :--- | :--- | :--- | :--- | :--- |
| Simpan ulasan (+ foto tempat/struk opsional) | `ReviewController::store(StoreReviewRequest, Place)` | `app/Http/Controllers/ReviewController.php` | `POST /places/{place}/reviews` | ✅ |
| Ubah ulasan | `ReviewController::update(UpdateReviewRequest, Review)` | idem | `PUT /reviews/{review}` | ✅ |
| Hapus ulasan sendiri | `ReviewController::destroy(Review $review)` | idem | `DELETE /reviews/{review}` | ✅ |
| Upload bukti struk / media | `ReviewController::uploadReceipt(UploadReceiptRequest, Review)` | idem | `POST /reviews/{review}/receipt` | ✅ |
| Validasi form ulasan | `StoreReviewRequest`, `UpdateReviewRequest` | `app/Http/Requests/` | — | ✅ |
| Validasi upload struk | `UploadReceiptRequest` | `app/Http/Requests/UploadReceiptRequest.php` | — | ✅ |
| Skor kriteria → total | `RatingCalculationService::calculateOverall(array\|MultiCriteriaScore $s): float` | `app/Services/RatingCalculationService.php` | — | ✅ |
| Hitung ulang rata-rata tempat | `RatingCalculationService::recalculatePlaceRating(Place $place): void` | idem | — | ✅ |
| Bobot verifikasi | `RatingCalculationService::weightFor(Review $review): float` | idem | — | ✅ |
| Ringkasan 4 kriteria & daftar ulasan | `RatingCalculationService::summarizePlaceScores` / `listPlaceReviews` | idem | — | ✅ |
| Slider kriteria (Alpine.js) | komponen `rating-slider` | `resources/views/components/rating-slider.blade.php` | — | ✅ |
| List ulasan + Verified Visit Badge | komponen `review-list` | `resources/views/components/review-list.blade.php` | — | ✅ |

**Rumus skor (beku):**
- `overall_rating` ulasan = `(taste_score + ambience_score + wifi_socket_score + price_value_score) / 4`, dibulatkan 1 desimal.
- `places.avg_rating` = `Σ(overall_rating × bobot) / Σ(bobot)`, dibulatkan 2 desimal, di mana bobot = **1.5** untuk `verified` dan **1.0** untuk `unverified`. Ulasan berstatus `pending` **tidak dihitung** sampai diputuskan admin.
- Setiap `store()`, `update()`, dan `destroy()` pada `ReviewController` wajib memanggil `RatingCalculationService::recalculatePlaceRating($place)`.

### 5.5 Modul 5 — Moderasi Admin *(Orang 4)* & Interaksi Sosial Member *(Orang 5)*

| Fungsi | Kelas / Method | File | Route | Status |
| :--- | :--- | :--- | :--- | :--- |
| Toggle upvote (`Helpful`, 1 user 1×) | `Member\ReviewInteractionController::toggleUpvote(Request, Review)` *(Orang 5)* | `app/Http/Controllers/Member/ReviewInteractionController.php` | `POST /reviews/{review}/upvote` | ✅ |
| Toggle bookmark | `Member\BookmarkController::toggle(Request, Place)` *(Orang 5)* | `app/Http/Controllers/Member/BookmarkController.php` | `POST /places/{place}/bookmark` | ✅ |
| Daftar bookmark saya | `Member\BookmarkController::index()` *(Orang 5)* | idem | `GET /bookmarks` | ✅ |
| Kirim laporan ulasan | `Member\ReviewInteractionController::report(StoreReportRequest, Review)` *(Orang 5)* | `app/Http/Controllers/Member/ReviewInteractionController.php` | `POST /reviews/{review}/report` | ✅ |
| Validasi laporan (+ alasan) | `StoreReportRequest` *(Orang 5)* | `app/Http/Requests/StoreReportRequest.php` | — | ✅ |
| Tombol upvote & modal laporan | `upvote-button`, `report-modal` *(Orang 5)* | `resources/views/components/` | — | ✅ |
| Dashboard admin | `Admin\DashboardController::index` *(Orang 4)* | `app/Http/Controllers/Admin/DashboardController.php` | `GET /admin/dashboard` | ✅ |
| Antrean struk | `Admin\ModerationController::index` *(Orang 4)* | `app/Http/Controllers/Admin/ModerationController.php` | `GET /admin/moderation` | ✅ |
| Detail ulasan | `Admin\ModerationController::show` *(Orang 4)* | idem | `GET /admin/moderation/{review}` | ✅ |
| Setujui struk (verified) | `ModerationService::approveReview(Review, int $adminId)` *(Orang 4)* | `app/Services/ModerationService.php` | `POST /admin/moderation/{review}/approve` | ✅ |
| Tolak struk | `ModerationService::rejectReview(Review, int, ?string)` *(Orang 4)* | idem | `POST /admin/moderation/{review}/reject` | ✅ |
| Takedown ulasan | `ModerationService::takeDownReview(Review, int, ?string)` *(Orang 4)* | idem | `POST /admin/reviews/{review}/takedown` | ✅ |
| Tiket laporan | `Admin\ReportController::index` *(Orang 4)* | `app/Http/Controllers/Admin/ReportController.php` | `GET /admin/reports` | ✅ |
| Abaikan laporan | `ModerationService::dismissReport(Report, int, ?string)` *(Orang 4)* | idem | `POST /admin/reports/{report}/dismiss` | ✅ |
| Statistik dashboard | `ModerationService::getDashboardStats(): array` *(Orang 4)* | idem | — | ✅ |

---

## 6. Skema Data (Kanonik)

9 tabel, MariaDB 10.11, dinormalisasi 3NF. **`avg_rating` (bukan `avg_total_score`) adalah nama kolom yang berlaku** karena sudah dipakai migrasi & seeder.

```
categories 1 ──< places 1 ──< reviews >── 1 users
                    │              ├── 1 multi_criteria_scores
                    │              ├──< review_media
                    │              ├──< upvotes >── users
                    ├──< bookmarks >── users
                    └──< (via reviews) reports >── users
```

| Tabel | Kolom kunci | Catatan |
| :--- | :--- | :--- |
| `users` | `id`, `name`, `email` (UK), `password`, `role` enum(guest/member/admin), `is_verified` | Hash Bcrypt, `role` default `member` |
| `categories` | `id`, `name`, `slug` (UK), `icon` *(migrasi tambahan)* | Master kategori |
| `places` | `id`, `category_id` FK, `name`, `slug` (UK), `address`, `city` (default Bandung), `description`, `price_range`, `latitude`, `longitude`, `google_maps_url` *(migrasi aditif)*, `operational_hours`, `phone`, `cover_image`, `gallery`, `facilities` *(kolom tambahan)*, `avg_rating` DECIMAL(3,2), `total_reviews` | `latitude`/`longitude` DECIMAL(10,8)/(11,8); galeri JSON + thumbnail lokal |
| `place_photos` | `id`, `place_id` FK, `file_path`, `is_primary`, `sort_order` *(tabel tambahan M2)* | Galeri foto utama tempat (Orang 3) |
| `reviews` | `id`, `user_id` FK, `place_id` FK, `content`, `overall_rating` DECIMAL(2,1), `status` enum(unverified/pending/verified), `verified_by` FK null, `verified_at`, `rejection_reason`, soft delete | Bobot 1.5× saat `verified` |
| `multi_criteria_scores` | `id`, `review_id` FK, `taste_score`, `ambience_score`, `wifi_socket_score`, `price_value_score` — semua DECIMAL(2,1) | Skala 1.0–5.0 |
| `review_media` | `id`, `review_id` FK, `media_type` enum(receipt/place_photo), `file_path`, `status` enum(unverified/pending/verified) | Struk = `media_type=receipt` |
| `upvotes` | `id`, `user_id` FK, `review_id` FK, unique(user_id, review_id) | Anti double-vote lewat constraint DB |
| `bookmarks` | `id`, `user_id` FK, `place_id` FK, unique(user_id, place_id) | Idem |
| `reports` | `id`, `review_id` FK, `user_id` FK, `reason`, `status` enum(pending/resolved/dismissed), `action_taken`, `moderated_by` FK null, `moderated_at` | Tiket moderasi |

**Aturan tipe angka (wajib):** skor kriteria `DECIMAL(2,1)`, skor agregat `DECIMAL(3,2)`, `overall_rating` `DECIMAL(2,1)`. **`FLOAT` dilarang.** Format uang disimpan sebagai `price_range` VARCHAR (mis. `15k - 40k`), bukan angka, sesuai SDD.

---

## 7. Konvensi Penamaan (Wajib untuk Manusia & Agent)

> Kaidah lengkap Clean Code (batas panjang method/controller/service, *guard clauses*, larangan query di Blade, UI Anti-Slop, dan standar Feature Test) diatur terpusat di [**AGENTS.md**](./AGENTS.md).

| Objek | Konvensi | Contoh |
| :--- | :--- | :--- |
| Model | Singular PascalCase | `Place`, `MultiCriteriaScore` |
| Tabel | Plural snake_case | `places`, `multi_criteria_scores` |
| Controller | `{Domain}Controller`, namespace `Admin\` untuk admin | `ReviewController`, `Admin\PlaceController` |
| Service | `{Domain}Service` di `app/Services/` | `PlaceService`, `CatalogFilterService` |
| Form Request | `{Aksi}{Model}Request` | `StorePlaceRequest`, `UpdateProfileRequest` |
| Route name | `{resource}.{aksi}` | `places.index`, `admin.moderation.approve` |
| Scope | `scope` + PascalCase | `scopeMinWifiScore`, `scopeMaxPrice` |
| Blade view & komponen | kebab-case | `catalog/index.blade.php`, `components/place-card.blade.php` |
| Enum | Lowercase value | `unverified`, `pending`, `verified` |

---

## 8. Arsitektur & Tech Stack

| Lapisan | Teknologi |
| :--- | :--- |
| Presentasi | Blade + Tailwind CSS + Alpine.js (mobile-first, dark & light) |
| Aplikasi | PHP 8.3 FPM, Laravel 11, Form Request, Service Layer, Query Scope |
| Data | MariaDB 10.11 via Eloquent ORM |
| Server | Ubuntu 24.04 LTS, Nginx 1.24+ (reverse proxy ke PHP-FPM socket) |
| Edge | Cloudflare (SSL/TLS 443 + WAF) |
| Deploy | Proxmox CT 113 homelab, auto-deploy webhook dari branch `production` |
| Repo & CI | GitHub (`Apewww/RatingLy`), branch protection + CODEOWNERS |

Alur request wajib: **Route → Middleware (auth/role) → Controller → Form Request (validasi) → Service (logika) → Model/Eloquent → View/JSON**.

---

## 9. Kontrak Kerja Paralel untuk AI Agent

Bagian ini yang membuat 5 agent bisa bekerja serentak tanpa saling menimpa.

### 9.1 Matriks kepemilikan file (satu file = satu orang/agent)

| Orang / Anggota / Agent | Modul | Boleh membuat/mengubah |
| :--- | :--- | :--- |
| **Orang 1 — Rafly Anggara Putra** *(Agent-1)* | M4 Review & Pembobotan Struk | `app/Http/Controllers/ReviewController.php`, `app/Services/RatingCalculationService.php`, `app/Http/Requests/{Store,Update}ReviewRequest.php`, `app/Http/Requests/UploadReceiptRequest.php`, `resources/views/reviews/*`, `resources/views/components/rating-slider.blade.php`, `resources/views/components/review-list.blade.php` |
| **Orang 2 — Febrian Firmansyah** *(Agent-2)* | M3 Katalog & Filter Multi-Kriteria | `app/Http/Controllers/CatalogController.php`, `app/Services/CatalogFilterService.php`, `resources/views/catalog/*`, `resources/views/components/place-card.blade.php` |
| **Orang 3 — Diden Diki Gustiar** *(Agent-3)* | M2 Manajemen Tempat & Profil Detail | `app/Http/Controllers/Admin/PlaceController.php`, `app/Http/Controllers/PlaceDetailController.php`, `app/Services/PlaceService.php`, `app/Http/Requests/Admin/{Store,Update}PlaceRequest.php`, `resources/views/admin/places/*`, `resources/views/places/show.blade.php` |
| **Orang 4 — Reqi Fauzan** *(Agent-4)* | M5 Moderasi Admin & Struk | `app/Http/Controllers/Admin/DashboardController.php`, `ModerationController.php`, `ReportController.php`, `app/Services/ModerationService.php`, `app/Http/Requests/Admin/{Reject,TakeDown}ReviewRequest.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/admin/moderation/*`, `resources/views/admin/reports/*` |
| **Orang 5 — Muhammad Ridwan Fauzi** *(Agent-5)* | M1 Auth & M5 Sosial Member | `app/Http/Controllers/Auth/*`, `app/Http/Controllers/ProfileController.php`, `app/Http/Controllers/SocialController.php`, `app/Http/Requests/Auth/*`, `app/Http/Requests/UpdateProfileRequest.php`, `app/Http/Requests/StoreReportRequest.php`, `resources/views/auth/*`, `resources/views/profile/*`, `resources/views/bookmarks/*`, `resources/views/components/upvote-button.blade.php`, `resources/views/components/report-modal.blade.php` |

### 9.2 File bersama (shared) — aturan khusus

| File | Aturan |
| :--- | :--- |
| `routes/web.php` | **Append-only.** Setiap agent hanya menambah blok route miliknya, diberi komentar `// ==== Modul N ====`. Dilarang mengubah/menghapus blok agent lain. |
| `bootstrap/app.php` | Hanya pemilik repo. Perubahan middleware baru diajukan lewat PR terpisah. |
| `app/Models/*.php` | Model **sudah dibekukan** (tabel §5). Menambah relasi/scope di model yang belum ada **wajib dicatat di PR body** agar agent lain tahu. |
| `database/migrations/*` | **Dilarang membuat migrasi baru yang mengubah tabel yang sudah ada.** 9 tabel + kolom sudah final. Butuh kolom baru → ajukan PR terpisah ke pemilik repo. |
| `AGENTS.md`, `docs/PRD.md` | Hanya pemilik repo. Agent mengusulkan perubahan lewat PR. |
| `database/seeders/RatingLySeeder.php` | Agent-2 (katalog) yang memiliki; agent lain tidak menambah data seed. |
| `resources/views/layouts/*`, `resources/css/app.css` | Hanya pemilik repo, supaya tampilan tetap seragam. |

### 9.3 Kontrak interface yang dibekukan

- Nama kelas, method, route, dan kolom DB **wajib sama persis** dengan §5 & §6. Dilarang mengarang alias.
- Semua query filter memakai **scope** di model `Place`/`Review` yang sudah disepakati, bukan query ad-hoc.
- Kalkulasi skor hanya boleh lewat `RatingCalculationService` — agent lain tidak boleh menghitung sendiri.
- Perubahan status verifikasi hanya lewat `ModerationService` — supaya `avg_rating` selalu ikut ter-rekalkulasi.
- Respons AJAX (upvote/bookmark) memakai format JSON: `{ "success": bool, "count": int, "active": bool }`.

### 9.4 Definisi Selesai, Verifikasi & Anti-Konflik

- **Satu orang/agent = satu branch fitur** `feat/modul-{n}-{slug}` (dari `development` terbaru); jangan mengerjakan modul yang sama di dua orang sekaligus.
- Perubahan pada *shared files* diajukan lewat PR terpisah/catatan PR — jangan mengedit langsung di luar cakupan §9.1.
- Daftar lengkap **Definition of Done**, perintah verifikasi (`php artisan test`, `npm run build`, `pint --test`), serta checklist PR ada di [**WORKFLOW.md**](./WORKFLOW.md).

---

## 10. Alur Branch, Commit, dan Rilis

Aturan lengkap percabangan (`main`, `production`, `development`, `feat/modul-{n}-{slug}`), format Conventional Commits, checklist Pull Request, dan rilis auto-deploy dikelola terpusat di [**WORKFLOW.md**](./WORKFLOW.md). **Hanya `@Apewww` yang boleh melakukan merge.**

---

## 11. Rancangan Antarmuka

6 layar yang harus ada (mockup manual): landing page + hero search; katalog + filter multi-kriteria; profil detail tempat + diagram rating 4 kriteria; modal ulasan + slider; halaman upload bukti struk; dashboard admin (antrean validasi struk + tiket laporan).

Palet: latar `#080B12`, kartu `#101624`, micro-border `#263149`, aksen indigo `#438BFF`/`#7957FF`; mode terang memakai `bg-slate-50`/`bg-white`/`border-slate-200`. Badge verified: emerald netral. Status verifikasi ditampilkan sebagai badge; aksen ≤ 5% area layar.

---

## 12. Kebutuhan Non-Fungsional & Antarmuka

| Aspek | Target |
| :--- | :--- |
| Performa | Pencarian/filter < 2 detik; halaman detail < 1,5 detik pada koneksi 4G |
| Keamanan | Password Bcrypt, proteksi CSRF Laravel, otorisasi per-role via middleware/policy, upload struk divalidasi tipe & ukuran (maks 2 MB), WAF Cloudflare aktif |
| Keandalan | Migrasi & seeder idempoten; tidak ada `float` untuk skor |
| Keterpakaian | Mobile-first, sasaran layar 360×800; desktop minimal 1024×768 |
| Aksesibilitas | Kontras teks ≥ 4.5:1, kontrol form berlabel, navigasi keyboard untuk modal |
| Data | Backup mingguan DB & storage (opsional untuk demo) |

---

## 13. Perbedaan dengan Dokumen Akademik & Keputusan

| Hal | SDD akademik | Kondisi repo (berlaku) | Keputusan |
| :--- | :--- | :--- | :--- |
| Nama kolom skor tempat | `places.avg_total_score` | `places.avg_rating` | Ikuti repo; istilah `avg_total_score` hanya dipakai di narasi laporan |
| Tipe `reviews.overall_rating` | DECIMAL(3,2) | DECIMAL(2,1) | Ikuti repo (2,1) karena DB sudah berjalan |
| Penanda struk | `review_media.is_receipt` TINYINT | `review_media.media_type` enum + `status` | Ikuti repo |
| Kolom status ulasan | `reviews.verification_status` | `reviews.status` | Ikuti repo |
| Bobot verified 1.5× | Disebut, tanpa rumus baku | Repo masih pakai bobot 2× vs 1× | Rumus di §5.4 dibekukan (1.5× vs 1.0×); `pending` tidak dihitung; kode repo disesuaikan |
| Jam operasional, koordinat, fasilitas, galeri foto | Ada di SDD & tugas Orang 3 | Belum ada kolom/tabel di migrasi awal | Disiapkan lewat migrasi tambahan oleh pemilik repo sebelum M2/M3 dimulai |
| Paket Auth | Laravel Breeze / Auth | Sudah ada `AuthController` custom (Tailwind) | Pakai `AuthController` custom agar tidak menambah dependensi eksternal |

**Keputusan final yang telah diterapkan:**
1. Upvote & bookmark membutuhkan akun terautentikasi (`auth`, `role:member,admin`); `guest` diarahkan ke login atau mendapat HTTP `401` pada permintaan JSON.
2. Member boleh mengedit ulasan berstatus `verified`, namun status ulasan otomatis di-reset menjadi `unverified` agar admin melakukan verifikasi ulang dan `places.avg_rating` langsung direkalkulasi.

---

*Dokumen ini hidup. Perubahan wajib lewat Pull Request ke `development` dan hanya boleh di-merge oleh pemilik repo.*

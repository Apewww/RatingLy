# PRD — RatingLy

**Product Requirements Document · Platform Aggregator Ulasan Tempat & Kuliner Multi-Kriteria**

| Field | Isi |
| :--- | :--- |
| Produk | **RatingLy** (nama dokumen akademik lama: *Sistem Informasi Ulasin*) |
| Mata kuliah | Implementasi Perangkat Lunak (IPL) — Tugas Besar, Kelompok 4, Informatika C |
| Versi dokumen | 1.0 |
| Tanggal | 30 November 2026 |
| Pemilik produk | Rafly Anggara Putra (`@Apewww`) |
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

## 4. Ruang Lingkup Modul

| Modul | Domain | Fitur utama | Status di repo |
| :--- | :--- | :--- | :--- |
| **M1** | Autentikasi & Akun | Registrasi, login, logout, profil, RBAC | Sebagian (login, logout, quick-login; registrasi & profil belum) |
| **M2** | Katalog Tempat (admin) | CRUD tempat, kategori, koordinat GPS, jam operasional, galeri foto | Belum |
| **M3** | Pencarian & Filter | Pencarian teks + filter multi-kriteria terbobot, kartu tempat | Belum |
| **M4** | Engine Ulasan & Verifikasi Struk | Ulasan 4 kriteria, upload struk, kalkulasi skor terbobot | Belum (skor dasar sudah ada) |
| **M5** | Interaksi Komunitas & Moderasi | Upvote, bookmark, pelaporan, dashboard moderasi admin | Sebagian besar (dashboard, moderasi, laporan sudah ada; upvote/bookmark belum) |

**Urutan pengerjaan yang disarankan (dependency):** M1 → M2 → M3 → M4 → M5.
Alasannya: M3 butuh data `places` dari M2; M4 butuh `places` (M2) dan identitas user (M1); M5 butuh ulasan (M4). M1 dan M2 boleh jalan paralel sejak awal.

---

## 5. Detail Fungsional & Kontrak Fungsi

Notasi status: ✅ sudah ada di repo · ⬜ harus dibuat.
**Nama kelas, method, route, dan file di tabel bawah ini bersifat beku (frozen) — agent dilarang mengarang nama lain.**

### 5.1 Modul 1 — Autentikasi & Akun

| Fungsi | Kelas / Method | File | Route | Status |
| :--- | :--- | :--- | :--- | :--- |
| Form login | `AuthController::showLogin` | `app/Http/Controllers/Auth/AuthController.php` | `GET /login` | ✅ |
| Proses login | `AuthController::login` | idem | `POST /login` | ✅ |
| Logout | `AuthController::logout` | idem | `POST /logout` | ✅ |
| Login cepat (demo) | `AuthController::quickLogin` | idem | `POST /quick-login` | ✅ |
| Form registrasi | `AuthController::showRegister` | idem | `GET /register` | ⬜ |
| Simpan registrasi | `AuthController::register` | idem | `POST /register` | ⬜ |
| Validasi registrasi | `RegisterRequest` | `app/Http/Requests/Auth/RegisterRequest.php` | — | ⬜ |
| Lihat profil | `ProfileController::edit` | `app/Http/Controllers/ProfileController.php` | `GET /profile` | ⬜ |
| Update profil | `ProfileController::update` | idem | `PUT /profile` | ⬜ |
| Cek peran | `User::isAdmin()`, `User::isMember()` | `app/Models/User.php` | — | ✅ / ⬜ |
| Scope peran | `User::scopeRole($q, $role)` | idem | — | ⬜ |

Aturan: password wajib di-hash Bcrypt (cast `password => hashed`); `role` default `member`; registrasi tidak boleh bisa menetapkan `role=admin`.

### 5.2 Modul 2 — Katalog Tempat (Admin)

| Fungsi | Kelas / Method | File | Route | Status |
| :--- | :--- | :--- | :--- | :--- |
| Daftar tempat (admin) | `Admin\PlaceController::index` | `app/Http/Controllers/Admin/PlaceController.php` | `GET /admin/places` | ⬜ |
| Form tambah | `Admin\PlaceController::create` | idem | `GET /admin/places/create` | ⬜ |
| Simpan tempat | `Admin\PlaceController::store` | idem | `POST /admin/places` | ⬜ |
| Form edit | `Admin\PlaceController::edit` | idem | `GET /admin/places/{place}/edit` | ⬜ |
| Update tempat | `Admin\PlaceController::update` | idem | `PUT /admin/places/{place}` | ⬜ |
| Hapus tempat | `Admin\PlaceController::destroy` | idem | `DELETE /admin/places/{place}` | ⬜ |
| Logika tempat | `PlaceService::createPlace(array $data): Place` | `app/Services/PlaceService.php` | — | ⬜ |
| Logika tempat | `PlaceService::updatePlace(Place $place, array $data): void` | idem | — | ⬜ |
| Logika tempat | `PlaceService::deletePlace(Place $place): void` | idem | — | ⬜ |
| Slug unik | `PlaceService::uniqueSlug(string $name): string` | idem | — | ⬜ |
| Validasi simpan/ubah | `StorePlaceRequest`, `UpdatePlaceRequest` | `app/Http/Requests/Admin/` | — | ⬜ |

### 5.3 Modul 3 — Pencarian & Filter Multi-Kriteria

| Fungsi | Kelas / Method | File | Route | Status |
| :--- | :--- | :--- | :--- | :--- |
| Katalog + filter | `CatalogController::index(Request $request)` | `app/Http/Controllers/CatalogController.php` | `GET /places` | ⬜ |
| Detail tempat | `CatalogController::show(Place $place)` | idem | `GET /places/{place:slug}` | ⬜ |
| Bangun query filter | `CatalogFilterService::build(array $filters): LengthAwarePaginator` | `app/Services/CatalogFilterService.php` | — | ⬜ |
| Daftar kategori + harga | `CatalogFilterService::filterOptions(): array` | idem | — | ⬜ |
| Scope kategori | `Place::scopeCategory($q, $id)` | `app/Models/Place.php` | — | ⬜ |
| Scope skor Wi-Fi minimum | `Place::scopeMinWifiScore($q, float $min)` | idem | — | ⬜ |
| Scope harga maksimum | `Place::scopeMaxPrice($q, int $max)` | idem | — | ⬜ |
| Scope pencarian teks | `Place::scopeSearch($q, string $term)` | idem | — | ⬜ |
| Kartu tempat | komponen `place-card` | `resources/views/components/place-card.blade.php` | — | ⬜ |

Aturan: semua filter lewat **query scope**, bukan string SQL mentah; pagination 12 item/halaman; hasil terurut `avg_rating DESC`.

### 5.4 Modul 4 — Engine Ulasan & Verifikasi Struk

| Fungsi | Kelas / Method | File | Route | Status |
| :--- | :--- | :--- | :--- | :--- |
| Simpan ulasan | `ReviewController::store(StoreReviewRequest, Place)` | `app/Http/Controllers/ReviewController.php` | `POST /places/{place}/reviews` | ⬜ |
| Ubah ulasan | `ReviewController::update(UpdateReviewRequest, Review)` | idem | `PUT /reviews/{review}` | ⬜ |
| Hapus ulasan sendiri | `ReviewController::destroy(Review $review)` | idem | `DELETE /reviews/{review}` | ⬜ |
| Upload bukti struk | `ReviewController::uploadReceipt(UploadReceiptRequest, Review)` | idem | `POST /reviews/{review}/receipt` | ⬜ |
| Validasi form | `StoreReviewRequest` | `app/Http/Requests/StoreReviewRequest.php` | — | ⬜ |
| Skor kriteria → total | `RatingCalculationService::calculateOverall(MultiCriteriaScore $s): float` | `app/Services/RatingCalculationService.php` | — | ⬜ |
| Hitung ulang rata-rata tempat | `RatingCalculationService::recalculatePlaceRating(Place $place): void` | idem | — | ✅ (perlu penyesuaian bobot 1.5×) |
| Bobot verifikasi | `RatingCalculationService::weightFor(Review $review): float` | idem | — | ⬜ |
| Slider kriteria | komponen `rating-slider` | `resources/views/components/rating-slider.blade.php` | — | ⬜ |

**Rumus skor (beku):**
- `overall_rating` ulasan = `(taste_score + ambience_score + wifi_socket_score + price_value_score) / 4`, dibulatkan 1 desimal.
- `places.avg_rating` = `Σ(overall_rating × bobot) / Σ(bobot)`, dibulatkan 2 desimal, di mana bobot = **1.5** untuk `verified` dan **1.0** untuk `unverified`. Ulasan berstatus `pending` **tidak dihitung** sampai diputuskan admin.

### 5.5 Modul 5 — Interaksi Komunitas & Moderasi

| Fungsi | Kelas / Method | File | Route | Status |
| :--- | :--- | :--- | :--- | :--- |
| Toggle upvote | `SocialController::toggleUpvote(Review $review)` | `app/Http/Controllers/SocialController.php` | `POST /reviews/{review}/upvote` | ⬜ |
| Toggle bookmark | `SocialController::toggleBookmark(Place $place)` | idem | `POST /places/{place}/bookmark` | ⬜ |
| Daftar bookmark saya | `SocialController::bookmarks()` | idem | `GET /bookmarks` | ⬜ |
| Kirim laporan ulasan | `SocialController::storeReport(StoreReportRequest, Review)` | idem | `POST /reviews/{review}/report` | ⬜ |
| Validasi laporan | `StoreReportRequest` | `app/Http/Requests/StoreReportRequest.php` | — | ⬜ |
| Dashboard admin | `Admin\DashboardController::index` | `app/Http/Controllers/Admin/DashboardController.php` | `GET /admin/dashboard` | ✅ |
| Antrean struk | `Admin\ModerationController::index` | `app/Http/Controllers/Admin/ModerationController.php` | `GET /admin/moderation` | ✅ |
| Detail ulasan | `Admin\ModerationController::show` | idem | `GET /admin/moderation/{review}` | ✅ |
| Setujui struk (verified) | `ModerationService::approveReview(Review, int $adminId)` | `app/Services/ModerationService.php` | `POST /admin/moderation/{review}/approve` | ✅ |
| Tolak struk | `ModerationService::rejectReview(Review, int, ?string)` | idem | `POST /admin/moderation/{review}/reject` | ✅ |
| Takedown ulasan | `ModerationService::takeDownReview(Review, int, ?string)` | idem | `POST /admin/reviews/{review}/takedown` | ✅ |
| Tiket laporan | `Admin\ReportController::index` | `app/Http/Controllers/Admin/ReportController.php` | `GET /admin/reports` | ✅ |
| Abaikan laporan | `ModerationService::dismissReport(Report, int, ?string)` | idem | `POST /admin/reports/{report}/dismiss` | ✅ |
| Statistik dashboard | `ModerationService::getDashboardStats(): array` | idem | — | ✅ |
| Tombol upvote | komponen `upvote-button` | `resources/views/components/upvote-button.blade.php` | — | ⬜ |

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
| `categories` | `id`, `name`, `slug` (UK), `icon` | Master kategori |
| `places` | `id`, `category_id` FK, `name`, `slug` (UK), `address`, `city` (default Bandung), `description`, `avg_rating` DECIMAL(3,2), `total_reviews` | `latitude`/`longitude` DECIMAL(10,8)/(11,8) sesuai SDD |
| `reviews` | `id`, `user_id` FK, `place_id` FK, `content`, `overall_rating` DECIMAL(2,1), `status` enum(unverified/pending/verified), `verified_by` FK null, `verified_at`, `rejection_reason`, soft delete | Bobot 1.5× saat `verified` |
| `multi_criteria_scores` | `id`, `review_id` FK, `taste_score`, `ambience_score`, `wifi_socket_score`, `price_value_score` — semua DECIMAL(2,1) | Skala 1.0–5.0 |
| `review_media` | `id`, `review_id` FK, `media_type` enum(receipt/place_photo), `file_path`, `status` enum(unverified/pending/verified) | Struk = `media_type=receipt` |
| `upvotes` | `id`, `user_id` FK, `review_id` FK, unique(user_id, review_id) | Anti double-vote lewat constraint DB |
| `bookmarks` | `id`, `user_id` FK, `place_id` FK, unique(user_id, place_id) | Idem |
| `reports` | `id`, `review_id` FK, `user_id` FK, `reason`, `status` enum(pending/resolved/dismissed), `action_taken`, `moderated_by` FK null, `moderated_at` | Tiket moderasi |

**Aturan tipe angka (wajib):** skor kriteria `DECIMAL(2,1)`, skor agregat `DECIMAL(3,2)`, `overall_rating` `DECIMAL(2,1)`. **`FLOAT` dilarang.** Format uang disimpan sebagai `price_range` VARCHAR (mis. `15k - 40k`), bukan angka, sesuai SDD.

---

## 7. Aturan Penamaan & Clean Code (Wajib untuk Manusia & Agent)

### 7.1 Batas ukuran
- Method/fungsi: **maks 20–30 baris**; Controller class: **maks 80–100 baris**; Service class: **maks 150–200 baris**.
- Parameter fungsi: **maks 3**; lebih dari itu pakai array tervalidasi atau DTO.
- Nol `if-else` bersarang lebih dari 2 tingkat — pakai guard clause + early return.

### 7.2 Penamaan
| Objek | Konvensi | Contoh |
| :--- | :--- | :--- |
| Model | Singular PascalCase | `Place`, `MultiCriteriaScore` |
| Tabel | Plural snake_case | `places`, `multi_criteria_scores` |
| Controller | `{Domain}Controller`, namespace `Admin\` untuk admin | `ReviewController`, `Admin\PlaceController` |
| Service | `{Domain}Service` di `app/Services/` | `PlaceService`, `CatalogFilterService` |
| Form Request | `{Aksi}{Model}Request` | `StorePlaceRequest`, `UpdateProfileRequest` |
| Route name | `{resource}.{aksi}` | `places.index`, `admin.moderation.approve` |
| Variabel | Ekspresif, dilarang 1 huruf | `$place`, `$criteriaScores` |
| Method boolean | Awalan predikat tanya | `isVerified()`, `hasReceipt()`, `canBeEditedBy($user)` |
| Scope | `scope` + PascalCase | `scopeMinWifiScore`, `scopeMaxPrice` |
| Blade view | kebab-case di folder domain | `resources/views/catalog/index.blade.php` |
| Komponen Blade | kebab-case | `components/place-card.blade.php` |
| Enum | Lowercase value | `unverified`, `pending`, `verified` |
| Branch | `feat/modul-{n}-{slug}` atau `fix/{slug}` | `feat/modul-3-filter-multikriteria` |
| Commit | Conventional Commits + scope modul | `feat(modul-4): tambah upload bukti struk` |

### 7.3 Larangan
- Query database di dalam file `.blade.php` (data wajib matang dari controller).
- `validate()` langsung di controller — gunakan Form Request.
- Logika bisnis di controller — pindahkan ke Service.
- `FLOAT` untuk skor; string SQL mentah untuk filter.
- Emoji Unicode di UI; ikon wajib **Lucide SVG**.
- Menambah package pihak ketiga tanpa persetujuan (native Laravel 11 diutamakan).
- Interface/abstraksi untuk implementasi tunggal (YAGNI).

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

### 9.1 Matriks kepemilikan file (satu file = satu agent)

| Agent | Modul | Boleh membuat/mengubah |
| :--- | :--- | :--- |
| Agent-1 | M1 Auth | `app/Http/Controllers/Auth/*`, `app/Http/Controllers/ProfileController.php`, `app/Http/Requests/Auth/*`, `resources/views/auth/*`, `resources/views/profile/*` |
| Agent-2 | M2 Katalog admin | `app/Http/Controllers/Admin/PlaceController.php`, `app/Services/PlaceService.php`, `app/Http/Requests/Admin/{Store,Update}PlaceRequest.php`, `resources/views/admin/places/*` |
| Agent-3 | M3 Filter | `app/Http/Controllers/CatalogController.php`, `app/Services/CatalogFilterService.php`, `resources/views/catalog/*`, `resources/views/components/place-card.blade.php` |
| Agent-4 | M4 Ulasan | `app/Http/Controllers/ReviewController.php`, `app/Services/RatingCalculationService.php`, `app/Http/Requests/{Store,Update}ReviewRequest.php`, `app/Http/Requests/UploadReceiptRequest.php`, `resources/views/reviews/*`, `resources/views/components/rating-slider.blade.php` |
| Agent-5 | M5 Sosial & moderasi | `app/Http/Controllers/SocialController.php`, `app/Services/ModerationService.php`, `app/Http/Requests/StoreReportRequest.php`, `resources/views/admin/moderation/*`, `resources/views/admin/reports/*`, `resources/views/components/upvote-button.blade.php` |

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

### 9.4 Definisi Selesai (Definition of Done) — per PR

1. Kode lolos batas ukuran §7.1 (method ≤ 30 baris, controller ≤ 100 baris).
2. Ada Form Request untuk setiap input pengguna; tidak ada `validate()` di controller.
3. Minimal 1 feature test di `tests/Feature/` yang menutup alur utama modul (happy path + 1 kasus otorisasi gagal).
4. Sudah dijalankan: `php artisan test` (atau `php artisan migrate:fresh --seed` bila menyentuh DB) dan hasilnya dilaporkan di PR body.
5. Route baru tercatat di `routes/web.php` dengan komentar modul.
6. Commit Conventional Commits dengan scope modul; PR ke `development` dengan judul `feat(modul-N): ...`.
7. Tidak menyentuh file milik agent lain (cek §9.1).
8. Tampilan memakai palet & komponen §11; tidak ada emoji Unicode, tidak ada query di Blade.

### 9.5 Protokol Anti-Konflik

- Satu agent = satu branch `feat/modul-{n}-{slug}`, dibuat dari `development` terbaru; rebase ke `development` sebelum membuka PR.
- **Jangan** mengerjakan modul yang sama di dua agent, walaupun berbeda file.
- Jika butuh perubahan di file bersama, ajukan di PR body sebagai *request perubahan* — jangan langsung edit.
- Sebelum mulai, agent wajib membaca §5, §6, §7, dan §9 seluruhnya. Kalau ada yang tidak jelas, **tanyakan ke pemilik repo**, jangan menebak.

### 9.6 Perintah verifikasi standar

```bash
composer install && npm ci
php artisan migrate:fresh --seed
php artisan test
npm run build
```

---

## 10. Alur Branch, Commit, dan Rilis

| Branch | Peran | Aturan |
| :--- | :--- | :--- |
| `main` | Snapshot stabil untuk demo & laporan | Dilarang direct push. Hanya menerima PR dari `development`. |
| `development` | Integrasi semua fitur | Semua PR fitur menargetkan branch ini. |
| `production` | Branch live (`ratingly.raflylabs.com`) | Dilarang direct push. Diisi lewat PR dari `development`. |
| `feat/modul-{n}-{slug}` | Kerja per modul | Dibuat dari `development`, dihapus setelah merge. |

Ketiga branch dilindungi **branch protection**: PR + 1 approval (code owner wajib) + conversation resolution; force-push dan hapus branch dilarang. **Hanya `@Apewww` yang boleh merge.**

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
| Bobot verified 1.5× | Disebut, tanpa rumus baku | Belum diimplementasi | Rumus di §5.4 dibekukan; `pending` tidak dihitung |
| Jam operasional tempat | Ada di SDD | Belum ada kolom | Ajukan migrasi terpisah ke pemilik repo bila diperlukan |

**Keputusan terbuka (harus disepakati pemilik sebelum implementasi modul terkait):**
1. Apakah jam operasional (`open_hours`) benar-benar diperlukan, atau cukup ditulis di `description`?
2. Apakah upvote/bookmark untuk `guest` diizinkan (butuh login?).
3. Apakah member boleh mengedit ulasan setelah diverifikasi admin, atau harus mengajukan ulang verifikasi?

---

*Dokumen ini hidup. Perubahan wajib lewat Pull Request ke `development` dan hanya boleh di-merge oleh pemilik repo.*

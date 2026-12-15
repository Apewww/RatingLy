# RatingLy AI Agent Guidelines & Architecture Rules

Dokumen ini adalah kontrak standar **arsitektur, Clean Code, UI, dan pengujian** untuk seluruh AI Coding Agent (Antigravity, Cursor, Claude Code, Codex, GitHub Copilot, Windsurf) dan 5 anggota kelompok **RatingLy (Laravel 11)**.

> **Pembagian Peran Dokumen:**
> - Kontrak fungsi beku, skema DB, dan matriks file **Orang 1–5** -> baca [**PRD.md**](./PRD.md) (§5, §6, §9).
> - Alur Git, penamaan branch, commit, dan checklist PR -> baca [**WORKFLOW.md**](./WORKFLOW.md).

---

## 1. Aturan Domain & Skor Beku
1. **Multi-Criteria Rating (skala `1.0` – `5.0`):** `taste_score`, `ambience_score`, `wifi_socket_score`, `price_value_score`.
2. **Pembobotan Struk (`RatingCalculationService`):**
   - `reviews.overall_rating` = rata-rata 4 kriteria, dibulatkan **1 desimal** (`DECIMAL(2,1)`).
   - `places.avg_rating` = `Σ(overall_rating × bobot) / Σ(bobot)`, dibulatkan **2 desimal** (`DECIMAL(3,2)`), bobot **`1.5`** (`verified`) vs **`1.0`** (`unverified`). Ulasan `pending` **tidak dihitung**.
   - Dilarang menghitung ulang `avg_rating` di luar `RatingCalculationService`. (Kolom resmi DB adalah `avg_rating`; `avg_total_score` hanya istilah naratif akademik).
3. **Katalog & Sosial:** Filter kategori, harga, skor minimum Wi-Fi, dan pencarian teks; paginasi 12 item/halaman terurut `avg_rating DESC`; dukungan `upvotes` (`Helpful`), `bookmarks`, dan `reports`.

---

## 2. Kaidah Clean Code & Arsitektur (Laravel 11)

### A. Batas Ukuran Kode & Kompleksitas (Strict Limits)
- **Method / Fungsi:** Maksimal **20 – 30 baris**. Pecah ke *private helper* atau Service bila lebih panjang.
- **Controller Class:** Target ideal **≤ 80 baris**, batas keras **maksimal 100 baris**.
- **Service Class:** Target ideal **≤ 150 baris**, batas keras **maksimal 200 baris**.
- **Parameter Fungsi:** Maksimal **3 parameter**. Gunakan `$request->validated()`, array terstruktur, atau DTO.
- **Guard Clauses & Early Return:** Dilarang *nested `if-else`* lebih dari 2 tingkat; tangani kondisi gagal di awal lalu `return` / `throw`.

### B. Strict Separation of Concerns
`Route → Middleware (auth/admin) → Controller → Form Request → Service → Eloquent/Scope → View/JSON`
- **Skinny Controllers:** Tidak ada query bisnis, transaksi DB, atau kalkulasi matematika di Controller.
- **Service Layer (`app/Services/`):** Semua logika bisnis, kalkulasi skor, `DB::transaction`, dan file storage wajib berada di Service (`RatingCalculationService`, `ModerationService`, `PlaceService`, `CatalogFilterService`).
- **Form Requests (`app/Http/Requests/`):** Dilarang memanggil `$request->validate(...)` langsung di Controller; selalu buat Form Request khusus.
- **Query Scopes & Anti N+1:** Filter pakai Local Query Scope (`Place::category($id)->minWifiScore(4.0)->maxPrice($max)->search($term)`), tanpa string SQL mentah. Gunakan `with([...])` (*eager loading*) pada daftar untuk mencegah N+1.
- **Blade Views Tanpa Query:** Dilarang menjalankan query Eloquent/DB (`::where`, `::count`, `DB::...`) di dalam `.blade.php`.

### C. Keamanan, Tipe Data, Penamaan & YAGNI
- **Wajib `DECIMAL`:** Kriteria & `overall_rating` pakai `DECIMAL(2,1)`, `avg_rating` pakai `DECIMAL(3,2)`. **Dilarang `FLOAT` / `double` di migrasi.**
- **Otorisasi Ketat:** Gunakan middleware `auth`/`admin` dan cek kepemilikan (`$review->user_id === auth()->id()`). Registrasi selalu memaksa `role = 'member'`.
- **Upload Aman:** Validasi MIME (`jpg,jpeg,png,webp`) dan ukuran maksimal (`max:2048` / 2 MB) di Form Request; simpan lewat `Storage::disk('public')`.
- **Kontrak JSON AJAX:** Endpoint `upvote` dan `bookmark` wajib mengembalikan `{ "success": bool, "count": int, "active": bool }`.
- **Intent-Revealing Names:** Hindari variabel 1 huruf (kecuali `$q` di closure scope / `$e` di catch). Method boolean wajib berawalan predikat (`isVerified()`, `isPending()`, `isAdmin()`, `hasReceipt()`).
- **YAGNI & Native First:** Jangan buat `interface` untuk implementasi tunggal; jangan tambah package eksternal (seperti Laravel Breeze) tanpa izin pemilik repo.

### D. Standar Frontend & Anti-Slop UI (Blade + Tailwind + Alpine.js)
- **Light Mode:** Latar `bg-slate-50` (`#FAFAFA`), kartu `bg-white`, border `border-slate-200`, teks `text-slate-900` / `text-slate-500`, aksen `#4338CA`.
- **Dark Mode:** Latar `#080B12`, kartu `#101624`, border `#263149`, teks `#FAFAFA` / `#94A3B8`, aksen `#2563EB`.
- **Status Badges:** Verified = Emerald (`bg-emerald-50 text-emerald-700 border-emerald-200`), Pending = Amber, Destructive = Red.
- **Tipografi & Ikon:** `Plus Jakarta Sans` untuk teks UI, `JetBrains Mono` untuk angka skor/koordinat. Wajib **Lucide Icons SVG**; **dilarang keras emoji Unicode** (`🍔`, `🔥`, `✨`) pada kontrol/label UI.
- **Responsivitas:** Slider 4 kriteria berbasis Alpine.js dengan feedback nilai langsung (`1.0` – `5.0`) dan layout rapi di `360x800` serta `1024x768+`.

### E. Pengujian Wajib
- Setiap fitur/PR wajib memiliki minimal **1 Feature Test** di `tests/Feature/` yang menguji **minimal 1 *happy path*** dan **1 skenario gagal/otorisasi**.

---

## 3. Batasan Kepemilikan File & Shared Files

AI Agent **HANYA** boleh mengubah file milik cakupan tugasnya di [**PRD.md §9.1**](./PRD.md#L246):
- **Orang 1 — Rafly Anggara Putra (Modul 4):** Review & Pembobotan Struk (`ReviewController`, `RatingCalculationService`, `views/reviews/*`, `components/rating-slider`, `components/review-list`)
- **Orang 2 — Febrian Firmansyah (Modul 3):** Katalog & Filter (`CatalogController`, `CatalogFilterService`, `views/catalog/*`, `components/place-card`)
- **Orang 3 — Diden Diki Gustiar (Modul 2):** Manajemen Tempat & Profil Detail (`Admin\PlaceController`, `PlaceDetailController`, `PlaceService`, `views/admin/places/*`, `views/places/show.blade.php`)
- **Orang 4 — Reqi Fauzan (Modul 5 Admin):** Panel Moderasi & Validasi Struk (`Admin\DashboardController`, `ModerationController`, `ReportController`, `ModerationService`, `views/admin/moderation/*`, `admin/reports/*`)
- **Orang 5 — Muhammad Ridwan Fauzi (Modul 1 & 5 Member):** Auth, Profil & Sosial Member (`AuthController`, `ProfileController`, `SocialController`, `views/auth/*`, `profile/*`, `bookmarks/*`, `components/upvote-button`, `components/report-modal`)

**Aturan *Shared Files*:**
- `routes/web.php`: **Append-only** di dalam blok komentar modul sendiri (`// ==== Modul N ====`).
- `app/Models/*.php`: Struktur dibekukan; penambahan relasi/scope wajib dicatat di deskripsi PR.
- `database/migrations/*`, `bootstrap/app.php`, `resources/views/layouts/*`, `database/seeders/RatingLySeeder.php`: **Dilarang diubah sembarangan**; ajukan ke pemilik repo (`@Apewww`).

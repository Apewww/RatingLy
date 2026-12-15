# RatingLy Git & Development Workflow Guide

Panduan alur kerja standar untuk seluruh pengembang kelompok (**Rafly, Febrian, Diden, Reqi, Ridwan**) dan seluruh AI Coding Agent (Antigravity, Cursor, Claude Code, Codex, GitHub Copilot, Windsurf) pada repositori **RatingLy (Laravel 11)**.

---

## 1. Skema Percabangan (Branching Model)

```text
production (Live auto-deploy ke ratingly.raflylabs.com)
  ▲
main (Snapshot Stabil / Demo Kampus & Laporan)
  ▲
  │ (Pull Request teruji & disetujui pemilik repo)
development (Integrasi Bersama / Staging)
  ▲
  │ (Pull Request per modul)
feat/modul-{n}-{slug} (Branch Kerja Anggota / AI Agent)
```

- **`main`**: Snapshot stabil untuk demo dan laporan kampus. **Dilarang *direct push*.** Hanya menerima PR dari `development`.
- **`production`**: Branch live auto-deploy ke `ratingly.raflylabs.com`. **Dilarang *direct push*.** Hanya menerima PR dari `development`.
- **`development`**: Cabang integrasi seluruh modul. Semua branch fitur dibuat dari sini dan diajukan kembali ke sini lewat Pull Request.
- **`feat/modul-{n}-{slug}` / `fix/{slug}`**: Branch kerja spesifik satu fitur/perbaikan untuk satu anggota/agent.

---

## 2. Alur Kerja Standar (Step-by-Step untuk Developer & AI Agent)

### Langkah 0: Pre-Flight Check (Wajib bagi AI Agent sebelum mengetik kode)
1. Baca [PRD.md](./PRD.md) (§5 kontrak beku, §6 skema tabel, §9.1 batas file) dan [AGENTS.md](./AGENTS.md).
2. Pastikan nama **Controller, Method, Service, Request, Query Scope, dan Route** sama persis dengan tabel §5 PRD (jangan mengarang nama alias sendiri).
3. Verifikasi tugas termasuk cakupan **Orang 1–5** yang mana agar tidak menyentuh file milik anggota lain.

### Langkah 1: Sinkronisasi Branch `development` Terbaru
```bash
git checkout development
git pull origin development
```

### Langkah 2: Buat Branch Kerja Baru
Gunakan format seragam `feat/modul-{n}-{slug}` atau `fix/{slug}`:
```bash
# Contoh Orang 1 (Modul 4)
git checkout -b feat/modul-4-criteria-slider

# Contoh Orang 2 (Modul 3)
git checkout -b feat/modul-3-catalog-filter

# Contoh Orang 5 (Modul 1)
git checkout -b feat/modul-1-register-profile
```

### Langkah 3: Implementasi Sesuai Kaidah Clean Code & Batas Modul
- Terapkan seluruh kaidah arsitektur, batas ukuran kode, keamanan, dan UI Anti-Slop di [**AGENTS.md**](./AGENTS.md).
- Pastikan nama kelas, method, route, dan kolom mengikuti kontrak beku di [**PRD.md §5–§6**](./PRD.md), dan hanya mengubah file milik Orang/Modul Anda ([**PRD.md §9.1**](./PRD.md#L246)).
- Untuk `routes/web.php`, gunakan mode *append-only* di dalam blok komentar `// ==== Modul N ====`. Jangan mengedit `layouts/*`, `migrations/*`, atau `RatingLySeeder.php` tanpa izin pemilik repo.

### Langkah 4: Verifikasi & Self-Audit Lokal Sebelum Commit
Sebelum melakukan commit, developer dan AI Agent wajib memastikan semua pemeriksaan berikut bersih:
```bash
# 1. Jalankan migrasi & seeder jika menyentuh struktur/data
php artisan migrate:fresh --seed

# 2. Jalankan minimal Feature Test modul + seluruh test suite
php artisan test

# 3. Cek style PSR-12 jika Laravel Pint terpasang
vendor/bin/pint --test

# 4. Pastikan build aset Tailwind/Vite bersih
npm run build
```
Lakukan pula pemeriksaan cepat atas file yang diubah:
- Tidak ada file milik Orang/Modul lain yang ikut termodifikasi (`git diff --name-only`).
- Tidak ada `validate(` di dalam `app/Http/Controllers/`.
- Tidak ada `::where(` / `::count(` / `DB::` di dalam `resources/views/`.
- Skor rating menggunakan `DECIMAL(2,1)` / `DECIMAL(3,2)`, bukan `float`.

### Langkah 5: Commit dengan Conventional Commits
Gunakan format: `<tipe>(modul-{n}): <penjelasan ringkas imperatif>`

| Tipe | Penggunaan | Contoh |
| :--- | :--- | :--- |
| **`feat`** | Penambahan fitur baru | `feat(modul-4): tambah form slider 4 kriteria dan upload struk` |
| **`fix`** | Perbaikan bug | `fix(modul-3): perbaiki filter minWifiScore saat nilai kosong` |
| **`refactor`** | Perapihan kode tanpa ubah fungsi | `refactor(modul-2): pisah logika galeri foto ke PlaceService` |
| **`test`** | Penambahan/perbaikan test | `test(modul-1): tambah feature test registrasi dan update profil` |
| **`docs`** | Pembaruan dokumentasi | `docs(workflow): samakan aturan clean code ai agent` |

```bash
git add <file-modul-sendiri>
git commit -m "feat(modul-4): tambah form slider 4 kriteria dan upload struk"
```

### Langkah 6: Push & Buka Pull Request ke `development`
```bash
git push -u origin feat/modul-4-criteria-slider
```
Saat membuka PR di GitHub (target base: **`development`**, bukan `main`):
1. Cantumkan **Modul & Orang ke berapa** yang dikerjakan.
2. Jelaskan ringkas perubahan + daftar file yang disentuh (dan alasan bila menambah relasi/scope di Model).
3. Lampirkan hasil `php artisan test` dan screenshot UI (Light/Dark jika menyentuh tampilan).
4. Tunggu review & merge oleh pemilik repo (`@Apewww`).

---

## 3. Definition of Done & Checklist Review Sebelum Merge

Setiap PR dari anggota maupun AI Agent wajib memenuhi seluruh poin berikut:
- [ ] **Cakupan File**: Hanya menyentuh file milik Orang/Modul sendiri ([PRD.md §9.1](./PRD.md#L246)) + `routes/web.php` blok modul sendiri.
- [ ] **Ukuran Kode**: Method ≤ 30 baris, Controller ≤ 100 baris, Service ≤ 200 baris, parameter ≤ 3, tanpa *nested if-else* > 2 level.
- [ ] **Arsitektur Bersih**: Input tervalidasi di Form Request, logika bisnis di `app/Services/`, filter lewat Query Scope + *eager loading*, nol query DB di `.blade.php`.
- [ ] **Konsistensi Domain**: Skor memakai `DECIMAL` (bukan `FLOAT`), bobot review lewat `RatingCalculationService` (`1.5×` vs `1.0×`), AJAX response memakai `{ "success", "count", "active" }`.
- [ ] **UI Anti-Slop**: Responsif desktop (`1024px+`) dan mobile (`360px`), Light & Dark konsisten, memakai Lucide SVG tanpa emoji Unicode.
- [ ] **Pengujian**: Ada minimal 1 Feature Test (`tests/Feature/`) yang menutup *happy path* + *authorization/validation failure*, dan `php artisan test` lulus 100%.
- [ ] **Build & Lint**: `npm run build` sukses dan kode sesuai standar PSR-12 (`pint --test`).

---

## 4. Rilis ke `main` dan `production`

Hanya dilakukan oleh pemilik repo (`@Apewww`) setelah integrasi di `development` stabil:
1. `development` -> `main` lewat PR untuk snapshot demo dan laporan mata kuliah.
2. `development` -> `production` lewat PR untuk memicu auto-deploy ke `ratingly.raflylabs.com`.
3. Branch protection & `CODEOWNERS` aktif di `main`, `development`, dan `production` (PR + approval code owner wajib; dilarang force-push).

# RatingLy - Platform Review & Rating

Tugas Besar Mata Kuliah **Implementasi Perangkat Lunak (IPL)**  
Program Studi Teknik Informatika, Fakultas Sains dan Informatika, Universitas Jenderal Achmad Yani (Unjani)

---

## Anggota Kelompok 5
1. **Rafly Anggara Putra** ([@Apewww](https://github.com/Apewww)) — Pemilik Repo
2. **Febrian Firmansyah** ([@pepvri](https://github.com/pepvri))
3. **Reqi Fauzan** ([@ReqiFauzan](https://github.com/ReqiFauzan))
4. **Diden Diki Gustiar** ([@heauriee6367-spec](https://github.com/heauriee6367-spec))
5. **Muhammad Ridwan Fauzi** ([@Ridwan3333](https://github.com/Ridwan3333))

---

## Peta Dokumentasi (Single Source of Truth)

Setiap dokumen memiliki peran terpisah agar tidak tumpang tindih:

| Dokumen | Isi & Tanggung Jawab |
| :--- | :--- |
| [**PRD.md**](./PRD.md) | Spesifikasi produk, pembagian tugas Orang 1–5, kontrak fungsi beku (kelas/route/rumus), skema DB, dan matriks kepemilikan file |
| [**AGENTS.md**](./AGENTS.md) | Kaidah arsitektur Laravel 11, batas Clean Code, keamanan, UI Anti-Slop, standar test, dan aturan *shared files* untuk semua AI Agent |
| [**WORKFLOW.md**](./WORKFLOW.md) | Alur Git, penamaan branch (`feat/modul-{n}-{fitur}`), Conventional Commits, langkah verifikasi lokal, dan checklist Pull Request |
| [**.cursorrules**](./.cursorrules) | Ringkasan cepat aturan untuk Cursor AI (merujuk penuh ke `AGENTS.md`) |

---

## Persyaratan Sistem & Tech Stack
- **Backend:** PHP 8.3 (kompatibel ^8.2), Laravel 11.x
- **Database:** MariaDB 10.11 / MySQL / SQLite
- **Frontend:** Blade + Tailwind CSS + Alpine.js + Vite (Node.js ^18 / ^20)

---

## Langkah Menjalankan Project (Local Setup)

1. **Clone Repository**
   ```bash
   git clone https://github.com/Apewww/RatingLy.git
   cd RatingLy
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm ci && npm run build
   ```

3. **Konfigurasi Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) pada file `.env`.

4. **Jalankan Migrasi, Seeder & Storage Link**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
   Seeder utama (`RatingLySeeder` & `RestaurantCatalogSeeder`) mengisi:
   - **5 akun Admin anggota kelompok** (`rafly@ratingly.com`, `febrian@ratingly.com`, `reqi@ratingly.com`, `diden@ratingly.com`, `ridwan@ratingly.com` dengan kata sandi **`admin`**).
   - **1 akun Member demo** (`budi@gmail.com` dengan kata sandi **`password`**).
   - **1 contoh tiap fitur** untuk demo cepat (1 ulasan `verified` + struk SVG, 1 ulasan `pending` + struk SVG, 1 ulasan reguler `unverified` + 1 upvote + 1 bookmark, serta 1 tiket laporan `pending` & 1 `dismissed`).
   - **100 data restoran Indonesia** (`restoran_indonesia_100.json`) beserta thumbnail lokal di `public/images/places/` dan koordinat Google Maps.

5. **Jalankan Development Server**
   ```bash
   php artisan serve
   # Opsional untuk hot-reload frontend: npm run dev
   ```
   Akses di `http://127.0.0.1:8000` (deploy live: [ratingly.raflylabs.com](https://ratingly.raflylabs.com/)). Tombol **Akses Demo Cepat** dan isian login otomatis hanya aktif pada environment `local` dan otomatis disembunyikan saat `APP_ENV=production`.

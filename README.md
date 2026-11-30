# RatingLy - Platform Review & Rating

Tugas Besar Mata Kuliah **Implementasi Perangkat Lunak (IPL)** / **Rekayasa Perangkat Lunak**  
Program Studi Teknik Informatika, Fakultas Sains dan Informatika, Universitas Jenderal Achmad Yani (Unjani)

---

## 👥 Anggota Kelompok
1. **Apew** ([@Apewww](https://github.com/Apewww))
2. **pepvri** ([@pepvri](https://github.com/pepvri))
3. **Reqi Fauzan** ([@ReqiFauzan](https://github.com/ReqiFauzan))
4. **Diden Diki Gustiar** ([@heauriee6367-spec](https://github.com/heauriee6367-spec))
5. **Ridwan** ([@Ridwan3333](https://github.com/Ridwan3333))

---

## 🚀 Persyaratan Sistem & Tech Stack
- **Framework**: Laravel 11.x (PHP ^8.2)
- **Database**: MySQL / MariaDB / SQLite
- **Node.js & NPM**: ^18.x / ^20.x
- **Dependency Manager**: Composer

---

## 🛠️ Langkah Menjalankan Project (Local Setup)

1. **Clone Repository**
   ```bash
   git clone https://github.com/Apewww/RatingLy.git
   cd RatingLy
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript Dependencies**
   ```bash
   npm install && npm run build
   # atau untuk mode development:
   # npm run dev
   ```

4. **Konfigurasi Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Sesuaikan konfigurasi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) pada file `.env`.*

5. **Jalankan Database Migration & Seeder**
   ```bash
   php artisan migrate
   ```

6. **Jalankan Development Server**
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui browser di `http://127.0.0.1:8000`.

---

## 📌 Standar Pengembangan Kelompok & AI Agentic
- Proyek ini menggunakan standar **Clean Code & Service Layer Pattern** di Laravel 11.
- Panduan lengkap alur kerja Git & branching tim tersedia di [**WORKFLOW.md**](./WORKFLOW.md).
- Kebutuhan produk, kontrak fungsi antar-modul, dan skema data tersedia di [**PRD.md**](./PRD.md) — **wajib dibaca sebelum mulai mengerjakan modul apa pun**.
- Panduan arsitektur dan instruksi untuk AI coding tools (Antigravity, Cursor, Claude Code, dll) tersedia di [**AGENTS.md**](./AGENTS.md) dan [**.cursorrules**](./.cursorrules).
- Gunakan format branching yang rapi (`feat/modul-{nomor}-{nama-fitur}`), selalu dibuat dari `development` terbaru.
- Gunakan konvensi penamaan commit yang deskriptif (*Conventional Commits*).
- **Semua perubahan masuk lewat Pull Request (PR).** Tidak ada yang boleh push atau commit langsung ke `main` maupun `production`.
- **Hanya pemilik repo (`@Apewww`) yang boleh men-merge PR.** Anggota lain cukup membuka PR, lalu menunggu review dan persetujuan pemilik — jangan merge sendiri.
- Peran branch: `development` = pusat integrasi, `production` = branch live (auto-deploy ke [ratingly.raflylabs.com](https://ratingly.raflylabs.com/)), `main` = snapshot stabil untuk demo/laporan.
- Ketiga branch (`main`, `development`, `production`) dilindungi *branch protection*: PR + 1 approval dari code owner wajib, force-push dan hapus branch dilarang.

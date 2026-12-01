# Panduan Singkat Setup, Seeder & Merge ke `final` (Untuk Tim A1, A2, A4)

## 1. Setup Lokal (Setelah `git pull`)
```bash
composer install
npm install
php artisan migrate:fresh --seed   # atau: php artisan migrate (jika DB sudah ada)
npm run build
php artisan view:clear
```

> **Aturan Migrasi:** Jangan edit/hapus migrasi yang sudah ada. Jika butuh tabel/kolom baru, buat file migrasi baru (`php artisan make:migration ...`).

---

## 2. Database Seeder (1 Pintu: `DatabaseSeeder.php`)
Cukup jalankan `php artisan db:seed`. Seluruh data dasar sudah otomatis terisi:
- **Tahun Ajaran & Semester:** `2026/2027 · GASAL` (aktif) & `2025/2026 · GENAP` (riwayat Kelas X untuk `siswa.xi`).
- **Kelas:** `X-1`, `XI-1`, `XII-1`.
- **Master Data BK (A3):** `DimensiRiasecSeeder`, `SoalRiasecSeeder`, `MasterPeminatanSeeder` (8 mapel pilihan, 22 profesi, 7 prodi), penugasan Guru BK, dan 1 riwayat tes awal `siswa.xi`.

**Akun Uji (Semua Password: `password123`):**

| Role / Modul | Username | Halaman Awal |
| :--- | :--- | :--- |
| Admin (A1 & A3) | `admin` | `/presensi/admin/riwayat` (BK: `/admin/dashboard`) |
| Budaya Positif (A1) | `budaya.positif` | `/presensi/budaya-positif` |
| Kurikulum (A1) | `kurikulum` | `/presensi/kurikulum` |
| Guru / Guru BK (A1 & A3) | `guru` | `/presensi/guru` (BK: `/bk/dashboard`) |
| Siswa X / XI / XII | `siswa.x`, `siswa.xi`, `siswa.xii` | `/presensi/siswa` (BK: `/siswa/dashboard`) |

> **Untuk A2 & A4:** Buat seeder terpisah (mis. `AkademikSeeder.php` / `OrangTuaSeeder.php`) lalu panggil di `$this->call([...])` pada `DatabaseSeeder.php`. Jangan menghapus akun & seeder yang sudah ada.

---

## 3. Langkah Merge Tim A2 & A4 ke `final`
1. **Commit pekerjaan di branch masing-masing:**
   ```bash
   git add . && git commit -m "chore: simpan perubahan sebelum merge"
   ```
2. **Tarik update dari `final` & selesaikan konflik di lokal:**
   ```bash
   git fetch origin
   git merge origin/final
   ```
   Perhatikan file bersama berikut saat ada konflik:
   - `routes/web.php`: pertahankan blok A1 & A3; isi hanya pada blok `A2` / `A4`.
   - `resources/views/components/sidebar.blade.php`: pertahankan menu Presensi tanpa sub-sidebar & tanpa kode `A1–A4`; sesuaikan hanya `$akademikItems` (A2) atau `Portal Orang Tua` (A4).
   - `app/Http/Controllers/AuthController.php`: tambahkan redirect role A2/A4 pada `$halamanRole` di `loginWeb()`.
   - `database/seeders/DatabaseSeeder.php`: panggil seeder A2/A4 lewat `$this->call([...])`.
   - `vite.config.js`: tambahkan CSS/JS baru A2/A4 jika memakai `@vite(...)`.
3. **Uji lokal setelah merge:**
   ```bash
   php artisan migrate:fresh --seed
   npm run build
   php artisan view:clear
   ```
   Pastikan login role masing-masing, sidebar (font **Plus Jakarta Sans**), dropdown topbar, dan akun A1/A3 berjalan normal.
4. **Push & buat Pull Request ke `final`:**
   ```bash
   git push origin <nama-branch-anda>
   ```

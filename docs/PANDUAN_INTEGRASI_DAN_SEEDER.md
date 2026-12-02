# Panduan Singkat Setup Database & Merge ke `final` (Untuk Tim A1, A2, A4)

## 1. Setup Database (Tanpa Seeder)
Project ini **tidak menggunakan seeder** — seluruh struktur tabel dan data langsung menggunakan database `siakad_sma1` yang sudah ada.

- Setelah menarik update dari `final`, cukup jalankan migrasi terbaru jika ada perubahan skema:
  ```bash
  php artisan migrate
  ```

> **Aturan Migrasi:** Jangan edit/hapus migrasi yang sudah ada. Jika butuh tabel/kolom baru, buat file migrasi baru (`php artisan make:migration ...`).

---

## 2. Akun Uji (Semua Password: `password123`)

| Role / Modul | Username | Halaman Awal |
| :--- | :--- | :--- |
| Admin (A1 & A3) | `admin` | `/presensi/admin/riwayat` (BK: `/admin/dashboard`) |
| Budaya Positif (A1) | `budaya.positif` | `/presensi/budaya-positif` |
| Kurikulum (A1) | `kurikulum` | `/presensi/kurikulum` |
| Guru / Guru BK (A1 & A3) | `guru` | `/presensi/guru` (BK: `/bk/dashboard`) |
| Siswa X / XI / XII | `siswa.x`, `siswa.xi`, `siswa.xii` | `/presensi/siswa` (BK: `/siswa/dashboard`) |

### Khusus Tim A4 (Portal Orang Tua & Profil) — Agar Tidak Mengubah Modul A1, A2, A3
Karena A4 masuk paling akhir, cukup sentuh bagian berikut saja:
1. **`routes/web.php`:** Tambahkan route A4 hanya di blok baru `// A4 - PORTAL ORANG TUA`. Jangan mengubah/menimpa route profil yang sudah dipakai modul lain (`siswa.profil`, `bk.profil`, `admin.profil`, `password.change`).
2. **`resources/views/components/sidebar.blade.php`:** Ubah **hanya** item `Portal Orang Tua` (ganti `'href' => '#'` dengan route/submenu A4). Jangan ubah `$presensiItems`, `$akademikItems`, `$a3Items`, `$isGuruBk`, atau `budaya_positif`.
3. **`app/Http/Controllers/AuthController.php` & `app/Support/WebNavigation.php`:** Update hanya mapping `'ORANG_TUA'` di `loginWeb()` dan `WebNavigation::links()` ke halaman beranda A4 (jangan ubah mapping `SISWA`, `GURU`, `ADMIN`, `BUDAYA_POSITIF`, `KURIKULUM`).
4. **`config/siakad.php` & `resources/css/`:** Jangan ubah label role (`BUDAYA_POSITIF => 'Budaya Positif'`) maupun CSS bersama (`sidebar.css`, `bk/bk.css`, dll.). Jika A4 menambah file CSS/JS baru, daftarkan di `vite.config.js` tanpa menghapus entry lama, pakai font **Plus Jakarta Sans**, lalu jalankan `npm run build` dan `php artisan view:clear`.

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
   - `vite.config.js`: tambahkan CSS/JS baru A2/A4 jika memakai `@vite(...)`.
3. **Build aset & uji lokal:**
   ```bash
   composer install
   npm install && npm run build
   php artisan view:clear
   php artisan route:clear
   ```
   Pastikan login role masing-masing, sidebar (font **Plus Jakarta Sans**), dropdown topbar, dan akun A1/A3 berjalan normal.
4. **Push & buat Pull Request ke `final`:**
   ```bash
   git push origin <nama-branch-anda>
   ```

<?php

/*
|--------------------------------------------------------------------------
| Data dummy terpusat modul A2 (tampilan)
|--------------------------------------------------------------------------
| Hanya untuk data yang BELUM punya tempat di skema/API. Data utama (siswa, nilai, status paket,
| pelengkap) berasal dari database (lihat Database\Seeders\A2DemoWalasSeeder).
|
| TODO: data dari backend — singkatan & label kelompok mapel belum ada kolomnya di tabel `mapel`.
*/

return [
    // kode mapel => singkatan kolom DKN & label kelompok (subteks di tabel kelengkapan).
    // "{rombel}" diganti nama rombel (mis. "Mandarin 1").
    'mapel' => [
        'AGM-01' => ['singkat' => 'PAI', 'kelompok' => 'Agama · rombel campuran'],
        'WJB-02' => ['singkat' => 'Pancasila', 'kelompok' => 'Wajib'],
        'WJB-03' => ['singkat' => 'B. Indonesia', 'kelompok' => 'Wajib'],
        'WJB-04' => ['singkat' => 'Matematika', 'kelompok' => 'Wajib'],
        'WJB-05' => ['singkat' => 'B. Inggris', 'kelompok' => 'Wajib'],
        'FIS' => ['singkat' => 'Fisika', 'kelompok' => 'Wajib'],
        'BIO' => ['singkat' => 'Biologi', 'kelompok' => 'Wajib'],
        'KIM' => ['singkat' => 'Kimia', 'kelompok' => 'Wajib'],
        'WJB-07' => ['singkat' => 'Sejarah', 'kelompok' => 'Wajib'],
        'INF' => ['singkat' => 'Informatika', 'kelompok' => 'Wajib'],
        'BA-03' => ['singkat' => 'B. Mandarin', 'kelompok' => 'Bahasa Asing · {rombel}'],
        'PIL-03' => ['singkat' => 'Geografi', 'kelompok' => 'Wajib'],
        'SOS' => ['singkat' => 'Sosiologi', 'kelompok' => 'Wajib'],
        'PIL-02' => ['singkat' => 'Ekonomi', 'kelompok' => 'Wajib'],
        'WJB-06' => ['singkat' => 'PJOK', 'kelompok' => 'Wajib'],
        'MLK-01' => ['singkat' => 'B. Jawa', 'kelompok' => 'Muatan Lokal'],
        'WJB-01' => ['singkat' => 'Agama', 'kelompok' => 'Wajib'],
        'WJB-08' => ['singkat' => 'Seni Budaya', 'kelompok' => 'Wajib'],
        'AGM-02' => ['singkat' => 'P. Kristen', 'kelompok' => 'Agama · rombel campuran'],
        'AGM-03' => ['singkat' => 'P. Katolik', 'kelompok' => 'Agama · rombel campuran'],
        'AGM-04' => ['singkat' => 'P. Hindu', 'kelompok' => 'Agama · rombel campuran'],
        'AGM-05' => ['singkat' => 'P. Buddha', 'kelompok' => 'Agama · rombel campuran'],
        'BA-01' => ['singkat' => 'B. Jerman', 'kelompok' => 'Bahasa Asing · {rombel}'],
        'BA-02' => ['singkat' => 'B. Jepang', 'kelompok' => 'Bahasa Asing · {rombel}'],
        'BA-04' => ['singkat' => 'B. Arab', 'kelompok' => 'Bahasa Asing · {rombel}'],
        'PIL-01' => ['singkat' => 'PKWU', 'kelompok' => 'Pilihan'],
        'PIL-04' => ['singkat' => 'B. Ind. Lanjut', 'kelompok' => 'Pilihan'],
    ],

    // Urutan baris tab "Kelengkapan per mapel" (Figma wali kelas 4.02). Mapel lain menyusul di akhir.
    'urutan_kelengkapan' => [
        'WJB-04', 'WJB-03', 'WJB-05', 'FIS', 'BIO', 'KIM', 'WJB-07', 'WJB-02', 'INF',
        'AGM-01', 'BA-03', 'PIL-03', 'SOS', 'PIL-02', 'WJB-06', 'MLK-01',
    ],

    // Jumlah kolom mapel yang tampil sebelum kolom "…" di tab Per siswa.
    'kolom_dkn_tampil' => 10,

    // Sapaan kepala dashboard admin (jenis kelamin akun belum ada di tabel user).
    'sapaan' => ['andi.pratama' => 'Pak Andi', 'wahyuni' => 'Bu Wahyuni'],

    // Templat catatan cepat Pelengkap Rapor (Figma wali kelas 3.01).
    'templat_catatan' => [
        'Aktif & bertanggung jawab' => 'Ananda aktif dan bertanggung jawab dalam kegiatan belajar.',
        'Perlu meningkatkan kehadiran' => 'Ananda perlu meningkatkan kehadiran dan ketepatan waktu.',
        'Pertahankan prestasi' => 'Pertahankan prestasi belajar yang sudah baik.',
    ],

    // TODO: data dari backend — tabel `semester` belum punya kolom tanggal mulai/selesai.
    // Kunci: "<nama tahun ajaran> <GANJIL|GENAP>" => [mulai, selesai] (Y-m-d).
    'semester_tanggal' => [
        '2026/2027 GANJIL' => ['2026-07-15', '2026-12-19'],
        '2026/2027 GENAP' => ['2027-01-04', '2027-06-25'],
        '2025/2026 GENAP' => ['2026-01-05', '2026-06-26'],
        '2025/2026 GANJIL' => ['2025-07-14', '2025-12-19'],
        '2024/2025 GENAP' => ['2025-01-06', '2025-06-27'],
        '2024/2025 GANJIL' => ['2024-07-15', '2024-12-20'],
    ],

    // TODO: data dari backend — tabel `mapel` belum punya kolom fase. Kelompok tampilan per fase
    // untuk mapel yang berbeda dari kolom `kelompok` (default: kolom `kelompok` di kedua fase).
    // Fase E = Kelas X, Fase F = Kelas XI & XII.
    'mapel_fase' => [
        'FIS' => ['E' => 'Wajib', 'F' => 'Pilihan'],
        'BIO' => ['E' => 'Wajib', 'F' => 'Pilihan'],
        'KIM' => ['E' => 'Wajib', 'F' => 'Pilihan'],
        'INF' => ['E' => 'Wajib', 'F' => 'Pilihan'],
        'SOS' => ['E' => 'Wajib', 'F' => 'Pilihan'],
        'PIL-02' => ['E' => 'Wajib', 'F' => 'Pilihan'],
        'PIL-03' => ['E' => 'Wajib', 'F' => 'Pilihan'],
    ],

    // TODO: data dari backend — interval capaian (predikat) belum punya tabel/konfigurasi.
    // Batas bawah tiap predikat; urut dari terendah.
    'interval_capaian' => [
        ['min' => 0, 'label' => 'Perlu bimbingan', 'warna' => 'red'],
        ['min' => 60, 'label' => 'Cukup', 'warna' => 'orange'],
        ['min' => 75, 'label' => 'Baik', 'warna' => 'blue'],
        ['min' => 90, 'label' => 'Sangat baik', 'warna' => 'green'],
    ],

    // Siswa contoh default pada pratinjau deskripsi (KKTP & Deskripsi).
    'pratinjau_siswa' => 'Dimas Saputra',

    // TODO: data dari backend — pengaturan Format Rapor yang belum punya kolom (template_rapor/sekolah):
    // kop baris 1–2, logo, kontak, tanda tangan, tanggal rapor, dan komponen selain capaian kompetensi.
    'format_rapor' => [
        'kop_1' => 'PEMERINTAH PROVINSI JAWA TIMUR',
        'kop_2' => 'DINAS PENDIDIKAN',
        'logo' => ['nama' => 'logo_sman1.png', 'info' => 'PNG · 512×512 px'],
        'situs' => 'sman1malang.sch.id',
        'tanggal_sts' => '2026-10-30',
        'tanggal_semester' => '2026-12-18',
        'komponen' => ['kokurikuler' => true, 'ekstrakurikuler' => true, 'ketidakhadiran' => true, 'catatan_wali' => true, 'qr' => false],
        'contoh_siswa' => '2526003', // NIS Citra Lestari (X-B)
    ],

    // TODO: data dari backend — belum ada nilai semester lalu; selisih rata-rata rombel pada Rekap Nilai Guru Mapel
    // (Figma guru mapel 4.2 "+2,1 dari semester lalu"). Kunci = nama rombel.
    'rekap_guru_selisih_semester_lalu' => ['X-A' => 1.6, 'X-B' => 2.1, 'X-C' => -0.8, 'XI-A' => 1.2, 'XI-B' => 0.4, 'XI-C' => 0.9],
];

<?php

namespace App\Support;

class WebNavigation
{
    /**
     * Halaman pertama peran yang tidak punya menu Akademik (A2).
     * Budaya Positif = peran piket modul A1 (Presensi), bukan Guru BK (modul A3).
     */
    public const BERANDA_MODUL_LAIN = ['BUDAYA_POSITIF' => '/presensi/budaya-positif'];

    public static function dashboard(): string
    {
        return array_key_first(self::links())
            ?? self::BERANDA_MODUL_LAIN[AcademicAccess::peranAktif()] ?? '/ganti-sandi';
    }

    public static function links(): array
    {
        return match (AcademicAccess::peranAktif()) {
            'GURU' => ['/guru/dashboard' => 'Dashboard Guru', '/guru/tp' => 'Kelola TP', '/guru/input-nilai' => 'Input Nilai', '/guru/rekap-nilai' => 'Rekap Nilai (DKN)'],
            'WALI_KELAS' => ['/wali-kelas/dashboard' => 'Dashboard Kelas', '/wali-kelas/verifikasi-nilai' => 'Verifikasi Nilai', '/wali-kelas/pelengkap-rapor' => 'Pelengkap Rapor', '/wali-kelas/rekap-nilai' => 'Rekap Nilai (DKN)', '/wali-kelas/cetak-rapor' => 'Cetak Rapor'],
            'KURIKULUM' => [
                '/kurikulum/dashboard' => 'Dashboard', '/kurikulum/tahun-ajaran' => 'Tahun Ajaran', '/kurikulum/mapel' => 'Mata Pelajaran',
                '/kurikulum/rombel' => 'Rombel & Pengampu', '/kurikulum/wali-kelas' => 'Wali Kelas', '/kurikulum/periode-penguncian' => 'Periode & Penguncian',
                '/kurikulum/kktp' => 'KKTP & Deskripsi', '/kurikulum/rekap-nilai' => 'Rekap Nilai (DKN)', '/kurikulum/format-rapor' => 'Format Rapor',
                '/kurikulum/cetak-rapor' => 'Cetak Rapor', '/kurikulum/terbitkan-rapor' => 'Terbitkan Rapor', '/kurikulum/arsip-rapor' => 'Arsip Rapor',
            ],
            'ADMIN' => [
                '/operator/dashboard' => 'Dashboard', '/operator/akun-peran' => 'Akun & Peran', '/operator/data-siswa' => 'Data Siswa',
                '/operator/data-guru' => 'Data Guru', '/operator/data-kelas' => 'Data Kelas', '/operator/relasi-orang-tua' => 'Relasi Orang Tua–Anak',
            ],
            'SUPERADMIN' => ['/superadmin/dashboard' => 'Dashboard Super Admin'],
            'KESISWAAN' => ['/kesiswaan/dashboard' => 'Dashboard Kesiswaan', '/kesiswaan/ekskul' => 'Predikat Ekstrakurikuler'],
            'SISWA' => ['/siswa/beranda' => 'Beranda', '/siswa/nilai' => 'Nilai per Mapel', '/siswa/rapor' => 'Rapor Saya'],
            'ORANG_TUA' => ['/orang-tua/beranda' => 'Beranda', '/orang-tua/nilai' => 'Nilai Anak', '/orang-tua/rapor' => 'Rapor Anak'],
            default => [],
        };
    }
}

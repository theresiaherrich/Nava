<?php

namespace App\Support;
use App\Models\Semester;

class WebNavigation
{
    public static function dashboard(): string
    {
        if (AcademicAccess::peranAktif() === 'ORANG_TUA') {
            return '/portal-orang-tua';
        }
        if (AcademicAccess::peranAktif() === 'BUDAYA_POSITIF') {
            return '/presensi/budaya-positif';
        }

        if (AcademicAccess::peranAktif() === 'GURU' && self::adalahGuruBkAktif()) {
            return '/bk/dashboard';
        }

        return array_key_first(self::links()) ?? '/ganti-sandi';
    }

    private static function adalahGuruBkAktif(): bool
    {
        $semester = Semester::aktif();
        $guru = AcademicAccess::user()->guru;

        return $semester && $guru && $guru->penugasanBkAktif($semester->id_semester)->isNotEmpty();
    }

    public static function links(): array
    {
        return match (AcademicAccess::peranAktif()) {
            'GURU' => self::adalahGuruBkAktif()
                ? ['/jadwal-mengajar' => 'Jadwal Mengajar']
                : ['/guru/dashboard' => 'Dashboard Guru', '/guru/tp' => 'Kelola TP', '/guru/input-nilai' => 'Input Nilai', '/jadwal-mengajar' => 'Jadwal Mengajar'],
            'WALI_KELAS' => ['/wali-kelas/dashboard' => 'Dashboard Kelas', '/wali-kelas/verifikasi-nilai' => 'Verifikasi Nilai', '/wali-kelas/pelengkap-rapor' => 'Pelengkap Rapor', '/wali-kelas/rekap-nilai' => 'Rekap Nilai (DKN)', '/wali-kelas/cetak-rapor' => 'Cetak Rapor'],
            'KURIKULUM' => [
                '/kurikulum/dashboard' => 'Dashboard', '/kurikulum/tahun-ajaran' => 'Tahun Ajaran', '/kurikulum/mapel' => 'Mata Pelajaran',
                '/kurikulum/rombel' => 'Rombel & Pengampu', '/kurikulum/wali-kelas' => 'Wali Kelas', '/kurikulum/periode-penguncian' => 'Periode & Penguncian',
                '/kurikulum/kktp' => 'KKTP & Deskripsi', '/kurikulum/rekap-nilai' => 'Rekap Nilai (DKN)', '/kurikulum/format-rapor' => 'Format Rapor',
                '/kurikulum/cetak-rapor' => 'Cetak Rapor', '/kurikulum/terbitkan-rapor' => 'Terbitkan Rapor', '/kurikulum/arsip-rapor' => 'Arsip Rapor', '/jadwal-mengajar' => 'Jadwal Mengajar',
            ],
            'ADMIN' => [
                '/operator/dashboard' => 'Dashboard', '/operator/akun-peran' => 'Akun & Peran', '/operator/data-siswa' => 'Data Siswa',
                '/operator/data-guru' => 'Data Guru',
                '/operator/data-kelas' => 'Data Kelas',
                // '/operator/relasi-orang-tua' => 'Relasi Orang Tua–Anak',
            ],
            'KESISWAAN' => ['/kesiswaan/dashboard' => 'Dashboard Kesiswaan', '/kesiswaan/ekskul' => 'Predikat Ekstrakurikuler'],
            'BUDAYA_POSITIF' => ['/jadwal-mengajar' => 'Jadwal Mengajar'],
            'SISWA' => ['/siswa/beranda' => 'Beranda', '/siswa/nilai' => 'Nilai per Mapel', '/siswa/rapor' => 'Rapor Saya', '/siswa/riwayat-rapor' => 'Riwayat Rapor'],
            'ORANG_TUA' => [
                '/portal-orang-tua' => 'Beranda',
                '/portal-orang-tua/profil-siswa' => 'Profil Siswa',
                '/portal-orang-tua/rekap-presensi' => 'Rekap Presensi',
                '/portal-orang-tua/akademik-nilai' => 'Akademik dan Nilai',
                '/portal-orang-tua/minat-bakat-karir' => 'Minat, Bakat, dan Karir',
            ],
            default => [],
        };
    }
}

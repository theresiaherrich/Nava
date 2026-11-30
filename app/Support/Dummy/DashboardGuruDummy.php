<?php

namespace App\Support\Dummy;

/**
 * Data dummy Dashboard Guru Mapel (Figma "A2 - Akademik - guru mapel pov": 1.1, dan 1.5 untuk varian kosong).
 * Bentuknya meniru respons GET /api/guru/dashboard supaya mudah diganti nanti.
 *
 * TODO API: ganti seluruh isi kelas ini dengan data dari database
 * (GET /api/guru/dashboard untuk rombel/progres/status paket, GET /api/notifikasi untuk aktivitas).
 */
class DashboardGuruDummy
{
    /** @return array<string, mixed> */
    public static function get(bool $kosong = false): array
    {
        // TODO API: nama panggilan dari data guru login (butuh gelar/sapaan; belum ada di tabel guru).
        $guru = ['panggilan' => 'Bu Siti', 'mapel' => 'Matematika'];

        // TODO API: periode aktif dari /api/guru/dashboard (periode_aktif).
        $periode = [
            'judul' => 'Periode STS dibuka',
            'teks' => 'Isi nilai TP sampai Jumat, 23 Oktober 2026. Setelah itu nilai dikunci untuk Rapor STS.',
        ];

        // TODO API: daftar semester dari master tahun ajaran; semester arsip hanya dapat dilihat.
        $semester = [
            ['id' => 3, 'label' => 'Semester Ganjil 2026/2027', 'aktif' => true],
            ['id' => 2, 'label' => 'Semester Genap 2025/2026', 'aktif' => false],
            ['id' => 1, 'label' => 'Semester Ganjil 2025/2026', 'aktif' => false],
        ];

        // TODO API: rombel yang diampu + progres + status paket nilai.
        // status: terkirim | sedang_diisi | belum_tp | revisi | belum_mulai | disetujui | terkunci
        $rombel = $kosong ? [] : [
            ['id' => 1, 'nama' => 'X-A', 'mapel' => 'Matematika', 'jumlah_tp' => 6, 'jumlah_siswa' => 32, 'terisi' => 100, 'status' => 'terkirim'],
            ['id' => 2, 'nama' => 'X-B', 'mapel' => 'Matematika', 'jumlah_tp' => 6, 'jumlah_siswa' => 32, 'terisi' => 94, 'status' => 'sedang_diisi'],
            ['id' => 3, 'nama' => 'X-C', 'mapel' => 'Matematika', 'jumlah_tp' => 0, 'jumlah_siswa' => 32, 'terisi' => 0, 'status' => 'belum_tp'],
            ['id' => 4, 'nama' => 'XI-A', 'mapel' => 'Matematika', 'jumlah_tp' => 10, 'jumlah_siswa' => 32, 'terisi' => 96, 'status' => 'revisi'],
            ['id' => 5, 'nama' => 'XI-B', 'mapel' => 'Matematika', 'jumlah_tp' => 0, 'jumlah_siswa' => 32, 'terisi' => 0, 'status' => 'belum_mulai'],
            ['id' => 6, 'nama' => 'XI-C', 'mapel' => 'Matematika', 'jumlah_tp' => 5, 'jumlah_siswa' => 32, 'terisi' => 100, 'status' => 'disetujui'],
        ];

        // TODO API: persentase sel nilai terisi dari seluruh rombel (bukan rata-rata sederhana per kartu).
        $statistik = [
            'tp_dibuat' => array_sum(array_column($rombel, 'jumlah_tp')),
            'slot_tp' => count($rombel) * 10,
            'nilai_terisi' => $kosong ? 0 : 58,
        ];

        // TODO API: notifikasi terbaru dari GET /api/notifikasi.
        // jenis: revisi | terkirim | disetujui
        $aktivitas = $kosong ? [] : [
            ['jenis' => 'revisi', 'judul' => 'XI-A dikembalikan oleh wali kelas', 'waktu' => '11 Okt 2026'],
            ['jenis' => 'terkirim', 'judul' => 'X-A dikirim ke wali kelas', 'waktu' => '10 Okt 2026'],
            ['jenis' => 'disetujui', 'judul' => 'XI-C disetujui wali kelas', 'waktu' => '9 Okt 2026'],
        ];

        return compact('guru', 'periode', 'semester', 'rombel', 'statistik', 'aktivitas');
    }
}

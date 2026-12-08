<?php

namespace Database\Seeders;

use App\Models\Mapel;
use App\Models\NilaiTp;
use App\Models\PeriodeNilai;
use App\Models\RiwayatKelas;
use App\Models\Rombel;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\SiswaRombel;
use App\Models\TemplateRapor;
use App\Models\Tp;
use App\Models\User;
use App\Services\PeriodeService;
use App\Services\RaporService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Data demo untuk siswa_demo (NIS DEMO-001, kelas X-B, semester aktif):
 * - nilai per TP untuk 6 mapel (TP 1–2 masuk STS, TP 3–4 diisi SAS);
 * - Rapor STS yang sudah terbit;
 * - Rapor Semester yang masih "belum terbit" (ubah TERBITKAN_SEMESTER ke true untuk menerbitkannya).
 *
 * Hanya MENAMBAH data: mapel, rombel, TP, dan nilai yang sudah ada tidak diubah.
 * Jalankan setelah DemoAccountSeeder:
 *   php artisan db:seed --class=DemoRaporSiswaSeeder
 */
class DemoRaporSiswaSeeder extends Seeder
{
    /** Rapor Semester belum diterbitkan secara default agar status "Belum terbit" tampil. */
    private const TERBITKAN_SEMESTER = false;

    /** kode => [nama, urutan rapor, nilai per TP (4 TP)] */
    private const MAPEL = [
        'MTK' => ['Matematika', 1, [88, 84, 86, 86]],
        'BIN' => ['Bahasa Indonesia', 2, [90, 86, 88, 88]],
        'BIG' => ['Bahasa Inggris', 3, [92, 88, 90, 90]],
        'FIS' => ['Fisika', 4, [72, 70, 74, 72]],
        'BIO' => ['Biologi', 5, [86, 82, 84, 84]],
        'KIM' => ['Kimia', 6, [68, 72, 70, 70]],
    ];

    public function run(PeriodeService $periode, RaporService $rapor): void
    {
        if (! app()->environment('local')) {
            $this->command?->warn('DemoRaporSiswaSeeder dilewati: hanya untuk APP_ENV=local.');

            return;
        }

        $semester = Semester::aktif() ?? throw new RuntimeException('Belum ada semester aktif. Jalankan DemoAccountSeeder terlebih dahulu.');
        $siswa = Siswa::where('nis', 'DEMO-001')->first()
            ?? throw new RuntimeException('Siswa demo DEMO-001 belum ada. Jalankan DemoAccountSeeder terlebih dahulu.');
        $anggota = RiwayatKelas::with('kelas')->where('id_siswa', $siswa->id_siswa)
            ->where('id_semester', $semester->id_semester)->first()
            ?? throw new RuntimeException('Siswa demo belum terdaftar di kelas semester aktif. Jalankan DemoAccountSeeder terlebih dahulu.');

        $guru = User::where('username', 'guru_mapel')->value('id_user');
        $tingkat = $anggota->kelas->tingkat;

        $periodeList = $periode->pastikanAda($semester);
        $sts = $periodeList->firstWhere('jenis', 'STS');
        $sas = $periodeList->firstWhere('jenis', 'SAS');

        foreach (self::MAPEL as $kode => [$nama, $urutanRapor, $nilaiTp]) {
            $mapel = Mapel::firstOrCreate(['kode' => $kode], [
                'nama' => $nama, 'urutan_rapor' => $urutanRapor, 'kelompok' => 'Umum', 'aktif' => true,
            ]);

            $rombel = Rombel::firstOrCreate([
                'id_semester' => $semester->id_semester,
                'id_mapel' => $mapel->id_mapel,
                'nama' => "{$nama} {$tingkat}",
            ]);

            $peserta = SiswaRombel::firstOrCreate([
                'id_rombel' => $rombel->id_rombel,
                'id_riwayat_kelas' => $anggota->id_riwayat_kelas,
            ]);

            foreach ($nilaiTp as $i => $nilai) {
                $urutan = $i + 1;
                $tp = Tp::firstOrCreate(
                    ['id_rombel' => $rombel->id_rombel, 'urutan' => $urutan],
                    ['deskripsi' => "TP {$urutan} {$nama}"],
                );

                NilaiTp::firstOrCreate(
                    ['id_tp' => $tp->id_tp, 'id_siswa_rombel' => $peserta->id_siswa_rombel],
                    [
                        'id_periode' => ($urutan <= 2 ? $sts : $sas)->id_periode,
                        'nilai' => $nilai,
                        'diubah_oleh' => $guru,
                    ],
                );
            }
        }

        $this->rapor($rapor, $anggota, $sts, 'STS', true, $guru);
        $this->rapor($rapor, $anggota, $sas, 'SAS', self::TERBITKAN_SEMESTER, $guru);

        $this->command?->info('Data demo nilai dan rapor siswa_demo siap (Rapor STS terbit; Rapor Semester '
            .(self::TERBITKAN_SEMESTER ? 'terbit' : 'belum terbit').').');
    }

    /** Cetak rapor lewat RaporService (PDF asli) dan, bila diminta, terbitkan. Berulang aman. */
    private function rapor(RaporService $rapor, RiwayatKelas $anggota, PeriodeNilai $periode, string $jenis, bool $terbitkan, ?int $user): void
    {
        $template = TemplateRapor::where('jenis', $jenis)->where('aktif', true)->first()
            ?? TemplateRapor::create([
                'jenis' => $jenis,
                'nama' => $jenis === 'STS' ? 'Rapor STS Kurikulum Merdeka' : 'Rapor Semester Kurikulum Merdeka',
                'versi' => '2026.1',
                'view' => $jenis === 'STS' ? 'rapor.sts' : 'rapor.semester',
                'judul' => $jenis === 'STS' ? 'LAPORAN HASIL BELAJAR — SUMATIF TENGAH SEMESTER' : 'LAPORAN HASIL BELAJAR — SEMESTER',
                'tempat_cetak' => 'Malang',
                'tampilkan_deskripsi' => $jenis !== 'STS',
                'aktif' => true,
            ]);

        [$r] = $rapor->cetak($anggota, $periode, $template);

        if ($terbitkan && $r->status === 'draf') {
            $r->forceFill([
                'status' => 'terbit',
                'diterbitkan_oleh' => $user,
                'waktu_terbit' => Carbon::parse('2026-10-30 09:00', 'Asia/Jakarta'),
            ])->saveQuietly();
        }
    }
}

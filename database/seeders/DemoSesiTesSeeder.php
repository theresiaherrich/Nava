<?php

namespace Database\Seeders;

use App\Models\DimensiRiasec;
use App\Models\HasilTesRiasec;
use App\Models\Kelas;
use App\Models\RiwayatKelas;
use App\Models\Semester;
use App\Models\SesiTes;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Services\RekomendasiService;
use Illuminate\Database\Seeder;

class DemoSesiTesSeeder extends Seeder
{
    public function run(RekomendasiService $rekomendasiService): void
    {
        $semesterAktif = Semester::aktif();
        if (! $semesterAktif) {
            $this->command?->warn('Semester aktif belum ditemukan.');

            return;
        }

        $dimensiList = DimensiRiasec::all()->keyBy('kode');

        // 1. Siswa Demo Kelas X (DEMO-001) — tes aktif di semester berjalan
        $siswaX = Siswa::where('nis', 'DEMO-001')->first();
        if ($siswaX) {
            $riwayatX = RiwayatKelas::where('id_siswa', $siswaX->id_siswa)
                ->where('id_semester', $semesterAktif->id_semester)
                ->first();

            if ($riwayatX) {
                $sesiX = $this->simpanSesiDanSkor(
                    $riwayatX->id_riwayat_kelas,
                    'X',
                    'AIR',
                    [
                        'A' => ['mentah' => 14, 'normal' => 90.0],
                        'I' => ['mentah' => 13, 'normal' => 82.0],
                        'R' => ['mentah' => 12, 'normal' => 74.0],
                        'C' => ['mentah' => 10, 'normal' => 65.0],
                        'S' => ['mentah' => 9,  'normal' => 60.0],
                        'E' => ['mentah' => 8,  'normal' => 55.0],
                    ],
                    $dimensiList,
                    now()->subDays(2)
                );
                $rekomendasiService->hitungDanSimpanMapel($sesiX);
            }
        }

        // 2. Siswa Demo Kelas XI (DEMO-011) — memakai hasil tes Kelas X pada tahun ajaran sebelumnya
        $siswaXI = Siswa::where('nis', 'DEMO-011')->first();
        if ($siswaXI) {
            $tahunAjaranLalu = TahunAjaran::firstOrCreate(
                ['nama' => '2025/2026'],
                ['aktif' => false]
            );
            $semesterLalu = Semester::firstOrCreate(
                ['id_tahun_ajaran' => $tahunAjaranLalu->id_tahun_ajaran, 'nama' => 'GANJIL'],
                ['aktif' => false]
            );
            $kelasXLalu = Kelas::firstOrCreate(
                ['id_tahun_ajaran' => $tahunAjaranLalu->id_tahun_ajaran, 'nama' => 'X-A'],
                ['tingkat' => 'X', 'fase' => Kelas::faseUntuk('X')]
            );
            $riwayatXLalu = RiwayatKelas::updateOrCreate(
                ['id_siswa' => $siswaXI->id_siswa, 'id_semester' => $semesterLalu->id_semester],
                ['id_kelas' => $kelasXLalu->id_kelas]
            );

            $sesiXI = $this->simpanSesiDanSkor(
                $riwayatXLalu->id_riwayat_kelas,
                'X',
                'IRC',
                [
                    'I' => ['mentah' => 14, 'normal' => 92.0],
                    'R' => ['mentah' => 13, 'normal' => 84.0],
                    'C' => ['mentah' => 11, 'normal' => 76.0],
                    'A' => ['mentah' => 10, 'normal' => 64.0],
                    'S' => ['mentah' => 9,  'normal' => 58.0],
                    'E' => ['mentah' => 8,  'normal' => 52.0],
                ],
                $dimensiList,
                now()->subMonths(8)
            );
            $rekomendasiService->hitungDanSimpanMapel($sesiXI);
        }

        // 3. Siswa Demo Kelas XII (DEMO-012) — tes aktif di semester berjalan
        $siswaXII = Siswa::where('nis', 'DEMO-012')->first();
        if ($siswaXII) {
            $riwayatXII = RiwayatKelas::where('id_siswa', $siswaXII->id_siswa)
                ->where('id_semester', $semesterAktif->id_semester)
                ->first();

            if ($riwayatXII) {
                $sesiXII = $this->simpanSesiDanSkor(
                    $riwayatXII->id_riwayat_kelas,
                    'XII',
                    'ECS',
                    [
                        'E' => ['mentah' => 14, 'normal' => 88.0],
                        'C' => ['mentah' => 13, 'normal' => 80.0],
                        'S' => ['mentah' => 12, 'normal' => 75.0],
                        'I' => ['mentah' => 11, 'normal' => 68.0],
                        'A' => ['mentah' => 9,  'normal' => 60.0],
                        'R' => ['mentah' => 8,  'normal' => 52.0],
                    ],
                    $dimensiList,
                    now()->subDay()
                );
                $rekomendasiService->hitungDanSimpanProdi($sesiXII);
            }
        }

        $this->command?->info('Data sesi tes RIASEC demo untuk Kelas X, XI, dan XII berhasil disiapkan.');
    }

    /**
     * @param  array<string, array{mentah: int, normal: float}>  $skorDimensi
     */
    private function simpanSesiDanSkor(
        int $idRiwayatKelas,
        string $tingkat,
        string $kodeHolland,
        array $skorDimensi,
        $dimensiList,
        $waktuSelesai
    ): SesiTes {
        $sesi = SesiTes::updateOrCreate(
            [
                'id_riwayat_kelas' => $idRiwayatKelas,
                'tingkat' => $tingkat,
            ],
            [
                'kode_holland' => $kodeHolland,
                'kode_dominan' => $kodeHolland,
                'skor_r' => $skorDimensi['R']['normal'] ?? 0,
                'skor_i' => $skorDimensi['I']['normal'] ?? 0,
                'skor_a' => $skorDimensi['A']['normal'] ?? 0,
                'skor_s' => $skorDimensi['S']['normal'] ?? 0,
                'skor_e' => $skorDimensi['E']['normal'] ?? 0,
                'skor_c' => $skorDimensi['C']['normal'] ?? 0,
                'waktu_mulai' => (clone $waktuSelesai)->subMinutes(15),
                'waktu_selesai' => $waktuSelesai,
                'status' => 'selesai',
            ]
        );

        foreach ($skorDimensi as $kode => $nilai) {
            if (! isset($dimensiList[$kode])) {
                continue;
            }

            HasilTesRiasec::updateOrCreate(
                [
                    'id_sesi_tes' => $sesi->id_sesi_tes,
                    'id_dimensi' => $dimensiList[$kode]->id_dimensi,
                ],
                [
                    'skor_mentah' => $nilai['mentah'],
                    'skor_normal' => $nilai['normal'],
                ]
            );
        }

        return $sesi;
    }
}

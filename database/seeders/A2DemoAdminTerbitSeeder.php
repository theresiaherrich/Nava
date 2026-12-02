<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\LogAktivitas;
use App\Models\NilaiTp;
use App\Models\PaketNilai;
use App\Models\PeriodeNilai;
use App\Models\Rapor;
use App\Models\RiwayatKelas;
use App\Models\Semester;
use App\Models\SiswaRombel;
use App\Models\TemplateRapor;
use App\Models\User;
use App\Models\VerifikasiNilai;
use App\Services\RaporService;
use Illuminate\Database\Seeder;
use RuntimeException;
use Throwable;

/**
 * Data demo Cetak / Terbit / Arsip rapor Admin Kurikulum (Figma "A2 administrator pov" 7.01–7.05):
 * - template rapor STS & Semester aktif;
 * - PDF rapor STS v1 untuk kelas yang sudah terkunci (X-B, X-G, X-H, X-J) lewat RaporService (berkas PDF asli);
 * - bila X-B terkunci (database siakad_a2_demo_terkunci): koreksi Matematika Dimas Saputra (TP3 8 → 80) menghasilkan v2,
 *   lalu rapor STS X-B diterbitkan 30 Okt 2026 09.00. X-G, X-H, X-J dibiarkan "PDF dibuat, belum terbit".
 *
 * Jalankan SETELAH A2DemoAdminSeeder (dan A2DemoWalasTerkunciSeeder untuk skenario X-B terbit):
 *   php artisan db:seed --class=A2DemoAdminTerbitSeeder
 * Idempoten: rapor yang sudah ada tidak dicetak ulang.
 */
class A2DemoAdminTerbitSeeder extends Seeder
{
    /** Kelas yang dibuatkan PDF beserta waktu cetak v1 (WIB). */
    private const CETAK = ['X-B' => '2026-10-26 14:05', 'X-G' => '2026-10-27 09:10', 'X-H' => '2026-10-27 09:25', 'X-J' => '2026-10-27 09:40'];

    private const DIMAS = '2526004';

    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }
        $sem = Semester::aktif() ?? throw new RuntimeException('Belum ada semester aktif. Jalankan A2DemoAdminSeeder terlebih dahulu.');
        $sts = PeriodeNilai::where('id_semester', $sem->id_semester)->where('jenis', 'STS')->first()
            ?? throw new RuntimeException('Periode STS belum ada. Jalankan A2DemoAdminSeeder terlebih dahulu.');
        $wahyuni = User::where('username', 'wahyuni')->value('id_user');

        $this->template();
        $rapor = app(RaporService::class);

        foreach (self::CETAK as $nama => $waktu) {
            $kelas = Kelas::where('nama', $nama)->where('id_tahun_ajaran', $sem->id_tahun_ajaran)->first();
            if (! $kelas || ! $rapor->statusKelas($kelas, $sts)['dikunci']) {
                $this->command?->warn("Lewati {$nama}: nilai STS belum dikunci di database ini.");

                continue;
            }
            $template = $rapor->pastikanBisaCetak($kelas, $sts);
            $anggota = RiwayatKelas::with('siswa')->where('id_kelas', $kelas->id_kelas)->where('id_semester', $sem->id_semester)->get();
            $xb = $nama === 'X-B';
            $dimas = $xb ? $anggota->first(fn ($a) => $a->siswa->nis === self::DIMAS) : null;
            $tp3 = $dimas ? $this->nilaiTp3Matematika($dimas) : null;

            // Versi awal Dimas memuat salah input TP3 Matematika (8), dikoreksi menjadi 80 pada v2.
            if ($dimas && $tp3 && ! Rapor::where('id_riwayat_kelas', $dimas->id_riwayat_kelas)->where('id_periode', $sts->id_periode)->exists()) {
                $tp3->update(['nilai' => 8]);
            }

            foreach ($anggota as $a) {
                if (Rapor::where('id_riwayat_kelas', $a->id_riwayat_kelas)->where('id_periode', $sts->id_periode)->exists()) {
                    continue;
                }
                try {
                    [$r] = $rapor->cetak($a, $sts, $template);
                } catch (Throwable $e) {
                    $this->command?->warn("Gagal mencetak rapor {$a->siswa->nama}: {$e->getMessage()}");

                    continue;
                }
                $r->forceFill(['dicetak_oleh' => null, 'created_at' => A2DemoWalasSeeder::wib($waktu), 'updated_at' => A2DemoWalasSeeder::wib($waktu)])->saveQuietly();
            }

            if ($xb) {
                $this->koreksiDimas($dimas, $tp3, $sts, $template, $rapor, $wahyuni, $kelas);
                $this->terbitkan($kelas, $sts, $wahyuni);
            }
            $this->command?->info("Rapor STS {$nama}: ".Rapor::where('id_periode', $sts->id_periode)
                ->whereHas('riwayatKelas', fn ($q) => $q->where('id_kelas', $kelas->id_kelas))->count().' berkas.');
        }

        // Log audit 'cetak_rapor' tanpa aktor berasal dari proses seeding ini, bukan aktivitas pengguna: dibersihkan
        // agar tidak memenuhi daftar aktivitas dashboard.
        LogAktivitas::where('aksi', 'cetak_rapor')->whereNull('id_user')->delete();
    }

    private function template(): void
    {
        TemplateRapor::updateOrCreate(['jenis' => 'STS', 'nama' => 'Rapor STS Kurikulum Merdeka'], [
            'versi' => '2026.1', 'view' => 'rapor.sts', 'judul' => 'LAPORAN HASIL BELAJAR — SUMATIF TENGAH SEMESTER',
            'tempat_cetak' => 'Malang', 'tampilkan_deskripsi' => false, 'aktif' => true,
        ]);
        TemplateRapor::updateOrCreate(['jenis' => 'SAS', 'nama' => 'Rapor Semester Kurikulum Merdeka'], [
            'versi' => '2026.1', 'view' => 'rapor.semester', 'judul' => 'LAPORAN HASIL BELAJAR — SEMESTER GANJIL',
            'tempat_cetak' => 'Malang', 'tampilkan_deskripsi' => true, 'aktif' => true,
        ]);
    }

    private function nilaiTp3Matematika(RiwayatKelas $a): ?NilaiTp
    {
        $peserta = SiswaRombel::with('rombel.mapel', 'rombel.tp')->where('id_riwayat_kelas', $a->id_riwayat_kelas)->get()
            ->first(fn ($p) => $p->rombel->mapel->kode === 'WJB-04');
        $tp = $peserta?->rombel->tp->firstWhere('urutan', 3);

        return $tp ? NilaiTp::where('id_tp', $tp->id_tp)->where('id_siswa_rombel', $peserta->id_siswa_rombel)->first() : null;
    }

    /** Koreksi Matematika Dimas: riwayat buka koreksi → kirim → setujui → kunci, lalu rapor v2. */
    private function koreksiDimas(?RiwayatKelas $dimas, ?NilaiTp $tp3, PeriodeNilai $sts, TemplateRapor $template, RaporService $rapor, ?int $wahyuni, Kelas $kelas): void
    {
        if (! $dimas || ! $tp3 || Rapor::where('id_riwayat_kelas', $dimas->id_riwayat_kelas)->where('id_periode', $sts->id_periode)->where('versi', 2)->exists()) {
            return;
        }
        $tp3->update(['nilai' => 80]);

        $paket = PaketNilai::where('id_periode', $sts->id_periode)->where('id_kelas', $kelas->id_kelas)
            ->whereHas('rombel.mapel', fn ($q) => $q->where('kode', 'WJB-04'))->first();
        if ($paket) {
            foreach ([['buka_koreksi', 'Koreksi nilai TP3 Matematika (8 → 80) atas nama Dimas Saputra.', '2026-10-28 10:00', $wahyuni],
                ['kirim', null, '2026-10-28 13:30', null], ['setujui', null, '2026-10-29 08:00', null], ['kunci', null, '2026-10-29 10:00', $wahyuni]] as [$aksi, $catatan, $waktu, $user]) {
                VerifikasiNilai::firstOrNew(['id_paket_nilai' => $paket->id_paket_nilai, 'aksi' => $aksi, 'catatan' => $catatan])
                    ->forceFill(['id_user' => $user, 'created_at' => A2DemoWalasSeeder::wib($waktu)])->save();
            }
        }

        [$v2] = $rapor->cetak($dimas, $sts, $template);
        $v2->forceFill(['dicetak_oleh' => $wahyuni, 'created_at' => A2DemoWalasSeeder::wib('2026-10-30 08:30'), 'updated_at' => A2DemoWalasSeeder::wib('2026-10-30 08:30')])->saveQuietly();
    }

    /** Terbitkan versi terbaru setiap siswa X-B (tanpa notifikasi ulang). */
    private function terbitkan(Kelas $kelas, PeriodeNilai $sts, ?int $wahyuni): void
    {
        $terbaru = Rapor::where('id_periode', $sts->id_periode)->whereHas('riwayatKelas', fn ($q) => $q->where('id_kelas', $kelas->id_kelas))
            ->get()->groupBy('id_riwayat_kelas')->map(fn ($g) => $g->sortByDesc('versi')->first());
        foreach ($terbaru as $r) {
            if ($r->status === 'draf') {
                $r->forceFill(['status' => 'terbit', 'diterbitkan_oleh' => $wahyuni, 'waktu_terbit' => A2DemoWalasSeeder::wib('2026-10-30 09:00')])->saveQuietly();
            }
        }
    }
}

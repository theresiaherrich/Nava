<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\NilaiTp;
use App\Models\PaketNilai;
use App\Models\PelengkapRapor;
use App\Models\PeriodeNilai;
use App\Models\RiwayatKelas;
use App\Models\Rombel;
use App\Models\SiswaRombel;
use App\Models\Tp;
use App\Models\VerifikasiNilai;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use RuntimeException;

/**
 * State "terkunci" Wali Kelas X-B (Figma wali kelas 2.09 / 3.03 / 5.02): semua mapel lengkap, disetujui,
 * lalu dikunci Kurikulum pada 26 Okt 2026; catatan wali 32/32.
 *
 * Jalankan SETELAH A2DemoWalasSeeder:  php artisan db:seed --class=A2DemoWalasTerkunciSeeder
 * Idempoten. Bersifat satu arah: untuk kembali ke skenario berjalan pakai database demo terpisah.
 */
class A2DemoWalasTerkunciSeeder extends Seeder
{
    private const CATATAN = [
        '2526004' => 'Ananda bersemangat dalam olahraga. Tingkatkan kehadiran di kelas.',
        '2526006' => 'Ananda ramah dan suka membantu teman. Perhatikan kehadiran.',
        '2526011' => 'Ananda tenang dan tekun. Tingkatkan keberanian menyampaikan pendapat.',
        '2526013' => 'Ananda teliti dalam mengerjakan tugas. Pertahankan semangat belajarnya.',
        '2526047' => 'Ananda aktif dalam kegiatan kelas. Tingkatkan konsistensi belajar.',
        '2526051' => 'Ananda sopan dan bertanggung jawab. Terus kembangkan minat belajarnya.',
    ];

    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }
        $xb = Kelas::where('nama', 'X-B')->first();
        $sts = PeriodeNilai::where('jenis', 'STS')->first();
        $sas = PeriodeNilai::where('jenis', 'SAS')->first();
        if (! $xb || ! $sts || ! $sas) {
            throw new RuntimeException('Jalankan A2DemoWalasSeeder terlebih dahulu.');
        }
        $anggota = RiwayatKelas::with('siswa')->where('id_kelas', $xb->id_kelas)->where('id_semester', $sts->id_semester)->get();
        $kunci = Carbon::parse('2026-10-26 10:00');

        // Informatika: TP ditulis (6 TP, setengah pertama STS).
        $informatika = Rombel::whereHas('mapel', fn ($q) => $q->where('kode', 'INF'))->first();
        foreach (range(1, 6) as $u) {
            Tp::updateOrCreate(['id_rombel' => $informatika->id_rombel, 'urutan' => $u],
                ['kode' => 'TP'.$u, 'deskripsi' => "Mencapai tujuan pembelajaran Informatika bagian {$u}", 'hanya_sts' => $u <= 3]);
        }

        // Semua nilai X-B lengkap: Lukman TP6 = 85, Maya TP6 = 80, sisanya acak tetap 70–95.
        $rombel = Rombel::with(['tp', 'mapel'])->whereHas('peserta', fn ($q) => $q->whereIn('id_riwayat_kelas', $anggota->pluck('id_riwayat_kelas')))->get();
        foreach ($rombel as $r) {
            $peserta = SiswaRombel::whereIn('id_riwayat_kelas', $anggota->pluck('id_riwayat_kelas'))->where('id_rombel', $r->id_rombel)->get();
            foreach ($peserta as $p) {
                $nis = $anggota->firstWhere('id_riwayat_kelas', $p->id_riwayat_kelas)->siswa->nis;
                foreach ($r->tp as $t) {
                    $ada = NilaiTp::where('id_tp', $t->id_tp)->where('id_siswa_rombel', $p->id_siswa_rombel)->first();
                    if ($ada?->nilai !== null) {
                        continue;
                    }
                    $nilai = match (true) {
                        $r->mapel->kode === 'WJB-04' && $nis === '2526013' && $t->urutan === 6 => 85,
                        $r->mapel->kode === 'WJB-04' && $nis === '2526014' && $t->urutan === 6 => 80,
                        default => 70 + crc32("{$r->mapel->kode}|{$nis}|{$t->urutan}") % 26,
                    };
                    NilaiTp::updateOrCreate(['id_tp' => $t->id_tp, 'id_siswa_rombel' => $p->id_siswa_rombel],
                        ['nilai' => $nilai, 'id_periode' => $t->hanya_sts ? $sts->id_periode : $sas->id_periode]);
                }
            }

            $paket = PaketNilai::updateOrCreate(
                ['id_rombel' => $r->id_rombel, 'id_periode' => $sts->id_periode, 'id_kelas' => $xb->id_kelas],
                ['status' => 'dikunci', 'lengkap' => true, 'waktu_kunci' => $kunci],
            );
            $paket->waktu_kirim ??= Carbon::parse('2026-10-20 09:00');
            $paket->waktu_verifikasi ??= Carbon::parse('2026-10-21 09:00');
            $paket->save();
            if (! VerifikasiNilai::where(['id_paket_nilai' => $paket->id_paket_nilai, 'aksi' => 'kunci'])->exists()) {
                (new VerifikasiNilai)->forceFill(['id_paket_nilai' => $paket->id_paket_nilai, 'aksi' => 'kunci', 'created_at' => $kunci])->save();
            }
        }

        // Catatan wali 32/32.
        foreach ($anggota as $a) {
            if (isset(self::CATATAN[$a->siswa->nis])) {
                PelengkapRapor::where('id_riwayat_kelas', $a->id_riwayat_kelas)->where('id_periode', $sts->id_periode)
                    ->whereNull('catatan_wali')->update(['catatan_wali' => self::CATATAN[$a->siswa->nis]]);
            }
        }

        $this->command?->info('State terkunci X-B siap (dikunci 26 Okt 2026).');
    }
}

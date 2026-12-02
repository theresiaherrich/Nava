<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\RiwayatKelas;
use App\Support\AcademicAccess;
use Illuminate\Contracts\View\View;

/**
 * Halaman web Wali Kelas: Rekap Nilai (DKN) dan Pelengkap Rapor.
 * Data utama dimuat di browser lewat API yang sudah ada (/api/wali/*); controller ini hanya menyiapkan
 * konteks kelas dan data tampilan yang belum disediakan API (resources/data/a2_dummy.php).
 */
class WaliKelasPageController extends Controller
{
    public function rekap(): View
    {
        return view('wali-kelas.rekap', ['halaman' => $this->konteks()]);
    }

    public function pelengkap(): View
    {
        return view('wali-kelas.pelengkap', ['halaman' => $this->konteks()]);
    }

    /** @return array<string, mixed> */
    private function konteks(): array
    {
        $semester = AcademicAccess::semesterAktif();
        $kelas = Kelas::find(AcademicAccess::idKelasWali($semester->id_semester)[0] ?? null);
        $jk = $kelas
            ? RiwayatKelas::join('siswa', 'siswa.id_siswa', '=', 'riwayat_kelas.id_siswa')
                ->where('riwayat_kelas.id_kelas', $kelas->id_kelas)->where('riwayat_kelas.id_semester', $semester->id_semester)
                ->selectRaw("SUM(siswa.jenis_kelamin = 'L') laki, SUM(siswa.jenis_kelamin = 'P') perempuan")->first()
            : null;
        $dummy = require resource_path('data/a2_dummy.php');

        return [
            'kelas' => $kelas?->only(['id_kelas', 'nama']),
            'laki' => (int) ($jk->laki ?? 0),
            'perempuan' => (int) ($jk->perempuan ?? 0),
            'mapel' => $dummy['mapel'],
            'urutan_kelengkapan' => $dummy['urutan_kelengkapan'],
            'kolom_dkn_tampil' => $dummy['kolom_dkn_tampil'],
            'templat_catatan' => $dummy['templat_catatan'],
        ];
    }
}

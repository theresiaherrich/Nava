<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\LogAktivitas;
use App\Models\RiwayatKelas;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Halaman Operator (Figma "A2 administrator pov" 2.01–2.10). */
class OperatorPageController extends AdminPageController
{
    public function dashboard(): View
    {
        $sem = $this->semester();
        $siswa = RiwayatKelas::where('id_semester', $sem->id_semester)->count();
        $terhubung = DB::table('orang_tua_siswa')->join('riwayat_kelas', 'riwayat_kelas.id_siswa', '=', 'orang_tua_siswa.id_siswa')
            ->where('riwayat_kelas.id_semester', $sem->id_semester)->distinct()->count('orang_tua_siswa.id_siswa');
        $impor = LogAktivitas::where('aksi', 'impor_siswa')->latest('created_at')->first();
        $ikon = ['impor_siswa' => 'upload', 'impor_guru' => 'upload', 'buat_akun' => 'key', 'hubungkan_orang_tua' => 'link', 'salin_kelas' => 'building'];

        return view('admin.operator.dashboard', [
            'sapaan' => $this->sapaan(),
            'hariIni' => $this->hariIni(),
            'stat' => [
                'akun' => User::where('status_akun', 'aktif')->count(),
                'siswa' => $siswa,
                'kelas' => Kelas::where('id_tahun_ajaran', $sem->id_tahun_ajaran)->count(),
                'tahun' => $sem->tahunAjaran->nama,
                'guru' => Guru::count(),
                'asn' => Guru::where('status_kepegawaian', 'ASN')->count(),
                'gtt' => Guru::where('status_kepegawaian', 'GTT')->count(),
                'terhubung' => $terhubung,
            ],
            'tindakan' => array_values(array_filter([
                $siswa - $terhubung > 0 ? ['link', 'orange', ($siswa - $terhubung).' siswa belum terhubung ke akun orang tua', 'Hubungkan', url('/operator/relasi-orang-tua?status=belum')] : null,
                ($n = Guru::whereNull('id_user')->count()) ? ['key', 'orange', $n.' guru belum memiliki akun', 'Buat akun', url('/operator/data-guru?akun=belum')] : null,
                ($impor?->data_sesudah['gagal'] ?? 0) ? ['alert-circle', 'red', $impor->data_sesudah['gagal'].' baris impor gagal ('.($impor->data_sesudah['berkas'] ?? 'berkas impor').')', 'Perbaiki', url('/operator/data-siswa?modal=impor')] : null,
            ])),
            // Aktivitas pengelolaan data (tanpa login/logout/ganti peran).
            'aktivitas' => LogAktivitas::whereNotIn('aksi', ['login', 'logout', 'login_gagal', 'switch_role', 'ganti_peran'])->latest('created_at')->take(5)->get()->map(fn (LogAktivitas $l) => [
                'ikon' => $ikon[$l->aksi] ?? 'info',
                'judul' => $l->data_sesudah['judul'] ?? Str::headline($l->aksi),
                'keterangan' => $l->data_sesudah['keterangan'] ?? $l->nama_entitas,
                'waktu' => self::waktu($l->created_at),
            ]),
        ]);
    }
}

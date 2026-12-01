<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\Agama;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\LogAktivitas;
use App\Models\Mapel;
use App\Models\OrangTua;
use App\Models\RiwayatKelas;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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

    /** Warna badge peran (Figma 2.02). */
    public const WARNA_PERAN = [
        'KURIKULUM' => 'green', 'GURU' => 'blue', 'WALI_KELAS' => 'violet', 'ADMIN' => 'gray', 'KESISWAAN' => 'green',
        'BUDAYA_POSITIF' => 'orange', 'SISWA' => 'gray', 'ORANG_TUA' => 'orange', 'SUPERADMIN' => 'gray',
    ];

    public function akun(Request $request): View
    {
        $peran = $request->query('peran');
        $status = $request->query('status');
        $q = trim((string) $request->query('q'));
        $akun = User::with('roles:id_role,kode,nama')
            ->when($peran, fn ($x) => $x->whereHas('roles', fn ($r) => $r->where('kode', $peran)))
            ->when($status, fn ($x) => $x->where('status_akun', $status))
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('nama', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%")))
            // Staf dulu (urut login terakhir), lalu siswa & orang tua.
            ->orderByRaw("CASE WHEN EXISTS (SELECT 1 FROM role_user ru JOIN roles r ON r.id_role = ru.id_role WHERE ru.id_user = user.id_user AND r.kode IN ('SISWA','ORANG_TUA')) THEN 1 ELSE 0 END")
            ->orderByDesc('last_login_at')->orderBy('nama')
            ->paginate(10)->withQueryString();
        $roles = config('siakad.roles');

        return view('admin.operator.akun', [
            'akun' => $akun,
            'stat' => [
                'total' => User::count(),
                'aktif' => User::where('status_akun', 'aktif')->count(),
                'nonaktif' => User::where('status_akun', 'nonaktif')->count(),
                'guru' => Guru::count(),
                'guruTanpaAkun' => Guru::whereNull('id_user')->count(),
                'ortu' => OrangTua::whereNotNull('id_user')->count(),
                'anak' => DB::table('orang_tua_siswa')->distinct()->count('id_siswa'),
            ],
            'roles' => $roles,
            // Peran yang dapat dipilih manual (Wali Kelas otomatis lewat penetapan; Super Admin hanya lewat CLI).
            'rolesPilih' => array_diff_key($roles, array_flip([...config('siakad.role_otomatis'), ...config('siakad.role_khusus_cli')])),
            'filter' => compact('peran', 'status', 'q'),
        ]);
    }

    public static function loginTerakhir(?Carbon $t): string
    {
        if (! $t) {
            return '—';
        }
        $t = $t->copy()->setTimezone('Asia/Jakarta');

        return match (true) {
            $t->isToday() => 'Hari ini, '.$t->format('H.i'),
            $t->isYesterday() => 'Kemarin, '.$t->format('H.i'),
            default => self::waktu($t, false),
        };
    }

    public function siswa(Request $request): View
    {
        $sem = $this->semester();
        $f = ['tingkat' => $request->query('tingkat'), 'kelas' => $request->query('kelas'), 'agama' => $request->query('agama'), 'q' => trim((string) $request->query('q'))];
        $siswa = Siswa::query()
            ->join('riwayat_kelas as rk', fn ($j) => $j->on('rk.id_siswa', '=', 'siswa.id_siswa')->where('rk.id_semester', $sem->id_semester))
            ->join('kelas', 'kelas.id_kelas', '=', 'rk.id_kelas')
            ->leftJoin('agama', 'agama.id_agama', '=', 'siswa.id_agama')
            ->when($f['tingkat'], fn ($x) => $x->where('kelas.tingkat', $f['tingkat']))
            ->when($f['kelas'], fn ($x) => $x->where('kelas.id_kelas', $f['kelas']))
            ->when($f['agama'], fn ($x) => $x->where('siswa.id_agama', $f['agama']))
            ->when($f['q'] !== '', fn ($x) => $x->where(fn ($w) => $w->where('siswa.nama', 'like', "%{$f['q']}%")->orWhere('siswa.nis', 'like', "%{$f['q']}%")->orWhere('siswa.nisn', 'like', "%{$f['q']}%")))
            ->select('siswa.*', 'kelas.nama as kelas', 'kelas.id_kelas', 'agama.nama as agama')
            ->selectRaw('EXISTS (SELECT 1 FROM orang_tua_siswa ots WHERE ots.id_siswa = siswa.id_siswa) as terhubung')
            ->orderBy('siswa.nama')->paginate(10)->withQueryString();

        return view('admin.operator.siswa', [
            'siswa' => $siswa,
            'total' => DB::table('riwayat_kelas')->where('id_semester', $sem->id_semester)->count(),
            'kelas' => Kelas::where('id_tahun_ajaran', $sem->id_tahun_ajaran)->orderBy('tingkat')->orderBy('nama')->pluck('nama', 'id_kelas'),
            'agama' => Agama::orderBy('id_agama')->pluck('nama', 'id_agama'),
            'filter' => $f,
        ]);
    }

    public function guru(Request $request): View
    {
        $sem = $this->semester();
        $f = ['status' => $request->query('status'), 'mapel' => $request->query('mapel'), 'akun' => $request->query('akun'), 'q' => trim((string) $request->query('q'))];
        $guru = Guru::with(['user.roles:id_role,kode'])
            ->when($f['status'], fn ($x) => $x->where('status_kepegawaian', $f['status']))
            ->when($f['akun'] === 'belum', fn ($x) => $x->whereNull('id_user'))
            ->when($f['mapel'], fn ($x) => $x->whereHas('rombel', fn ($r) => $r->where('id_semester', $sem->id_semester)->where('id_mapel', $f['mapel'])))
            ->when($f['q'] !== '', fn ($x) => $x->where(fn ($w) => $w->where('nama', 'like', "%{$f['q']}%")->orWhere('nip', 'like', "%{$f['q']}%")))
            ->orderBy('nama')->paginate(10)->withQueryString();
        $ids = $guru->pluck('id_guru');
        $mapel = DB::table('guru_rombel')->join('rombel', 'rombel.id_rombel', '=', 'guru_rombel.id_rombel')->join('mapel', 'mapel.id_mapel', '=', 'rombel.id_mapel')
            ->where('rombel.id_semester', $sem->id_semester)->whereIn('guru_rombel.id_guru', $ids)
            ->select('guru_rombel.id_guru', 'mapel.nama')->distinct()->get()->groupBy('id_guru')->map(fn ($g) => $g->pluck('nama')->all());
        $wali = DB::table('wali_kelas')->join('kelas', 'kelas.id_kelas', '=', 'wali_kelas.id_kelas')
            ->where('wali_kelas.id_semester', $sem->id_semester)->whereIn('wali_kelas.id_guru', $ids)->pluck('kelas.nama', 'wali_kelas.id_guru');

        return view('admin.operator.guru', [
            'guru' => $guru, 'mapelDiampu' => $mapel, 'wali' => $wali,
            'total' => Guru::count(), 'asn' => Guru::where('status_kepegawaian', 'ASN')->count(), 'gtt' => Guru::where('status_kepegawaian', 'GTT')->count(),
            'daftarMapel' => Mapel::orderBy('urutan_rapor')->orderBy('nama')->pluck('nama', 'id_mapel'),
            'roles' => config('siakad.roles'),
            'filter' => $f,
        ]);
    }

    public function kelas(Request $request): View
    {
        $aktif = $this->semester();
        $semester = Semester::with('tahunAjaran')->find($request->integer('semester')) ?? $aktif;
        $tingkat = $request->query('tingkat', 'X');
        $daftar = Kelas::where('id_tahun_ajaran', $semester->id_tahun_ajaran)->where('tingkat', $tingkat)->orderBy('nama')->get();
        $jumlah = DB::table('riwayat_kelas')->where('id_semester', $semester->id_semester)->whereIn('id_kelas', $daftar->pluck('id_kelas'))
            ->selectRaw('id_kelas, count(*) n')->groupBy('id_kelas')->pluck('n', 'id_kelas');
        $wali = DB::table('wali_kelas')->join('guru', 'guru.id_guru', '=', 'wali_kelas.id_guru')->where('wali_kelas.id_semester', $semester->id_semester)
            ->whereIn('wali_kelas.id_kelas', $daftar->pluck('id_kelas'))->pluck('guru.nama', 'wali_kelas.id_kelas');
        $pilih = $daftar->firstWhere('id_kelas', $request->integer('kelas')) ?? $daftar->firstWhere('nama', $tingkat.'-B') ?? $daftar->first();
        $q = trim((string) $request->query('q'));
        $anggota = $pilih ? RiwayatKelas::query()->join('siswa', 'siswa.id_siswa', '=', 'riwayat_kelas.id_siswa')->leftJoin('agama', 'agama.id_agama', '=', 'siswa.id_agama')
            ->where('riwayat_kelas.id_semester', $semester->id_semester)->where('riwayat_kelas.id_kelas', $pilih->id_kelas)
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('siswa.nama', 'like', "%{$q}%")->orWhere('siswa.nis', 'like', "%{$q}%")))
            ->select('riwayat_kelas.id_riwayat_kelas', 'siswa.id_siswa', 'siswa.nis', 'siswa.nama', 'siswa.jenis_kelamin', 'agama.nama as agama')
            ->orderBy('siswa.nama')->paginate(10)->withQueryString() : null;
        // Kandidat tambah siswa: siswa aktif yang belum punya kelas asal di semester ini.
        $tanpaKelas = Siswa::where('status', 'aktif')->whereNotIn('id_siswa', DB::table('riwayat_kelas')->where('id_semester', $semester->id_semester)->select('id_siswa'))
            ->orderBy('nama')->limit(200)->get(['id_siswa', 'nis', 'nama']);
        $semua = Kelas::where('id_tahun_ajaran', $semester->id_tahun_ajaran)->orderBy('tingkat')->orderBy('nama')->get(['id_kelas', 'nama', 'tingkat']);
        $waliSemua = DB::table('wali_kelas')->join('guru', 'guru.id_guru', '=', 'wali_kelas.id_guru')->where('wali_kelas.id_semester', $semester->id_semester)->pluck('guru.nama', 'wali_kelas.id_kelas');
        $jumlahSemua = DB::table('riwayat_kelas')->where('id_semester', $semester->id_semester)->selectRaw('id_kelas, count(*) n')->groupBy('id_kelas')->pluck('n', 'id_kelas');

        return view('admin.operator.kelas', [
            'semester' => $semester,
            'daftarSemester' => Semester::with('tahunAjaran')->get()->sortByDesc(fn ($s) => $s->tahunAjaran->nama.$s->nama)
                ->mapWithKeys(fn ($s) => [$s->id_semester => ucfirst(strtolower($s->nama)).' '.$s->tahunAjaran->nama]),
            'tingkat' => $tingkat, 'daftar' => $daftar, 'jumlah' => $jumlah, 'wali' => $wali, 'pilih' => $pilih, 'anggota' => $anggota,
            'tanpaKelas' => $tanpaKelas,
            'tujuan' => $semua->map(fn ($k) => ['id' => $k->id_kelas, 'nama' => $k->nama, 'wali' => $waliSemua[$k->id_kelas] ?? '—', 'jumlah' => $jumlahSemua[$k->id_kelas] ?? 0]),
        ]);
    }

    public function relasi(Request $request): View
    {
        $sem = $this->semester();
        $f = ['status' => $request->query('status'), 'hubungan' => $request->query('hubungan'), 'q' => trim((string) $request->query('q'))];
        $kelasSiswa = fn ($q) => $q->leftJoin('riwayat_kelas as rk', fn ($j) => $j->on('rk.id_siswa', '=', 'siswa.id_siswa')->where('rk.id_semester', $sem->id_semester))
            ->leftJoin('kelas', 'kelas.id_kelas', '=', 'rk.id_kelas');
        $siswaTerhubung = DB::table('orang_tua_siswa')->select('id_siswa');
        $belum = DB::table('riwayat_kelas')->where('id_semester', $sem->id_semester)->whereNotIn('id_siswa', $siswaTerhubung)->count();

        if ($f['status'] === 'belum') {
            // Daftar siswa yang belum punya akun orang tua terhubung ("Lihat daftar →").
            $data = $kelasSiswa(Siswa::query())->whereNotNull('rk.id_riwayat_kelas')->whereNotIn('siswa.id_siswa', $siswaTerhubung)
                ->when($f['q'] !== '', fn ($x) => $x->where('siswa.nama', 'like', "%{$f['q']}%"))
                ->select('siswa.id_siswa', 'siswa.nis', 'siswa.nama', 'kelas.nama as kelas')->orderBy('siswa.nama')->paginate(10)->withQueryString();
        } else {
            $data = OrangTua::query()->with('user:id_user,username')
                ->whereHas('anak')
                ->when($f['status'], fn ($x) => $x->where('status_verifikasi', $f['status']))
                ->when($f['hubungan'], fn ($x) => $x->whereHas('anak', fn ($a) => $a->where('orang_tua_siswa.hubungan', $f['hubungan'])))
                ->when($f['q'] !== '', fn ($x) => $x->where(fn ($w) => $w->where('nama', 'like', "%{$f['q']}%")->orWhereHas('anak', fn ($a) => $a->where('siswa.nama', 'like', "%{$f['q']}%"))))
                ->orderByRaw("CASE WHEN id_user IN (SELECT id_user FROM user WHERE username NOT LIKE 'ortu.%') THEN 0 ELSE 1 END")->orderBy('nama')
                ->paginate(10)->withQueryString();
            $idOrtu = $data->pluck('id_orang_tua');
            $anak = $kelasSiswa(DB::table('orang_tua_siswa')->join('siswa', 'siswa.id_siswa', '=', 'orang_tua_siswa.id_siswa'))
                ->whereIn('orang_tua_siswa.id_orang_tua', $idOrtu)
                ->select('orang_tua_siswa.id_orang_tua', 'orang_tua_siswa.hubungan', 'siswa.id_siswa', 'siswa.nama', 'kelas.nama as kelas')->get()->groupBy('id_orang_tua');
        }

        return view('admin.operator.relasi', [
            'data' => $data, 'anak' => $anak ?? collect(), 'belum' => $belum,
            'terhubung' => DB::table('orang_tua_siswa')->distinct()->count('id_orang_tua'),
            'filter' => $f,
        ]);
    }
}

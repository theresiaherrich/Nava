<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\PaketNilai;
use App\Models\PeriodeNilai;
use App\Models\Rapor;
use App\Models\RiwayatKelas;
use App\Models\Rombel;
use App\Models\Semester;
use App\Models\TahunAjaran;
use App\Models\WaliKelas;
use App\Services\PeriodeService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** Halaman Admin Kurikulum (Figma "A2 administrator pov" 3.01–7.05). */
class KurikulumPageController extends AdminPageController
{
    public function __construct(private PeriodeService $periode) {}

    protected function sts(): PeriodeNilai
    {
        $sem = $this->semester();

        return $this->periode->pastikanAda($sem)->firstWhere('jenis', 'STS');
    }

    /** Status per kelas (dari PeriodeService::ringkasan) + label verifikasi/kunci/rapor untuk tabel. */
    protected function statusKelas(PeriodeNilai $periode): Collection
    {
        $pdf = Rapor::where('id_periode', $periode->id_periode)->join('riwayat_kelas', 'riwayat_kelas.id_riwayat_kelas', '=', 'rapor.id_riwayat_kelas')
            ->selectRaw('riwayat_kelas.id_kelas, COUNT(*) n, SUM(rapor.status = \'terbit\') terbit')->groupBy('riwayat_kelas.id_kelas')->get()->keyBy('id_kelas');

        return collect($this->periode->ringkasan($periode))->map(function (array $k) use ($pdf) {
            $p = collect($k['paket']);
            $siap = $p->whereIn('status', ['disetujui', 'dikunci'])->count();

            return $k + [
                'verifikasi' => $p->isNotEmpty() && $siap === $p->count() ? 'Selesai' : ($p->whereIn('status', ['terkirim', 'disetujui', 'dikunci', 'perlu_revisi'])->isNotEmpty() ? 'Berjalan' : 'Belum'),
                'kunci' => match ($k['status']) {
                    'dikunci' => 'Terkunci', 'dibuka_koreksi' => 'Koreksi', default => 'Terbuka'
                },
                'pdf' => (int) ($pdf[$k['id_kelas']]->n ?? 0),
                'terbit' => (int) ($pdf[$k['id_kelas']]->terbit ?? 0),
                'koreksi' => $p->firstWhere('koreksi', true),
            ];
        });
    }

    public function dashboard(Request $request): View
    {
        $sem = $this->semester();
        $sts = $this->sts();
        $kelas = $this->statusKelas($sts);
        $tingkat = $request->query('tingkat', 'X');
        $q = trim((string) $request->query('q'));
        $paket = PaketNilai::where('id_periode', $sts->id_periode)->join('kelas', 'kelas.id_kelas', '=', 'paket_nilai.id_kelas')
            ->get(['paket_nilai.status', 'paket_nilai.lengkap', 'kelas.tingkat']);
        $progres = collect(['X', 'XI', 'XII'])->mapWithKeys(function ($t) use ($paket) {
            $p = $paket->where('tingkat', $t);
            $n = max(1, $p->count());

            return [$t => [
                'terisi' => round($p->filter(fn ($x) => $x->lengkap || $x->status !== 'draf')->count() / $n * 100),
                'verifikasi' => round($p->whereIn('status', ['disetujui', 'dikunci'])->count() / $n * 100),
                'kunci' => round($p->where('status', 'dikunci')->count() / $n * 100),
            ]];
        });
        $tanpaPengampu = Rombel::where('id_semester', $sem->id_semester)->doesntHave('guru')->count();
        $tanpaWali = Kelas::where('id_tahun_ajaran', $sem->id_tahun_ajaran)->whereNotIn('id_kelas', WaliKelas::where('id_semester', $sem->id_semester)->select('id_kelas'))->orderBy('nama')->pluck('nama');
        $tanpaTp = Rombel::with('mapel:id_mapel,nama')->where('id_semester', $sem->id_semester)->doesntHave('tp')->has('peserta')->get();
        $koreksi = $kelas->whereNotNull('koreksi')->count();
        $aktif = $this->periode->pastikanAda($sem)->first(fn ($p) => $p->status_efektif === 'dibuka');

        return view('admin.kurikulum.dashboard', [
            'sapaan' => $this->sapaan(), 'hariIni' => $this->hariIni(), 'sts' => $sts, 'periodeAktif' => $aktif,
            'stat' => [
                'siswa' => RiwayatKelas::where('id_semester', $sem->id_semester)->count(),
                'kelas' => Kelas::where('id_tahun_ajaran', $sem->id_tahun_ajaran)->count(),
                'guru' => Guru::count(), 'asn' => Guru::where('status_kepegawaian', 'ASN')->count(), 'gtt' => Guru::where('status_kepegawaian', 'GTT')->count(),
                'tanpaPengampu' => $tanpaPengampu, 'tanpaWali' => $tanpaWali,
            ],
            'progres' => $progres,
            'kelas' => $kelas->where('tingkat', $tingkat)->filter(fn ($k) => $q === '' || str_contains(strtolower($k['kelas'].' '.$k['wali_kelas']), strtolower($q)))->values(),
            'totalKelas' => $kelas->count(), 'tingkat' => $tingkat,
            'tindakan' => array_values(array_filter([
                $tanpaPengampu ? ['layers', 'orange', $tanpaPengampu.' rombel belum ada pengampu', 'Atur', url('/kurikulum/rombel?pengampu=kosong')] : null,
                $tanpaWali->isNotEmpty() ? ['user', 'orange', 'Kelas '.$tanpaWali->implode(', ').' belum ada wali kelas', 'Tetapkan', url('/kurikulum/wali-kelas')] : null,
                $koreksi ? ['alert', 'violet', $koreksi.' permintaan koreksi nilai', 'Tinjau', url('/kurikulum/periode-penguncian')] : null,
                ...$tanpaTp->take(2)->map(fn ($r) => ['target', 'red', $r->mapel->nama.' '.$r->nama.' belum ada TP', null, null])->all(),
            ])),
            'rapor' => [
                'siap' => $kelas->where('status', 'siap_dikunci')->count(),
                'kunci' => $kelas->where('status', 'dikunci')->count(),
                'terbit' => $kelas->filter(fn ($k) => $k['terbit'] > 0)->count(),
                'total' => $kelas->count(),
            ],
        ]);
    }

    /** Mata Pelajaran — Figma 3.04 (2222:67288), pop-up Tambah/Edit 3.05 (2222:67720). */
    public function mapel(Request $request): View
    {
        $sem = $this->semester();
        $fase = $request->query('fase') === 'F' ? 'F' : 'E';
        $q = trim((string) $request->query('q'));
        $peta = $this->dummy()['mapel_fase'] ?? [];

        // Jumlah rombel per mapel untuk tingkat fase ini (tingkat rombel = tingkat kelas asal pesertanya).
        $jumlah = DB::table('rombel')->join('siswa_rombel', 'siswa_rombel.id_rombel', '=', 'rombel.id_rombel')
            ->join('riwayat_kelas', 'riwayat_kelas.id_riwayat_kelas', '=', 'siswa_rombel.id_riwayat_kelas')
            ->join('kelas', 'kelas.id_kelas', '=', 'riwayat_kelas.id_kelas')
            ->where('rombel.id_semester', $sem->id_semester)->whereIn('kelas.tingkat', $fase === 'E' ? ['X'] : ['XI', 'XII'])
            ->groupBy('rombel.id_mapel')->selectRaw('rombel.id_mapel, COUNT(DISTINCT rombel.id_rombel) n')->pluck('n', 'id_mapel');

        $semua = Mapel::orderBy('kode')->get();
        $jenisAgama = $semua->where('kelompok', 'Agama')->count();
        $mapel = $semua->filter(fn ($m) => $q === '' || str_contains(strtolower($m->kode.' '.$m->nama), strtolower($q)))
            ->map(fn ($m) => (object) [
                'id' => $m->id_mapel, 'kode' => $m->kode, 'nama' => $m->nama, 'aktif' => $m->aktif, 'kelompokAsli' => $m->kelompok,
                'kelompok' => $peta[$m->kode][$fase] ?? ($m->kelompok ?: 'Wajib'),
                // Mapel agama umum (WJB-01) diwujudkan lewat mapel per agama.
                'rombel' => $m->kode === 'WJB-01' ? $jenisAgama.' jenis' : (int) ($jumlah[$m->id_mapel] ?? 0),
            ])->groupBy('kelompok');

        return view('admin.kurikulum.mapel', ['fase' => $fase, 'mapel' => $mapel, 'total' => $semua->count()]);
    }

    /** Tahun Ajaran & Semester — Figma 3.02 (2222:66779), pop-up Aktifkan 3.03 (2222:67019). */
    public function tahunAjaran(): View
    {
        $aktif = $this->semester();
        $tanggal = $this->dummy()['semester_tanggal'] ?? [];
        $urut = fn (Semester $s) => (int) substr($s->tahunAjaran->nama, 0, 4) * 2 + ($s->nama === 'GENAP' ? 1 : 0);
        $kunciAktif = $urut($aktif);

        $daftar = Semester::with('tahunAjaran')->get()->map(function (Semester $s) use ($tanggal, $urut, $kunciAktif) {
            [$mulai, $selesai] = $tanggal[$s->tahunAjaran->nama.' '.$s->nama] ?? [null, null];
            $k = $urut($s);

            return (object) [
                'id' => $s->id_semester, 'ta' => $s->tahunAjaran->nama, 'nama' => ucfirst(strtolower($s->nama)), 'kunci' => $k,
                'mulai' => $mulai ? Carbon::parse($mulai) : null, 'selesai' => $selesai ? Carbon::parse($selesai) : null,
                'status' => $s->aktif ? 'Aktif' : ($k > $kunciAktif ? 'Akan datang' : 'Selesai'),
            ];
        })->sortBy(fn ($s) => [['Aktif' => 0, 'Akan datang' => 1, 'Selesai' => 2][$s->status], $s->status === 'Akan datang' ? $s->kunci : -$s->kunci])->values();

        $sts = $this->sts();
        $kelasTerbit = Rapor::where('id_periode', $sts->id_periode)->where('rapor.status', 'terbit')
            ->join('riwayat_kelas', 'riwayat_kelas.id_riwayat_kelas', '=', 'rapor.id_riwayat_kelas')->distinct()->count('riwayat_kelas.id_kelas');

        return view('admin.kurikulum.tahun-ajaran', [
            'aktif' => $daftar->firstWhere('status', 'Aktif'), 'daftar' => $daftar,
            'jumlahTa' => TahunAjaran::count(),
            'saran' => ($t = (int) substr(TahunAjaran::max('nama'), 0, 4) + 1).'/'.($t + 1),
            'aktivasi' => [
                'semester' => ucfirst(strtolower($aktif->nama)),
                'kelasTerbit' => $kelasTerbit,
                'kelas' => Kelas::where('id_tahun_ajaran', $aktif->id_tahun_ajaran)->count(),
                'rombel' => Rombel::where('id_semester', $aktif->id_semester)->count(),
                'wali' => WaliKelas::where('id_semester', $aktif->id_semester)->count(),
            ],
        ]);
    }
}

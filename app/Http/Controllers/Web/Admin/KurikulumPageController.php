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
use App\Models\Sekolah;
use App\Models\Semester;
use App\Models\TahunAjaran;
use App\Models\TemplateRapor;
use App\Models\VerifikasiNilai;
use App\Models\WaliKelas;
use App\Services\DknService;
use App\Services\PeriodeService;
use App\Services\RaporService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

    /** Ringkasan rombel satu semester: kelas asal, tingkat, peserta, pengampu (tingkat = tingkat kelas asal peserta). */
    protected function daftarRombel(int $idSemester): Collection
    {
        $asal = DB::table('siswa_rombel')->join('riwayat_kelas', 'riwayat_kelas.id_riwayat_kelas', '=', 'siswa_rombel.id_riwayat_kelas')
            ->join('kelas', 'kelas.id_kelas', '=', 'riwayat_kelas.id_kelas')->join('rombel', 'rombel.id_rombel', '=', 'siswa_rombel.id_rombel')
            ->where('rombel.id_semester', $idSemester)
            ->groupBy('siswa_rombel.id_rombel', 'kelas.id_kelas', 'kelas.nama', 'kelas.tingkat')
            ->selectRaw('siswa_rombel.id_rombel, kelas.id_kelas, kelas.nama, kelas.tingkat, COUNT(*) n')->orderBy('kelas.nama')->get()->groupBy('id_rombel');
        $guru = DB::table('guru_rombel')->join('guru', 'guru.id_guru', '=', 'guru_rombel.id_guru')
            ->join('rombel', 'rombel.id_rombel', '=', 'guru_rombel.id_rombel')->where('rombel.id_semester', $idSemester)
            ->get(['guru_rombel.id_rombel', 'guru.id_guru', 'guru.nama', 'guru.status_kepegawaian'])->groupBy('id_rombel');

        $singkat = collect($this->dummy()['mapel'] ?? [])->map(fn ($m) => $m['singkat']);

        return Rombel::with('mapel:id_mapel,nama,kode,kelompok')->where('id_semester', $idSemester)->orderBy('nama')->get()
            ->map(function (Rombel $r) use ($asal, $guru, $singkat) {
                $kelas = $asal[$r->id_rombel] ?? collect();

                return (object) [
                    'id' => $r->id_rombel,
                    // Rombel reguler bernama kelas saja ("X-A") ditampilkan dengan nama mapelnya ("Matematika X-A").
                    'nama' => preg_match('/^(X|XI|XII)-[A-Z]$/', $r->nama) ? ($singkat[$r->mapel->kode] ?? $r->mapel->nama).' '.$r->nama : $r->nama, 'mapel' => $r->mapel->nama, 'id_mapel' => $r->id_mapel,
                    'kelas' => $kelas->values(), 'tingkat' => $kelas->pluck('tingkat')->unique()->values()->all(),
                    'campuran' => $kelas->count() > 1, 'peserta' => (int) $kelas->sum('n'),
                    'guru' => ($guru[$r->id_rombel] ?? collect())->values(),
                ];
            });
    }

    /** Rombel & Pembagian Mengajar — Figma 3.06 (2222:68188), dropdown Pilih Guru (2222:68523), pop-up Buat Rombel (2222:69184). */
    public function rombel(Request $request): View
    {
        $aktif = $this->semester();
        $daftarSemester = Semester::with('tahunAjaran')->get()->sortByDesc(fn ($s) => $s->tahunAjaran->nama.($s->nama === 'GENAP' ? 2 : 1))
            ->mapWithKeys(fn ($s) => [$s->id_semester => ucfirst(strtolower($s->nama)).' '.$s->tahunAjaran->nama]);
        $idSemester = (int) ($request->query('semester') ?: $aktif->id_semester);
        $f = ['tingkat' => $request->query('tingkat', 'X'), 'mapel' => (string) $request->query('mapel'), 'jenis' => (string) $request->query('jenis'),
            'pengampu' => (string) $request->query('pengampu'), 'q' => strtolower(trim((string) $request->query('q')))];

        $semua = $this->daftarRombel($idSemester);
        $hasil = $semua->filter(fn ($r) => $r->tingkat === [] || in_array($f['tingkat'], $r->tingkat, true))
            ->filter(fn ($r) => $f['mapel'] === '' || (int) $f['mapel'] === $r->id_mapel)
            ->filter(fn ($r) => $f['jenis'] === '' || ($f['jenis'] === 'campuran') === $r->campuran)
            ->filter(fn ($r) => $f['pengampu'] !== 'kosong' || $r->guru->isEmpty())
            ->filter(fn ($r) => $f['q'] === '' || str_contains(strtolower($r->nama.' '.$r->guru->pluck('nama')->implode(' ')), $f['q']))
            // Rombel tanpa pengampu tampil paling atas agar segera diatur.
            ->sortBy(fn ($r) => [$r->guru->isEmpty() ? 0 : 1, $r->nama])->values();
        $hal = LengthAwarePaginator::resolveCurrentPage();
        $data = new LengthAwarePaginator($hasil->forPage($hal, 10)->values(), $hasil->count(), 10, $hal, ['path' => $request->url(), 'query' => $request->query()]);

        // Beban mengajar guru (jumlah rombel semester ini) untuk dropdown Pilih Guru.
        $beban = DB::table('guru_rombel')->join('rombel', 'rombel.id_rombel', '=', 'guru_rombel.id_rombel')->where('rombel.id_semester', $idSemester)
            ->groupBy('guru_rombel.id_guru')->selectRaw('guru_rombel.id_guru, COUNT(*) n, GROUP_CONCAT(DISTINCT rombel.id_mapel) mapel')->get()->keyBy('id_guru');
        $guru = Guru::where('aktif', true)->orderBy('nama')->get(['id_guru', 'nama', 'status_kepegawaian'])->map(fn ($g) => [
            'id' => $g->id_guru, 'nama' => $g->nama, 'status' => $g->status_kepegawaian, 'rombel' => (int) ($beban[$g->id_guru]->n ?? 0),
            'mapel' => array_map('intval', array_filter(explode(',', (string) ($beban[$g->id_guru]->mapel ?? '')))),
        ])->values();

        return view('admin.kurikulum.rombel', [
            'data' => $data, 'filter' => $f, 'idSemester' => $idSemester, 'daftarSemester' => $daftarSemester,
            'ringkas' => ['total' => $semua->count(), 'ada' => $semua->filter(fn ($r) => $r->guru->isNotEmpty())->count(),
                'kosong' => $semua->filter(fn ($r) => $r->guru->isEmpty())->count(), 'campuran' => $semua->where('campuran', true)->count()],
            'daftarMapel' => Mapel::where('aktif', true)->orderBy('nama')->pluck('nama', 'id_mapel'),
            'opsiMapel' => Mapel::where('aktif', true)->orderBy('nama')->pluck('nama', 'id_mapel')->map(fn ($n) => Str::limit(str_replace(' dan Budi Pekerti', '', $n), 26)),
            'kelas' => Kelas::where('id_tahun_ajaran', Semester::find($idSemester)?->id_tahun_ajaran)->orderBy('nama')->get(['id_kelas', 'nama', 'tingkat']),
            'guru' => $guru, 'bebanPenuh' => self::BEBAN_PENUH,
        ]);
    }

    /** Detail Rombel — Figma 3.09 (2222:68891), pop-up Tambah Peserta 3.10 (2222:69853). */
    public function rombelDetail(Request $request, Rombel $rombel): View
    {
        $rombel->load(['mapel', 'guru:id_guru,nama,status_kepegawaian', 'semester.tahunAjaran']);
        $sem = $rombel->semester;
        $peserta = DB::table('siswa_rombel')->join('riwayat_kelas', 'riwayat_kelas.id_riwayat_kelas', '=', 'siswa_rombel.id_riwayat_kelas')
            ->join('siswa', 'siswa.id_siswa', '=', 'riwayat_kelas.id_siswa')->join('kelas', 'kelas.id_kelas', '=', 'riwayat_kelas.id_kelas')
            ->where('siswa_rombel.id_rombel', $rombel->id_rombel);
        $perKelas = (clone $peserta)->groupBy('kelas.id_kelas', 'kelas.nama')->selectRaw('kelas.id_kelas, kelas.nama, COUNT(*) n')->orderBy('kelas.nama')->get()->keyBy('id_kelas');

        // Kelas asal: dari peserta + kelas yang dipilih saat membuat rombel campuran (?asal=1,2).
        $idAsal = $perKelas->keys()->merge(array_filter(array_map('intval', explode(',', (string) $request->query('asal')))))->unique();
        $wali = WaliKelas::with('guru:id_guru,nama')->where('id_semester', $sem->id_semester)->whereIn('id_kelas', $idAsal)->get()->keyBy('id_kelas');
        $asal = Kelas::whereIn('id_kelas', $idAsal)->orderBy('nama')->get(['id_kelas', 'nama', 'tingkat'])
            ->map(fn ($k) => (object) ['id' => $k->id_kelas, 'nama' => $k->nama, 'n' => (int) ($perKelas[$k->id_kelas]->n ?? 0), 'wali' => $wali->get($k->id_kelas)?->guru?->nama]);

        $kelasPilih = (int) $request->query('kelas');
        $q = trim((string) $request->query('q'));
        $data = (clone $peserta)->when($kelasPilih, fn ($w) => $w->where('kelas.id_kelas', $kelasPilih))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('siswa.nama', 'like', "%{$q}%")->orWhere('siswa.nis', 'like', "%{$q}%")))
            ->orderBy('siswa.nama')->select('siswa_rombel.id_siswa_rombel', 'siswa.nis', 'siswa.nama', 'kelas.id_kelas', 'kelas.nama as kelas')
            ->paginate(10)->withQueryString();

        // Calon peserta (pop-up): anggota kelas asal + penanda sudah terdaftar / sudah di rombel lain mapel ini / agama tidak sesuai.
        $lain = DB::table('siswa_rombel')->join('rombel', 'rombel.id_rombel', '=', 'siswa_rombel.id_rombel')
            ->where('rombel.id_semester', $sem->id_semester)->where('rombel.id_mapel', $rombel->id_mapel)->where('rombel.id_rombel', '!=', $rombel->id_rombel)
            ->pluck('rombel.nama', 'siswa_rombel.id_riwayat_kelas');
        $sudah = (clone $peserta)->pluck('siswa_rombel.id_riwayat_kelas')->flip();
        $calon = RiwayatKelas::with('siswa:id_siswa,nis,nama,id_agama,status')->whereIn('id_kelas', $idAsal)->where('id_semester', $sem->id_semester)->get()
            ->sortBy('siswa.nama')->values()->map(fn ($r) => [
                'id' => $r->id_riwayat_kelas, 'nama' => $r->siswa->nama, 'nis' => $r->siswa->nis, 'kelas' => $r->id_kelas,
                'tanda' => match (true) {
                    $sudah->has($r->id_riwayat_kelas) => 'Sudah terdaftar',
                    isset($lain[$r->id_riwayat_kelas]) => 'Sudah di '.$lain[$r->id_riwayat_kelas],
                    $rombel->mapel->id_agama && (int) $r->siswa->id_agama !== (int) $rombel->mapel->id_agama => 'Agama tidak sesuai',
                    $r->siswa->status !== 'aktif' => 'Tidak aktif',
                    default => null,
                },
            ])
            // Siswa yang memang tidak bisa ikut (agama berbeda / tidak aktif) tidak ditampilkan agar daftar ringkas.
            ->reject(fn ($c) => in_array($c['tanda'], ['Agama tidak sesuai', 'Tidak aktif'], true))->values();

        $paket = PaketNilai::where('id_rombel', $rombel->id_rombel)->where('id_periode', $this->periode->pastikanAda($sem)->firstWhere('jenis', 'STS')?->id_periode)->pluck('status');
        $statusSts = match (true) {
            $paket->isEmpty() => ['Belum dibuat', 'gray'],
            $paket->contains('perlu_revisi') => ['Dibuka untuk koreksi', 'violet'],
            $paket->contains('draf') => ['Sedang diisi', 'orange'],
            $paket->contains('terkirim') => ['Menunggu verifikasi', 'blue'],
            $paket->every(fn ($s) => $s === 'dikunci') => ['Terkunci', 'green'],
            default => ['Disetujui', 'green'],
        };

        $beban = DB::table('guru_rombel')->join('rombel', 'rombel.id_rombel', '=', 'guru_rombel.id_rombel')->where('rombel.id_semester', $sem->id_semester)
            ->groupBy('guru_rombel.id_guru')->selectRaw('guru_rombel.id_guru, COUNT(*) n')->pluck('n', 'id_guru');

        return view('admin.kurikulum.rombel-detail', [
            'rombel' => $rombel, 'semesterLabel' => $sem->tahunAjaran->nama.' '.ucfirst(strtolower($sem->nama)),
            'asal' => $asal, 'data' => $data, 'kelasPilih' => $kelasPilih, 'total' => $perKelas->sum('n'),
            'jumlahTp' => $rombel->tp()->count(), 'statusSts' => $statusSts, 'calon' => $calon,
            'guru' => Guru::where('aktif', true)->orderBy('nama')->get(['id_guru', 'nama', 'status_kepegawaian'])
                ->map(fn ($g) => ['id' => $g->id_guru, 'nama' => $g->nama, 'status' => $g->status_kepegawaian, 'rombel' => (int) ($beban[$g->id_guru] ?? 0)]),
            'bebanPenuh' => self::BEBAN_PENUH,
        ]);
    }

    /** Penetapan Wali Kelas — Figma 3.11 (2222:69572). Simpan lewat PUT /api/kurikulum/kelas/{kelas}/wali. */
    public function waliKelas(Request $request): View
    {
        $aktif = $this->semester();
        $daftarSemester = Semester::with('tahunAjaran')->get()->sortByDesc(fn ($s) => $s->tahunAjaran->nama.($s->nama === 'GENAP' ? 2 : 1))
            ->mapWithKeys(fn ($s) => [$s->id_semester => ucfirst(strtolower($s->nama)).' '.$s->tahunAjaran->nama]);
        $sem = Semester::find((int) $request->query('semester')) ?? $aktif;
        $semuaKelas = Kelas::where('id_tahun_ajaran', $sem->id_tahun_ajaran)->orderBy('nama')->get(['id_kelas', 'nama', 'tingkat']);
        $wali = WaliKelas::with('guru:id_guru,nama')->where('id_semester', $sem->id_semester)->get()->keyBy('id_kelas');
        $tanpa = $semuaKelas->reject(fn ($k) => $wali->has($k->id_kelas))->pluck('nama');
        // Default: tingkat yang masih punya kelas tanpa wali.
        $tingkat = $request->query('tingkat') ?: ($semuaKelas->first(fn ($k) => ! $wali->has($k->id_kelas))?->tingkat ?? 'X');
        $jumlah = RiwayatKelas::where('id_semester', $sem->id_semester)->groupBy('id_kelas')->selectRaw('id_kelas, COUNT(*) n')->pluck('n', 'id_kelas');
        $q = strtolower(trim((string) $request->query('q')));

        $baris = $semuaKelas->where('tingkat', $tingkat)->map(fn ($k) => [
            'id' => $k->id_kelas, 'nama' => $k->nama, 'tingkat' => $k->tingkat, 'jumlah' => (int) ($jumlah[$k->id_kelas] ?? 0),
            'guru' => $wali->get($k->id_kelas)?->id_guru, 'namaGuru' => $wali->get($k->id_kelas)?->guru?->nama,
        ])->filter(fn ($k) => $q === '' || str_contains(strtolower($k['nama'].' '.$k['namaGuru']), $q))->values();

        $namaKelas = $semuaKelas->pluck('nama', 'id_kelas');

        return view('admin.kurikulum.wali-kelas', [
            'sem' => $sem, 'daftarSemester' => $daftarSemester, 'tingkat' => $tingkat, 'baris' => $baris, 'tanpa' => $tanpa,
            // Guru yang dapat dipilih: aktif & punya akun (syarat backend). Guru yang sudah menjadi wali kelas lain diberi tanda.
            'guru' => Guru::where('aktif', true)->whereNotNull('id_user')->orderBy('nama')->get(['id_guru', 'nama'])->map(fn ($g) => ['id' => $g->id_guru, 'nama' => $g->nama]),
            'waliDi' => $wali->mapWithKeys(fn ($w) => [$w->id_guru => $namaKelas[$w->id_kelas] ?? '']),
        ]);
    }

    /** Periode & Penguncian — Figma 3.12 (2222:70215), pop-up Ubah jadwal (2222:70492), Kunci (2222:72257), Buka koreksi (2222:72562). */
    public function periode(Request $request): View
    {
        $aktif = $this->semester();
        $semesterTa = Semester::where('id_tahun_ajaran', $aktif->id_tahun_ajaran)->orderByRaw("nama = 'GENAP'")->get();
        $sem = $semesterTa->firstWhere('id_semester', (int) $request->query('semester')) ?? $aktif;
        $periode = $this->periode->pastikanAda($sem->loadMissing('tahunAjaran'));
        $jenis = $request->query('jenis') === 'SAS' ? 'SAS' : 'STS';
        $utama = $periode->firstWhere('jenis', $jenis);
        $lain = $periode->firstWhere('jenis', $jenis === 'STS' ? 'SAS' : 'STS');
        $tingkat = in_array($request->query('tingkat'), ['XI', 'XII'], true) ? $request->query('tingkat') : 'X';

        $semua = $this->statusKelas($utama);
        $kelas = $semua->where('tingkat', $tingkat)->values();
        $idKelas = $kelas->pluck('id_kelas');
        $paket = PaketNilai::with(['rombel.mapel:id_mapel,nama', 'rombel.guru:id_guru,nama'])->where('id_periode', $utama->id_periode)->whereIn('id_kelas', $idKelas)->get();
        $alasan = $paket->where('koreksi', true)->groupBy('id_kelas')->map(fn ($p) => $p->pluck('alasan_koreksi')->filter()->implode('; '));
        $sejak = $paket->where('status', 'dikunci')->groupBy('id_kelas')->map(fn ($p) => $p->max('updated_at'));

        return view('admin.kurikulum.periode', [
            'sem' => $sem, 'semesterTa' => $semesterTa, 'utama' => $utama, 'lain' => $lain, 'jenis' => $jenis, 'tingkat' => $tingkat,
            'kelas' => $kelas, 'alasan' => $alasan, 'sejak' => $sejak, 'siap' => $kelas->where('status', 'siap_dikunci')->values(),
            'semLabel' => ucfirst(strtolower($sem->nama)).' '.$sem->tahunAjaran->nama,
            // Mapel terkunci per kelas untuk pop-up Buka Koreksi.
            'paketKunci' => $paket->where('status', 'dikunci')->groupBy('id_kelas')->map(fn ($p) => $p->map(fn ($x) => [
                'id' => $x->id_paket_nilai, 'mapel' => $x->rombel->mapel->nama, 'guru' => $x->rombel->guru->pluck('nama')->first() ?? '—',
            ])->sortBy('mapel')->values()),
        ]);
    }

    /** KKTP & Deskripsi Capaian — Figma 3.16 (2222:70803). KKTP lewat PUT /api/kurikulum/tp/{tp}/kktp, templat lewat PUT /api/kurikulum/mapel/{id}. */
    public function kktp(Request $request): View
    {
        $sem = $this->semester();
        $dummy = $this->dummy();
        $daftarMapel = Mapel::where('aktif', true)->whereIn('id_mapel', Rombel::where('id_semester', $sem->id_semester)->select('id_mapel'))->orderBy('nama')->get();
        $mapel = $daftarMapel->firstWhere('id_mapel', (int) $request->query('mapel')) ?? $daftarMapel->firstWhere('kode', 'WJB-04') ?? $daftarMapel->first();
        $daftarRombel = Rombel::with('guru:id_guru,nama')->where('id_semester', $sem->id_semester)->where('id_mapel', $mapel?->id_mapel)->orderBy('nama')->get();
        $rombel = $daftarRombel->firstWhere('id_rombel', (int) $request->query('rombel')) ?? $daftarRombel->firstWhere('nama', 'X-B') ?? $daftarRombel->first();
        $tp = $rombel ? $rombel->tp()->get() : collect();

        // Nilai per TP setiap peserta (untuk pratinjau deskripsi). Ambil nilai periode terakhir bila TP dinilai di STS & SAS.
        $peserta = $rombel ? DB::table('siswa_rombel')->join('riwayat_kelas', 'riwayat_kelas.id_riwayat_kelas', '=', 'siswa_rombel.id_riwayat_kelas')
            ->join('siswa', 'siswa.id_siswa', '=', 'riwayat_kelas.id_siswa')->join('kelas', 'kelas.id_kelas', '=', 'riwayat_kelas.id_kelas')
            ->where('siswa_rombel.id_rombel', $rombel->id_rombel)->orderBy('siswa.nama')
            ->get(['siswa_rombel.id_siswa_rombel', 'siswa.nama', 'kelas.nama as kelas']) : collect();
        $nilai = DB::table('nilai_tp')->whereIn('id_siswa_rombel', $peserta->pluck('id_siswa_rombel'))->orderBy('id_periode')
            ->get(['id_siswa_rombel', 'id_tp', 'nilai'])->groupBy('id_siswa_rombel')->map(fn ($n) => $n->keyBy('id_tp')->map(fn ($x) => (float) $x->nilai));
        $contoh = $peserta->map(fn ($p) => ['nama' => $p->nama, 'kelas' => $p->kelas, 'nilai' => $nilai[$p->id_siswa_rombel] ?? (object) []])
            ->sortByDesc(fn ($p) => ($p['nama'] === ($dummy['pratinjau_siswa'] ?? '') ? 1000 : 0) + count((array) $p['nilai']))->values();

        $tersimpan = collect([$mapel?->updated_at, $tp->max('updated_at')])->filter()->max();

        return view('admin.kurikulum.kktp', [
            'sem' => $sem, 'daftarMapel' => $daftarMapel, 'mapel' => $mapel, 'daftarRombel' => $daftarRombel, 'rombel' => $rombel, 'tersimpan' => $tersimpan,
            'tp' => $tp->map(fn ($t) => ['id' => $t->id_tp, 'kode' => $t->kode ?: 'TP'.$t->urutan, 'deskripsi' => $t->deskripsi,
                'kktp' => $t->kktp === null ? null : (float) $t->kktp, 'sts' => (bool) $t->hanya_sts])->values(),
            'contoh' => $contoh->take(40), 'interval' => $dummy['interval_capaian'] ?? [],
            'templat' => ['kuat' => $mapel?->deskripsi_kuat ?: config('siakad.deskripsi_capaian.kuat'), 'penguatan' => $mapel?->deskripsi_penguatan ?: config('siakad.deskripsi_capaian.penguatan')],
        ]);
    }

    /** Rekap Nilai (DKN) — Figma 3.17 (2222:71109), dropdown Ekspor (2222:71674). Nilai per siswa dari DknService (sama dengan API /kurikulum/dkn). */
    public function dkn(Request $request, DknService $dkn): View
    {
        $sem = $this->semester();
        $periode = $this->periode->pastikanAda($sem);
        $jenis = $request->query('periode') === 'semester' ? 'semester' : 'sts';
        $p = $periode->firstWhere('jenis', $jenis === 'sts' ? 'STS' : 'SAS');
        $tingkat = in_array($request->query('tingkat'), ['XI', 'XII'], true) ? $request->query('tingkat') : 'X';
        $tab = $request->query('tab') === 'siswa' ? 'siswa' : 'kelas';
        $q = strtolower(trim((string) $request->query('q')));
        $singkat = collect($this->dummy()['mapel'] ?? [])->map(fn ($m) => $m['singkat']);

        $ringkas = collect($this->periode->ringkasan($p))->where('tingkat', $tingkat)->values();
        $daftarKelas = $ringkas->pluck('kelas', 'id_kelas');
        $idKelas = (int) $request->query('kelas');
        $idMapel = (int) $request->query('mapel');

        // Status paket per kelas × mapel (beberapa rombel satu mapel → status terendah).
        $paket = PaketNilai::query()->join('rombel', 'rombel.id_rombel', '=', 'paket_nilai.id_rombel')->join('mapel', 'mapel.id_mapel', '=', 'rombel.id_mapel')
            ->where('paket_nilai.id_periode', $p->id_periode)->whereIn('paket_nilai.id_kelas', $daftarKelas->keys())
            ->get(['paket_nilai.id_kelas', 'paket_nilai.status', 'paket_nilai.koreksi', 'rombel.id_rombel', 'mapel.id_mapel', 'mapel.kode', 'mapel.nama', 'mapel.urutan_rapor']);
        $tanpaTp = Rombel::whereIn('id_rombel', $paket->pluck('id_rombel')->unique())->doesntHave('tp')->pluck('id_rombel')->flip();
        $mapel = $paket->unique('id_mapel')->sortBy(fn ($m) => [$m->urutan_rapor, $m->nama])
            ->map(fn ($m) => (object) ['id' => $m->id_mapel, 'nama' => $m->nama, 'singkat' => $singkat[$m->kode] ?? Str::limit($m->nama, 10, '')])->values();
        $peringkatStatus = ['tanpa_tp' => 0, 'draf' => 1, 'perlu_revisi' => 2, 'terkirim' => 3, 'disetujui' => 4, 'dikunci' => 5];
        $sel = $paket->groupBy(fn ($x) => $x->id_kelas.':'.$x->id_mapel)->map(fn ($g) => $g->map(fn ($x) => $tanpaTp->has($x->id_rombel) ? 'tanpa_tp' : $x->status)
            ->sortBy(fn ($s) => $peringkatStatus[$s] ?? 1)->first());

        $kelas = $ringkas->filter(fn ($k) => ! $idKelas || $k['id_kelas'] === $idKelas)
            ->filter(fn ($k) => $q === '' || str_contains(strtolower($k['kelas'].' '.$k['wali_kelas']), $q))->values();
        $tampil = $idMapel ? $mapel->where('id', $idMapel)->values() : $mapel->take(9);

        // Rata-rata angkatan & tab per siswa (DknService per kelas).
        $hasil = $ringkas->mapWithKeys(fn ($k) => [$k['id_kelas'] => $dkn->kelas(Kelas::find($k['id_kelas']), $p)]);
        $rata = $hasil->flatMap(fn ($d) => collect($d['siswa'])->pluck('rata_rata'))->filter(fn ($v) => $v !== null);
        $kelasSiswa = $idKelas ?: ($ringkas->firstWhere('kelas', 'X-B')['id_kelas'] ?? $ringkas->first()['id_kelas'] ?? null);
        $totalSiap = $ringkas->sum('mapel_siap');
        $totalPaket = max(1, $ringkas->sum('mapel_total'));

        return view('admin.kurikulum.dkn', [
            'sem' => $sem, 'p' => $p, 'jenis' => $jenis, 'tingkat' => $tingkat, 'tab' => $tab, 'daftarKelas' => $daftarKelas, 'idKelas' => $idKelas,
            'idMapel' => $idMapel, 'mapel' => $mapel, 'tampil' => $tampil, 'kelas' => $kelas, 'sel' => $sel,
            'stat' => [
                'siswa' => RiwayatKelas::where('id_semester', $sem->id_semester)->whereIn('id_kelas', $daftarKelas->keys())->count(),
                'rata' => $rata->isEmpty() ? null : $rata->avg(), 'lengkap' => (int) round($totalSiap / $totalPaket * 100),
                'kunci' => $ringkas->where('status', 'dikunci')->pluck('kelas'), 'kelas' => $ringkas->count(),
                'sekolah' => RiwayatKelas::where('id_semester', $sem->id_semester)->count(), 'jumlahKelasSekolah' => Kelas::where('id_tahun_ajaran', $sem->id_tahun_ajaran)->count(),
            ],
            'siswa' => $kelasSiswa ? $hasil[$kelasSiswa] : null, 'kelasSiswa' => $kelasSiswa, 'singkat' => $singkat,
        ]);
    }

    /** Template aktif per jenis (dipakai juga Cetak Rapor); bila belum ada, objek sementara (tidak disimpan) dengan nilai bawaan. */
    protected function templateRapor(string $jenis): TemplateRapor
    {
        return TemplateRapor::aktifUntuk($jenis) ?? new TemplateRapor([
            'jenis' => $jenis, 'nama' => $jenis === 'STS' ? 'Rapor STS Kurikulum Merdeka' : 'Rapor Semester Kurikulum Merdeka',
            'versi' => '2026.1', 'view' => $jenis === 'STS' ? 'rapor.sts' : 'rapor.semester', 'tempat_cetak' => 'Malang',
            'judul' => $jenis === 'STS' ? 'LAPORAN HASIL BELAJAR — SUMATIF TENGAH SEMESTER' : 'LAPORAN HASIL BELAJAR — SEMESTER GANJIL',
            'tampilkan_deskripsi' => $jenis === 'SAS', 'aktif' => true,
        ]);
    }

    /** Snapshot data rapor satu siswa untuk pratinjau (RaporService::bangun, hanya baca). */
    protected function contohRapor(RiwayatKelas $anggota, PeriodeNilai $periode, TemplateRapor $template): array
    {
        return app(RaporService::class)->bangun($anggota, $periode, $template);
    }

    /** Format Rapor — Figma 7.01 (2222:72904). Template lewat /api/kurikulum/template-rapor; identitas sekolah dikelola Operator. */
    public function formatRapor(): View
    {
        $sem = $this->semester();
        $f = $this->dummy()['format_rapor'] ?? [];
        $periode = $this->periode->pastikanAda($sem);
        $tpl = ['STS' => $this->templateRapor('STS'), 'SAS' => $this->templateRapor('SAS')];
        $anggota = RiwayatKelas::where('id_semester', $sem->id_semester)
            ->whereHas('siswa', fn ($q) => $q->where('nis', $f['contoh_siswa'] ?? ''))->first()
            ?? RiwayatKelas::where('id_semester', $sem->id_semester)->first();

        return view('admin.kurikulum.format-rapor', [
            'sekolah' => Sekolah::find(1), 'f' => $f,
            'template' => collect($tpl)->map(fn ($t) => $t->only(['id_template', 'jenis', 'nama', 'versi', 'view', 'judul', 'tempat_cetak', 'tampilkan_deskripsi'])),
            'contoh' => $anggota ? collect($tpl)->map(fn ($t, $j) => $this->contohRapor($anggota, $periode->firstWhere('jenis', $j), $t)) : null,
        ]);
    }

    /** Status rapor per kelas satu tingkat: terkunci (paket), jumlah siswa, PDF (siswa ber-rapor), terbit, waktu kunci & terbit. */
    protected function statusRapor(PeriodeNilai $p, string $tingkat): Collection
    {
        $ringkas = collect($this->periode->ringkasan($p))->where('tingkat', $tingkat)->values();
        $ids = $ringkas->pluck('id_kelas');
        $siswa = RiwayatKelas::where('id_semester', $p->id_semester)->whereIn('id_kelas', $ids)->groupBy('id_kelas')->selectRaw('id_kelas, COUNT(*) n')->pluck('n', 'id_kelas');
        $rapor = Rapor::join('riwayat_kelas', 'riwayat_kelas.id_riwayat_kelas', '=', 'rapor.id_riwayat_kelas')->where('rapor.id_periode', $p->id_periode)
            ->whereIn('riwayat_kelas.id_kelas', $ids)->groupBy('riwayat_kelas.id_kelas')
            ->selectRaw("riwayat_kelas.id_kelas, COUNT(DISTINCT rapor.id_riwayat_kelas) pdf, COUNT(DISTINCT CASE WHEN rapor.status = 'terbit' THEN rapor.id_riwayat_kelas END) terbit, MAX(rapor.waktu_terbit) waktu_terbit, MAX(rapor.created_at) dibuat")
            ->get()->keyBy('id_kelas');
        $kunci = PaketNilai::where('id_periode', $p->id_periode)->whereIn('id_kelas', $ids)->groupBy('id_kelas')->selectRaw('id_kelas, MAX(waktu_kunci) w')->pluck('w', 'id_kelas');

        return $ringkas->map(fn ($k) => $k + [
            'siswa' => (int) ($siswa[$k['id_kelas']] ?? 0), 'pdf' => (int) ($rapor[$k['id_kelas']]->pdf ?? 0), 'terbit' => (int) ($rapor[$k['id_kelas']]->terbit ?? 0),
            'waktu_terbit' => isset($rapor[$k['id_kelas']]) && $rapor[$k['id_kelas']]->waktu_terbit ? Carbon::parse($rapor[$k['id_kelas']]->waktu_terbit) : null,
            'waktu_kunci' => $k['status'] === 'dikunci' && ! empty($kunci[$k['id_kelas']]) ? Carbon::parse($kunci[$k['id_kelas']]) : null,
        ]);
    }

    /** Cetak & Ekspor Rapor — Figma 7.02 (2222:73237). PDF lewat /api/kurikulum/rapor/cetak, /cetak-kelas, /{id}/unduh. */
    public function cetak(Request $request): View
    {
        $sem = $this->semester();
        $periode = $this->periode->pastikanAda($sem);
        $jenis = $request->query('jenis') === 'SAS' ? 'SAS' : 'STS';
        $p = $periode->firstWhere('jenis', $jenis);
        $tingkat = in_array($request->query('tingkat'), ['XI', 'XII'], true) ? $request->query('tingkat') : 'X';
        $kelasList = $this->statusRapor($p, $tingkat);
        $kelas = $kelasList->firstWhere('id_kelas', (int) $request->query('kelas'))
            ?? $kelasList->first(fn ($k) => $k['pdf'] > 0 && $k['kelas'] === 'X-B') ?? $kelasList->firstWhere('pdf', '>', 0)
            ?? $kelasList->firstWhere('status', 'dikunci') ?? $kelasList->first();
        $q = trim((string) $request->query('q'));

        $anggota = RiwayatKelas::query()->join('siswa', 'siswa.id_siswa', '=', 'riwayat_kelas.id_siswa')
            ->where('riwayat_kelas.id_kelas', $kelas['id_kelas'] ?? 0)->where('riwayat_kelas.id_semester', $sem->id_semester)
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('siswa.nama', 'like', "%{$q}%")->orWhere('siswa.nisn', 'like', "%{$q}%")->orWhere('siswa.nis', 'like', "%{$q}%")))
            ->orderBy('siswa.nama')->select('riwayat_kelas.id_riwayat_kelas', 'siswa.nama', 'siswa.nis', 'siswa.nisn')->paginate(9)->withQueryString();
        $versi = Rapor::where('id_periode', $p->id_periode)->whereIn('id_riwayat_kelas', $anggota->pluck('id_riwayat_kelas'))
            ->orderByDesc('versi')->get(['id_rapor', 'id_riwayat_kelas', 'versi', 'status', 'created_at'])->groupBy('id_riwayat_kelas')->map->first();

        $pilih = $anggota->firstWhere('id_riwayat_kelas', (int) $request->query('siswa'))
            ?? $anggota->first(fn ($a) => $a->nis === ($this->dummy()['format_rapor']['contoh_siswa'] ?? '')) ?? $anggota->first();
        $raporPilih = $pilih ? Rapor::where('id_periode', $p->id_periode)->where('id_riwayat_kelas', $pilih->id_riwayat_kelas)->orderByDesc('versi')->first() : null;
        $template = $this->templateRapor($jenis);
        $data = $raporPilih?->data_final ?? ($pilih ? $this->contohRapor(RiwayatKelas::find($pilih->id_riwayat_kelas), $p, $template) : null);

        return view('admin.kurikulum.cetak', [
            'p' => $p, 'jenis' => $jenis, 'tingkat' => $tingkat, 'kelasList' => $kelasList, 'kelas' => $kelas, 'anggota' => $anggota, 'versi' => $versi,
            'pilih' => $pilih, 'raporPilih' => $raporPilih, 'data' => $data, 'template' => $template->only(['judul', 'tempat_cetak', 'tampilkan_deskripsi']),
            'sekolah' => Sekolah::find(1), 'f' => $this->dummy()['format_rapor'] ?? [],
        ]);
    }

    /** Terbitkan Rapor — Figma 7.03 (2222:73705), pop-up (2222:74082). Terbit lewat POST /api/kurikulum/rapor/terbitkan, tarik lewat /rapor/{id}/cabut. */
    public function terbitkan(Request $request): View
    {
        $sem = $this->semester();
        $periode = $this->periode->pastikanAda($sem);
        $jenis = $request->query('jenis') === 'SAS' ? 'SAS' : 'STS';
        $p = $periode->firstWhere('jenis', $jenis);
        $tingkat = in_array($request->query('tingkat'), ['XI', 'XII'], true) ? $request->query('tingkat') : 'X';
        $q = strtolower(trim((string) $request->query('q')));
        $kelas = $this->statusRapor($p, $tingkat);

        // Akun orang tua terhubung & siswa tanpa akun orang tua per kelas (untuk ringkasan pop-up).
        $anggota = DB::table('riwayat_kelas')->join('siswa', 'siswa.id_siswa', '=', 'riwayat_kelas.id_siswa')
            ->where('riwayat_kelas.id_semester', $sem->id_semester)->whereIn('riwayat_kelas.id_kelas', $kelas->pluck('id_kelas'))
            ->get(['riwayat_kelas.id_kelas', 'siswa.id_siswa', 'siswa.nama']);
        $ortu = DB::table('orang_tua_siswa')->join('orang_tua', 'orang_tua.id_orang_tua', '=', 'orang_tua_siswa.id_orang_tua')
            ->whereNotNull('orang_tua.id_user')->whereIn('orang_tua_siswa.id_siswa', $anggota->pluck('id_siswa'))
            ->get(['orang_tua_siswa.id_siswa', 'orang_tua.id_user'])->groupBy('id_siswa');
        $terbitIds = Rapor::where('id_periode', $p->id_periode)->where('status', 'terbit')->with('riwayatKelas:id_riwayat_kelas,id_kelas')
            ->get(['id_rapor', 'id_riwayat_kelas'])->groupBy(fn ($r) => $r->riwayatKelas->id_kelas)->map(fn ($g) => $g->pluck('id_rapor')->values());

        $baris = $kelas->map(function ($k) use ($anggota, $ortu, $terbitIds) {
            $siswa = $anggota->where('id_kelas', $k['id_kelas']);

            return $k + [
                'akunOrtu' => $siswa->flatMap(fn ($s) => ($ortu[$s->id_siswa] ?? collect())->pluck('id_user'))->unique()->count(),
                'tanpaOrtu' => $siswa->reject(fn ($s) => isset($ortu[$s->id_siswa]))->pluck('nama')->values(),
                'idTerbit' => $terbitIds[$k['id_kelas']] ?? collect(),
                'bisa' => $k['status'] === 'dikunci' && $k['pdf'] > 0 && $k['terbit'] < $k['pdf'],
            ];
        })->filter(fn ($k) => $q === '' || str_contains(strtolower($k['kelas'].' '.$k['wali_kelas']), $q))->values();

        return view('admin.kurikulum.terbitkan', ['p' => $p, 'jenis' => $jenis, 'tingkat' => $tingkat, 'baris' => $baris, 'semLabel' => ucfirst(strtolower($sem->nama))]);
    }

    /** Arsip & Versi Rapor — Figma 7.05 (2222:74498). Setiap versi = baris tabel rapor (data_final + PDF); unduh lewat /api/kurikulum/rapor/{id}/unduh. */
    public function arsip(Request $request): View
    {
        $aktif = $this->semester();
        $daftarTa = TahunAjaran::orderByDesc('nama')->pluck('nama', 'id_tahun_ajaran');
        $idTa = (int) ($request->query('ta') ?: $aktif->id_tahun_ajaran);
        $namaSem = $request->query('semester') === 'GENAP' ? 'GENAP' : ($request->query('semester') === 'GANJIL' ? 'GANJIL' : ($idTa === $aktif->id_tahun_ajaran ? $aktif->nama : 'GANJIL'));
        $sem = Semester::where('id_tahun_ajaran', $idTa)->where('nama', $namaSem)->first();
        $jenis = in_array($request->query('jenis'), ['STS', 'SAS'], true) ? $request->query('jenis') : '';
        $q = trim((string) $request->query('q'));
        $daftarKelas = Kelas::where('id_tahun_ajaran', $idTa)->orderByRaw("CASE tingkat WHEN 'X' THEN 1 WHEN 'XI' THEN 2 ELSE 3 END")->orderBy('nama')->pluck('nama', 'id_kelas');

        $semua = Rapor::query()->join('riwayat_kelas', 'riwayat_kelas.id_riwayat_kelas', '=', 'rapor.id_riwayat_kelas')
            ->join('siswa', 'siswa.id_siswa', '=', 'riwayat_kelas.id_siswa')->join('periode_nilai', 'periode_nilai.id_periode', '=', 'rapor.id_periode')
            ->leftJoin('user', 'user.id_user', '=', 'rapor.dicetak_oleh')
            ->where('periode_nilai.id_semester', $sem?->id_semester ?? 0)
            ->when($jenis, fn ($w) => $w->where('periode_nilai.jenis', $jenis))
            ->when($q !== '', fn ($w) => $w->where('siswa.nama', 'like', "%{$q}%"));
        $adaRapor = (clone $semua)->distinct()->pluck('riwayat_kelas.id_kelas');
        $idKelas = (int) $request->query('kelas') ?: ($daftarKelas->search('X-B') && $adaRapor->contains($daftarKelas->search('X-B')) ? $daftarKelas->search('X-B') : ($adaRapor->first() ?? 0));

        $versi = (clone $semua)->where('riwayat_kelas.id_kelas', $idKelas)
            ->orderBy('siswa.nama')->orderByDesc('rapor.versi')
            ->get(['rapor.id_rapor', 'rapor.id_riwayat_kelas', 'rapor.id_periode', 'rapor.versi', 'rapor.status', 'rapor.created_at', 'rapor.waktu_terbit',
                'siswa.nama', 'periode_nilai.jenis', 'user.nama as oleh']);
        // Alasan versi koreksi: catatan buka koreksi terakhir pada kelas & periode sebelum versi dibuat.
        $koreksi = VerifikasiNilai::query()->join('paket_nilai', 'paket_nilai.id_paket_nilai', '=', 'verifikasi_nilai.id_paket_nilai')
            ->where('verifikasi_nilai.aksi', 'buka_koreksi')->where('paket_nilai.id_kelas', $idKelas)
            ->orderBy('verifikasi_nilai.created_at')->get(['paket_nilai.id_periode', 'verifikasi_nilai.catatan', 'verifikasi_nilai.created_at']);

        $baris = $versi->groupBy(fn ($r) => $r->id_riwayat_kelas.':'.$r->id_periode)->map(function ($g) use ($koreksi) {
            $g = $g->map(function ($r) use ($koreksi) {
                $r->alasan = $r->versi > 1 ? $koreksi->where('id_periode', $r->id_periode)->filter(fn ($k) => $k->created_at <= $r->created_at)->last()?->catatan : null;

                return $r;
            });

            return (object) ['terbaru' => $g->first(), 'versi' => $g->values()];
        })->values();
        $hal = LengthAwarePaginator::resolveCurrentPage();
        $data = new LengthAwarePaginator($baris->forPage($hal, 10)->values(), $baris->count(), 10, $hal, ['path' => $request->url(), 'query' => $request->query()]);

        return view('admin.kurikulum.arsip', [
            'daftarTa' => $daftarTa, 'idTa' => $idTa, 'namaSem' => $namaSem, 'jenis' => $jenis, 'daftarKelas' => $daftarKelas, 'idKelas' => $idKelas,
            'data' => $data, 'kelasNama' => $daftarKelas[$idKelas] ?? '—', 'buka' => (int) $request->query('buka'),
        ]);
    }

    /** "21 September – 23 Oktober 2026" + keterangan relatif (dibuka/ditutup dalam N hari). */
    public static function jadwal(?PeriodeNilai $p): array
    {
        if (! $p?->tgl_buka || ! $p->tgl_tutup) {
            return ['rentang' => 'Jadwal belum diatur', 'ket' => null, 'persen' => 0];
        }
        $buka = $p->tgl_buka->copy()->setTimezone('Asia/Jakarta')->locale('id');
        $tutup = $p->tgl_tutup->copy()->setTimezone('Asia/Jakarta')->locale('id');
        $hari = fn (Carbon $t) => (int) ceil(now()->diffInDays($t, false));
        $ket = match ($p->status_efektif) {
            'belum_dibuka' => 'dibuka dalam '.$hari($buka).' hari',
            'dibuka' => 'ditutup dalam '.max(0, $hari($tutup)).' hari',
            'ditutup' => 'ditutup sejak '.$tutup->translatedFormat('j M Y'),
            'dikunci' => 'dikunci',
            default => null,
        };
        $total = max(1, $buka->diffInSeconds($tutup));

        return [
            'rentang' => $buka->translatedFormat($buka->year === $tutup->year ? 'j F' : 'j F Y').' – '.$tutup->translatedFormat('j F Y'),
            'ket' => $ket, 'buka' => $buka, 'tutup' => $tutup, 'hari' => $hari($buka),
            'persen' => (int) round(min(1, max(0, $buka->diffInSeconds(now(), false) / $total)) * 100),
        ];
    }

    /** Batas beban mengajar (rombel per semester) pada dropdown Pilih Guru. TODO: data dari backend — belum ada aturan beban di backend. */
    public const BEBAN_PENUH = 8;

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

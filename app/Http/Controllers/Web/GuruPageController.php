<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Guru\PaketController;
use App\Http\Controllers\Guru\RombelGuruController;
use App\Http\Controllers\Guru\TpController;
use App\Models\PaketNilai;
use App\Models\Rombel;
use App\Models\Semester;
use App\Models\Tp;
use App\Services\InputNilaiService;
use App\Services\NilaiService;
use App\Services\PeriodeService;
use App\Support\AcademicAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class GuruPageController
{
    public function tp(Request $request, RombelGuruController $guru, TpController $controller): View
    {
        [$semester, $items, $rombel] = $this->pilihan($request, $guru);
        if (! $rombel) {
            return view('academic.kosong', ['title' => 'Kelola Tujuan Pembelajaran']);
        }

        $items = array_map(function (array $item) use ($controller, $rombel) {
            if ($item['id'] === $rombel->id_rombel || $item['id_mapel'] === $rombel->id_mapel) {
                $data = $controller->index(Rombel::findOrFail($item['id']))->getData(true)['data'];
                $item['tp'] = array_map(fn ($t) => $t + ['id' => $t['id_tp'], 'sas' => $t['tp_sas']], $data['tp']);
                $item['terkunci'] = $data['terkunci'];
                $item['maks'] = $data['maks'];
            }

            return $item;
        }, $items);

        return view('guru.tp', [
            'rombel' => array_values($items),
            'aktif' => $rombel->id_rombel,
            'maks' => Tp::MAKS_PER_ROMBEL,
            'semester' => $semester->nama.' · '.$semester->tahunAjaran->nama,
        ]);
    }

    public function nilai(Request $request, RombelGuruController $guru, PeriodeService $periodeService, InputNilaiService $input, PaketController $paket): View
    {
        [$semester, $items, $rombel] = $this->pilihan($request, $guru);
        if (! $rombel) {
            return view('academic.kosong', ['title' => 'Input Nilai']);
        }

        $periodeList = $periodeService->pastikanAda($semester);
        $jenis = $request->query('periode') === 'sts' ? 'STS' : ($request->query('periode') === 'semester'
            ? 'SAS' : ($periodeList->firstWhere('status_efektif', 'dibuka')?->jenis ?? 'STS'));
        $periode = $periodeList->firstWhere('jenis', $jenis);
        $paketRequest = Request::create('/', 'GET', ['id_periode' => $periode->id_periode]);
        $paketData = $paket->index($paketRequest, $rombel)->getData(true)['data'];
        $grid = $input->konteks($rombel, $periode, null);

        return view('guru.input-nilai', [
            'rombel' => array_values($items),
            'aktif' => collect($items)->firstWhere('id', $rombel->id_rombel),
            'grid' => $grid,
            'paketData' => $paketData,
            'periode' => $jenis === 'STS' ? 'sts' : 'semester',
        ]);
    }

    /** Rekap Nilai (DKN) Guru Mapel — Figma guru mapel 4.1–4.4 (2230:111076, 2230:111220, 2230:111572, 2230:111771). */
    public function rekap(Request $request, RombelGuruController $guru, PeriodeService $periodeService, NilaiService $nilai): View
    {
        [$semester, $items, $rombel] = $this->pilihan($request, $guru);
        $tab = $request->query('tab') === 'ringkasan' ? 'ringkasan' : 'siswa';
        $semesterMode = $request->query('periode') !== 'sts';
        $periodeList = $semester ? $periodeService->pastikanAda($semester) : collect();
        $sts = $periodeList->firstWhere('jenis', 'STS');
        $periode = $periodeList->firstWhere('jenis', $semesterMode ? 'SAS' : 'STS');
        $selisih = (require resource_path('data/a2_dummy.php'))['rekap_guru_selisih_semester_lalu'] ?? [];

        // Rekap satu rombel memakai aturan NilaiService::hitung (sama dengan Input Nilai & DKN wali kelas).
        $hitungRombel = function (Rombel $r) use ($nilai, $sts, $periode, $semesterMode) {
            $r->loadMissing('mapel');
            $tp = $r->tp()->get();
            $tpTampil = $semesterMode ? $tp : $tp->where('hanya_sts', true)->values();
            $peserta = $nilai->pesertaPeriode($r);
            $nilaiPeserta = $nilai->nilaiPeserta($peserta->pluck('id_siswa_rombel'));
            $kktp = (float) ($r->mapel->kktp_default ?? 75);
            $baris = $peserta->map(function ($p) use ($tp, $tpTampil, $nilaiPeserta, $sts, $semesterMode, $r) {
                $n = $nilaiPeserta->get($p->id_siswa_rombel, collect());
                $h = NilaiService::hitung($tp, $n, $sts?->id_periode);
                $sel = $tpTampil->map(fn (Tp $t) => ['nilai' => $n->get($t->id_tp)?->nilai === null ? null : (float) $n->get($t->id_tp)->nilai, 'kktp' => $t->kktpEfektif($r->mapel)]);
                $dinilai = $sel->whereNotNull('nilai');

                return (object) [
                    'nama' => $p->riwayatKelas->siswa->nama, 'nisn' => $p->riwayatKelas->siswa->nisn ?? $p->riwayatKelas->siswa->nis,
                    'nis' => $p->riwayatKelas->siswa->nis, 'kelas' => $p->riwayatKelas->kelas->nama, 'sel' => $sel->values(),
                    'sts' => $h['nilai_sts'], 'semester' => $h['nilai_akhir'], 'nilai' => $semesterMode ? $h['nilai_akhir'] : $h['nilai_sts'],
                    'terisi' => $dinilai->count(),
                    // Capaian mengikuti Figma guru mapel 4.2: nilai periode (Semester/STS) dibanding KKTP mapel.
                    'capaian' => ($semesterMode ? $h['nilai_akhir'] : $h['nilai_sts']) === null ? null
                        : (($semesterMode ? $h['nilai_akhir'] : $h['nilai_sts']) >= (float) ($r->mapel->kktp_default ?? 75) ? 'Tercapai' : 'Perlu penguatan'),
                ];
            });
            $rata = $baris->pluck('nilai')->filter(fn ($v) => $v !== null);
            $slot = $baris->count() * $tpTampil->count();
            $paket = $periode ? PaketNilai::where('id_rombel', $r->id_rombel)->where('id_periode', $periode->id_periode)->pluck('status') : collect();

            return (object) [
                'rombel' => $r, 'tp' => $tp, 'tpTampil' => $tpTampil, 'baris' => $baris, 'kktp' => $kktp,
                'rata' => $rata->isEmpty() ? null : round($rata->avg(), 1),
                'lengkap' => $slot ? (int) round($baris->sum('terisi') / $slot * 100) : 0,
                'diBawah' => $baris->filter(fn ($b) => $b->nilai !== null && $b->nilai < $kktp)->count(),
                'adaNilai' => $baris->sum('terisi') > 0,
                'status' => match (true) {
                    $tp->isEmpty() => ['Belum ada TP', 'red', false],
                    $baris->sum('terisi') === 0 => ['Belum mulai', 'gray', false],
                    $paket->contains('perlu_revisi') => ['Perlu revisi', 'violet', false],
                    $paket->contains('draf') || $paket->isEmpty() => ['Sedang diisi', 'orange', false],
                    $paket->contains('terkirim') => ['Terkirim', 'blue', false],
                    $paket->every(fn ($s) => $s === 'dikunci') => ['Terkunci', 'green', true],
                    default => ['Disetujui', 'green', false],
                },
            ];
        };

        $ringkasan = $tab === 'ringkasan' ? collect($items)->map(fn ($i) => $hitungRombel(Rombel::findOrFail($i['id']))) : collect();
        $aktif = $rombel ? $hitungRombel($rombel) : null;

        // Tab per siswa: cari + paginasi 10 baris.
        $q = mb_strtolower(trim((string) $request->query('q')));
        $hasil = $aktif ? $aktif->baris->filter(fn ($b) => $q === '' || str_contains(mb_strtolower($b->nama.' '.$b->nisn.' '.$b->nis), $q))->values() : collect();
        $hal = LengthAwarePaginator::resolveCurrentPage();
        $siswa = new LengthAwarePaginator($hasil->forPage($hal, 10)->values(), $hasil->count(), 10, $hal, ['path' => $request->url(), 'query' => $request->query()]);

        return view('guru.rekap-nilai', [
            'items' => $items, 'aktif' => $aktif, 'siswa' => $siswa, 'ringkasan' => $ringkasan, 'tab' => $tab,
            'semesterMode' => $semesterMode, 'semesterLabel' => $semester ? ucfirst(strtolower($semester->nama)).' '.$semester->tahunAjaran->nama : '',
            'selisih' => $rombel ? ($selisih[$rombel->nama] ?? null) : null,
            'totalSiswa' => collect($items)->sum(fn ($i) => Rombel::find($i['id'])?->peserta()->count() ?? 0),
        ]);
    }

    private function pilihan(Request $request, RombelGuruController $guru): array
    {
        $semester = Semester::aktif();
        if (! $semester) {
            return [null, [], null];
        }
        AcademicAccess::guru();
        $items = array_map(fn ($r) => [
            'id' => $r['id_rombel'],
            'kelas' => $r['nama'],
            'judul' => $r['nama'],
            'id_mapel' => $r['mapel']['id_mapel'],
            'mapel' => $r['mapel']['nama'],
            'jumlah_tp' => $r['jumlah_tp'],
        ], $guru->index(Request::create('/', 'GET', ['id_semester' => $semester->id_semester]))->getData(true)['data']);
        $id = $request->integer('rombel') ?: ($items[0]['id'] ?? null);
        abort_if($id && ! in_array($id, array_column($items, 'id'), true), 403);

        return [$semester, $items, $id ? Rombel::findOrFail($id) : null];
    }
}

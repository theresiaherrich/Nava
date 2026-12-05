<?php

namespace App\Http\Controllers\A3_BK\Siswa;

use App\Http\Controllers\Controller;
use App\Models\DimensiRiasec;
use App\Models\RiwayatKelas;
use App\Models\SesiTes;
use App\Services\RekomendasiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * HasilController — hasil tes RIASEC dan rekomendasi mapel/prodi.
 */
class HasilController extends Controller
{
    public function __construct(private RekomendasiService $rekomendasiService) {}

    public function index(Request $request)
    {
        $resolved = $this->resolveSesiData($request);
        if ($resolved instanceof \Illuminate\Http\RedirectResponse) {
            return $resolved;
        }

        return view('bk.siswa.hasil', $resolved);
    }

    public function unduhPdf(Request $request)
    {
        $resolved = $this->resolveSesiData($request);
        if ($resolved instanceof \Illuminate\Http\RedirectResponse) {
            return $resolved;
        }

        $namaFile = 'hasil-riasec-' . str($resolved['siswa']->nama)->slug() . '.pdf';

        return Pdf::loadView('bk.pdf.hasil-riasec', $resolved)
            ->setPaper('a4', 'portrait')
            ->download($namaFile);
    }

    private function resolveSesiData(Request $request): array|\Illuminate\Http\RedirectResponse
    {
        $ctx = $this->getKonteksSiswa();
        $tingkat = $ctx['riwayat']->kelas->tingkat;

        $sesiTesQuery = SesiTes::with(['hasilTes.dimensi'])
            ->where('status', 'selesai');

        if ($request->filled('sesi')) {
            $riwayatSiswaIds = RiwayatKelas::where('id_siswa', $ctx['siswa']->id_siswa)
                ->pluck('id_riwayat_kelas');

            $sesiTesQuery->whereIn('id_riwayat_kelas', $riwayatSiswaIds)
                ->where('id_sesi_tes', (int) $request->query('sesi'));
        } elseif ($tingkat === 'XI') {
            $riwayatKelasX = RiwayatKelas::where('id_siswa', $ctx['siswa']->id_siswa)
                ->whereHas('kelas', fn ($q) => $q->where('tingkat', 'X'))
                ->pluck('id_riwayat_kelas');

            $sesiTesQuery->whereIn('id_riwayat_kelas', $riwayatKelasX);
        } else {
            $sesiTesQuery->where('id_riwayat_kelas', $ctx['riwayat']->id_riwayat_kelas);
        }
        $sesiTes = $sesiTesQuery->orderByDesc('waktu_selesai')->orderByDesc('id_sesi_tes')->first();

        if (! $sesiTes) {
            if ($request->filled('sesi')) {
                return redirect()->route('siswa.riwayat-tes')
                    ->with('info', 'Data sesi tes yang dipilih tidak ditemukan.');
            }
            if ($tingkat === 'XI') {
                return redirect()->route('siswa.dashboard')
                    ->with('info', 'Data tes RIASEC kelas X belum tersedia.');
            }

            return redirect()->route('siswa.tes.petunjuk')
                ->with('info', 'Kamu belum memiliki hasil tes RIASEC untuk jenjang ini. Silakan ikuti tes terlebih dahulu.');
        }

        $dimensi = DimensiRiasec::all()->keyBy('kode');

        $rekomendasiMapel = null;
        $rekomendasiProdi = null;
        $tingkatSesi = strtoupper($sesiTes->tingkat ?? $tingkat);

        if (in_array($tingkatSesi, ['X', 'XI'])) {
            $rekomendasiMapel = $this->rekomendasiService->rekomendasiMapel($sesiTes->id_sesi_tes)->take(5);
            if ($rekomendasiMapel->isEmpty()) {
                $rekomendasiMapel = $this->rekomendasiService->hitungDanSimpanMapel($sesiTes)->take(5);
            }
        }
        if ($tingkatSesi === 'XII') {
            $rekomendasiProdi = $this->rekomendasiService->rekomendasiProdi($sesiTes->id_sesi_tes)->take(5);
            if ($rekomendasiProdi->isEmpty()) {
                $rekomendasiProdi = $this->rekomendasiService->hitungDanSimpanProdi($sesiTes)->take(5);
            }
        }

        return array_merge($ctx, compact(
            'tingkat',
            'sesiTes',
            'dimensi',
            'rekomendasiMapel',
            'rekomendasiProdi',
        ));
    }

    public function mapelPilihan(Request $request)
    {
        $ctx = $this->getKonteksSiswa();
        $tingkat = $ctx['riwayat']->kelas->tingkat;

        if (! in_array($tingkat, ['X', 'XI'], true)) {
            abort(403, 'Rekomendasi mata pelajaran tidak tersedia untuk jenjang Anda.');
        }

        $riwayatKelasX = RiwayatKelas::where('id_siswa', $ctx['siswa']->id_siswa)
            ->whereHas('kelas', fn ($q) => $q->where('tingkat', 'X'))
            ->pluck('id_riwayat_kelas');

        $sesiTesQuery = SesiTes::with(['hasilTes.dimensi'])
            ->where('status', 'selesai');

        if ($request->filled('sesi')) {
            $sesiTesQuery->whereIn('id_riwayat_kelas', $riwayatKelasX)
                ->where('id_sesi_tes', (int) $request->query('sesi'));
        } elseif ($tingkat === 'X') {
            $sesiTesQuery->where('id_riwayat_kelas', $ctx['riwayat']->id_riwayat_kelas);
        } else {
            $sesiTesQuery->whereIn('id_riwayat_kelas', $riwayatKelasX);
        }

        $sesiTesX = $sesiTesQuery->orderByDesc('waktu_selesai')->orderByDesc('id_sesi_tes')->first();

        if (! $sesiTesX) {
            if ($tingkat === 'X') {
                return redirect()->route('siswa.tes.petunjuk')
                    ->with('info', 'Kamu harus menyelesaikan tes RIASEC terlebih dahulu untuk melihat rekomendasi mata pelajaran pilihan.');
            }

            return redirect()->route('siswa.dashboard')
                ->with('info', 'Data riwayat tes RIASEC kelas X tidak ditemukan.');
        }

        $rekomendasiMapel = $this->rekomendasiService->rekomendasiMapel($sesiTesX->id_sesi_tes)->take(5);
        if ($rekomendasiMapel->isEmpty()) {
            $rekomendasiMapel = $this->rekomendasiService->hitungDanSimpanMapel($sesiTesX)->take(5);
        }

        return view('bk.siswa.mapel-pilihan', array_merge($ctx, compact(
            'tingkat',
            'sesiTesX',
            'rekomendasiMapel'
        )));
    }

    public function rekomendasiProdi(Request $request)
    {
        $ctx = $this->getKonteksSiswa();
        $tingkat = $ctx['riwayat']->kelas->tingkat;

        if ($request->filled('sesi')) {
            $riwayatSiswaIds = RiwayatKelas::where('id_siswa', $ctx['siswa']->id_siswa)
                ->pluck('id_riwayat_kelas');

            $sesiTes = SesiTes::with(['hasilTes.dimensi'])
                ->whereIn('id_riwayat_kelas', $riwayatSiswaIds)
                ->where('status', 'selesai')
                ->where('id_sesi_tes', (int) $request->query('sesi'))
                ->first();
        } else {
            $sesiTes = SesiTes::with(['hasilTes.dimensi'])
                ->where('id_riwayat_kelas', $ctx['riwayat']->id_riwayat_kelas)
                ->where('status', 'selesai')
                ->orderByDesc('waktu_selesai')
                ->orderByDesc('id_sesi_tes')
                ->first();

            if (! $sesiTes) {
                $riwayatLain = RiwayatKelas::where('id_siswa', $ctx['siswa']->id_siswa)
                    ->pluck('id_riwayat_kelas');

                $sesiTes = SesiTes::with(['hasilTes.dimensi'])
                    ->whereIn('id_riwayat_kelas', $riwayatLain)
                    ->where('status', 'selesai')
                    ->orderByDesc('waktu_selesai')
                    ->orderByDesc('id_sesi_tes')
                    ->first();
            }
        }

        if (! $sesiTes) {
            return redirect()->route('siswa.dashboard')
                ->with('info', 'Kamu harus menyelesaikan tes RIASEC terlebih dahulu untuk melihat rekomendasi program studi.');
        }

        $rekomendasiProdi = $this->rekomendasiService->rekomendasiProdi($sesiTes->id_sesi_tes)->take(5);

        return view('bk.siswa.rekomendasi-prodi', array_merge($ctx, compact(
            'tingkat',
            'sesiTes',
            'rekomendasiProdi'
        )));
    }

    private function getKonteksSiswa(): array
    {
        $user = Auth::user();
        $siswa = $user->siswa;

        if (! $siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        $semester = \App\Models\Semester::where('aktif', true)->with('tahunAjaran')->first();

        if (! $semester) {
            abort(503, 'Tidak ada semester aktif saat ini.');
        }

        $riwayat = \App\Models\RiwayatKelas::with('kelas.tahunAjaran', 'semester')
            ->where('id_siswa', $siswa->id_siswa)
            ->where('id_semester', $semester->id_semester)
            ->first();

        if (! $riwayat) {
            abort(503, 'Data kelas Anda untuk semester ini belum tersedia.');
        }

        return compact('siswa', 'semester', 'riwayat');
    }
}

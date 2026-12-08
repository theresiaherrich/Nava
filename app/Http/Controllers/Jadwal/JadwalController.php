<?php

namespace App\Http\Controllers\Jadwal;

use App\Http\Controllers\Controller;
use App\Models\JadwalMengajar;
use App\Models\SiswaRombel;
use App\Models\Rombel;
use App\Support\AcademicAccess;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Jadwal mengajar per rombel pada semester aktif.
 * Kurikulum melihat & mengelola semua rombel; GURU/BUDAYA_POSITIF hanya melihat rombel yang ia ampu.
 */
class JadwalController extends Controller
{
    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public function index(Request $request): JsonResponse
    {
        $semester = AcademicAccess::semester($request->integer('id_semester') ?: null);
        $kelola = AcademicAccess::peranIs('KURIKULUM');

        $rombel = Rombel::with('mapel:id_mapel,nama')
            ->where('id_semester', $semester->id_semester)
            ->when(! $kelola, fn ($q) => $q->whereHas('guru', fn ($g) => $g->where('guru.id_guru', AcademicAccess::guru()->id_guru)))
            ->orderBy('nama')
            ->get();

        $jadwal = JadwalMengajar::with('rombel.mapel:id_mapel,nama')
            ->whereIn('id_rombel', $rombel->pluck('id_rombel'))
            ->get()
            ->sortBy(fn (JadwalMengajar $j) => [array_search($j->hari, self::HARI, true), $j->jam_mulai])
            ->values();

        $kelasMap = $this->kelasPerRombel($rombel->pluck('id_rombel')->all());

        return $this->ok([
            'kelola' => $kelola,
            'semester' => ['id_semester' => $semester->id_semester, 'nama' => $semester->nama],
            'rombel' => $rombel->map(fn (Rombel $r) => [
                'id_rombel' => $r->id_rombel,
                'nama' => $r->nama,
                'mapel' => $r->mapel?->nama,
                'kelas' => $kelasMap[$r->id_rombel] ?? [],
            ])->values(),
            'jadwal' => $jadwal->map(fn (JadwalMengajar $j) => $this->format($j, $kelasMap[$j->id_rombel] ?? null))->values(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $jadwal = JadwalMengajar::create($this->validasi($request));

        return $this->ok($this->format($jadwal), 'Jadwal ditambahkan.', 201);
    }

    public function update(Request $request, JadwalMengajar $jadwal): JsonResponse
    {
        $jadwal->update($this->validasi($request));

        return $this->ok($this->format($jadwal->fresh()), 'Jadwal diperbarui.');
    }

    public function destroy(JadwalMengajar $jadwal): JsonResponse
    {
        $jadwal->delete();

        return $this->ok(null, 'Jadwal dihapus.');
    }

    /** @return array<string, mixed> */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'id_rombel' => ['required', 'integer', 'exists:rombel,id_rombel'],
            'hari' => ['required', Rule::in(self::HARI)],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'ruang' => ['nullable', 'string', 'max:50'],
        ]);
    }

    /**
     * Nama kelas per rombel, diambil dari peserta rombel (siswa_rombel → riwayat_kelas → kelas).
     * Rombel campuran (mis. X-A + X-B) menghasilkan dua nama.
     *
     * @param  array<int, int>  $idRombel
     * @return array<int, list<string>>
     */
    private function kelasPerRombel(array $idRombel): array
    {
        return SiswaRombel::with('riwayatKelas.kelas:id_kelas,nama')
            ->whereIn('id_rombel', $idRombel)
            ->get()
            ->groupBy('id_rombel')
            ->map(fn ($grup) => $grup->map(fn (SiswaRombel $sr) => $sr->riwayatKelas?->kelas?->nama)
                ->filter()->unique()->sort()->values()->all())
            ->all();
    }

    /** @param  list<string>|null  $kelas  dihitung ulang bila tidak dikirim (store/update) */
    private function format(JadwalMengajar $j, ?array $kelas = null): array
    {
        $j->loadMissing('rombel.mapel:id_mapel,nama');
        $kelas ??= $this->kelasPerRombel([$j->id_rombel])[$j->id_rombel] ?? [];

        return [
            'id_jadwal' => $j->id_jadwal,
            'id_rombel' => $j->id_rombel,
            'rombel' => $j->rombel?->nama,
            'mapel' => $j->rombel?->mapel?->nama,
            'kelas' => $kelas,
            'hari' => $j->hari,
            'jam_mulai' => substr((string) $j->jam_mulai, 0, 5),
            'jam_selesai' => substr((string) $j->jam_selesai, 0, 5),
            'ruang' => $j->ruang,
        ];
    }
}

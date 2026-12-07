<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/** A4: seluruh sumber data portal diambil dari database SIAKAD. */
abstract class PortalBaseController extends Controller
{
    protected const KKTP = 75;
    protected const NILAI_OPTIMAL = 85;


    protected function siswaId(): ?int
        {
            $userId = Auth::id();

            if (!$userId) {
                return null;
            }

            $activeStudentId = session('portal_siswa_id');

            $query = DB::table('orang_tua')
                ->where('id_user', $userId)
                ->where('status_verifikasi', 'verified');

            if ($activeStudentId) {
                $query->where('id_siswa', $activeStudentId);
            }

            $result = $query->value('id_siswa');

            return $result ? (int) $result : null;
        }

    protected function siswaRow(): ?object
    {
        $id = $this->siswaId();
        return $id ? DB::table('siswa')->where('id_siswa', $id)->first() : null;
    }

    protected function riwayatAktif(): ?object
    {
        $id = $this->siswaId();
        if (!$id) return null;
        return DB::table('riwayat_kelas as rk')
            ->join('kelas as k', 'k.id_kelas', '=', 'rk.id_kelas')
            ->join('semester as sm', 'sm.id_semester', '=', 'rk.id_semester')
            ->join('tahun_ajaran as ta', 'ta.id_tahun_ajaran', '=', 'sm.id_tahun_ajaran')
            ->where('rk.id_siswa', $id)
            ->orderByDesc('sm.aktif')->orderByDesc('ta.aktif')->orderByDesc('rk.id_riwayat_kelas')
            ->select('rk.*', 'k.nama as kelas_nama', 'k.tingkat', 'k.fase', 'sm.nama as semester_nama', 'sm.aktif as semester_aktif', 'ta.nama as tahun_ajaran')
            ->first();
    }

    protected function inisial(?string $nama): string
    {
        return collect(preg_split('/\s+/', trim((string) $nama)))->filter()->take(2)->map(fn ($x) => mb_substr($x, 0, 1))->implode('') ?: '—';
    }

    protected function sapaan(): string
    {
        $jam = (int) now()->format('G');
        return $jam < 11 ? 'Selamat Pagi' : ($jam < 15 ? 'Selamat Siang' : ($jam < 18 ? 'Selamat Sore' : 'Selamat Malam'));
    }

    protected function predikat(float $n): string
    {
        return match (true) { $n >= 90 => 'A', $n >= 85 => 'B+', $n >= 80 => 'B', $n >= self::KKTP => 'C', default => 'D' };
    }

    protected function ketercapaian(float $n): array
    {
        return match (true) {
            $n >= 90 => ['label' => 'Sangat Baik', 'kelas' => 'sangat-baik'],
            $n >= 80 => ['label' => 'Baik', 'kelas' => 'baik'],
            $n >= self::KKTP => ['label' => 'Cukup', 'kelas' => 'cukup'],
            default => ['label' => 'Perlu Penguatan', 'kelas' => 'perlu'],
        };
    }

    protected function rataRata($nilai): float
    {
        $terisi = $nilai->filter(fn ($row) => $row->nilai !== null);
        return $terisi->isEmpty() ? 0.0 : round((float) $terisi->avg('nilai'), 2);
    }

    protected function labelStatus(): array
    {
        return ['hadir'=>'Hadir Tepat Waktu','toleransi'=>'Terlambat','izin'=>'Izin','sakit'=>'Sakit','alpha'=>'Alpha','libur'=>'Libur','belum'=>'Belum ada catatan'];
    }

    protected function dataSiswa(): object
    {
        $s = $this->siswaRow();
        $rk = $this->riwayatAktif();
        $wali = null;
        if ($rk) {
            $wali = DB::table('wali_kelas as wk')
                ->join('guru as g', 'g.id_guru', '=', 'wk.id_guru')
                ->leftJoin('user as u', 'u.id_user', '=', 'g.id_user')
                ->where('wk.id_kelas', $rk->id_kelas)
                ->where('wk.id_semester', $rk->id_semester)
                ->select(
                    'g.nama',
                    'g.nip',
                    'u.foto'
                )
                ->first();
        }
        $nama = $s->nama ?? 'Data siswa belum tersedia';
        $foto = null;

        if (
            $s &&
            !empty($s->id_user) &&
            \Illuminate\Support\Facades\Schema::hasColumn('user', 'foto')
        ) {
            $foto = DB::table('user')
                ->where('id_user', $s->id_user)
                ->value('foto');
        }
        return (object) [
            'tersedia' => (bool) $s, 'id_siswa' => $s->id_siswa ?? null, 'nama' => $nama,
            'nama_pendek' => $nama, 'inisial' => $this->inisial($nama), 'nis' => $s->nis ?? null, 'nisn' => $s->nisn ?? null,
            'no_presensi' => $s->urutan_masuk ?? null, 'kelas' => $rk->kelas_nama ?? '—', 'kelas_singkat' => $rk->kelas_nama ?? '—',
            'peminatan' => null, 'fase' => isset($rk->fase) ? 'Fase '.$rk->fase : '—', 'tahun_ajaran' => $rk->tahun_ajaran ?? null,
            'semester' => isset($rk->semester_nama) ? ucfirst(strtolower($rk->semester_nama)) : '—', 'angkatan' => $s->tahun_masuk ?? null,
            'jalur' => null, 'status' => '—', 'foto' => $foto, 'tempat_lahir' => null, 'tanggal_lahir' => null, 'umur' => null,
            'jenis_kelamin' => ($s->jenis_kelamin ?? null) === 'L' ? 'Laki-laki' : ((($s->jenis_kelamin ?? null) === 'P') ? 'Perempuan' : '—'),
            'agama' => $s->agama ?? null, 'alamat' => $s->alamat ?? null, 'jarak_sekolah' => null, 'kurikulum' => null, 'ruang' => null,
            'rombel_label' => $rk->kelas_nama ?? '—',
            'wali_kelas' => (object) [
            'nama' => $wali->nama ?? '—',
            'nip' => $wali->nip ?? '—',
            'foto' => $wali->foto ?? null,
            'inisial' => $this->inisial($wali->nama ?? ''),
            'tersedia' => (bool) $wali,
        ],
        ];
    }


protected function dataOrtu(): object
{
    $userId = Auth::id();
    $idSiswa = $this->siswaId();

    $o = null;

    if ($userId && $idSiswa) {
        $o = DB::table('orang_tua')
            ->where('id_user', $userId)
            ->where('id_siswa', $idSiswa)
            ->where('status_verifikasi', 'verified')
            ->first();
    }

    return (object) [
        'id_user' => $o->id_user ?? $userId,
        'id_siswa' => $o->id_siswa ?? $idSiswa,
        'nama' => $o->nama ?? 'Orang Tua',
        'hubungan' => $o->hubungan ?? 'Orang Tua',
        'no_telepon' => $o->no_telepon ?? null,
        'alamat' => $o->alamat ?? null,
        'jenis_kelamin' => $o->jenis_kelamin ?? null,
        'foto' => null,
        'inisial' => $this->inisial($o->nama ?? 'Orang Tua'),
        'peran' => $o->hubungan ?? 'Orang Tua',
        'tersedia' => (bool) $o,
    ];
}


protected function dataWaliMurid(): array
{
    $idSiswa = $this->siswaId();

    if (!$idSiswa) {
        return [];
    }

    return DB::table('orang_tua as o')
        ->leftJoin('user as u', 'u.id_user', '=', 'o.id_user')
        ->where('o.id_siswa', $idSiswa)
        ->where('o.status_verifikasi', 'verified')
        ->orderByRaw("
            CASE o.hubungan
                WHEN 'Ibu' THEN 1
                WHEN 'Ayah' THEN 2
                WHEN 'Wali' THEN 3
                ELSE 4
            END
        ")
        ->select(
            'o.nama',
            'o.hubungan',
            'o.no_telepon',
            'u.foto'
        )
        ->get()
        ->map(fn ($o) => (object) [
            'nama' => $o->nama,
            'hubungan' => $o->hubungan,
            'foto' => $o->foto,
            'inisial' => $this->inisial($o->nama),
            'keterangan' => 'Terverifikasi',
            'utama' => false,
            'wa' => $o->no_telepon,
        ])
        ->all();
}

protected function dataKegiatan(): array
{
    $siswaId = $this->siswaId();

    if (! $siswaId) {
        return [];
    }

    return DB::table('peserta_ekskul as pe')
        ->join('riwayat_kelas as rk', 'rk.id_riwayat_kelas', '=', 'pe.id_riwayat_kelas')
        ->join('ekskul as e', 'e.id_ekskul', '=', 'pe.id_ekskul')
        ->where('rk.id_siswa', $siswaId)
        ->select(
            'e.nama as judul',
            'pe.predikat',
            'pe.catatan'
        )
        ->get()
        ->map(fn ($r) => (object) [
            'judul' => $r->judul,
            'ikon' => 'compass',
            'badge' => $r->predikat
                ? 'Predikat: ' . $r->predikat
                : 'Terdaftar',
            'tipe' => 'biru',
            'detail' => $r->catatan ?: '—',
        ])
        ->all();
}

    protected function dataKehadiranHariIni(): object
    {
        $r = $this->siswaId() ? DB::table('presensi')->where('id_siswa',$this->siswaId())->whereDate('tanggal',today())->first() : null;
        $label = !$r ? 'Belum ada catatan' : ($r->status === 'Terlambat' ? 'Terlambat' : $r->status);
        return (object)['jam'=>$r?->waktu_presensi ? Carbon::parse($r->waktu_presensi)->format('H.i') : '—','gerbang'=>'—','label'=>$label];
    }

    protected function dataPresensiSemester(): object
    {
        $rows = $this->siswaId() ? DB::table('presensi')->where('id_siswa',$this->siswaId())->get() : collect();
        $total=$rows->count(); $hadir=$rows->where('status','Hadir')->count(); $telat=$rows->where('status','Terlambat')->count();
        $sakit=$rows->where('status','Sakit')->count(); $izin=$rows->where('status','Izin')->count(); $alpha=$rows->where('status','Alpa')->count();
        $efektif=$hadir+$telat+$sakit+$izin+$alpha;
        return (object)['efektif'=>$efektif,'hadir'=>$hadir+$telat,'sakit'=>$sakit,'izin'=>$izin,'alpha'=>$alpha,'tepat_waktu'=>$hadir,'toleransi'=>$telat,
            'persen_hadir'=>$efektif ? round(($hadir+$telat)/$efektif*100,1):0,'persen_sakit'=>$efektif?round($sakit/$efektif*100,2):0,
            'persen_izin'=>$efektif?round($izin/$efektif*100,2):0,'persen_alpha'=>$efektif?round($alpha/$efektif*100,2):0,'tren'=>null,'ket_sakit'=>null,'ket_izin'=>null];
    }

protected function dataNilai(): Collection
{
    $rk = $this->riwayatAktif();

    if (! $rk) {
        return collect();
    }

    // Hanya gunakan snapshot rapor yang sudah resmi diterbitkan.
    $rapor = DB::table('rapor as rp')
        ->join('periode_nilai as pn', 'pn.id_periode', '=', 'rp.id_periode')
        ->where('rp.id_riwayat_kelas', $rk->id_riwayat_kelas)
        ->where('rp.status', 'terbit')
        ->orderByDesc('rp.waktu_terbit')
        ->orderByDesc('rp.versi')
        ->select('rp.data_final', 'pn.jenis')
        ->first();

    if (! $rapor) {
        return collect();
    }

    $snapshot = is_array($rapor->data_final)
        ? $rapor->data_final
        : json_decode($rapor->data_final, true);

    if (! is_array($snapshot)) {
        return collect();
    }

    return collect($snapshot['mapel'] ?? [])
        ->values()
        ->map(function ($item, $index) use ($rapor) {
            $nilai = isset($item['nilai']) && is_numeric($item['nilai'])
                ? (float) $item['nilai']
                : null;

            // Snapshot STS menyimpan nilai TP berdasarkan urutan,
            // sedangkan snapshot SAS tidak menyertakan nilai TP.
            $tpScores = collect($item['tp'] ?? [])
                ->filter(fn ($score) => is_numeric($score));

            $tp = $tpScores->isNotEmpty()
                ? [
                    'label' => $tpScores->count() . ' TP dinilai',
                    'kelas' => 'baik',
                ]
                : [
                    'label' => $rapor->jenis === 'SAS'
                        ? 'Tidak dicantumkan'
                        : 'Belum tersedia',
                    'kelas' => 'kosong',
                ];

            $kelompok = $item['kelompok'] ?? 'Umum';

            return (object) [
                'no' => $index + 1,
                'mapel' => $item['mapel'] ?? 'Mata pelajaran',
                'kelompok' => $kelompok,
                'kelompok_kelas' => strtolower(
                    str_replace(' ', '-', $kelompok)
                ),
                'nilai' => $nilai,
                'guru' => '—',
                'capaian' => $item['deskripsi']
                    ?? 'Deskripsi capaian belum tersedia pada rapor ini.',
                'predikat' => $nilai === null
                    ? '—'
                    : $this->predikat($nilai),
                'tp' => $tp,
                'kktp' => self::KKTP,
            ];
        });
}

    protected function dataCatatanSekolah(): array
    {
        $rk=$this->riwayatAktif(); if(!$rk) return [];
        $wali=DB::table('wali_kelas as wk')->join('guru as g','g.id_guru','=','wk.id_guru')
            ->where('wk.id_kelas',$rk->id_kelas)->where('wk.id_semester',$rk->id_semester)->select('g.nama','g.nip')->first();
        return DB::table('pelengkap_rapor')->where('id_riwayat_kelas',$rk->id_riwayat_kelas)
            ->whereNotNull('catatan_wali')->where('catatan_wali','!=','')->get()
            ->map(fn($r)=>(object)['nama'=>$wali->nama ?? 'Wali Kelas','peran'=>'Catatan Wali Kelas','nip'=>$wali->nip ?? '—',
                'tanggal'=>null,'isi'=>$r->catatan_wali,'inisial'=>$this->inisial($wali->nama ?? ''),'aksi'=>'Informasi','aksi_ikon'=>'info'])->all();
    }

    protected function dataRiasec(): ?object
    {
        $rk=$this->riwayatAktif(); if(!$rk) return null;
        $sesi=DB::table('sesi_tes')->where('id_riwayat_kelas',$rk->id_riwayat_kelas)->orderByDesc('waktu_selesai')->orderByDesc('id_sesi_tes')->first(); if(!$sesi) return null;
        $rows=DB::table('hasil_tes_riasec as h')->join('dimensi_riasec as d','d.id_dimensi','=','h.id_dimensi')->where('h.id_sesi_tes',$sesi->id_sesi_tes)->where(function($q){$q->whereNotNull('h.skor_normal')->orWhereNotNull('h.skor_mentah');})->get();
        if($rows->isEmpty()) return null;
        $skor=[];$nama=[];foreach($rows as $r){$skor[$r->kode]=(float)($r->skor_normal ?? $r->skor_mentah ?? 0);$nama[$r->kode]=$r->nama;} arsort($skor);
        $dua=array_slice(array_keys($skor),0,2);$tanggal=$sesi->waktu_selesai ?: $sesi->waktu_mulai;
        return (object)['skor'=>$skor,'nama'=>$nama,'kode'=>$sesi->kode_holland ?: implode('',$dua),'judul'=>implode(' & ',array_map(fn($k)=>$nama[$k],$dua)),
            'diperbarui'=>$tanggal?Carbon::parse($tanggal):null,'oleh'=>'—','tag'=>[]];
    }

    protected function dataTes(): ?object
    {
        $rk=$this->riwayatAktif(); if(!$rk) return null;
        $s=DB::table('sesi_tes')->where('id_riwayat_kelas',$rk->id_riwayat_kelas)->orderByDesc('id_sesi_tes')->first(); if(!$s)return null;
        $tanggal=$s->waktu_selesai ?: $s->waktu_mulai;
        return (object)['status'=>$s->waktu_selesai?'Selesai':'Sedang berlangsung','tanggal'=>$tanggal?Carbon::parse($tanggal):null,'penyelenggara'=>'—'];
    }

protected function dataBk(): ?object
{
    $siswaId = $this->siswaId();

    if (! $siswaId) {
        return null;
    }

    $r = DB::table('pengajuan_bk')
        ->where('id_siswa', $siswaId)
        ->orderByDesc('created_at')
        ->orderByDesc('id_pengajuan')
        ->first();

    if (! $r) {
        return null;
    }

    $statusLabel = [
        'menunggu' => 'Menunggu',
        'diproses' => 'Sedang Diproses',
        'dijadwalkan' => 'Dijadwalkan',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    return (object) [
        'nama' => 'Layanan BK',
        'status' => $statusLabel[$r->status] ?? 'Tercatat',
        'tanggal' => Carbon::parse($r->created_at),
        'catatan' => $r->balasan ?: ($r->deskripsi ?: ($r->topik ?: '—')),
    ];
}

    protected function dataRekomendasiProdi(): array
    {
        $rk=$this->riwayatAktif(); if(!$rk)return [];
        $s=DB::table('sesi_tes')->where('id_riwayat_kelas',$rk->id_riwayat_kelas)->orderByDesc('id_sesi_tes')->first(); if(!$s)return [];
        return DB::table('hasil_tes_riasec as h')->join('dimensi_riasec as d','d.id_dimensi','=','h.id_dimensi')->join('program_studi as p','p.id_dimensi','=','d.id_dimensi')
            ->where('h.id_sesi_tes',$s->id_sesi_tes)->where(function($q){$q->whereNotNull('h.skor_normal')->orWhereNotNull('h.skor_mentah');})->select('d.nama as rumpun',DB::raw('COALESCE(h.skor_normal,h.skor_mentah) as cocok'),'p.nama as prodi')->orderByDesc('h.skor_normal')->get()
            ->groupBy('rumpun')->map(fn($g,$nama)=>(object)['rumpun'=>$nama,'cocok'=>(float)$g->first()->cocok,'prodi'=>$g->pluck('prodi')->all(),'alasan'=>null])->values()->all();
    }

    /** Kolom kalender diisi hanya dari presensi yang benar-benar tersimpan. */
    protected function logHarian(Carbon $d, Carbon $hariIni): array
    {
        $base=['tanggal_label'=>$d->copy()->locale('id')->translatedFormat('l, j F Y'),'status'=>'belum','masuk'=>null,'pulang'=>null,'keterangan'=>null,'gerbang'=>null,'suhu'=>null,'metode'=>null,'catatan'=>null];
        if($d->isWeekend()) return ['status'=>'libur','keterangan'=>'Libur akhir pekan']+$base;
        if($d->gt($hariIni)) return $base;
        $r=$this->siswaId()?DB::table('presensi')->where('id_siswa',$this->siswaId())->whereDate('tanggal',$d->toDateString())->first():null;
        if(!$r)return $base;
        $status=match($r->status){'Hadir'=>'hadir','Terlambat'=>'toleransi','Sakit'=>'sakit','Izin'=>'izin','Alpa'=>'alpha',default=>'belum'};
        return ['status'=>$status,'masuk'=>$r->waktu_presensi?Carbon::parse($r->waktu_presensi)->format('H.i'):null,'keterangan'=>$r->status,'metode'=>$r->metode]+$base;
    }
}

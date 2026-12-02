<?php

namespace Database\Seeders;

use App\Models\Agama;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\PaketNilai;
use App\Models\PeriodeNilai;
use App\Models\Role;
use App\Models\Rombel;
use App\Models\Semester;
use App\Models\TahunAjaran;
use App\Models\Tp;
use App\Models\User;
use App\Models\VerifikasiNilai;
use App\Models\WaliKelas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Data demo Administrator (Operator + Admin Kurikulum), skenario "STS sedang berjalan" (acuan 12 Okt 2026).
 *
 * Memanggil A2DemoWalasSeeder (X-B tetap skenario berjalan), lalu melengkapi: tahun ajaran lama, 30 kelas
 * × 32 siswa, ±86 guru, akun (siswa = NIS, orang tua, guru, staf), relasi orang tua (56 siswa belum
 * terhubung), mapel lengkap, rombel + TP + nilai STS + status paket per kelas, notifikasi, dan log aktivitas.
 *
 * Idempoten; TIDAK didaftarkan di DatabaseSeeder. Jalankan di DB demo:  php artisan db:seed --class=A2DemoAdminSeeder
 * Semua akun memakai sandi NAVA_DEMO_PASSWORD (satu hash dipakai bersama agar seeding cepat).
 */
class A2DemoAdminSeeder extends Seeder
{
    private const WALI = [
        'X-A' => 'Andini Pratiwi, S.Pd.', 'X-C' => 'Bayu Nugraha, S.Pd.', 'X-D' => 'Ratna Sari, M.Pd.', 'X-E' => 'Yusuf Hidayat, S.Pd.',
        'X-F' => 'Lestari Wulandari, S.Pd.', 'X-G' => 'Dedi Kurniawan, S.Pd.', 'X-H' => 'Maria Ulfa, S.Pd.', 'X-I' => 'Rizal Fahmi, S.Pd.',
        'X-J' => 'Novi Andriani, S.Pd.',
        'XI-A' => 'Dra. Endang Lestari', 'XI-B' => 'Hadi Santoso, S.Pd.', 'XI-C' => 'Nur Aini, S.Si.', 'XI-D' => null,
        'XI-E' => 'Agus Prasetyo, S.Pd.', 'XI-F' => 'Ahmad Fauzi, S.Ag.', 'XI-G' => 'Bambang Sutrisno, S.Pd.', 'XI-H' => 'Wahyu Setiawan, S.Pd.',
        'XI-I' => 'Rina Marlina, S.Sos.', 'XI-J' => 'Dewi Kusuma, S.E.',
        'XII-A' => 'Dra. Wahyuni, M.Pd.', 'XII-B' => 'Bayu Santoso, S.Pd.', 'XII-C' => 'Dian Permatasari, S.Pd.', 'XII-D' => 'Eko Prasetyo, S.Pd.',
        'XII-E' => 'Fitri Handayani, S.Pd.', 'XII-F' => 'Galih Saputra, S.Pd.', 'XII-G' => 'Heni Rahayu, S.Pd.', 'XII-H' => 'Indra Kurniawan, S.Pd.',
        'XII-I' => 'Kartika Sari, S.Pd.', 'XII-J' => 'Lukas Setiadi, S.Pd.',
    ];

    /** nama => [NIP|null|'auto', status, kode mapel, username|null (null = akun belum dibuat), aktif]. */
    private const GURU = [
        'Agus Prasetyo, S.Pd.' => ['198503122010011004', 'ASN', 'WJB-05', 'agus.prasetyo', true],
        'Ahmad Fauzi, S.Ag.' => ['197911082006041002', 'ASN', 'AGM-01', 'ahmad.fauzi', true],
        'Bambang Sutrisno, S.Pd.' => ['198107152008011007', 'ASN', 'KIM', 'bambang.sutrisno', true],
        'Dimas Aditya, S.Kom.' => [null, 'GTT', 'INF', null, true],
        'Dra. Endang Lestari' => ['196805201994032005', 'ASN', 'WJB-03', 'endang.lestari', true],
        'Dra. Wahyuni, M.Pd.' => ['196904101995122003', 'ASN', 'WJB-04', 'wahyuni', true],
        'Lin Mei, S.Pd.' => [null, 'GTT', 'BA-03', 'lin.mei', true],
        'Nur Aini, S.Si.' => ['198812032014022001', 'ASN', 'BIO', 'nur.aini', true],
        'Yohanes Setiawan, S.Th.' => [null, 'GTT', 'AGM-02', 'yohanes.s', false],
        'Rudi Hartono, M.Pd.' => ['197804122005011003', 'ASN', 'FIS', 'rudi.hartono', true],
        'Maria Hartati, S.Pd.' => [null, 'GTT', 'BA-01', 'maria.hartati', true],
        'Dewi Anggraini, S.Pd.' => ['auto', 'ASN', 'BA-01', 'dewi.anggraini', true],
        'Fransiska Wulan, M.Pd.' => ['auto', 'ASN', 'BA-01', 'fransiska.wulan', true],
        'Hadi Santoso, S.Pd.' => ['auto', 'ASN', 'WJB-02', 'hadi.santoso', true],
        'Wahyu Setiawan, S.Pd.' => ['auto', 'ASN', 'PIL-03', 'wahyu.setiawan', true],
        'Rina Marlina, S.Sos.' => ['auto', 'ASN', 'SOS', 'rina.marlina', true],
        'Dewi Kusuma, S.E.' => ['auto', 'ASN', 'PIL-02', 'dewi.kusuma', true],
        'Ika Puspitasari, S.Pd.' => ['auto', 'ASN', 'WJB-07', 'ika.puspitasari', true],
        'Anton Wijaya, S.Or.' => ['auto', 'ASN', 'WJB-06', 'anton.wijaya', true],
        'Sri Lestari, S.Pd.' => ['auto', 'ASN', 'MLK-01', 'sri.lestari', true],
        'Drs. Bambang Hartono' => ['auto', 'ASN', 'PIL-01', 'bambang.h', true],
    ];

    /** Mapel lengkap: kode => [nama, kelompok, urutan rapor, agama|null]. Kode lain sudah dibuat A2DemoWalasSeeder. */
    private const MAPEL = [
        'WJB-01' => ['Pendidikan Agama dan Budi Pekerti', 'Wajib', 1, null],
        'WJB-08' => ['Seni dan Budaya', 'Wajib', 17, null],
        'PIL-01' => ['Prakarya dan Kewirausahaan', 'Pilihan', 18, null],
        'PIL-04' => ['Bahasa Indonesia Tingkat Lanjut', 'Pilihan', 19, null],
        'BA-01' => ['Bahasa Jerman', 'Bahasa Asing', 11, null],
        'BA-02' => ['Bahasa Jepang', 'Bahasa Asing', 11, null],
        'BA-04' => ['Bahasa Arab', 'Bahasa Asing', 11, null],
        'AGM-02' => ['Pendidikan Agama Kristen dan Budi Pekerti', 'Agama', 1, 'Kristen'],
        'AGM-03' => ['Pendidikan Agama Katolik dan Budi Pekerti', 'Agama', 1, 'Katolik'],
        'AGM-04' => ['Pendidikan Agama Hindu dan Budi Pekerti', 'Agama', 1, 'Hindu'],
        'AGM-05' => ['Pendidikan Agama Buddha dan Budi Pekerti', 'Agama', 1, 'Buddha'],
    ];

    /** Mapel reguler per kelas. */
    private const REGULER_X = ['WJB-02', 'WJB-03', 'WJB-04', 'WJB-05', 'FIS', 'BIO', 'KIM', 'WJB-07', 'INF', 'PIL-03', 'SOS', 'PIL-02', 'WJB-06', 'MLK-01'];

    private const REGULER_XI_XII = ['WJB-02', 'WJB-03', 'WJB-04', 'WJB-05', 'WJB-07', 'WJB-06', 'PIL-02', 'PIL-03'];

    private const JUMLAH_TP = ['WJB-03' => 5, 'WJB-07' => 4, 'AGM-01' => 5];

    /** Rombel milik A2DemoWalasSeeder: TP-nya tidak diubah di sini. */
    private const ROMBEL_WALAS = ['PAI X', 'Mandarin 1'];

    /**
     * Status paket STS per kelas: [status default, [kode => status khusus]].
     * Target ringkasan: siap dikunci 6 (X-A, X-F, XI-A, XI-B, XI-C, XI-J), terkunci 4 (X-G, X-H, X-J, XI-G), belum siap 20.
     * X-B mengikuti A2DemoWalasSeeder (skenario berjalan).
     */
    private const STATUS = [
        'X-A' => ['disetujui', []], 'X-C' => ['disetujui', ['WJB-05' => 'terkirim', 'BA-03' => 'terkirim']],
        'X-D' => ['disetujui', ['BIO' => 'draf', 'KIM' => 'draf', 'SOS' => 'draf', 'PIL-02' => 'draf', 'WJB-06' => 'draf', 'MLK-01' => 'draf']],
        'X-E' => ['dikunci', ['WJB-04' => 'koreksi', 'BA-01' => 'draf']], 'X-F' => ['disetujui', []],
        'X-G' => ['dikunci', []], 'X-H' => ['dikunci', []], 'X-I' => ['disetujui', ['BIO' => 'terkirim', 'KIM' => 'terkirim', 'SOS' => 'terkirim', 'MLK-01' => 'terkirim']],
        'X-J' => ['dikunci', []],
        'XI-A' => ['disetujui', []], 'XI-B' => ['disetujui', []], 'XI-C' => ['disetujui', []], 'XI-D' => ['draf', []],
        'XI-E' => ['terkirim', ['WJB-04' => 'disetujui', 'WJB-03' => 'disetujui']], 'XI-F' => ['terkirim', ['WJB-02' => 'disetujui']],
        'XI-G' => ['dikunci', []], 'XI-H' => ['draf', ['WJB-04' => 'terkirim']], 'XI-I' => ['draf', ['WJB-05' => 'disetujui']], 'XI-J' => ['disetujui', []],
        'XII-A' => ['terkirim', ['WJB-04' => 'disetujui', 'WJB-03' => 'disetujui', 'WJB-02' => 'disetujui']], 'XII-B' => ['terkirim', ['WJB-05' => 'disetujui']],
        'XII-C' => ['terkirim', []], 'XII-D' => ['terkirim', ['WJB-07' => 'disetujui']], 'XII-E' => ['terkirim', []], 'XII-F' => ['terkirim', ['WJB-06' => 'draf']],
        'XII-G' => ['draf', ['WJB-04' => 'terkirim']], 'XII-H' => ['draf', []], 'XII-I' => ['draf', ['WJB-02' => 'terkirim']], 'XII-J' => ['draf', []],
    ];

    /** Siswa bernama (NIS => [NISN, nama, L/P, agama, kelas]); siswa lain generik. */
    private const SISWA = [
        '2425014' => ['0071230214', 'Agus Salim', 'L', 'Islam', 'XI-C'],
        '2425031' => ['0071230231', 'Bella Safitri', 'P', 'Kristen', 'XI-A'],
        '2425032' => ['0071230232', 'Rafi Gunawan', 'L', 'Islam', 'XI-A'],
        '2324008' => ['0061230808', 'Alya Rahmawati', 'P', 'Islam', 'XII-B'],
        '2526112' => ['0081231112', 'Dinda Ayu Lestari', 'P', 'Hindu', 'X-D'],
        '2425007' => ['0071230207', 'Rani Gunawati', 'P', 'Islam', 'X-F'],
        '2526180' => ['0081231180', 'Raka Gunawan', 'L', 'Islam', 'X-H'],
        // Kandidat tambah peserta Mandarin 1 (X-A). NIS 2526030/32/33 sudah dipakai A2DemoWalasSeeder, jadi diberi NIS lain.
        '2526026' => ['0081230026', 'Dafa Ramadhan', 'L', 'Islam', 'X-A'],
        '2526027' => ['0081230027', 'Elisa Putri', 'P', 'Kristen', 'X-A'],
        '2526060' => ['0081230060', 'Gilang Pratama', 'L', 'Islam', 'X-A'],
        '2526061' => ['0081230061', 'Hana Safira', 'P', 'Islam', 'X-A'],
        '2526062' => ['0081230062', 'Irfan Hakim', 'L', 'Islam', 'X-A'],
    ];

    /** Relasi orang tua bernama: NIS anak => [nama, username, hubungan, verifikasi]. */
    private const ORTU = [
        '2526001' => ['Bapak Hendra Gunawan', 'hendra.g', 'Ayah', 'verified'],
        '2425032' => ['Bapak Hendra Gunawan', 'hendra.g', 'Ayah', 'verified'],
        '2526002' => ['Ibu Sri Wahyuni', 'sri.wahyuni', 'Ibu', 'verified'],
        '2526003' => ['Bapak Yosef Lestari', 'yosef.l', 'Ayah', 'verified'],
        '2526004' => ['Ibu Ratna Saputra', 'ratna.s', 'Ibu', 'verified'],
        '2425014' => ['Bapak Ahmad Salim', 'ahmad.salim', 'Ayah', 'pending'],
        '2526005' => ['Ibu Wulan Sari', 'wulan.sari', 'Ibu', 'pending'],
        '2526007' => ['Bapak Made Maharani', 'made.m', 'Wali', 'verified'],
        '2526017' => ['Ibu Dewi Rizky', 'dewi.rizky', 'Ibu', 'verified'],
    ];

    private const DEPAN_L = ['Adi', 'Bima', 'Dafa', 'Fahri', 'Gilang', 'Hafiz', 'Ilham', 'Johan', 'Kevin', 'Malik', 'Nanda', 'Rizky', 'Satria', 'Tegar', 'Yusuf', 'Zidan'];

    private const DEPAN_P = ['Alya', 'Bunga', 'Cahya', 'Dewi', 'Fani', 'Hana', 'Intan', 'Kirana', 'Laila', 'Nadia', 'Putri', 'Rara', 'Salsa', 'Tiara', 'Vania', 'Zahra'];

    private const BELAKANG = ['Pratama', 'Saputra', 'Wijaya', 'Lestari', 'Ramadhan', 'Kusuma', 'Santoso', 'Hidayat', 'Permana', 'Maharani', 'Nugroho', 'Anggraini', 'Wibowo', 'Rahmawati', 'Setiawan', 'Puspita'];

    private string $hash;

    private Semester $semester;

    private PeriodeNilai $sts;

    private PeriodeNilai $sas;

    /** @var array<string, int> */
    private array $role;

    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('A2DemoAdminSeeder dilewati: hanya untuk APP_ENV local/testing.');

            return;
        }
        $sandi = (string) config('siakad.demo_password');
        if (strlen($sandi) < (int) config('siakad.password.min')) {
            throw new RuntimeException('Isi NAVA_DEMO_PASSWORD di .env sebelum seeding.');
        }
        $this->call(A2DemoWalasSeeder::class);

        $this->hash = Hash::make($sandi);
        $this->role = Role::pluck('id_role', 'kode')->all();
        $ta = TahunAjaran::where('nama', '2026/2027')->firstOrFail();
        $this->semester = Semester::where('id_tahun_ajaran', $ta->id_tahun_ajaran)->where('nama', 'GANJIL')->firstOrFail();
        $this->sts = PeriodeNilai::where('id_semester', $this->semester->id_semester)->where('jenis', 'STS')->firstOrFail();
        $this->sas = PeriodeNilai::where('id_semester', $this->semester->id_semester)->where('jenis', 'SAS')->firstOrFail();

        foreach (['2025/2026', '2024/2025'] as $nama) {
            $lama = TahunAjaran::firstOrCreate(['nama' => $nama], ['aktif' => false]);
            foreach (['GANJIL', 'GENAP'] as $s) {
                Semester::firstOrCreate(['id_tahun_ajaran' => $lama->id_tahun_ajaran, 'nama' => $s], ['aktif' => false]);
            }
        }

        $kelas = $this->kelas($ta);
        $guru = $this->guru();
        $this->staf();
        $siswa = $this->siswa($kelas);
        $this->orangTua($siswa);
        $this->mapel();
        $this->rombel($kelas, $guru, $siswa);
        $this->waliKelas($kelas, $guru);
        $this->notifikasiDanAktivitas();
        $this->rombelGuruMapel($ta);

        $this->command?->info('Data demo admin siap. Login: andi.pratama (Operator), wahyuni (Admin Kurikulum); sandi = NAVA_DEMO_PASSWORD.');
    }

    /** Guru Mapel demo (siti.guru) mengampu 6 rombel Matematika (Figma guru mapel 4.3: X-A, X-B, X-C, XI-A, XI-B, XI-C). */
    private function rombelGuruMapel(TahunAjaran $ta): void
    {
        $siti = Guru::whereHas('user', fn ($q) => $q->where('username', 'siti.guru'))->first();
        $sem = Semester::where('id_tahun_ajaran', $ta->id_tahun_ajaran)->where('aktif', true)->first();
        if (! $siti || ! $sem) {
            return;
        }
        Rombel::where('id_semester', $sem->id_semester)->whereIn('nama', ['X-A', 'X-B', 'X-C', 'XI-A', 'XI-B', 'XI-C'])
            ->whereHas('mapel', fn ($q) => $q->where('kode', 'WJB-04'))->get()
            ->each(fn (Rombel $r) => $r->guru()->sync([$siti->id_guru]));
    }

    /** @return array<string, Kelas> */
    private function kelas(TahunAjaran $ta): array
    {
        $hasil = [];
        foreach (['X', 'XI', 'XII'] as $tingkat) {
            foreach (range('A', 'J') as $huruf) {
                $hasil["{$tingkat}-{$huruf}"] = Kelas::firstOrCreate(
                    ['id_tahun_ajaran' => $ta->id_tahun_ajaran, 'nama' => "{$tingkat}-{$huruf}"],
                    ['tingkat' => $tingkat, 'fase' => $tingkat === 'X' ? 'E' : 'F'],
                );
            }
        }

        return $hasil;
    }

    /** Guru bernama + generik hingga 86 baris (62 ASN, 24 GTT). @return array<string, Guru> nama => guru */
    private function guru(): array
    {
        $daftar = self::GURU;
        foreach (self::WALI as $nama) {
            if ($nama && ! isset($daftar[$nama]) && ! str_starts_with($nama, 'Siti')) {
                $daftar[$nama] = ['auto', 'ASN', null, Str::slug(Str::before($nama, ','), '.'), true];
            }
        }
        $hasil = [];
        foreach ($daftar as $nama => [$n, $status, , $username, $aktif]) {
            $g = Guru::where('nama', $nama)->orderBy('id_guru')->first() ?? new Guru(['nama' => $nama]);
            $g->fill(['nip' => $n === 'auto' ? ($g->nip ?? $this->nipBaru()) : $n, 'status_kepegawaian' => $status, 'aktif' => $aktif,
                'jenis_kelamin' => preg_match('/^(Dra|Ibu|Siti|Nur|Lin|Maria|Dewi|Fransiska|Rina|Ika|Sri|Andini|Ratna|Lestari|Novi|Dian|Fitri|Heni|Kartika)/', $nama) ? 'P' : 'L'])->save();
            if ($username) {
                $user = $this->akun($username, $nama, $username === 'bambang.h' ? ['KESISWAAN', 'GURU'] : ($username === 'wahyuni' ? ['KURIKULUM'] : ['GURU']), $aktif);
                if ($g->id_user !== $user->id_user) {
                    $g->forceFill(['id_user' => $user->id_user])->save();
                }
            }
            $hasil[$nama] = $g;
        }
        $hasil['Siti Rahmawati, S.Pd.'] = Guru::where('nip', '198602142011012008')->firstOrFail();

        // Generik hingga total 86 baris: 2 GTT pertama belum punya akun (bersama Dimas Aditya = 3 guru tanpa akun).
        $asn = Guru::where('status_kepegawaian', 'ASN')->count();
        $gtt = Guru::where('status_kepegawaian', 'GTT')->count();
        $i = 0;
        $gttTanpaAkun = 0;
        while ($asn + $gtt < 86 && $i < 256) {
            $status = $gtt < 24 ? 'GTT' : 'ASN';
            $nama = self::DEPAN_L[$i % 16].' '.self::BELAKANG[(intdiv($i, 16) + $i * 3) % 16].', S.Pd.';   // 256 kombinasi unik
            $i++;
            if (Guru::where('nama', $nama)->exists()) {
                continue;
            }
            $g = Guru::create(['nama' => $nama, 'nip' => $status === 'ASN' ? $this->nipBaru() : null, 'status_kepegawaian' => $status, 'jenis_kelamin' => 'L']);
            if ($status === 'GTT' && $gttTanpaAkun < 2) {
                $gttTanpaAkun++;
            } else {
                $g->forceFill(['id_user' => $this->akun('guru.'.Str::slug(Str::before($nama, ','), '.'), $nama, ['GURU'])->id_user])->save();
            }
            $status === 'GTT' ? $gtt++ : $asn++;
            $hasil[$nama] = $g;
        }

        return $hasil;
    }

    private int $nipAuto = 0;

    /** NIP dummy unik (18 digit, awalan 1980) yang belum dipakai. */
    private function nipBaru(): string
    {
        do {
            $nip = '1980'.str_pad((string) ++$this->nipAuto, 14, '0', STR_PAD_LEFT);
        } while (Guru::where('nip', $nip)->exists());

        return $nip;
    }

    private function staf(): void
    {
        $this->akun('rina.kusuma', 'Rina Kusuma, S.Psi.', ['BUDAYA_POSITIF']);
        $login = [
            'wahyuni' => '2026-10-12 07:12', 'siti.guru' => '2026-10-12 06:58', 'siti.walas' => '2026-10-12 06:58', 'andi.pratama' => '2026-10-12 06:45',
            'agus.prasetyo' => '2026-10-11 15:20', 'lin.mei' => '2026-10-10 10:00', 'bambang.h' => '2026-10-09 09:00', 'rina.kusuma' => '2026-10-08 08:30',
            '2526001' => '2026-10-07 19:00', 'hendra.g' => '2026-10-05 20:10', 'yohanes.s' => '2026-09-02 07:30',
        ];
        foreach ($login as $username => $waktu) {
            DB::table('user')->where('username', (string) $username)->update(['last_login_at' => A2DemoWalasSeeder::wib($waktu)]);
        }
    }

    /** 32 siswa per kelas + akun siswa (username = NIS). @return array<string, array> kelas => [nis => [id_siswa, id_riwayat_kelas, agama]] */
    private function siswa(array $kelas): array
    {
        $agama = Agama::pluck('id_agama', 'nama')->all();
        $now = now();
        $ada = DB::table('riwayat_kelas')->join('siswa', 'siswa.id_siswa', '=', 'riwayat_kelas.id_siswa')
            ->where('id_semester', $this->semester->id_semester)->get(['siswa.nis', 'riwayat_kelas.id_kelas'])->groupBy('id_kelas');
        $baris = [];
        foreach (self::SISWA as $nis => [$nisn, $nama, $jk, $ag, $k]) {
            $baris[] = ['nis' => $nis, 'nisn' => $nisn, 'nama' => $nama, 'jenis_kelamin' => $jk, 'id_agama' => $agama[$ag], 'kelas' => $k];
        }
        $prefix = ['X' => '2526', 'XI' => '2425', 'XII' => '2324'];
        $nisn = ['X' => '0089', 'XI' => '0079', 'XII' => '0069'];
        $nomor = ['X' => 200, 'XI' => 100, 'XII' => 100];
        foreach ($kelas as $nama => $k) {
            $jumlah = count($ada->get($k->id_kelas, [])) + collect($baris)->where('kelas', $nama)->count();
            for ($i = $jumlah; $i < 32; $i++) {
                $t = $k->tingkat;
                $n = $nomor[$t]++;
                $p = $i % 2 === 1;
                $idx = crc32($nama.$i);
                $baris[] = [
                    'nis' => $prefix[$t].str_pad((string) $n, 3, '0', STR_PAD_LEFT), 'nisn' => $nisn[$t].str_pad((string) $n, 6, '0', STR_PAD_LEFT),
                    'nama' => ($p ? self::DEPAN_P : self::DEPAN_L)[$idx % 16].' '.self::BELAKANG[intdiv($idx, 16) % 16],
                    'jenis_kelamin' => $p ? 'P' : 'L',
                    'id_agama' => $agama[match ($i % 16) {
                        3 => 'Kristen', 9 => 'Katolik', default => 'Islam'
                    }],
                    'kelas' => $nama,
                ];
            }
        }
        foreach (array_chunk($baris, 500) as $chunk) {
            DB::table('siswa')->upsert(array_map(fn ($b) => array_diff_key($b, ['kelas' => 1]) + ['tahun_masuk' => 2026, 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now], $chunk),
                ['nis'], ['nisn', 'nama', 'jenis_kelamin', 'id_agama', 'updated_at']);
        }
        $id = DB::table('siswa')->whereIn('nis', array_column($baris, 'nis'))->pluck('id_siswa', 'nis');
        DB::table('riwayat_kelas')->insertOrIgnore(array_map(fn ($b) => [
            'id_siswa' => $id[$b['nis']], 'id_kelas' => $kelas[$b['kelas']]->id_kelas, 'id_semester' => $this->semester->id_semester, 'created_at' => $now, 'updated_at' => $now,
        ], $baris));

        // Akun siswa (username = NIS); Citra Lestari sudah punya akun citra.lestari. 15 akun siswa XII-J nonaktif.
        $semua = DB::table('siswa')->join('riwayat_kelas', 'riwayat_kelas.id_siswa', '=', 'siswa.id_siswa')
            ->join('kelas', 'kelas.id_kelas', '=', 'riwayat_kelas.id_kelas')->where('riwayat_kelas.id_semester', $this->semester->id_semester)
            ->get(['siswa.id_siswa', 'siswa.nis', 'siswa.nama', 'siswa.id_user', 'siswa.id_agama', 'riwayat_kelas.id_riwayat_kelas', 'kelas.nama as kelas']);
        $tanpaAkun = $semua->whereNull('id_user');
        $nonaktif = $semua->where('kelas', 'XII-J')->sortBy('nis')->take(15)->pluck('nis')->all();
        $this->akunMassal($tanpaAkun->map(fn ($s) => [$s->nis, $s->nama, 'SISWA', in_array($s->nis, $nonaktif, true) ? 'nonaktif' : 'aktif'])->values()->all());
        $user = DB::table('user')->whereIn('username', $tanpaAkun->pluck('nis'))->pluck('id_user', 'username');
        foreach ($tanpaAkun as $s) {
            DB::table('siswa')->where('id_siswa', $s->id_siswa)->update(['id_user' => $user[$s->nis]]);
        }
        $namaAgama = array_flip($agama);

        return $semua->groupBy('kelas')->map(fn ($g) => $g->mapWithKeys(fn ($s) => [$s->nis => [$s->id_siswa, $s->id_riwayat_kelas, $namaAgama[$s->id_agama] ?? 'Islam', $s->nama]])->all())->all();
    }

    /** Orang tua: semua siswa terhubung kecuali 56 (termasuk Citra Dewi dan Bella Safitri). */
    private function orangTua(array $siswa): void
    {
        $now = now();
        // Gabung dengan + agar kunci NIS (numerik) tidak diindeks ulang seperti pada flatMap/merge.
        $semua = collect(array_reduce($siswa, fn ($c, $g) => $c + $g, []))->sortKeys();
        $belum = ['2526009', '2425031'];
        foreach ($semua->keys()->values() as $i => $nis) {
            if (count($belum) < 56 && ! isset(self::ORTU[$nis]) && in_array($i % 17, [5, 11], true)) {
                $belum[] = (string) $nis;
            }
        }
        $baris = [];
        foreach ($semua as $nis => [$idSiswa, , , $namaAnak]) {
            $nis = (string) $nis;
            if (in_array($nis, $belum, true)) {
                continue;
            }
            [$nama, $username, $hubungan, $verif] = self::ORTU[$nis]
                ?? [(crc32($nis) % 2 ? 'Bapak '.self::DEPAN_L[crc32('a'.$nis) % 16] : 'Ibu '.self::DEPAN_P[crc32('i'.$nis) % 16]).' '.Str::afterLast($namaAnak, ' '),
                    'ortu.'.$nis, crc32($nis) % 2 ? 'Ayah' : 'Ibu', 'verified'];
            $baris[$username] ??= ['nama' => $nama, 'verif' => $verif, 'anak' => []];
            $baris[$username]['anak'][] = [$idSiswa, $hubungan];
        }
        $this->akunMassal(collect($baris)->map(fn ($o, $u) => [$u, $o['nama'], 'ORANG_TUA', 'aktif'])->values()->all());
        $user = DB::table('user')->whereIn('username', array_keys($baris))->pluck('id_user', 'username');
        // Unik orang_tua hanya (id_user, id_siswa) dengan id_siswa NULL, jadi upsert tidak bisa dipakai: cari dulu, lalu insert/update.
        $sudah = DB::table('orang_tua')->whereIn('id_user', $user->values())->pluck('id_orang_tua', 'id_user');
        $baru = [];
        foreach ($baris as $u => $o) {
            $data = ['nama' => $o['nama'], 'jenis_kelamin' => str_starts_with($o['nama'], 'Ibu') ? 'P' : 'L', 'status_verifikasi' => $o['verif'], 'updated_at' => $now];
            isset($sudah[$user[$u]])
                ? DB::table('orang_tua')->where('id_orang_tua', $sudah[$user[$u]])->update($data)
                : $baru[] = $data + ['id_user' => $user[$u], 'created_at' => $now];
        }
        foreach (array_chunk($baru, 500) as $chunk) {
            DB::table('orang_tua')->insert($chunk);
        }
        $idOrtu = DB::table('orang_tua')->whereIn('id_user', $user->values())->pluck('id_orang_tua', 'id_user');
        $relasi = [];
        foreach ($baris as $u => $o) {
            foreach ($o['anak'] as [$idSiswa, $hubungan]) {
                $relasi[] = ['id_orang_tua' => $idOrtu[$user[$u]], 'id_siswa' => $idSiswa, 'hubungan' => $hubungan, 'created_at' => $now, 'updated_at' => $now];
            }
        }
        foreach (array_chunk($relasi, 500) as $chunk) {
            DB::table('orang_tua_siswa')->insertOrIgnore($chunk);
        }
    }

    private function mapel(): void
    {
        $agama = Agama::pluck('id_agama', 'nama');
        foreach (self::MAPEL as $kode => [$nama, $kelompok, $urut, $ag]) {
            Mapel::updateOrCreate(['kode' => $kode], ['nama' => $nama, 'kelompok' => $kelompok, 'urutan_rapor' => $urut, 'kktp_default' => 75, 'id_agama' => $ag ? $agama[$ag] : null]);
        }
    }

    /** Rombel + pengampu + peserta + TP + nilai STS + paket per kelas (X-B dari A2DemoWalasSeeder). */
    private function rombel(array $kelas, array $guru, array $siswa): void
    {
        $mapel = Mapel::pluck('id_mapel', 'kode');
        $pengampu = collect(self::GURU)->mapWithKeys(fn ($g, $nama) => [$g[2] => $guru[$nama] ?? null])->filter()->all();
        $pengampu['WJB-04'] = $guru['Dra. Wahyuni, M.Pd.'];
        $cadangan = collect($guru)->filter(fn ($g, $nama) => ! isset(self::GURU[$nama]) && ! str_starts_with($nama, 'Siti'))->values();
        $namaMapel = Mapel::pluck('nama', 'kode');
        $rencana = [];   // [kelas, kode, nama rombel, guru|null, peserta nis[], status]

        foreach ($kelas as $namaKelas => $k) {
            if ($namaKelas === 'X-B') {
                continue;
            }
            [$default, $khusus] = self::STATUS[$namaKelas];
            $anggota = $siswa[$namaKelas] ?? [];
            $daftar = $k->tingkat === 'X' ? self::REGULER_X : self::REGULER_XI_XII;
            foreach ($daftar as $i => $kode) {
                $g = match (true) {
                    $namaKelas === 'X-C' && $kode === 'INF' => null,
                    $namaKelas === 'XI-D' && in_array($kode, ['PIL-02', 'PIL-03'], true) => null,
                    $namaKelas === 'X-A' && $kode === 'WJB-04' => $guru['Siti Rahmawati, S.Pd.'],
                    $k->tingkat !== 'X' => $cadangan[(crc32($namaKelas.$kode)) % $cadangan->count()],
                    default => $pengampu[$kode] ?? null,
                };
                $rencana[] = [$namaKelas, $kode, $namaKelas, $g, array_keys($anggota), $khusus[$kode] ?? $default];
            }
            if ($k->tingkat === 'X' && $namaKelas !== 'X-A') {   // PAI X sudah mencakup X-A
                $islam = array_keys(array_filter($anggota, fn ($s) => $s[2] === 'Islam'));
                $rencana[] = [$namaKelas, 'AGM-01', 'PAI '.$namaKelas, $guru['Ahmad Fauzi, S.Ag.'], $islam, $khusus['AGM-01'] ?? $default];
            }
        }
        // Rombel campuran Kelas X.
        $nisKelas = fn (string $k, ?string $agama = null, int $ambil = 99) => array_slice(array_keys(array_filter($siswa[$k], fn ($s) => ! $agama || $s[2] === $agama)), 0, $ambil);
        foreach (['X-A', 'X-C', 'X-D', 'X-E', 'X-F', 'X-G', 'X-H', 'X-I', 'X-J'] as $k) {
            $rencana[] = [$k, 'AGM-02', 'Pend. Agama Kristen X', $guru['Yohanes Setiawan, S.Th.'], $nisKelas($k, 'Kristen'), self::STATUS[$k][0]];
        }
        foreach (['X-C', 'X-D'] as $k) {
            $rencana[] = [$k, 'BA-03', 'Mandarin 2', $guru['Lin Mei, S.Pd.'], $nisKelas($k, null, 13), self::STATUS[$k][1]['BA-03'] ?? self::STATUS[$k][0]];
        }
        $rencana[] = ['X-E', 'BA-01', 'Jerman 1', null, $nisKelas('X-E', null, 24), 'draf'];
        // X-A di PAI X & Mandarin 1 (rombel dari A2DemoWalasSeeder): paket X-A ikut status kelas.
        foreach (['AGM-01' => 'PAI X', 'BA-03' => 'Mandarin 1'] as $kode => $nama) {
            $rencana[] = ['X-A', $kode, $nama, null, [], 'disetujui'];
        }

        $now = now();
        $nilai = [];
        foreach ($rencana as [$namaKelas, $kode, $namaRombel, $g, $nisPeserta, $status]) {
            $rombel = Rombel::firstOrCreate(['id_semester' => $this->semester->id_semester, 'id_mapel' => $mapel[$kode], 'nama' => $namaRombel]);
            if ($g) {
                $rombel->guru()->syncWithoutDetaching([$g->id_guru]);
            }
            $peserta = array_map(fn ($nis) => $siswa[$namaKelas][$nis][1], $nisPeserta);
            DB::table('siswa_rombel')->insertOrIgnore(array_map(fn ($id) => ['id_rombel' => $rombel->id_rombel, 'id_riwayat_kelas' => $id, 'created_at' => $now, 'updated_at' => $now], $peserta));

            $jumlahTp = ($namaKelas === 'X-C' && $kode === 'INF') ? 0 : (self::JUMLAH_TP[$kode] ?? 6);
            for ($u = 1; $u <= (in_array($namaRombel, self::ROMBEL_WALAS, true) ? 0 : $jumlahTp); $u++) {
                Tp::firstOrCreate(['id_rombel' => $rombel->id_rombel, 'urutan' => $u], [
                    'kode' => 'TP'.$u, 'hanya_sts' => $u <= intdiv($jumlahTp, 2),
                    'deskripsi' => $kode === 'WJB-04' ? A2DemoWalasSeeder::TP_MATEMATIKA[$u - 1] : 'Mencapai tujuan pembelajaran '.$namaMapel[$kode].' bagian '.$u,
                ]);
            }
            $tpSts = Tp::where('id_rombel', $rombel->id_rombel)->where('hanya_sts', true)->orderBy('urutan')->pluck('id_tp', 'urutan');
            $sr = DB::table('siswa_rombel')->where('id_rombel', $rombel->id_rombel)
                ->whereIn('id_riwayat_kelas', collect($siswa[$namaKelas])->pluck(1))->pluck('id_siswa_rombel', 'id_riwayat_kelas');

            // Nilai STS: lengkap kecuali paket draf (±60% siswa terisi) atau tanpa TP.
            foreach ($sr->values() as $i => $idSr) {
                if ($status === 'draf' && $i % 5 >= 3) {
                    continue;
                }
                foreach ($tpSts as $urutan => $idTp) {
                    $v = ($status === 'koreksi' && $i === 3 && $urutan === 3) ? 8 : 70 + crc32("{$namaKelas}|{$kode}|{$idSr}|{$urutan}") % 26;
                    $nilai[] = ['id_tp' => $idTp, 'id_siswa_rombel' => $idSr, 'id_periode' => $this->sts->id_periode, 'nilai' => $v, 'created_at' => $now, 'updated_at' => $now];
                }
            }
            $this->paket($rombel, $kelas[$namaKelas], $status, $jumlahTp > 0);
        }
        foreach (array_chunk($nilai, 1000) as $chunk) {
            DB::table('nilai_tp')->upsert($chunk, ['id_tp', 'id_siswa_rombel'], ['nilai', 'id_periode', 'updated_at']);
        }
    }

    private function paket(Rombel $rombel, Kelas $kelas, string $status, bool $adaTp): void
    {
        $kirim = A2DemoWalasSeeder::wib('2026-10-'.str_pad((string) (5 + crc32($rombel->id_rombel.$kelas->nama) % 7), 2, '0', STR_PAD_LEFT).' 09:00');
        $koreksi = $status === 'koreksi';
        $simpan = $koreksi ? 'perlu_revisi' : ($adaTp ? $status : 'draf');
        $paket = PaketNilai::updateOrCreate(
            ['id_rombel' => $rombel->id_rombel, 'id_periode' => $this->sts->id_periode, 'id_kelas' => $kelas->id_kelas],
            [
                'status' => $simpan, 'lengkap' => $simpan !== 'draf', 'koreksi' => $koreksi,
                'alasan_koreksi' => $koreksi ? 'Matematika · salah input TP3' : null,
                'waktu_kirim' => $simpan === 'draf' ? null : $kirim,
                'waktu_verifikasi' => in_array($simpan, ['disetujui', 'dikunci', 'perlu_revisi'], true) ? $kirim->copy()->addDay() : null,
                'waktu_kunci' => $simpan === 'dikunci' || $koreksi ? A2DemoWalasSeeder::wib('2026-10-10 10:00') : null,
            ],
        );
        if ($koreksi && ! VerifikasiNilai::where(['id_paket_nilai' => $paket->id_paket_nilai, 'aksi' => 'buka_koreksi'])->exists()) {
            (new VerifikasiNilai)->forceFill(['id_paket_nilai' => $paket->id_paket_nilai, 'aksi' => 'buka_koreksi',
                'catatan' => 'Matematika · salah input TP3', 'created_at' => A2DemoWalasSeeder::wib('2026-10-11 13:00')])->save();
        }
    }

    private function waliKelas(array $kelas, array $guru): void
    {
        foreach (self::WALI as $namaKelas => $nama) {
            if ($nama && isset($guru[$nama])) {
                WaliKelas::updateOrCreate(['id_kelas' => $kelas[$namaKelas]->id_kelas, 'id_semester' => $this->semester->id_semester], ['id_guru' => $guru[$nama]->id_guru]);
            }
        }
    }

    private function notifikasiDanAktivitas(): void
    {
        $wahyuni = User::where('username', 'wahyuni')->value('id_user');
        $andi = User::where('username', 'andi.pratama')->value('id_user');
        foreach ([
            ['koreksi_diminta', 'Permintaan koreksi Matematika X-E', 'Wali kelas X-E meminta koreksi nilai TP3 Matematika.', '2026-10-12 06:10'],
            ['kelas_siap_dikunci', '6 kelas X siap dikunci', 'Seluruh mapel di 6 kelas sudah disetujui wali kelas.', '2026-10-12 06:00'],
            ['periode_ditutup', 'Periode STS ditutup 23 Okt', 'Periode STS Ganjil 2026/2027 ditutup Jumat, 23 Oktober 2026.', '2026-10-12 05:30'],
        ] as [$jenis, $judul, $pesan, $waktu]) {
            if (! DB::table('notifikasi')->where('id_user', $wahyuni)->where('judul', $judul)->exists()) {
                DB::table('notifikasi')->insert(['id_user' => $wahyuni, 'jenis' => $jenis, 'judul' => $judul, 'pesan' => $pesan,
                    'created_at' => A2DemoWalasSeeder::wib($waktu), 'updated_at' => A2DemoWalasSeeder::wib($waktu)]);
            }
        }
        foreach ([
            ['impor_siswa', 'siswa', 'Impor 960 siswa', 'data_siswa_2026.xlsx · 958 berhasil, 2 gagal', '2026-09-01 09:14'],
            ['buat_akun', 'user', 'Akun Lin Mei (GTT) dibuat', 'Peran: Guru', '2026-09-02 10:02'],
            ['impor_guru', 'guru', 'Impor 86 guru', 'data_guru_2026.xlsx', '2026-09-02 08:40'],
            ['hubungkan_orang_tua', 'orang_tua', '12 orang tua dihubungkan', 'Kelas X-A – X-D', '2026-09-05 13:25'],
            ['salin_kelas', 'kelas', 'Data kelas Ganjil 2026/2027 disalin', '30 kelas', '2026-08-28 15:10'],
        ] as [$aksi, $entitas, $judul, $detail, $waktu]) {
            if (! DB::table('log_aktivitas')->where('id_user', $andi)->where('aksi', $aksi)->exists()) {
                DB::table('log_aktivitas')->insert(['id_user' => $andi, 'aksi' => $aksi, 'nama_entitas' => $entitas,
                    'data_sesudah' => json_encode(['judul' => $judul, 'keterangan' => $detail] + ($aksi === 'impor_siswa' ? ['berkas' => 'data_siswa_2026.xlsx', 'gagal' => 2] : [])), 'created_at' => A2DemoWalasSeeder::wib($waktu)]);
            }
        }
    }

    /** Akun tunggal dengan peran tepat (sync). */
    private function akun(string $username, string $nama, array $peran, bool $aktif = true): User
    {
        $user = User::where('username', $username)->first();
        if (! $user) {
            $user = new User;
            $user->forceFill(['username' => $username, 'nama' => $nama, 'password' => $this->hash, 'must_change_password' => false]);
        }
        $user->forceFill(['nama' => $nama, 'status_akun' => $aktif ? 'aktif' : 'nonaktif'])->save();
        $user->roles()->sync(collect($peran)->mapWithKeys(fn ($k) => [$this->role[$k] => ['created_at' => now()]])->all());
        $user->sinkronkanRoleA1();

        return $user;
    }

    /** Akun massal satu peran: list<[username, nama, peran, status]>. */
    private function akunMassal(array $akun): void
    {
        $now = now();
        foreach (array_chunk($akun, 500) as $chunk) {
            DB::table('user')->upsert(array_map(fn ($a) => [
                'username' => $a[0], 'nama' => $a[1], 'password' => $this->hash, 'role' => User::keRoleA1($a[2]),
                'status_akun' => $a[3], 'must_change_password' => false, 'created_at' => $now, 'updated_at' => $now,
            ], $chunk), ['username'], ['nama', 'status_akun', 'updated_at']);
            $id = DB::table('user')->whereIn('username', array_column($chunk, 0))->pluck('id_user', 'username');
            DB::table('role_user')->insertOrIgnore(array_map(fn ($a) => ['id_user' => $id[$a[0]], 'id_role' => $this->role[$a[2]], 'created_at' => $now], $chunk));
        }
    }
}

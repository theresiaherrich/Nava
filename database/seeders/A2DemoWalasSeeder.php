<?php

namespace Database\Seeders;

use App\Models\Agama;
use App\Models\Ekskul;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\NilaiTp;
use App\Models\PaketNilai;
use App\Models\PelengkapRapor;
use App\Models\PeriodeNilai;
use App\Models\PesertaEkskul;
use App\Models\RiwayatKelas;
use App\Models\Role;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\SiswaRombel;
use App\Models\TahunAjaran;
use App\Models\Tp;
use App\Models\User;
use App\Models\VerifikasiNilai;
use App\Models\WaliKelas;
use App\Services\PeriodeService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Data demo Wali Kelas X-B, skenario "STS sedang berjalan" (acuan Senin, 12 Oktober 2026).
 * Akun: siti.walas (Wali Kelas X-B) dan siti.guru (Guru Mapel Matematika), sandi = NAVA_DEMO_PASSWORD.
 *
 * Idempoten (firstOrCreate/updateOrCreate) dan TIDAK didaftarkan di DatabaseSeeder. Jalankan di database
 * kosong yang sudah dimigrasi:  php artisan db:seed --class=A2DemoWalasSeeder
 * State terkunci: lanjutkan dengan A2DemoWalasTerkunciSeeder.
 *
 * Aturan hitung mengikuti logika yang ada (App\Services\NilaiService): TP setengah pertama ditandai
 * hanya_sts dan nilainya disimpan pada periode STS; TP sisanya pada periode SAS. Nilai STS = rata-rata
 * nilai periode STS, Nilai Semester = rata-rata seluruh TP.
 */
class A2DemoWalasSeeder extends Seeder
{
    /** NIS, NISN, nama, L/P, agama, nilai Matematika TP1–TP6 (null = belum diisi). */
    public const SISWA_XB = [
        ['2526001', '0081234561', 'Adinda Putri', 'P', 'Islam', [80, 74, 82, 90, 71, 72]],
        ['2526040', '0081234575', 'Arya Wicaksono', 'L', 'Islam', [93, 76, 91, 76, 83, 89]],
        ['2526002', '0081234562', 'Bagas Pratama', 'L', 'Islam', [87, 73, 81, 88, 71, 86]],
        ['2526009', '0081234590', 'Citra Dewi', 'P', 'Islam', [84, 73, 73, 76, 90, 72]],
        ['2526003', '0081234567', 'Citra Lestari', 'P', 'Kristen', [76, 71, 72, 83, 70, 72]],
        ['2526004', '0081234564', 'Dimas Saputra', 'L', 'Islam', [71, 72, 81, 83, 92, 86]],
        ['2526005', '0081234565', 'Eka Wulandari', 'P', 'Islam', [73, 77, 80, 90, 78, 71]],
        ['2526006', '0081234566', 'Fajar Nugroho', 'L', 'Katolik', [70, 72, 74, 71, 77, 71]],
        ['2526041', '0081234576', 'Fikri Ramadhan', 'L', 'Islam', [87, 71, 74, 85, 71, 93]],
        ['2526007', '0081234568', 'Gita Maharani', 'P', 'Hindu', [87, 74, 76, 83, 74, 87]],
        ['2526008', '0081234569', 'Hendra Wijaya', 'L', 'Islam', [75, 85, 79, 87, 81, 75]],
        ['2526010', '0081234570', 'Indah Permata', 'P', 'Islam', [72, 85, 88, 90, 75, 81]],
        ['2526011', '0081234571', 'Joko Susilo', 'L', 'Islam', [70, 74, 72, 72, 76, 71]],
        ['2526012', '0081234572', 'Kurnia Sari', 'P', 'Islam', [89, 76, 83, 81, 87, 83]],
        ['2526013', '0081234573', 'Lukman Hakim', 'L', 'Islam', [84, 80, 84, 81, 84, null]],
        ['2526014', '0081234574', 'Maya Anggraini', 'P', 'Islam', [79, 77, 80, 79, 80, null]],
        ['2526042', '0081234577', 'Nabila Azzahra', 'P', 'Islam', [91, 89, 86, 75, 90, 83]],
        ['2526043', '0081234578', 'Naufal Rizki', 'L', 'Islam', [77, 93, 83, 92, 76, 92]],
        ['2526044', '0081234579', 'Oktavia Ramadhani', 'P', 'Islam', [70, 91, 77, 74, 74, 76]],
        ['2526045', '0081234580', 'Putra Mahendra', 'L', 'Islam', [89, 85, 82, 81, 77, 88]],
        ['2526046', '0081234581', 'Qori Amalia', 'P', 'Islam', [70, 70, 93, 79, 87, 87]],
        ['2526047', '0081234582', 'Raka Aditya', 'L', 'Islam', [73, 86, 71, 90, 70, 84]],
        ['2526048', '0081234583', 'Rendy Saputra', 'L', 'Islam', [89, 91, 87, 80, 80, 91]],
        ['2526049', '0081234584', 'Salma Fauziah', 'P', 'Islam', [83, 83, 92, 76, 71, 78]],
        ['2526050', '0081234585', 'Sinta Maharani', 'P', 'Islam', [76, 89, 82, 83, 89, 86]],
        ['2526051', '0081234586', 'Taufik Hidayat', 'L', 'Islam', [74, 71, 73, 72, 74, 87]],
        ['2526052', '0081234587', 'Teguh Prakoso', 'L', 'Islam', [87, 92, 71, 71, 83, 76]],
        ['2526053', '0081234588', 'Ulfa Rahmani', 'P', 'Islam', [81, 89, 72, 87, 80, 73]],
        ['2526054', '0081234589', 'Vino Pratama', 'L', 'Islam', [83, 71, 83, 92, 84, 88]],
        ['2526055', '0081234591', 'Wulan Anggraeni', 'P', 'Kristen', [72, 71, 81, 73, 91, 77]],
        ['2526056', '0081234592', 'Yoga Pratama', 'L', 'Katolik', [72, 74, 91, 78, 81, 89]],
        ['2526057', '0081234593', 'Zahra Aulia', 'P', 'Buddha', [91, 92, 83, 81, 86, 85]],
    ];

    /** Peserta X-B rombel campuran Mandarin 1. */
    public const MANDARIN_XB = ['Adinda Putri', 'Citra Lestari', 'Gita Maharani', 'Indah Permata', 'Kurnia Sari', 'Maya Anggraini', 'Nabila Azzahra',
        'Salma Fauziah', 'Ulfa Rahmani', 'Qori Amalia', 'Sinta Maharani', 'Wulan Anggraeni', 'Zahra Aulia', 'Oktavia Ramadhani'];

    /**
     * kode => [nama, kelompok, urutan rapor, guru, jumlah TP, status paket STS, tanggal kirim (Okt 2026), siswa X-B tanpa nilai STS].
     * status: draf | terkirim | disetujui | dikirim_ulang (terkirim setelah pernah dikembalikan).
     */
    public const MAPEL = [
        'AGM-01' => ['Pendidikan Agama Islam dan Budi Pekerti', 'Agama', 1, 'Ahmad Fauzi, S.Ag.', 5, 'disetujui', '07 08:30', 0],
        'WJB-02' => ['Pendidikan Pancasila', 'Wajib', 2, 'Hadi Santoso, S.Pd.', 4, 'terkirim', '11 09:10', 0],
        'WJB-03' => ['Bahasa Indonesia', 'Wajib', 3, 'Dra. Endang Lestari', 5, 'disetujui', '10 10:05', 0],
        'WJB-04' => ['Matematika', 'Wajib', 4, 'Siti Rahmawati, S.Pd.', 6, 'draf', null, 0],
        'WJB-05' => ['Bahasa Inggris', 'Wajib', 5, 'Agus Prasetyo, S.Pd.', 6, 'terkirim', '12 08:40', 0],
        'FIS' => ['Fisika', 'Wajib', 6, 'Rudi Hartono, M.Pd.', 6, 'disetujui', '09 13:20', 0],
        'BIO' => ['Biologi', 'Wajib', 7, 'Nur Aini, S.Si.', 6, 'draf', null, 5],
        'KIM' => ['Kimia', 'Wajib', 8, 'Bambang Sutrisno, S.Pd.', 6, 'dikirim_ulang', '13 14:00', 0],
        'WJB-07' => ['Sejarah', 'Wajib', 9, 'Ika Puspitasari, S.Pd.', 4, 'disetujui', '08 11:00', 0],
        'INF' => ['Informatika', 'Wajib', 10, 'Dimas Aditya, S.Kom.', 0, 'draf', null, 0],
        'BA-03' => ['Bahasa Mandarin', 'Bahasa Asing', 11, 'Lin Mei, S.Pd.', 6, 'disetujui', '09 10:30', 0],
        'PIL-03' => ['Geografi', 'Wajib', 12, 'Wahyu Setiawan, S.Pd.', 6, 'disetujui', '09 09:00', 0],
        'SOS' => ['Sosiologi', 'Wajib', 13, 'Rina Marlina, S.Sos.', 6, 'disetujui', '08 09:30', 0],
        'PIL-02' => ['Ekonomi', 'Wajib', 14, 'Dewi Kusuma, S.E.', 6, 'disetujui', '10 08:15', 0],
        'WJB-06' => ['PJOK', 'Wajib', 15, 'Anton Wijaya, S.Or.', 6, 'disetujui', '07 13:00', 0],
        'MLK-01' => ['Bahasa Jawa', 'Muatan Lokal', 16, 'Sri Lestari, S.Pd.', 6, 'draf', null, 12],
    ];

    /** Nilai TP1–TP3 Citra Lestari untuk beberapa mapel (sisanya acak tetap). */
    private const NILAI_CITRA = [
        'AGM-01' => [90, 88, 89], 'WJB-02' => [86, 84, 85], 'WJB-03' => [88, 88, 88], 'WJB-05' => [90, 90, 90],
        'FIS' => [76, 75, 65], 'BIO' => [84, 84, 84], 'KIM' => [78, 68, 64], 'WJB-07' => [87, 87, 87], 'BA-03' => [91, 91, 91],
    ];

    private const TP_MATEMATIKA = [
        'Menjelaskan sifat-sifat bilangan berpangkat dan bentuk akar',
        'Menerapkan barisan dan deret aritmetika dalam masalah kontekstual',
        'Menyelesaikan sistem persamaan linear tiga variabel',
        'Menganalisis pertidaksamaan linear dua variabel',
        'Menginterpretasi karakteristik fungsi kuadrat',
        'Menyelesaikan masalah dengan pemodelan fungsi kuadrat',
    ];

    private const TP_FISIKA = [
        'Menerapkan konsep besaran dan pengukuran',
        'Menganalisis vektor dan resultan gaya',
        'Menganalisis gerak lurus berubah beraturan',
    ];

    /** Pelengkap STS: NIS => [sakit, izin, alpa]. Siswa lain 0–2 (tetap). */
    private const KEHADIRAN = [
        '2526001' => [0, 1, 0], '2526002' => [2, 0, 0], '2526003' => [0, 1, 0], '2526004' => [1, 2, 1],
        '2526005' => [0, 0, 0], '2526006' => [3, 1, 0], '2526007' => [0, 0, 0], '2526008' => [0, 1, 0],
    ];

    /** Ekstrakurikuler: NIS => [[ekskul, predikat|null], ...]. Siswa lain diberi satu ekskul (tetap). */
    private const EKSKUL = [
        '2526001' => [['Pramuka', 'SB']], '2526002' => [['Basket', 'B']], '2526003' => [['Pramuka', 'SB'], ['Basket', 'B']],
        '2526004' => [['Futsal', 'B']], '2526005' => [['Pramuka', 'SB']], '2526006' => [['Futsal', null]],
        '2526007' => [['English Club', 'SB']], '2526008' => [['Basket', 'B']], '2526051' => [['Paduan Suara', null]],
    ];

    /** Catatan wali: NIS => catatan. Kosong (6 siswa): Dimas, Fajar, Joko, Lukman, Raka, Taufik. */
    public const CATATAN = [
        '2526001' => 'Ananda aktif berdiskusi dan bertanggung jawab dalam tugas kelompok.',
        '2526002' => 'Ananda menunjukkan kemajuan di Matematika. Tingkatkan ketelitian dalam mengerjakan soal.',
        '2526003' => 'Ananda disiplin dan santun. Terus kembangkan bakat yang dimiliki.',
        '2526005' => 'Ananda rajin dan teliti. Pertahankan prestasi belajarnya.',
        '2526007' => 'Ananda percaya diri dan aktif dalam kegiatan sekolah.',
        '2526008' => 'Ananda mampu bekerja sama dengan baik. Tingkatkan kehadiran tepat waktu.',
    ];

    public const CATATAN_KOSONG = ['2526004', '2526006', '2526011', '2526013', '2526047', '2526051'];

    private const CATATAN_UMUM = [
        'Ananda tekun dan bersemangat mengikuti pelajaran. Pertahankan sikap positifnya.',
        'Ananda sopan dan mudah bergaul. Tingkatkan keaktifan bertanya di kelas.',
        'Ananda bertanggung jawab atas tugas yang diberikan. Terus tingkatkan prestasinya.',
        'Ananda mampu bekerja sama dalam kelompok. Tingkatkan ketelitian saat mengerjakan tugas.',
    ];

    /** Siswa X-A (rombel campuran PAI dan Mandarin 1). */
    private const SISWA_XA = [
        ['2526017', '0081230017', 'Ahmad Rizky', 'L'], ['2526021', '0081230021', 'Bima Sakti', 'L'], ['2526024', '0081230024', 'Clara Wijaya', 'P'],
        ['2526029', '0081230029', 'Farah Nadia', 'P'], ['2526031', '0081230031', 'Kevin Santoso', 'L'], ['2526032', '0081230032', 'Laras Ayuningtyas', 'P'],
        ['2526033', '0081230033', 'Mira Kusumawati', 'P'], ['2526034', '0081230034', 'Nadia Paramitha', 'P'], ['2526035', '0081230035', 'Omar Faruq', 'L'],
        ['2526036', '0081230036', 'Putri Larasati', 'P'], ['2526037', '0081230037', 'Rizal Maulana', 'L'], ['2526038', '0081230038', 'Siska Amelia', 'P'],
        ['2526039', '0081230039', 'Tegar Wibowo', 'L'], ['2526030', '0081230030', 'Yuni Kartika', 'P'],
    ];

    private string $password;

    private Semester $semester;

    private PeriodeNilai $sts;

    private PeriodeNilai $sas;

    public function run(PeriodeService $periodeService): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('A2DemoWalasSeeder dilewati: hanya untuk APP_ENV local/testing.');

            return;
        }
        $this->password = (string) config('siakad.demo_password');
        if (strlen($this->password) < (int) config('siakad.password.min')) {
            throw new RuntimeException('Isi NAVA_DEMO_PASSWORD di .env (min. '.config('siakad.password.min').' karakter) sebelum seeding.');
        }

        $this->call([RoleSeeder::class, AgamaSeeder::class]);
        $agama = Agama::pluck('id_agama', 'nama');

        Sekolah::updateOrCreate(['id_sekolah' => 1], [
            'npsn' => '20533708', 'nama' => 'SMA Negeri 1 Kota Malang', 'kota' => 'Malang',
            'alamat' => 'Jl. Tugu Utara No. 1, Kota Malang, Jawa Timur', 'telepon' => '(0341) 366454',
            'kepala_sekolah' => 'Dr. Hendra Prasetyo, M.Pd.', 'nip_kepala_sekolah' => '197205141998021003',
        ]);

        $ta = TahunAjaran::firstOrCreate(['nama' => '2026/2027'], ['aktif' => true]);
        $this->semester = Semester::firstOrCreate(['id_tahun_ajaran' => $ta->id_tahun_ajaran, 'nama' => 'GANJIL'], ['aktif' => true]);
        Semester::firstOrCreate(['id_tahun_ajaran' => $ta->id_tahun_ajaran, 'nama' => 'GENAP'], ['aktif' => false]);

        $periode = $periodeService->pastikanAda($this->semester);
        $this->sts = $periode->firstWhere('jenis', 'STS');
        $this->sas = $periode->firstWhere('jenis', 'SAS');
        $this->sts->update(['tgl_buka' => self::wib('2026-09-21 00:00'), 'tgl_tutup' => self::wib('2026-10-23 23:59'), 'status' => 'dibuka']);
        $this->sas->update(['tgl_buka' => self::wib('2026-11-16 00:00'), 'tgl_tutup' => self::wib('2026-12-18 23:59'), 'status' => 'dibuka']);

        $xa = Kelas::firstOrCreate(['id_tahun_ajaran' => $ta->id_tahun_ajaran, 'nama' => 'X-A'], ['tingkat' => 'X', 'fase' => 'E']);
        $xb = Kelas::firstOrCreate(['id_tahun_ajaran' => $ta->id_tahun_ajaran, 'nama' => 'X-B'], ['tingkat' => 'X', 'fase' => 'E']);

        // Siti punya dua peran, dibuat SATU AKUN PER PERAN agar tidak perlu ganti peran:
        //  siti.guru  = Guru Mapel Matematika (profil guru ber-NIP, pengampu rombel Matematika)
        //  siti.walas = Wali Kelas X-B (profil guru kedua dengan nama sama, tanpa NIP)
        // Satu profil guru hanya bisa ditautkan ke satu akun (guru.id_user unik), jadi wali memakai profil terpisah.
        $siti = Guru::firstOrCreate(['nip' => '198602142011012008'], ['nama' => 'Siti Rahmawati, S.Pd.', 'status_kepegawaian' => 'ASN', 'jenis_kelamin' => 'P']);
        User::where('username', 'siti.rahmawati')->update(['username' => 'siti.guru']); // akun lama (dua peran) dari versi seeder sebelumnya
        $user = $this->akun('siti.guru', 'Siti Rahmawati, S.Pd.', 'GURU');
        if ($siti->id_user !== $user->id_user) {
            $siti->forceFill(['id_user' => $user->id_user])->save();
        }
        $walas = $this->akun('siti.walas', 'Siti Rahmawati, S.Pd.', 'WALI_KELAS');
        $sitiWali = Guru::where('id_user', $walas->id_user)->first();
        if (! $sitiWali) {
            $sitiWali = new Guru(['nama' => 'Siti Rahmawati, S.Pd.', 'status_kepegawaian' => 'ASN', 'jenis_kelamin' => 'P']);
            $sitiWali->forceFill(['id_user' => $walas->id_user])->save();
        }

        WaliKelas::updateOrCreate(['id_kelas' => $xb->id_kelas, 'id_semester' => $this->semester->id_semester], ['id_guru' => $sitiWali->id_guru]);
        WaliKelas::updateOrCreate(['id_kelas' => $xa->id_kelas, 'id_semester' => $this->semester->id_semester],
            ['id_guru' => $this->guru('Andini Pratiwi, S.Pd.', null, 'ASN', 'P')->id_guru]);

        // Siswa & anggota kelas.
        $anggotaXb = collect(self::SISWA_XB)->mapWithKeys(fn ($s) => [$s[0] => $this->anggota($s[0], $s[1], $s[2], $s[3], $agama[$s[4]], $xb)]);
        $anggotaXa = collect(self::SISWA_XA)->mapWithKeys(fn ($s, $i) => [$s[0] => $this->anggota($s[0], $s[1], $s[2], $s[3], $agama[$i < 12 ? 'Islam' : 'Kristen'], $xa)]);
        $agamaSiswa = collect(self::SISWA_XB)->mapWithKeys(fn ($s) => [$s[0] => $s[4]]);

        foreach (self::MAPEL as $kode => [$nama, $kelompok, $urut, $namaGuru, $jumlahTp, $status, $kirim, $tanpaNilai]) {
            $mapel = Mapel::updateOrCreate(['kode' => $kode], [
                'nama' => $nama, 'kelompok' => $kelompok, 'urutan_rapor' => $urut, 'kktp_default' => 75,
                'id_agama' => $kode === 'AGM-01' ? $agama['Islam'] : null,
            ]);
            $guru = $kode === 'WJB-04' ? $siti : $this->guru($namaGuru, null, 'ASN', 'P');

            // Peserta: rombel reguler "X-B"; PAI & Mandarin 1 = rombel campuran X-A + X-B.
            [$namaRombel, $peserta] = match ($kode) {
                'AGM-01' => ['PAI X', $anggotaXb->filter(fn ($a, $nis) => $agamaSiswa[$nis] === 'Islam')->values()->merge($anggotaXa->take(12)->values())],
                'BA-03' => ['Mandarin 1', $anggotaXb->filter(fn ($a) => in_array($a->siswa->nama, self::MANDARIN_XB, true))->values()->merge($anggotaXa->values())],
                default => ['X-B', $anggotaXb->values()],
            };
            $rombel = Rombel::firstOrCreate(['id_semester' => $this->semester->id_semester, 'id_mapel' => $mapel->id_mapel, 'nama' => $namaRombel]);
            $rombel->guru()->syncWithoutDetaching([$guru->id_guru]);

            $tp = collect($jumlahTp > 0 ? range(1, $jumlahTp) : [])->map(fn (int $u) => Tp::updateOrCreate(
                ['id_rombel' => $rombel->id_rombel, 'urutan' => $u],
                ['kode' => 'TP'.$u, 'deskripsi' => $this->deskripsiTp($kode, $nama, $u), 'hanya_sts' => $u <= intdiv($jumlahTp, 2)],
            ));

            // Siswa X-B tanpa nilai STS (mapel "Sedang diisi"), diambil dari akhir daftar.
            $kosong = $anggotaXb->keys()->reverse()->take($tanpaNilai)->map(fn ($nis) => (string) $nis)->all();
            if ($kode === 'BIO') {
                $kosong = ['2526001', '2526004', '2526008', '2526051', '2526054'];
            }

            foreach ($peserta as $anggota) {
                $sr = SiswaRombel::firstOrCreate(['id_rombel' => $rombel->id_rombel, 'id_riwayat_kelas' => $anggota->id_riwayat_kelas]);
                $nis = $anggota->siswa->nis;
                foreach ($tp as $t) {
                    $nilai = $this->nilai($kode, $nis, $t->urutan);
                    if ($nilai === null || in_array($nis, $kosong, true)) {
                        NilaiTp::where('id_tp', $t->id_tp)->where('id_siswa_rombel', $sr->id_siswa_rombel)->update(['nilai' => null]);

                        continue;
                    }
                    NilaiTp::updateOrCreate(['id_tp' => $t->id_tp, 'id_siswa_rombel' => $sr->id_siswa_rombel], [
                        'nilai' => $nilai, 'id_periode' => $t->hanya_sts ? $this->sts->id_periode : $this->sas->id_periode,
                        'diubah_oleh' => $kode === 'WJB-04' ? $user->id_user : null,
                    ]);
                }
            }

            $this->paket($rombel, $xb, $status, $kirim);
        }

        $this->pelengkap($anggotaXb, $walas);

        // Akun demo peran lain (satu akun per peran).
        $this->akun('andi.pratama', 'Andi Pratama', 'ADMIN');
        $this->akun('wahyuni', 'Dra. Wahyuni, M.Pd.', 'KURIKULUM');
        $citra = $this->akun('citra.lestari', 'Citra Lestari', 'SISWA');
        Siswa::where('nis', '2526003')->whereNull('id_user')->update(['id_user' => $citra->id_user]);

        $this->command?->info('Data demo siap (sandi = NAVA_DEMO_PASSWORD): siti.walas (Wali Kelas X-B), siti.guru (Guru Mapel), '
            .'andi.pratama (Operator), wahyuni (Admin Kurikulum), citra.lestari (Siswa X-B).');
    }

    /** Nilai 0–100 atau null (belum diisi). Matematika X-B dari tabel; Citra punya nilai tertentu; sisanya acak tetap 70–95. */
    private function nilai(string $kode, string $nis, int $urutan): ?int
    {
        if ($kode === 'WJB-04') {
            $baris = collect(self::SISWA_XB)->firstWhere(0, $nis);
            if ($baris) {
                return $baris[5][$urutan - 1];
            }
        }
        if ($nis === '2526003' && isset(self::NILAI_CITRA[$kode][$urutan - 1])) {
            return self::NILAI_CITRA[$kode][$urutan - 1];
        }

        return 70 + crc32("{$kode}|{$nis}|{$urutan}") % 26;
    }

    /** Waktu WIB (acuan desain) → zona waktu aplikasi. */
    public static function wib(string $waktu): Carbon
    {
        return Carbon::parse($waktu, 'Asia/Jakarta')->setTimezone(config('app.timezone'));
    }

    private function deskripsiTp(string $kode, string $mapel, int $urutan): string
    {
        return match ($kode) {
            'WJB-04' => self::TP_MATEMATIKA[$urutan - 1],
            'FIS' => self::TP_FISIKA[$urutan - 1] ?? "Menerapkan konsep fisika lanjutan bagian {$urutan}",
            default => "Mencapai tujuan pembelajaran {$mapel} bagian {$urutan}",
        };
    }

    private function paket(Rombel $rombel, Kelas $kelas, string $status, ?string $kirim): void
    {
        $waktu = $kirim ? self::wib('2026-10-'.$kirim) : null;
        $paket = PaketNilai::updateOrCreate(
            ['id_rombel' => $rombel->id_rombel, 'id_periode' => $this->sts->id_periode, 'id_kelas' => $kelas->id_kelas],
            [
                'status' => $status === 'dikirim_ulang' ? 'terkirim' : $status,
                'lengkap' => $status !== 'draf',
                'waktu_kirim' => $waktu,
                'waktu_verifikasi' => $status === 'disetujui' ? $waktu?->copy()->addDay() : null,
            ],
        );

        $riwayat = match ($status) {
            'terkirim' => [['kirim', $waktu, null]],
            'disetujui' => [['kirim', $waktu, null], ['setujui', $waktu->copy()->addDay(), null]],
            'dikirim_ulang' => [
                ['kirim', self::wib('2026-10-11 10:00'), null],
                ['minta_revisi', self::wib('2026-10-13 08:00'), 'Nilai TP2 tiga siswa masih kosong.'],
                ['kirim', $waktu, null],
            ],
            default => [],
        };
        // Idempoten: riwayat ke-n paket ini dicocokkan berdasarkan urutan, lalu diperbarui.
        $ada = VerifikasiNilai::where('id_paket_nilai', $paket->id_paket_nilai)->orderBy('id_verifikasi_nilai')->get()->values();
        foreach ($riwayat as $i => [$aksi, $pada, $catatan]) {
            ($ada[$i] ?? new VerifikasiNilai)
                ->forceFill(['id_paket_nilai' => $paket->id_paket_nilai, 'aksi' => $aksi, 'created_at' => $pada, 'catatan' => $catatan])->save();
        }
    }

    private function pelengkap($anggotaXb, User $wali): void
    {
        foreach (['Pramuka', 'Basket', 'Futsal', 'English Club', 'Paduan Suara', 'PMR'] as $e) {
            Ekskul::firstOrCreate(['nama' => $e]);
        }
        $ekskul = Ekskul::pluck('id_ekskul', 'nama');
        $a1 = self::wib('2026-10-12 07:00');

        foreach ($anggotaXb->values() as $i => $anggota) {
            $nis = $anggota->siswa->nis;
            [$sakit, $izin, $alpa] = self::KEHADIRAN[$nis] ?? [crc32("s{$nis}") % 3, crc32("i{$nis}") % 2, 0];
            $catatan = self::CATATAN[$nis] ?? (in_array($nis, self::CATATAN_KOSONG, true) ? null : self::CATATAN_UMUM[$i % count(self::CATATAN_UMUM)]);

            $p = PelengkapRapor::updateOrCreate(
                ['id_riwayat_kelas' => $anggota->id_riwayat_kelas, 'id_periode' => $this->sts->id_periode],
                ['sakit' => $sakit, 'izin' => $izin, 'alpha' => $alpa, 'sumber_presensi' => 'a1', 'catatan_wali' => $catatan, 'diisi_oleh' => $wali->id_user],
            );
            DB::table('pelengkap_rapor')->where('id_pelengkap_rapor', $p->id_pelengkap_rapor)->update(['created_at' => $a1, 'updated_at' => $a1]);

            foreach (self::EKSKUL[$nis] ?? [[['Pramuka', 'Basket', 'Futsal', 'PMR'][$i % 4], ['SB', 'B'][$i % 2]]] as [$nama, $predikat]) {
                PesertaEkskul::updateOrCreate(
                    ['id_ekskul' => $ekskul[$nama], 'id_riwayat_kelas' => $anggota->id_riwayat_kelas],
                    ['predikat' => $predikat],
                );
            }
        }
    }

    /** Akun demo aktif dengan tepat satu peran. */
    private function akun(string $username, string $nama, string $peran): User
    {
        $user = User::firstOrCreate(['username' => $username], [
            'nama' => $nama, 'password' => $this->password, 'status_akun' => 'aktif', 'must_change_password' => false,
        ]);
        $user->roles()->sync([Role::where('kode', $peran)->value('id_role') => ['created_at' => now()]]);
        $user->sinkronkanRoleA1();

        return $user;
    }

    private function anggota(string $nis, string $nisn, string $nama, string $jk, int $idAgama, Kelas $kelas): RiwayatKelas
    {
        $siswa = Siswa::updateOrCreate(['nis' => $nis], [
            'nisn' => $nisn, 'nama' => $nama, 'jenis_kelamin' => $jk, 'id_agama' => $idAgama, 'tahun_masuk' => 2026, 'status' => 'aktif',
        ]);

        return RiwayatKelas::firstOrCreate(
            ['id_siswa' => $siswa->id_siswa, 'id_semester' => $this->semester->id_semester],
            ['id_kelas' => $kelas->id_kelas],
        )->setRelation('siswa', $siswa);
    }

    private function guru(string $nama, ?string $nip, string $status, string $jk): Guru
    {
        return Guru::firstOrCreate(['nama' => $nama], ['nip' => $nip, 'status_kepegawaian' => $status, 'jenis_kelamin' => $jk]);
    }
}

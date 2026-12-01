<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // 1. Tahun Ajaran & Semester Aktif
        $idTa = DB::table('tahun_ajaran')->insertGetId([
            'nama'  => '2026/2027',
            'aktif' => 1,
        ]);

        $idSemester = DB::table('semester')->insertGetId([
            'id_tahun_ajaran' => $idTa,
            'nama'            => 'GASAL',
            'aktif'           => 1,
        ]);

        // 2. Kelas
        $idKelasX = DB::table('kelas')->insertGetId([
            'nama'            => 'X-1',
            'id_tahun_ajaran' => $idTa,
            'tingkat'         => 'X',
            'fase'            => 'E',
        ]);
        $idKelasXI = DB::table('kelas')->insertGetId([
            'nama'            => 'XI-1',
            'id_tahun_ajaran' => $idTa,
            'tingkat'         => 'XI',
            'fase'            => 'F',
        ]);
        $idKelasXII = DB::table('kelas')->insertGetId([
            'nama'            => 'XII-1',
            'id_tahun_ajaran' => $idTa,
            'tingkat'         => 'XII',
            'fase'            => 'F',
        ]);

        // 3. Akun Admin (username: admin | password: password123)
        DB::table('user')->insert([
            'username'             => 'admin',
            'nama'                 => 'Administrator',
            'password'             => $password,
            'role'                 => 'ADMIN',
            'must_change_password' => 0,
        ]);

        // 3b. Akun Budaya Positif & Kurikulum (password: password123)
        DB::table('user')->insert([
            [
                'username'             => 'budaya.positif',
                'nama'                 => 'Petugas Budaya Positif',
                'password'             => $password,
                'role'                 => 'BUDAYA_POSITIF',
                'must_change_password' => 0,
            ],
            [
                'username'             => 'kurikulum',
                'nama'                 => 'Admin Kurikulum',
                'password'             => $password,
                'role'                 => 'KURIKULUM',
                'must_change_password' => 0,
            ],
        ]);

        // 4. Akun Guru / Guru BK (username: guru | password: password123)
        $idUserGuru = DB::table('user')->insertGetId([
            'username'             => 'guru',
            'nama'                 => 'Rina Wulandari, S.Pd.',
            'password'             => $password,
            'role'                 => 'GURU',
            'must_change_password' => 0,
        ]);

        $idGuru = DB::table('guru')->insertGetId([
            'id_user'            => $idUserGuru,
            'nip'                => '198503152010012003',
            'nama'               => 'Rina Wulandari, S.Pd.',
            'email'              => 'rina.wulandari@sman1malang.sch.id',
            'no_telepon'         => '081234567890',
            'status_kepegawaian' => 'PNS',
            'agama'              => 'Islam',
            'jenis_kelamin'      => 'P',
            'alamat'             => 'Jl. Tugu No. 1, Kota Malang',
        ]);

        foreach (['X', 'XI', 'XII'] as $tingkat) {
            DB::table('penugasan_bk')->insert([
                'id_guru'        => $idGuru,
                'id_semester'    => $idSemester,
                'tingkat'        => $tingkat,
                'jadwal_layanan' => 'Senin - Jumat, 08:00 - 14:00',
            ]);
        }

        // 5. Akun Siswa (username: siswa.x | password: password123)
        $idUserSiswa = DB::table('user')->insertGetId([
            'username'             => 'siswa.x',
            'nama'                 => 'Alya Safitri',
            'password'             => $password,
            'role'                 => 'SISWA',
            'must_change_password' => 0,
        ]);

        $idSiswa = DB::table('siswa')->insertGetId([
            'id_user'       => $idUserSiswa,
            'nis'           => '10001',
            'nisn'          => '0081234567',
            'nama'          => 'Alya Safitri',
            'jenis_kelamin' => 'P',
            'agama'         => 'Islam',
            'tahun_masuk'   => 2026,
        ]);

        DB::table('riwayat_kelas')->insert([
            'id_siswa'    => $idSiswa,
            'id_kelas'    => $idKelasX,
            'id_semester' => $idSemester,
        ]);

        // 5b. Akun Siswa Kelas XI (username: siswa.xi | password: password123)
        $idUserSiswaXI = DB::table('user')->insertGetId([
            'username'             => 'siswa.xi',
            'nama'                 => 'Bima Pratama',
            'password'             => $password,
            'role'                 => 'SISWA',
            'must_change_password' => 0,
        ]);
        $idSiswaXI = DB::table('siswa')->insertGetId([
            'id_user'       => $idUserSiswaXI,
            'nis'           => '10002',
            'nisn'          => '0071234568',
            'nama'          => 'Bima Pratama',
            'jenis_kelamin' => 'L',
            'agama'         => 'Islam',
            'tahun_masuk'   => 2025,
        ]);
        DB::table('riwayat_kelas')->insert([
            'id_siswa'    => $idSiswaXI,
            'id_kelas'    => $idKelasXI,
            'id_semester' => $idSemester,
        ]);

        // 5c. Akun Siswa Kelas XII (username: siswa.xii | password: password123)
        $idUserSiswaXII = DB::table('user')->insertGetId([
            'username'             => 'siswa.xii',
            'nama'                 => 'Citra Maharani',
            'password'             => $password,
            'role'                 => 'SISWA',
            'must_change_password' => 0,
        ]);
        $idSiswaXII = DB::table('siswa')->insertGetId([
            'id_user'       => $idUserSiswaXII,
            'nis'           => '10003',
            'nisn'          => '0061234569',
            'nama'          => 'Citra Maharani',
            'jenis_kelamin' => 'P',
            'agama'         => 'Islam',
            'tahun_masuk'   => 2024,
        ]);
        DB::table('riwayat_kelas')->insert([
            'id_siswa'    => $idSiswaXII,
            'id_kelas'    => $idKelasXII,
            'id_semester' => $idSemester,
        ]);

        // 6. Dimensi, Soal RIASEC & Master Mapel/Prodi (Modul BK)
        $this->call([
            DimensiRiasecSeeder::class,
            SoalRiasecSeeder::class,
            MasterPeminatanSeeder::class,
        ]);

        // 7. Riwayat Tes Kelas X & Rekomendasi Mapel untuk Siswa Kelas XI
        $idTaLalu = DB::table('tahun_ajaran')->insertGetId([
            'nama'  => '2025/2026',
            'aktif' => 0,
        ]);
        $idSemLalu = DB::table('semester')->insertGetId([
            'id_tahun_ajaran' => $idTaLalu,
            'nama'            => 'GENAP',
            'aktif'           => 0,
        ]);
        $idKelasXLalu = DB::table('kelas')->insertGetId([
            'nama'            => 'X-1',
            'id_tahun_ajaran' => $idTaLalu,
            'tingkat'         => 'X',
            'fase'            => 'E',
        ]);
        $idRiwayatXLalu = DB::table('riwayat_kelas')->insertGetId([
            'id_siswa'    => $idSiswaXI,
            'id_kelas'    => $idKelasXLalu,
            'id_semester' => $idSemLalu,
        ]);

        $sesiXI = \App\Models\SesiTes::create([
            'id_riwayat_kelas' => $idRiwayatXLalu,
            'tingkat'          => 'X',
            'kode_holland'     => 'IRC',
            'waktu_mulai'      => now()->subMonths(6),
            'waktu_selesai'    => now()->subMonths(6)->addMinutes(15),
            'status'           => 'selesai',
        ]);
        $dimensiIds = \App\Models\DimensiRiasec::pluck('id_dimensi', 'kode');
        foreach (['R' => 78.0, 'I' => 91.0, 'A' => 54.0, 'S' => 62.0, 'E' => 58.0, 'C' => 74.0] as $kode => $nilai) {
            if (isset($dimensiIds[$kode])) {
                \App\Models\HasilTesRiasec::create([
                    'id_sesi_tes' => $sesiXI->id_sesi_tes,
                    'id_dimensi'  => $dimensiIds[$kode],
                    'skor_mentah' => round(($nilai / 100) * 12 + 3, 2),
                    'skor_normal' => $nilai,
                ]);
            }
        }
        app(\App\Services\RekomendasiService::class)->hitungDanSimpanMapel($sesiXI);
    }
}
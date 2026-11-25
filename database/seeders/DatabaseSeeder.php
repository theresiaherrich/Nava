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

        // 3. Akun Admin (username: admin | password: password123)
        DB::table('user')->insert([
            'username'             => 'admin',
            'nama'                 => 'Administrator',
            'password'             => $password,
            'role'                 => 'ADMIN',
            'must_change_password' => 0,
        ]);

        // 4. Akun Guru / Guru BK (username: rina.wulandari | password: password123)
        $idUserGuru = DB::table('user')->insertGetId([
            'username'             => 'rina.wulandari',
            'nama'                 => 'Rina Wulandari, S.Pd.',
            'password'             => $password,
            'role'                 => 'GURU',
            'must_change_password' => 0,
        ]);

        DB::table('guru')->insert([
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

        // 6. Dimensi & Soal RIASEC (Modul BK)
        $this->call([
            DimensiRiasecSeeder::class,
            SoalRiasecSeeder::class,
        ]);
    }
}
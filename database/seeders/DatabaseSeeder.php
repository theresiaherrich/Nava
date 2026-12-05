<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Data referensi: aman untuk semua lingkungan.
        $this->call([RoleSeeder::class, AgamaSeeder::class]);

        $sandiContoh = config('siakad.seed_default_password') ?: config('siakad.demo_password');

        $allowDemoSeed = app()->environment('local') || filter_var(env('NAVA_DEMO_LOGIN', true), FILTER_VALIDATE_BOOLEAN);

        // Data contoh (kelas, guru, siswa, nilai): diizinkan di local/testing atau saat NAVA_DEMO_LOGIN aktif.
        if ((app()->environment('testing') || $allowDemoSeed) && filled($sandiContoh)) {
            $this->call(DevSeeder::class);
        } elseif (app()->environment('local')) {
            $this->command?->warn('Data contoh dilewati: isi NAVA_DEMO_PASSWORD di .env untuk membuat data dan akun contoh.');
        }

        // Satu akun demo per peran (termasuk akun A3 untuk demo hosting).
        if ($allowDemoSeed && filled(config('siakad.demo_password'))) {
            $this->call(DemoAccountSeeder::class);
        }
    }
}

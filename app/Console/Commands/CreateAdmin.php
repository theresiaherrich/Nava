<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

/** Cara membuat akun Operator (ADMIN) pertama dari terminal. Tidak ada sandi bawaan. */
class CreateAdmin extends Command
{
    protected $signature = 'siakad:create-admin
        {--username= : Username (opsional, ditanya bila kosong)}
        {--nama= : Nama lengkap}
        {--email= : Email (opsional)}
        {--force : Tetap buat walau sudah ada Admin}';

    protected $description = 'Buat akun Admin SIAKAD secara interaktif';

    public function handle(AuditService $audit): int
    {
        $ada = User::whereHas('roles', fn ($q) => $q->where('kode', 'ADMIN'))->exists();
        if ($ada && ! $this->option('force')) {
            $this->error('Admin sudah ada. Gunakan --force bila memang perlu menambah Admin lain.');

            return self::FAILURE;
        }

        $role = Role::where('kode', 'ADMIN')->first();
        if (! $role) {
            $this->error('Peran belum tersedia. Jalankan: php artisan db:seed --class=RoleSeeder');

            return self::FAILURE;
        }

        $data = [
            'username' => Str::lower(trim((string) ($this->option('username') ?: $this->ask('Username')))),
            'nama' => (string) ($this->option('nama') ?: $this->ask('Nama lengkap')),
            'email' => $this->option('email') ?: ($this->ask('Email (kosongkan bila tidak ada)') ?: null),
            'password' => (string) $this->secret('Kata sandi (min. '.config('siakad.password.min').' karakter, huruf besar, kecil, angka, simbol)'),
        ];
        $data['password_confirmation'] = (string) $this->secret('Ulangi kata sandi');

        $v = Validator::make($data, [
            'username' => ['required', 'min:3', 'max:50', 'alpha_dash:ascii', 'unique:user,username'],
            'nama' => ['required', 'max:120'],
            'email' => ['nullable', 'email', 'max:100', 'unique:user,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if ($v->fails()) {
            foreach ($v->errors()->all() as $pesan) {
                $this->error($pesan);
            }

            return self::FAILURE;
        }

        $user = DB::transaction(function () use ($data, $role, $audit) {
            $user = User::create([
                'username' => $data['username'],
                'nama' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['password'],
                'status_akun' => 'aktif',
                'must_change_password' => false,
            ]);
            $user->roles()->attach($role->id_role, ['created_at' => now()]);
            $user->sinkronkanRoleA1();
            $audit->catat('buat_admin', 'user', $user->id_user, null, ['username' => $user->username, 'via' => 'artisan'], null, $user->id_user);

            return $user;
        });

        $this->info("Admin '{$user->username}' berhasil dibuat.");

        return self::SUCCESS;
    }
}

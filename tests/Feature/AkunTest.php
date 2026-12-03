<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\SiakadFixtures;
use Tests\TestCase;

class AkunTest extends TestCase
{
    use RefreshDatabase, SiakadFixtures;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedReferensi();
        $this->admin = $this->buatUser(['ADMIN'], ['username' => 'operator']);
    }

    public function test_operator_membuat_akun_operator_lain(): void
    {
        $res = $this->sebagai($this->admin)->postJson('/api/akun', [
            'username' => 'Operator2', 'nama' => 'Operator Dua', 'roles' => ['ADMIN'],
        ])->assertCreated()
            ->assertJsonPath('data.akun.username', 'operator2')
            ->assertJsonPath('data.akun.must_change_password', true);

        $this->assertNotEmpty($res->json('data.password_awal'));
        $this->assertTrue(User::where('username', 'operator2')->first()->hasRole('ADMIN'));
        $this->assertDatabaseHas('log_aktivitas', ['aksi' => 'buat_akun', 'id_user' => $this->admin->id_user]);
    }

    public function test_peran_khusus_tidak_lagi_ada(): void
    {
        $this->sebagai($this->admin)->postJson('/api/akun', [
            'username' => 'sup2', 'nama' => 'X', 'roles' => ['PIMPINAN'],
        ])->assertStatus(422);

        $this->assertDatabaseMissing('user', ['username' => 'sup2']);
    }

    public function test_operator_bisa_mengelola_operator_lain(): void
    {
        $admin2 = $this->buatUser(['ADMIN']);

        $this->sebagai($this->admin)->patchJson("/api/akun/{$admin2->id_user}/status", ['status_akun' => 'nonaktif', 'alasan' => 'rotasi'])
            ->assertOk();
        $this->assertSame('nonaktif', $admin2->fresh()->status_akun);
    }

    public function test_peran_non_operator_tidak_bisa_mengelola_akun(): void
    {
        $target = $this->buatUser(['KURIKULUM']);
        $this->sebagai($this->buatUser(['GURU']));

        $this->getJson('/api/akun')->assertForbidden()->assertJsonPath('code', 'ROLE_FORBIDDEN');
        $this->postJson("/api/akun/{$target->id_user}/reset-password")->assertForbidden();
    }

    public function test_wali_kelas_tidak_bisa_dipilih_manual(): void
    {
        $this->sebagai($this->admin)->postJson('/api/akun', [
            'username' => 'guruw', 'nama' => 'G', 'roles' => ['WALI_KELAS'],
        ])->assertStatus(422)->assertJsonPath('code', 'ROLE_AUTOMATIC');
    }

    public function test_akun_guru_wajib_dan_otomatis_tertaut_ke_profil(): void
    {
        $guru = $this->guru();
        $this->sebagai($this->admin);

        $this->postJson('/api/akun', ['username' => 'guru1', 'nama' => 'G', 'roles' => ['GURU']])
            ->assertStatus(422)->assertJsonPath('code', 'PROFILE_REQUIRED');

        $this->postJson('/api/akun', ['username' => 'guru1', 'nama' => 'G', 'roles' => ['GURU'], 'id_guru' => $guru->id_guru])
            ->assertCreated()->assertJsonPath('data.akun.profil.id_guru', $guru->id_guru);

        $this->postJson('/api/akun', ['username' => 'guru2', 'nama' => 'G', 'roles' => ['GURU'], 'id_guru' => $guru->id_guru])
            ->assertStatus(409)->assertJsonPath('code', 'PROFILE_ALREADY_LINKED');
    }

    public function test_tidak_bisa_mengelola_akun_sendiri_lewat_menu_akun(): void
    {
        $this->sebagai($this->admin);

        $this->patchJson("/api/akun/{$this->admin->id_user}/status", ['status_akun' => 'nonaktif', 'alasan' => 'x'])
            ->assertForbidden()->assertJsonPath('code', 'SELF_MANAGEMENT');
        $this->putJson("/api/akun/{$this->admin->id_user}/peran", ['roles' => ['KURIKULUM']])
            ->assertForbidden()->assertJsonPath('code', 'SELF_MANAGEMENT');
    }

    public function test_reset_password_mewajibkan_ganti_sandi(): void
    {
        $target = $this->buatUser(['KURIKULUM']);

        $sandi = $this->sebagai($this->admin)->postJson("/api/akun/{$target->id_user}/reset-password")
            ->assertOk()->json('data.password_sementara');

        $this->assertTrue($target->fresh()->must_change_password);
        $this->assertTrue(password_verify($sandi, $target->fresh()->password));
    }

    public function test_buat_akun_massal_siswa_memakai_nisn_dan_hanya_sekali(): void
    {
        $this->siswa(null, ['nis' => '1001', 'nisn' => '0081234561', 'nama' => 'Andi']);
        $this->siswa(null, ['nis' => '1002', 'nisn' => null, 'nama' => 'Bunga']);
        $this->sebagai($this->admin);

        $res = $this->postJson('/api/akun/massal', ['jenis' => 'siswa'])->assertCreated()->assertJsonPath('data.jumlah', 2);
        $this->assertEqualsCanonicalizing(['0081234561', '1002'], array_column($res->json('data.kredensial'), 'username'));
        $this->assertTrue(User::where('username', '0081234561')->first()->must_change_password);

        $this->postJson('/api/akun/massal', ['jenis' => 'siswa'])->assertCreated()->assertJsonPath('data.jumlah', 0);
        $this->assertFalse(LogAktivitas::where('aksi', 'buat_akun_massal')->get()->contains(fn ($l) => str_contains(json_encode($l->data_sesudah), 'password')));
    }

    public function test_batas_operator_bisa_diubah_lewat_config(): void
    {
        config(['siakad.role_manageable.ADMIN' => ['SISWA']]);
        $siswa = $this->siswa();

        $this->sebagai($this->admin)->postJson('/api/akun', [
            'username' => 'sis1', 'nama' => 'S', 'roles' => ['SISWA'], 'id_siswa' => $siswa->id_siswa,
        ])->assertCreated();

        $this->postJson('/api/akun', ['username' => 'adm3', 'nama' => 'A', 'roles' => ['ADMIN']])
            ->assertForbidden()->assertJsonPath('code', 'ROLE_HIERARCHY');
    }

    public function test_perintah_create_admin_menolak_bila_sudah_ada(): void
    {
        $this->artisan('siakad:create-admin', ['--username' => 'kedua'])->assertFailed();
        $this->assertDatabaseMissing('user', ['username' => 'kedua']);
    }

    public function test_perintah_create_admin_dengan_force_dan_sandi_kuat(): void
    {
        $this->artisan('siakad:create-admin', ['--username' => 'kedua', '--nama' => 'Kedua', '--email' => 'k@sekolah.id', '--force' => true])
            ->expectsQuestion('Kata sandi (min. 10 karakter, huruf besar, kecil, angka, simbol)', 'Sandi-Kuat-789!')
            ->expectsQuestion('Ulangi kata sandi', 'Sandi-Kuat-789!')
            ->assertSuccessful();

        $this->assertTrue(User::where('username', 'kedua')->first()->hasRole('ADMIN'));
    }
}

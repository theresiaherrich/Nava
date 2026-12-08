<?php

use App\Http\Controllers\A3_BK\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\A3_BK\Admin\DimensiController;
use App\Http\Controllers\A3_BK\Admin\MapelPilihanController;
use App\Http\Controllers\A3_BK\Admin\ProfesiController;
use App\Http\Controllers\A3_BK\Admin\ProgramStudiController;
use App\Http\Controllers\A3_BK\Admin\SoalController;
use App\Http\Controllers\A3_BK\Admin\ValidasiController;
use App\Http\Controllers\A3_BK\GuruBkController;
use App\Http\Controllers\A3_BK\ProfilController as A3ProfilController;
use App\Http\Controllers\A3_BK\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\A3_BK\Siswa\HasilController;
use App\Http\Controllers\A3_BK\Siswa\PengajuanController;
use App\Http\Controllers\A3_BK\Siswa\RiwayatController;
use App\Http\Controllers\A3_BK\Siswa\TesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\QrSiswaController;
use App\Http\Controllers\Admin\AdminDashboardController as PortalOrangTuaAdminDashboardController;
use App\Http\Controllers\Admin\ManajemenPenggunaController;
use App\Http\Controllers\Admin\RelasiOrangTuaController;
use App\Http\Controllers\Admin\PengaturanAdminController;
use App\Http\Controllers\Admin\NotifikasiController as AdminWaNotifikasiController;
use App\Http\Controllers\PortalDashboardController;
use App\Http\Controllers\ProfilSiswaController;
use App\Http\Controllers\RekapPresensiController;
use App\Http\Controllers\AkademikNilaiController;
use App\Http\Controllers\MinatBakatController;
use App\Http\Controllers\PengaturanController;
use App\Http\Middleware\EnsureOrangTua;
use App\Http\Middleware\EnsureOrangTuaVerified;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// ==========================================
// PEMBAGIAN MODUL PROYEK NAVA
// ==========================================
// A1 - PRESENSI
// A2 - AKADEMIK
// A3 - BK (BIMBINGAN KONSELING)
// A4 - PORTAL ORANG TUA
// ==========================================

// ==========================================
// A2 - AKADEMIK
// Halaman web (termasuk "/" dan GET /login) ada di routes/frontend.php.
// Seluruh API A2 memakai middleware "web" (sesi cookie + CSRF), prefix /api.
// ==========================================
require __DIR__.'/frontend.php';

Route::prefix('api')->group(base_path('routes/siakad.php'));

Route::view('/test-sidebar', 'test-sidebar');

// ==========================================
// A1 - PRESENSI
// Middleware "role.a1" = App\Http\Middleware\CheckRole (kolom user.role).
// ==========================================

// FE - Halaman Login (GET /login ada di routes/frontend.php); akun dibuat Operator, tanpa register mandiri
Route::post('/login', [AuthController::class, 'loginWeb'])
    ->name('login.submit');

Route::view('/lupa-password', 'auth.lupa-password')
    ->name('password.request');

Route::view('/reset-password/{token}', 'auth.reset-password')
    ->name('password.reset');

Route::post('/logout', [AuthController::class, 'logoutWeb'])
    ->middleware('auth')
    ->name('logout');


Route::view('/ganti-password', 'auth.ganti-password')
    ->middleware('auth')
    ->name('password.change.a1');

Route::prefix('presensi')
    ->name('presensi.')
    ->middleware('auth')
    ->group(function () {

    Route::view('/qr-code', 'presensi.qr-code.index')
        ->name('qr-code');

    Route::view('/manual', 'presensi.manual.index')
        ->name('manual');

    Route::view('/riwayat', 'presensi.riwayat.index')
        ->name('riwayat');

    Route::get('/kelola', [PresensiController::class, 'kelola'])
        ->name('kelola');

    Route::view('/scan', 'presensi.scan.index')
        ->name('scan');

    Route::view('/edit', 'presensi.edit.index')
        ->name('edit');
    
    Route::get('/siswa/qr', [QrSiswaController::class, 'showWeb'])
        ->middleware('auth')
        ->name('siswa.qr');

        Route::get('/siswa/riwayat', function (\Illuminate\Http\Request $request) {
        $user = $request->user();

        if (!$user || $user->role !== 'SISWA' || !$user->siswa) {
            abort(403);
        }

        return app(PresensiController::class)->riwayatSiswa(
            $request,
            (int) $user->siswa->id_siswa
        );
    })->middleware('auth')->name('siswa.riwayat');

    // ROLE SISWA
    Route::get('/siswa', function (\Illuminate\Http\Request $request) {
        $user = $request->user();

        if (!$user || $user->role !== 'SISWA' || !$user->siswa) {
            abort(403);
        }

        $semesterAktif = \App\Models\Semester::where('aktif', true)
            ->whereHas('tahunAjaran', function ($query) {
                $query->where('aktif', true);
            })
            ->first();

        $riwayatKelas = $semesterAktif
            ? $user->siswa->riwayatKelas()
                ->with('kelas')
                ->where('id_semester', $semesterAktif->id_semester)
                ->first()
            : null;

        return view('presensi.siswa.index', [
            'dataSiswa' => [
                'nama' => $user->siswa->nama,
                'kelas' => $riwayatKelas?->kelas?->nama ?? '',
            ],
        ]);
    })->name('siswa');

    // ROLE GURU / WALI KELAS
    Route::view('/guru', 'presensi.guru.index', [
        'pageTitle' => 'Kelola Presensi',
        'rolePresensi' => 'guru',
        'namaProfil' => 'Nama Guru',
        'labelProfil' => 'Guru Wali Kelas',
        'detailProfil' => 'XI MIPA 2',
    ])->name('guru');

    // ROLE KURIKULUM
    Route::view('/kurikulum', 'presensi.guru.index', [
        'pageTitle' => 'Dashboard',
        'rolePresensi' => 'kurikulum',
        'namaProfil' => 'Kurikulum',
        'labelProfil' => 'Kurikulum',
        'detailProfil' => 'SMAN 1 Malang',
    ])->name('kurikulum');

    // ROLE ADMIN
    Route::view('/admin/riwayat', 'presensi.guru.index', [
        'pageTitle' => 'Riwayat Presensi',
        'rolePresensi' => 'admin',
        'namaProfil' => 'Admin',
        'labelProfil' => 'Administrator',
        'detailProfil' => 'SMAN 1 Malang',
    ])->middleware('role.a1:ADMIN')->name('admin.riwayat');
    
    Route::view('/admin', 'presensi.admin.index')
        ->name('admin');


    // ROLE BUDAYA POSITIF
    Route::view('/budaya-positif', 'presensi.guru.index', [
        'pageTitle' => 'Dashboard',
        'rolePresensi' => 'budaya-positif',
        'namaProfil' => 'Budaya Positif',
        'labelProfil' => 'Budaya Positif',
        'detailProfil' => 'SMAN 1 Malang',
    ])->middleware('role.a1:BUDAYA_POSITIF')->name('budaya-positif');

    Route::view('/budaya-positif/admin-presensi', 'presensi.admin.index')
        ->middleware('role.a1:BUDAYA_POSITIF,ADMIN')
        ->name('budaya-positif.admin-presensi');

});

// ==========================================
// A3 - BK (BIMBINGAN DAN KONSELING)
// Route BK dipertahankan sesuai implementasi kelompok A3.
// ==========================================

// ==========================================
// A4 - PORTAL ORANG TUA
// Route Portal Orang Tua dipertahankan sesuai implementasi kelompok A4.
// ==========================================

// ==========================================
// A3 - BK (BIMBINGAN DAN KONSELING)
// Middleware "role.a1" = CheckRole (kolom user.role), sama dengan alias "role" di branch final modul BK.
// Guru BK: user.role GURU atau BUDAYA_POSITIF (peran "Guru BK" di config siakad.roles).
// ==========================================

// 1. AREA SISWA (role: SISWA)
Route::middleware(['auth', 'role.a1:SISWA'])->prefix('siswa')->name('siswa.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');

    // Alur Tes RIASEC
    Route::get('/tes', [TesController::class, 'petunjuk'])->name('tes.petunjuk');
    Route::get('/tes/soal', [TesController::class, 'soal'])->name('tes.soal');
    Route::post('/tes/submit', [TesController::class, 'submit'])->name('tes.submit');

    // Hasil & Rekomendasi
    Route::get('/hasil', [HasilController::class, 'index'])->name('hasil');

    // Rekomendasi Mapel Pilihan (Kelas X & XI)
    Route::get('/mapel-pilihan', [HasilController::class, 'mapelPilihan'])->name('mapel-pilihan');

    // Rekomendasi Program Studi & Prospek Karir (Kelas XII)
    Route::get('/rekomendasi-prodi', [HasilController::class, 'rekomendasiProdi'])->name('rekomendasi-prodi');

    // Riwayat Tes
    Route::get('/riwayat-tes', [RiwayatController::class, 'index'])->name('riwayat-tes');

    // Pengajuan BK
    Route::get('/pengajuan-bk', [PengajuanController::class, 'index'])->name('pengajuan-bk');
    Route::post('/pengajuan-bk', [PengajuanController::class, 'store'])->name('pengajuan-bk.store');
    Route::get('/riwayat-bimbingan', [PengajuanController::class, 'riwayat'])->name('riwayat-bimbingan');

    // Profil dan pengaturan akun milik siswa yang sedang login.
    Route::get('/profil', [A3ProfilController::class, 'show'])->name('profil');
    Route::put('/profil', [A3ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [A3ProfilController::class, 'updatePassword'])->name('profil.password');
});

// 2. AREA GURU BK
Route::middleware(['auth', 'role.a1:GURU'])->prefix('bk')->name('bk.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [GuruBkController::class, 'dashboard'])->name('dashboard');

    // Rekap Tes RIASEC
    Route::get('/rekap-tes', [GuruBkController::class, 'rekapTes'])->name('rekap-tes');
    Route::get('/rekap-tes/export', [GuruBkController::class, 'exportRekapTes'])->name('rekap-tes.export');
    Route::get('/rekap-tes/{id}', [GuruBkController::class, 'detailTes'])->name('rekap-tes.detail');

    // Pengajuan BK
    Route::get('/pengajuan', [GuruBkController::class, 'pengajuanBk'])->name('pengajuan');
    Route::get('/pengajuan/{id}/tindak-lanjut', [GuruBkController::class, 'tindakLanjut'])->name('pengajuan.tindak-lanjut');
    Route::put('/pengajuan/{id}', [GuruBkController::class, 'updatePengajuan'])->name('pengajuan.update');

    // Riwayat Bimbingan
    Route::get('/riwayat', [GuruBkController::class, 'riwayatBimbingan'])->name('riwayat');

    // Validasi profil mapel dan program studi oleh Guru BK.
    Route::get('/validasi', [ValidasiController::class, 'index'])->name('validasi');
    Route::put('/validasi/mapel/{id}', [ValidasiController::class, 'validasiMapel'])->name('validasi.mapel');
    Route::put('/validasi/prodi/{id}', [ValidasiController::class, 'validasiProdi'])->name('validasi.prodi');

    // Profil dan pengaturan akun milik Guru BK yang sedang login.
    Route::get('/profil', [A3ProfilController::class, 'show'])->name('profil');
    Route::put('/profil', [A3ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [A3ProfilController::class, 'updatePassword'])->name('profil.password');
});

// 3. AREA ADMINISTRATOR (role: ADMIN)
Route::middleware(['auth', 'role.a1:ADMIN'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // ==========================================
    // A4 - PORTAL ORANG TUA (ADMIN)
    // ==========================================

    // Dashboard Portal Orang Tua
    Route::get('/portal-orang-tua', [PortalOrangTuaAdminDashboardController::class, 'index'])
        ->name('portal-orang-tua.dashboard');

    // Manajemen Pengguna
    Route::get('/pengguna', [ManajemenPenggunaController::class, 'index'])
        ->name('users.index');

    Route::get('/pengguna/export', [ManajemenPenggunaController::class, 'export'])
        ->name('users.export');

    Route::post('/pengguna', [ManajemenPenggunaController::class, 'store'])
        ->name('users.store');

    Route::put('/pengguna/{id}/username', [ManajemenPenggunaController::class, 'updateUsername'])
        ->name('users.username');

    Route::put('/pengguna/{id}/password', [ManajemenPenggunaController::class, 'resetPassword'])
        ->name('users.password');

    // Relasi Orang Tua
    Route::get('/relasi', [RelasiOrangTuaController::class, 'index'])
        ->name('relations.index');

    Route::post('/relasi', [RelasiOrangTuaController::class, 'store'])
        ->name('relations.store');

    Route::put('/relasi/{idSiswa}/{hubungan}/verifikasi', [RelasiOrangTuaController::class, 'verify'])
        ->name('relations.verify');

    Route::delete('/relasi/{idSiswa}/{hubungan}', [RelasiOrangTuaController::class, 'destroy'])
        ->name('relations.destroy');

    // Monitoring Notifikasi WhatsApp
    Route::get('/notifikasi', [AdminWaNotifikasiController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifikasi/kirim-sekarang', [AdminWaNotifikasiController::class, 'kirimSekarang'])
        ->name('notifications.send');

    Route::post('/notifikasi/rekap', [AdminWaNotifikasiController::class, 'kirimRekap'])
        ->name('notifications.rekap');

    Route::post('/notifikasi/{id}/ulang', [AdminWaNotifikasiController::class, 'ulang'])
        ->name('notifications.retry');

    // Pengaturan Admin
    Route::get('/pengaturan', [PengaturanAdminController::class, 'index'])
        ->name('settings.index');

    Route::put('/pengaturan/password', [PengaturanAdminController::class, 'updatePassword'])
        ->name('settings.password');

    // Dimensi RIASEC
    Route::get('/dimensi', [DimensiController::class, 'index'])->name('dimensi');
    Route::get('/dimensi/create', [DimensiController::class, 'create'])->name('dimensi.create');
    Route::post('/dimensi', [DimensiController::class, 'store'])->name('dimensi.store');
    Route::get('/dimensi/{id}/edit', [DimensiController::class, 'edit'])->name('dimensi.edit');
    Route::put('/dimensi/{id}', [DimensiController::class, 'update'])->name('dimensi.update');

    // Pertanyaan Tes
    Route::get('/soal', [SoalController::class, 'index'])->name('soal');
    Route::get('/soal/create', [SoalController::class, 'create'])->name('soal.create');
    Route::post('/soal', [SoalController::class, 'store'])->name('soal.store');
    Route::get('/soal/{id}/edit', [SoalController::class, 'edit'])->name('soal.edit');
    Route::put('/soal/{id}', [SoalController::class, 'update'])->name('soal.update');
    Route::delete('/soal/{id}', [SoalController::class, 'destroy'])->name('soal.destroy');
    Route::patch('/soal/{id}/toggle', [SoalController::class, 'toggle'])->name('soal.toggle');

    // Mapel Pilihan
    Route::get('/mapel', [MapelPilihanController::class, 'index'])->name('mapel');
    Route::get('/mapel/create', [MapelPilihanController::class, 'create'])->name('mapel.create');
    Route::post('/mapel', [MapelPilihanController::class, 'store'])->name('mapel.store');
    Route::get('/mapel/{id}/edit', [MapelPilihanController::class, 'edit'])->name('mapel.edit');
    Route::put('/mapel/{id}', [MapelPilihanController::class, 'update'])->name('mapel.update');
    Route::delete('/mapel/{id}', [MapelPilihanController::class, 'destroy'])->name('mapel.destroy');

    // Program Studi
    Route::get('/prodi', [ProgramStudiController::class, 'index'])->name('prodi');
    Route::get('/prodi/create', [ProgramStudiController::class, 'create'])->name('prodi.create');
    Route::post('/prodi', [ProgramStudiController::class, 'store'])->name('prodi.store');
    Route::get('/prodi/{id}/edit', [ProgramStudiController::class, 'edit'])->name('prodi.edit');
    Route::put('/prodi/{id}', [ProgramStudiController::class, 'update'])->name('prodi.update');
    Route::delete('/prodi/{id}', [ProgramStudiController::class, 'destroy'])->name('prodi.destroy');

    // Profesi
    Route::get('/profesi', [ProfesiController::class, 'index'])->name('profesi');
    Route::get('/profesi/create', [ProfesiController::class, 'create'])->name('profesi.create');
    Route::post('/profesi', [ProfesiController::class, 'store'])->name('profesi.store');
    Route::get('/profesi/{id}/edit', [ProfesiController::class, 'edit'])->name('profesi.edit');
    Route::put('/profesi/{id}', [ProfesiController::class, 'update'])->name('profesi.update');
    Route::delete('/profesi/{id}', [ProfesiController::class, 'destroy'])->name('profesi.destroy');

    // Profil dan pengaturan akun Administrator.
    Route::get('/profil', [A3ProfilController::class, 'show'])->name('profil');
    Route::put('/profil', [A3ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [A3ProfilController::class, 'updatePassword'])->name('profil.password');
});

// ==========================================
// PORTAL ORANG TUA
// ==========================================

// Halaman status verifikasi untuk orang tua
Route::prefix('portal-orang-tua')
    ->name('ortu.')
    ->middleware([
        'auth',
        'account.active',
        'password.changed',
        EnsureOrangTua::class,
    ])
    ->group(function () {
        Route::get('/status-verifikasi', function () {
            $relations = DB::table('orang_tua')
                ->join(
                    'siswa',
                    'orang_tua.id_siswa',
                    '=',
                    'siswa.id_siswa'
                )
                ->where('orang_tua.id_user', auth()->user()->id_user)
                ->select(
                    'siswa.nama as nama_siswa',
                    'siswa.nis',
                    'orang_tua.nama',
                    'orang_tua.hubungan',
                    'orang_tua.status_verifikasi'
                )
                ->orderBy('siswa.nama')
                ->get();

            return view('portal-orang-tua.auth.status', compact('relations'));
        })->name('status');
    });

// Halaman utama portal orang tua
Route::prefix('portal-orang-tua')
    ->name('portal.')
    ->middleware([
        'auth',
        'account.active',
        'password.changed',
        EnsureOrangTua::class,
        EnsureOrangTuaVerified::class,
    ])
    ->group(function () {
        Route::get('/', [PortalDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/profil-siswa', [ProfilSiswaController::class, 'index'])
            ->name('profil');

        Route::get('/rekap-presensi', [RekapPresensiController::class, 'index'])
            ->name('presensi');

        Route::get('/akademik-nilai', [AkademikNilaiController::class, 'index'])
            ->name('akademik');

        Route::get('/rekap-presensi/unduh', [RekapPresensiController::class, 'unduh'])
            ->name('presensi.unduh');

        Route::get('/akademik-nilai/unduh', [AkademikNilaiController::class, 'unduh'])
            ->name('akademik.unduh');

        Route::get('/minat-bakat-karir', [MinatBakatController::class, 'index'])
            ->name('minat-bakat');
    });

    Route::middleware('auth')->prefix('pengaturan')->name('pengaturan.')
        ->controller(PengaturanController::class)->group(function () {
            Route::get('profil', 'profil')->name('profil');
            Route::put('profil', 'updateProfil')->name('profil.update');
            Route::post('profil/foto', 'updateFoto')->middleware('throttle:10,1')->name('profil.foto');
            Route::delete('profil/foto', 'hapusFoto')->name('profil.foto.hapus');

            Route::get('keamanan', 'keamanan')->name('keamanan');
            Route::put('keamanan/password', 'updatePassword')->middleware('throttle:6,1')->name('password');
            Route::delete('keamanan/sesi', 'keluarSemua')->name('sesi.semua');
            Route::delete('keamanan/sesi/{kunci}', 'keluarSesi')->name('sesi.keluar');
        });


<?php

use App\Http\Controllers\A3_BK\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\A3_BK\Admin\DimensiController;
use App\Http\Controllers\A3_BK\Admin\MapelPilihanController;
// use App\Http\Controllers\A3_BK\Admin\PeriodeTesController;
use App\Http\Controllers\A3_BK\Admin\ProfesiController;
use App\Http\Controllers\A3_BK\Admin\ProgramStudiController;
use App\Http\Controllers\A3_BK\Admin\SoalController;
use App\Http\Controllers\A3_BK\Admin\ValidasiController;
use App\Http\Controllers\A3_BK\ProfilController as A3ProfilController;
use App\Http\Controllers\A3_BK\GuruBkController;
use App\Http\Controllers\A3_BK\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\A3_BK\Siswa\HasilController;
use App\Http\Controllers\A3_BK\Siswa\PengajuanController;
use App\Http\Controllers\A3_BK\Siswa\RiwayatController;
use App\Http\Controllers\A3_BK\Siswa\TesController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InputNilaiController;
use App\Http\Controllers\VerifikasiNilaiController;
use App\Http\Controllers\RekapNilaiController;
use App\Http\Controllers\PeriodePenguncianController;
use App\Http\Controllers\PelengkapRaporController;
use App\Http\Controllers\CetakRaporController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\QrSiswaController;

// ==========================================
// PEMBAGIAN MODUL PROYEK NAVA
// ==========================================
// A1 - PRESENSI
// A2 - AKADEMIK
// A3 - BK (BIMBINGAN KONSELING)
// A4 - PORTAL ORANG TUA
// ==========================================

Route::get('/', function () {
    return redirect()->route('login');
});

Route::view('/test-sidebar', 'test-sidebar');

// ==========================================
// A1 - PRESENSI
// ==========================================

// FE - Halaman Login & Register
Route::view('/login', 'auth.login')->name('login');

Route::post('/login', [AuthController::class, 'loginWeb'])
    ->name('login.submit');

Route::view('/lupa-password', 'auth.lupa-password')
    ->name('password.request');

Route::view('/reset-password/{token}', 'auth.reset-password')
    ->name('password.reset');

Route::post('/logout', [AuthController::class, 'logoutWeb'])
    ->middleware('auth')
    ->name('logout');

Route::view('/register', 'auth.register')->name('register');

Route::view('/ganti-password', 'auth.ganti-password')
    ->middleware('auth')
    ->name('password.change');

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
    ])->middleware('role:ADMIN')->name('admin.riwayat');
    
    Route::view('/admin', 'presensi.admin.index')
        ->name('admin');


    // ROLE BUDAYA POSITIF
    Route::view('/budaya-positif', 'presensi.guru.index', [
        'pageTitle' => 'Dashboard',
        'rolePresensi' => 'budaya-positif',
        'namaProfil' => 'Budaya Positif',
        'labelProfil' => 'Budaya Positif',
        'detailProfil' => 'SMAN 1 Malang',
    ])->middleware('role:BUDAYA_POSITIF')->name('budaya-positif');

    Route::view('/budaya-positif/admin-presensi', 'presensi.admin.index')
        ->middleware('role:BUDAYA_POSITIF,ADMIN')
        ->name('budaya-positif.admin-presensi');

});

// ==========================================
// A2 - AKADEMIK
// ==========================================

// Input Nilai
Route::get('/input-nilai', [InputNilaiController::class, 'index'])
    ->name('input-nilai.index');

// Verifikasi Nilai
Route::prefix('verifikasi-nilai')
    ->name('verifikasi-nilai.')
    ->group(function () {
        Route::get('/', [VerifikasiNilaiController::class, 'index'])->name('index');
        Route::get('/{mapel}', [VerifikasiNilaiController::class, 'show'])->name('show');
        Route::post('/{mapel}/revisi', [VerifikasiNilaiController::class, 'requestRevision'])->name('revisi');
        Route::post('/{mapel}/setujui', [VerifikasiNilaiController::class, 'approve'])->name('setujui');
    });

// Rekap Nilai
Route::get('/rekap-nilai', [RekapNilaiController::class, 'index'])
    ->name('rekap-nilai.index');

// Periode dan Penguncian
Route::get('/periode-penguncian', [PeriodePenguncianController::class, 'index'])
    ->name('periode-penguncian.index');

// Pelengkap Rapor
Route::prefix('pelengkap-rapor')
    ->name('pelengkap-rapor.')
    ->group(function () {
        Route::get('/', [PelengkapRaporController::class, 'index'])->name('index');
        Route::post('/simpan', [PelengkapRaporController::class, 'simpan'])->name('simpan');
        Route::post('/siswa/{siswa}/catatan', [PelengkapRaporController::class, 'simpanCatatan'])->name('catatan');
    });

// Cetak dan Ekspor Rapor
Route::prefix('cetak-rapor')
    ->name('cetak-rapor.')
    ->group(function () {
        Route::get('/', [CetakRaporController::class, 'index'])->name('index');
        Route::post('/kelas/unduh', [CetakRaporController::class, 'unduhKelas'])->name('kelas');
        Route::post('/siswa/{siswa}/unduh', [CetakRaporController::class, 'unduhSiswa'])->name('siswa');
        Route::get('/riwayat/{riwayat}/unduh', [CetakRaporController::class, 'unduhUlang'])->name('ulang');
    });

// Placeholder Akademik
Route::get('/rekap-nilai/export/{scope}', function ($scope) {
    return 'Export ' . $scope . ' belum dibuat';
})->name('rekap-nilai.export');

Route::get('/rekap-nilai/rombel/{rombel}', function ($rombel) {
    return 'Detail rombel ' . $rombel . ' belum dibuat';
})->name('rekap-nilai.show');

Route::get('/kelola-tp', function () {
    return 'Halaman Kelola TP belum dibuat';
})->name('tp.index');

// ==========================================
// A3 - BK (BIMBINGAN DAN KONSELING)
// Route BK dipertahankan sesuai implementasi kelompok A3.
// ==========================================

// ==========================================
// A4 - PORTAL ORANG TUA
// Route Portal Orang Tua dipertahankan sesuai implementasi kelompok A4.
// ==========================================

// ==========================================
// 1. AUTENTIKASI
// ==========================================
Route::get('/', [LoginController::class, 'showLoginForm']);
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ==========================================
// 2. AREA SISWA (role: SISWA)
// ==========================================
Route::middleware(['auth', 'role:SISWA'])->prefix('siswa')->name('siswa.')->group(function () {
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

// ==========================================
// 3. AREA GURU BK
// ==========================================
Route::middleware(['auth', 'role:GURU'])->prefix('bk')->name('bk.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [GuruBkController::class, 'dashboard'])->name('dashboard');

    // Rekap Tes RIASEC
    Route::get('/rekap-tes', [GuruBkController::class, 'rekapTes'])->name('rekap-tes');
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

// ==========================================
// 4. AREA ADMINISTRATOR (role: ADMIN)
// ==========================================
Route::middleware(['auth', 'role:ADMIN'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Dimensi RIASEC
    Route::get('/dimensi', [DimensiController::class, 'index'])->name('dimensi');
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

    // Periode Tes (Ditiadakan sesuai ATURAN_A3 - tidak ada periode tes serentak)
    // Route::get('/periode', ...);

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
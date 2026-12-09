<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use App\Support\Foto;

class PengaturanController extends Controller
{
    // Sesuaikan dengan nama kolom di tabel user kamu.
    private const KOLOM_EMAIL = 'email';
    private const KOLOM_WA = 'no_hp';
    private const KOLOM_FOTO = 'foto';
    private const DIR_FOTO = 'foto-profil';

    private function punyaKolom(Request $request, string $kolom): bool
    {
        return Schema::hasColumn($request->user()->getTable(), $kolom);
    }

public function profil(Request $request)
{
    $user = $request->user();

    $dataOrangTua = collect();
    $dataSiswa = null;
    $dataGuru = null;
    $kelasWali = collect();

    // Data anak untuk akun Orang Tua.
    if ($user->hasRole('ORANG_TUA')) {
        $dataOrangTua = $user->dataOrangTua()
            ->with([
                'siswa.riwayatKelasAktif.kelas',
                'siswa.riwayatKelasAktif.semester',
            ])
            ->get();
    }

    // Data siswa dan kelas aktif.
    if ($user->hasRole('SISWA')) {
        $dataSiswa = $user->siswa()
            ->with([
                'riwayatKelasAktif.kelas',
                'riwayatKelasAktif.semester',
            ])
            ->first();
    }

if ($user->hasRole('GURU', 'WALI_KELAS')) {
    $dataGuru = $user->guru()
        ->with([
            'waliKelas' => function ($query) {
                $query->whereHas('semester', function ($semester) {
                    $semester->where('aktif', true);
                })->with(['kelas', 'semester']);
            },
        ])
        ->first();

    $kelasWali = $dataGuru
        ? $dataGuru->waliKelas
        : collect();
}

    return view('pengaturan.profil', [
        'user'         => $user,
        'username'     => $user->username ?? '-',
        'roleAktif'    => $user->role,
        'daftarRole'   => $user->kodeRoles(),

        'adaEmail'     => $this->punyaKolom($request, self::KOLOM_EMAIL),
        'adaWa'        => $this->punyaKolom($request, self::KOLOM_WA),
        'adaFoto'      => $this->punyaKolom($request, self::KOLOM_FOTO),

        'email'        => $user->getAttribute(self::KOLOM_EMAIL),
        'wa'           => $user->getAttribute(self::KOLOM_WA),

        'dataOrangTua' => $dataOrangTua,
        'dataSiswa'    => $dataSiswa,
        'dataGuru'     => $dataGuru,
        'kelasWali'    => $kelasWali,
    ]);
}

    public function updateProfil(Request $request)
    {
        $user = $request->user();
        $rules = [];

        if ($this->punyaKolom($request, self::KOLOM_EMAIL)) {
            $rules['email'] = ['nullable', 'email', 'max:255',
                Rule::unique($user->getTable(), self::KOLOM_EMAIL)->ignore($user->getKey(), $user->getKeyName())];
        }
        if ($this->punyaKolom($request, self::KOLOM_WA)) {
            $rules['no_wa'] = ['nullable', 'regex:/^\+?[0-9\s\-]{9,20}$/'];
        }

        $data = $request->validate($rules);

        if (array_key_exists('email', $data)) {
            $user->setAttribute(self::KOLOM_EMAIL, $data['email']);
        }
        if (array_key_exists('no_wa', $data)) {
            $user->setAttribute(self::KOLOM_WA, $data['no_wa']);
        }
        $user->save();

        return back()->with('status', 'Profil berhasil diperbarui.');
    }

    public function updateFoto(Request $request)
{
    abort_unless($this->punyaKolom($request, self::KOLOM_FOTO), 404);

    $request->validate([
        'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'], // 5 MB
    ], [
        'foto.required' => 'Pilih foto terlebih dahulu.',
        'foto.image'    => 'File harus berupa gambar.',
        'foto.mimes'    => 'Format harus JPG, PNG, atau WEBP.',
        'foto.max'      => 'Ukuran foto maksimal 5 MB.',
        'foto.uploaded' => 'Foto gagal diunggah. Maksimal 5 MB.',
    ]);

    $user = $request->user();
    $lama = $user->getAttribute(self::KOLOM_FOTO);

    $baru = $request->file('foto')->store(self::DIR_FOTO, Foto::disk());

    $user->setAttribute(self::KOLOM_FOTO, $baru);
    $user->save();

    $this->hapusFileFoto($lama);

    return redirect()->route('pengaturan.profil')
        ->with('status', 'Foto profil berhasil diperbarui.');
}

public function hapusFoto(Request $request)
{
    abort_unless($this->punyaKolom($request, self::KOLOM_FOTO), 404);

    $user = $request->user();
    $lama = $user->getAttribute(self::KOLOM_FOTO);

    $user->setAttribute(self::KOLOM_FOTO, null);
    $user->save();

    $this->hapusFileFoto($lama);

    return redirect()->route('pengaturan.profil')
        ->with('status', 'Foto profil dihapus.');
}

// Hanya hapus file yang memang dibuat fitur ini, supaya foto bawaan/seed atau URL luar tidak ikut terhapus.
private function hapusFileFoto(?string $path): void
{
    if ($path && Str::startsWith($path, self::DIR_FOTO.'/')) {
        Storage::disk(Foto::disk())->delete($path);
    }
}

// Ambil data siswa dari relasi `siswa` di model user (kalau ada). Sesuaikan dengan modelmu.
private function dataSiswa($user)
{
    if (! method_exists($user, 'siswa')) {
        return null;
    }

    return $user->siswa;
}
    public function keamanan(Request $request)
    {
        return view('pengaturan.keamanan', ['sesi' => $this->daftarSesi($request)]);
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $data = $request->validateWithBag('password', [
            'current_password' => ['required', function ($attr, $value, $fail) use ($user) {
                if (! Hash::check($value, $user->getAuthPassword())) {
                    $fail('Kata sandi saat ini salah.');
                }
            }],
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(8)],
        ]);

        $kolom = method_exists($user, 'getAuthPasswordName') ? $user->getAuthPasswordName() : 'password';
        $user->forceFill([$kolom => Hash::make($data['password'])]);

        if (array_key_exists('must_change_password', $user->getAttributes())) {
            $user->forceFill(['must_change_password' => false]);
        }
        $user->setRememberToken(Str::random(60));
        $user->save();

        $request->session()->regenerate();
        $this->querySesiLain($request)?->delete();

        return back()->with('status', 'Kata sandi berhasil diubah.');
    }

    public function keluarSemua(Request $request)
    {
        $query = $this->querySesiLain($request);
        abort_if($query === null, 404);

        $query->delete();
        $this->putusIngatSaya($request);

        return back()->with('status', 'Semua perangkat lain sudah dikeluarkan.');
    }

    public function keluarSesi(Request $request, string $kunci)
    {
        $query = $this->querySesiLain($request);
        abort_if($query === null, 404);

        $target = (clone $query)->pluck('id')
            ->first(fn ($id) => hash_equals(hash('sha256', $id), $kunci));
        abort_if($target === null, 404);

        $query->where('id', $target)->delete();
        $this->putusIngatSaya($request);

        return back()->with('status', 'Perangkat sudah dikeluarkan.');
    }

    private function putusIngatSaya(Request $request): void
    {
        $user = $request->user();
        $user->setRememberToken(Str::random(60));
        $user->save();
    }

    // null = session driver bukan database, jadi sesi lain tidak bisa dikelola.
    private function querySesiLain(Request $request)
    {
        if (config('session.driver') !== 'database') {
            return null;
        }

        return DB::connection(config('session.connection'))
            ->table(config('session.table', 'sessions'))
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->where('id', '!=', $request->session()->getId());
    }

    private function daftarSesi(Request $request): array
    {
        $ini = [
            'kunci' => null,
            'perangkat' => $this->namaPerangkat($request->userAgent()),
            'ip' => $request->ip(),
            'waktu' => 'Sesi ini',
        ];

        $lain = $this->querySesiLain($request)?->orderByDesc('last_activity')->get() ?? collect();

        return collect([$ini])->concat($lain->map(fn ($s) => [
            'kunci' => hash('sha256', $s->id),
            'perangkat' => $this->namaPerangkat($s->user_agent),
            'ip' => $s->ip_address,
            'waktu' => 'Aktif '.Carbon::createFromTimestamp($s->last_activity)->locale('id')->diffForHumans(),
        ]))->all();
    }

    private function namaPerangkat(?string $ua): string
    {
        $ua = $ua ?? '';
        $os = match (true) {
            str_contains($ua, 'iPhone') => 'iPhone',
            str_contains($ua, 'iPad') => 'iPad',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'Mac OS') => 'Mac',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'Perangkat lain',
        };
        $browser = match (true) {
            str_contains($ua, 'Edg') => 'Edge',
            str_contains($ua, 'Firefox') => 'Firefox',
            str_contains($ua, 'Chrome') => 'Chrome',
            str_contains($ua, 'Safari') => 'Safari',
            default => 'Browser',
        };

        return "$os • $browser";
    }
}
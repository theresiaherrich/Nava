<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use Illuminate\Support\Carbon;

/**
 * Dasar halaman web Administrator A2 (Operator + Admin Kurikulum).
 * Halaman membaca data langsung dari database (hanya baca); aksi tetap lewat API yang sudah ada (/api/...).
 */
abstract class AdminPageController extends Controller
{
    protected function semester(): Semester
    {
        return Semester::aktif()->loadMissing('tahunAjaran');
    }

    /** @return array<string, mixed> resources/data/a2_dummy.php */
    protected function dummy(): array
    {
        return require resource_path('data/a2_dummy.php');
    }

    protected function sapaan(): string
    {
        $jam = (int) now('Asia/Jakarta')->format('G');
        $waktu = match (true) {
            $jam < 11 => 'Selamat pagi', $jam < 15 => 'Selamat siang', $jam < 18 => 'Selamat sore', default => 'Selamat malam'
        };
        $user = auth()->user();

        return $waktu.', '.($this->dummy()['sapaan'][$user->username] ?? strtok($user->nama, ' '));
    }

    protected function hariIni(): string
    {
        return now('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y');
    }

    /** "12 Okt 2026, 09.14" (WIB). */
    public static function waktu(?Carbon $t, bool $jam = true): string
    {
        if (! $t) {
            return '—';
        }
        $t = $t->copy()->setTimezone('Asia/Jakarta')->locale('id');

        return $t->translatedFormat('j M Y').($jam ? ', '.$t->format('H.i') : '');
    }

    /** Angka gaya Indonesia: 2.010 / 82,7. */
    public static function angka(float|int|null $n, int $desimal = 0): string
    {
        return $n === null ? '—' : number_format($n, $desimal, ',', '.');
    }
}

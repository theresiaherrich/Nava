<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class WaPenerima
{
    private const URUTAN = ['Ibu', 'Ayah', 'Wali'];

    public static function normalisasiNomor(?string $nomor): ?string
    {
        if ($nomor === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $nomor);

        if ($digits === '' || $digits === null) {
            return null;
        }

        if (str_starts_with($digits, '62')) {
            $n = $digits;
        } elseif (str_starts_with($digits, '0')) {
            $n = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $n = '62' . $digits;
        } else {
            return null;
        }

        return preg_match('/^628\d{8,11}$/', $n) ? $n : null;
    }

    public static function pilih(iterable $rows): ?array
    {
        $layak = [];

        foreach ($rows as $row) {
            $row = (object) $row;

            if (($row->status_verifikasi ?? null) !== 'verified') {
                continue;
            }

            $nomor = self::normalisasiNomor($row->no_telepon ?? null);

            if ($nomor === null) {
                continue;
            }

            $layak[$row->hubungan] = [
                'hubungan' => $row->hubungan,
                'nama' => $row->nama ?? '',
                'nomor' => $nomor,
            ];
        }

        foreach (self::URUTAN as $hubungan) {
            if (isset($layak[$hubungan])) {
                return $layak[$hubungan];
            }
        }

        return null;
    }

    public static function untukSiswa(int $idSiswa): ?array
    {
        $rows = DB::table('orang_tua as ot')
            ->join('user as u', 'u.id_user', '=', 'ot.id_user')
            ->where('ot.id_siswa', $idSiswa)
            ->where('ot.status_verifikasi', 'verified')
            ->where('u.role', 'ORANG_TUA')
            ->whereNotNull('ot.no_telepon')
            ->get([
                'ot.hubungan',
                'ot.nama',
                'ot.no_telepon',
                'ot.status_verifikasi',
            ]);

        return self::pilih($rows);
    }

    public static function samarkan(string $nomor): string
    {
        return substr($nomor, 0, 5) . '****' . substr($nomor, -4);
    }
}

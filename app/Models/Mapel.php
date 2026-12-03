<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Mata pelajaran. Satu tabel `mapel` dipakai bersama:
 * - A2 (Akademik): kode, nama, kelompok, urutan rapor, agama, KKTP, templat deskripsi;
 * - A3 (BK): dimensi RIASEC, rumpun, mapel pilihan, kode RIASEC, status validasi
 *   (kolom BK ditambahkan oleh migrasi 2026_11_26_100065_tambah_kolom_bk_ke_mapel).
 */
class Mapel extends Model
{
    protected $table = 'mapel';

    protected $primaryKey = 'id_mapel';

    protected $fillable = [
        // A2
        'kode', 'nama', 'kelompok', 'urutan_rapor', 'id_agama', 'kktp_default',
        'deskripsi_kuat', 'deskripsi_penguatan', 'aktif', 'is_konseling',
        // A3 (BK)
        'id_dimensi', 'rumpun', 'deskripsi',
        'is_pilihan',       // 1 = mapel pilihan (dipakai untuk rekomendasi kelas X)
        'kode_riasec',      // 3-huruf Holland, misal 'RIS'
        'status_validasi',  // 'draft' | 'diajukan' | 'tervalidasi' | 'ditolak'
        'catatan_validasi', 'divalidasi_oleh', 'waktu_validasi',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean', 'kktp_default' => 'float', 'urutan_rapor' => 'integer',
            'is_pilihan' => 'boolean', 'waktu_validasi' => 'datetime',
        ];
    }

    public function agama(): BelongsTo
    {
        return $this->belongsTo(Agama::class, 'id_agama', 'id_agama');
    }

    public function isAgama(): bool
    {
        return $this->id_agama !== null;
    }

    // ─── A3 (BK) ────────────────────────────────────────────────────────────

    public function rekomendasiSepuluh()
    {
        return $this->hasMany(RekomendasiSepuluh::class, 'id_mapel', 'id_mapel');
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'divalidasi_oleh', 'id_user');
    }

    /** Hanya mapel pilihan (is_pilihan = 1). */
    public function scopePilihan($query)
    {
        return $query->where('is_pilihan', 1);
    }

    /** Hanya mapel aktif. */
    public function scopeAktif($query)
    {
        return $query->where('aktif', 1);
    }

    /** Hanya mapel yang sudah tervalidasi. */
    public function scopeTervalidasi($query)
    {
        return $query->where('status_validasi', 'tervalidasi');
    }
}

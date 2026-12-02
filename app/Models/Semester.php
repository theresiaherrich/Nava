<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Semester extends Model
{
    protected $table = 'semester';

    protected $primaryKey = 'id_semester';

    protected $fillable = ['id_tahun_ajaran', 'nama', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public static function aktif(): ?self
    {
        return static::where('aktif', true)->first();
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'id_tahun_ajaran', 'id_tahun_ajaran');
    }

    public function periode(): HasMany
    {
        return $this->hasMany(PeriodeNilai::class, 'id_semester', 'id_semester')->urutJenis();
    }

    /** Dipakai modul A1 (Presensi). */
    public function riwayatKelas(): HasMany
    {
        return $this->hasMany(RiwayatKelas::class, 'id_semester', 'id_semester');
    }

    // ─── Tambahan modul A3 (BK) ─────────────────────────────────────────────

    public function getNamaSemesterAttribute()
    {
        return $this->nama;
    }
}

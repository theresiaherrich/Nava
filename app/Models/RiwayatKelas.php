<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RiwayatKelas extends Model
{
    protected $table = 'riwayat_kelas';

    protected $primaryKey = 'id_riwayat_kelas';

    public $timestamps = false;

    protected $fillable = [
        'id_siswa',
        'id_kelas',
        'id_semester',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class, 'id_semester', 'id_semester');
    }

    public function sesiTes(): HasMany
    {
        return $this->hasMany(SesiTes::class, 'id_riwayat_kelas', 'id_riwayat_kelas');
    }

    public function sesiTesTerakhir(): HasOne
    {
        return $this->hasOne(SesiTes::class, 'id_riwayat_kelas', 'id_riwayat_kelas')
            ->where('status', 'selesai')
            ->latestOfMany('waktu_mulai');
    }
}
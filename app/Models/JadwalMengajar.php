<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalMengajar extends Model
{
    protected $table = 'jadwal_mengajar';

    protected $primaryKey = 'id_jadwal';

    protected $fillable = ['id_rombel', 'hari', 'jam_mulai', 'jam_selesai', 'ruang'];

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class, 'id_rombel', 'id_rombel');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('hasil_rekomendasi_kelas_10');
        Schema::dropIfExists('hasil_rekomendasi_kelas_12');
    }

    public function down(): void
    {
        // Tabel legacy hasil_rekomendasi_kelas_10 & hasil_rekomendasi_kelas_12 telah digantikan oleh
        // rekomendasi_sepuluh & rekomendasi_dua_belas.
    }
};

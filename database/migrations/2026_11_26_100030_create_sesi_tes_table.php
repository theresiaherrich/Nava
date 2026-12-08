<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// BUTUH tabel `riwayat_kelas` dari tabel inti (milik There).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi_tes', function (Blueprint $t) {
            $t->increments('id_sesi_tes');
            $t->unsignedInteger('id_riwayat_kelas');
            $t->decimal('skor_r', 5, 2);
            $t->decimal('skor_i', 5, 2);
            $t->decimal('skor_a', 5, 2);
            $t->decimal('skor_s', 5, 2);
            $t->decimal('skor_e', 5, 2);
            $t->decimal('skor_c', 5, 2);
            $t->char('kode_holland', 3);
            $t->dateTime('waktu_selesai')->useCurrent();

            $t->foreign('id_riwayat_kelas', 'fk_sesi_riwayat')
                ->references('id_riwayat_kelas')->on('riwayat_kelas');
            $t->unique('id_riwayat_kelas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_tes');
    }
};

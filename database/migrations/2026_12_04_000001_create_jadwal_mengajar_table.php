<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Jadwal pelajaran per rombel. Diisi Kurikulum; dilihat guru pengampu (termasuk Guru BK). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_mengajar', function (Blueprint $table) {
            $table->increments('id_jadwal');
            $table->unsignedInteger('id_rombel');
            $table->enum('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('ruang', 50)->nullable();
            $table->timestamps();

            $table->foreign('id_rombel')->references('id_rombel')->on('rombel')->cascadeOnDelete();
            $table->index(['id_rombel', 'hari']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_mengajar');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('periode_tes');
    }

    public function down(): void
    {
        if (! Schema::hasTable('periode_tes')) {
            Schema::create('periode_tes', function (Blueprint $t) {
                $t->increments('id_periode_tes');
                $t->unsignedInteger('id_semester');
                $t->string('nama', 120);
                $t->enum('tingkat', ['X', 'XI', 'XII']);
                $t->date('tanggal_mulai');
                $t->date('tanggal_selesai');
                $t->enum('status', ['terjadwal', 'aktif', 'selesai'])->default('terjadwal');

                $t->foreign('id_semester', 'fk_pt_semester')->references('id_semester')->on('semester');
                $t->unique(['id_semester', 'tingkat'], 'uq_periode_tes');
            });
        }
    }
};

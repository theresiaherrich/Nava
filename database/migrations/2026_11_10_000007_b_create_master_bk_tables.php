<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('mapel')) {
            Schema::create('mapel', function (Blueprint $table) {
                $table->increments('id_mapel');
                $table->unsignedInteger('id_dimensi')->nullable();
                $table->string('kode', 30)->nullable()->unique();
                $table->string('nama', 120);
                $table->string('rumpun', 80)->nullable();
                $table->text('deskripsi')->nullable();
                $table->boolean('is_pilihan')->default(true);
                $table->string('kode_riasec', 10)->nullable();
                $table->boolean('aktif')->default(true);
                $table->string('status_validasi', 30)->default('tervalidasi');
                $table->text('catatan_validasi')->nullable();
                $table->unsignedInteger('divalidasi_oleh')->nullable();
                $table->timestamp('waktu_validasi')->nullable();
            });
        }

        if (! Schema::hasTable('program_studi')) {
            Schema::create('program_studi', function (Blueprint $table) {
                $table->increments('id_prodi');
                $table->unsignedInteger('id_dimensi')->nullable();
                $table->string('nama', 150);
                $table->string('rumpun', 80)->nullable();
                $table->text('tentang')->nullable();
                $table->text('deskripsi')->nullable();
                $table->string('kode_riasec', 10)->nullable();
                $table->boolean('aktif')->default(true);
                $table->string('status_validasi', 30)->default('tervalidasi');
                $table->text('catatan_validasi')->nullable();
                $table->unsignedInteger('divalidasi_oleh')->nullable();
                $table->timestamp('waktu_validasi')->nullable();
            });
        }

        if (! Schema::hasTable('profesi')) {
            Schema::create('profesi', function (Blueprint $table) {
                $table->increments('id_profesi');
                $table->string('nama', 150);
                $table->text('deskripsi')->nullable();
                $table->boolean('aktif')->default(true);
            });
        }

        if (! Schema::hasTable('prodi_profesi')) {
            Schema::create('prodi_profesi', function (Blueprint $table) {
                $table->unsignedInteger('id_prodi');
                $table->unsignedInteger('id_profesi');
                $table->primary(['id_prodi', 'id_profesi']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('prodi_profesi');
        Schema::dropIfExists('profesi');
        Schema::dropIfExists('program_studi');
        Schema::dropIfExists('mapel');
    }
};

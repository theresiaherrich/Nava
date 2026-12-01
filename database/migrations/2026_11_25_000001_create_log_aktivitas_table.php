<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('log_aktivitas')) {
            Schema::create('log_aktivitas', function (Blueprint $table) {
                $table->id('id_log');
                $table->unsignedBigInteger('id_user')->nullable()->index();
                $table->string('aksi', 100)->index();
                $table->string('nama_entitas', 100)->index();
                $table->unsignedBigInteger('entitas_id')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};

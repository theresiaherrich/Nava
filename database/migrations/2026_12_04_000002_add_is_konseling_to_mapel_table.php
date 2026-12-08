<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Penanda mapel konseling (diajar Guru BK). Guru pengampu mapel ini hanya boleh melihat jadwal,
 * tidak boleh mengisi TP, nilai, atau paket.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mapel', function (Blueprint $table) {
            $table->boolean('is_konseling')->default(false)->after('aktif');
        });
    }

    public function down(): void
    {
        Schema::table('mapel', function (Blueprint $table) {
            $table->dropColumn('is_konseling');
        });
    }
};

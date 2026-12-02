<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('soal_riasec') && ! Schema::hasColumn('soal_riasec', 'aktif')) {
            Schema::table('soal_riasec', function (Blueprint $table) {
                $table->boolean('aktif')->default(true)->after('urutan');
            });
        }

        if (Schema::hasTable('sesi_tes')) {
            // Ubah kolom skor_r..c & kode_holland agar nullable saat sesi tes baru dimulai ('berlangsung').
            // Sintaks MODIFY khusus MySQL; dilewati di SQLite (database pengujian otomatis).
            if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `sesi_tes`
                MODIFY `skor_r` DECIMAL(5,2) NULL DEFAULT 0,
                MODIFY `skor_i` DECIMAL(5,2) NULL DEFAULT 0,
                MODIFY `skor_a` DECIMAL(5,2) NULL DEFAULT 0,
                MODIFY `skor_s` DECIMAL(5,2) NULL DEFAULT 0,
                MODIFY `skor_e` DECIMAL(5,2) NULL DEFAULT 0,
                MODIFY `skor_c` DECIMAL(5,2) NULL DEFAULT 0,
                MODIFY `kode_holland` CHAR(3) NULL,
                MODIFY `waktu_selesai` DATETIME NULL
            ");
            }

            Schema::table('sesi_tes', function (Blueprint $table) {
                if (! Schema::hasColumn('sesi_tes', 'tingkat')) {
                    $table->enum('tingkat', ['X', 'XI', 'XII'])->nullable()->after('id_riwayat_kelas');
                }
                if (! Schema::hasColumn('sesi_tes', 'waktu_mulai')) {
                    $table->dateTime('waktu_mulai')->nullable()->after('kode_holland');
                }
                if (! Schema::hasColumn('sesi_tes', 'status')) {
                    $table->enum('status', ['berlangsung', 'selesai'])->default('berlangsung')->after('waktu_selesai');
                }
                if (! Schema::hasColumn('sesi_tes', 'diverifikasi_oleh')) {
                    $table->unsignedInteger('diverifikasi_oleh')->nullable()->after('status');
                }
                if (! Schema::hasColumn('sesi_tes', 'waktu_verifikasi')) {
                    $table->dateTime('waktu_verifikasi')->nullable()->after('diverifikasi_oleh');
                }
            });
        }
    }

    public function down(): void
    {
        //
    }
};

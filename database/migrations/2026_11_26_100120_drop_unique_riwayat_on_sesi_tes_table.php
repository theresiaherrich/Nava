<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SHOW INDEX / ALTER TABLE ... INDEX khusus MySQL; dilewati di SQLite (database pengujian otomatis).
        if (! Schema::hasTable('sesi_tes') || DB::getDriverName() !== 'mysql') {
            return;
        }

        $indexes = collect(DB::select('SHOW INDEX FROM sesi_tes'))->pluck('Key_name')->unique();

        if (! $indexes->contains('sesi_tes_id_riwayat_kelas_index')) {
            DB::statement('ALTER TABLE `sesi_tes` ADD INDEX `sesi_tes_id_riwayat_kelas_index` (`id_riwayat_kelas`)');
        }

        if ($indexes->contains('sesi_tes_id_riwayat_kelas_unique')) {
            DB::statement('ALTER TABLE `sesi_tes` DROP INDEX `sesi_tes_id_riwayat_kelas_unique`');
        }
    }

    public function down(): void
    {
        // Tidak mengembalikan unique constraint karena siswa boleh tes berulang kali.
    }
};

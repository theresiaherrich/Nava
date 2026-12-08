<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel `mapel` dipakai bersama modul A2 (Akademik) dan A3 (BK).
 * Tabel dibuat oleh 2026_11_16_000002_create_penilaian_tables (A2), sehingga
 * 2026_11_26_100060_create_master_bk_tables melewatkan pembuatannya. Migrasi ini menambahkan
 * kolom yang dipakai modul BK tanpa mengubah kolom A2.
 */
return new class extends Migration
{
    private const KOLOM = ['id_dimensi', 'rumpun', 'deskripsi', 'is_pilihan', 'kode_riasec', 'status_validasi', 'catatan_validasi', 'divalidasi_oleh', 'waktu_validasi'];

    public function up(): void
    {
        Schema::table('mapel', function (Blueprint $table) {
            $ada = fn (string $kolom) => Schema::hasColumn('mapel', $kolom);
            if (! $ada('id_dimensi')) {
                $table->unsignedInteger('id_dimensi')->nullable()->after('id_mapel');
            }
            if (! $ada('rumpun')) {
                $table->string('rumpun', 80)->nullable();
            }
            if (! $ada('deskripsi')) {
                $table->text('deskripsi')->nullable();
            }
            if (! $ada('is_pilihan')) {
                // A2 memakai mapel wajib & pilihan; BK hanya menampilkan mapel pilihan untuk rekomendasi.
                $table->boolean('is_pilihan')->default(false);
            }
            if (! $ada('kode_riasec')) {
                $table->string('kode_riasec', 10)->nullable();
            }
            if (! $ada('status_validasi')) {
                $table->string('status_validasi', 30)->default('tervalidasi');
            }
            if (! $ada('catatan_validasi')) {
                $table->text('catatan_validasi')->nullable();
            }
            if (! $ada('divalidasi_oleh')) {
                $table->unsignedInteger('divalidasi_oleh')->nullable();
            }
            if (! $ada('waktu_validasi')) {
                $table->timestamp('waktu_validasi')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('mapel', function (Blueprint $table) {
            $table->dropColumn(array_values(array_filter(self::KOLOM, fn ($k) => Schema::hasColumn('mapel', $k))));
        });
    }
};

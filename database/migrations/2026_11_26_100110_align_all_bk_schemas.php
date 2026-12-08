
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buat pengajuan_bk hanya jika tabel belum tersedia.
        // Tidak menghapus tabel atau data yang sudah ada.
        if (! Schema::hasTable('pengajuan_bk')) {
            Schema::create('pengajuan_bk', function (Blueprint $table) {
                $table->increments('id_pengajuan');
                $table->unsignedInteger('id_siswa');
                $table->unsignedInteger('id_semester');
                $table->string('topik', 100);
                $table->text('deskripsi');
                $table->enum('status', [
                    'menunggu',
                    'diproses',
                    'dijadwalkan',
                    'selesai',
                    'ditolak'
                ])->default('menunggu');
                $table->unsignedInteger('id_guru')->nullable();
                $table->text('balasan')->nullable();
                $table->date('tanggal_bimbingan')->nullable();
                $table->time('jam_bimbingan')->nullable();
                $table->timestamps();

                $table->foreign('id_siswa')
                    ->references('id_siswa')
                    ->on('siswa')
                    ->onDelete('cascade');

                $table->foreign('id_semester')
                    ->references('id_semester')
                    ->on('semester')
                    ->onDelete('cascade');

                $table->foreign('id_guru')
                    ->references('id_guru')
                    ->on('guru')
                    ->nullOnDelete();
            });
        }

        // 2. Buat tabel penugasan_bk jika belum tersedia.
        if (! Schema::hasTable('penugasan_bk')) {
            Schema::create('penugasan_bk', function (Blueprint $table) {
                $table->increments('id_penugasan_bk');
                $table->unsignedInteger('id_guru');
                $table->unsignedInteger('id_semester');
                $table->enum('tingkat', ['X', 'XI', 'XII']);
                $table->string('jadwal_layanan', 150)->nullable();

                $table->foreign('id_guru')
                    ->references('id_guru')
                    ->on('guru')
                    ->onDelete('cascade');

                $table->foreign('id_semester')
                    ->references('id_semester')
                    ->on('semester')
                    ->onDelete('cascade');
            });
        }

        // 3. Buat tabel rekomendasi_sepuluh jika belum tersedia.
        if (! Schema::hasTable('rekomendasi_sepuluh')) {
            Schema::create('rekomendasi_sepuluh', function (Blueprint $table) {
                $table->unsignedInteger('id_sesi_tes');
                $table->unsignedInteger('id_mapel');
                $table->unsignedTinyInteger('peringkat')->default(1);
                $table->decimal('skor', 6, 2)->default(0);
                $table->text('alasan')->nullable();

                $table->primary(['id_sesi_tes', 'id_mapel']);

                $table->foreign('id_sesi_tes')
                    ->references('id_sesi_tes')
                    ->on('sesi_tes')
                    ->onDelete('cascade');

                $table->foreign('id_mapel')
                    ->references('id_mapel')
                    ->on('mapel')
                    ->onDelete('cascade');
            });
        }

        // 4. Buat tabel rekomendasi_dua_belas jika belum tersedia.
        if (! Schema::hasTable('rekomendasi_dua_belas')) {
            Schema::create('rekomendasi_dua_belas', function (Blueprint $table) {
                $table->unsignedInteger('id_sesi_tes');
                $table->unsignedInteger('id_prodi');
                $table->unsignedTinyInteger('peringkat')->default(1);
                $table->decimal('skor', 6, 2)->default(0);
                $table->text('alasan')->nullable();

                $table->primary(['id_sesi_tes', 'id_prodi']);

                $table->foreign('id_sesi_tes')
                    ->references('id_sesi_tes')
                    ->on('sesi_tes')
                    ->onDelete('cascade');

                $table->foreign('id_prodi')
                    ->references('id_prodi')
                    ->on('program_studi')
                    ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rekomendasi_dua_belas');
        Schema::dropIfExists('rekomendasi_sepuluh');
        Schema::dropIfExists('penugasan_bk');
        Schema::dropIfExists('pengajuan_bk');
    }
};

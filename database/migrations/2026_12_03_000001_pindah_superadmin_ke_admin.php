<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Peran SUPERADMIN dihapus. Fungsinya dipindah ke ADMIN (Operator).
 * Akun yang punya SUPERADMIN diberi ADMIN, lalu peran dan barisnya dihapus.
 */
return new class extends Migration
{
    public function up(): void
    {
        $idSuper = DB::table('roles')->where('kode', 'SUPERADMIN')->value('id_role');
        if (! $idSuper) {
            return;
        }

        $idAdmin = DB::table('roles')->where('kode', 'ADMIN')->value('id_role')
            ?? DB::table('roles')->insertGetId(['kode' => 'ADMIN', 'nama' => 'Operator']);

        DB::transaction(function () use ($idSuper, $idAdmin) {
            $userIds = DB::table('role_user')->where('id_role', $idSuper)->pluck('id_user');

            foreach ($userIds as $idUser) {
                DB::table('role_user')->insertOrIgnore([
                    'id_user' => $idUser,
                    'id_role' => $idAdmin,
                    'created_at' => now(),
                ]);
            }

            DB::table('role_user')->where('id_role', $idSuper)->delete();
            DB::table('roles')->where('id_role', $idSuper)->delete();

            // Kolom user.role versi A1 untuk akun tersebut ikut menjadi ADMIN.
            DB::table('user')->whereIn('id_user', $userIds)->update(['role' => 'ADMIN']);
        });
    }

    public function down(): void
    {
        // Tidak dapat dikembalikan secara otomatis: tidak ada cara membedakan Operator asli dari hasil migrasi.
    }
};

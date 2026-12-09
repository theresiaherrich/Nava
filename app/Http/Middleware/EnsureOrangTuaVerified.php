<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureOrangTuaVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->guest(route('login'));
        }

        if (!$user->hasRole('ORANG_TUA')) {
            abort(403, 'Halaman ini hanya dapat diakses oleh orang tua.');
        }

        // Ambil seluruh relasi siswa milik orang tua,
        // tanpa memeriksa status verifikasi.
        $relations = DB::table('orang_tua')
            ->where('id_user', $user->id_user)
            ->orderBy('id_siswa')
            ->get();

        // Jika memiliki relasi siswa, tentukan siswa aktif.
        if ($relations->isNotEmpty()) {
            $activeStudentId = $request->session()
                ->get('portal_siswa_id');

            $authorized = $relations->firstWhere(
                'id_siswa',
                $activeStudentId
            );

            if (!$authorized) {
                $request->session()->put(
                    'portal_siswa_id',
                    $relations->first()->id_siswa
                );
            }
        }

        return $next($request);
    }
}

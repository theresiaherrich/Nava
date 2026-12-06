<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOrangTua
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

        return $next($request);
    }
}
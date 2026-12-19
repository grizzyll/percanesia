<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pembatas panel admin.
 * - Belum login  -> diarahkan ke halaman masuk (dan kembali ke halaman tujuan setelah login).
 * - Login tapi bukan admin -> halaman 403.
 */
class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'))
                ->with('info', 'Silakan masuk dengan akun admin untuk membuka panel admin.');
        }

        if ($user->role !== 'admin') {
            abort(403, 'Halaman ini khusus admin Percanesia.');
        }

        return $next($request);
    }
}

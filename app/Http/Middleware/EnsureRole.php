<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pembatas hak akses berbasis role.
 * Pemakaian di route:  ->middleware('role:admin')  atau  ->middleware('role:admin,operator')
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        // Akun yang dinonaktifkan admin langsung dikeluarkan, walau sesi masih hidup.
        if ($user->status !== 'aktif') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['login' => 'Akun Anda tidak aktif. Hubungi Administrator.']);
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Role '.strtoupper((string) $user->role).' tidak memiliki hak akses ke halaman atau aksi ini.');
        }

        return $next($request);
    }
}

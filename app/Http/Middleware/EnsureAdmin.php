<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Memastikan pengguna yang mengakses adalah admin aktif.
 * Dipakai untuk semua route panel admin.
 */
class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->role !== 'admin') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akses tidak diizinkan.'], 403);
            }
            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Akses hanya untuk administrator.']);
        }

        if ($user->status === 'suspended') {
            Auth::guard('web')->logout();
            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akun admin Anda telah ditangguhkan.'], 403);
            }

            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Akun Anda telah ditangguhkan.']);
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // Mengambil ID admin dari session
        $adminId = $request->session()->get('admin_id');

        // Memeriksa apakah session admin tersedia
        if (!$adminId) {
            return redirect('/admin/login');
        }

        // Memastikan akun admin masih terdaftar di database
        $adminExists = DB::table('admins')
            ->where('id', $adminId)
            ->exists();

        // Jika akun tidak ditemukan, hapus seluruh session
        if (!$adminExists) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/admin/login')
                ->with('error', 'Sesi administrator tidak valid. Silakan login kembali.');
        }

        return $next($request);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (session()->has('admin_id')) {
            return redirect('/admin/dashboard');
        }

        return view('admin.login');
    }

    // Memproses login admin
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string',
        ]);

        // Membuat identitas pembatasan berdasarkan username dan IP
        $key = Str::lower($request->input('username')) . '|' . $request->ip();

        // Maksimal 5 percobaan login dalam 60 detik
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->with(
                'error',
                "Terlalu banyak percobaan login. Silakan coba kembali dalam {$seconds} detik."
            );
        }

        // Mencari akun administrator
        $admin = DB::table('admins')
            ->where('username', $request->username)
            ->first();

        // Memeriksa username dan password
        if (!$admin || !Hash::check($request->password, $admin->password)) {
            RateLimiter::hit($key, 60);

            return back()->with('error', 'Username atau password salah.');
        }

        // Menghapus hitungan percobaan login setelah berhasil
        RateLimiter::clear($key);

        // Memperbarui session ID untuk mencegah session fixation
        $request->session()->regenerate();

        // Menyimpan identitas administrator
        $request->session()->put([
            'admin_id' => $admin->id,
            'admin_username' => $admin->username,
        ]);

        return redirect('/admin/dashboard');
    }

    // Dashboard Admin
    public function dashboard()
    {
        // Statistik Berita
        $jumlahBerita = DB::table('beritas')->count();

        $beritaPublikasi = DB::table('beritas')
            ->where('status', 'publikasi')
            ->count();

        $beritaDraft = DB::table('beritas')
            ->where('status', 'draft')
            ->count();

        // Statistik Informasi Publik
        $jumlahInformasi = DB::table('informasi_publiks')->count();

        $informasiPublikasi = DB::table('informasi_publiks')
            ->where('status', 'publikasi')
            ->count();

        $informasiDraft = DB::table('informasi_publiks')
            ->where('status', 'draft')
            ->count();

        // Statistik OPD
        $jumlahOpd = DB::table('opds')->count();

        $opdAktif = DB::table('opds')
            ->where('status', 'aktif')
            ->count();

        $opdNonaktif = DB::table('opds')
            ->where('status', 'nonaktif')
            ->count();

        return view('admin.dashboard', compact(
            'jumlahBerita',
            'beritaPublikasi',
            'beritaDraft',
            'jumlahInformasi',
            'informasiPublikasi',
            'informasiDraft',
            'jumlahOpd',
            'opdAktif',
            'opdNonaktif'
        ));
    }

    // Logout admin
    public function logout(Request $request)
    {
        // Menghapus seluruh data session
        $request->session()->invalidate();

        // Membuat ulang token CSRF
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }
}
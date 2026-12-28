<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaturanWebsite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengaturanWebsiteController extends Controller
{
    // Menampilkan halaman pengaturan
    public function index()
    {
        $pengaturan = PengaturanWebsite::first();

        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    // Menyimpan atau memperbarui pengaturan
    public function update(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_website' => 'nullable|string|max:255',
            'nama_instansi' => 'nullable|string|max:255',

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'deskripsi' => 'nullable|string|max:10000',
            'alamat' => 'nullable|string|max:1000',
            'telepon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',

            'facebook' => 'nullable|url:http,https|max:255',
            'instagram' => 'nullable|url:http,https|max:255',
            'youtube' => 'nullable|url:http,https|max:255',
        ]);

        // Mengambil pengaturan yang sudah tersedia
        $pengaturan = PengaturanWebsite::first();

        if (!$pengaturan) {
            $pengaturan = new PengaturanWebsite();
        }

        $logoLama = $pengaturan->logo;
        $logoBaru = null;

        // Upload logo baru jika tersedia
        if ($request->hasFile('logo')) {
            $logoBaru = $request->file('logo')
                ->store('pengaturan', 'public');

            if (!$logoBaru) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah logo website.');
            }

            $validated['logo'] = $logoBaru;
        }

        try {
            // Menyimpan pengaturan menggunakan transaksi database
            DB::transaction(function () use ($pengaturan, $validated) {
                $pengaturan->fill($validated);
                $pengaturan->save();
            });
        } catch (\Throwable $e) {
            // Menghapus logo baru jika penyimpanan gagal
            if ($logoBaru) {
                Storage::disk('public')->delete($logoBaru);
            }

            throw $e;
        }

        // Menghapus logo lama setelah penyimpanan berhasil
        if (
            $logoBaru &&
            $logoLama &&
            $logoLama !== $logoBaru
        ) {
            Storage::disk('public')->delete($logoLama);
        }

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
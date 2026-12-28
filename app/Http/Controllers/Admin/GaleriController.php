<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GaleriController extends Controller
{
    // Menampilkan daftar galeri
    public function index()
    {
        $galeris = Galeri::latest()->get();

        return view('admin.galeri.index', compact('galeris'));
    }

    // Menampilkan formulir tambah galeri
    public function create()
    {
        return view('admin.galeri.create');
    }

    // Menyimpan galeri baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:10000',
            'gambar' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'tanggal_kegiatan' => 'nullable|date',
            'status' => 'required|in:draft,publikasi',
        ]);

        // Membuat slug otomatis
        $validated['slug'] = Str::slug($validated['judul'])
            . '-' . Str::lower(Str::random(5));

        // Upload gambar
        $gambarPath = $request->file('gambar')
            ->store('galeri', 'public');

        if (!$gambarPath) {
            return back()
                ->withInput()
                ->with('error', 'Gagal mengunggah gambar galeri.');
        }

        $validated['gambar'] = $gambarPath;

        try {
            Galeri::create($validated);
        } catch (\Throwable $e) {
            // Menghapus gambar jika penyimpanan data gagal
            Storage::disk('public')->delete($gambarPath);

            throw $e;
        }

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    // Menampilkan formulir edit galeri
    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    // Memperbarui galeri
    public function update(Request $request, Galeri $galeri)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:10000',
            'gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'tanggal_kegiatan' => 'nullable|date',
            'status' => 'required|in:draft,publikasi',
        ]);

        // Mempertahankan slug lama agar URL tidak berubah
        $validated['slug'] = $galeri->slug;

        $gambarLama = $galeri->gambar;
        $gambarBaru = null;

        // Upload gambar baru jika tersedia
        if ($request->hasFile('gambar')) {
            $gambarBaru = $request->file('gambar')
                ->store('galeri', 'public');

            if (!$gambarBaru) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah gambar baru.');
            }

            $validated['gambar'] = $gambarBaru;
        }

        try {
            // Memperbarui data galeri
            $galeri->update($validated);
        } catch (\Throwable $e) {
            // Menghapus gambar baru jika pembaruan gagal
            if ($gambarBaru) {
                Storage::disk('public')->delete($gambarBaru);
            }

            throw $e;
        }

        // Menghapus gambar lama setelah pembaruan berhasil
        if (
            $gambarBaru &&
            $gambarLama &&
            $gambarLama !== $gambarBaru
        ) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    // Menghapus galeri
    public function destroy(Galeri $galeri)
    {
        $gambarLama = $galeri->gambar;

        // Menghapus data galeri terlebih dahulu
        $galeri->delete();

        // Menghapus gambar setelah data berhasil dihapus
        if ($gambarLama) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
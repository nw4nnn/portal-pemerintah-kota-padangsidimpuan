<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    // Menampilkan daftar berita
    public function index()
    {
        $beritas = Berita::latest()->paginate(10);

        return view('admin.berita.index', compact('beritas'));
    }

    // Menampilkan form tambah berita
    public function create()
    {
        return view('admin.berita.create');
    }

    // Menyimpan berita baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan' => 'nullable|string|max:1000',
            'konten' => 'required|string|max:100000',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'status' => 'required|in:draft,publikasi',
            'tanggal_publikasi' => 'nullable|date',
        ]);

        // Membuat slug otomatis
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['judul'])
            . '-' . \Illuminate\Support\Str::lower(
                \Illuminate\Support\Str::random(6)
            );

        // Mengatur tanggal publikasi
        if (
            $validated['status'] === 'publikasi' &&
            empty($validated['tanggal_publikasi'])
        ) {
            $validated['tanggal_publikasi'] = now();
        }

        // Upload gambar
        $gambarPath = null;

        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')
                ->store('berita', 'public');

            $validated['gambar'] = $gambarPath;
        }

        try {
            Berita::create($validated);
        } catch (\Throwable $e) {
            // Menghapus gambar jika penyimpanan berita gagal
            if ($gambarPath) {
                Storage::disk('public')->delete($gambarPath);
            }

            throw $e;
        }

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    // Menampilkan form edit berita
    public function edit(Berita $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    // Memperbarui berita
    public function update(Request $request, Berita $berita)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan' => 'nullable|string|max:1000',
            'konten' => 'required|string|max:100000',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'status' => 'required|in:draft,publikasi',
            'tanggal_publikasi' => 'nullable|date',
        ]);

        // Mempertahankan slug lama agar URL berita tidak berubah
        $validated['slug'] = $berita->slug;

        // Mengatur tanggal publikasi
        if (
            $validated['status'] === 'publikasi' &&
            empty($validated['tanggal_publikasi'])
        ) {
            $validated['tanggal_publikasi'] =
                $berita->tanggal_publikasi ?? now();
        }

        $gambarLama = $berita->gambar;
        $gambarBaru = null;

        // Upload gambar baru jika tersedia
        if ($request->hasFile('gambar')) {
            $gambarBaru = $request->file('gambar')
                ->store('berita', 'public');

            $validated['gambar'] = $gambarBaru;
        }

        try {
            // Memperbarui data berita
            $berita->update($validated);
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

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    // Menghapus berita
    public function destroy(Berita $berita)
    {
        $gambarLama = $berita->gambar;

        // Menghapus data berita terlebih dahulu
        $berita->delete();

        // Menghapus gambar setelah data berhasil dihapus
        if ($gambarLama) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}
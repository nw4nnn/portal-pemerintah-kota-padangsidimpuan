<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InformasiPublik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InformasiPublikController extends Controller
{
    // Menampilkan daftar informasi publik
    public function index()
    {
        $informasis = InformasiPublik::latest()->paginate(10);

        return view('admin.informasi.index', compact('informasis'));
    }

    // Menampilkan form tambah informasi publik
    public function create()
    {
        return view('admin.informasi.create');
    }

    // Menyimpan informasi publik baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:10000',
            'dokumen' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:10240',
            ],
            'status' => 'required|in:draft,publikasi',
            'tanggal_publikasi' => 'nullable|date',
        ]);

        // Membuat slug otomatis
        $validated['slug'] = Str::slug($validated['judul'])
            . '-' . Str::lower(Str::random(6));

        // Mengatur tanggal publikasi
        if (
            $validated['status'] === 'publikasi' &&
            empty($validated['tanggal_publikasi'])
        ) {
            $validated['tanggal_publikasi'] = now();
        }

        // Upload dokumen
        $dokumenPath = null;

        if ($request->hasFile('dokumen')) {
            $dokumenPath = $request->file('dokumen')
                ->store('informasi-publik', 'public');

            $validated['dokumen'] = $dokumenPath;
        }

        try {
            InformasiPublik::create($validated);
        } catch (\Throwable $e) {
            // Menghapus dokumen jika penyimpanan data gagal
            if ($dokumenPath) {
                Storage::disk('public')->delete($dokumenPath);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.informasi.index')
            ->with('success', 'Informasi publik berhasil ditambahkan.');
    }

    // Menampilkan form edit informasi publik
    public function edit(InformasiPublik $informasi)
    {
        return view('admin.informasi.edit', compact('informasi'));
    }

    // Memperbarui informasi publik
    public function update(Request $request, InformasiPublik $informasi)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:10000',
            'dokumen' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:10240',
            ],
            'status' => 'required|in:draft,publikasi',
            'tanggal_publikasi' => 'nullable|date',
        ]);

        // Mempertahankan slug lama agar URL tidak berubah
        $validated['slug'] = $informasi->slug;

        // Mengatur tanggal publikasi
        if (
            $validated['status'] === 'publikasi' &&
            empty($validated['tanggal_publikasi'])
        ) {
            $validated['tanggal_publikasi'] =
                $informasi->tanggal_publikasi ?? now();
        }

        $dokumenLama = $informasi->dokumen;
        $dokumenBaru = null;

        // Upload dokumen baru jika tersedia
        if ($request->hasFile('dokumen')) {
            $dokumenBaru = $request->file('dokumen')
                ->store('informasi-publik', 'public');

            $validated['dokumen'] = $dokumenBaru;
        }

        try {
            // Memperbarui data informasi publik
            $informasi->update($validated);
        } catch (\Throwable $e) {
            // Menghapus dokumen baru jika pembaruan gagal
            if ($dokumenBaru) {
                Storage::disk('public')->delete($dokumenBaru);
            }

            throw $e;
        }

        // Menghapus dokumen lama setelah pembaruan berhasil
        if (
            $dokumenBaru &&
            $dokumenLama &&
            $dokumenLama !== $dokumenBaru
        ) {
            Storage::disk('public')->delete($dokumenLama);
        }

        return redirect()
            ->route('admin.informasi.index')
            ->with('success', 'Informasi publik berhasil diperbarui.');
    }

    // Menghapus informasi publik
    public function destroy(InformasiPublik $informasi)
    {
        $dokumenLama = $informasi->dokumen;

        // Menghapus data terlebih dahulu
        $informasi->delete();

        // Menghapus dokumen setelah data berhasil dihapus
        if ($dokumenLama) {
            Storage::disk('public')->delete($dokumenLama);
        }

        return redirect()
            ->route('admin.informasi.index')
            ->with('success', 'Informasi publik berhasil dihapus.');
    }
}
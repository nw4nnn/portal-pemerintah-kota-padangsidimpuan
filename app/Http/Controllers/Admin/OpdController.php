<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OpdController extends Controller
{
    // Menampilkan daftar OPD
    public function index()
    {
        $opds = Opd::latest()->paginate(10);

        return view('admin.opd.index', compact('opds'));
    }

    // Menampilkan formulir tambah OPD
    public function create()
    {
        return view('admin.opd.create');
    }

    // Menyimpan OPD baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_opd' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:10000',
            'ikon' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'website' => 'nullable|url:http,https|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        // Membuat slug otomatis
        $validated['slug'] = Str::slug($validated['nama_opd'])
            . '-' . Str::lower(Str::random(6));

        // Upload ikon
        $ikonPath = null;

        if ($request->hasFile('ikon')) {
            $ikonPath = $request->file('ikon')
                ->store('opd', 'public');

            $validated['ikon'] = $ikonPath;
        }

        try {
            Opd::create($validated);
        } catch (\Throwable $e) {
            // Menghapus ikon jika penyimpanan data gagal
            if ($ikonPath) {
                Storage::disk('public')->delete($ikonPath);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.opd.index')
            ->with('success', 'Data OPD berhasil ditambahkan.');
    }

    // Menampilkan formulir edit OPD
    public function edit(Opd $opd)
    {
        return view('admin.opd.edit', compact('opd'));
    }

    // Memperbarui data OPD
    public function update(Request $request, Opd $opd)
    {
        $validated = $request->validate([
            'nama_opd' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:10000',
            'ikon' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'website' => 'nullable|url:http,https|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        // Mempertahankan slug lama
        $validated['slug'] = $opd->slug;

        $ikonLama = $opd->ikon;
        $ikonBaru = null;

        // Upload ikon baru jika tersedia
        if ($request->hasFile('ikon')) {
            $ikonBaru = $request->file('ikon')
                ->store('opd', 'public');

            $validated['ikon'] = $ikonBaru;
        }

        try {
            // Memperbarui data OPD
            $opd->update($validated);
        } catch (\Throwable $e) {
            // Menghapus ikon baru jika pembaruan gagal
            if ($ikonBaru) {
                Storage::disk('public')->delete($ikonBaru);
            }

            throw $e;
        }

        // Menghapus ikon lama setelah pembaruan berhasil
        if (
            $ikonBaru &&
            $ikonLama &&
            $ikonLama !== $ikonBaru
        ) {
            Storage::disk('public')->delete($ikonLama);
        }

        return redirect()
            ->route('admin.opd.index')
            ->with('success', 'Data OPD berhasil diperbarui.');
    }

    // Menghapus data OPD
    public function destroy(Opd $opd)
    {
        $ikonLama = $opd->ikon;

        // Menghapus data OPD terlebih dahulu
        $opd->delete();

        // Menghapus ikon setelah data berhasil dihapus
        if ($ikonLama) {
            Storage::disk('public')->delete($ikonLama);
        }

        return redirect()
            ->route('admin.opd.index')
            ->with('success', 'Data OPD berhasil dihapus.');
    }
}
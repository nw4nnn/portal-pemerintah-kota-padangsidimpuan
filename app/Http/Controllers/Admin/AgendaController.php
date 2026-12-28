<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;

class AgendaController extends Controller
{
    // Menampilkan daftar agenda
    public function index()
    {
        $agendas = Agenda::latest()->get();

        return view('admin.agenda.index', compact('agendas'));
    }

    // Menampilkan formulir tambah agenda
    public function create()
    {
        return view('admin.agenda.create');
    }

    // Menyimpan agenda baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:10000',
            'tanggal_mulai' => 'required|date',
            'waktu_mulai' => 'nullable|date_format:H:i',
            'waktu_selesai' => 'nullable|date_format:H:i',
            'lokasi' => 'required|string|max:255',
            'gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'status' => 'required|in:draft,publikasi',
        ]);

        // Validasi waktu selesai
        if (
            !empty($validated['waktu_mulai']) &&
            !empty($validated['waktu_selesai']) &&
            $validated['waktu_selesai'] <= $validated['waktu_mulai']
        ) {
            return back()
                ->withErrors([
                    'waktu_selesai' => 'Waktu selesai harus setelah waktu mulai.',
                ])
                ->withInput();
        }

        // Membuat slug otomatis
        $validated['slug'] = Str::slug($validated['judul'])
            . '-' . Str::lower(Str::random(5));

        // Upload gambar
        $gambarPath = null;

        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')
                ->store('agenda', 'public');

            if (!$gambarPath) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah gambar agenda.');
            }

            $validated['gambar'] = $gambarPath;
        }

        try {
            Agenda::create($validated);
        } catch (\Throwable $e) {
            // Menghapus gambar jika penyimpanan data gagal
            if ($gambarPath) {
                Storage::disk('public')->delete($gambarPath);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil ditambahkan.');
    }

    // Menampilkan formulir edit agenda
    public function edit(Agenda $agenda)
    {
        return view('admin.agenda.edit', compact('agenda'));
    }

    // Memperbarui agenda
    public function update(Request $request, Agenda $agenda)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:10000',
            'tanggal_mulai' => 'required|date',
            'waktu_mulai' => 'nullable|date_format:H:i',
            'waktu_selesai' => 'nullable|date_format:H:i',
            'lokasi' => 'required|string|max:255',
            'gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'status' => 'required|in:draft,publikasi',
        ]);

        // Validasi waktu selesai
        if (
            !empty($validated['waktu_mulai']) &&
            !empty($validated['waktu_selesai']) &&
            $validated['waktu_selesai'] <= $validated['waktu_mulai']
        ) {
            return back()
                ->withErrors([
                    'waktu_selesai' => 'Waktu selesai harus setelah waktu mulai.',
                ])
                ->withInput();
        }

        // Mempertahankan slug lama
        $validated['slug'] = $agenda->slug;

        $gambarLama = $agenda->gambar;
        $gambarBaru = null;

        // Upload gambar baru jika tersedia
        if ($request->hasFile('gambar')) {
            $gambarBaru = $request->file('gambar')
                ->store('agenda', 'public');

            if (!$gambarBaru) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah gambar baru.');
            }

            $validated['gambar'] = $gambarBaru;
        }

        try {
            // Memperbarui data agenda
            $agenda->update($validated);
        } catch (\Throwable $e) {
            // Menghapus gambar baru jika pembaruan gagal
            if ($gambarBaru) {
                Storage::disk('public')->delete($gambarBaru);
            }

            throw $e;
        }

        // Menghapus gambar lama setelah update berhasil
        if (
            $gambarBaru &&
            $gambarLama &&
            $gambarLama !== $gambarBaru
        ) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect()
            ->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    // Menghapus agenda
    public function destroy(Agenda $agenda)
    {
        $gambarLama = $agenda->gambar;

        // Menghapus data agenda terlebih dahulu
        $agenda->delete();

        // Menghapus gambar setelah data berhasil dihapus
        if ($gambarLama) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect()
            ->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }
}
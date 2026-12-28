<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\InformasiPublik;
use App\Models\Opd;
use App\Models\Galeri;

class HomeController extends Controller
{
    public function index()
    {
        // Berita yang dipublikasikan
        $beritas = Berita::where('status', 'publikasi')
            ->orderByDesc('tanggal_publikasi')
            ->take(4)
            ->get();

        // Informasi publik yang dipublikasikan
        $informasis = InformasiPublik::where('status', 'publikasi')
            ->orderByDesc('tanggal_publikasi')
            ->take(4)
            ->get();

        // OPD yang aktif
        $opds = Opd::where('status', 'aktif')
            ->latest()
            ->get();

        // Empat foto terbaru untuk beranda
        $galeris = Galeri::where('status', 'publikasi')
            ->latest()
            ->take(4)
            ->get();

        // Jumlah seluruh foto yang dipublikasikan
        $jumlahGaleri = Galeri::where('status', 'publikasi')
            ->count();

        return view('home.index', compact(
            'beritas',
            'informasis',
            'opds',
            'galeris',
            'jumlahGaleri'
        ));
    }

    // Halaman seluruh galeri
    public function showGaleri()
    {
        $galeris = Galeri::where('status', 'publikasi')
            ->latest()
            ->paginate(12);

        return view('home.galeri', compact('galeris'));
    }

    // Detail berita
    public function showBerita($slug)
    {
        $berita = Berita::where('slug', $slug)
            ->where('status', 'publikasi')
            ->firstOrFail();

        return view('home.berita-detail', compact('berita'));
    }
}
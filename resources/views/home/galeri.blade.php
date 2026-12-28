@extends('layouts.app')

@section('title', 'Galeri Foto - Pemerintah Kota Padangsidimpuan')

@section('content')

<section class="gallery-page">
    <div class="container">

        <!-- Judul Halaman -->
        <div class="section-title">
            <span>DOKUMENTASI KEGIATAN</span>
            <h2>Galeri Foto</h2>
            <p>
                Dokumentasi kegiatan dan aktivitas Pemerintah Kota Padangsidimpuan.
            </p>
        </div>

        <!-- Daftar Galeri -->
        @if($galeris->isNotEmpty())

            <div class="gallery-grid">

                @foreach($galeris as $galeri)

                    <div class="gallery-card">

                        <a
                            href="{{ asset('storage/' . $galeri->gambar) }}"
                            class="gallery-image lightbox-trigger"
                            data-title="{{ $galeri->judul }}"
                            data-date="{{ $galeri->tanggal_kegiatan ? $galeri->tanggal_kegiatan->format('d-m-Y') : '-' }}"
                            aria-label="Lihat foto {{ $galeri->judul }}"
                        >
                            <img
                                src="{{ asset('storage/' . $galeri->gambar) }}"
                                alt="{{ $galeri->judul }}"
                                loading="lazy"
                            >

                            <div class="gallery-overlay">
                                <i class="bi bi-zoom-in"></i>
                            </div>
                        </a>

                        <div class="gallery-content">

                            <span class="gallery-date">
                                <i class="bi bi-calendar3"></i>
                                {{ $galeri->tanggal_kegiatan
                                    ? $galeri->tanggal_kegiatan->format('d-m-Y')
                                    : '-' }}
                            </span>

                            <h3>{{ $galeri->judul }}</h3>

                            @if($galeri->deskripsi)
                                <p>{{ $galeri->deskripsi }}</p>
                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

            <!-- Pagination -->
            <div class="gallery-pagination">
                {{ $galeris->links() }}
            </div>

        @else

            <div class="gallery-empty">
                <i class="bi bi-images"></i>
                <h3>Belum Ada Dokumentasi</h3>
                <p>
                    Dokumentasi kegiatan Pemerintah Kota Padangsidimpuan
                    akan ditampilkan di sini.
                </p>
            </div>

        @endif

    </div>
</section>

<!-- LIGHTBOX -->
<div class="gallery-lightbox" id="galleryLightbox" aria-hidden="true">

    <button
        type="button"
        class="lightbox-close"
        id="lightboxClose"
        aria-label="Tutup foto"
    >
        <i class="bi bi-x-lg"></i>
    </button>

    <button
        type="button"
        class="lightbox-nav lightbox-prev"
        id="lightboxPrev"
        aria-label="Foto sebelumnya"
    >
        <i class="bi bi-chevron-left"></i>
    </button>

    <div class="lightbox-content">

        <img src="" alt="" id="lightboxImage">

        <div class="lightbox-caption">
            <h3 id="lightboxTitle"></h3>
            <span id="lightboxDate"></span>
            <span id="lightboxCounter"></span>
        </div>

    </div>

    <button
        type="button"
        class="lightbox-nav lightbox-next"
        id="lightboxNext"
        aria-label="Foto berikutnya"
    >
        <i class="bi bi-chevron-right"></i>
    </button>

</div>

@endsection
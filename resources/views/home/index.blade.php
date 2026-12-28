@extends('layouts.app')

@section('title', 'Portal Pemerintah Kota Padangsidimpuan')

@section('content')

<!-- HERO -->
<section class="hero">

    <div class="container">

        <div class="hero-content">

        <span class="hero-badge">
            Portal Resmi Pemerintah Kota
        </span>

        <h1>
            Pemerintah Kota <br>
            Padangsidimpuan
        </h1>

        <p>
            Mewujudkan pelayanan publik yang profesional, transparan,
            inovatif, dan berorientasi kepada masyarakat melalui
            transformasi digital.
        </p>

        <div class="hero-button">

            <a href="#opd">
                Jelajahi Layanan
            </a>
            
            <a href="#berita">
                Berita Terbaru
            </a>

        </div>

    </div>

    <div class="hero-image">

    <div class="leader-card">

        <img src="{{ asset('assets/images/walikota.png') }}" alt="Wali Kota">

        <div class="leader-info">
            <h3>Letnan Dalimunthe</h3>
            <span>Wali Kota Padangsidimpuan</span>
        </div>

    </div>

    <div class="leader-card">

        <img src="{{ asset('assets/images/wakilwalikota.png') }}" alt="Wakil Wali Kota">

        <div class="leader-info">
            <h3>Harry Pahlevi Harahap</h3>
            <span>Wakil Wali Kota Padangsidimpuan</span>
        </div>

    </div>

</div>

</section>

<!-- LAYANAN UNGGULAN -->
<section class="featured-service">

    <div class="container">

        <div class="featured-grid">

<!-- IKPD -->

<div class="featured-card">

    <div class="featured-icon">
        <i class="bi bi-bar-chart-line-fill"></i>
    </div>

        <div class="featured-content">

            <h3>IKPD</h3>

                <p>
                    Indeks Kinerja Pemerintah Daerah sebagai
                    indikator evaluasi pembangunan dan pelayanan publik.
                </p>

                    <a href="{{ route('ikpd') }}">
                        Lihat Selengkapnya →
                    </a>

        </div>

    </div>

<!-- CALL CENTER -->

            <div class="featured-card emergency">

                <div class="featured-icon">
                    <i class="bi bi-telephone-fill"></i>
                </div>

                <div class="featured-content">

                    <h3>112 Call Center</h3>

                    <p>
                        Layanan darurat 24 jam untuk masyarakat
                        Padangsidimpuan tanpa menggunakan kode area.
                    </p>

                    <a href="tel:112" aria-label="Hubungi layanan darurat 112">
                        <i class="bi bi-telephone-fill"></i>
                        Hubungi 112 →
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- SEARCH -->

<section class="search-section">

    <div class="container">

        <div class="search-box">

            <div class="search-header">

                <span>PENCARIAN</span>

                <h2>Pencarian Informasi</h2>

                <p>

                    Cari informasi mengenai Organisasi Perangkat Daerah, berita, layanan publik, dan 
                    informasi pemerintahan secara cepat.

                </p>

            </div>

            <form class="search-form">

                <div class="search-input">

                    <i class="bi bi-search"></i>

                    <input
                        type="search"
                        placeholder="Cari OPD, Berita, layanan publik..."
                    >

                </div>

                <select>

                    <option>Semua Kategori</option>

                    <option>OPD</option>

                    <option>Berita</option>

                    <option>Layanan</option>

                    <option>PPID</option>

                </select>

                <button type="submit">

                    Cari

                </button>

            </form>

        </div>

    </div>

</section>

<!-- PORTAL OPD -->

<section id="opd" class="opd-section">

    <div class="container">

        <div class="section-title">

            <span>ORGANISASI PERANGKAT DAERAH</span>

            <h2>Portal OPD</h2>

            <p>
                Pilih Organisasi Perangkat Daerah untuk memperoleh
                informasi dan layanan sesuai kebutuhan.
            </p>

        </div>

        <div class="opd-grid">

            @forelse ($opds as $opd)

                <div class="opd-card">

                    <div class="opd-icon">
                        @if ($opd->ikon)
                            <img
                                src="{{ asset('storage/' . $opd->ikon) }}"
                                alt="{{ $opd->nama_opd }}"
                                style="width:58px;height:58px;object-fit:contain;"
                            >
                        @else
                            <i class="bi bi-building"></i>
                        @endif
                    </div>

                    <h3>{{ $opd->nama_opd }}</h3>

                    <p>
                        {{ $opd->deskripsi ?: 'Informasi dan layanan resmi ' . $opd->nama_opd . '.' }}
                    </p>

                    @if ($opd->website)
                        <a
                            href="{{ $opd->website }}"
                            class="opd-link"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Kunjungi Portal
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    @else
                        <span class="opd-link">
                            Website belum tersedia
                        </span>
                    @endif

                </div>

            @empty

                <div class="opd-empty">
                    <i class="bi bi-building"></i>
                    <h3>Belum Ada Data OPD</h3>
                    <p>Data OPD akan ditampilkan setelah ditambahkan administrator.</p>
                </div>

            @endforelse

        </div>

</section>

<!-- BERITA -->

<section id="berita" class="news-section">

    <div class="container">

        <div class="section-title">

            <span>BERITA TERKINI</span>

            <h2>Berita & Informasi</h2>

            <p>

                Informasi terbaru mengenai kegiatan Pemerintah Kota Padangsidimpuan.

            </p>

        </div>

        <div class="news-grid">

    @php
        $beritaUtama = $beritas->first();
        $beritaPendukung = $beritas->skip(1);
    @endphp

    @if($beritaUtama)

        <!-- Berita Utama -->
        <article class="news-feature">

            <img
                src="{{ $beritaUtama->gambar ? asset('storage/' . $beritaUtama->gambar) : asset('assets/images/news1.jpg') }}"
                alt="{{ $beritaUtama->judul }}"
            >

            <div class="news-content">

                <span class="news-date">
                    <i class="bi bi-calendar3"></i>

                    {{ ($beritaUtama->tanggal_publikasi ?? $beritaUtama->created_at)->format('d-m-Y') }}
                </span>

                <h3>
                    {{ $beritaUtama->judul }}
                </h3>

                <p>
                    {{ $beritaUtama->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($beritaUtama->konten), 200) }}
                </p>

                <a href="{{ route('berita.detail', $beritaUtama->slug) }}">
                    Baca Selengkapnya →
                </a>

            </div>

        </article>

        <!-- Berita Pendukung -->
        <div class="news-list">

            @foreach($beritaPendukung as $berita)

                <article class="news-item">

                    <img
                        src="{{ $berita->gambar ? asset('storage/' . $berita->gambar) : asset('assets/images/news2.jpg') }}"
                        alt="{{ $berita->judul }}"
                    >

                    <div>

                        <span>
                            {{ ($berita->tanggal_publikasi ?? $berita->created_at)->format('d-m-Y') }}
                        </span>

                        <h4>
                            <a href="{{ route('berita.detail', $berita->slug) }}"
                                style="color: inherit; text-decoration: none;">
                                {{ $berita->judul }}
                        </a>
</h4>

                    </div>

                </article>

            @endforeach

        </div>

    @else

        <div style="text-align:center; padding:40px; grid-column:1/-1;">
            <i class="bi bi-newspaper" style="font-size:40px;"></i>

            <h3 style="margin-top:15px;">
                Belum Ada Berita
            </h3>

            <p>
                Berita terbaru Pemerintah Kota Padangsidimpuan
                akan ditampilkan di sini.
            </p>
        </div>

    @endif

        </div>

        </div>

    </div>

</section>

<!-- GALERI FOTO -->
<section id="galeri" class="gallery-section">

    <div class="container">

        <div class="section-title">
            <span>DOKUMENTASI KEGIATAN</span>
            <h2>Galeri Foto</h2>
            <p>
                Dokumentasi kegiatan dan aktivitas Pemerintah Kota Padangsidimpuan.
            </p>
        </div>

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
                                <p>
                                    {{ \Illuminate\Support\Str::limit($galeri->deskripsi, 100) }}
                                </p>
                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

            {{-- Tombol Lihat Selengkapnya --}}
            @if($jumlahGaleri > 4)
                <div class="gallery-more">
                    <a href="{{ route('galeri') }}" class="gallery-more-btn">
                        Lihat Selengkapnya
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            @endif

        @else

            <div class="gallery-empty">
                <i class="bi bi-images"></i>
                <h3>Belum Ada Dokumentasi</h3>
                <p>Dokumentasi kegiatan pemerintah akan ditampilkan di sini.</p>
            </div>

        @endif

    </div>

</section>

<!-- LIGHTBOX GALERI -->
<div class="gallery-lightbox" id="galleryLightbox" aria-hidden="true">

    <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Tutup foto">
        <i class="bi bi-x-lg"></i>
    </button>

    <button type="button" class="lightbox-nav lightbox-prev" id="lightboxPrev" aria-label="Foto sebelumnya">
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

    <button type="button" class="lightbox-nav lightbox-next" id="lightboxNext" aria-label="Foto berikutnya">
        <i class="bi bi-chevron-right"></i>
    </button>

</div>

<!-- PPID -->
<section id="ppid" class="ppid-section">

    <div class="container">

        <div class="section-title">

            <span>INFORMASI PUBLIK</span>

            <h2>PPID Kota Padangsidimpuan</h2>

            <p>
                Akses informasi publik Pemerintah Kota Padangsidimpuan
                secara mudah, transparan, dan terbuka.
            </p>

        </div>

        <div class="ppid-grid">

    @forelse ($informasis as $informasi)

        <article class="ppid-card">

            <div class="ppid-icon">
                @if ($informasi->kategori === 'Informasi Berkala')
                    <i class="bi bi-calendar-check"></i>
                @elseif ($informasi->kategori === 'Informasi Serta Merta')
                    <i class="bi bi-megaphone"></i>
                @elseif ($informasi->kategori === 'Informasi Setiap Saat')
                    <i class="bi bi-file-earmark-text"></i>
                @elseif ($informasi->kategori === 'Pengumuman')
                    <i class="bi bi-bell"></i>
                @else
                    <i class="bi bi-folder2-open"></i>
                @endif
            </div>

            <div class="ppid-content">

                <span class="ppid-category">
                    {{ $informasi->kategori }}
                </span>

                <h3>{{ $informasi->judul }}</h3>

                <p>
                    {{ $informasi->deskripsi ?: 'Informasi resmi Pemerintah Kota Padangsidimpuan.' }}
                </p>

                @if ($informasi->dokumen)
                    <a
                        href="{{ asset('storage/' . $informasi->dokumen) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="ppid-document-link"
                    >
                        Lihat Dokumen PDF
                        <i class="bi bi-download"></i>
                    </a>
                @else
                    <span class="ppid-document-unavailable">
                        Dokumen belum tersedia
                    </span>
                @endif

            </div>

            <i class="bi bi-arrow-right ppid-arrow"></i>

        </article>

    @empty

        <div class="ppid-empty">
            <i class="bi bi-info-circle"></i>
            <h3>Belum Ada Informasi Publik</h3>
            <p>
                Informasi publik yang diterbitkan oleh administrator
                akan ditampilkan pada bagian ini.
            </p>
        </div>

    @endforelse

</div>

    </div>

</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const lightbox = document.getElementById('galleryLightbox');
    const image = document.getElementById('lightboxImage');
    const title = document.getElementById('lightboxTitle');
    const date = document.getElementById('lightboxDate');
    const counter = document.getElementById('lightboxCounter');

    const closeButton = document.getElementById('lightboxClose');
    const prevButton = document.getElementById('lightboxPrev');
    const nextButton = document.getElementById('lightboxNext');

    const triggers = Array.from(
        document.querySelectorAll('.gallery-section .lightbox-trigger')
    );

    if (!lightbox || triggers.length === 0) return;

    let currentIndex = 0;
    let previousOverflow = '';

    function showImage(index) {
        currentIndex = (index + triggers.length) % triggers.length;

        const item = triggers[currentIndex];
        const thumbnail = item.querySelector('img');

        image.src = item.href;
        image.alt = thumbnail.alt;

        title.textContent = item.dataset.title || '';
        date.textContent = item.dataset.date || '';

        counter.textContent = (currentIndex + 1) + ' / ' + triggers.length;

        prevButton.hidden = triggers.length <= 1;
        nextButton.hidden = triggers.length <= 1;
    }

    function openLightbox(index) {
        previousOverflow = document.body.style.overflow;

        showImage(index);

        lightbox.classList.add('active');
        lightbox.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';
        closeButton.focus();
    }

    function closeLightbox() {
        lightbox.classList.remove('active');
        lightbox.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = previousOverflow;
        image.src = '';
    }

    triggers.forEach(function (trigger, index) {
        trigger.addEventListener('click', function (event) {
            event.preventDefault();
            openLightbox(index);
        });
    });

    closeButton.addEventListener('click', closeLightbox);

    prevButton.addEventListener('click', function () {
        showImage(currentIndex - 1);
    });

    nextButton.addEventListener('click', function () {
        showImage(currentIndex + 1);
    });

    lightbox.addEventListener('click', function (event) {
        if (event.target === lightbox) closeLightbox();
    });

    document.addEventListener('keydown', function (event) {
        if (!lightbox.classList.contains('active')) return;

        if (event.key === 'Escape') closeLightbox();
        if (event.key === 'ArrowRight') showImage(currentIndex + 1);
        if (event.key === 'ArrowLeft') showImage(currentIndex - 1);
    });

});
</script>
@endpush

@endsection
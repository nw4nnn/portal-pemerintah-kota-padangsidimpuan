@extends('layouts.app')

@section('title', 'IKPD - Pemerintah Kota Padangsidimpuan')

@section('content')

<section class="ikpd-page">
    <div class="container">

        <div class="ikpd-header">
            <span>INFORMASI PEMERINTAH DAERAH</span>
            <h1>Indeks Kinerja Pemerintah Daerah</h1>
            <p>
                Informasi mengenai evaluasi kinerja Pemerintah Kota
                Padangsidimpuan dalam penyelenggaraan pemerintahan,
                pembangunan, dan pelayanan publik.
            </p>
        </div>

        <div class="ikpd-content">

            <div class="ikpd-card">
                <div class="ikpd-icon">
                    <i class="bi bi-bar-chart-line-fill"></i>
                </div>

                <h2>Tentang IKPD</h2>

                <p>
                    Indeks Kinerja Pemerintah Daerah (IKPD) merupakan
                    informasi terkait pengukuran dan evaluasi kinerja
                    pemerintah daerah dalam menjalankan tugas dan
                    tanggung jawabnya.
                </p>
            </div>

            <div class="ikpd-card">
                <div class="ikpd-icon">
                    <i class="bi bi-clipboard-data-fill"></i>
                </div>

                <h2>Informasi Penilaian</h2>

                <p>
                    Informasi indikator, hasil penilaian, dan capaian
                    kinerja akan ditampilkan berdasarkan data serta
                    dokumen resmi Pemerintah Kota Padangsidimpuan.
                </p>
            </div>

            <div class="ikpd-card">
                <div class="ikpd-icon">
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                </div>

                <h2>Dokumen IKPD</h2>

                <p>
                    Dokumen resmi terkait IKPD akan tersedia untuk
                    masyarakat sebagai bentuk keterbukaan informasi
                    penyelenggaraan pemerintahan daerah.
                </p>

                <span class="ikpd-status">
                    Dokumen belum tersedia
                </span>
            </div>

        </div>

    </div>
</section>

@endsection
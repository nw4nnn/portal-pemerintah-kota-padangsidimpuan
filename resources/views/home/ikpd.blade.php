@extends('layouts.app')

@section('title', 'IKPD - Pemerintah Kota Padangsidimpuan')

@section('content')

<section class="ikpd-page">
    <div class="container">

        <div class="ikpd-header">
            <span>INFORMASI PEMERINTAH DAERAH</span>
            <h1>Informasi dan Dokumen IPKD</h1>
            <p>
                Halaman ini menyediakan akses informasi dan dokumen keuangan daerah Pemerintah
                Kota Padangsidimpuan sebagai bagian dari keterbukaan informasi kepada masyarakat.
            </p>
        </div>

        <div class="ikpd-content">

            <div class="ikpd-card">
                <div class="ikpd-icon">
                    <i class="bi bi-bar-chart-line-fill"></i>
                </div>

                <h2>Tentang IPKD</h2>

                <p>
                    Halaman IPKD menjadi salah satu sarana untuk mengakses informasi dan dokumen
                    keuangan daerah Pemerintah Kota Padangsidimpuan.
                </p>
            </div>

            <div class="ikpd-card">
                <div class="ikpd-icon">
                    <i class="bi bi-clipboard-data-fill"></i>
                </div>

                <h2>Informasi Keuangan Daerah</h2>

                <p>
                    Informasi terkait penyelenggaraan dan pengelolaan keuangan daerah disajikan sebagai
                    bagian dari informasi pemerintahan yang dapat diakses masyarakat.
                </p>
            </div>

            <div class="ikpd-card">
                <div class="ikpd-icon">
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                </div>

                <h2>Dokumen IPKD</h2>

                <p>
                    Dokumen resmi terkait keuangan daerah dapat diakses melalui bagian ini sesuai dengan
                    ketersediaan data dan berkas yang telah dipublikasikan.
                </p>

                <span class="ikpd-status">
                    Dokumen belum tersedia
                </span>
            </div>

        </div>

    </div>
</section>

@endsection
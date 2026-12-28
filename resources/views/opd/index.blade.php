<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Portal OPD - Pemerintah Kota Padangsidimpuan</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

    {{-- NAVBAR --}}
    <header class="navbar">
        <div class="container navbar-inner">

            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('assets/images/logo.png') }}"
                     alt="Logo Pemerintah Kota Padangsidimpuan">

                <div class="brand-text">
                    <span>PEMERINTAH KOTA</span>
                    <strong>Padangsidimpuan</strong>
                </div>
            </a>

            <nav class="nav-menu">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('opd') }}" class="active">OPD</a>
                <a href="{{ route('home') }}#berita">Berita</a>
                <a href="{{ route('home') }}#ppid">PPID</a>
                <a href="{{ route('home') }}#kontak">Kontak</a>
            </nav>

            <a href="{{ route('home') }}#layanan" class="btn-layanan">
                Layanan
            </a>

        </div>
    </header>


    {{-- HEADER OPD --}}
    <section class="opd-header">

        <div class="container">

            <span class="section-label">
                ORGANISASI PERANGKAT DAERAH
            </span>

            <h1>Portal OPD</h1>

            <p>
                Pilih Organisasi Perangkat Daerah untuk memperoleh informasi
                dan layanan sesuai kebutuhan.
            </p>

        </div>

    </section>


    {{-- DAFTAR OPD --}}
    <section class="opd-list">

        <div class="container">

            <div class="opd-grid">


                {{-- SEKRETARIAT DAERAH --}}
                <a href="{{ route('opd.detail', 'sekretariat-daerah') }}"
                   class="opd-card">

                    <div class="opd-icon">
                        <i class="bi bi-bank"></i>
                    </div>

                    <h3>Sekretariat Daerah</h3>

                    <p>
                        Mendukung penyelenggaraan pemerintahan dan
                        administrasi daerah.
                    </p>

                    <span class="opd-link">
                        Kunjungi Portal
                        <i class="bi bi-arrow-right"></i>
                    </span>

                </a>


                {{-- DUKCAPIL --}}
                <a href="{{ route('opd.detail', 'dukcapil') }}"
                   class="opd-card">

                    <div class="opd-icon">
                        <i class="bi bi-person-vcard"></i>
                    </div>

                    <h3>
                        Dinas Kependudukan dan Pencatatan Sipil
                    </h3>

                    <p>
                        Pelayanan administrasi kependudukan dan
                        pencatatan sipil.
                    </p>

                    <span class="opd-link">
                        Kunjungi Portal
                        <i class="bi bi-arrow-right"></i>
                    </span>

                </a>


                {{-- DINAS PENDIDIKAN --}}
                <a href="{{ route('opd.detail', 'dinas-pendidikan') }}"
                   class="opd-card">

                    <div class="opd-icon">
                        <i class="bi bi-book"></i>
                    </div>

                    <h3>Dinas Pendidikan</h3>

                    <p>
                        Informasi pendidikan, sekolah, dan layanan
                        pendidikan.
                    </p>

                    <span class="opd-link">
                        Kunjungi Portal
                        <i class="bi bi-arrow-right"></i>
                    </span>

                </a>


                {{-- DINAS KESEHATAN --}}
                <a href="{{ route('opd.detail', 'dinas-kesehatan') }}"
                   class="opd-card">

                    <div class="opd-icon">
                        <i class="bi bi-heart-pulse"></i>
                    </div>

                    <h3>Dinas Kesehatan</h3>

                    <p>
                        Informasi kesehatan masyarakat dan layanan
                        kesehatan daerah.
                    </p>

                    <span class="opd-link">
                        Kunjungi Portal
                        <i class="bi bi-arrow-right"></i>
                    </span>

                </a>


                {{-- DINAS KOMINFO --}}
                <a href="{{ route('opd.detail', 'dinas-kominfo') }}"
                   class="opd-card">

                    <div class="opd-icon">
                        <i class="bi bi-broadcast"></i>
                    </div>

                    <h3>Dinas Komunikasi dan Informatika</h3>

                    <p>
                        Informasi komunikasi, informatika, dan
                        transformasi digital daerah.
                    </p>

                    <span class="opd-link">
                        Kunjungi Portal
                        <i class="bi bi-arrow-right"></i>
                    </span>

                </a>


                {{-- DINAS SOSIAL --}}
                <a href="{{ route('opd.detail', 'dinas-sosial') }}"
                   class="opd-card">

                    <div class="opd-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <h3>Dinas Sosial</h3>

                    <p>
                        Informasi pelayanan sosial dan pemberdayaan
                        masyarakat.
                    </p>

                    <span class="opd-link">
                        Kunjungi Portal
                        <i class="bi bi-arrow-right"></i>
                    </span>

                </a>

            </div>

        </div>

    </section>


    {{-- FOOTER --}}
    <footer class="footer">

        <div class="container">

            <p>
                © {{ date('Y') }} Pemerintah Kota Padangsidimpuan.
                Seluruh hak cipta dilindungi.
            </p>

        </div>

    </footer>

</body>
</html>
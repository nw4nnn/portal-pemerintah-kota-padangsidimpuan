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

                <div class="brand-text">
                    <span>PEMERINTAH KOTA</span>
                    <strong>Padangsidimpuan</strong>
                </div>

            </a>

            <nav class="nav-menu">

                <a href="{{ route('home') }}">
                    Beranda
                </a>

                <a href="{{ route('opd') }}" class="active">
                    OPD
                </a>

                <a href="{{ route('home') }}#berita">
                    Berita
                </a>

                <a href="{{ route('home') }}#ppid">
                    PPID
                </a>

                <a href="{{ route('home') }}#kontak">
                    Kontak
                </a>

            </nav>

            <a href="{{ route('home') }}#layanan"
               class="btn-layanan">
                Layanan
            </a>

        </div>
    </header>


    {{-- DETAIL --}}
    <main class="opd-detail">

        <div class="container">

            <a href="{{ route('opd') }}"
               class="back-link">

                <i class="bi bi-arrow-left"></i>

                Kembali ke Portal OPD

            </a>


            <div class="detail-card">

                <div class="detail-icon">

                    <i class="bi bi-building"></i>

                </div>


                <span class="section-label">
                    ORGANISASI PERANGKAT DAERAH
                </span>


                <h1>
                    Portal OPD
                </h1>


                <p>
                    Halaman informasi dan layanan Organisasi
                    Perangkat Daerah Pemerintah Kota Padangsidimpuan.
                </p>


                <div class="detail-actions">

                    <a href="{{ route('opd') }}"
                       class="btn-primary">

                        <i class="bi bi-arrow-left"></i>

                        Kembali

                    </a>

                    <a href="{{ route('home') }}"
                       class="btn-secondary">

                        Beranda

                    </a>

                </div>

            </div>

        </div>

    </main>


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
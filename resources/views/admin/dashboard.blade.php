@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<style>
    .dashboard-page {
        width: 100%;
    }

    .dashboard-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .dashboard-topbar h2 {
        font-size: 24px;
        font-weight: 700;
        color: #202b45;
        margin: 0;
    }

    .dashboard-admin-info {
        display: flex;
        align-items: center;
        gap: 9px;
        background: white;
        padding: 11px 17px;
        border-radius: 10px;
        border: 1px solid #e4e9f2;
        font-size: 14px;
        color: #26334d;
    }

    .dashboard-admin-info i {
        font-size: 18px;
        color: #3045c5;
    }

    .dashboard-welcome {
        background: linear-gradient(120deg, #3045c5, #5278ef);
        color: white;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 30px;
    }

    .dashboard-welcome h3 {
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .dashboard-welcome p {
        font-size: 14px;
        opacity: .9;
        line-height: 1.6;
        margin: 0;
    }

    .dashboard-section {
        margin-bottom: 35px;
    }

    .dashboard-section-title {
        font-size: 18px;
        font-weight: 700;
        color: #26334d;
        margin-bottom: 20px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .dashboard-card {
        min-width: 0;
        min-height: 190px;
        background: white;
        padding: 25px;
        border-radius: 13px;
        border: 1px solid #e4e9f2;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .03);
        transition: .3s;
    }

    .dashboard-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, .07);
    }

    .dashboard-card-icon {
        width: 48px;
        height: 48px;
        background: #edf1ff;
        color: #3045c5;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        margin-bottom: 18px;
    }

    .dashboard-card h4 {
        font-size: 15px;
        font-weight: 600;
        color: #26334d;
        margin-bottom: 9px;
    }

    .dashboard-card p {
        color: #78859d;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
    }

    .dashboard-stat-number {
        font-size: 32px;
        font-weight: 700;
        margin-top: 10px;
        margin-bottom: 8px;
    }

    .dashboard-management-card {
        display: block;
        text-decoration: none;
        color: inherit;
    }

    .dashboard-management-card:hover {
        color: inherit;
    }

    .dashboard-management-card h4 {
        font-size: 16px;
    }

    .dashboard-management-card .dashboard-card-icon {
        margin-bottom: 18px;
    }

    @media (max-width: 1000px) {
        .dashboard-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .dashboard-topbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .dashboard-welcome {
            padding: 23px;
        }

        .dashboard-welcome h3 {
            font-size: 20px;
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-card {
            min-height: auto;
        }
    }
</style>

<div class="dashboard-page">

    {{-- TOPBAR --}}
    <div class="dashboard-topbar">

        <h2>Dashboard Admin</h2>

        <div class="dashboard-admin-info">
            <i class="bi bi-person-circle"></i>
            <span>{{ session('admin_username') }}</span>
        </div>

    </div>

    {{-- WELCOME --}}
    <section class="dashboard-welcome">

        <h3>Selamat Datang, Administrator!</h3>

        <p>
            Kelola informasi dan konten Portal Pemerintah Kota
            Padangsidimpuan melalui halaman administrator.
        </p>

    </section>

    {{-- STATISTIK BERITA --}}
    <section class="dashboard-section">

        <h3 class="dashboard-section-title">Statistik Berita</h3>

        <div class="dashboard-grid">

            <div class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-newspaper"></i>
                </div>

                <h4>Total Berita</h4>

                <div class="dashboard-stat-number" style="color:#3045c5;">
                    {{ $jumlahBerita }}
                </div>

                <p>Seluruh berita yang tersimpan di database.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-card-icon"
                    style="background:#e8f8ef;color:#16a34a;">
                    <i class="bi bi-check-circle"></i>
                </div>

                <h4>Berita Publikasi</h4>

                <div class="dashboard-stat-number" style="color:#16a34a;">
                    {{ $beritaPublikasi }}
                </div>

                <p>Berita yang sudah diterbitkan.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-card-icon"
                    style="background:#fff4df;color:#d97706;">
                    <i class="bi bi-file-earmark"></i>
                </div>

                <h4>Berita Draft</h4>

                <div class="dashboard-stat-number" style="color:#d97706;">
                    {{ $beritaDraft }}
                </div>

                <p>Berita yang belum diterbitkan.</p>
            </div>

        </div>

    </section>

    {{-- STATISTIK INFORMASI PUBLIK --}}
    <section class="dashboard-section">

        <h3 class="dashboard-section-title">
            Statistik Informasi Publik
        </h3>

        <div class="dashboard-grid">

            <div class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-info-circle"></i>
                </div>

                <h4>Total Informasi Publik</h4>

                <div class="dashboard-stat-number" style="color:#3045c5;">
                    {{ $jumlahInformasi }}
                </div>

                <p>Seluruh informasi publik yang tersimpan.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-card-icon"
                    style="background:#e8f8ef;color:#16a34a;">
                    <i class="bi bi-check-circle"></i>
                </div>

                <h4>Informasi Dipublikasikan</h4>

                <div class="dashboard-stat-number" style="color:#16a34a;">
                    {{ $informasiPublikasi }}
                </div>

                <p>Informasi yang sudah diterbitkan.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-card-icon"
                    style="background:#fff4df;color:#d97706;">
                    <i class="bi bi-file-earmark"></i>
                </div>

                <h4>Informasi Draft</h4>

                <div class="dashboard-stat-number" style="color:#d97706;">
                    {{ $informasiDraft }}
                </div>

                <p>Informasi yang belum diterbitkan.</p>
            </div>

        </div>

    </section>

    {{-- STATISTIK DATA OPD --}}
    <section class="dashboard-section">

        <h3 class="dashboard-section-title">Statistik Data OPD</h3>

        <div class="dashboard-grid">

            <div class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-building"></i>
                </div>

                <h4>Total OPD</h4>

                <div class="dashboard-stat-number" style="color:#3045c5;">
                    {{ $jumlahOpd }}
                </div>

                <p>Seluruh OPD yang tersimpan dalam database.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-card-icon"
                    style="background:#e8f8ef;color:#16a34a;">
                    <i class="bi bi-check-circle"></i>
                </div>

                <h4>OPD Aktif</h4>

                <div class="dashboard-stat-number" style="color:#16a34a;">
                    {{ $opdAktif }}
                </div>

                <p>OPD yang ditampilkan pada halaman utama.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-card-icon"
                    style="background:#fff4df;color:#d97706;">
                    <i class="bi bi-building-slash"></i>
                </div>

                <h4>OPD Nonaktif</h4>

                <div class="dashboard-stat-number" style="color:#d97706;">
                    {{ $opdNonaktif }}
                </div>

                <p>OPD yang tidak ditampilkan pada halaman utama.</p>
            </div>

        </div>

    </section>

    {{-- MANAJEMEN WEBSITE --}}
    <section class="dashboard-section">

        <h3 class="dashboard-section-title">Manajemen Website</h3>

        <div class="dashboard-grid">

            <a href="{{ route('admin.berita.index') }}"
                class="dashboard-card dashboard-management-card">

                <div class="dashboard-card-icon">
                    <i class="bi bi-newspaper"></i>
                </div>

                <h4>Kelola Berita</h4>

                <p>
                    Tambah, edit, dan hapus berita kegiatan Pemerintah Kota.
                </p>

            </a>

            <a href="{{ route('admin.informasi.index') }}"
                class="dashboard-card dashboard-management-card">

                <div class="dashboard-card-icon">
                    <i class="bi bi-info-circle"></i>
                </div>

                <h4>Informasi Publik</h4>

                <p>
                    Kelola informasi publik dan pengumuman pemerintah.
                </p>

            </a>

            <a href="{{ route('admin.opd.index') }}"
                class="dashboard-card dashboard-management-card">

                <div class="dashboard-card-icon">
                    <i class="bi bi-building"></i>
                </div>

                <h4>Data OPD</h4>

                <p>
                    Kelola informasi dan tautan website Organisasi Perangkat Daerah.
                </p>

            </a>

            <a href="{{ route('admin.galeri.index') }}"
                class="dashboard-card dashboard-management-card">

                <div class="dashboard-card-icon">
                    <i class="bi bi-images"></i>
                </div>

                <h4>Galeri</h4>

                <p>
                    Kelola dokumentasi foto dan kegiatan pemerintah daerah.
                </p>

            </a>

            <a href="{{ route('admin.agenda.index') }}"
                class="dashboard-card dashboard-management-card">

                <div class="dashboard-card-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>

                <h4>Agenda</h4>

                <p>
                    Kelola jadwal kegiatan dan agenda Pemerintah Kota.
                </p>

            </a>

            <a href="{{ route('admin.pengaturan.index') }}"
                class="dashboard-card dashboard-management-card">

                <div class="dashboard-card-icon">
                    <i class="bi bi-gear"></i>
                </div>

                <h4>Pengaturan Website</h4>

                <p>
                    Atur identitas, logo, alamat, kontak, dan media sosial portal pemerintahan.
                </p>

            </a>

            <div class="dashboard-card">

                <div class="dashboard-card-icon">
                    <i class="bi bi-person-lock"></i>
                </div>

                <h4>Manajemen Admin</h4>

                <p>
                    Kelola akun administrator website.
                </p>

            </div>

        </div>

    </section>

</div>

@endsection
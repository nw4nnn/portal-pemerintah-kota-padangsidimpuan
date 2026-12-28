<div class="container navbar-container">

    <a href="{{ url('/') }}" class="logo">
        <img
            src="{{ !empty($pengaturanWebsite?->logo) ? asset('storage/' . $pengaturanWebsite->logo) : asset('assets/images/logo.png') }}"
            alt="Logo {{ $pengaturanWebsite?->nama_instansi ?? 'Pemerintah Kota Padangsidimpuan' }}"
        >

        <div class="logo-text">
            <small>
                {{ strtoupper($pengaturanWebsite?->nama_website ?? 'PEMERINTAH KOTA') }}
            </small>

            <h3>
                {{ $pengaturanWebsite?->nama_instansi ?? 'Padangsidimpuan' }}
            </h3>
        </div>
    </a>

    <nav class="nav-menu">

        <a href="{{ url('/') }}"
            class="{{ request()->is('/') ? 'active' : '' }}">
            Beranda
        </a>

        <a href="{{ url('/#opd') }}">OPD</a>

        <a href="{{ url('/#berita') }}">Berita</a>

        <a href="{{ url('/#ppid') }}">PPID</a>

        <a href="{{ url('/#kontak') }}">Kontak</a>

    </nav>

    <a href="{{ url('/admin/login') }}" class="btn-navbar">
        Login Admin
    </a>

</div>
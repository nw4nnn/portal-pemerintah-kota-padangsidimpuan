<aside class="sidebar">
    <div class="brand">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Pemko Padangsidimpuan">
        <h3>
            ADMINISTRATOR<br>
            PORTAL PEMKO PADANGSIDIMPUAN
        </h3>
    </div>

    <div class="sidebar-title">Menu Utama</div>

    <nav class="menu">
        <a href="{{ url('/admin/dashboard') }}"
            class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.berita.index') }}"
            class="{{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
            <i class="bi bi-newspaper"></i>
            <span>Kelola Berita</span>
        </a>

        <a href="{{ route('admin.informasi.index') }}"
            class="{{ request()->routeIs('admin.informasi.*') ? 'active' : '' }}">
            <i class="bi bi-info-circle"></i>
            <span>Informasi Publik</span>
        </a>

        <a href="{{ route('admin.opd.index') }}"
            class="{{ request()->routeIs('admin.opd.*') ? 'active' : '' }}">
            <i class="bi bi-building"></i>
            <span>Data OPD</span>
        </a>

        <a href="{{ route('admin.galeri.index') }}"
            class="{{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
            <i class="bi bi-images"></i>
            <span>Galeri</span>
        </a>

        <a href="{{ route('admin.agenda.index') }}"
            class="{{ request()->routeIs('admin.agenda.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-event"></i>
            <span>Agenda</span>
        </a>

        <a href="{{ route('admin.pengaturan.index') }}"
            class="{{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            <span>Pengaturan Website</span>
        </a>
    </nav>

    <form action="{{ url('/admin/logout') }}" method="POST" class="logout-form">
        @csrf
        <button type="submit" class="logout-button">
            <i class="bi bi-box-arrow-left"></i>
            <span>Keluar</span>
        </button>
    </form>
</aside>
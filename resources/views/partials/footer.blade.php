<footer class="footer">
    <div class="container">
        <div class="footer-grid">

            <!-- Informasi -->
            <div class="footer-about">

                <div class="footer-brand">
                    <img
                        src="{{ !empty($pengaturanWebsite?->logo) ? asset('storage/' . $pengaturanWebsite->logo) : asset('assets/images/logo.png') }}"
                        alt="Logo {{ $pengaturanWebsite?->nama_instansi ?? 'Pemerintah Kota Padangsidimpuan' }}"
                        class="footer-logo"
                    >

                    <h3>
                        {{ $pengaturanWebsite?->nama_instansi ?? 'Pemerintah Kota Padangsidimpuan' }}
                    </h3>
                </div>

                <p>
                    {{ $pengaturanWebsite?->deskripsi ?? 'Portal resmi Pemerintah Kota Padangsidimpuan sebagai media informasi, pelayanan publik, dan transparansi pemerintahan.' }}
                </p>

            </div>

            <!-- Tautan Cepat -->
            <div class="footer-links">
                <h4>Tautan Cepat</h4>

                <ul>
                    <li>
                        <a href="#opd">Portal OPD</a>
                    </li>

                    <li>
                        <a href="#berita">Berita</a>
                    </li>

                    <li>
                        <a
                            href="http://ppid.padangsidimpuankota.go.id/"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            PPID
                        </a>
                    </li>

                    <li>
                        <a
                            href="https://jdih.padangsidimpuankota.go.id/"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            JDIH
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kontak -->
            <div class="footer-contact" id="kontak">
                <h4>Kontak</h4>

                @php
                    $alamatKontak = $pengaturanWebsite?->alamat ?? 'Padangsidimpuan, Sumatera Utara';
                    $teleponKontak = $pengaturanWebsite?->telepon ?? '0821-8379-547';
                    $emailKontak = $pengaturanWebsite?->email ?? 'info@padangsidimpuankota.go.id';

                    $nomorTelepon = preg_replace('/[^0-9+]/', '', $teleponKontak);
                @endphp

                <ul>
                    <!-- Alamat -->
                    <li>
                        <i class="bi bi-geo-alt-fill"></i>

                        <a
                            href="https://www.google.com/maps/search/?api=1&query={{ urlencode($alamatKontak) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            {{ $alamatKontak }}
                        </a>
                    </li>

                    <!-- Telepon -->
                    <li>
                        <i class="bi bi-telephone-fill"></i>

                        <a href="tel:{{ $nomorTelepon }}">
                            {{ $teleponKontak }}
                        </a>
                    </li>

                    <!-- Email -->
                    <li>
                        <i class="bi bi-envelope-fill"></i>

                        <a href="mailto:{{ $emailKontak }}">
                            {{ $emailKontak }}
                        </a>
                    </li>
                </ul>

                <!-- Media Sosial -->
                <div class="footer-social">

                    @if(!empty($pengaturanWebsite?->facebook))
                        <a
                            href="{{ $pengaturanWebsite->facebook }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Facebook"
                        >
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif

                    @if(!empty($pengaturanWebsite?->instagram))
                        <a
                            href="{{ $pengaturanWebsite->instagram }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Instagram"
                        >
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif

                    @if(!empty($pengaturanWebsite?->youtube))
                        <a
                            href="{{ $pengaturanWebsite->youtube }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="YouTube"
                        >
                            <i class="bi bi-youtube"></i>
                        </a>
                    @endif

                </div>
            </div>

        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>
                © {{ date('Y') }}
                {{ $pengaturanWebsite?->nama_instansi ?? 'Pemerintah Kota Padangsidimpuan' }}.
                All Rights Reserved.
            </p>
        </div>

    </div>
</footer>
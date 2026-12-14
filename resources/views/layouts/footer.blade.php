<footer class="site-footer">
    <div class="container-app">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="footer-brand">
                    <span class="logo-icon-box">
                        <i data-lucide="sprout"></i>
                    </span>
                    <span class="footer-brand-title">Desa Wisata Herbal</span>
                </div>
                <p class="footer-desc">
                    Sistem Informasi Desa Wisata Edukasi Tanaman Herbal. Mengembangkan agrowisata berkelanjutan, pelestarian tanaman obat keluarga, dan transparansi anggaran desa.
                </p>
            </div>

            <div class="footer-col">
                <h4 class="footer-heading">Menu Pengunjung</h4>
                <ul class="footer-list">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('pengunjung.profil') }}">Profil &amp; Lokasi Desa</a></li>
                    <li><a href="{{ route('pengunjung.tanaman') }}">Katalog Tanaman Obat</a></li>
                    <li><a href="{{ route('pengunjung.resep') }}">Resep &amp; Olahan Herbal</a></li>
                    <li><a href="{{ route('pengunjung.dana') }}">Transparansi Dana Desa</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4 class="footer-heading">Kontak &amp; Sekretariat Desa</h4>
                <ul class="footer-list">
                    <li><i data-lucide="map-pin"></i> Jl. Raya Wisata Herbal Km. 12, Desa Edukasi Asri</li>
                    <li><i data-lucide="phone"></i> +62 812-3456-7890</li>
                    <li><i data-lucide="mail"></i> sekretariat@desawisataherbal.id</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} Sistem Informasi Desa Wisata Edukasi Tanaman Herbal.</span>
            <span>Dibangun dengan Laravel 13, Blade &amp; MySQL</span>
        </div>
    </div>
</footer>

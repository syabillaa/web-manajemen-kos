@php
    $kosFooter = \App\Models\Kos::first();
    $alamatFooter = $kosFooter->alamat ?? 'Jl. Cijawura Girang II No.7, Sekejati, Kec. Buahbatu, Kota Bandung, Jawa Barat 40286';
    $kontakFooter = $kosFooter->kontak ?? '08995486837';
    $waFooter = preg_replace('/[^0-9]/', '', $kontakFooter);
    if (str_starts_with($waFooter, '0')) {
        $waFooter = '62'.substr($waFooter, 1);
    }
@endphp
<footer class="footer-kos">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                @include('partials.logo')
                <p class="footer-brand-nama mt-3 mb-1">Arunika Kost</p>
                <p class="footer-tagline mb-2">Nyaman. Aman. Strategis.</p>
                <p class="footer-brand-teks mb-0">Hunian harian yang tenang di Buahbatu, Bandung, dengan urusan kos yang lebih mudah.</p>
            </div>
            <nav class="footer-tautan-blok" aria-label="Tautan footer">
                <p class="footer-judul">Tautan</p>
                <ul class="footer-tautan">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('home') }}#kamar">Kamar</a></li>
                    <li><a href="{{ route('home') }}#fasilitas">Fasilitas</a></li>
                    <li><a href="{{ route('home') }}#lokasi">Lokasi</a></li>
                    <li><a href="{{ route('home') }}#kontak">Kontak</a></li>
                </ul>
            </nav>
            <div class="footer-kontak">
                <p class="footer-judul">Kontak</p>
                <ul class="footer-kontak-list">
                    <li>
                        <span class="footer-kontak-ikon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
                        <span>{{ $alamatFooter }}</span>
                    </li>
                    <li>
                        <span class="footer-kontak-ikon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                        <a href="tel:{{ $kontakFooter }}">{{ $kontakFooter }}</a>
                    </li>
                </ul>
                <a class="btn-wa-footer" href="https://wa.me/{{ $waFooter }}" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                    <span>WhatsApp</span>
                </a>
            </div>
        </div>
        <div class="footer-bottom">
            <span class="footer-bottom-line" aria-hidden="true"></span>
            <p class="footer-copy mb-0">© 2026 Arunika Kost</p>
            <span class="footer-bottom-line" aria-hidden="true"></span>
        </div>
    </div>
</footer>

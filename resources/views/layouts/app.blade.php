<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Arunika Kost')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
<nav class="navbar navbar-expand-lg nav-kos sticky-top" id="navUtama">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}" aria-label="Arunika Kost, ke beranda">
            <span class="logo-plat">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Arunika Kost" class="logo-gambar">
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kamar">Kamar</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#fasilitas">Fasilitas</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#lokasi">Lokasi</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kontak">Kontak</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button type="button" class="toggle-tema" id="toggleTema" aria-label="Ganti ke mode gelap">
                    <i class="bi bi-moon-stars" id="ikonTema" aria-hidden="true"></i>
                </button>
                @auth
                    <span class="user-role d-none d-lg-inline">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</span>
                    <a href="{{ route('dashboard') }}" class="btn btn-kos">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-kos">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-kos">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-aksen">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@yield('content')

<footer class="footer-kos">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <span class="logo-plat d-inline-flex">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Arunika Kost" class="logo-gambar">
                </span>
                <h5 class="mt-3 mb-1">Arunika Kost</h5>
                <p class="mb-2">Nyaman. Aman. Strategis.</p>
                <p class="mb-0">Jl. Cijawura Girang II No.7, Sekejati, Kec. Buahbatu, Kota Bandung, Jawa Barat 40286</p>
            </div>
            <div class="col-lg-4">
                <h6 class="mb-3">Tautan cepat</h6>
                <ul class="footer-tautan">
                    <li class="mb-2"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="mb-2"><a href="{{ route('home') }}#kamar">Kamar</a></li>
                    <li class="mb-2"><a href="{{ route('home') }}#fasilitas">Fasilitas</a></li>
                    <li class="mb-2"><a href="{{ route('home') }}#lokasi">Lokasi</a></li>
                    <li><a href="{{ route('home') }}#kontak">Kontak</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6 class="mb-3">Hubungi kami</h6>
                <p class="mb-2"><i class="bi bi-telephone me-2" aria-hidden="true"></i>08995486837</p>
                <p class="mb-0"><i class="bi bi-geo-alt me-2" aria-hidden="true"></i>Buahbatu, Kota Bandung</p>
            </div>
        </div>
        <hr class="garis-pasir my-4">
        <p class="text-center small teks-redup mb-0">© 2026 Arunika Kost. Seluruh hak dilindungi.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

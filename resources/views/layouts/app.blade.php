<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Arunika Kost')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
<nav class="navbar navbar-expand-lg nav-kos sticky-top" id="navUtama">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}" aria-label="Arunika Kost, ke beranda">
            @include('partials.logo')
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
                    <a href="{{ route('dashboard') }}" class="btn btn-kos btn-masuk-pasangan">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-kos">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-kos btn-masuk-pasangan">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-aksen btn-daftar-pasangan">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@yield('content')

@php($kosFooter = \App\Models\Kos::first())
<footer class="footer-kos">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                @include('partials.logo')
                <h5 class="mt-3 mb-1">Arunika Kost</h5>
                <p class="mb-2">Nyaman. Aman. Strategis.</p>
                <p class="mb-0">Hunian harian yang tenang di Buahbatu, Bandung, dengan urusan kos yang lebih mudah.</p>
            </div>
            <div class="footer-tautan-blok">
                <h5 class="footer-judul">Tautan</h5>
                <ul class="footer-tautan">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('home') }}#kamar">Kamar</a></li>
                    <li><a href="{{ route('home') }}#fasilitas">Fasilitas</a></li>
                    <li><a href="{{ route('home') }}#lokasi">Lokasi</a></li>
                    <li><a href="{{ route('home') }}#kontak">Kontak</a></li>
                </ul>
            </div>
            <div class="footer-kontak">
                <h5 class="footer-judul">Kontak</h5>
                <p>{{ $kosFooter->alamat ?? 'Jl. Cijawura Girang II No.7, Sekejati, Kec. Buahbatu, Kota Bandung, Jawa Barat 40286' }}</p>
                <p class="mb-0"><i class="bi bi-telephone me-2" aria-hidden="true"></i><a href="tel:{{ $kosFooter->kontak ?? '08995486837' }}">{{ $kosFooter->kontak ?? '08995486837' }}</a></p>
            </div>
        </div>
        <hr class="garis-pasir my-4">
        <p class="small teks-redup text-center mb-0">© 2026 Arunika Kost</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

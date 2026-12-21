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
@php
    $user = Auth::user();
    $menuPeran = $user ? \App\Support\MenuNavigasi::grup($user->role) : [];
    $namaUser = $user?->name ?? '';
    $inisialUser = collect(preg_split('/\s+/', trim($namaUser), -1, PREG_SPLIT_NO_EMPTY))->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    $labelPeran = $user ? \App\Support\MenuNavigasi::labelPeran($user->role) : '';
@endphp

<nav class="navbar navbar-expand-lg nav-kos sticky-top" id="navUtama">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}" aria-label="Arunika Kost, ke beranda">
            @include('partials.logo')
        </a>

        <button class="navbar-toggler toggler-kos d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuMobile" aria-controls="menuMobile" aria-label="Buka menu">
            <span class="toggler-garis" aria-hidden="true"><span></span></span>
        </button>

        <div class="d-none d-lg-flex align-items-center flex-grow-1" id="menuDesktop">
            @unless ($user && $user->must_change_password)
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @auth
                        @foreach ($menuPeran as $entri)
                            @if (data_get($entri, 'tipe') === 'grup')
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle {{ data_get($entri, 'aktif') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{ data_get($entri, 'label') }}</a>
                                    <ul class="dropdown-menu menu-kos">
                                        @foreach (data_get($entri, 'items', []) as $item)
                                            <li>
                                                <a class="dropdown-item {{ data_get($item, 'aktif') ? 'active' : '' }}" href="{{ data_get($item, 'url', route('dashboard')) }}" @unless(data_get($item, 'tersedia')) aria-disabled="true" tabindex="-1" @endunless>{{ data_get($item, 'label') }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="nav-link {{ data_get($entri, 'aktif') ? 'active' : '' }}" href="{{ data_get($entri, 'url', route('dashboard')) }}" @unless(data_get($entri, 'tersedia')) aria-disabled="true" tabindex="-1" @endunless>{{ data_get($entri, 'label') }}</a>
                                </li>
                            @endif
                        @endforeach
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kamar">Kamar</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#fasilitas">Fasilitas</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#lokasi">Lokasi</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kontak">Kontak</a></li>
                    @endauth
                </ul>
            @endunless
            <div class="d-flex align-items-center gap-2 flex-wrap {{ ($user && $user->must_change_password) ? 'ms-auto' : '' }}">
                <button type="button" class="toggle-tema" data-toggle-tema aria-label="Ganti ke mode gelap" aria-pressed="false">
                    <i class="bi bi-moon-stars" data-ikon-tema aria-hidden="true"></i>
                </button>
                @auth
                    @if ($user->must_change_password)
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-kos">Keluar</button>
                        </form>
                    @else
                        <div class="dropdown">
                            <button class="btn btn-outline-kos dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle" aria-hidden="true"></i>
                                <span>{{ \Illuminate\Support\Str::limit($user->name, 18) }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end menu-kos">
                                <li><h6 class="dropdown-header">{{ $user->name }} ({{ $labelPeran }})</h6></li>
                                <li><a class="dropdown-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2" aria-hidden="true"></i>Beranda</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('profil.*') ? 'active' : '' }}" href="{{ \Illuminate\Support\Facades\Route::has('profil.edit') ? route('profil.edit') : route('dashboard') }}"><i class="bi bi-person-gear me-2" aria-hidden="true"></i>Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-kos btn-masuk-pasangan">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-aksen btn-daftar-pasangan">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-end menu-offcanvas d-lg-none" tabindex="-1" id="menuMobile" aria-labelledby="menuMobileLabel">
    <div class="offcanvas-header menu-offcanvas-header">
        <div class="menu-offcanvas-identitas">
            @include('partials.logo', ['kelasTambahan' => 'menu-offcanvas-brand'])
            <div class="menu-offcanvas-judul-wrap">
                <p class="menu-offcanvas-nama mb-0" id="menuMobileLabel">Arunika Kost</p>
                <p class="menu-offcanvas-sub mb-0">Menu</p>
            </div>
        </div>
        <button type="button" class="btn-tutup-offcanvas" data-bs-dismiss="offcanvas" aria-label="Tutup menu">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </div>
    <div class="offcanvas-body menu-offcanvas-body">
        @guest
            <p class="menu-catatan">Jelajahi Arunika Kost dan temukan kamar yang nyaman.</p>
            <nav class="menu-mobile-nav" aria-label="Menu utama">
                <a class="menu-item-link {{ request()->routeIs('home') ? 'aktif' : '' }}" href="{{ route('home') }}">
                    <span class="menu-item-ikon"><i class="bi bi-house-door" aria-hidden="true"></i></span>
                    <span>Beranda</span>
                </a>
                <a class="menu-item-link" href="{{ route('home') }}#kamar">
                    <span class="menu-item-ikon"><i class="bi bi-door-open" aria-hidden="true"></i></span>
                    <span>Kamar</span>
                </a>
                <a class="menu-item-link" href="{{ route('home') }}#fasilitas">
                    <span class="menu-item-ikon"><i class="bi bi-stars" aria-hidden="true"></i></span>
                    <span>Fasilitas</span>
                </a>
                <a class="menu-item-link" href="{{ route('home') }}#lokasi">
                    <span class="menu-item-ikon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                    <span>Lokasi</span>
                </a>
                <a class="menu-item-link" href="{{ route('home') }}#kontak">
                    <span class="menu-item-ikon"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                    <span>Kontak</span>
                </a>
            </nav>

            <div class="menu-pemisah"></div>

            <div class="menu-aksi-bawah">
                <div class="menu-baris-aksi">
                    <span class="menu-baris-label"><i class="bi bi-moon-stars me-2" aria-hidden="true"></i>Tema</span>
                    <button type="button" class="toggle-tema" data-toggle-tema aria-label="Ganti ke mode gelap" aria-pressed="false">
                        <i class="bi bi-moon-stars" data-ikon-tema aria-hidden="true"></i>
                    </button>
                </div>
                <div class="d-grid gap-2 mt-3">
                    <a href="{{ route('login') }}" class="btn btn-kos btn-masuk-pasangan">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-aksen btn-daftar-pasangan">Daftar</a>
                </div>
            </div>
        @else
            @if ($user->must_change_password)
                <div class="menu-profil-kartu">
                    <div class="menu-profil-avatar" aria-hidden="true">{{ $inisialUser ?: 'A' }}</div>
                    <div class="min-w-0">
                        <p class="menu-profil-nama mb-0">{{ $user->name }}</p>
                        <p class="menu-profil-peran mb-0">{{ $labelPeran }}</p>
                    </div>
                </div>
                <p class="menu-catatan">Selesaikan aktivasi akun untuk mengakses menu.</p>
                <div class="menu-aksi-bawah mt-auto">
                    <div class="menu-baris-aksi">
                        <span class="menu-baris-label"><i class="bi bi-moon-stars me-2" aria-hidden="true"></i>Tema</span>
                        <button type="button" class="toggle-tema" data-toggle-tema aria-label="Ganti ke mode gelap" aria-pressed="false">
                            <i class="bi bi-moon-stars" data-ikon-tema aria-hidden="true"></i>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="menu-item-link menu-item-tombol w-100 text-start">
                            <span class="menu-item-ikon"><i class="bi bi-box-arrow-right" aria-hidden="true"></i></span>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            @else
                <div class="menu-profil-kartu">
                    <div class="menu-profil-avatar" aria-hidden="true">{{ $inisialUser ?: 'A' }}</div>
                    <div class="min-w-0">
                        <p class="menu-profil-nama mb-0">{{ $user->name }}</p>
                        <p class="menu-profil-peran mb-0">{{ $labelPeran }}</p>
                    </div>
                </div>

                <nav class="menu-mobile-nav" aria-label="Menu utama">
                    @foreach ($menuPeran as $index => $entri)
                        @if (data_get($entri, 'tipe') === 'grup')
                            @php $collapseId = 'menuGrup'.$index; @endphp
                            <div class="menu-grup">
                                <button class="menu-item-link menu-grup-toggle {{ data_get($entri, 'aktif') ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="{{ data_get($entri, 'aktif') ? 'true' : 'false' }}" aria-controls="{{ $collapseId }}">
                                    <span class="menu-item-ikon"><i class="bi {{ data_get($entri, 'ikon', 'bi-folder') }}" aria-hidden="true"></i></span>
                                    <span class="flex-grow-1">{{ data_get($entri, 'label') }}</span>
                                    <i class="bi bi-chevron-down menu-chevron" aria-hidden="true"></i>
                                </button>
                                <div id="{{ $collapseId }}" class="collapse {{ data_get($entri, 'aktif') ? 'show' : '' }}">
                                    <div class="menu-sub">
                                        @foreach (data_get($entri, 'items', []) as $item)
                                            <a class="menu-item-link menu-sub-link {{ data_get($item, 'aktif') ? 'aktif' : '' }}" href="{{ data_get($item, 'url', route('dashboard')) }}" @unless(data_get($item, 'tersedia')) aria-disabled="true" tabindex="-1" @endunless>
                                                <span class="menu-item-ikon menu-item-ikon-sub"><i class="bi {{ data_get($item, 'ikon', 'bi-dot') }}" aria-hidden="true"></i></span>
                                                <span>{{ data_get($item, 'label') }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            <a class="menu-item-link {{ data_get($entri, 'aktif') ? 'aktif' : '' }}" href="{{ data_get($entri, 'url', route('dashboard')) }}" @unless(data_get($entri, 'tersedia')) aria-disabled="true" tabindex="-1" @endunless>
                                <span class="menu-item-ikon"><i class="bi {{ data_get($entri, 'ikon', 'bi-circle') }}" aria-hidden="true"></i></span>
                                <span>{{ data_get($entri, 'label') }}</span>
                            </a>
                        @endif
                    @endforeach
                </nav>

                <div class="menu-pemisah"></div>

                <div class="menu-aksi-bawah">
                    <div class="menu-baris-aksi">
                        <span class="menu-baris-label"><i class="bi bi-moon-stars me-2" aria-hidden="true"></i>Tema</span>
                        <button type="button" class="toggle-tema" data-toggle-tema aria-label="Ganti ke mode gelap" aria-pressed="false">
                            <i class="bi bi-moon-stars" data-ikon-tema aria-hidden="true"></i>
                        </button>
                    </div>
                    <a class="menu-item-link {{ request()->routeIs('profil.*') ? 'aktif' : '' }}" href="{{ \Illuminate\Support\Facades\Route::has('profil.edit') ? route('profil.edit') : route('dashboard') }}">
                        <span class="menu-item-ikon"><i class="bi bi-person-gear" aria-hidden="true"></i></span>
                        <span>Profil</span>
                    </a>
                    <a class="menu-item-link" href="{{ route('home') }}">
                        <span class="menu-item-ikon"><i class="bi bi-globe2" aria-hidden="true"></i></span>
                        <span>Lihat Website</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                        @csrf
                        <button type="submit" class="menu-item-link menu-item-tombol w-100 text-start">
                            <span class="menu-item-ikon"><i class="bi bi-box-arrow-right" aria-hidden="true"></i></span>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            @endif
        @endguest
    </div>
</div>

@if (session('sukses') || session('error'))
<div class="container mt-3">
    @if (session('sukses'))
        <div class="alert alert-success mb-0" role="alert">{{ session('sukses') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger mb-0" role="alert">{{ session('error') }}</div>
    @endif
</div>
@endif

@yield('content')

@php
    $kosFooter = \App\Models\Kos::first();
    $alamatFooter = $kosFooter->alamat ?? 'Jl. Cijawura Girang II No.7, Sekejati, Kec. Buahbatu, Kota Bandung, Jawa Barat 40286';
    $kontakFooter = $kosFooter->kontak ?? '08995486837';
    $waFooter = preg_replace('/[^0-9]/', '', $kontakFooter);
    if (str_starts_with($waFooter, '0')) {
        $waFooter = '62'.substr($waFooter, 1);
    }
@endphp
<footer class="footer-kos {{ $user ? 'footer-kos-ringkas' : 'footer-kos-landing' }}">
    <div class="container">
        @guest
            <div class="footer-grid">
                <div class="footer-brand">
                    @include('partials.logo')
                    <p class="footer-brand-nama mt-3 mb-1">Arunika Kost</p>
                    <p class="footer-tagline mb-2">Nyaman. Aman. Strategis.</p>
                    <p class="footer-brand-teks mb-0">Hunian harian yang tenang di Buahbatu, Bandung, dengan urusan kos yang lebih mudah.</p>
                </div>
                <div class="footer-tautan-blok">
                    <p class="footer-judul">Tautan</p>
                    <ul class="footer-tautan">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('home') }}#kamar">Kamar</a></li>
                        <li><a href="{{ route('home') }}#fasilitas">Fasilitas</a></li>
                        <li><a href="{{ route('home') }}#lokasi">Lokasi</a></li>
                        <li><a href="{{ route('home') }}#kontak">Kontak</a></li>
                    </ul>
                </div>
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
        @else
            <div class="footer-ringkas-inner">
                <div class="footer-ringkas-brand">
                    @include('partials.logo', ['kelasGambar' => 'logo-gambar-sm'])
                    <span class="footer-ringkas-nama">Arunika Kost</span>
                </div>
                <p class="footer-copy mb-0">© 2026 Arunika Kost</p>
                <a class="footer-ringkas-kontak" href="tel:{{ $kontakFooter }}">
                    <span class="footer-kontak-ikon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                    <span>{{ $kontakFooter }}</span>
                </a>
            </div>
        @endguest
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

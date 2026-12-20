@extends('layouts.app')

@section('title', ($kos->nama ?? 'Arunika Kost') . ' - Beranda')

@section('content')
<section class="hero">
    <div class="hero-foto" aria-hidden="true"></div>
    <div class="container">
        <h1 class="hero-masuk">Temukan kamar <span class="sorot">ternyaman</span> di Arunika Kost</h1>
        <p class="hero-masuk kedua">{{ $kos->deskripsi ?? 'Hunian nyaman, aman, dan strategis di Buahbatu, Bandung. Lihat kamar, ajukan sewa, dan kelola tagihan lewat satu website.' }}</p>
    </div>
</section>

<div class="container cari-overlap">
    <form method="GET" action="{{ route('home') }}#kamar" class="kotak-cari reveal">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label" for="cariKamar">Cari kamar</label>
                <input type="text" id="cariKamar" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nomor, tipe, atau fasilitas...">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="cariStatus">Status</label>
                <select id="cariStatus" name="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                    <option value="dipesan" @selected(request('status') === 'dipesan')>Dipesan</option>
                    <option value="terisi" @selected(request('status') === 'terisi')>Terisi</option>
                    <option value="perbaikan" @selected(request('status') === 'perbaikan')>Perbaikan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="cariHarga">Harga maksimal (Rp)</label>
                <input type="number" id="cariHarga" name="harga_maks" value="{{ request('harga_maks') }}" class="form-control" placeholder="contoh: 1500000" min="0">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-aksen">Cari Kamar</button>
            </div>
        </div>
    </form>
</div>

<section id="keunggulan" class="section">
    <div class="container">
        <h2 class="judul-section reveal">Alasan memilih <span class="sorot">Arunika</span></h2>
        <p class="teks-redup reveal" data-delay="80">Rumah yang nyaman, urusan yang lebih sederhana.</p>
        <div class="row g-4 mt-2">
            <div class="col-md-6 col-lg-3">
                <article class="kartu kartu-hover h-100 p-4 reveal" data-delay="0">
                    <div class="fitur-ikon"><i class="bi bi-house-door" aria-hidden="true"></i></div>
                    <h5 class="mt-4 mb-2">Nyaman</h5>
                    <p class="teks-redup mb-0">Kamar terawat dengan ventilasi baik dan suasana tenang untuk beristirahat.</p>
                </article>
            </div>
            <div class="col-md-6 col-lg-3">
                <article class="kartu kartu-hover h-100 p-4 reveal" data-delay="90">
                    <div class="fitur-ikon"><i class="bi bi-shield-lock" aria-hidden="true"></i></div>
                    <h5 class="mt-4 mb-2">Aman</h5>
                    <p class="teks-redup mb-0">Area kos dijaga dan dilengkapi fasilitas keamanan untuk penghuni.</p>
                </article>
            </div>
            <div class="col-md-6 col-lg-3">
                <article class="kartu kartu-hover h-100 p-4 reveal" data-delay="180">
                    <div class="fitur-ikon"><i class="bi bi-geo-alt" aria-hidden="true"></i></div>
                    <h5 class="mt-4 mb-2">Strategis</h5>
                    <p class="teks-redup mb-0">Lokasi di Buahbatu, Bandung, dekat dengan kebutuhan sehari-hari.</p>
                </article>
            </div>
            <div class="col-md-6 col-lg-3">
                <article class="kartu kartu-hover h-100 p-4 reveal" data-delay="270">
                    <div class="fitur-ikon"><i class="bi bi-clipboard-check" aria-hidden="true"></i></div>
                    <h5 class="mt-4 mb-2">Praktis</h5>
                    <p class="teks-redup mb-0">Ajukan sewa, bayar tagihan, dan lapor kerusakan langsung lewat web.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<section id="kamar" class="section-tipis">
    <div class="container">
        <h2 class="judul-section reveal">Daftar <span class="sorot">Kamar</span></h2>
        <p class="teks-redup reveal" data-delay="80">Pilih kamar yang sesuai dengan kebutuhan Anda.</p>
        <div class="row g-4 mt-2">
            @forelse ($kamars as $kamar)
                <div class="col-md-6 col-lg-4">
                    <article class="kartu kartu-hover h-100 overflow-hidden reveal" data-delay="{{ $loop->index % 3 * 90 }}">
                        <div class="bingkai-foto">
                            @if ($kamar->foto)
                                <img src="{{ asset('storage/' . $kamar->foto) }}" alt="Kamar {{ $kamar->nomor }}" loading="lazy">
                            @else
                                <div class="foto-placeholder">
                                    <i class="bi bi-door-open" aria-hidden="true"></i>
                                    <span>Foto segera hadir</span>
                                </div>
                            @endif
                        </div>
                        <div class="card-body p-4 d-flex flex-column gap-2">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <h5 class="mb-0">Kamar {{ $kamar->nomor }}</h5>
                                <span class="status-badge status-{{ $kamar->status }}">{{ ucfirst($kamar->status) }}</span>
                            </div>
                            <p class="teks-redup small mb-0">
                                {{ $kamar->tipe }}
                                @if ($kamar->ukuran) · {{ rtrim(rtrim((string) $kamar->ukuran, '0'), '.') }} m² @endif
                            </p>
                            <p class="small mb-0">{{ $kamar->fasilitas }}</p>
                            <div class="fs-5 fw-bold mt-1">Rp {{ number_format($kamar->harga, 0, ',', '.') }} <span class="fs-6 fw-normal teks-redup">/ bulan</span></div>
                            @if ($kamar->status === 'tersedia')
                                <a href="{{ route('login') }}" class="btn btn-kos mt-auto">Ajukan Sewa</a>
                            @else
                                <button type="button" class="btn btn-outline-kos mt-auto" disabled>Tidak tersedia</button>
                            @endif
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="kartu p-4 reveal">Tidak ada kamar yang cocok dengan pencarian.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>

@guest
<section class="section-tipis">
    <div class="container">
        <div class="banner-ajakan reveal">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h2 class="mb-2">Gabung <span class="sorot">Bersama Kami!</span></h2>
                    <p>Mulai dari memilih kamar, semua urusan kos bisa dikelola dengan lebih mudah.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('register') }}" class="btn btn-aksen">Daftar Sekarang</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endguest

<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="judul-section reveal">Mengapa memilih <span class="sorot">Arunika Kost</span></h2>
                <p class="teks-redup reveal" data-delay="80">Kami menyiapkan hunian yang nyaman dan aman, dengan akses yang mudah ke berbagai kebutuhan sehari-hari di Bandung.</p>
                <p class="teks-redup reveal" data-delay="140">Pengajuan sewa, tagihan, dan laporan kerusakan dapat dilakukan dari satu tempat agar Anda bisa lebih fokus pada rutinitas.</p>
                <a href="{{ route('home') }}#kamar" class="btn btn-kos mt-2 reveal" data-delay="200">Lihat kamar</a>
            </div>
            <div class="col-lg-6 reveal" data-delay="120">
                <img src="{{ asset('images/gedung.jpg') }}" alt="Gedung Arunika Kost" class="gambar-mengapa" loading="lazy">
            </div>
        </div>
    </div>
</section>

<section id="fasilitas" class="section-tipis">
    <div class="container">
        <h2 class="judul-section reveal">Fasilitas <span class="sorot">Umum</span></h2>
        <p class="teks-redup reveal" data-delay="80">Fasilitas yang tersedia untuk mendukung kenyamanan penghuni.</p>
        <div class="d-flex flex-wrap gap-3 mt-4">
            @foreach (array_filter(array_map('trim', explode(',', $kos->fasilitas ?? ''))) as $fasilitas)
                <span class="fasilitas-chip reveal" data-delay="{{ $loop->index % 5 * 70 }}">
                    <i class="bi bi-check-circle" aria-hidden="true"></i>{{ $fasilitas }}
                </span>
            @endforeach
        </div>
    </div>
</section>

<section id="lokasi" class="section-tipis">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-4" id="kontak">
                <h2 class="judul-section reveal">Lokasi &amp; <span class="sorot">Kontak</span></h2>
                <p class="teks-redup reveal" data-delay="80">
                    <i class="bi bi-geo-alt me-2" aria-hidden="true"></i>
                    Jl. Cijawura Girang II No.7, Sekejati, Kec. Buahbatu, Kota Bandung, Jawa Barat 40286
                </p>
                <p class="reveal" data-delay="140">
                    <i class="bi bi-telephone me-2" aria-hidden="true"></i>
                    <a href="tel:08995486837">{{ $kos->kontak ?? '08995486837' }}</a>
                </p>
            </div>
            <div class="col-lg-8 reveal" data-delay="100">
                <iframe class="peta" title="Lokasi Arunika Kost di Bandung" src="https://www.google.com/maps?q=Jl.+Cijawura+Girang+II+No.7,+Sekejati,+Buahbatu,+Bandung&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>
@endsection

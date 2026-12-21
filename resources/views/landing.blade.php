@extends('layouts.app')

@section('title', 'Arunika Kost - Hunian Nyaman di Bandung')

@section('content')
@php
    $hargaMinTerpilih = (string) request('harga_min', '');
    $hargaMaksTerpilih = (string) request('harga_maks', '');
    $rentangTerpilih = '';

    if ($hargaMinTerpilih === '0' && $hargaMaksTerpilih === '999999') {
        $rentangTerpilih = '0-999999';
    } elseif ($hargaMinTerpilih === '1000000' && $hargaMaksTerpilih === '1500000') {
        $rentangTerpilih = '1000000-1500000';
    } elseif ($hargaMinTerpilih === '1500001' && $hargaMaksTerpilih === '2000000') {
        $rentangTerpilih = '1500001-2000000';
    } elseif ($hargaMinTerpilih === '2000001' && $hargaMaksTerpilih === '') {
        $rentangTerpilih = '2000001-';
    } elseif ($hargaMaksTerpilih !== '') {
        $rentangTerpilih = 'legacy:' . $hargaMaksTerpilih;
    }

    $fasilitasTerpilih = (string) request('fasilitas', '');
@endphp

<section class="hero">
    <div class="hero-foto" aria-hidden="true"></div>
    <div class="container hero-konten">
        <div class="hero-teks">
            <div class="row">
                <div class="col-lg-9">
                    <span class="hero-pill hero-masuk">
                        <i class="bi bi-geo-alt" aria-hidden="true"></i> Buahbatu, Bandung
                    </span>
                    <h1 class="hero-masuk">Temukan kamar ternyaman di Arunika Kost</h1>
                    <p class="hero-masuk ketiga">Hunian bersih, aman, dan strategis dengan harga yang jelas. Lihat kamar kosong dan pesan dengan mudah.</p>
                    <div class="d-flex flex-wrap gap-2 hero-masuk ketiga">
                        <a href="{{ route('home') }}#kamar" class="btn btn-aksen btn-lg">Lihat Kamar</a>
                        <a href="{{ route('home') }}#lokasi" class="btn btn-outline-kos btn-lg">Lihat Lokasi</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-cari">
            <div class="kotak-cari reveal">
                <form action="{{ route('home') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label" for="cariKata">Cari kamar</label>
                        <input id="cariKata" name="q" type="search" class="form-control" placeholder="Nomor atau kata kunci" value="{{ request('q') }}">
                    </div>
                    <div class="col-md-2">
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
                        <label class="form-label" for="cariRentangHarga">Rentang harga</label>
                        <select id="cariRentangHarga" name="rentang_harga" class="form-select">
                            <option value="" @selected($rentangTerpilih === '')>Semua harga</option>
                            <option value="0-999999" @selected($rentangTerpilih === '0-999999')>Di bawah Rp 1.000.000</option>
                            <option value="1000000-1500000" @selected($rentangTerpilih === '1000000-1500000')>Rp 1.000.000 - 1.500.000</option>
                            <option value="1500001-2000000" @selected($rentangTerpilih === '1500001-2000000')>Rp 1.500.000 - 2.000.000</option>
                            <option value="2000001-" @selected($rentangTerpilih === '2000001-')>Di atas Rp 2.000.000</option>
                            @if (str_starts_with($rentangTerpilih, 'legacy:'))
                                <option value="{{ $rentangTerpilih }}" selected>Hingga Rp {{ number_format((int) $hargaMaksTerpilih, 0, ',', '.') }}</option>
                            @endif
                        </select>
                        <input type="hidden" name="harga_min" id="cariHargaMin" value="{{ $hargaMinTerpilih }}">
                        <input type="hidden" name="harga_maks" id="cariHargaMaks" value="{{ $hargaMaksTerpilih }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" for="cariFasilitas">Fasilitas</label>
                        <select id="cariFasilitas" name="fasilitas" class="form-select">
                            <option value="">Semua</option>
                            <option value="AC" @selected($fasilitasTerpilih === 'AC')>AC</option>
                            <option value="Kamar mandi dalam" @selected($fasilitasTerpilih === 'Kamar mandi dalam')>Kamar mandi dalam</option>
                            <option value="Water heater" @selected($fasilitasTerpilih === 'Water heater')>Water heater</option>
                            <option value="Kipas angin" @selected($fasilitasTerpilih === 'Kipas angin')>Kipas angin</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button class="btn btn-kos" type="submit"><i class="bi bi-search me-1" aria-hidden="true"></i> Cari</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section section-tipis" id="kamar">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 reveal">
            <div>
                <h2 class="judul-section mb-2">Daftar Kamar</h2>
                <p class="teks-redup mb-0">Pilih kamar yang paling sesuai dengan kebutuhan Anda.</p>
            </div>
            <span class="status-badge"><i class="bi bi-list-check me-1" aria-hidden="true"></i> {{ $kamars->count() }} kamar ditemukan</span>
        </div>

        <div class="row g-4">
            @forelse ($kamars as $kamar)
                @php
                    $semuaFasilitas = array_values(array_filter(array_map('trim', explode(',', $kamar->fasilitas ?? '')), fn ($item) => $item !== ''));
                    $fasilitasTampil = array_slice($semuaFasilitas, 0, 4);
                    $sisaFasilitas = count($semuaFasilitas) - count($fasilitasTampil);
                @endphp
                <div class="col-md-6 col-lg-4 reveal">
                    <article class="kartu kartu-hover h-100 overflow-hidden">
                        <div class="bingkai-foto">
                            <button type="button" class="foto-trigger" data-bs-toggle="modal" data-bs-target="#modalFotoKamar" data-foto="{{ $kamar->foto_url }}" data-nomor="Kamar {{ $kamar->nomor }}" aria-label="Perbesar foto Kamar {{ $kamar->nomor }}">
                                @if ($kamar->foto_url)
                                    <img src="{{ $kamar->foto_url }}" alt="Foto Kamar {{ $kamar->nomor }} di Arunika Kost" loading="lazy">
                                @else
                                    <div class="foto-placeholder">
                                        <i class="bi bi-image" aria-hidden="true"></i>
                                        <span>Foto Kamar {{ $kamar->nomor }}</span>
                                    </div>
                                @endif
                            </button>
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h5 class="mb-0">Kamar {{ $kamar->nomor }}</h5>
                                <span class="status-badge status-{{ $kamar->status }}">{{ $kamar->status }}</span>
                            </div>
                            <p class="small teks-redup mb-2">{{ $kamar->tipe }} &middot; {{ $kamar->ukuran }} m²</p>
                            <p class="harga-kamar mb-3">Rp {{ number_format($kamar->harga, 0, ',', '.') }}</p>
                            <p class="small teks-redup mb-3">{{ $kamar->deskripsi }}</p>
                            <div class="d-flex flex-wrap gap-2 mb-4">
                                @foreach ($fasilitasTampil as $item)
                                    @php($unggulan = in_array(strtolower($item), ['ac', 'water heater'], true))
                                    <span class="kamar-chip {{ $unggulan ? 'chip-unggulan' : '' }}">
                                        @if ($unggulan)<i class="bi bi-stars me-1" aria-hidden="true"></i>@endif
                                        {{ $item }}
                                    </span>
                                @endforeach
                                @if ($sisaFasilitas > 0)
                                    <span class="kamar-chip chip-lain">+{{ $sisaFasilitas }} lagi</span>
                                @endif
                            </div>
                            @guest
                                <a href="{{ route('register') }}" class="btn btn-outline-kos mt-auto">Ajukan Sewa</a>
                            @else
                                @if (Auth::user()->role === 'calon_penyewa')
                                    <a href="{{ \Illuminate\Support\Facades\Route::has('calon.pengajuan.create') ? route('calon.pengajuan.create', ['kamar' => $kamar->id]) : route('dashboard') }}" class="btn btn-outline-kos mt-auto">Ajukan Sewa</a>
                                @else
                                    <a href="{{ route('dashboard') }}" class="btn btn-outline-kos mt-auto">Lihat Beranda</a>
                                @endif
                            @endguest
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 reveal">
                    <div class="kartu p-4 text-center">
                        <i class="bi bi-inbox fs-1 d-block mb-2" aria-hidden="true"></i>
                        <h5 class="mb-2">Belum ada kamar yang cocok</h5>
                        <p class="teks-redup mb-0">Coba ubah kata kunci, status, rentang harga, atau fasilitas yang Anda cari.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="section" id="keunggulan">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <h2 class="judul-section">Alasan memilih Arunika</h2>
            <p class="teks-redup mb-0">Dirancang untuk membuat urusan kos terasa lebih sederhana.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 reveal">
                <article class="kartu kartu-hover h-100 p-4">
                    <div class="fitur-ikon mb-3"><i class="bi bi-shield-check" aria-hidden="true"></i></div>
                    <h5 class="mb-2">Aman &amp; Tenang</h5>
                    <p class="teks-redup mb-0">Lingkungan hunian yang adem dan nyaman untuk istirahat setiap hari.</p>
                </article>
            </div>
            <div class="col-md-4 reveal">
                <article class="kartu kartu-hover h-100 p-4">
                    <div class="fitur-ikon mb-3"><i class="bi bi-cash-coin" aria-hidden="true"></i></div>
                    <h5 class="mb-2">Harga Transparan</h5>
                    <p class="teks-redup mb-0">Rincian harga dan fasilitas ditampilkan jelas sejak awal.</p>
                </article>
            </div>
            <div class="col-md-4 reveal">
                <article class="kartu kartu-hover h-100 p-4">
                    <div class="fitur-ikon mb-3"><i class="bi bi-lightning-charge" aria-hidden="true"></i></div>
                    <h5 class="mb-2">Proses Cepat</h5>
                    <p class="teks-redup mb-0">Cari, bandingkan, dan ajukan kamar favorit tanpa perlu bolak-balik.</p>
                </article>
            </div>
        </div>
    </div>
</section>

@guest
    <section class="section-tipis">
        <div class="container">
            <div class="banner-ajakan reveal d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                <div>
                    <h2 class="mb-2">Gabung Bersama Kami!</h2>
                    <p>Daftar sekarang untuk mengajukan kamar dan mengelola hunian Anda dalam satu tempat.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('register') }}" class="btn btn-aksen btn-lg btn-daftar-pasangan">Daftar Sekarang</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-kos btn-lg btn-masuk-pasangan">Sudah punya akun</a>
                </div>
            </div>
        </div>
    </section>
@endguest

<section class="section" id="mengapa">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
                <img src="{{ asset('images/gedung.jpg') }}" alt="Bangunan Arunika Kost" class="gambar-mengapa" loading="lazy">
            </div>
            <div class="col-lg-6 reveal">
                <h2 class="judul-section">Mengapa memilih Arunika Kost</h2>
                <p class="teks-redup">Kami memahami bahwa mencari kos bukan hanya soal harga. Kenyamanan, keamanan, dan kemudahan urusan sehari-hari sama pentingnya.</p>
                <div class="d-flex gap-3 mb-3">
                    <div class="fitur-ikon flex-shrink-0"><i class="bi bi-door-open" aria-hidden="true"></i></div>
                    <div>
                        <h5 class="mb-1">Kamar siap huni</h5>
                        <p class="teks-redup mb-0">Fasilitas dasar sudah tersedia sesuai tipe kamar.</p>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <div class="fitur-ikon flex-shrink-0"><i class="bi bi-person-check" aria-hidden="true"></i></div>
                    <div>
                        <h5 class="mb-1">Pengelolaan rapi</h5>
                        <p class="teks-redup mb-0">Data kamar, status, dan tagihan tercatat dengan jelas.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-tipis" id="fasilitas">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <h2 class="judul-section">Fasilitas Umum</h2>
            <p class="teks-redup mb-0">Pendukung kenyamanan harian semua penghuni.</p>
        </div>
        <div class="row g-3 justify-content-center">
            <div class="col-auto reveal"><span class="fasilitas-chip"><i class="bi bi-wifi" aria-hidden="true"></i> WiFi</span></div>
            <div class="col-auto reveal"><span class="fasilitas-chip"><i class="bi bi-shield-lock" aria-hidden="true"></i> Keamanan 24 jam</span></div>
            <div class="col-auto reveal"><span class="fasilitas-chip"><i class="bi bi-signpost-split" aria-hidden="true"></i> Akses transportasi</span></div>
            <div class="col-auto reveal"><span class="fasilitas-chip"><i class="bi bi-cart3" aria-hidden="true"></i> Dekat pasar</span></div>
        </div>
    </div>
</section>

<section class="section" id="lokasi">
    <div class="container">
        <div class="row g-5" id="kontak">
            <div class="col-lg-6 reveal">
                <h2 class="judul-section">Lokasi &amp; Kontak</h2>
                <p class="teks-redup">Arunika Kost berada di Jl. Cijawura Girang II No.7, Sekejati, Kec. Buahbatu, Kota Bandung, Jawa Barat 40286. Mudah dijangkau dari pusat kota dan area kampus.</p>
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="bi bi-geo-alt me-2" aria-hidden="true"></i>{{ $kos?->alamat ?? 'Jl. Cijawura Girang II No.7, Sekejati, Kec. Buahbatu, Kota Bandung, Jawa Barat 40286' }}</li>
                    <li class="mb-3"><i class="bi bi-telephone me-2" aria-hidden="true"></i><a href="tel:{{ $kos?->kontak ?? '08995486837' }}">{{ $kos?->kontak ?? '08995486837' }}</a></li>
                    <li class="mb-3"><i class="bi bi-envelope me-2" aria-hidden="true"></i>{{ $kos?->email ?? 'halo@arunikakost.example' }}</li>
                </ul>
                <p class="teks-redup mb-0">{{ $kos?->deskripsi ?? 'Arunika Kost menghadirkan hunian yang nyaman, aman, dan strategis di Buahbatu, Bandung.' }}</p>
            </div>
            <div class="col-lg-6 reveal">
                <iframe class="peta" title="Peta lokasi Arunika Kost" src="https://www.openstreetmap.org/export/embed.html?bbox=107.64396%2C-6.94905%2C107.65196%2C-6.94305&amp;layer=mapnik&amp;marker=-6.9460531%2C107.6479601" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalFotoKamar" tabindex="-1" aria-labelledby="judulModalFoto" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content kartu">
            <div class="modal-header">
                <h5 class="modal-title" id="judulModalFoto">Foto Kamar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <img id="gambarModalFoto" src="" alt="Foto kamar" class="modal-foto">
            </div>
        </div>
    </div>
</div>
@endsection

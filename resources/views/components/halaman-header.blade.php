@props(['judul', 'deskripsi'])
<section class="banner-dashboard">
    <div class="container">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3">
            <div>
                <h1 class="reveal mb-2">{{ $judul }}</h1>
                <p class="reveal mb-0" data-delay="90">{{ $deskripsi }}</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-kos align-self-md-start">Kembali ke Beranda</a>
        </div>
    </div>
</section>

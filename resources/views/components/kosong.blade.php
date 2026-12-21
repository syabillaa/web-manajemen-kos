@props(['ikon' => 'bi-inbox', 'judul' => 'Halaman ini belum diisi.', 'deskripsi' => 'Konten akan ditambahkan pada modul berikutnya.'])
<div class="kartu p-5 text-center">
    <div class="stat-ikon mx-auto mb-3"><i class="bi {{ $ikon }}" aria-hidden="true"></i></div>
    <h2 class="h5 mb-2">{{ $judul }}</h2>
    <p class="teks-redup mb-0">{{ $deskripsi }}</p>
</div>

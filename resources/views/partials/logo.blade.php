@php
    $adaLogoMalam = file_exists(public_path('images/logo-malam.png'));
    $kelasTambahan = $kelasTambahan ?? '';
    $kelasGambar = $kelasGambar ?? '';
@endphp
<span class="logo-plat {{ $adaLogoMalam ? 'logo-set--malam logo-plat--malam' : '' }} {{ $kelasTambahan }} d-inline-flex">
    <img src="{{ asset('images/logo.png') }}" alt="Arunika Kost" class="logo-gambar logo-terang {{ $kelasGambar }}">
    @if ($adaLogoMalam)
        <img src="{{ asset('images/logo-malam.png') }}" alt="Arunika Kost" class="logo-gambar logo-gelap {{ $kelasGambar }}">
    @endif
</span>

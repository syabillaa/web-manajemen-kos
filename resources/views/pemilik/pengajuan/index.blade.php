@extends('layouts.app')

@section('title', 'Persetujuan Sewa')

@section('content')
{{-- TODO modul B --}}
<x-halaman-header judul="Persetujuan Sewa" deskripsi="Setujui atau tolak pengajuan sewa." />
<div class="container section-tipis">
    <x-kosong ikon="bi-file-earmark-check" judul="Belum ada pengajuan yang perlu diputuskan." deskripsi="Daftar pengajuan sewa untuk disetujui atau ditolak akan muncul di sini." />
</div>
@endsection

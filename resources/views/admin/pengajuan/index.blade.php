@extends('layouts.app')

@section('title', 'Pengajuan Sewa')

@section('content')
{{-- TODO modul B --}}
<x-halaman-header judul="Pengajuan Sewa" deskripsi="Pantau pengajuan sewa dari calon penyewa." />
<div class="container section-tipis">
    <x-kosong ikon="bi-file-earmark-check" judul="Belum ada pengajuan sewa yang ditampilkan." deskripsi="Daftar pengajuan sewa akan muncul di sini setelah modul pengajuan dilengkapi." />
</div>
@endsection

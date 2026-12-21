@extends('layouts.app')

@section('title', 'Kelola Kamar')

@section('content')
{{-- TODO modul B --}}
<x-halaman-header judul="Kelola Kamar" deskripsi="Daftar kamar, harga, fasilitas, dan status." />
<div class="container section-tipis">
    <x-kosong ikon="bi-door-open" judul="Belum ada data kamar yang ditampilkan." deskripsi="Daftar kamar akan muncul di sini setelah modul kamar dilengkapi." />
</div>
@endsection

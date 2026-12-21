@extends('layouts.app')

@section('title', 'Pengajuan Saya')

@section('content')
{{-- TODO modul B --}}
<x-halaman-header judul="Pengajuan Saya" deskripsi="Pantau status pengajuan sewa Anda." />
<div class="container section-tipis">
    <x-kosong ikon="bi-file-earmark-text" judul="Anda belum memiliki pengajuan yang ditampilkan." deskripsi="Riwayat dan status pengajuan sewa Anda akan muncul di halaman ini." />
</div>
@endsection

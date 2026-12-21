@extends('layouts.app')

@section('title', 'Pengaduan')

@section('content')
{{-- TODO modul D --}}
<x-halaman-header judul="Pengaduan" deskripsi="Tanggapi pengaduan dan laporan kerusakan." />
<div class="container section-tipis">
    <x-kosong ikon="bi-chat-left-text" judul="Belum ada pengaduan yang ditampilkan." deskripsi="Daftar pengaduan dari penghuni akan muncul di sini untuk ditindaklanjuti." />
</div>
@endsection

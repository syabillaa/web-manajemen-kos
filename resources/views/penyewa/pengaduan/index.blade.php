@extends('layouts.app')

@section('title', 'Pengaduan Saya')

@section('content')
{{-- TODO modul D --}}
<x-halaman-header judul="Pengaduan Saya" deskripsi="Pantau pengaduan yang Anda kirim." />
<div class="container section-tipis">
    <x-kosong ikon="bi-chat-left-text" judul="Belum ada pengaduan yang ditampilkan." deskripsi="Pengaduan yang pernah Anda kirim beserta statusnya akan muncul di sini." />
</div>
@endsection

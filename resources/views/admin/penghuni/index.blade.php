@extends('layouts.app')

@section('title', 'Data Penghuni')

@section('content')
{{-- TODO modul C --}}
<x-halaman-header judul="Data Penghuni" deskripsi="Daftar penghuni, kamar, dan status sewa." />
<div class="container section-tipis">
    <x-kosong ikon="bi-people" judul="Belum ada data penghuni yang ditampilkan." deskripsi="Daftar penghuni beserta kamar dan status sewanya akan muncul di halaman ini." />
</div>
@endsection

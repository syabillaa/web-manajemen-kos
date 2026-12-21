@extends('layouts.app')

@section('title', 'Ajukan Sewa')

@section('content')
{{-- TODO modul B --}}
<x-halaman-header judul="Ajukan Sewa" deskripsi="Pilih kamar dan kirim pengajuan." />
<div class="container section-tipis">
    <x-kosong ikon="bi-send" judul="Form pengajuan sewa belum tersedia." deskripsi="Form untuk memilih kamar dan mengirim pengajuan sewa akan ditampilkan di sini." />
</div>
@endsection

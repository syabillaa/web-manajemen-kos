<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class TagihanController extends Controller
{
    /**
     * TODO modul C: lengkapi daftar tagihan/pembayaran (filter, verifikasi bukti, riwayat).
     * Penanggung jawab: C.
     */
    public function index()
    {
        return view('admin.tagihan.index', [
            'judul' => 'Tagihan dan Pembayaran',
            'deskripsi' => 'Kelola tagihan, verifikasi bukti, dan riwayat pembayaran.',
        ]);
    }

    /**
     * TODO modul C: lengkapi form buat tagihan manual (pilih penghuni, nominal, jatuh tempo).
     * Penanggung jawab: C.
     */
    public function create()
    {
        return view('admin.tagihan.create', [
            'judul' => 'Buat Tagihan',
            'deskripsi' => 'Buat tagihan manual untuk penghuni.',
        ]);
    }
}

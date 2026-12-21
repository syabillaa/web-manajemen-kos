<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class PenghuniController extends Controller
{
    /**
     * TODO modul C: lengkapi daftar penghuni (data penghuni, kamar, status sewa, aksi).
     * Penanggung jawab: C.
     */
    public function index()
    {
        return view('admin.penghuni.index', [
            'judul' => 'Data Penghuni',
            'deskripsi' => 'Daftar penghuni, kamar, dan status sewa.',
        ]);
    }

    /**
     * TODO modul C: lengkapi form daftarkan penyewa (buat akun, pilih kamar, set penghuni).
     * Penanggung jawab: C.
     */
    public function create()
    {
        return view('admin.penghuni.create', [
            'judul' => 'Daftarkan Penyewa',
            'deskripsi' => 'Daftarkan penyewa baru dan buat akunnya.',
        ]);
    }
}

<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;

class PengaduanController extends Controller
{
    /**
     * TODO modul D: lengkapi daftar pengaduan penyewa (status, riwayat).
     * Penanggung jawab: D.
     */
    public function index()
    {
        return view('penyewa.pengaduan.index', [
            'judul' => 'Pengaduan Saya',
            'deskripsi' => 'Pantau pengaduan yang Anda kirim.',
        ]);
    }

    /**
     * TODO modul D: lengkapi form buat pengaduan (judul, isi, kirim).
     * Penanggung jawab: D.
     */
    public function create()
    {
        return view('penyewa.pengaduan.create', [
            'judul' => 'Buat Pengaduan',
            'deskripsi' => 'Laporkan keluhan atau kerusakan.',
        ]);
    }
}

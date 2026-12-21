<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;

class TagihanController extends Controller
{
    /**
     * TODO modul C: lengkapi tagihan penyewa (daftar tagihan, unggah bukti, riwayat pembayaran).
     * Penanggung jawab: C.
     */
    public function index()
    {
        return view('penyewa.tagihan.index', [
            'judul' => 'Tagihan Saya',
            'deskripsi' => 'Lihat tagihan, unggah bukti, dan riwayat pembayaran.',
        ]);
    }
}

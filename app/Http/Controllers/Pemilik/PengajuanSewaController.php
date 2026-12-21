<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;

class PengajuanSewaController extends Controller
{
    /**
     * TODO modul B: lengkapi persetujuan pengajuan sewa (setujui/tolak, alasan, ubah status).
     * Penanggung jawab: B.
     */
    public function index()
    {
        return view('pemilik.pengajuan.index', [
            'judul' => 'Persetujuan Sewa',
            'deskripsi' => 'Setujui atau tolak pengajuan sewa.',
        ]);
    }
}

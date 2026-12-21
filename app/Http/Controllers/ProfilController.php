<?php

namespace App\Http\Controllers;

class ProfilController extends Controller
{
    /**
     * TODO modul D: lengkapi halaman profil (ubah data diri dan password).
     * Penanggung jawab: D.
     */
    public function edit()
    {
        return view('umum.profil.edit', [
            'judul' => 'Profil',
            'deskripsi' => 'Ubah data diri dan password.',
        ]);
    }
}

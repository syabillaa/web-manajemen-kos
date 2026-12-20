<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $stat = null;
        $penghuni = null;
        $tagihan = null;
        $pengajuan = null;

        if (in_array($user->role, ['admin', 'pemilik'], true)) {
            $stat = [
                'Total kamar' => Kamar::count(),
                'Kamar tersedia' => Kamar::where('status', 'tersedia')->count(),
                'Kamar terisi' => Kamar::where('status', 'terisi')->count(),
                'Penghuni aktif' => DB::table('penghunis')->where('status', 'aktif')->count(),
                'Tagihan belum dibayar' => DB::table('tagihans')->whereIn('status', ['belum_dibayar', 'terlambat'])->count(),
                'Menunggu verifikasi' => DB::table('tagihans')->where('status', 'menunggu_verifikasi')->count(),
                'Pengaduan baru' => DB::table('pengaduans')->where('status', 'diajukan')->count(),
                'Pengajuan sewa menunggu' => DB::table('pengajuan_sewas')->where('status', 'menunggu')->count(),
            ];
        } elseif ($user->role === 'penyewa') {
            $penghuni = DB::table('penghunis')
                ->join('kamars', 'kamars.id', '=', 'penghunis.kamar_id')
                ->where('penghunis.user_id', $user->id)
                ->where('penghunis.status', 'aktif')
                ->select('penghunis.*', 'kamars.nomor as kamar_nomor')
                ->first();

            if ($penghuni) {
                $tagihan = DB::table('tagihans')
                    ->where('penghuni_id', $penghuni->id)
                    ->whereIn('status', ['belum_dibayar', 'terlambat', 'menunggu_verifikasi'])
                    ->orderBy('jatuh_tempo')
                    ->first();
            }
        } else {
            $pengajuan = DB::table('pengajuan_sewas')
                ->join('kamars', 'kamars.id', '=', 'pengajuan_sewas.kamar_id')
                ->where('pengajuan_sewas.user_id', $user->id)
                ->orderByDesc('pengajuan_sewas.id')
                ->select('pengajuan_sewas.*', 'kamars.nomor as kamar_nomor')
                ->first();
        }

        return view('dashboard', compact('user', 'stat', 'penghuni', 'tagihan', 'pengajuan'));
    }
}
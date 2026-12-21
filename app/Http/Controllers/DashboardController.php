<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Support\MenuNavigasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $stat = null;
        $perluTindakan = null;
        $pengumumans = collect();
        $penghuni = null;
        $tagihan = null;
        $pengaduan = null;
        $pengajuan = null;

        $pintasan = MenuNavigasi::pintasan($user->role);

        if (in_array($user->role, ['admin', 'pemilik'], true)) {
            $stat = [
                'Total kamar' => Schema::hasTable('kamars') ? Kamar::count() : 0,
                'Kamar tersedia' => Schema::hasTable('kamars') ? Kamar::where('status', 'tersedia')->count() : 0,
                'Kamar terisi' => Schema::hasTable('kamars') ? Kamar::where('status', 'terisi')->count() : 0,
                'Penghuni aktif' => Schema::hasTable('penghunis') ? DB::table('penghunis')->where('status', 'aktif')->count() : 0,
                'Tagihan belum dibayar' => Schema::hasTable('tagihans') ? DB::table('tagihans')->whereIn('status', ['belum_dibayar', 'terlambat'])->count() : 0,
                'Menunggu verifikasi' => Schema::hasTable('tagihans') ? DB::table('tagihans')->where('status', 'menunggu_verifikasi')->count() : 0,
                'Pengaduan baru' => Schema::hasTable('pengaduans') ? DB::table('pengaduans')->where('status', 'diajukan')->count() : 0,
                'Pengajuan sewa menunggu' => Schema::hasTable('pengajuan_sewas') ? DB::table('pengajuan_sewas')->where('status', 'menunggu')->count() : 0,
            ];

            $perluTindakan = [
                ['label' => 'Tagihan menunggu verifikasi', 'nilai' => $stat['Menunggu verifikasi'], 'ikon' => 'bi-hourglass-split'],
                ['label' => 'Pengajuan sewa menunggu', 'nilai' => $stat['Pengajuan sewa menunggu'], 'ikon' => 'bi-file-earmark-check'],
                ['label' => 'Pengaduan baru', 'nilai' => $stat['Pengaduan baru'], 'ikon' => 'bi-chat-left-text'],
            ];

            $pengumumans = $this->ambilPengumuman(false);
        } elseif ($user->role === 'penyewa') {
            if (Schema::hasTable('penghunis')) {
                $penghuni = DB::table('penghunis')
                    ->join('kamars', 'kamars.id', '=', 'penghunis.kamar_id')
                    ->where('penghunis.user_id', $user->id)
                    ->where('penghunis.status', 'aktif')
                    ->select('penghunis.*', 'kamars.nomor as kamar_nomor')
                    ->first();

                if ($penghuni && Schema::hasTable('tagihans')) {
                    $tagihan = DB::table('tagihans')
                        ->where('penghuni_id', $penghuni->id)
                        ->whereIn('status', ['belum_dibayar', 'terlambat', 'menunggu_verifikasi'])
                        ->orderBy('jatuh_tempo')
                        ->first();
                }
            }

            if (Schema::hasTable('pengaduans')) {
                $pengaduan = DB::table('pengaduans')
                    ->where('user_id', $user->id)
                    ->orderByDesc('id')
                    ->select('id', 'judul', 'status', 'created_at')
                    ->first();
            }

            $pengumumans = $this->ambilPengumuman(true);
        } else {
            if (Schema::hasTable('pengajuan_sewas')) {
                $pengajuan = DB::table('pengajuan_sewas')
                    ->join('kamars', 'kamars.id', '=', 'pengajuan_sewas.kamar_id')
                    ->where('pengajuan_sewas.user_id', $user->id)
                    ->orderByDesc('pengajuan_sewas.id')
                    ->select('pengajuan_sewas.*', 'kamars.nomor as kamar_nomor')
                    ->first();
            }
        }

        return view('dashboard', compact('user', 'stat', 'perluTindakan', 'pengumumans', 'penghuni', 'tagihan', 'pengaduan', 'pengajuan', 'pintasan'));
    }

    private function ambilPengumuman(bool $hanyaAktif)
    {
        if (! Schema::hasTable('pengumumans')) {
            return collect();
        }

        $query = DB::table('pengumumans')->orderByDesc('id')->limit(3);

        if ($hanyaAktif) {
            $query->where('status', 'aktif');
            $query->where(function ($q): void {
                $q->whereNull('tgl_tayang')->orWhereDate('tgl_tayang', '<=', now()->toDateString());
            });
            $query->where(function ($q): void {
                $q->whereNull('tgl_berakhir')->orWhereDate('tgl_berakhir', '>=', now()->toDateString());
            });
        }

        return $query->get(['id', 'judul', 'isi', 'kategori', 'penting', 'tgl_tayang', 'created_at']);
    }
}

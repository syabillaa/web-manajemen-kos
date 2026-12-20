<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Kos;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun contoh (password semuanya: password)
        User::create(['name' => 'Pemilik Kos', 'email' => 'pemilik@kos.test', 'no_hp' => '081200000001', 'password' => 'password', 'role' => 'pemilik', 'status_akun' => 'aktif', 'must_change_password' => false]);
        User::create(['name' => 'Admin Kos', 'email' => 'admin@kos.test', 'no_hp' => '081200000002', 'password' => 'password', 'role' => 'admin', 'status_akun' => 'aktif', 'must_change_password' => false]);
        $penyewa = User::create(['name' => 'Rina Penyewa', 'email' => 'rina@kos.test', 'no_hp' => '081200000003', 'password' => 'password', 'role' => 'penyewa', 'status_akun' => 'aktif', 'must_change_password' => false]);
        User::create(['name' => 'Sari Calon Penyewa', 'email' => 'sari@kos.test', 'no_hp' => '081200000004', 'password' => 'password', 'role' => 'calon_penyewa', 'status_akun' => 'aktif', 'must_change_password' => false]);

        $kos = Kos::create([
            'nama' => 'Arunika Kost',
            'jenis' => 'campur',
            'alamat' => 'Jl. Cijawura Girang II No.7, Sekejati, Kec. Buahbatu, Kota Bandung, Jawa Barat 40286',
            'deskripsi' => 'Arunika Kost menghadirkan hunian yang nyaman, aman, dan strategis di Buahbatu, Bandung. Lihat kamar, ajukan sewa, dan kelola tagihan lewat satu website.',
            'kontak' => '08995486837',
            'fasilitas' => 'WiFi, Dapur bersama, Parkir motor, CCTV 24 jam, Kamar mandi dalam',
            'peraturan' => 'Tamu maksimal pukul 21.00. Jaga kebersihan bersama.',
        ]);

        $kamars = [];
        $daftar = [
            ['101', 'tersedia'],
            ['102', 'terisi'],
            ['103', 'tersedia'],
            ['104', 'dipesan'],
            ['105', 'perbaikan'],
            ['106', 'tersedia'],
        ];

        foreach ($daftar as [$nomor, $status]) {
            $kamars[$nomor] = Kamar::create([
                'kos_id' => $kos->id,
                'nomor' => $nomor,
                'tipe' => 'Standar',
                'ukuran' => 9,
                'harga' => 1200000,
                'deskripsi' => 'Kamar nyaman dengan ventilasi baik.',
                'fasilitas' => 'Kasur, Lemari, Meja, Kamar mandi dalam, WiFi',
                'status' => $status,
            ]);
        }

        // Rina menghuni kamar 102 dan punya satu tagihan
        $penghuniId = DB::table('penghunis')->insertGetId([
            'user_id' => $penyewa->id,
            'kamar_id' => $kamars['102']->id,
            'nama' => 'Rina Penyewa',
            'tgl_mulai' => now()->subMonths(2)->toDateString(),
            'harga_sewa' => 1200000,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('tagihans')->insert([
            'penghuni_id' => $penghuniId,
            'nomor' => 'INV-0001',
            'periode' => now()->format('Y-m'),
            'jenis' => 'sewa',
            'total' => 1200000,
            'jatuh_tempo' => now()->addDays(7)->toDateString(),
            'status' => 'belum_dibayar',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

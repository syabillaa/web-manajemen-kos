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
        $baru = User::create(['name' => 'Bagas Penyewa Baru', 'email' => 'baru@kos.test', 'no_hp' => '081200000005', 'password' => 'password', 'role' => 'penyewa', 'status_akun' => 'aktif', 'must_change_password' => true]);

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
            ['101', 'Standar', 9, 1200000, 'tersedia', 'Kamar standar yang rapi dan berventilasi baik, cocok untuk hunian harian.', 'Kasur, Lemari, Meja belajar, Kipas angin, Kamar mandi dalam, WiFi'],
            ['102', 'Ekonomi', 8, 950000, 'terisi', 'Kamar ekonomi dengan fasilitas dasar yang memadai untuk kebutuhan sehari-hari.', 'Kasur, Lemari, Meja belajar, Kipas angin, Kamar mandi luar, WiFi'],
            ['103', 'Deluxe AC', 12, 1750000, 'tersedia', 'Kamar deluxe yang lebih lega dengan AC dan air panas untuk kenyamanan ekstra.', 'Kasur, Lemari, Meja kerja, AC, Water heater, Kamar mandi dalam, WiFi'],
            ['104', 'Standar AC', 10, 1500000, 'dipesan', 'Kamar standar ber-AC dengan area kerja yang nyaman untuk belajar atau bekerja.', 'Kasur, Lemari, Meja belajar, AC, Kamar mandi dalam, WiFi'],
            ['105', 'Ekonomi', 8, 900000, 'perbaikan', 'Kamar ekonomi yang sedang dalam perbaikan dan segera tersedia kembali.', 'Kasur, Lemari, Kipas angin, Kamar mandi luar'],
            ['106', 'Premium', 15, 2100000, 'tersedia', 'Kamar premium paling luas dengan balkon pribadi dan fasilitas lengkap.', 'Kasur, Lemari besar, Meja kerja, AC, Water heater, Kamar mandi dalam, Balkon, WiFi'],
        ];

        foreach ($daftar as [$nomor, $tipe, $ukuran, $harga, $status, $deskripsi, $fasilitasKamar]) {
            $foto = null;

            foreach (glob(public_path("images/kamar/kamar-{$nomor}.*")) ?: [] as $file) {
                if (is_file($file)) {
                    $foto = 'images/kamar/'.basename($file);

                    break;
                }
            }

            $kamars[$nomor] = Kamar::create([
                'kos_id' => $kos->id,
                'nomor' => $nomor,
                'tipe' => $tipe,
                'ukuran' => $ukuran,
                'harga' => $harga,
                'deskripsi' => $deskripsi,
                'fasilitas' => $fasilitasKamar,
                'status' => $status,
                'foto' => $foto,
            ]);
        }

        DB::table('penghunis')->insert([
            'user_id' => $baru->id,
            'kamar_id' => $kamars['104']->id,
            'nama' => 'Bagas Penyewa Baru',
            'tgl_mulai' => now()->toDateString(),
            'harga_sewa' => $kamars['104']->harga,
            'status' => 'menunggu_aktivasi',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Rina menghuni kamar 102 dan punya satu tagihan
        $penghuniId = DB::table('penghunis')->insertGetId([
            'user_id' => $penyewa->id,
            'kamar_id' => $kamars['102']->id,
            'nama' => 'Rina Penyewa',
            'tgl_mulai' => now()->subMonths(2)->toDateString(),
            'harga_sewa' => 950000,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('tagihans')->insert([
            'penghuni_id' => $penghuniId,
            'nomor' => 'INV-0001',
            'periode' => now()->format('Y-m'),
            'jenis' => 'sewa',
            'total' => 950000,
            'jatuh_tempo' => now()->addDays(7)->toDateString(),
            'status' => 'belum_dibayar',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

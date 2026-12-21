<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PenghuniModuleTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function buatAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Admin Kos',
            'role' => 'admin',
            'status_akun' => 'aktif',
            'must_change_password' => false,
        ]);
    }

    private function buatPemilik(): User
    {
        return User::factory()->create([
            'name' => 'Pemilik Kos',
            'role' => 'pemilik',
            'status_akun' => 'aktif',
            'must_change_password' => false,
        ]);
    }

    private function buatPenyewa(): User
    {
        return User::factory()->create([
            'name' => 'Penyewa Kos',
            'role' => 'penyewa',
            'status_akun' => 'aktif',
            'must_change_password' => false,
        ]);
    }

    private function buatKamar(string $status = 'tersedia', string $nomor = '101'): Kamar
    {
        $kos = Kos::create([
            'nama' => 'Arunika Kost',
            'jenis' => 'campur',
            'alamat' => 'Bandung',
            'deskripsi' => 'Tes',
            'kontak' => '0899',
        ]);

        return Kamar::create([
            'kos_id' => $kos->id,
            'nomor' => $nomor,
            'tipe' => 'Standar',
            'ukuran' => 10,
            'harga' => 1500000,
            'status' => $status,
            'deskripsi' => 'Tes',
            'fasilitas' => 'AC',
        ]);
    }

    private function buatDataPenyewa(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Penyewa Baru',
            'no_hp' => '081299990001',
            'email' => 'penyewa-baru@kos.test',
            'no_identitas' => 'ID-BARU-001',
            'alamat_asal' => 'Bandung',
            'kontak_darurat' => 'Ibu Sari 081200000000',
            'kamar_id' => null,
            'tgl_mulai' => now()->toDateString(),
            'harga_sewa' => 1500000,
        ], $overrides);
    }

    private function buatPenghuni(User $user, Kamar $kamar, string $status, string $noIdentitas, array $overrides = []): Penghuni
    {
        return Penghuni::create(array_merge([
            'user_id' => $user->id,
            'kamar_id' => $kamar->id,
            'nama' => $user->name,
            'no_identitas' => $noIdentitas,
            'alamat_asal' => 'Bandung',
            'kontak_darurat' => 'Kontak darurat',
            'tgl_mulai' => now()->toDateString(),
            'harga_sewa' => 1500000,
            'status' => $status,
        ], $overrides));
    }

    public function test_admin_dapat_mendaftarkan_penyewa_dalam_transaksi_dan_password_tampil_sekali(): void
    {
        $admin = $this->buatAdmin();
        $kamar = $this->buatKamar('tersedia', '201');

        $respons = $this->actingAs($admin)->post(route('admin.penghuni.store'), $this->buatDataPenyewa([
            'nama' => 'Andi Pratama',
            'email' => 'andi@kos.test',
            'no_hp' => '081234567890',
            'no_identitas' => 'ID-ANDI-001',
            'kamar_id' => $kamar->id,
        ]));

        $respons->assertRedirect(route('admin.penghuni.index'))
            ->assertSessionHas('sukses')
            ->assertSessionHas('password_sementara');

        $passwordSementara = $respons->getSession()->get('password_sementara');
        $user = User::where('email', 'andi@kos.test')->firstOrFail();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Andi Pratama',
            'no_hp' => '081234567890',
            'role' => 'penyewa',
            'status_akun' => 'aktif',
            'must_change_password' => 1,
        ]);
        $this->assertTrue(Hash::check($passwordSementara, $user->password));
        $this->assertDatabaseHas('penghunis', [
            'user_id' => $user->id,
            'kamar_id' => $kamar->id,
            'nama' => 'Andi Pratama',
            'no_identitas' => 'ID-ANDI-001',
            'alamat_asal' => 'Bandung',
            'kontak_darurat' => 'Ibu Sari 081200000000',
            'harga_sewa' => 1500000,
            'status' => 'menunggu_aktivasi',
        ]);
        $this->assertDatabaseHas('kamars', ['id' => $kamar->id, 'status' => 'dipesan']);

        $this->get(route('admin.penghuni.index'))
            ->assertOk()
            ->assertSee($passwordSementara, false);

        $this->get(route('admin.penghuni.index'))
            ->assertOk()
            ->assertDontSee($passwordSementara, false);
    }

    public function test_validasi_pendaftaran_menolak_data_tidak_valid(): void
    {
        $admin = $this->buatAdmin();
        $kamarTersedia = $this->buatKamar('tersedia', '301');
        $kamarDipesan = $this->buatKamar('dipesan', '302');

        $userLama = User::factory()->create([
            'email' => 'sudah@kos.test',
            'no_hp' => '081111111111',
            'role' => 'penyewa',
            'status_akun' => 'aktif',
            'must_change_password' => false,
        ]);
        $penghuniLama = $this->buatPenghuni($userLama, $kamarTersedia, 'aktif', 'ID-SUDAH-001');
        $jumlahUser = User::count();

        $this->actingAs($admin)
            ->from(route('admin.penghuni.create'))
            ->post(route('admin.penghuni.store'), $this->buatDataPenyewa([
                'nama' => '',
                'no_hp' => '081111111111',
                'email' => 'sudah@kos.test',
                'no_identitas' => 'ID-SUDAH-001',
                'alamat_asal' => '',
                'kontak_darurat' => '',
                'kamar_id' => $kamarDipesan->id,
                'tgl_mulai' => 'bukan-tanggal',
                'harga_sewa' => 0,
            ]))
            ->assertRedirect(route('admin.penghuni.create'))
            ->assertSessionHasErrors([
                'nama',
                'no_hp',
                'email',
                'no_identitas',
                'alamat_asal',
                'kontak_darurat',
                'kamar_id',
                'tgl_mulai',
                'harga_sewa',
            ]);

        $this->assertSame($jumlahUser, User::count());
        $this->assertDatabaseHas('penghunis', ['id' => $penghuniLama->id, 'status' => 'aktif']);
        $this->assertDatabaseHas('kamars', ['id' => $kamarTersedia->id, 'status' => 'tersedia']);
    }

    public function test_hak_akses_pemilik_hanya_melihat_dan_penyewa_tidak_bisa_mengakses_modul(): void
    {
        $admin = $this->buatAdmin();
        $pemilik = $this->buatPemilik();
        $penyewa = $this->buatPenyewa();
        $kamar = $this->buatKamar('tersedia', '401');
        $penghuni = $this->buatPenghuni($penyewa, $kamar, 'menunggu_aktivasi', 'ID-HAK-001');
        $dataBaru = $this->buatDataPenyewa([
            'email' => 'tidak-boleh@kos.test',
            'no_hp' => '081288880001',
            'no_identitas' => 'ID-TIDAK-BOLEH-001',
            'kamar_id' => $kamar->id,
        ]);

        $this->actingAs($pemilik)->get(route('admin.penghuni.index'))->assertOk();
        $this->actingAs($pemilik)->get(route('admin.penghuni.show', $penghuni))->assertOk()->assertSee('ID-HAK-001');
        $this->actingAs($pemilik)->get(route('admin.penghuni.create'))->assertForbidden();
        $this->actingAs($pemilik)->post(route('admin.penghuni.store'), $dataBaru)->assertForbidden();
        $this->actingAs($pemilik)->post(route('admin.penghuni.reset-password', $penghuni))->assertForbidden();
        $this->actingAs($pemilik)->post(route('admin.penghuni.akhiri', $penghuni), ['tgl_selesai' => now()->toDateString()])->assertForbidden();
        $this->actingAs($penyewa)->get(route('admin.penghuni.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.penghuni.create'))->assertOk();

        $this->assertDatabaseMissing('users', ['email' => 'tidak-boleh@kos.test']);
    }

    public function test_daftar_pencarian_status_dan_detail_penghuni(): void
    {
        $admin = $this->buatAdmin();
        $kamarAndi = $this->buatKamar('terisi', '501');
        $kamarBudi = $this->buatKamar('dipesan', '502');
        $kamarSari = $this->buatKamar('tersedia', '503');

        $userAndi = User::factory()->create(['name' => 'Andi Unik', 'role' => 'penyewa', 'status_akun' => 'aktif', 'must_change_password' => false]);
        $userBudi = User::factory()->create(['name' => 'Budi Unik', 'role' => 'penyewa', 'status_akun' => 'aktif', 'must_change_password' => false]);
        $userSari = User::factory()->create(['name' => 'Sari Unik', 'role' => 'penyewa', 'status_akun' => 'nonaktif', 'must_change_password' => false]);

        $this->buatPenghuni($userAndi, $kamarAndi, 'aktif', 'ID-ANDI-777', ['nama' => 'Andi Unik']);
        $budi = $this->buatPenghuni($userBudi, $kamarBudi, 'menunggu_aktivasi', 'ID-BUDI-888', ['nama' => 'Budi Unik']);
        $this->buatPenghuni($userSari, $kamarSari, 'selesai', 'ID-SARI-999', ['nama' => 'Sari Unik']);

        $this->actingAs($admin)
            ->get(route('admin.penghuni.index', ['q' => 'Andi Unik']))
            ->assertOk()
            ->assertSee('Andi Unik')
            ->assertDontSee('Budi Unik');

        $this->actingAs($admin)
            ->get(route('admin.penghuni.index', ['status' => 'menunggu_aktivasi']))
            ->assertOk()
            ->assertSee('Budi Unik')
            ->assertDontSee('Andi Unik');

        $this->actingAs($admin)
            ->get(route('admin.penghuni.show', $budi))
            ->assertOk()
            ->assertSee('ID-BUDI-888')
            ->assertSee('Kamar 502')
            ->assertSee('Menunggu aktivasi');
    }

    public function test_reset_password_sementara_hanya_untuk_penghuni_menunggu_aktivasi(): void
    {
        $admin = $this->buatAdmin();
        $kamarMenunggu = $this->buatKamar('dipesan', '601');
        $kamarAktif = $this->buatKamar('terisi', '602');

        $userMenunggu = User::factory()->create([
            'role' => 'penyewa',
            'status_akun' => 'aktif',
            'must_change_password' => true,
            'password' => 'password',
        ]);
        $menunggu = $this->buatPenghuni($userMenunggu, $kamarMenunggu, 'menunggu_aktivasi', 'ID-RESET-001');
        $passwordLama = $userMenunggu->fresh()->password;

        $respons = $this->actingAs($admin)
            ->post(route('admin.penghuni.reset-password', $menunggu))
            ->assertRedirect(route('admin.penghuni.index'))
            ->assertSessionHas('sukses')
            ->assertSessionHas('password_sementara');

        $passwordSementara = $respons->getSession()->get('password_sementara');
        $userMenunggu->refresh();

        $this->assertNotSame($passwordLama, $userMenunggu->password);
        $this->assertTrue(Hash::check($passwordSementara, $userMenunggu->password));
        $this->assertTrue($userMenunggu->must_change_password);
        $this->assertDatabaseHas('penghunis', ['id' => $menunggu->id, 'status' => 'menunggu_aktivasi']);

        $this->get(route('admin.penghuni.index'))->assertOk();

        $userAktif = User::factory()->create([
            'role' => 'penyewa',
            'status_akun' => 'aktif',
            'must_change_password' => false,
            'password' => 'password',
        ]);
        $aktif = $this->buatPenghuni($userAktif, $kamarAktif, 'aktif', 'ID-RESET-002');

        $this->actingAs($admin)
            ->from(route('admin.penghuni.index'))
            ->post(route('admin.penghuni.reset-password', $aktif))
            ->assertRedirect(route('admin.penghuni.index'))
            ->assertSessionHas('error')
            ->assertSessionMissing('password_sementara');

        $this->assertTrue(Hash::check('password', $userAktif->fresh()->password));
    }

    public function test_akhiri_sewa_menolak_tagihan_belum_lunas_dan_membebaskan_kamar_jika_bersih(): void
    {
        $admin = $this->buatAdmin();
        $kamar = $this->buatKamar('terisi', '701');
        $user = User::factory()->create([
            'role' => 'penyewa',
            'status_akun' => 'aktif',
            'must_change_password' => false,
            'password' => 'password',
        ]);
        $penghuni = $this->buatPenghuni($user, $kamar, 'aktif', 'ID-AKHIR-001', [
            'tgl_mulai' => '2026-01-01',
        ]);

        DB::table('tagihans')->insert([
            'penghuni_id' => $penghuni->id,
            'nomor' => 'INV-TES-001',
            'periode' => '2026-01',
            'jenis' => 'sewa',
            'total' => 1500000,
            'jatuh_tempo' => '2026-01-31',
            'status' => 'belum_dibayar',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->from(route('admin.penghuni.show', $penghuni))
            ->post(route('admin.penghuni.akhiri', $penghuni), ['tgl_selesai' => '2025-12-31'])
            ->assertRedirect(route('admin.penghuni.show', $penghuni))
            ->assertSessionHasErrors('tgl_selesai');

        $this->actingAs($admin)
            ->from(route('admin.penghuni.show', $penghuni))
            ->post(route('admin.penghuni.akhiri', $penghuni), ['tgl_selesai' => ''])
            ->assertSessionHasErrors('tgl_selesai');

        $this->actingAs($admin)
            ->from(route('admin.penghuni.show', $penghuni))
            ->post(route('admin.penghuni.akhiri', $penghuni), ['tgl_selesai' => '2026-02-01'])
            ->assertRedirect(route('admin.penghuni.show', $penghuni))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('penghunis', ['id' => $penghuni->id, 'status' => 'aktif', 'tgl_selesai' => null]);
        $this->assertDatabaseHas('kamars', ['id' => $kamar->id, 'status' => 'terisi']);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'status_akun' => 'aktif']);

        DB::table('tagihans')->where('penghuni_id', $penghuni->id)->update(['status' => 'lunas']);

        $this->actingAs($admin)
            ->post(route('admin.penghuni.akhiri', $penghuni), ['tgl_selesai' => '2026-02-01'])
            ->assertRedirect(route('admin.penghuni.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('penghunis', ['id' => $penghuni->id, 'status' => 'selesai']);
        $this->assertSame('2026-02-01', $penghuni->fresh()->tgl_selesai->toDateString());
        $this->assertDatabaseHas('kamars', ['id' => $kamar->id, 'status' => 'tersedia']);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'status_akun' => 'nonaktif']);

        $this->post(route('logout'));
        $this->from(route('login'))
            ->post(route('login.proses'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
    }
}

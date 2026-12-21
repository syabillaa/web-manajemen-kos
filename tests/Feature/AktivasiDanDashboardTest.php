<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kos;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AktivasiDanDashboardTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_dengan_must_change_password_dialihkan_ke_aktivasi(): void
    {
        $user = User::factory()->create([
            'role' => 'penyewa',
            'status_akun' => 'aktif',
            'must_change_password' => true,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('aktivasi'));
    }

    public function test_aktivasi_gagal_untuk_password_pendek_tidak_cocok_atau_sama_dengan_lama(): void
    {
        $user = User::factory()->create([
            'role' => 'penyewa',
            'status_akun' => 'aktif',
            'must_change_password' => true,
            'password' => 'password',
        ]);

        $this->actingAs($user)
            ->from(route('aktivasi'))
            ->post(route('aktivasi.simpan'), [
                'password' => 'pendek',
                'password_confirmation' => 'pendek',
            ])
            ->assertRedirect(route('aktivasi'))
            ->assertSessionHasErrors('password');

        $this->actingAs($user)
            ->from(route('aktivasi'))
            ->post(route('aktivasi.simpan'), [
                'password' => 'passwordbaru',
                'password_confirmation' => 'berbeda123',
            ])
            ->assertRedirect(route('aktivasi'))
            ->assertSessionHasErrors('password');

        $this->actingAs($user)
            ->from(route('aktivasi'))
            ->post(route('aktivasi.simpan'), [
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertRedirect(route('aktivasi'))
            ->assertSessionHasErrors('password');

        $this->assertTrue($user->fresh()->must_change_password);
    }

    public function test_aktivasi_berhasil_mengaktifkan_penghuni_kamar_dan_membuat_tagihan(): void
    {
        $kos = Kos::create([
            'nama' => 'Arunika Kost',
            'jenis' => 'campur',
            'alamat' => 'Bandung',
            'deskripsi' => 'Tes',
            'kontak' => '0899',
        ]);

        $kamar = Kamar::create([
            'kos_id' => $kos->id,
            'nomor' => '104',
            'tipe' => 'Standar',
            'ukuran' => 10,
            'harga' => 1500000,
            'status' => 'dipesan',
            'deskripsi' => 'Tes',
            'fasilitas' => 'AC',
        ]);

        $user = User::factory()->create([
            'role' => 'penyewa',
            'status_akun' => 'aktif',
            'must_change_password' => true,
            'password' => 'password',
        ]);

        $penghuniId = DB::table('penghunis')->insertGetId([
            'user_id' => $user->id,
            'kamar_id' => $kamar->id,
            'nama' => 'Bagas',
            'tgl_mulai' => now()->toDateString(),
            'harga_sewa' => 1500000,
            'status' => 'menunggu_aktivasi',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user)
            ->post(route('aktivasi.simpan'), [
                'password' => 'passwordBaru123',
                'password_confirmation' => 'passwordBaru123',
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('sukses');

        $user->refresh();
        $this->assertFalse($user->must_change_password);
        $this->assertSame('aktif', $user->status_akun);
        $this->assertTrue(Hash::check('passwordBaru123', $user->password));

        $this->assertDatabaseHas('penghunis', ['id' => $penghuniId, 'status' => 'aktif']);
        $this->assertDatabaseHas('kamars', ['id' => $kamar->id, 'status' => 'terisi']);
        $this->assertDatabaseCount('tagihans', 1);
        $this->assertDatabaseHas('tagihans', [
            'penghuni_id' => $penghuniId,
            'jenis' => 'sewa',
            'total' => 1500000,
            'status' => 'belum_dibayar',
            'nomor' => 'INV-'.now()->format('ymd').'-'.$penghuniId,
        ]);
    }

    public function test_alias_role_menolak_peran_yang_salah(): void
    {
        Route::middleware(['auth', 'role:admin'])->get('/_tes-role', fn () => 'ok');

        $user = User::factory()->create(['role' => 'penyewa', 'status_akun' => 'aktif', 'must_change_password' => false]);

        $this->actingAs($user)->get('/_tes-role')->assertForbidden();
    }

    public function test_dashboard_untuk_keempat_peran_dan_akun_baru(): void
    {
        $this->seed();

        foreach (['admin@kos.test', 'pemilik@kos.test', 'rina@kos.test', 'sari@kos.test'] as $email) {
            $user = User::where('email', $email)->firstOrFail();
            $this->actingAs($user)->get(route('dashboard'))->assertOk();
        }

        $baru = User::where('email', 'baru@kos.test')->firstOrFail();
        $this->actingAs($baru)->get(route('dashboard'))->assertRedirect(route('aktivasi'));
        $this->actingAs($baru)->get(route('aktivasi'))->assertOk()->assertSee('Buat Password Baru');

        $this->actingAs($baru)->post(route('aktivasi.simpan'), [
            'password' => 'passwordBaru123',
            'password_confirmation' => 'passwordBaru123',
        ])->assertRedirect(route('dashboard'));

        $this->actingAs($baru->fresh())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Kamar 104')
            ->assertSee('Pintasan');
    }
}

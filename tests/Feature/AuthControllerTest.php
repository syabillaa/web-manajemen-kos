<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_login_page_renders_login_form(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('Email atau No HP')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee(route('login.proses'), false);
    }

    public function test_seeded_owner_can_log_in_and_open_dashboard(): void
    {
        $this->seed();

        $response = $this->post(route('login.proses'), [
            'email' => 'pemilik@kos.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Halo, Pemilik Kos')
            ->assertSee('Total kamar');
    }

    public function test_login_juga_menerima_nomor_hp(): void
    {
        $this->seed();

        $this->post(route('login.proses'), [
            'email' => '081200000001',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Halo, Pemilik Kos');
    }

    public function test_login_menerima_field_identitas_sebagai_alternatif(): void
    {
        $this->seed();

        $this->post(route('login.proses'), [
            'identitas' => 'admin@kos.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Halo, Admin Kos');
    }

    public function test_registrasi_menolak_no_hp_yang_sudah_terdaftar(): void
    {
        $this->seed();
        $jumlahUser = User::count();

        $this->from(route('register'))
            ->post(route('register.proses'), [
                'name' => 'Penyewa Duplikat',
                'email' => 'duplikat@kos.test',
                'no_hp' => '081200000001',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('no_hp');

        $this->assertSame('Nomor HP sudah terdaftar.', session('errors')->get('no_hp')[0]);
        $this->assertSame($jumlahUser, User::count());
    }

    public function test_akun_nonaktif_tidak_bisa_login(): void
    {
        $user = User::factory()->create([
            'name' => 'Penyewa Nonaktif',
            'email' => 'nonaktif@kos.test',
            'no_hp' => '081299990009',
            'password' => 'password',
            'role' => 'penyewa',
            'status_akun' => 'nonaktif',
            'must_change_password' => false,
        ]);

        $this->from(route('login'))
            ->post(route('login.proses'), [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Akun Anda tidak aktif. Hubungi admin.']);

        $this->assertGuest();
    }

    public function test_lima_kali_gagal_mengunci_login_dengan_pesan_sisa_waktu(): void
    {
        $user = User::factory()->create([
            'name' => 'Penyewa Terkunci',
            'email' => 'terkunci@kos.test',
            'no_hp' => '081299990010',
            'password' => 'password',
            'role' => 'penyewa',
            'status_akun' => 'aktif',
            'must_change_password' => false,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->from(route('login'))
                ->post(route('login.proses'), [
                    'email' => $user->email,
                    'password' => 'salah-'.$i,
                ])
                ->assertRedirect(route('login'))
                ->assertSessionHasErrors('email');
        }

        $this->assertGuest();

        $this->from(route('login'))
            ->post(route('login.proses'), [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $pesan = session('errors')->get('email')[0];

        $this->assertStringContainsString('Terlalu banyak percobaan login.', $pesan);
        $this->assertMatchesRegularExpression('/Coba lagi dalam \d+ menit \d+ detik\./', $pesan);
        $this->assertGuest();
    }
}

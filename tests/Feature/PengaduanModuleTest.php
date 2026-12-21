<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengaduanModuleTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function buatUser(string $role, string $nama): User
    {
        return User::factory()->create([
            'name' => $nama,
            'role' => $role,
            'status_akun' => 'aktif',
            'must_change_password' => false,
        ]);
    }

    public function test_penyewa_mengirim_pengaduan_dengan_foto_dan_hanya_melihat_pengaduannya(): void
    {
        Storage::fake('uploads');

        $penyewa = $this->buatUser('penyewa', 'Rina Penyewa');
        $penyewaLain = $this->buatUser('penyewa', 'Sari Penyewa');
        $pengaduanLain = Pengaduan::create([
            'user_id' => $penyewaLain->id,
            'judul' => 'Pengaduan orang lain',
            'isi' => 'Isi pengaduan orang lain.',
            'status' => 'diajukan',
        ]);

        $judul = 'Kran bocor <script>alert(1)</script>';

        $respons = $this->actingAs($penyewa)
            ->from(route('penyewa.pengaduan.create'))
            ->post(route('penyewa.pengaduan.store'), [
                'judul' => $judul,
                'isi' => 'Air menetes terus di kamar 102.',
                'foto' => UploadedFile::fake()->image('kran.jpg', 20, 20),
            ]);

        $respons->assertRedirect(route('penyewa.pengaduan.index'))
            ->assertSessionHas('sukses', 'Pengaduan berhasil dikirim.');

        $pengaduan = Pengaduan::where('judul', $judul)->firstOrFail();

        $this->assertSame($penyewa->id, $pengaduan->user_id);
        $this->assertSame('diajukan', $pengaduan->status);
        $this->assertNotNull($pengaduan->foto);
        Storage::disk('uploads')->assertExists($pengaduan->foto);

        $this->actingAs($penyewa)
            ->get(route('penyewa.pengaduan.index'))
            ->assertOk()
            ->assertSee('Air menetes terus di kamar 102.')
            ->assertSee('Baru')
            ->assertDontSee('Pengaduan orang lain')
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->actingAs($penyewa)
            ->get(route('penyewa.pengaduan.show', $pengaduan))
            ->assertOk()
            ->assertSee('Pengelola belum memberikan tanggapan.');

        $this->actingAs($penyewa)
            ->get(route('penyewa.pengaduan.show', $pengaduanLain))
            ->assertNotFound();
    }

    public function test_validasi_pengaduan_menolak_field_kosong_foto_salah_format_dan_ukuran(): void
    {
        Storage::fake('uploads');

        $penyewa = $this->buatUser('penyewa', 'Rina Penyewa');

        $this->actingAs($penyewa)
            ->from(route('penyewa.pengaduan.create'))
            ->post(route('penyewa.pengaduan.store'), [])
            ->assertRedirect(route('penyewa.pengaduan.create'))
            ->assertSessionHasErrors(['judul', 'isi']);

        $this->assertSame('Judul wajib diisi.', session('errors')->get('judul')[0]);
        $this->assertSame('Isi pengaduan wajib diisi.', session('errors')->get('isi')[0]);

        $this->actingAs($penyewa)
            ->from(route('penyewa.pengaduan.create'))
            ->post(route('penyewa.pengaduan.store'), [
                'judul' => 'Pengaduan valid',
                'isi' => 'Isi pengaduan valid.',
                'foto' => UploadedFile::fake()->create('virus.txt', 10, 'text/plain'),
            ])
            ->assertRedirect(route('penyewa.pengaduan.create'))
            ->assertSessionHasErrors('foto');

        $this->assertSame('Foto harus berformat JPG atau PNG.', session('errors')->get('foto')[0]);

        $this->actingAs($penyewa)
            ->from(route('penyewa.pengaduan.create'))
            ->post(route('penyewa.pengaduan.store'), [
                'judul' => 'Pengaduan valid',
                'isi' => 'Isi pengaduan valid.',
                'foto' => UploadedFile::fake()->create('besar.jpg', 3000, 'image/jpeg'),
            ])
            ->assertRedirect(route('penyewa.pengaduan.create'))
            ->assertSessionHasErrors('foto');

        $this->assertSame('Ukuran foto maksimal 2 MB.', session('errors')->get('foto')[0]);
        $this->assertSame(0, Pengaduan::count());
        Storage::disk('uploads')->assertDirectoryEmpty('pengaduan');
    }

    public function test_admin_dan_pemilik_menanggapi_filter_status_dan_status_tampil_untuk_penyewa(): void
    {
        $admin = $this->buatUser('admin', 'Admin Kos');
        $pemilik = $this->buatUser('pemilik', 'Pemilik Kos');
        $penyewa = $this->buatUser('penyewa', 'Rina Penyewa');

        $pengaduan = Pengaduan::create([
            'user_id' => $penyewa->id,
            'judul' => 'Lampu mati',
            'isi' => 'Lampu di depan kamar mati sejak kemarin.',
            'status' => 'diajukan',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.pengaduan.index', ['status' => 'diajukan']))
            ->assertOk()
            ->assertSee('Lampu mati')
            ->assertSee('Baru');

        $this->actingAs($admin)
            ->get(route('admin.pengaduan.index', ['status' => 'selesai']))
            ->assertOk()
            ->assertDontSee('Lampu mati');

        $this->actingAs($admin)
            ->put(route('admin.pengaduan.update', $pengaduan), [
                'status' => 'diproses',
                'tanggapan' => 'Teknisi akan datang besok.',
            ])
            ->assertRedirect(route('admin.pengaduan.show', $pengaduan))
            ->assertSessionHas('sukses', 'Tanggapan dan status pengaduan berhasil disimpan.');

        $this->assertDatabaseHas('pengaduans', [
            'id' => $pengaduan->id,
            'status' => 'diproses',
            'tanggapan' => 'Teknisi akan datang besok.',
            'ditanggapi_oleh' => $admin->id,
        ]);
        $this->assertNotNull($pengaduan->fresh()->tgl_tanggapan);

        $this->actingAs($pemilik)
            ->put(route('admin.pengaduan.update', $pengaduan), [
                'status' => 'selesai',
                'tanggapan' => 'Lampu sudah diganti.',
            ])
            ->assertRedirect(route('admin.pengaduan.show', $pengaduan))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('pengaduans', [
            'id' => $pengaduan->id,
            'status' => 'selesai',
            'tanggapan' => 'Lampu sudah diganti.',
            'ditanggapi_oleh' => $pemilik->id,
        ]);

        $this->actingAs($penyewa)
            ->get(route('penyewa.pengaduan.show', $pengaduan))
            ->assertOk()
            ->assertSee('Selesai')
            ->assertSee('Lampu sudah diganti.');

        $this->actingAs($admin)
            ->from(route('admin.pengaduan.show', $pengaduan))
            ->put(route('admin.pengaduan.update', $pengaduan), [
                'status' => 'tidak-valid',
                'tanggapan' => 'Tanggapan',
            ])
            ->assertRedirect(route('admin.pengaduan.show', $pengaduan))
            ->assertSessionHasErrors('status');

        $this->assertSame('selesai', $pengaduan->fresh()->status);
    }

    public function test_peran_dan_tamu_dibatasi_di_server(): void
    {
        $penyewa = $this->buatUser('penyewa', 'Rina Penyewa');
        $admin = $this->buatUser('admin', 'Admin Kos');

        $pengaduan = Pengaduan::create([
            'user_id' => $penyewa->id,
            'judul' => 'Pengaduan uji akses',
            'isi' => 'Isi pengaduan uji akses.',
            'status' => 'diajukan',
        ]);

        $this->actingAs($penyewa)
            ->get(route('admin.pengaduan.index'))
            ->assertForbidden();

        $this->actingAs($penyewa)
            ->get(route('admin.pengaduan.show', $pengaduan))
            ->assertForbidden();

        $this->actingAs($penyewa)
            ->put(route('admin.pengaduan.update', $pengaduan), [
                'status' => 'selesai',
                'tanggapan' => 'Tidak boleh.',
            ])
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('penyewa.pengaduan.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('penyewa.pengaduan.store'), [
                'judul' => 'Pengaduan admin',
                'isi' => 'Admin tidak boleh mengirim.',
            ])
            ->assertForbidden();

        $this->post(route('logout'));

        $this->get(route('penyewa.pengaduan.index'))
            ->assertRedirect(route('login'));

        $this->assertDatabaseMissing('pengaduans', ['judul' => 'Pengaduan admin']);
        $this->assertDatabaseHas('pengaduans', ['id' => $pengaduan->id, 'status' => 'diajukan', 'tanggapan' => null]);
    }
}

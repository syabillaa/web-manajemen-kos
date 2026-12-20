<?php

namespace Tests\Feature;

use App\Models\Kamar;
use Tests\TestCase;

class KamarFotoTest extends TestCase
{
    public function test_foto_url_kosong_mengembalikan_null(): void
    {
        $kamar = new Kamar(['foto' => null]);

        $this->assertNull($kamar->foto_url);
    }

    public function test_foto_url_path_images_memakai_asset(): void
    {
        $kamar = new Kamar(['foto' => 'images/kamar/kamar-101.jpg']);

        $this->assertSame(asset('images/kamar/kamar-101.jpg'), $kamar->foto_url);
    }

    public function test_foto_url_path_storage_memakai_asset_storage(): void
    {
        $kamar = new Kamar(['foto' => 'uploads/kamar-101.jpg']);

        $this->assertSame(asset('storage/uploads/kamar-101.jpg'), $kamar->foto_url);
    }
}

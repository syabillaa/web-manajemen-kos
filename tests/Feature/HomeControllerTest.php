<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_landing_page_renders_seeded_kos_and_rooms(): void
    {
        $this->seed();

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Arunika Kost')
            ->assertSee('Kamar 101')
            ->assertSee('images/kamar/kamar-101.jpg')
            ->assertSee('modalFotoKamar');
    }

    public function test_landing_page_shows_varied_room_details(): void
    {
        $this->seed();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Deluxe AC')
            ->assertSee('Rp 900.000')
            ->assertSee('Rp 2.100.000')
            ->assertSee('Water heater')
            ->assertSee('+4 lagi');
    }

    public function test_price_range_filter_uses_min_and_max(): void
    {
        $this->seed();

        $this->get(route('home', ['harga_min' => 1000000, 'harga_maks' => 1500000]))
            ->assertOk()
            ->assertSee('Kamar 101')
            ->assertSee('Kamar 104')
            ->assertSee('id="cariHargaMin" value="1000000"', false)
            ->assertDontSee('Kamar 103')
            ->assertDontSee('Kamar 106');
    }

    public function test_legacy_harga_maks_filter_still_works(): void
    {
        $this->seed();

        $this->get(route('home', ['harga_maks' => 1000000]))
            ->assertOk()
            ->assertSee('Kamar 102')
            ->assertSee('Kamar 105')
            ->assertDontSee('Kamar 101');
    }

    public function test_facility_filter_is_case_insensitive(): void
    {
        $this->seed();

        $this->get(route('home', ['fasilitas' => 'water heater']))
            ->assertOk()
            ->assertSee('Kamar 103')
            ->assertSee('Kamar 106')
            ->assertDontSee('Kamar 101');
    }

    public function test_filter_keeps_selected_values_and_shows_empty_message(): void
    {
        $this->seed();

        $this->get(route('home', ['q' => 'tidakada', 'status' => 'tersedia', 'fasilitas' => 'AC']))
            ->assertOk()
            ->assertSee('Belum ada kamar yang cocok')
            ->assertSee('value="tersedia" selected', false)
            ->assertSee('value="AC" selected', false);
    }
}

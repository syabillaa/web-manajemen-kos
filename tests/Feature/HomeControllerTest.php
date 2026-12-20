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
            ->assertSee('Kamar 101');
    }
}

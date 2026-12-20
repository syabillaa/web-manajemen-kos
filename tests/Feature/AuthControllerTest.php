<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_login_page_renders_login_form(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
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
}

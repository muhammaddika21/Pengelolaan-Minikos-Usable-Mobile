<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get('/beranda');

        $response->assertRedirect('/masuk');
    }

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $user = User::factory()->create([
            'name' => 'Ibu',
            'email' => 'ibu@minikos.local',
            'password' => 'rahasia123',
        ]);

        $response = $this->post('/masuk', [
            'email' => 'ibu@minikos.local',
            'password' => 'rahasia123',
            'remember' => '1',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/beranda');

        $this->get('/beranda')
            ->assertOk()
            ->assertSee('Ringkasan Kos')
            ->assertSee('Halo, Ibu');
    }

    public function test_admin_cannot_login_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'ibu@minikos.local',
            'password' => 'rahasia123',
        ]);

        $response = $this->from('/masuk')->post('/masuk', [
            'email' => 'ibu@minikos.local',
            'password' => 'salah-banget',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/masuk');
        $response->assertSessionHasErrors('email');
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'email' => 'ibu@minikos.local',
            'password' => 'rahasia123',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/masuk', [
                'email' => 'ibu@minikos.local',
                'password' => 'salah',
            ]);
        }

        $response = $this->post('/masuk', [
            'email' => 'ibu@minikos.local',
            'password' => 'rahasia123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_authenticated_admin_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/keluar');

        $this->assertGuest();
        $response->assertRedirect('/masuk');
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_login_returns_a_token(): void
    {
        User::factory()->create([
            'email' => 'estudiante@example.com',
            'password' => 'secret-password',
        ]);

        $this->postJson('/api/login', [
            'email' => 'estudiante@example.com',
            'password' => 'secret-password',
        ])->assertOk()
            ->assertJsonStructure(['access_token', 'expires_in', 'user']);
    }

    public function test_api_me_requires_authentication(): void
    {
        $this->getJson('/api/me')->assertUnauthorized();
    }

    public function test_web_login_protects_products(): void
    {
        User::factory()->create([
            'email' => 'estudiante@example.com',
            'password' => 'secret-password',
        ]);

        $this->get('/productos')->assertRedirect(route('login'));
        $this->post('/login', [
            'email' => 'estudiante@example.com',
            'password' => 'secret-password',
        ])->assertRedirect(route('productos.index'));
        $this->get('/productos')->assertOk();
    }
}

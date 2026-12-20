<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_form_renders(): void
    {
        $this->get('/login')->assertOk()->assertSee('Đăng nhập');
    }

    public function test_login_success_redirects_to_dashboard(): void
    {
        $user = User::create([
            'name' => 'U', 'email' => 'u@test', 'password' => 'secret123', 'is_admin' => false,
        ]);

        $this->post('/login', ['email' => 'u@test', 'password' => 'secret123'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_wrong_password_fails(): void
    {
        User::create([
            'name' => 'U', 'email' => 'u@test', 'password' => 'secret123', 'is_admin' => false,
        ]);

        $this->from('/login')
            ->post('/login', ['email' => 'u@test', 'password' => 'wrong'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_clears_session(): void
    {
        $user = User::create([
            'name' => 'U', 'email' => 'u@test', 'password' => 'secret123', 'is_admin' => false,
        ]);

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_throttle_kicks_in(): void
    {
        RateLimiter::clear('127.0.0.1');
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'nobody@test', 'password' => 'x'])->assertStatus(302);
        }
        $this->post('/login', ['email' => 'nobody@test', 'password' => 'x'])
            ->assertStatus(429);
    }
}

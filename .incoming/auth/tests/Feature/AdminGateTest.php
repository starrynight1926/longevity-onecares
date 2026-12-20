<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminGateTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_non_admin_forbidden(): void
    {
        $user = User::create([
            'name' => 'U', 'email' => 'u@test', 'password' => 'secret123', 'is_admin' => false,
        ]);
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_access(): void
    {
        $admin = User::create([
            'name' => 'A', 'email' => 'a@test', 'password' => 'secret123', 'is_admin' => true,
        ]);
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Khu quản lý');
    }

    public function test_dashboard_requires_auth(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}

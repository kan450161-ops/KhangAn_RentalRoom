<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_and_access_admin_api(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'password' => 'secure-admin-password',
        ]);

        $this->postJson('/auth/admin/login', [
            'email' => $admin->email,
            'password' => 'secure-admin-password',
        ])->assertOk()
            ->assertJsonPath('data.id', $admin->id)
            ->assertJsonPath('data.role', 'admin')
            ->assertJsonMissingPath('data.password');

        $this->withHeader('Origin', 'http://127.0.0.1:5173')
            ->getJson('/api/admin/me')
            ->assertOk()
            ->assertJsonPath('data.email', $admin->email);
    }

    public function test_non_admin_cannot_login_to_admin_portal(): void
    {
        $tenant = User::factory()->create([
            'role' => 'tenant',
            'password' => 'secure-admin-password',
        ]);

        $this->postJson('/auth/admin/login', [
            'email' => $tenant->email,
            'password' => 'secure-admin-password',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_locked_admin_cannot_login(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'locked',
            'password' => 'secure-admin-password',
        ]);

        $this->postJson('/auth/admin/login', [
            'email' => $admin->email,
            'password' => 'secure-admin-password',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_admin_api_rejects_unauthenticated_requests(): void
    {
        $this->getJson('/api/admin/session')
            ->assertOk()
            ->assertJsonPath('data', null);

        $this->withHeader('Origin', 'http://127.0.0.1:5173')
            ->getJson('/api/admin/me')
            ->assertUnauthorized();
        $this->getJson('/api/admin/dashboard')->assertUnauthorized();
    }

    public function test_authenticated_non_admin_cannot_access_admin_api(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'tenant']))
            ->getJson('/api/admin/me')
            ->assertForbidden();
    }

    public function test_admin_logout_invalidates_the_session(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'password' => 'secure-admin-password',
        ]);

        $this->postJson('/auth/admin/login', [
            'email' => $admin->email,
            'password' => 'secure-admin-password',
        ])->assertOk();

        $this->postJson('/auth/admin/logout')->assertOk();

        $this->getJson('/api/admin/me')->assertUnauthorized();
    }
}

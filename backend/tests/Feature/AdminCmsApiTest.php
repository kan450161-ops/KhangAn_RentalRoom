<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCmsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_amenity_changes_are_persisted(): void
    {
        $this->authenticateAdmin();

        $response = $this->postJson('/api/admin/amenities', [
            'name' => 'Wi-Fi',
            'description' => 'Kết nối internet',
            'status' => 'active',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.status', 'active');

        $amenityId = $response->json('data.id');

        $this->putJson("/api/admin/amenities/{$amenityId}", [
            'name' => 'Wi-Fi tốc độ cao',
            'description' => 'Kết nối internet',
            'status' => 'inactive',
        ])->assertOk()
            ->assertJsonPath('data.status', 'inactive');

        $this->assertDatabaseHas('amenities', [
            'id' => $amenityId,
            'name' => 'Wi-Fi tốc độ cao',
            'status' => 'inactive',
        ]);
    }

    public function test_admin_settings_are_saved_and_returned_as_json(): void
    {
        $admin = $this->authenticateAdmin();
        $settings = [
            'profile' => [
                'name' => 'Admin Demo',
                'email' => 'admin@example.com',
                'phone' => '0900000000',
            ],
            'notifications' => [
                'room' => true,
                'appointment' => false,
                'rental' => true,
                'deposit' => false,
            ],
        ];

        $this->putJson('/api/admin/settings', $settings)
            ->assertOk()
            ->assertJsonPath('data.profile.name', 'Admin Demo');

        $this->getJson('/api/admin/settings')
            ->assertOk()
            ->assertJsonPath('data.profile.email', 'admin@example.com')
            ->assertJsonPath('data.notifications.appointment', false);

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => 'Admin Demo',
            'email' => 'admin@example.com',
        ]);
    }

    private function authenticateAdmin(): User
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->actingAs($admin);

        return $admin;
    }
}

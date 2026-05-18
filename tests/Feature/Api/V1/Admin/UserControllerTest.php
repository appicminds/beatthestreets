<?php

namespace Tests\Feature\Api\V1\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;
use Illuminate\Support\Facades\Notification;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_admin_can_access_user_list()
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        Sanctum::actingAs($admin);

        $response = $this->getJson('/api/v1/admin/users');

        $response->assertStatus(200);
    }

    public function test_non_admin_cannot_access_user_list()
    {
        $user = User::factory()->create();
        $user->assignRole('User');
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/admin/users');

        $response->assertStatus(403);
    }

    public function test_user_list_can_be_filtered_by_name()
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        Sanctum::actingAs($admin);

        User::factory()->create(['name' => 'John Doe']);
        User::factory()->create(['name' => 'Jane Doe']);

        $response = $this->getJson('/api/v1/admin/users?name=John');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['name' => 'John Doe']);
    }

    public function test_user_list_can_be_filtered_by_email()
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        Sanctum::actingAs($admin);

        User::factory()->create(['email' => 'john@example.com']);
        User::factory()->create(['email' => 'jane@example.com']);

        $response = $this->getJson('/api/v1/admin/users?email=john@example.com');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['email' => 'john@example.com']);
    }

    public function test_user_list_can_be_filtered_by_status()
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        Sanctum::actingAs($admin);

        User::factory()->create(['is_active' => true]);
        User::factory()->create(['is_active' => false]);

        $response = $this->getJson('/api/v1/admin/users?is_active=true');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');

        $response = $this->getJson('/api/v1/admin/users?is_active=false');
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }

    public function test_user_list_can_be_filtered_by_role()
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        Sanctum::actingAs($admin);

        $user = User::factory()->create();
        $user->assignRole('User');

        $response = $this->getJson('/api/v1/admin/users?role=User');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['name' => $user->name]);
    }

    public function test_admin_can_deactivate_user()
    {
        Notification::fake();

        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        Sanctum::actingAs($admin);

        $user = User::factory()->create();

        $response = $this->putJson('/api/v1/admin/users/' . $user->id, ['is_active' => false]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'is_active' => false]);

        // Notification::assertSentTo($user, \App\Notifications\AccountDeactivatedNotification::class);
    }

    public function test_admin_can_reactivate_user()
    {
        Notification::fake();

        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        Sanctum::actingAs($admin);

        $user = User::factory()->create(['is_active' => false]);

        $response = $this->putJson('/api/v1/admin/users/' . $user->id, ['is_active' => true]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'is_active' => true]);

        // Notification::assertSentTo($user, \App\Notifications\AccountReactivatedNotification::class);
    }

    public function test_admin_can_change_user_role()
    {
        Notification::fake();

        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        Sanctum::actingAs($admin);

        $user = User::factory()->create();
        $user->assignRole('User');

        $response = $this->putJson('/api/v1/admin/users/' . $user->id, ['roles' => ['Super-Admin']]);

        $response->assertStatus(200);
        $this->assertTrue($user->fresh()->hasRole('Super-Admin'));

        // Notification::assertSentTo($user, \App\Notifications\RoleChangedNotification::class);
    }
}

<?php

namespace Tests\Feature\Api\V1;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProfileControllerTest extends TestCase
{
    private User $user;

    public function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['is_active' => true]);
        Sanctum::actingAs($this->user);
    }

    public function test_can_get_own_profile()
    {
        $response = $this->getJson('/api/v1/profile');

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'data' => [
                    'id' => $this->user->id,
                    'email' => $this->user->email,
                ]
            ]);
    }

    public function test_can_update_profile()
    {
        $newData = [
            'name' => 'New Name',
            'email' => 'newemail@example.com',
        ];

        $response = $this->putJson('/api/v1/profile', $newData);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'Profile updated successfully.',
                'data' => [
                    'name' => 'New Name',
                    'email' => 'newemail@example.com',
                ]
            ]);

        $this->assertDatabaseHas('users', [
            'id' => $this->user->id,
            'name' => 'New Name',
            'email' => 'newemail@example.com',
        ]);
    }

    public function test_cannot_update_profile_with_duplicate_email()
    {
        User::factory()->create(['email' => 'exists@example.com']);

        $newData = [
            'email' => 'exists@example.com',
        ];

        $response = $this->putJson('/api/v1/profile', $newData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }

    public function test_can_update_avatar()
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('avatar.jpg');

        $response = $this->postJson('/api/v1/profile/avatar', [
            'avatar' => $file,
        ]);

        $response->assertStatus(200);

        $this->user->refresh();
        $this->assertNotNull($this->user->avatar);
        Storage::disk('public')->assertExists($this->user->avatar);
    }

    public function test_can_request_profile_export()
    {
        $response = $this->postJson('/api/v1/profile/export');

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'Your profile export has been requested. You will receive an email shortly.',
            ]);
    }

    public function test_can_delete_own_account()
    {
        $response = $this->deleteJson('/api/v1/profile');

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'Your account has been scheduled for deletion.',
            ]);

        $this->assertDatabaseMissing('users', ['id' => $this->user->id, 'deleted_at' => null]);
    }
}

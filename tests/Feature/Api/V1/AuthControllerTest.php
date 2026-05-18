<?php

namespace Tests\Feature\Api\V1;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Mockery;

use Laravel\Sanctum\Sanctum;

use Illuminate\Support\Facades\Notification;
use App\Notifications\NewUserAdminNotification;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->app->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    public function test_user_can_register()
    {
        $password = 'password';
        $data = [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'password' => $password,
            'password_confirmation' => $password,
        ];

        $response = $this->postJson('/api/v1/auth/register', $data);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'user' => ['id', 'name', 'email', 'created_at', 'updated_at'],
                    'token',
                ],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => $data['email'],
        ]);
    }

    // public function test_welcome_notification_is_sent_on_registration()
    // {
    //     Notification::fake();

    //     $password = 'password';
    //     $data = [
    //         'name' => $this->faker->name,
    //         'email' => $this->faker->unique()->safeEmail,
    //         'password' => $password,
    //         'password_confirmation' => $password,
    //     ];

    //     $this->postJson('/api/v1/auth/register', $data);

    //     $user = User::where('email', $data['email'])->first();

    //     Notification::assertSentTo(
    //         $user,
    //         WelcomeNotification::class
    //     );
    // }

    // public function test_new_user_admin_notification_is_sent_on_registration()
    // {
    //     Notification::fake();

    //     $admin = User::factory()->create();
    //     $admin->assignRole('Admin');

    //     $password = 'password';
    //     $data = [
    //         'name' => $this->faker->name,
    //         'email' => $this->faker->unique()->safeEmail,
    //         'password' => $password,
    //         'password_confirmation' => $password,
    //     ];

    //     $this->postJson('/api/v1/auth/register', $data);

    //     Notification::assertSentTo($admin, NewUserAdminNotification::class);
    // }

    public function test_user_registration_fails_with_validation_errors()
    {
        $data = [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'different',
        ];

        $response = $this->postJson('/api/v1/auth/register', $data);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_user_can_login()
    {
        $password = 'password';
        $user = User::factory()->create([
            'password' => Hash::make($password),
        ]);
        $user->assignRole('Frontend User');

        $data = [
            'email' => $user->email,
            'password' => $password,
        ];

        $response = $this->postJson('/api/v1/auth/login', $data);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'token',
                    'user' => [
                        'id',
                        'name',
                        'email',
                        'email_verified_at',
                        'is_active',
                        'roles',
                    ],
                ],
            ]);
    }

    public function test_user_login_fails_with_invalid_credentials()
    {
        $user = User::factory()->create();

        $data = [
            'email' => $user->email,
            'password' => 'wrong-password',
        ];

        $response = $this->postJson('/api/v1/auth/login', $data);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_authenticated_user_can_get_their_information()
    {
        $user = User::factory()->create();
        $user->assignRole('Frontend User');
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/v1/auth/me');

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ]);
    }

    public function test_authenticated_user_can_logout()
    {
        $user = User::factory()->create();
        $user->assignRole('Frontend User');
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/v1/auth/logout');

        // Assert the token is deleted
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);

        $response->assertJson([
            'message' => 'Logged out successfully.',
        ]);
    }

    public function test_user_can_request_password_reset()
    {
        Notification::fake();
        $user = User::factory()->create();

        $response = $this->postJson('/api/v1/auth/forgot-password', ['email' => $user->email]);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Password reset link sent.',
        ]);

        Notification::assertSentTo($user, \App\Notifications\Auth\PasswordResetNotification::class);
    }

    public function test_user_cannot_request_password_reset_with_invalid_email()
    {
        Notification::fake();

        $response = $this->postJson('/api/v1/auth/forgot-password', ['email' => 'nonexistent@user.com']);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('email');

        Notification::assertNothingSent();
    }

    public function test_user_can_reset_password_with_valid_token()
    {
        $user = User::factory()->create();
        $token = Str::random(60);

        \DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => \Hash::make($token),
            'created_at' => now(),
        ]);

        $response = $this->postJson('/api/v1/auth/reset-password', [
            'email' => $user->email,
            'token' => $token,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Password has been reset successfully.',
        ]);

        $this->assertTrue(\Hash::check('new-password', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_user_cannot_reset_password_with_invalid_token()
    {
        $user = User::factory()->create();

        $response = $this->postJson('/api/v1/auth/reset-password', [
            'email' => $user->email,
            'token' => 'invalid-token',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'message' => 'Invalid token or email.',
            'error_code' => 'INVALID_TOKEN'
        ]);
    }

    public function test_google_redirect_returns_url()
    {
        $response = $this->getJson('/api/v1/auth/google/redirect');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => ['redirect_url']
        ]);
        $this->assertStringContainsString('accounts.google.com', $response->json('data.redirect_url'));
    }

    public function test_google_callback_creates_new_user_and_returns_token()
    {
        $googleUser = Mockery::mock(\Laravel\Socialite\Two\User::class);
        $googleUser->shouldReceive('getId')->andReturn('12345');
        $googleUser->shouldReceive('getName')->andReturn('Test User');
        $googleUser->shouldReceive('getEmail')->andReturn('test@google.com');
        $googleUser->shouldReceive('getAvatar')->andReturn('http://example.com/avatar.jpg');

        Socialite::shouldReceive('driver->stateless->user')->andReturn($googleUser);

        $response = $this->getJson('/api/v1/auth/google/callback');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => ['token']
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@google.com',
            'name' => 'Test User',
            'signup_source' => 'google',
        ]);
    }

    public function test_google_callback_logs_in_existing_user_and_returns_token()
    {
        User::factory()->create(['email' => 'test@google.com', 'signup_source' => 'email']);

        $googleUser = Mockery::mock(\Laravel\Socialite\Two\User::class);
        $googleUser->shouldReceive('getId')->andReturn('12345');
        $googleUser->shouldReceive('getName')->andReturn('Test User');
        $googleUser->shouldReceive('getEmail')->andReturn('test@google.com');
        $googleUser->shouldReceive('getAvatar')->andReturn('http://example.com/avatar.jpg');

        Socialite::shouldReceive('driver->stateless->user')->andReturn($googleUser);

        $response = $this->getJson('/api/v1/auth/google/callback');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => ['token']
        ]);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_user_receives_verification_code_on_register()
    {
        Notification::fake();

        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(201);
        $user = User::where('email', 'test@example.com')->first();
        $this->assertNotNull($user->verification_code);

        Notification::assertSentTo($user, \App\Notifications\Auth\VerifyEmailNotification::class);
    }

    public function test_user_can_verify_email_with_valid_code()
    {
        $user = User::factory()->unverified()->create();

        $response = $this->postJson('/api/v1/auth/verify-email', [
            'email' => $user->email,
            'verification_code' => $user->verification_code,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Email verified successfully.']);
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_user_cannot_verify_email_with_invalid_code()
    {
        $user = User::factory()->unverified()->create();

        $response = $this->postJson('/api/v1/auth/verify-email', [
            'email' => $user->email,
            'verification_code' => '000000',
        ]);

        $response->assertStatus(400);
        $response->assertJson(['message' => 'Invalid or expired verification code.']);
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_user_can_resend_verification_code()
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $oldCode = $user->verification_code;

        $response = $this->postJson('/api/v1/auth/resend-verification', [
            'email' => $user->email,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Verification code sent.']);
        $this->assertNotEquals($oldCode, $user->fresh()->verification_code);
        Notification::assertSentTo($user, \App\Notifications\Auth\VerifyEmailNotification::class);
    }

    public function test_verified_user_resend_is_silently_ignored()
    {
        Notification::fake();
        $user = User::factory()->create(); // email_verified_at is set by default

        $response = $this->postJson('/api/v1/auth/resend-verification', [
            'email' => $user->email,
        ]);

        $response->assertStatus(200);
        Notification::assertNothingSent();
    }

    public function test_login_blocked_when_email_not_verified()
    {
        $user = User::factory()->unverified()->create([
            'password' => 'password', // factory/model cast will hash this
        ]);
        $user->assignRole('Frontend User');

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(403);
        $response->assertJson([
            'error_code' => 'EMAIL_UNVERIFIED',
        ]);
        $response->assertJsonPath('errors.email', $user->email);
    }

    public function test_inactive_user_is_blocked()
    {
        $user = User::factory()->create(['is_active' => false]);
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/auth/me');

        $response->assertStatus(403);
        $response->assertJson([
            'message' => 'Your account has been deactivated. Please contact support.',
            'error_code' => 'USER_INACTIVE',
        ]);
    }
}

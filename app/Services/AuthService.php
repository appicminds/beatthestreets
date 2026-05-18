<?php

namespace App\Services;

use App\Exceptions\EmailNotVerifiedException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthService
{
    public function register(array $data): User
    {
        $data['verification_code'] = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user = User::create($data);
        $user->refresh(); // load DB defaults (is_active, etc.)
        $user->assignRole('Frontend User');

        $user->notify(new \App\Notifications\Auth\VerifyEmailNotification($data['verification_code']));
        $user->notify(new \App\Notifications\WelcomeNotification());

        $admins = User::role(['Admin', 'Super Admin'])->get();
        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\NewUserAdminNotification($user));

        return $user;
    }

    public function login(array $credentials): array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !\Hash::check($credentials['password'], $user->password)) {
            throw new \InvalidArgumentException('Invalid email or password.');
        }

        if (!$user->email_verified_at) {
            throw new EmailNotVerifiedException($user->email);
        }

        $user->tokens()->delete();
        return [
            'token' => $user->createToken('auth-token')->plainTextToken,
            'user' => $user,
        ];
    }

    public function logout(User $user): void
    {
        $user->tokens()->delete();
    }

    public function forgotPassword(string $email): void
    {
        $user = User::where('email', $email)->firstOrFail();

        $token = Str::random(60);

        \DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'email' => $user->email,
                'token' => \Hash::make($token),
                'created_at' => now(),
            ]
        );

        $user->notify(new \App\Notifications\Auth\PasswordResetNotification($token));
    }

    public function resetPassword(array $data): bool
    {
        $resetRecord = \DB::table('password_reset_tokens')
            ->where('email', $data['email'])
            ->first();

        if (!$resetRecord || !\Hash::check($data['token'], $resetRecord->token)) {
            return false;
        }

        $user = User::where('email', $data['email'])->firstOrFail();
        $user->password = $data['password']; // model cast hashes automatically
        $user->save();

        \DB::table('password_reset_tokens')->where('email', $data['email'])->delete();

        return true;
    }

    public function handleGoogleCallback(\Laravel\Socialite\Contracts\User $googleUser): ?array
    {
        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'password' => Str::random(24), // model cast hashes automatically
                'email_verified_at' => now(),
                'signup_source' => 'google',
            ]);
            $user->assignRole('Frontend User');
        }

        $user->tokens()->delete();
        return [
            'token' => $user->createToken('auth-token')->plainTextToken,
            'user' => $user,
        ];
    }

    public function verifyEmail(string $email, string $code): bool
    {
        $user = User::where('email', $email)->first();

        if (!$user || $user->verification_code !== $code) {
            return false;
        }

        if ($user->hasVerifiedEmail()) {
            return true; // already verified — idempotent
        }

        $user->email_verified_at = now();
        $user->verification_code = null;
        $user->save();

        return true;
    }

    public function resendVerification(string $email): void
    {
        $user = User::where('email', $email)->firstOrFail();

        if ($user->hasVerifiedEmail()) {
            return; // silently ignore — no need to expose verification status
        }

        $user->verification_code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $user->save();

        $user->notify(new \App\Notifications\Auth\VerifyEmailNotification($user->verification_code));
    }
}

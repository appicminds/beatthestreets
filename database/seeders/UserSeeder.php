<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // ── CMS Staff ─────────────────────────────────────────────────
        User::updateOrCreate(['email' => 'superadmin@beatthestreets.com'], [
            'name' => 'Super Admin',
            'password' => 'password',
            'is_active' => true,
            'email_verified_at' => now(),
        ])->assignRole('Super Admin');

        User::updateOrCreate(['email' => 'admin@beatthestreets.com'], [
            'name' => 'Admin User',
            'password' => 'password',
            'is_active' => true,
            'email_verified_at' => now(),
        ])->assignRole('Admin');

        User::updateOrCreate(['email' => 'editor@beatthestreets.com'], [
            'name' => 'Editor User',
            'password' => 'password',
            'is_active' => true,
            'email_verified_at' => now(),
        ])->assignRole('Editor');

        User::updateOrCreate(['email' => 'manager@beatthestreets.com'], [
            'name' => 'Manager User',
            'password' => 'password',
            'is_active' => true,
            'email_verified_at' => now(),
        ])->assignRole('Manager');

        // ── Frontend Users: mixed active / inactive ───────────────────

        // Active verified frontend user
        User::updateOrCreate(['email' => 'user.active@beatthestreets.com'], [
            'name' => 'Active User',
            'password' => 'password',
            'is_active' => true,
            'email_verified_at' => now(),
        ])->assignRole('Frontend User');

        // Active unverified frontend user
        User::updateOrCreate(['email' => 'user.unverified@beatthestreets.com'], [
            'name' => 'Unverified User',
            'password' => 'password',
            'is_active' => true,
            'email_verified_at' => null,
        ])->assignRole('Frontend User');

        // Inactive user (deactivated)
        User::updateOrCreate(['email' => 'user.inactive@beatthestreets.com'], [
            'name' => 'Inactive User',
            'password' => 'password',
            'is_active' => false,
            'deactivated_at' => now()->subDays(5),
            'deactivation_reason' => 'Violation of terms of service',
            'email_verified_at' => now(),
        ])->assignRole('Frontend User');

        // Inactive unverified user
        User::updateOrCreate(['email' => 'user.inactive2@beatthestreets.com'], [
            'name' => 'Inactive Unverified User',
            'password' => 'password',
            'is_active' => false,
            'deactivated_at' => now()->subDays(2),
            'email_verified_at' => null,
        ])->assignRole('Frontend User');

        // Google OAuth user
        User::updateOrCreate(['email' => 'user.google@beatthestreets.com'], [
            'name' => 'Google User',
            'password' => \Illuminate\Support\Str::random(24),
            'is_active' => true,
            'signup_source' => 'google',
            'email_verified_at' => now(),
        ])->assignRole('Frontend User');
    }
}


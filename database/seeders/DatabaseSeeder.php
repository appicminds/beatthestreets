<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            NotificationTemplateSeeder::class,
            NotificationPreferenceSeeder::class,
            SettingSeeder::class,
            AddressSeeder::class,
            PageSeeder::class,
            TestimonialSeeder::class,
            PostSeeder::class,
            DepartmentSeeder::class,
            ProgramSeeder::class,
            JobSeeder::class,
            JobApplicationSeeder::class,
            DonationTierSeeder::class,
            ArchetypeSeeder::class,
            AssessmentDeckSeeder::class,
            CareerSeeder::class,
        ]);
    }
}

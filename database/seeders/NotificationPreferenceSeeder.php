<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationPreferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $categories = ['assessments', 'jobs', 'events', 'donations', 'system'];

        foreach ($users as $user) {
            foreach ($categories as $category) {
                DB::table('notification_preferences')->insert([
                    'user_id' => $user->id,
                    'category' => $category,
                    'via_mail' => true,
                    'via_database' => true,
                    'via_broadcast' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}

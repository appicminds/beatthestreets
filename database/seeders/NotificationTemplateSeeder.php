<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('notification_templates')->insert([
            // Welcome Notification
            [
                'key' => 'welcome_notification',
                'name' => 'Welcome Notification',
                'subject' => 'Welcome to Beat the Streets!',
                'body_html' => '<p>Hi {{user_name}},</p><p>Welcome to Beat the Streets! We are excited to have you on board.</p>',
                'body_text' => "Hi {{user_name}},\n\nWelcome to Beat the Streets! We are excited to have you on board.",
                'variables' => json_encode(['user_name']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // New User Registered Admin Notification
            [
                'key' => 'new_user_registered_admin_notification',
                'name' => 'New User Registered Admin Notification',
                'subject' => 'A new user has registered',
                'body_html' => '<p>A new user, {{user_name}}, has registered on the platform.</p>',
                'body_text' => "A new user, {{user_name}}, has registered on the platform.",
                'variables' => json_encode(['user_name']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Add other templates as needed based on the project spec...
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // ── General ──────────────────────────────────────────────────────
            ['key' => 'site_name', 'value' => 'Beat the Streets', 'type' => 'string', 'group' => 'general', 'is_public' => true, 'description' => 'Site name displayed in header and meta'],
            ['key' => 'site_tagline', 'value' => 'Empowering Youth Through Opportunity', 'type' => 'string', 'group' => 'general', 'is_public' => true, 'description' => 'Short site tagline'],
            ['key' => 'contact_email', 'value' => 'info@beatthestreets.org', 'type' => 'string', 'group' => 'general', 'is_public' => true, 'description' => 'Public contact email'],
            ['key' => 'contact_phone', 'value' => '+1 (555) 000-0000', 'type' => 'string', 'group' => 'general', 'is_public' => true, 'description' => 'Public contact phone'],
            ['key' => 'logo_light_url', 'value' => '', 'type' => 'string', 'group' => 'general', 'is_public' => true, 'description' => 'URL for the light/default logo'],
            ['key' => 'logo_dark_url', 'value' => '', 'type' => 'string', 'group' => 'general', 'is_public' => true, 'description' => 'URL for the dark variant logo'],

            // ── Social ────────────────────────────────────────────────────────
            ['key' => 'social_facebook', 'value' => '', 'type' => 'string', 'group' => 'social', 'is_public' => true, 'description' => 'Facebook page URL'],
            ['key' => 'social_twitter', 'value' => '', 'type' => 'string', 'group' => 'social', 'is_public' => true, 'description' => 'Twitter/X profile URL'],
            ['key' => 'social_instagram', 'value' => '', 'type' => 'string', 'group' => 'social', 'is_public' => true, 'description' => 'Instagram profile URL'],
            ['key' => 'social_youtube', 'value' => '', 'type' => 'string', 'group' => 'social', 'is_public' => true, 'description' => 'YouTube channel URL'],
            ['key' => 'social_linkedin', 'value' => '', 'type' => 'string', 'group' => 'social', 'is_public' => true, 'description' => 'LinkedIn page URL'],

            // ── Appearance ────────────────────────────────────────────────────
            ['key' => 'footer_text', 'value' => '© 2026 Beat the Streets. All rights reserved.', 'type' => 'text', 'group' => 'appearance', 'is_public' => true, 'description' => 'Footer copyright text'],
            ['key' => 'maintenance_mode', 'value' => '0', 'type' => 'boolean', 'group' => 'appearance', 'is_public' => false, 'description' => 'Enable maintenance mode (blocks frontend)'],
            ['key' => 'maintenance_message', 'value' => 'We are under maintenance. Please check back later.', 'type' => 'text', 'group' => 'appearance', 'is_public' => false, 'description' => 'Message shown during maintenance'],

            // ── SEO ───────────────────────────────────────────────────────────
            ['key' => 'meta_title', 'value' => 'Beat the Streets — Empowering Youth Through Opportunity', 'type' => 'string', 'group' => 'seo', 'is_public' => true, 'description' => 'Default HTML meta title'],
            ['key' => 'meta_description', 'value' => 'Beat the Streets provides career assessments, job opportunities, and programs for young people.', 'type' => 'text', 'group' => 'seo', 'is_public' => true, 'description' => 'Default meta description'],
            ['key' => 'meta_keywords', 'value' => 'youth, careers, jobs, assessment, programs, nonprofit', 'type' => 'string', 'group' => 'seo', 'is_public' => true, 'description' => 'Default meta keywords'],
            ['key' => 'google_analytics_id', 'value' => '', 'type' => 'string', 'group' => 'seo', 'is_public' => false, 'description' => 'Google Analytics measurement ID (G-XXXXXXXXXX)'],

            // ── Integrations (public-facing keys the frontend needs) ──────────
            ['key' => 'stripe_publishable_key', 'value' => '', 'type' => 'string', 'group' => 'integrations', 'is_public' => true, 'description' => 'Stripe publishable key (pk_live_... or pk_test_...) — safe to expose to frontend'],
            ['key' => 'google_maps_api_key', 'value' => '', 'type' => 'string', 'group' => 'integrations', 'is_public' => true, 'description' => 'Google Maps JavaScript API key for the contact/address map embed'],
            ['key' => 'recaptcha_site_key', 'value' => '', 'type' => 'string', 'group' => 'integrations', 'is_public' => true, 'description' => 'Google reCAPTCHA v3 site key — safe to expose; secret key stays server-side only'],
            ['key' => 'reverb_app_key', 'value' => '', 'type' => 'string', 'group' => 'integrations', 'is_public' => true, 'description' => 'Laravel Reverb app key for Laravel Echo WebSocket connection'],
            ['key' => 'reverb_host', 'value' => 'localhost', 'type' => 'string', 'group' => 'integrations', 'is_public' => true, 'description' => 'Reverb WebSocket host'],
            ['key' => 'reverb_port', 'value' => '8080', 'type' => 'integer', 'group' => 'integrations', 'is_public' => true, 'description' => 'Reverb WebSocket port'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}

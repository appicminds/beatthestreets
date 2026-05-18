<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolePermissionSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // ── Roles ──────────────────────────────────────────────────────
        $superAdmin = Role::findOrCreate('Super Admin', 'web');
        $admin = Role::findOrCreate('Admin', 'web');
        $editor = Role::findOrCreate('Editor', 'web');
        $manager = Role::findOrCreate('Manager', 'web');
        Role::findOrCreate('Frontend User', 'web');

        // ── Permissions (grouped by module) ───────────────────────────
        $permissions = [
            // Dashboard
            'view-dashboard',

            // Users (Module 1 / 22)
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',
            'activate-users',
            'deactivate-users',
            'impersonate-users',
            'export-users',
            'import-users',

            // Roles & Permissions (Module 16)
            'view-roles',
            'create-roles',
            'edit-roles',
            'delete-roles',
            'assign-permissions',

            // Assessments / Decks (Module 2)
            'view-assessment-decks',
            'create-assessment-decks',
            'edit-assessment-decks',
            'delete-assessment-decks',
            'publish-assessment-decks',

            // Assessment Slides
            'view-assessment-slides',
            'create-assessment-slides',
            'edit-assessment-slides',
            'delete-assessment-slides',

            // Assessment Attempts & Results
            'view-assessment-attempts',
            'view-assessment-results',
            'export-assessment-results',
            'delete-assessment-attempts',

            // Archetypes
            'view-archetypes',
            'create-archetypes',
            'edit-archetypes',
            'delete-archetypes',

            // Careers (Module 5 / 19)
            'view-careers',
            'create-careers',
            'edit-careers',
            'delete-careers',
            'import-careers',
            'export-careers',
            'sync-onet-careers',

            // Jobs (Module 10)
            'view-jobs',
            'create-jobs',
            'edit-jobs',
            'delete-jobs',
            'publish-jobs',
            'export-jobs',

            // Job Applications
            'view-job-applications',
            'review-job-applications',
            'update-job-application-status',
            'delete-job-applications',
            'export-job-applications',

            // Programs (Module 11)
            'view-programs',
            'create-programs',
            'edit-programs',
            'delete-programs',
            'publish-programs',

            // Events (Module 12)
            'view-events',
            'create-events',
            'edit-events',
            'delete-events',
            'publish-events',
            'cancel-events',
            'export-events',

            // Event Registrations
            'view-event-registrations',
            'manage-event-registrations',
            'export-event-registrations',

            // Donations (Module 8)
            'view-donations',
            'refund-donations',
            'export-donations',
            'view-donation-tiers',
            'create-donation-tiers',
            'edit-donation-tiers',
            'delete-donation-tiers',
            'view-donation-subscriptions',
            'cancel-donation-subscriptions',

            // Pages / Page Builder (Module 9)
            'view-pages',
            'create-pages',
            'edit-pages',
            'delete-pages',
            'publish-pages',
            'manage-page-sections',

            // Testimonials
            'view-testimonials',
            'create-testimonials',
            'edit-testimonials',
            'delete-testimonials',

            // Services
            'view-services',
            'create-services',
            'edit-services',
            'delete-services',

            // Contact (Module 14)
            'view-contact-submissions',
            'reply-contact-submissions',
            'delete-contact-submissions',
            'export-contact-submissions',

            // Settings (Module 13)
            'view-settings',
            'edit-settings',

            // Addresses
            'view-addresses',
            'create-addresses',
            'edit-addresses',
            'delete-addresses',

            // API Keys (Module 15)
            'view-api-keys',
            'create-api-keys',
            'edit-api-keys',
            'delete-api-keys',
            'test-api-keys',

            // Notifications (Module 23)
            'view-notifications',
            'send-notifications',
            'delete-notifications',
            'manage-notification-templates',
            'manage-notification-preferences',

            // Activity Log (Module 17)
            'view-activity-log',
            'export-activity-log',

            // Media
            'view-media',
            'upload-media',
            'delete-media',

            // Reports / Analytics (Module 18)
            'view-reports',
            'export-reports',

            // Profile (Module 7)
            'view-own-profile',
            'edit-own-profile',
            'delete-own-profile',
            'export-own-profile',
        ];

        foreach ($permissions as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        // ── Assign permissions to roles ────────────────────────────────

        // Super Admin — all permissions
        $superAdmin->syncPermissions(Permission::all());

        // Admin — all except API keys and role management
        $adminPerms = Permission::whereNotIn('name', [
            'view-api-keys',
            'create-api-keys',
            'edit-api-keys',
            'delete-api-keys',
            'test-api-keys',
            'create-roles',
            'delete-roles',
            'assign-permissions',
        ])->get();
        $admin->syncPermissions($adminPerms);

        // Editor — content management only
        $editor->syncPermissions([
            'view-dashboard',
            'view-jobs',
            'create-jobs',
            'edit-jobs',
            'publish-jobs',
            'view-programs',
            'create-programs',
            'edit-programs',
            'publish-programs',
            'view-events',
            'create-events',
            'edit-events',
            'publish-events',
            'view-pages',
            'create-pages',
            'edit-pages',
            'publish-pages',
            'manage-page-sections',
            'view-testimonials',
            'create-testimonials',
            'edit-testimonials',
            'view-services',
            'create-services',
            'edit-services',
            'view-media',
            'upload-media',
            'view-assessment-decks',
            'create-assessment-decks',
            'edit-assessment-decks',
            'view-assessment-slides',
            'create-assessment-slides',
            'edit-assessment-slides',
            'view-archetypes',
            'create-archetypes',
            'edit-archetypes',
            'view-careers',
            'create-careers',
            'edit-careers',
        ]);

        // Manager — operations: jobs, events, registrations, applications, contact, donations view
        $manager->syncPermissions([
            'view-dashboard',
            'view-users',
            'view-jobs',
            'view-job-applications',
            'review-job-applications',
            'update-job-application-status',
            'export-job-applications',
            'view-events',
            'cancel-events',
            'view-event-registrations',
            'manage-event-registrations',
            'export-event-registrations',
            'view-donations',
            'view-donation-tiers',
            'view-donation-subscriptions',
            'view-contact-submissions',
            'reply-contact-submissions',
            'view-notifications',
            'view-assessment-attempts',
            'view-assessment-results',
            'view-reports',
            'view-activity-log',
        ]);
    }
}


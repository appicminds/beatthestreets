<?php

use App\Http\Controllers\Cms\AssessmentsController;
use App\Http\Controllers\Cms\AuthController as CmsAuthController;
use App\Http\Controllers\Cms\CareersController;
use App\Http\Controllers\Cms\ContactsController;
use App\Http\Controllers\Cms\DashboardController;
use App\Http\Controllers\Cms\DonationsController;
use App\Http\Controllers\Cms\EventsController;
use App\Http\Controllers\Cms\GalleryController;
use App\Http\Controllers\Cms\ImpactVideosController;
use App\Http\Controllers\Cms\JobsController;
use App\Http\Controllers\Cms\NotificationController as CmsNotificationController;
use App\Http\Controllers\Cms\PagesController;
use App\Http\Controllers\Cms\ProgramsController;
use App\Http\Controllers\Cms\ResourcesController;
use App\Http\Controllers\Cms\RolesController;
use App\Http\Controllers\Cms\ServicesController;
use App\Http\Controllers\Cms\SettingsController;
use App\Http\Controllers\Cms\TeamController;
use App\Http\Controllers\Cms\UserController as CmsUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('cms.login');
});

// ─── CMS Routes ────────────────────────────────────────────────────────────────
Route::prefix('cms')->name('cms.')->group(function () {

    // Public (guest)
    Route::middleware('guest')->group(function () {
        Route::get('login', [CmsAuthController::class, 'showLogin'])->name('login');
        Route::post('login', [CmsAuthController::class, 'login'])->name('login.post');
    });

    Route::post('logout', [CmsAuthController::class, 'logout'])->name('logout')
        ->middleware('auth');

    // Protected
    Route::middleware(\App\Http\Middleware\CmsAccess::class)->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.alias');

        // Users
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [CmsUserController::class, 'index'])->name('index');
            Route::get('/export', [CmsUserController::class, 'export'])->name('export');
            Route::post('/import', [CmsUserController::class, 'import'])->name('import');
            Route::get('/{user}', [CmsUserController::class, 'show'])->name('show');
            Route::post('/{user}/toggle-status', [CmsUserController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Roles & Permissions
        Route::get('roles', [RolesController::class, 'index'])->name('roles.index');
        Route::post('roles/permissions/toggle', [RolesController::class, 'togglePermission'])->name('roles.permissions.toggle');
        Route::post('roles/users/{user}/assign', [RolesController::class, 'assignRole'])->name('roles.users.assign');

        // ── Content ─────────────────────────────────────────────────────────────────────
        // Pages
        Route::prefix('pages')->name('pages.')->group(function () {
            Route::get('/', [PagesController::class, 'index'])->name('index');
            Route::get('/create', [PagesController::class, 'create'])->name('create');
            Route::post('/', [PagesController::class, 'store'])->name('store');
            Route::post('/upload-image', [PagesController::class, 'uploadImage'])->name('upload-image');
            Route::get('/{page}/edit', [PagesController::class, 'edit'])->name('edit');
            Route::put('/{page}', [PagesController::class, 'update'])->name('update');
            Route::delete('/{page}', [PagesController::class, 'destroy'])->name('destroy');

            // Testimonials
            Route::post('/testimonials', [PagesController::class, 'storeTestimonial'])->name('testimonials.store');
            Route::put('/testimonials/{testimonial}', [PagesController::class, 'updateTestimonial'])->name('testimonials.update');
            Route::delete('/testimonials/{testimonial}', [PagesController::class, 'destroyTestimonial'])->name('testimonials.destroy');

            // Post Categories (modal CRUD)
            Route::post('/post-categories', [PagesController::class, 'storeCategory'])->name('post-categories.store');
            Route::put('/post-categories/{postCategory}', [PagesController::class, 'updateCategory'])->name('post-categories.update');
            Route::delete('/post-categories/{postCategory}', [PagesController::class, 'destroyCategory'])->name('post-categories.destroy');

            // Blog Posts
            Route::get('/posts/create', [PagesController::class, 'createPost'])->name('posts.create');
            Route::post('/posts', [PagesController::class, 'storePost'])->name('posts.store');
            Route::get('/posts/{post}/edit', [PagesController::class, 'editPost'])->name('posts.edit');
            Route::put('/posts/{post}', [PagesController::class, 'updatePost'])->name('posts.update');
            Route::delete('/posts/{post}', [PagesController::class, 'destroyPost'])->name('posts.destroy');
        });

        // Contacts
        Route::prefix('contacts')->name('contacts.')->group(function () {
            Route::get('/', [ContactsController::class, 'index'])->name('index');
            Route::patch('/{contact}/status', [ContactsController::class, 'updateStatus'])->name('status');
            Route::delete('/{contact}', [ContactsController::class, 'destroy'])->name('destroy');
            Route::get('/export', [ContactsController::class, 'export'])->name('export');
        });

        Route::prefix('programs')->name('programs.')->group(function () {
            Route::get('/', [ProgramsController::class, 'index'])->name('index');
            Route::get('/export', [ProgramsController::class, 'export'])->name('export');
            Route::post('/import', [ProgramsController::class, 'import'])->name('import');
            Route::get('/create', [ProgramsController::class, 'create'])->name('create');
            Route::post('/', [ProgramsController::class, 'store'])->name('store');
            Route::post('/upload-image', [ProgramsController::class, 'uploadImage'])->name('upload-image');
            Route::get('/{program}/edit', [ProgramsController::class, 'edit'])->name('edit');
            Route::put('/{program}', [ProgramsController::class, 'update'])->name('update');
            Route::delete('/{program}', [ProgramsController::class, 'destroy'])->name('destroy');
        });

        // Jobs & Applicants
        Route::prefix('jobs')->name('jobs.')->group(function () {
            Route::get('/', [JobsController::class, 'index'])->name('index');
            Route::get('/export', [JobsController::class, 'export'])->name('export');
            Route::post('/import', [JobsController::class, 'import'])->name('import');
            Route::get('/create', [JobsController::class, 'create'])->name('create');
            Route::post('/', [JobsController::class, 'store'])->name('store');
            Route::get('/{job}/edit', [JobsController::class, 'edit'])->name('edit');
            Route::put('/{job}', [JobsController::class, 'update'])->name('update');
            Route::delete('/{job}', [JobsController::class, 'destroy'])->name('destroy');
            Route::get('/applications', [JobsController::class, 'applications'])->name('applications');
            Route::get('/applications/export', [JobsController::class, 'exportApplications'])->name('applications.export');
            Route::patch('/applications/{application}/status', [JobsController::class, 'updateApplicationStatus'])->name('applications.status');
        });

        // Events & Registrations
        Route::prefix('events')->name('events.')->group(function () {
            Route::get('/', [EventsController::class, 'index'])->name('index');
            Route::get('/export', [EventsController::class, 'export'])->name('export');
            Route::post('/import', [EventsController::class, 'import'])->name('import');
            Route::get('/create', [EventsController::class, 'create'])->name('create');
            Route::post('/', [EventsController::class, 'store'])->name('store');
            Route::post('/upload-image', [EventsController::class, 'uploadImage'])->name('upload-image');
            Route::post('/categories', [EventsController::class, 'storeCategory'])->name('categories.store');
            Route::get('/{event}/edit', [EventsController::class, 'edit'])->name('edit');
            Route::put('/{event}', [EventsController::class, 'update'])->name('update');
            Route::delete('/{event}', [EventsController::class, 'destroy'])->name('destroy');
            Route::get('/registrations', [EventsController::class, 'registrations'])->name('registrations');
            Route::get('/registrations/export', [EventsController::class, 'exportRegistrations'])->name('registrations.export');
            Route::patch('/registrations/{registration}/status', [EventsController::class, 'updateRegistrationStatus'])->name('registrations.status');
        });

        // Impact Videos
        Route::prefix('impact')->name('impact.')->group(function () {
            Route::get('/', [ImpactVideosController::class, 'index'])->name('index');
            Route::get('/create', [ImpactVideosController::class, 'create'])->name('create');
            Route::post('/', [ImpactVideosController::class, 'store'])->name('store');
            Route::post('/upload-thumbnail', [ImpactVideosController::class, 'uploadThumbnail'])->name('upload-thumbnail');
            Route::get('/{video}/edit', [ImpactVideosController::class, 'edit'])->name('edit');
            Route::put('/{video}', [ImpactVideosController::class, 'update'])->name('update');
            Route::delete('/{video}', [ImpactVideosController::class, 'destroy'])->name('destroy');
        });

        // Gallery
        Route::prefix('gallery')->name('gallery.')->group(function () {
            Route::get('/', [GalleryController::class, 'index'])->name('index');
            Route::get('/create', [GalleryController::class, 'create'])->name('create');
            Route::post('/', [GalleryController::class, 'store'])->name('store');
            Route::post('/upload-image', [GalleryController::class, 'uploadImage'])->name('upload-image');
            Route::get('/{image}/edit', [GalleryController::class, 'edit'])->name('edit');
            Route::put('/{image}', [GalleryController::class, 'update'])->name('update');
            Route::delete('/{image}', [GalleryController::class, 'destroy'])->name('destroy');
        });

        // ── Assessments & Careers ────────────────────────────────────────────────
        Route::prefix('assessments')->name('assessments.')->group(function () {
            // Decks
            Route::prefix('decks')->name('decks.')->group(function () {
                Route::get('/', [AssessmentsController::class, 'decks'])->name('index');
                Route::get('/create', [AssessmentsController::class, 'createDeck'])->name('create');
                Route::post('/', [AssessmentsController::class, 'storeDeck'])->name('store');
                Route::get('/{deck}/edit', [AssessmentsController::class, 'editDeck'])->name('edit');
                Route::put('/{deck}', [AssessmentsController::class, 'updateDeck'])->name('update');
                Route::delete('/{deck}', [AssessmentsController::class, 'destroyDeck'])->name('destroy');
                Route::patch('/{deck}/toggle', [AssessmentsController::class, 'toggleDeck'])->name('toggle');

                // Slides nested under deck
                Route::prefix('/{deck}/slides')->name('slides.')->group(function () {
                    Route::get('/', [AssessmentsController::class, 'slides'])->name('index');
                    Route::get('/create', [AssessmentsController::class, 'createSlide'])->name('create');
                    Route::post('/', [AssessmentsController::class, 'storeSlide'])->name('store');
                    Route::get('/{slide}/edit', [AssessmentsController::class, 'editSlide'])->name('edit');
                    Route::put('/{slide}', [AssessmentsController::class, 'updateSlide'])->name('update');
                    Route::delete('/{slide}', [AssessmentsController::class, 'destroySlide'])->name('destroy');

                    // Options nested under slide
                    Route::prefix('/{slide}/options')->name('options.')->group(function () {
                        Route::post('/', [AssessmentsController::class, 'storeOption'])->name('store');
                        Route::put('/{option}', [AssessmentsController::class, 'updateOption'])->name('update');
                        Route::delete('/{option}', [AssessmentsController::class, 'destroyOption'])->name('destroy');
                    });
                });
            });

            // Attempts
            Route::get('/attempts', [AssessmentsController::class, 'attempts'])->name('attempts.index');
            Route::get('/decks/export', [AssessmentsController::class, 'exportDecks'])->name('decks.export');
            Route::get('/slides/export', [AssessmentsController::class, 'exportSlides'])->name('slides.export');
        });
        // Careers CRUD + O*NET sync
        Route::prefix('careers')->name('careers.')->group(function () {
            Route::get('/', [CareersController::class, 'index'])->name('index');
            Route::get('/export', [CareersController::class, 'export'])->name('export');
            Route::post('/import', [CareersController::class, 'import'])->name('import');
            Route::get('/create', [CareersController::class, 'create'])->name('create');
            Route::post('/', [CareersController::class, 'store'])->name('store');
            Route::post('/sync-onet', [CareersController::class, 'syncOnet'])->name('sync-onet');
            Route::get('/{career}/edit', [CareersController::class, 'edit'])->name('edit');
            Route::put('/{career}', [CareersController::class, 'update'])->name('update');
            Route::delete('/{career}', [CareersController::class, 'destroy'])->name('destroy');
        });

        // ── About Page Content ────────────────────────────────────────────────
        // Team Members
        Route::prefix('team')->name('team.')->group(function () {
            Route::get('/', [TeamController::class, 'index'])->name('index');
            Route::get('/create', [TeamController::class, 'create'])->name('create');
            Route::post('/', [TeamController::class, 'store'])->name('store');
            Route::post('/upload-photo', [TeamController::class, 'uploadPhoto'])->name('upload-photo');
            Route::get('/{member}/edit', [TeamController::class, 'edit'])->name('edit');
            Route::put('/{member}', [TeamController::class, 'update'])->name('update');
            Route::delete('/{member}', [TeamController::class, 'destroy'])->name('destroy');
        });

        // Services & Workshops
        Route::prefix('services')->name('services.')->group(function () {
            Route::get('/', [ServicesController::class, 'index'])->name('index');
            Route::get('/export', [ServicesController::class, 'export'])->name('export');
            Route::post('/import', [ServicesController::class, 'import'])->name('import');
            Route::get('/create', [ServicesController::class, 'create'])->name('create');
            Route::post('/', [ServicesController::class, 'store'])->name('store');
            Route::post('/upload-image', [ServicesController::class, 'uploadImage'])->name('upload-image');
            Route::get('/{service}/edit', [ServicesController::class, 'edit'])->name('edit');
            Route::put('/{service}', [ServicesController::class, 'update'])->name('update');
            Route::delete('/{service}', [ServicesController::class, 'destroy'])->name('destroy');
        });

        // Resources
        Route::prefix('resources')->name('resources.')->group(function () {
            Route::get('/', [ResourcesController::class, 'index'])->name('index');
            Route::get('/create', [ResourcesController::class, 'create'])->name('create');
            Route::post('/', [ResourcesController::class, 'store'])->name('store');
            Route::post('/upload-thumbnail', [ResourcesController::class, 'uploadThumbnail'])->name('upload-thumbnail');
            Route::get('/{resource}/edit', [ResourcesController::class, 'edit'])->name('edit');
            Route::put('/{resource}', [ResourcesController::class, 'update'])->name('update');
            Route::delete('/{resource}', [ResourcesController::class, 'destroy'])->name('destroy');
        });

        // ── Finance ──────────────────────────────────────────────────────────────
        Route::prefix('donations')->name('donations.')->group(function () {
            Route::get('/', [DonationsController::class, 'index'])->name('index');
            Route::get('/export', [DonationsController::class, 'export'])->name('export');
            Route::patch('{donation}/refund', [DonationsController::class, 'refund'])->name('refund');

            Route::prefix('tiers')->name('tiers.')->group(function () {
                Route::get('/', [DonationsController::class, 'tiers'])->name('index');
                Route::get('/export', [DonationsController::class, 'exportTiers'])->name('export');
                Route::post('/import', [DonationsController::class, 'importTiers'])->name('import');
                Route::get('create', [DonationsController::class, 'createTier'])->name('create');
                Route::post('/', [DonationsController::class, 'storeTier'])->name('store');
                Route::get('{tier}/edit', [DonationsController::class, 'editTier'])->name('edit');
                Route::put('{tier}', [DonationsController::class, 'updateTier'])->name('update');
                Route::delete('{tier}', [DonationsController::class, 'destroyTier'])->name('destroy');
            });
        });

        // Notifications
        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [CmsNotificationController::class, 'index'])->name('index');
            Route::get('/export', [CmsNotificationController::class, 'export'])->name('export');

            // Notification Templates CRUD
            Route::prefix('templates')->name('templates.')->group(function () {
                Route::get('/', [CmsNotificationController::class, 'templates'])->name('index');
                Route::get('/create', [CmsNotificationController::class, 'createTemplate'])->name('create');
                Route::post('/', [CmsNotificationController::class, 'storeTemplate'])->name('store');
                Route::get('/{template}/edit', [CmsNotificationController::class, 'editTemplate'])->name('edit');
                Route::put('/{template}', [CmsNotificationController::class, 'updateTemplate'])->name('update');
                Route::delete('/{template}', [CmsNotificationController::class, 'destroyTemplate'])->name('destroy');
            });
        });

        // ── System ───────────────────────────────────────────────────────────────
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingsController::class, 'index'])->name('index');
            Route::post('/', [SettingsController::class, 'update'])->name('update');

            // API Keys
            Route::get('api-keys', [SettingsController::class, 'apiKeys'])->name('api-keys');
            Route::post('api-keys', [SettingsController::class, 'storeApiKey'])->name('api-keys.store');
            Route::put('api-keys/{apiKey}', [SettingsController::class, 'updateApiKey'])->name('api-keys.update');
            Route::delete('api-keys/{apiKey}', [SettingsController::class, 'destroyApiKey'])->name('api-keys.destroy');

            // Addresses
            Route::post('addresses', [SettingsController::class, 'storeAddress'])->name('addresses.store');
            Route::put('addresses/{address}', [SettingsController::class, 'updateAddress'])->name('addresses.update');
            Route::delete('addresses/{address}', [SettingsController::class, 'destroyAddress'])->name('addresses.destroy');

            Route::get('activity', [SettingsController::class, 'activity'])->name('activity');
        });
    });
});


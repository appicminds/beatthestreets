<?php

use App\Http\Controllers\Api\V1\DonationController;
use App\Http\Controllers\Api\V1\AssessmentController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EventController;
use App\Http\Controllers\Api\V1\JobController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\PageController;
use App\Http\Controllers\Api\V1\ProfileController;
use App\Http\Controllers\Api\V1\ProgramController;
use App\Http\Controllers\Api\V1\SettingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::get('google/redirect', [AuthController::class, 'googleRedirect']);
    Route::get('google/callback', [AuthController::class, 'googleCallback']);

    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);

    // Email verification — public (user may not have a valid token after logout)
    Route::post('verify-email', [AuthController::class, 'verifyEmail']);
    Route::post('resend-verification', [AuthController::class, 'resendVerification']);

    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureUserIsActive::class])->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

Route::prefix('assessments')->group(function () {
    // Public
    Route::get('/', [AssessmentController::class, 'index']);

    // Attempts MUST come before /{slug} wildcard to avoid capture
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureUserIsActive::class])->group(function () {
        Route::get('/attempts/{publicId}', [AssessmentController::class, 'attempt']);
        Route::get('/attempts/{publicId}/result', [AssessmentController::class, 'result']);
        Route::get('/attempts/{publicId}/progress', [AssessmentController::class, 'progress']);
        Route::get('/attempts/{publicId}/pdf', [AssessmentController::class, 'downloadPdf']);

        Route::get('/{slug}', [AssessmentController::class, 'show']);
        Route::get('/{slug}/slides', [AssessmentController::class, 'slides']);
        Route::post('/{slug}/start', [AssessmentController::class, 'start']);
        Route::post('/{slug}/respond', [AssessmentController::class, 'respond']);
        Route::post('/{slug}/complete', [AssessmentController::class, 'complete']);
    });
});

// Result shortcuts (by deck type)
Route::prefix('results')->middleware(['auth:sanctum', \App\Http\Middleware\EnsureUserIsActive::class])->group(function () {
    Route::get('/learning-style', [AssessmentController::class, 'learningStyleResult']);
    Route::get('/career', [AssessmentController::class, 'careerResult']);
    Route::get('/big-five', [AssessmentController::class, 'bigFiveResult']);
});

// Public share link
Route::get('/results/share/{shareToken}', [AssessmentController::class, 'shareResult']);

// Careers
Route::prefix('careers')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\V1\CareerController::class, 'index']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureUserIsActive::class])->group(function () {
        Route::get('/matches', [\App\Http\Controllers\Api\V1\CareerController::class, 'myMatches']);
    });
    Route::get('/{slug}', [\App\Http\Controllers\Api\V1\CareerController::class, 'show']);
});

Route::prefix('jobs')->group(function () {
    Route::get('/', [JobController::class, 'index']);
    Route::get('/{job:slug}', [JobController::class, 'show']);
    Route::post('/{job:slug}/apply', [JobController::class, 'apply']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureUserIsActive::class])->group(function () {
        Route::get('/my-applications', [JobController::class, 'myApplications']);
        Route::get('/my-applications/{id}', [JobController::class, 'showApplication']);
    });
});

Route::prefix('programs')->group(function () {
    Route::get('/', [ProgramController::class, 'index']);
    Route::get('/{slug}', [ProgramController::class, 'show']);
});

Route::prefix('profile')->middleware(['auth:sanctum', \App\Http\Middleware\EnsureUserIsActive::class])->group(function () {
    Route::get('/', [ProfileController::class, 'show']);
    Route::put('/', [ProfileController::class, 'update']);
    Route::delete('/', [ProfileController::class, 'destroy']);
    Route::post('/avatar', [ProfileController::class, 'updateAvatar']);
    Route::post('/export', [ProfileController::class, 'export']);
});

Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureUserIsActive::class])->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('notifications')->middleware(['auth:sanctum', \App\Http\Middleware\EnsureUserIsActive::class])->group(function () {
    Route::get('/', [NotificationController::class, 'index']);
    Route::get('/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/read-all', [NotificationController::class, 'markAllRead']);
    Route::get('/preferences', [NotificationController::class, 'getPreferences']);
    Route::put('/preferences', [NotificationController::class, 'updatePreferences']);
    Route::post('/{id}/read', [NotificationController::class, 'markRead']);
    Route::delete('/{id}', [NotificationController::class, 'destroy']);
});

// Public settings & addresses (unauthenticated)
Route::get('settings', [SettingController::class, 'index']);
Route::get('addresses', [SettingController::class, 'addresses']);

// Public pages, testimonials, blog posts & contact form (unauthenticated)
Route::get('pages/{slug}', [PageController::class, 'show']);
Route::get('testimonials', [PageController::class, 'testimonials']);
Route::get('post-categories', [PageController::class, 'postCategories']);
Route::get('posts', [PageController::class, 'posts']);
Route::get('posts/{slug}', [PageController::class, 'showPost']);
Route::post('contact', [PageController::class, 'contact']);

// Events (public)
Route::prefix('events')->group(function () {
    Route::get('/', [EventController::class, 'index']);
    Route::get('/upcoming', [EventController::class, 'upcoming']);
    Route::get('/impact', [EventController::class, 'impactVideos']);
    Route::get('/gallery', [EventController::class, 'gallery']);
    Route::get('/{slug}', [EventController::class, 'show']);
    Route::post('/{slug}/register', [EventController::class, 'register']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureUserIsActive::class])->group(function () {
        Route::get('/my-registrations', [EventController::class, 'myRegistrations']);
        Route::delete('/registrations/{registration}', [EventController::class, 'cancelRegistration']);
    });
});

// Donations
Route::prefix('donations')->group(function () {
    Route::get('tiers', [DonationController::class, 'tiers']);
    Route::post('webhook', [DonationController::class, 'webhook'])->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureUserIsActive::class])->group(function () {
        Route::post('checkout', [DonationController::class, 'checkout']);
        Route::get('history', [DonationController::class, 'history']);
    });
});

Route::any('{path}', function () {
    return \App\Helpers\ApiResponse::error('Endpoint not found', 404, null, 'ROUTE_NOT_FOUND');
})->where('path', '.*');

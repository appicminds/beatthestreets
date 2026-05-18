# 🌟 Beat the Streets — Laravel CMS + API Platform

## Complete Project Specification & Step-by-Step Implementation Guide

### Version: Final 1.0

> A Laravel-based monolithic application providing a **CMS (admin panel)** and **REST APIs** for the frontend. Inspired by Traitify's visual personality assessment platform with extended features for non-profit youth services (jobs, programs, events, donations).

---

## 📑 Table of Contents

### Part A — Architecture & Standards

1. [Tech Stack](#1-tech-stack)
2. [Architecture Principles](#2-architecture-principles)
3. [Unified API Response Standard](#3-unified-api-response-standard)
4. [Global Error Handling](#4-global-error-handling)
5. [N+1 Query Prevention](#5-n1-query-prevention)
6. [Thin Controllers Pattern](#6-thin-controllers-pattern)
7. [Notifications System](#7-notifications-system)
8. [Listing Page Filter Standard](#8-listing-page-filter-standard)
9. [Project Setup](#9-project-setup)
10. [Folder Structure](#10-folder-structure)

### Part B — Modules

11. [Module 1 — Authentication](#m1)
12. [Module 2 — Assessment Engine (Traitify-Style)](#m2)
13. [Module 3 — Learning Style Results](#m3)
14. [Module 4 — Career Assessment Results](#m4)
15. [Module 5 — Career Matches](#m5)
16. [Module 6 — Big Five Results](#m6)
17. [Module 7 — Account Settings](#m7)
18. [Module 8 — Donation (Stripe)](#m8)
19. [Module 9 — Page Builder / Landing](#m9)
20. [Module 10 — Job Portal & Applicants](#m10)
21. [Module 11 — Programs](#m11)
22. [Module 12 — Events & Registration](#m12)
23. [Module 13 — Site Settings](#m13)
24. [Module 14 — About & Contact Us](#m14)
25. [Module 15 — API Keys Management](#m15)
26. [Module 16 — Roles & Permissions](#m16)
27. [Module 17 — Activity Log](#m17)
28. [Module 18 — CMS Dashboard](#m18)
29. [Module 19 — O\*NET Career Scraper](#m19)
30. [Module 20 — Frontend APIs (Public)](#m20)
31. [Module 21 — Datatables (Import/Export)](#m21)
32. [Module 22 — Frontend User Status](#m22)
33. [Module 23 — Notifications Center](#m23)

### Part C — Execution

34. [Seeders Strategy](#seeders)
35. [📋 Step-by-Step Implementation Phases](#phases)

---

## 1. Tech Stack

| Layer             | Technology                                                           |
| ----------------- | -------------------------------------------------------------------- |
| **Framework**     | Laravel 11.x                                                         |
| **PHP**           | 8.2+                                                                 |
| **Database**      | MySQL 8                                                              |
| **Cache/Queue**   | Redis                                                                |
| **CMS UI**        | Filament 3 (matching site color scheme: blue + yellow)               |
| **Auth (API)**    | Laravel Sanctum                                                      |
| **OAuth**         | Laravel Socialite (Google)                                           |
| **Payments**      | Stripe (`laravel/cashier`)                                           |
| **AI**            | `openai-php/laravel`                                                 |
| **Roles**         | `spatie/laravel-permission`                                          |
| **Activity Log**  | `spatie/laravel-activitylog`                                         |
| **Media**         | `spatie/laravel-medialibrary`                                        |
| **Datatables**    | `yajra/laravel-datatables`                                           |
| **Excel/CSV**     | `maatwebsite/excel`                                                  |
| **PDF**           | `barryvdh/laravel-dompdf`                                            |
| **API Docs**      | `knuckleswtf/scribe`                                                 |
| **Notifications** | Laravel Notifications + `laravel/echo` (broadcast) + Pusher / Reverb |
| **Real-time**     | Laravel Reverb (WebSockets)                                          |
| **Scraping**      | Guzzle + DomCrawler                                                  |

---

## 2. Architecture Principles

### Layered Architecture

```
Route → Controller (thin) → FormRequest (validation) → Service (business logic) → Repository/Model → DB
                                                              ↓
                                                       API Resource (response)
```

### Rules

- ✅ Controllers: **max 10–15 lines per method** — only orchestrate
- ✅ Validation: **always** in `FormRequest` classes
- ✅ Business logic: **always** in `Service` classes
- ✅ Database queries: optimized with **eager loading** (`with()`, `load()`)
- ✅ Responses: **always** through `ApiResponse` helper or `JsonResource`
- ✅ Exceptions: caught globally → unified error response
- ✅ No raw arrays returned — use API Resources
- ✅ Wrap code in try-catch block

---

## 3. Unified API Response Standard

### Standard Success Response

```json
{
    "status": true,
    "message": "Operation successful",
    "data": {},
    "metadata": {
        "timestamp": "2026-04-30T10:00:00Z",
        "request_id": "uuid-v4",
        "pagination": {
            "current_page": 1,
            "per_page": 15,
            "total": 100,
            "last_page": 7,
            "from": 1,
            "to": 15
        }
    },
    "errors": null
}
```

### Standard Error Response

```json
{
    "status": false,
    "message": "Validation failed",
    "data": null,
    "metadata": {
        "timestamp": "2026-04-30T10:00:00Z",
        "request_id": "uuid-v4"
    },
    "errors": {
        "email": ["The email field is required."]
    },
    "error_code": "VALIDATION_ERROR"
}
```

### Helper: `app/Helpers/ApiResponse.php`

```php
<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ApiResponse
{
    public static function success(
        mixed $data = null,
        string $message = 'OK',
        int $code = 200,
        array $metadata = []
    ): JsonResponse {
        return response()->json([
            'status'   => true,
            'message'  => $message,
            'data'     => self::transformData($data),
            'metadata' => array_merge(self::baseMetadata(), self::paginationMeta($data), $metadata),
            'errors'   => null,
        ], $code);
    }

    public static function error(
        string $message = 'Something went wrong',
        int $code = 400,
        mixed $errors = null,
        string $errorCode = 'GENERIC_ERROR'
    ): JsonResponse {
        return response()->json([
            'status'     => false,
            'message'    => $message,
            'data'       => null,
            'metadata'   => self::baseMetadata(),
            'errors'     => $errors,
            'error_code' => $errorCode,
        ], $code);
    }

    protected static function baseMetadata(): array
    {
        return [
            'timestamp'  => now()->toIso8601String(),
            'request_id' => request()->header('X-Request-Id', (string) Str::uuid()),
        ];
    }

    protected static function paginationMeta($data): array
    {
        if ($data instanceof LengthAwarePaginator) {
            return [
                'pagination' => [
                    'current_page' => $data->currentPage(),
                    'per_page'     => $data->perPage(),
                    'total'        => $data->total(),
                    'last_page'    => $data->lastPage(),
                    'from'         => $data->firstItem(),
                    'to'           => $data->lastItem(),
                ],
            ];
        }
        return [];
    }

    protected static function transformData($data)
    {
        return $data instanceof LengthAwarePaginator ? $data->items() : $data;
    }
}
```

### Standard `error_code` Catalog

```
VALIDATION_ERROR        // 422
UNAUTHENTICATED         // 401
UNAUTHORIZED            // 403
RESOURCE_NOT_FOUND      // 404
ROUTE_NOT_FOUND         // 404
METHOD_NOT_ALLOWED      // 405
DUPLICATE_RESOURCE      // 409
RATE_LIMITED            // 429
SERVER_ERROR            // 500
SERVICE_UNAVAILABLE     // 503
USER_INACTIVE           // 403
PAYMENT_FAILED          // 402
THIRD_PARTY_ERROR       // 502
ASSESSMENT_INCOMPLETE   // 422
QUOTA_EXCEEDED          // 429
```

---

## 4. Global Error Handling

### `bootstrap/app.php`

```php
->withExceptions(function (Exceptions $exceptions) {
    $exceptions->render(function (Throwable $e, $request) {
        if (! $request->is('api/*')) return null;

        return match (true) {
            $e instanceof ValidationException        => ApiResponse::error('Validation failed', 422, $e->errors(), 'VALIDATION_ERROR'),
            $e instanceof AuthenticationException    => ApiResponse::error('Unauthenticated', 401, null, 'UNAUTHENTICATED'),
            $e instanceof AuthorizationException     => ApiResponse::error('Not allowed', 403, null, 'UNAUTHORIZED'),
            $e instanceof ModelNotFoundException     => ApiResponse::error('Resource not found', 404, null, 'RESOURCE_NOT_FOUND'),
            $e instanceof NotFoundHttpException      => ApiResponse::error('Endpoint not found', 404, null, 'ROUTE_NOT_FOUND'),
            $e instanceof MethodNotAllowedHttpException => ApiResponse::error('Method not allowed', 405, null, 'METHOD_NOT_ALLOWED'),
            $e instanceof ThrottleRequestsException  => ApiResponse::error('Too many requests', 429, null, 'RATE_LIMITED'),
            default => ApiResponse::error(
                config('app.debug') ? $e->getMessage() : 'Server error',
                500,
                config('app.debug') ? ['trace' => $e->getTrace()] : null,
                'SERVER_ERROR'
            ),
        };
    });
})
```

---

## 5. N+1 Query Prevention

### Mandatory

- ✅ Always use `with(['relation'])`, `withCount()`, `select()`
- ✅ `Model::preventLazyLoading()` enabled in dev
- ✅ Cache repeated queries with Redis

```php
// AppServiceProvider
public function boot(): void
{
    Model::preventLazyLoading(! app()->isProduction());
    Model::preventSilentlyDiscardingAttributes(! app()->isProduction());
}
```

---

## 6. Thin Controllers Pattern

```php
class JobController extends Controller
{
    public function __construct(private JobService $jobs) {}

    public function index(JobIndexRequest $request): JsonResponse
    {
        $jobs = $this->jobs->paginate($request->validated());
        return ApiResponse::success(JobResource::collection($jobs), 'Jobs fetched');
    }

    public function show(string $slug): JsonResponse
    {
        return ApiResponse::success(new JobResource($this->jobs->findBySlug($slug)));
    }

    public function apply(JobApplyRequest $request, string $slug): JsonResponse
    {
        $application = $this->jobs->apply($slug, $request->validated(), $request->file('resume'));
        return ApiResponse::success(new JobApplicationResource($application), 'Application submitted', 201);
    }
}
```

---

## 7. Notifications System

### Channels Supported

| Channel              | Use Case                              |
| -------------------- | ------------------------------------- |
| **Database**         | In-app bell icon (CMS + frontend)     |
| **Mail**             | Confirmations, alerts, password reset |
| **Broadcast**        | Real-time toast (Reverb/Pusher)       |
| **SMS** _(optional)_ | Critical alerts via Twilio            |

### Notification Catalog (where notifications are sent)

| Event                          | To Whom           | Channels             | Notification Class                                                         |
| ------------------------------ | ----------------- | -------------------- | -------------------------------------------------------------------------- |
| User registered                | User + Admin      | mail + database      | `WelcomeNotification`, `NewUserRegisteredAdminNotification`                |
| Email verification             | User              | mail                 | `VerifyEmailNotification`                                                  |
| Password reset requested       | User              | mail                 | `PasswordResetNotification`                                                |
| Profile updated                | User              | database             | `ProfileUpdatedNotification`                                               |
| Profile export ready           | User              | mail + database      | `ProfileExportReadyNotification`                                           |
| Account deactivated            | User              | mail                 | `AccountDeactivatedNotification`                                           |
| Assessment completed           | User + Admin      | database + mail      | `AssessmentCompletedNotification`                                          |
| AI narrative ready             | User              | database + broadcast | `ResultGeneratedNotification`                                              |
| Job application submitted      | Applicant + Admin | mail + database      | `JobApplicationReceivedNotification`, `NewJobApplicationAdminNotification` |
| Job application status changed | Applicant         | mail + database      | `ApplicationStatusUpdatedNotification`                                     |
| Event registration confirmed   | Attendee + Admin  | mail + database      | `EventRegistrationConfirmedNotification`                                   |
| Event waitlist promotion       | Attendee          | mail + database      | `WaitlistPromotedNotification`                                             |
| Event reminder (24h before)    | Attendee          | mail + database      | `EventReminderNotification`                                                |
| Event cancelled                | All registrants   | mail + broadcast     | `EventCancelledNotification`                                               |
| Donation successful            | Donor + Admin     | mail + database      | `DonationReceivedNotification`, `NewDonationAdminNotification`             |
| Recurring donation processed   | Donor             | mail                 | `RecurringDonationNotification`                                            |
| Donation failed                | Donor + Admin     | mail + database      | `DonationFailedNotification`                                               |
| Contact form submitted         | Admin             | mail + database      | `ContactFormSubmittedAdminNotification`                                    |
| New job posted                 | Subscribers       | mail + broadcast     | `NewJobPostedNotification`                                                 |
| New event posted               | Subscribers       | mail + broadcast     | `NewEventPostedNotification`                                               |
| O\*NET sync completed          | Admin             | database             | `OnetSyncCompletedNotification`                                            |
| O\*NET sync failed             | Admin             | mail + database      | `OnetSyncFailedNotification`                                               |
| AI quota threshold (80%)       | Admin             | mail + database      | `AIQuotaWarningNotification`                                               |
| Stripe webhook failure         | Admin             | mail + database      | `StripeWebhookFailedNotification`                                          |
| CMS user role changed          | Affected user     | mail + database      | `RoleChangedNotification`                                                  |

### Notification Preferences

Each user has preferences (per channel, per category):

```php
Schema::create('notification_preferences', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('category');                          // assessments, jobs, events, donations, system
    $table->boolean('via_mail')->default(true);
    $table->boolean('via_database')->default(true);
    $table->boolean('via_broadcast')->default(true);
    $table->timestamps();
    $table->unique(['user_id', 'category']);
});
```

### CMS Notification Templates

- Editable email subject/body per notification (with variable placeholders `{{user_name}}`, `{{job_title}}`, etc.)
- Stored in `notification_templates` table
- Preview before save

```php
Schema::create('notification_templates', function (Blueprint $table) {
    $table->id();
    $table->string('key')->unique();                     // welcome_email, application_received
    $table->string('name');
    $table->string('subject')->nullable();
    $table->longText('body_html');
    $table->longText('body_text')->nullable();
    $table->json('variables')->nullable();               // available placeholders
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
```

### Frontend In-App Notifications API

```http
GET    /api/v1/notifications                  # paginated, filterable
GET    /api/v1/notifications/unread-count
POST   /api/v1/notifications/{id}/read
POST   /api/v1/notifications/read-all
DELETE /api/v1/notifications/{id}
PUT    /api/v1/notifications/preferences
```

### Real-Time Broadcasting

- **Channel**: `App.Models.User.{userId}` (private)
- Frontend subscribes via Laravel Echo
- Toast pop-ups + bell badge increment

---

## 8. Listing Page Filter Standard

### 🎯 Universal Filter Capabilities (ALL listings — Frontend & CMS)

Every listing endpoint **MUST** support:

| Filter                   | Query Param                                   | Description                                 |
| ------------------------ | --------------------------------------------- | ------------------------------------------- |
| **Search**               | `search=keyword`                              | Full-text search across configured columns  |
| **Sort**                 | `sort=field` & `order=asc\|desc`              | Sortable columns (whitelisted per resource) |
| **Pagination**           | `page=N` & `per_page=N` (default 15, max 100) | Standard pagination                         |
| **Date Range**           | `from=YYYY-MM-DD` & `to=YYYY-MM-DD`           | Created/event date range                    |
| **Status**               | `status=active\|inactive` etc.                | Resource-specific statuses                  |
| **Trashed** _(CMS only)_ | `trashed=only\|with`                          | Include soft-deleted                        |

### 📋 Resource-Specific Filters

| Resource                | Additional Filters                                                                                |
| ----------------------- | ------------------------------------------------------------------------------------------------- |
| **Users**               | `role`, `is_active`, `verified`, `signup_source`, `department`                                    |
| **Assessments / Decks** | `type`, `is_active`, `is_quick_mode`                                                              |
| **Assessment Attempts** | `status`, `deck_id`, `user_id`, `completed_only`                                                  |
| **Careers**             | `search`, `location`, `education_level`, `min_match`, `max_match`, `sort=match\|title\|education` |
| **Jobs**                | `type` (full-time/internship/contract), `paid`, `location`, `department`, `is_active`             |
| **Job Applications**    | `job_id`, `status`, `date_from`, `date_to`, `reviewed_by`                                         |
| **Programs**            | `is_active`, `category`                                                                           |
| **Events**              | `category`, `status` (upcoming/past/cancelled), `is_paid`, `location`, `from`, `to`               |
| **Event Registrations** | `event_id`, `status`, `is_waitlisted`, `date_from`, `date_to`                                     |
| **Donations**           | `frequency`, `status`, `amount_min`, `amount_max`, `from`, `to`, `donor_id`                       |
| **Donation Tiers**      | `is_active`, `frequency_supported`                                                                |
| **Pages / Sections**    | `is_active`, `slug`                                                                               |
| **Testimonials**        | `is_active`, `featured`                                                                           |
| **Services**            | `is_active`                                                                                       |
| **Contact Submissions** | `status` (new/read/replied/archived), `from`, `to`                                                |
| **Activity Logs**       | `user_id`, `model`, `event` (created/updated/deleted), `from`, `to`                               |
| **Notifications**       | `read=true\|false`, `category`, `from`, `to`                                                      |
| **API Keys**            | `service`, `environment`, `is_active`                                                             |

### Implementation: Filter Pipeline

`app/Filters/AbstractFilter.php`:

```php
abstract class AbstractFilter
{
    protected array $filters = [];
    protected array $sortable = [];
    protected array $searchable = [];

    public function __construct(protected Request $request) {}

    public function apply(Builder $builder): Builder
    {
        // Search
        if ($search = $this->request->query('search')) {
            $builder->where(function ($q) use ($search) {
                foreach ($this->searchable as $col) {
                    $q->orWhere($col, 'like', "%{$search}%");
                }
            });
        }

        // Date range
        if ($from = $this->request->query('from')) $builder->where('created_at', '>=', $from);
        if ($to   = $this->request->query('to'))   $builder->where('created_at', '<=', $to);

        // Custom filters
        foreach ($this->filters as $key => $callback) {
            if ($value = $this->request->query($key)) {
                $callback($builder, $value);
            }
        }

        // Sort
        $sort  = $this->request->query('sort', 'created_at');
        $order = $this->request->query('order', 'desc');
        if (in_array($sort, $this->sortable, true)) {
            $builder->orderBy($sort, $order);
        }

        return $builder;
    }
}
```

Example concrete filter (`JobFilter`):

```php
class JobFilter extends AbstractFilter
{
    protected array $sortable   = ['title', 'created_at', 'type'];
    protected array $searchable = ['title', 'description', 'location'];

    protected array $filters = [];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'type'       => fn($q, $v) => $q->where('type', $v),
            'paid'       => fn($q, $v) => $q->where('is_paid', filter_var($v, FILTER_VALIDATE_BOOL)),
            'location'   => fn($q, $v) => $q->where('location', 'like', "%{$v}%"),
            'department' => fn($q, $v) => $q->where('department_id', $v),
            'is_active'  => fn($q, $v) => $q->where('is_active', filter_var($v, FILTER_VALIDATE_BOOL)),
        ];
    }
}
```

Used in service:

```php
public function paginate(Request $request): LengthAwarePaginator
{
    return (new JobFilter($request))
        ->apply(Job::query()->with('department:id,name')->withCount('applications'))
        ->paginate($request->query('per_page', 15));
}
```

### CMS Datatable Filters

- Filament tables use the same `Filter` classes via custom query closures
- Saved filter views per user (optional)
- Quick filter chips for common combos (e.g., "Pending applications this week")

---

## 9. Project Setup

```bash
composer create-project laravel/laravel beat-the-streets
cd beat-the-streets

composer require laravel/sanctum laravel/socialite laravel/cashier laravel/reverb
composer require spatie/laravel-permission spatie/laravel-activitylog spatie/laravel-medialibrary
composer require yajra/laravel-datatables maatwebsite/excel barryvdh/laravel-dompdf
composer require openai-php/laravel
composer require filament/filament:"^3.2"
composer require knuckleswtf/scribe --dev

php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider"
php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider"
php artisan reverb:install
php artisan filament:install --panels
php artisan storage:link
```

### `.env`

```env
APP_NAME="Beat the Streets"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_DATABASE=beat_the_streets

QUEUE_CONNECTION=redis
CACHE_STORE=redis
BROADCAST_CONNECTION=reverb

GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=

STRIPE_KEY=
STRIPE_SECRET=
STRIPE_WEBHOOK_SECRET=

OPENAI_API_KEY=

ONET_API_USERNAME=
ONET_API_PASSWORD=

REVERB_APP_ID=
REVERB_APP_KEY=
REVERB_APP_SECRET=
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http
```

---

## 10. Folder Structure

```
app/
├── Helpers/ApiResponse.php
├── Filters/
│   ├── AbstractFilter.php
│   ├── UserFilter.php
│   ├── JobFilter.php
│   ├── EventFilter.php
│   ├── CareerFilter.php
│   ├── DonationFilter.php
│   └── ...
├── Http/
│   ├── Controllers/Api/V1/
│   ├── Requests/
│   ├── Resources/
│   └── Middleware/
│       ├── ForceJsonResponse.php
│       ├── AssignRequestId.php
│       └── EnsureUserIsActive.php
├── Notifications/
│   ├── Auth/
│   ├── Assessments/
│   ├── Jobs/
│   ├── Events/
│   ├── Donations/
│   ├── System/
│   └── ...
├── Services/
│   ├── Auth/AuthService.php
│   ├── Assessment/
│   │   ├��─ AssessmentService.php
│   │   └── ArchetypeMapper.php
│   ├── Scoring/
│   │   ├── ScoringContract.php
│   │   ├── BaseScorer.php
│   │   ├── LearningStyleScorer.php
│   │   ├── CareerScorer.php
│   │   ├── BigFiveScorer.php
│   │   └── CustomScorer.php
│   ├── AI/
│   │   ├── OpenAIClient.php
│   │   ├── NarrativeService.php
│   │   └── ResultPromptBuilder.php
│   ├── CareerMatcher.php
│   ├── Job/JobService.php
│   ├── Event/EventService.php
│   ├── Donation/DonationService.php
│   ├── Stripe/StripeService.php
│   ├── PageBuilder/PageBuilderService.php
│   ├── Onet/OnetScraperService.php
│   ├── Notification/NotificationDispatcher.php
│   └── Settings/SettingService.php
├── Models/
├── Filament/
└── Console/Commands/
```

---

# Part B — Modules

<a id="m1"></a>

## Module 1 — Authentication

- Email/password + Google OAuth (Socialite)
- Sanctum tokens
- Email verification + password reset
- **Active/Inactive check** middleware on every authenticated request
- **Notifications**: WelcomeNotification, VerifyEmailNotification, PasswordResetNotification, NewUserRegisteredAdminNotification
- API: `/api/v1/auth/{register,login,logout,me,google/redirect,google/callback,forgot-password,reset-password}`
- **Filters (Users CMS)**: search, role, is_active, verified, signup_source, department, date range

---

<a id="m2"></a>

## Module 2 — Assessment Engine (Traitify-Style)

### Card Input Types

```php
enum CardType: string {
    case BINARY_ME_NOT_ME    = 'me_not_me';
    case BINARY_LIKE_DISLIKE = 'like_dislike';
    case BINARY_YES_NO       = 'yes_no';
    case MULTIPLE_CHOICE     = 'multiple_choice';
    case FREQUENCY_SCALE     = 'frequency';
    case LIKERT_5            = 'likert_5';
    case IMAGE_PICK          = 'image_pick';
    case SWIPE               = 'swipe';
}
```

### Assessment Types

| Type               | Slug                 | Scorer                |
| ------------------ | -------------------- | --------------------- |
| Learning Style     | `learning-style`     | `LearningStyleScorer` |
| Career Personality | `career-personality` | `CareerScorer`        |
| Big Five           | `big-five`           | `BigFiveScorer`       |
| Custom Deck        | `custom-{slug}`      | `CustomScorer`        |

### Database Schema

#### `assessment_decks`

```php
Schema::create('assessment_decks', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->enum('type', ['learning_style', 'career_personality', 'big_five', 'custom'])->index();
    $table->text('description')->nullable();
    $table->string('cover_image')->nullable();
    $table->string('icon')->nullable();
    $table->integer('total_slides')->default(0);
    $table->integer('estimated_minutes')->default(2);
    $table->boolean('is_quick_mode')->default(true);
    $table->boolean('shuffle_slides')->default(false);
    $table->boolean('show_progress_bar')->default(true);
    $table->boolean('allow_back_navigation')->default(true);
    $table->json('scoring_config')->nullable();
    $table->json('ai_prompt_config')->nullable();
    $table->integer('order')->default(0);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->softDeletes();
});
```

#### `assessment_slides`

```php
Schema::create('assessment_slides', function (Blueprint $table) {
    $table->id();
    $table->foreignId('deck_id')->constrained('assessment_decks')->cascadeOnDelete();
    $table->enum('card_type', [
        'me_not_me','like_dislike','yes_no','multiple_choice',
        'frequency','likert_5','image_pick','swipe'
    ]);
    $table->text('prompt')->nullable();
    $table->string('image')->nullable();
    $table->json('media')->nullable();
    $table->json('dimension_mapping');
    $table->integer('time_limit_seconds')->nullable();
    $table->boolean('auto_advance')->default(false);
    $table->integer('order')->default(0);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
```

#### `assessment_slide_options`

```php
Schema::create('assessment_slide_options', function (Blueprint $table) {
    $table->id();
    $table->foreignId('slide_id')->constrained('assessment_slides')->cascadeOnDelete();
    $table->string('label');
    $table->string('text')->nullable();
    $table->string('image')->nullable();
    $table->json('dimension_weights')->nullable();
    $table->integer('order')->default(0);
    $table->timestamps();
});
```

#### `assessment_attempts`

```php
Schema::create('assessment_attempts', function (Blueprint $table) {
    $table->id();
    $table->uuid('public_id')->unique();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('deck_id')->constrained('assessment_decks');
    $table->enum('status', ['in_progress','completed','abandoned'])->default('in_progress');
    $table->json('slide_order');
    $table->integer('total_slides');
    $table->integer('answered_slides')->default(0);
    $table->integer('total_time_ms')->nullable();
    $table->timestamp('started_at');
    $table->timestamp('completed_at')->nullable();
    $table->string('device')->nullable();
    $table->string('ip_address')->nullable();
    $table->timestamps();
    $table->index(['user_id','deck_id','status']);
});
```

#### `assessment_responses`

```php
Schema::create('assessment_responses', function (Blueprint $table) {
    $table->id();
    $table->foreignId('attempt_id')->constrained('assessment_attempts')->cascadeOnDelete();
    $table->foreignId('slide_id')->constrained('assessment_slides');
    $table->foreignId('option_id')->nullable()->constrained('assessment_slide_options');
    $table->string('answer_value')->nullable();
    $table->integer('reaction_time_ms')->nullable();
    $table->integer('slide_order_position');
    $table->timestamp('answered_at');
    $table->timestamps();
    $table->unique(['attempt_id','slide_id']);
});
```

#### `assessment_scores`

```php
Schema::create('assessment_scores', function (Blueprint $table) {
    $table->id();
    $table->foreignId('attempt_id')->constrained('assessment_attempts')->cascadeOnDelete();
    $table->string('dimension');
    $table->decimal('raw_score', 8, 2);
    $table->decimal('normalized_score', 5, 2);
    $table->enum('level', ['low','medium','high'])->nullable();
    $table->integer('rank')->nullable();
    $table->timestamps();
    $table->index(['attempt_id','dimension']);
});
```

#### `assessment_results`

```php
Schema::create('assessment_results', function (Blueprint $table) {
    $table->id();
    $table->foreignId('attempt_id')->constrained('assessment_attempts')->cascadeOnDelete();
    $table->foreignId('archetype_id')->nullable()->constrained();
    $table->string('personality_blend_title')->nullable();
    $table->text('blend_description')->nullable();
    $table->json('strengths')->nullable();
    $table->json('growth_areas')->nullable();
    $table->json('tools_to_use')->nullable();
    $table->json('dimension_explanations')->nullable();
    $table->json('career_suggestions')->nullable();
    $table->json('benefit_tags')->nullable();
    $table->text('summary')->nullable();
    $table->string('share_token')->unique()->nullable();
    $table->json('ai_metadata')->nullable();
    $table->timestamp('generated_at')->nullable();
    $table->timestamps();
});
```

#### `career_matches`

```php
Schema::create('career_matches', function (Blueprint $table) {
    $table->id();
    $table->foreignId('attempt_id')->constrained('assessment_attempts')->cascadeOnDelete();
    $table->foreignId('career_id')->constrained();
    $table->decimal('match_percentage', 5, 2);
    $table->string('education_level')->nullable();
    $table->json('matching_dimensions')->nullable();
    $table->integer('rank');
    $table->timestamps();
    $table->index(['attempt_id','rank']);
});
```

### Scoring (Backend Deterministic)

```php
interface ScoringContract
{
    public function calculateRawScores(AssessmentAttempt $attempt): array;
    public function normalize(array $rawScores): array;
    public function classifyLevels(array $normalizedScores): array;
    public function rank(array $normalizedScores): array;
}
```

### AI — Narrative ONLY

- ✅ Generates: `blend_description`, `strengths`, `growth_areas`, `tools_to_use`, `dimension_explanations`, `career_suggestions`, `summary`
- ❌ Does NOT calculate scores, archetypes, or match percentages

### Flow

```
start → respond (per slide) → complete →
   Scorer → ArchetypeMapper → CareerMatcher → AI Narrative → AssessmentResult
```

### Notifications

- `AssessmentCompletedNotification` (user + admin)
- `ResultGeneratedNotification` (broadcast to user when AI narrative is ready)

### API

```http
GET    /api/v1/assessments
GET    /api/v1/assessments/{slug}
GET    /api/v1/assessments/{slug}/slides
POST   /api/v1/assessments/{slug}/start
POST   /api/v1/assessments/{slug}/respond
POST   /api/v1/assessments/{slug}/complete
GET    /api/v1/assessments/attempts/{publicId}
```

### Filters (CMS)

- **Decks**: type, is_active, is_quick_mode, search
- **Slides**: deck_id, card_type, is_active
- **Attempts**: status, deck_id, user_id, completed_only, date range
- **Results**: deck_id, archetype_id, date range

---

<a id="m3"></a>

## Module 3 — Learning Style Results

- Read-only result view (uses unified flow)
- Personality blend, dimension chart (8 dimensions), 20 traits, share/PDF/print/retake
- API: `GET /api/v1/results/learning-style`

---

<a id="m4"></a>

## Module 4 — Career Assessment Results

- Archetype with video (CMS-managed)
- Top career matches (deterministic)
- API: `GET /api/v1/results/career`
- **Filters**: archetype_id (CMS view)

---

<a id="m5"></a>

## Module 5 — Career Matches

- Listing page with grid of career cards
- API: `GET /api/v1/careers`, `GET /api/v1/careers/{slug}`, `GET /api/v1/careers/matches`
- **Filters (frontend & CMS)**: search, location, education_level, min_match, max_match, sort=match|title|education

---

<a id="m6"></a>

## Module 6 — Big Five Results

- 5 dimensions (OCEAN), High/Med/Low bars
- AI-generated tools, growth, strengths, dimension explanations
- API: `GET /api/v1/results/big-five`

---

<a id="m7"></a>

## Module 7 — Account Settings

- Avatar, name, email, birthdate, department, bio
- Export profile (queued → email), soft delete
- API: `/api/v1/profile` (GET/PUT/DELETE), `/avatar`, `/export`
- **Notifications**: ProfileUpdatedNotification, ProfileExportReadyNotification, AccountDeactivatedNotification

---

<a id="m8"></a>

## Module 8 — Donation (Stripe)

- Tiers, frequency (One Time/Monthly/Quarterly/Annually), custom amount
- Stripe checkout + webhook
- API: `/api/v1/donations/{tiers,checkout,webhook,history}`
- **Notifications**: DonationReceivedNotification (donor + admin), DonationFailedNotification, RecurringDonationNotification, StripeWebhookFailedNotification
- **Filters (CMS)**: frequency, status, amount_min/max, date range, donor_id

---

<a id="m9"></a>

## Module 9 — Page Builder / Landing

- Section types: Hero / About / Services / Testimonials / Mission / Location / CTA / Custom HTML
- Drag-drop sections, JSON content
- API: `/api/v1/pages/{slug}`, `/testimonials`, `/services`
- **Filters (CMS)**: pages: is_active, slug; sections: type, page_id; testimonials: featured, is_active

---

<a id="m10"></a>

## Module 10 — Job Portal & Applicants

### Features

- Listings + filter tabs
- Application modal: Full Name, Email, Role, Resume (PDF/PNG/JPG max 5MB), Portfolio, Cover Letter
- Status workflow: pending → reviewed → shortlisted → interviewed → accepted/rejected
- Admin notes, bulk actions, applicant emails, resume preview/download

### API

```http
GET    /api/v1/jobs
GET    /api/v1/jobs/{slug}
POST   /api/v1/jobs/{slug}/apply
GET    /api/v1/jobs/my-applications
GET    /api/v1/jobs/my-applications/{id}
```

### Notifications

- `NewJobPostedNotification` (subscribers — broadcast + email)
- `JobApplicationReceivedNotification` (applicant)
- `NewJobApplicationAdminNotification` (admin)
- `ApplicationStatusUpdatedNotification` (applicant — when admin updates status)

### Filters

- **Jobs (frontend)**: search, type, paid, location, department
- **Jobs (CMS)**: + is_active, date range
- **Applications (CMS)**: job_id, status, reviewed_by, date range, search (applicant name/email)

---

<a id="m11"></a>

## Module 11 — Programs

- Auto-populated dropdown nav, per-program detail page
- API: `/api/v1/programs`, `/programs/{slug}`
- **Filters (CMS)**: is_active, category, search

---

<a id="m12"></a>

## Module 12 — Events & Registration

### Features

- Event grid + register flow + capacity + waitlist + recurring (optional)
- Free/paid (Stripe for paid)

### API

```http
GET    /api/v1/events
GET    /api/v1/events/{slug}
POST   /api/v1/events/{slug}/register
GET    /api/v1/events/my-registrations
DELETE /api/v1/events/registrations/{id}     # cancel
```

### Notifications

- `NewEventPostedNotification` (subscribers)
- `EventRegistrationConfirmedNotification` (attendee + admin)
- `WaitlistPromotedNotification` (when capacity opens)
- `EventReminderNotification` (queued for 24h before event)
- `EventCancelledNotification` (all registrants — broadcast)

### Filters

- **Events (frontend)**: search, category, status (upcoming/past), is_paid, location, from, to
- **Events (CMS)**: + is_active, date range
- **Registrations (CMS)**: event_id, status, is_waitlisted, date range, search

---

<a id="m13"></a>

## Module 13 — Site Settings

- **Logo dark + light variants**, site title, slogan
- **Multiple addresses** with per-day open/close hours, lat/lng for Google Maps
- Social links, footer, SEO
- API: `/api/v1/settings`, `/api/v1/addresses`

---

<a id="m14"></a>

## Module 14 — About & Contact Us

- About via Page Builder
- Contact form + Google Maps
- API: `POST /api/v1/contact`, `/api/v1/pages/{about,contact}`
- **Notifications**: ContactFormSubmittedAdminNotification (mail + database for admin)
- **Filters (CMS)**: status, date range, search (name/email)

---

<a id="m15"></a>

## Module 15 — API Keys Management

- Encrypted Stripe / OpenAI / O\*NET / Google keys (super-admin only)
- Test connection buttons, env (test/live) toggle
- **Filters**: service, environment, is_active

---

<a id="m16"></a>

## Module 16 — Roles & Permissions

- Spatie-based, ~120 permissions
- Roles: Super Admin / Admin / Editor / Manager / Frontend User
- CMS permission matrix UI
- **Notifications**: RoleChangedNotification (when user's role changes)
- **Filters (CMS)**: role, search

---

<a id="m17"></a>

## Module 17 — Activity Log

- Spatie activity log, filterable feed page
- **Filters**: user_id, model, event (created/updated/deleted), date range, search

---

<a id="m18"></a>

## Module 18 — CMS Dashboard

### Tiles

- Total Users, Active Users, Inactive Users, New Signups
- Assessments Completed (by deck type)
- Active Jobs / New Applications
- Upcoming Events / Registrations
- Total Donations / Recurring Subscribers
- Active Programs
- Contact Submissions (unread)
- Notifications sent (today/week)
- AI Cost (this month)

### Charts

- User signups (line)
- Assessment completions by deck (donut)
- Donation revenue (bar — monthly)
- Top 10 careers matched (horizontal bar)
- Event registrations (line)
- Application status funnel

### Date Filter (Tiles + Charts)

- Today / This Week / This Month / This Year / Custom range

---

<a id="m19"></a>

## Module 19 — O\*NET Career Scraper

- `php artisan careers:scrape-onet` (scheduled weekly)
- Manual button in CMS
- De-dupe by `onet_code`
- **Notifications**: OnetSyncCompletedNotification (admin), OnetSyncFailedNotification (admin)

---

<a id="m20"></a>

## Module 20 — Frontend APIs (Public)

- Versioned `/api/v1/*`
- Sanctum-protected where needed
- Full CRUD for every model
- Standard response everywhere
- Filters on every listing endpoint
- Documented with Scribe at `/docs`

---

<a id="m21"></a>

## Module 21 — Datatables (Import/Export)

- Yajra datatables, server-side
- Per-table CSV / Excel / PDF export
- Excel/CSV import with validation + per-row error reports
- Tables supported: Users, Careers, Jobs, Events, Programs, Donation Tiers, Slides, Decks, Testimonials, Services, Contact Submissions, Job Applications, Event Registrations, Donations, Notifications

---

<a id="m22"></a>

## Module 22 — Frontend User Status

### Features

- `is_active` boolean, `deactivated_at`, `deactivation_reason`
- Inactive users blocked at middleware
- Bulk activate/deactivate

### Middleware

```php
public function handle($request, Closure $next)
{
    if ($request->user() && ! $request->user()->is_active) {
        auth()->guard('sanctum')->logout();
        return ApiResponse::error(
            'Your account has been deactivated. Please contact support.',
            403, null, 'USER_INACTIVE'
        );
    }
    return $next($request);
}
```

### Notifications

- `AccountDeactivatedNotification` (mail to user)
- `AccountReactivatedNotification` (mail to user)

### CMS Filters

- is_active, deactivation_reason, date range

---

<a id="m23"></a>

## Module 23 — Notifications Center

### Tables

```php
// Standard Laravel notifications table
Schema::create('notifications', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('type');
    $table->morphs('notifiable');
    $table->text('data');
    $table->timestamp('read_at')->nullable();
    $table->string('category')->nullable()->index();
    $table->timestamps();
});
```

### Frontend Bell Icon

- Unread count badge (real-time via broadcast)
- Dropdown with latest 10 notifications
- "Mark all as read" + "View all"
- Per-notification action link (deep link to relevant page)

### CMS Notifications Center

- View all notifications (filterable)
- Manage notification templates
- Manage notification preferences (default per role)
- Send broadcast announcement to user segments

### API

```http
GET    /api/v1/notifications                # filterable: read, category, from, to
GET    /api/v1/notifications/unread-count
POST   /api/v1/notifications/{id}/read
POST   /api/v1/notifications/read-all
DELETE /api/v1/notifications/{id}
GET    /api/v1/notifications/preferences
PUT    /api/v1/notifications/preferences
```

### CMS Bulk Announcement

- Admin can send announcement to: All users / Active users / Frontend users / By role / By assessment completion / Donors / Event registrants
- Choose channels: database + email + broadcast

---

<a id="seeders"></a>

## Seeders Strategy

### Idempotent Pattern (no duplication on re-run)

```php
DonationTier::updateOrCreate(
    ['amount' => 25],
    ['label' => 'Two words: Endless gratitude', 'order' => 1, 'is_active' => true]
);
```

### `DatabaseSeeder` Order

```php
$this->call([
    RolePermissionSeeder::class,
    UserSeeder::class,
    NotificationTemplateSeeder::class,
    NotificationPreferenceSeeder::class,
    SettingSeeder::class,
    AddressSeeder::class,
    AssessmentDeckSeeder::class,
    AssessmentSlideSeeder::class,
    AssessmentSlideOptionSeeder::class,
    ArchetypeSeeder::class,
    TraitSeeder::class,
    CareerSeeder::class,
    JobSeeder::class,
    JobApplicationSeeder::class,
    ProgramSeeder::class,
    EventSeeder::class,
    EventRegistrationSeeder::class,
    DonationTierSeeder::class,
    ServiceSeeder::class,
    TestimonialSeeder::class,
    PageSeeder::class,
    SampleAssessmentSeeder::class,
]);
```

### Run

```bash
php artisan migrate:fresh --seed   # full reset
php artisan db:seed                # safe re-seed (no duplication)
```

---

<a id="phases"></a>

# 📋 Step-by-Step Implementation Phases

> Each phase is **self-contained** and **must pass tests** before moving on.

---

### ✅ Phase 0 — Foundation & Standards

1. `composer create-project` + install all packages
2. Configure `.env`
3. Create `app/Helpers/ApiResponse.php`
4. Create middleware: `ForceJsonResponse`, `AssignRequestId`, `EnsureUserIsActive`
5. Configure global exception handler in `bootstrap/app.php`
6. `Model::preventLazyLoading()` in `AppServiceProvider`
7. Versioned route skeleton: `Route::prefix('v1')`
8. Fallback route returning standard 404
9. Create `App\Filters\AbstractFilter`
10. Smoke tests: 404, validation, auth fail all return unified shape

**✅ Acceptance:** Hitting any unknown route returns standard JSON error.

---

### ✅ Phase 1 — Database Schema (All Migrations)

1. Migrations for **every table** in dependency order
2. Foreign keys, indexes on filterable columns, soft deletes where needed
3. `php artisan migrate:fresh` runs cleanly

**✅ Acceptance:** All tables created without errors.

---

### ✅ Phase 2 — Roles, Permissions, Auth & User Status (Modules 1, 16, 22)

1. Configure Spatie Permission
2. `RolePermissionSeeder` (5 roles + ~120 permissions)
3. `UserSeeder` (super admin + 5 mixed active/inactive)
4. `AuthService`: register, login, logout, forgot/reset, googleCallback
5. FormRequests + thin controllers
6. `EnsureUserIsActive` middleware applied
7. `UserFilter` for CMS listing
8. Notifications: WelcomeNotification, VerifyEmail, PasswordReset, NewUserAdmin, AccountDeactivated, AccountReactivated, RoleChanged
9. Tests: register, login, login-inactive, google flow, me, logout

**✅ Acceptance:** Auth works; inactive user gets `USER_INACTIVE`; notifications dispatched.

---

### ✅ Phase 3 — Notifications Foundation (Module 23)

1. Migrate `notifications`, `notification_preferences`, `notification_templates`
2. `NotificationDispatcher` service (channel resolution per user preferences)
3. Configure Reverb broadcaster
4. Notification controllers: index/unread/read/read-all/delete/preferences
5. `NotificationFilter`
6. Filament: NotificationTemplate resource + bulk announcement page
7. Default seeders for templates + preferences

**✅ Acceptance:** Sending a test notification appears in DB, email queue, and broadcast channel.

---

### ✅ Phase 4 — Site Settings, Addresses, API Keys (Modules 13, 15)

1. `SettingService` with cache
2. Migrations + seeders for `settings`, `addresses`, `address_hours`, `api_keys`
3. Filament settings page (tabbed)
4. Filament API Keys page (super-admin only, encrypted)
5. Public APIs: `GET /settings`, `GET /addresses`

**✅ Acceptance:** Settings cached; addresses include hours grouped by day.

---

### ✅ Phase 5 — Page Builder + About + Contact (Modules 9, 14)

1. Migrations: `pages`, `page_sections`, `testimonials`, `services`, `contact_submissions`
2. `PageBuilderService`
3. Filament page builder UI (repeater per section type)
4. APIs: pages, testimonials, services, contact submit
5. ContactFilter, TestimonialFilter, PageFilter
6. Notifications: ContactFormSubmittedAdminNotification
7. Seeders: 3 pages with sections, 5 testimonials, 3 services

**✅ Acceptance:** `/api/v1/pages/home` returns full sections JSON; contact form notifies admin.

---

### ✅ Phase 6 — Programs, Jobs & Applicants (Modules 10, 11)

1. Migrations: `programs`, `jobs`, `departments`, `job_applications`
2. Services + thin controllers
3. JobApplyRequest with file validation (PDF/PNG/JPG ≤ 5MB)
4. APIs: jobs CRUD, programs CRUD, apply, my-applications
5. Filament resources with status workflow
6. Filters: JobFilter, JobApplicationFilter, ProgramFilter
7. Notifications: NewJobPosted, JobApplicationReceived, NewJobApplicationAdmin, ApplicationStatusUpdated
8. Seeders: 3 programs, 9 jobs, 3 applicants per job

**✅ Acceptance:** Apply flow works end-to-end; status changes trigger notifications.

---

### ✅ Phase 7 — Events & Registration (Module 12)

1. Migrations: `events`, `event_categories`, `event_registrations`
2. `EventService` with capacity + waitlist + reminder scheduling
3. APIs: events CRUD, register, my-registrations, cancel
4. EventFilter, RegistrationFilter
5. Notifications: NewEventPosted, EventRegistrationConfirmed, WaitlistPromoted, EventReminder (queued 24h), EventCancelled
6. Seeders: 6 events with mixed categories

**✅ Acceptance:** Capacity full → waitlist; reminder scheduled; cancel notifies all.

---

### ✅ Phase 8 — Donations & Stripe (Module 8)

1. Migrations: `donation_tiers`, `donations`, `donation_subscriptions`
2. `StripeService` + `DonationService`
3. APIs: tiers, checkout, webhook, history
4. Webhook signature verification + status updates
5. DonationFilter
6. Notifications: DonationReceived (donor + admin), RecurringDonation, DonationFailed, StripeWebhookFailed
7. Seeders: 6 tiers

**✅ Acceptance:** Stripe test card flow → donation marked paid via webhook → notifications sent.

---

### ✅ Phase 9 — Assessment Engine (Module 2)

1. Migrations: decks, slides, options, attempts, responses, scores, results, career_matches
2. Models with relationships + scopes
3. Filament: deck builder, slide editor (conditional UI per card_type), options editor
4. `AssessmentService`: start, recordResponse, complete (orchestrator)
5. **Scoring services**: BaseScorer + 4 type-specific scorers
6. `ArchetypeMapper` (deterministic)
7. `CareerMatcher` (deterministic)
8. APIs: deck list, slides, start, respond, complete
9. AssessmentDeckFilter, SlideFilter, AttemptFilter, ResultFilter
10. Seeders: 4 decks × 20 slides (mixed card types) + sample completed attempt

**✅ Acceptance:** Same answers always yield same scores; reaction times stored.

---

### ✅ Phase 10 — AI Narrative Layer (Modules 3, 4, 6)

1. `OpenAIClient` wrapper with retries + JSON mode
2. `ResultPromptBuilder` builds prompts from **pre-calculated scores**
3. `NarrativeService::generateFor*` methods (LearningStyle/Career/BigFive/Custom)
4. Strict response schemas (validated post-AI)
5. `GenerateNarrativeJob` (queued)
6. APIs: result fetch, share, PDF
7. Notifications: AssessmentCompleted (user + admin), ResultGenerated (broadcast), AIQuotaWarning
8. Re-score command: `assessments:rescore --deck=...`

**✅ Acceptance:** AI receives scores + archetype → returns ONLY narrative. Scores never recalculated by AI.

---

### ✅ Phase 11 — Careers + O\*NET Scraper (Modules 5, 19)

1. Migrations: `careers` (already), career-archetype pivot
2. Static `CareerSeeder` (20 entries)
3. `OnetScraperService` + scheduled command (weekly)
4. Manual sync button in CMS
5. CareerFilter
6. APIs: list, single, my-matches
7. Notifications: OnetSyncCompleted, OnetSyncFailed

**✅ Acceptance:** Scraper imports/updates careers; matches calculated post-assessment.

---

### ✅ Phase 12 — Account Settings (Module 7)

1. `ProfileService`: update, avatar, export, soft delete
2. Avatar validation
3. APIs: GET/PUT/DELETE profile, avatar, export
4. ExportProfile job → emails JSON dump
5. Notifications: ProfileUpdated, ProfileExportReady

**✅ Acceptance:** Profile updates persist; export email sent.

---

### ✅ Phase 13 — Activity Log + Dashboard (Modules 17, 18)

1. `LogsActivity` trait on all CMS-managed models
2. Filament Activity Log resource (filters: user, model, event, date)
3. Dashboard: tiles + charts + date filter (today/week/month/year/custom)
4. Quick actions panel + recent activity widget

**✅ Acceptance:** Dashboard responsive to date filter; activity searchable.

---

### ✅ Phase 14 — Datatables Import/Export (Module 21)

1. Yajra in all listings
2. Export classes for every model
3. Import classes with validation + row-level error report
4. Filament bulk actions
5. CSV / Excel / PDF outputs

**✅ Acceptance:** Importing 100 records validates per-row; exports respect active filters.

---

### ✅ Phase 15 — API Documentation

1. Configure Scribe
2. Annotate every controller method (request, response, errors)
3. Generate `/docs`

**✅ Acceptance:** All endpoints documented with examples.

---

### ✅ Phase 16 — Final QA, Performance & Deployment

1. Full test suite (≥80% service coverage)
2. Profile slow queries (Telescope/Debugbar)
3. Redis caching: settings, pages, careers list, addresses
4. Queue workers: emails, AI, exports, scraper, notifications
5. Scheduler in production
6. `.env` review + secrets rotation
7. Deployment script (Forge/Envoyer/Docker)
8. Backup strategy (DB + media daily)
9. Monitoring (Sentry/Bugsnag for errors, Horizon for queues)

**✅ Acceptance:** App handles 100 concurrent requests with avg response < 300ms.

---

## 🎯 Final Module Coverage

| #   | Module                  | Migration | Service | API | Filament | Filter | Seeder | Notifications |
| --- | ----------------------- | --------- | ------- | --- | -------- | ------ | ------ | ------------- |
| 1   | Authentication          | ✅        | ✅      | ✅  | ✅       | ✅     | ✅     | ✅            |
| 2   | Assessment Engine       | ✅        | ✅      | ✅  | ✅       | ✅     | ✅     | ✅            |
| 3   | Learning Style Results  | —         | ��      | ✅  | ✅       | ✅     | ✅     | ✅            |
| 4   | Career Results          | —         | ✅      | ✅  | ✅       | ✅     | ✅     | ✅            |
| 5   | Career Matches          | ✅        | ✅      | ✅  | ✅       | ✅     | ✅     | —             |
| 6   | Big Five Results        | —         | ✅      | ✅  | ✅       | ✅     | ✅     | ✅            |
| 7   | Account Settings        | —         | ✅      | ✅  | —        | —      | ✅     | ✅            |
| 8   | Donation (Stripe)       | ✅        | ✅      | ✅  | ✅       | ✅     | ✅     | ✅            |
| 9   | Page Builder            | ✅        | ✅      | ✅  | ✅       | ✅     | ✅     | —             |
| 10  | Job Portal + Applicants | ✅        | ✅      | ✅  | ✅       | ✅     | ✅     | ✅            |
| 11  | Programs                | ✅        | ✅      | ✅  | ✅       | ✅     | ✅     | —             |
| 12  | Events & Registration   | ✅        | ✅      | ✅  | ✅       | ✅     | ✅     | ✅            |
| 13  | Site Settings           | ✅        | ✅      | ✅  | ✅       | —      | ✅     | —             |
| 14  | About & Contact         | ✅        | ✅      | ✅  | ✅       | ✅     | ✅     | ✅            |
| 15  | API Keys                | ✅        | ✅      | —   | ✅       | ✅     | ✅     | ✅            |
| 16  | Roles & Permissions     | ✅        | —       | —   | ✅       | ✅     | ✅     | ✅            |
| 17  | Activity Log            | ✅        | —       | —   | ✅       | ✅     | —      | —             |
| 18  | CMS Dashboard           | —         | ✅      | —   | ✅       | ✅     | —      | —             |
| 19  | O\*NET Scraper          | —         | ✅      | —   | ✅       | —      | —      | ✅            |
| 20  | Frontend APIs           | —         | —       | ✅  | —        | ✅     | —      | —             |
| 21  | Datatables I/O          | —         | ✅      | —   | ✅       | ✅     | —      | —             |
| 22  | User Active/Inactive    | ✅        | ✅      | —   | ✅       | ✅     | ✅     | ✅            |
| 23  | Notifications Center    | ✅        | ✅      | ✅  | ✅       | ✅     | ✅     | —             |

---

## ✅ Cross-Cutting Standards (Applied Everywhere)

- 🔒 **Auth**: Sanctum + `user.active` middleware
- 📦 **Response**: `ApiResponse::success()` / `ApiResponse::error()` only
- ✅ **Validation**: FormRequest classes only
- 🧠 **Logic**: Service classes only (controllers = orchestration)
- 🚫 **N+1**: `with()`, `withCount()`, `select()` mandatory; lazy loading prevented in dev
- 🧮 **Scoring**: Backend deterministic; AI never calculates scores
- 🔔 **Notifications**: Multi-channel (database + mail + broadcast); per-user preferences; CMS-editable templates
- 🔍 **Filters**: Universal pattern (search, sort, pagination, date range) + resource-specific
- 📝 **Logging**: All CMS mutations logged via `LogsActivity`
- 🔐 **Permissions**: Every CMS action gated by `can:` middleware
- 🌱 **Seeders**: Idempotent (`updateOrCreate`)
- 📃 **Docs**: Every endpoint annotated for Scribe
- ⚡ **Cache**: Settings, pages, addresses, careers list cached in Redis
- 🛡️ **Errors**: Globally caught → standard JSON shape
- 📡 **Real-time**: Reverb for broadcast notifications

---

**End of Specification — v1.0 Final** ✅

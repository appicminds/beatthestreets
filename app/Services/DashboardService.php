<?php

namespace App\Services;

use App\Models\AssessmentAttempt;
use App\Models\ContactSubmission;
use App\Models\Donation;
use App\Models\DonationSubscription;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Program;
use App\Models\User;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;

class DashboardService
{
    /**
     * Resolve the start/end Carbon dates for a given period string.
     * Optionally accepts explicit from/to strings for 'custom' period.
     *
     * @return array{from: Carbon, to: Carbon}
     */
    public function resolvePeriod(string $period, ?string $from = null, ?string $to = null): array
    {
        $now = Carbon::now();

        return match ($period) {
            'today' => ['from' => $now->copy()->startOfDay(), 'to' => $now->copy()->endOfDay()],
            'week' => ['from' => $now->copy()->subDays(6)->startOfDay(), 'to' => $now->copy()->endOfDay()],
            'month' => ['from' => $now->copy()->startOfMonth(), 'to' => $now->copy()->endOfMonth()],
            'year' => ['from' => $now->copy()->startOfYear(), 'to' => $now->copy()->endOfYear()],
            'custom' => [
                'from' => $from ? Carbon::parse($from)->startOfDay() : $now->copy()->startOfMonth(),
                'to' => $to ? Carbon::parse($to)->endOfDay() : $now->copy()->endOfMonth(),
            ],
            default => ['from' => $now->copy()->startOfMonth(), 'to' => $now->copy()->endOfMonth()],
        };
    }

    /**
     * Get all dashboard stat tiles for the given period.
     */
    public function getTiles(string $period = 'month', ?string $from = null, ?string $to = null): array
    {
        ['from' => $start, 'to' => $end] = $this->resolvePeriod($period, $from, $to);

        // ── Users ──────────────────────────────────────────────────────────────
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $inactiveUsers = User::where('is_active', false)->count();
        $newSignups = User::whereBetween('created_at', [$start, $end])->count();

        // ── Assessments ───────────────────────────────────────────────────────
        $assessmentsCompleted = AssessmentAttempt::where('status', 'completed')
            ->whereBetween('completed_at', [$start, $end])
            ->count();

        // ── Jobs ──────────────────────────────────────────────────────────────
        $activeJobs = Job::where('is_active', true)->count();
        $newApplications = JobApplication::whereBetween('created_at', [$start, $end])->count();

        // ── Events ────────────────────────────────────────────────────────────
        $upcomingEvents = Event::where('is_active', true)->where('start_date', '>=', now())->count();
        $newRegistrations = EventRegistration::whereBetween('created_at', [$start, $end])->count();

        // ── Donations ─────────────────────────────────────────────────────────
        $totalDonations = Donation::where('status', 'completed')
            ->whereBetween('created_at', [$start, $end])
            ->sum('amount');

        $recurringSubscribers = DonationSubscription::where('status', 'active')->count();

        // ── Programs ──────────────────────────────────────────────────────────
        $activePrograms = Program::where('is_active', true)->count();

        // ── Contact ───────────────────────────────────────────────────────────
        $unreadContacts = ContactSubmission::where('status', 'unread')->count();

        // ── Notifications ─────────────────────────────────────────────────────
        $notificationsSent = DatabaseNotification::whereBetween('created_at', [$start, $end])->count();

        return [
            'users' => [
                'total' => $totalUsers,
                'active' => $activeUsers,
                'inactive' => $inactiveUsers,
                'new_signups' => $newSignups,
            ],
            'assessments' => [
                'completed' => $assessmentsCompleted,
            ],
            'jobs' => [
                'active' => $activeJobs,
                'new_applications' => $newApplications,
            ],
            'events' => [
                'upcoming' => $upcomingEvents,
                'new_registrations' => $newRegistrations,
            ],
            'donations' => [
                'total_amount' => $totalDonations,
                'recurring_subscribers' => $recurringSubscribers,
            ],
            'programs' => [
                'active' => $activePrograms,
            ],
            'contacts' => [
                'unread' => $unreadContacts,
            ],
            'notifications' => [
                'sent' => $notificationsSent,
            ],
        ];
    }

    /**
     * New signups per day for the given period (for chart).
     */
    public function getSignupChartData(string $period = 'month', ?string $from = null, ?string $to = null): array
    {
        ['from' => $start, 'to' => $end] = $this->resolvePeriod($period, $from, $to);

        $rows = User::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date')
            ->toArray();

        return $this->fillDateSeries($start, $end, $rows);
    }

    /**
     * Donations per day for the given period (for chart).
     */
    public function getDonationChartData(string $period = 'month', ?string $from = null, ?string $to = null): array
    {
        ['from' => $start, 'to' => $end] = $this->resolvePeriod($period, $from, $to);

        $rows = Donation::selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->where('status', 'completed')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date')
            ->toArray();

        return $this->fillDateSeries($start, $end, $rows, 0.0);
    }

    /**
     * Activity log events (created/updated/deleted) per day for the given period.
     */
    public function getActivityChartData(string $period = 'month', ?string $from = null, ?string $to = null): array
    {
        ['from' => $start, 'to' => $end] = $this->resolvePeriod($period, $from, $to);

        $rows = Activity::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date')
            ->toArray();

        return $this->fillDateSeries($start, $end, $rows);
    }

    /**
     * Get the most recent N activity log entries.
     */
    public function getRecentActivity(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return Activity::with('causer')
            ->latest()
            ->limit($limit)
            ->get();
    }

    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Fill a date-keyed array with zeroes for missing days between $start and $end.
     *
     * @return array{labels: string[], data: array<int|float>}
     */
    private function fillDateSeries(Carbon $start, Carbon $end, array $rows, int|float $default = 0): array
    {
        $labels = [];
        $data = [];

        $current = $start->copy()->startOfDay();

        while ($current->lte($end)) {
            $key = $current->toDateString();
            $labels[] = $current->format('M d');
            $data[] = $rows[$key] ?? $default;
            $current->addDay();
        }

        return ['labels' => $labels, 'data' => $data];
    }
}

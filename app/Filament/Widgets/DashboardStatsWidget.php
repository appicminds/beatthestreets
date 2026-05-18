<?php

namespace App\Filament\Widgets;

use App\Services\DashboardService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class DashboardStatsWidget extends BaseWidget
{
    /**
     * Period filter received from the Dashboard page via URL query string.
     * Allowed: today | week | month | year | custom
     */
    public string $period = 'month';
    public ?string $dateFrom = null;
    public ?string $dateTo = null;

    protected static ?int $sort = 1;
    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $service = app(DashboardService::class);
        $tiles = $service->getTiles($this->period, $this->dateFrom, $this->dateTo);

        return [
            // ── Users ──────────────────────────────────────────────────────────
            Stat::make('Total Users', number_format($tiles['users']['total']))
                ->description('Active: ' . number_format($tiles['users']['active']) . '  |  Inactive: ' . number_format($tiles['users']['inactive']))
                ->icon('heroicon-o-users')
                ->color('primary'),

            Stat::make('New Signups', number_format($tiles['users']['new_signups']))
                ->description('In selected period')
                ->icon('heroicon-o-user-plus')
                ->color('success'),

            // ── Jobs / Applications ────────────────────────────────────────────
            Stat::make('Active Jobs', number_format($tiles['jobs']['active']))
                ->description('New applications: ' . number_format($tiles['jobs']['new_applications']))
                ->icon('heroicon-o-briefcase')
                ->color('info'),

            // ── Events / Registrations ─────────────────────────────────────────
            Stat::make('Upcoming Events', number_format($tiles['events']['upcoming']))
                ->description('New registrations: ' . number_format($tiles['events']['new_registrations']))
                ->icon('heroicon-o-calendar')
                ->color('warning'),

            // ── Assessments ───────────────────────────────────────────────────
            Stat::make('Assessments Completed', number_format($tiles['assessments']['completed']))
                ->description('In selected period')
                ->icon('heroicon-o-clipboard-document-check')
                ->color('success'),

            // ── Donations ─────────────────────────────────────────────────────
            Stat::make('Donations Received', '$' . Number::abbreviate($tiles['donations']['total_amount'], precision: 1))
                ->description('Recurring subscribers: ' . number_format($tiles['donations']['recurring_subscribers']))
                ->icon('heroicon-o-heart')
                ->color('danger'),

            // ── Programs ──────────────────────────────────────────────────────
            Stat::make('Active Programs', number_format($tiles['programs']['active']))
                ->icon('heroicon-o-academic-cap')
                ->color('gray'),

            // ── Contacts ──────────────────────────────────────────────────────
            Stat::make('Unread Contacts', number_format($tiles['contacts']['unread']))
                ->description('Awaiting response')
                ->icon('heroicon-o-envelope')
                ->color($tiles['contacts']['unread'] > 0 ? 'warning' : 'gray'),

            // ── Notifications ─────────────────────────────────────────────────
            Stat::make('Notifications Sent', number_format($tiles['notifications']['sent']))
                ->description('In selected period')
                ->icon('heroicon-o-bell')
                ->color('info'),
        ];
    }
}

<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DashboardStatsWidget;
use App\Filament\Widgets\RecentActivityWidget;
use App\Services\DashboardService;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?int $navigationSort = -1;

    /** @var string Period: today | week | month | year | custom */
    public string $period = 'month';
    public ?string $dateFrom = null;
    public ?string $dateTo = null;

    public function getTitle(): string|Htmlable
    {
        return 'Dashboard';
    }

    public function getWidgets(): array
    {
        return [
            DashboardStatsWidget::class,
            RecentActivityWidget::class,
        ];
    }

    public function getWidgetData(): array
    {
        return [
            'period' => $this->period,
            'dateFrom' => $this->dateFrom,
            'dateTo' => $this->dateTo,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            // ── Quick Actions ────────────────────────────────────────────────
            Action::make('createUser')
                ->label('New User')
                ->icon('heroicon-o-user-plus')
                ->color('gray')
                ->url(route('filament.admin.resources.users.create')),

            Action::make('sendAnnouncement')
                ->label('Announcement')
                ->icon('heroicon-o-megaphone')
                ->color('gray')
                ->url(route('filament.admin.pages.bulk-announcement')),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [];
    }

    protected function getFooterWidgets(): array
    {
        return [];
    }

    /**
     * Period filter options rendered in the view.
     */
    public function getPeriodOptions(): array
    {
        return [
            'today' => 'Today',
            'week' => 'Last 7 Days',
            'month' => 'This Month',
            'year' => 'This Year',
        ];
    }

    public function setPeriod(string $period): void
    {
        $this->period = $period;
        $this->dateFrom = null;
        $this->dateTo = null;
    }

    public function applyCustomRange(): void
    {
        $this->period = 'custom';
    }
}

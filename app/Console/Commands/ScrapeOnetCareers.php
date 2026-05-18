<?php

namespace App\Console\Commands;

use App\Notifications\System\OnetSyncCompletedNotification;
use App\Notifications\System\OnetSyncFailedNotification;
use App\Services\Onet\OnetScraperService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;
use App\Models\User;

class ScrapeOnetCareers extends Command
{
    protected $signature = 'careers:scrape-onet
                            {--limit=50 : Maximum number of careers to sync}
                            {--dry-run  : Preview how many careers exist without syncing}';

    protected $description = 'Sync careers from the O*NET Web Services API';

    public function handle(OnetScraperService $scraper): int
    {
        if ($this->option('dry-run')) {
            $count = \App\Models\Career::count();
            $this->info("Dry-run: {$count} careers currently in database. No changes made.");
            return self::SUCCESS;
        }

        $limit = (int) $this->option('limit');
        $this->info("Syncing up to {$limit} careers from O*NET…");

        try {
            $stats = $scraper->sync($limit);

            $this->table(
                ['Created', 'Updated', 'Failed', 'Total'],
                [[$stats['created'], $stats['updated'], $stats['failed'], $stats['total']]]
            );

            $admins = User::role(['Super Admin', 'Admin'])->get();
            Notification::send($admins, new OnetSyncCompletedNotification($stats));

            $this->info('O*NET sync completed successfully.');
            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('O*NET sync failed: ' . $e->getMessage());

            $admins = User::role(['Super Admin', 'Admin'])->get();
            Notification::send($admins, new OnetSyncFailedNotification($e->getMessage()));

            return self::FAILURE;
        }
    }
}

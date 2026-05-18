<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule weekly O*NET career sync
\Illuminate\Support\Facades\Schedule::command('careers:scrape-onet --limit=100')
    ->weekly()
    ->onSuccess(fn() => \Illuminate\Support\Facades\Log::info('O*NET weekly sync completed.'))
    ->onFailure(fn() => \Illuminate\Support\Facades\Log::error('O*NET weekly sync failed.'));

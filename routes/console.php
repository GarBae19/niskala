<?php

use App\Console\Commands\SyncPendingMidtransTransactions;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Console\Commands\SendEventReminders;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command(SyncPendingMidtransTransactions::class)->everyFiveMinutes()->withoutOverlapping();
Schedule::command(SendEventReminders::class)->dailyAt('08:00')->timezone('Asia/Jakarta');
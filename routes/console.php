<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;

Schedule::command('sp2kp:sync-prices')
    ->timezone('Asia/Jakarta')
    ->weekdays()
    ->at('13:00');

Schedule::command('sp2kp:sync-prices')
    ->timezone('Asia/Jakarta')
    ->weekdays()
    ->at('13:15');

Schedule::command('sp2kp:sync-prices')
    ->timezone('Asia/Jakarta')
    ->weekdays()
    ->at('13:30');

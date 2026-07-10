<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('visitation:send-daily-reminders')->dailyAt('06:00');
Schedule::command('visitation:escalate-pending-visitors')->dailyAt('06:30');
Schedule::command('visitation:send-weekly-report')->weeklyOn(1, '08:00');
Schedule::command('visitation:send-monthly-report')->monthlyOn(1, '08:00');
Schedule::command('visitation:send-yearly-report')->yearlyOn(1, 1, '08:00');

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule Academic Timetable Notifications and AI analytics tasks
Schedule::command('timetable:send-reminders')->everyMinute();
Schedule::command('study:analyze-habits')->daily();
Schedule::command('exams:send-countdowns')->dailyAt('08:00');

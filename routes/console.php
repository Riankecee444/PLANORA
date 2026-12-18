
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jadwal pengingat otomatis PLANORA
Schedule::command('planora:send-reminders')
    ->dailyAt('07:00')
    ->withoutOverlapping();

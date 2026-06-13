<?php

use Illuminate\Support\Facades\Schedule;

// Run campaigns every 30 minutes during business hours (Mon-Fri)
Schedule::command('email:run-campaigns')
    ->everyThirtyMinutes()
    ->between('9:00', '17:00')
    ->weekdays();

// Run monitor check twice daily
Schedule::command('email:monitor')
    ->dailyAt('08:00');

Schedule::command('email:monitor')
    ->dailyAt('20:00');

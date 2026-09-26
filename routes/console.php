<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Schedule::command('orders:update-statuses')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->runInBackground();

Schedule::command('transactions:verify-pending')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->runInBackground();
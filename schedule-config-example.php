<?php

/**
 * Laravel 11 Task Scheduling Configuration
 *
 * Add this to your bootstrap/app.php or routes/console.php
 */

use Illuminate\Support\Facades\Schedule;

// Schedule the license expiry check to run daily at midnight
Schedule::command('licenses:check-expiring')
    ->daily()
    ->at('00:00')
    ->timezone('Asia/Colombo');

/**
 * Alternative: Run every hour during business hours
 */
// Schedule::command('licenses:check-expiring')
//     ->hourly()
//     ->between('9:00', '17:00')
//     ->timezone('Asia/Colombo');

/**
 * For Development Testing:
 * Run this command to simulate the scheduler:
 *
 * php artisan schedule:work
 *
 * This will check for scheduled tasks every minute.
 */

/**
 * For Production:
 * Add this to your server's crontab:
 *
 * * * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
 *
 * This cron entry runs every minute and Laravel decides which tasks to execute.
 */

/**
 * To test the command manually:
 *
 * php artisan licenses:check-expiring
 */

/**
 * To see all scheduled tasks:
 *
 * php artisan schedule:list
 */

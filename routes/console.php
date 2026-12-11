<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Scheduled tasks
|--------------------------------------------------------------------------
|
| The server needs ONE cron entry that runs every minute:
|
|   * * * * * cd /path/to/site && php artisan schedule:run >> /dev/null 2>&1
|
| Shared hosting cannot keep a queue worker running, so the scheduler starts
| one every minute that works through the queue and stops (before the next
| one starts). Emails and other queued jobs go out within about a minute.
|
*/

Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')
    ->everyMinute()
    ->withoutOverlapping();

Schedule::command('model:prune')->daily();
Schedule::command('queue:prune-failed --hours=168')->daily();

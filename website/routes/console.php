<?php

use Illuminate\Support\Facades\Schedule;

// Nightly database + uploads backup (kept 14 days). Copy storage/backups off-site (see README).
Schedule::command('app:backup')->dailyAt('02:00')->withoutOverlapping()->onOneServer();

// Housekeeping
Schedule::command('queue:prune-failed --hours=720')->weekly();
Schedule::command('auth:clear-resets')->daily();

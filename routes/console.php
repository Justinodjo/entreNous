<?php

use Illuminate\Support\Facades\Schedule;

// Libère les places des réservations jamais payées (nécessite la tâche cron « php artisan schedule:run » chaque minute).
Schedule::command('reservations:expire-unpaid')->hourly();
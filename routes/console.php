<?php

use Illuminate\Support\Facades\Schedule;

// Libère les places des réservations jamais payées (nécessite la tâche cron « php artisan schedule:run » chaque minute).
Schedule::command('reservations:expire-unpaid')->hourly();

// Rappel (SMS, WhatsApp, push) aux convives confirmés dont le dîner a lieu dans les 24 prochaines heures.
Schedule::command('reservations:send-reminders')->hourly();
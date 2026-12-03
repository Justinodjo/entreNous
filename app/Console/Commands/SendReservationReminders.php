<?php

namespace App\Console\Commands;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendReservationReminders extends Command
{
    protected $signature = 'reservations:send-reminders {--hours=24 : Fenêtre avant le dîner, en heures}';

    protected $description = 'Envoie un rappel (SMS, WhatsApp, push) aux convives confirmés dont le dîner a lieu dans les prochaines heures.';

    public function handle(NotificationService $notifications): int
    {
        $hours = max(1, (int) $this->option('hours'));
        $count = 0;

        Reservation::query()
            ->where('status', ReservationStatus::Confirmed->value)
            ->whereNull('reminder_sent_at')
            ->whereHas('dinner', fn ($q) => $q->whereBetween('starts_at', [now(), now()->addHours($hours)]))
            ->with('dinner')
            ->get()
            ->each(function (Reservation $reservation) use ($notifications, &$count) {
                // Marqué avant l'envoi : en cas d'échec partiel, on préfère ne pas relancer en boucle.
                $reservation->update(['reminder_sent_at' => now()]);
                $notifications->reminder($reservation);
                $count++;
            });

        $this->info($count.' rappel(s) envoyé(s).');

        return self::SUCCESS;
    }
}
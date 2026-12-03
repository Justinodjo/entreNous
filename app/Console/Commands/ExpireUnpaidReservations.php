<?php

namespace App\Console\Commands;

use App\Models\Setting;
use App\Services\PaymentService;
use Illuminate\Console\Command;

class ExpireUnpaidReservations extends Command
{
    protected $signature = 'reservations:expire-unpaid';

    protected $description = 'Annule les réservations non payées après le délai « payment_hold_hours » et libère les places.';

    public function handle(PaymentService $payments): int
    {
        $count = $payments->expireUnpaid((int) Setting::get('payment_hold_hours'));
        $this->info($count.' réservation(s) annulée(s).');

        return self::SUCCESS;
    }
}
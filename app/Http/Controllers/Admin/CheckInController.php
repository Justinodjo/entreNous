<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Validation de l'entrée à l'accueil : l'hôtesse scanne le QR code du pass avec l'appareil photo de son téléphone. */
class CheckInController extends Controller
{
    public function show(string $code): View
    {
        $reservation = Reservation::query()->with('dinner')->where('pass_code', $code)->firstOrFail();

        return view('admin.checkin', [
            'reservation' => $reservation,
            'state' => $this->state($reservation),
            'problem' => $this->problem($reservation),
        ]);
    }

    public function store(string $code): RedirectResponse
    {
        $validated = false;

        // Verrou : deux scans simultanés ne peuvent pas valider deux fois le même pass.
        DB::transaction(function () use ($code, &$validated) {
            $reservation = Reservation::query()->where('pass_code', $code)->lockForUpdate()->firstOrFail();

            if ($reservation->hasValidPass() && $reservation->checked_in_at === null) {
                $reservation->update(['checked_in_at' => now()]);
                $validated = true;
            }
        });

        return redirect()
            ->route('admin.checkin.show', $code)
            ->with('status', $validated ? 'Entrée validée.' : 'Cette entrée n\'a pas pu être validée.');
    }

    /** valid = peut entrer · used = déjà entré · invalid = annulé ou non payé */
    private function state(Reservation $reservation): string
    {
        if (! $reservation->hasValidPass()) {
            return 'invalid';
        }

        return $reservation->checked_in_at ? 'used' : 'valid';
    }

    private function problem(Reservation $reservation): ?string
    {
        if ($reservation->hasValidPass()) {
            return null;
        }

        if ($reservation->isCancelled()) {
            return 'Réservation annulée.';
        }

        return $reservation->payment_status === PaymentStatus::Paid ? 'Réservation non confirmée.' : 'Paiement non reçu.';
    }
}
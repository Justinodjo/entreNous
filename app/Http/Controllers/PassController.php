<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\PassPdf;
use App\Support\QrCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

/** Pass d'entrée du convive : page web avec QR code et téléchargement PDF. Disponible dès que le paiement est reçu. */
class PassController extends Controller
{
    public function show(string $reference, string $token): View|RedirectResponse
    {
        $reservation = $this->find($reference, $token);

        if (! $reservation->hasValidPass()) {
            return $this->unavailable($reservation);
        }

        return view('pages.pass', [
            'reservation' => $reservation,
            'dinner' => $reservation->dinner,
            'qr' => QrCode::svg($reservation->checkInUrl()),
            'pdfUrl' => route('reservations.pass.pdf', [$reservation->reference, $reservation->access_token]),
            'backUrl' => route('reservations.show', [$reservation->reference, $reservation->access_token]),
        ]);
    }

    public function pdf(string $reference, string $token): Response|RedirectResponse
    {
        $reservation = $this->find($reference, $token);

        if (! $reservation->hasValidPass()) {
            return $this->unavailable($reservation);
        }

        $html = view('pages.pass-pdf', [
            'reservation' => $reservation,
            'dinner' => $reservation->dinner,
            'qr' => QrCode::table($reservation->checkInUrl()),
        ])->render();

        return response(PassPdf::render($html), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="pass-'.$reservation->reference.'.pdf"',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    private function find(string $reference, string $token): Reservation
    {
        $reservation = Reservation::query()->with('dinner')->where('reference', $reference)->firstOrFail();

        abort_unless(hash_equals($reservation->access_token, $token), 404);

        return $reservation;
    }

    private function unavailable(Reservation $reservation): RedirectResponse
    {
        return redirect()
            ->route('reservations.show', [$reservation->reference, $reservation->access_token])
            ->withErrors(['form' => 'Votre pass est disponible dès que le paiement est reçu et la réservation confirmée.']);
    }
}
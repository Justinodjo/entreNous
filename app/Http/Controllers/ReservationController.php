<?php

namespace App\Http\Controllers;

use App\Exceptions\ReservationException;
use App\Http\Requests\StoreReservationRequest;
use App\Models\Dinner;
use App\Models\Reservation;
use App\Services\NotificationService;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function __construct(
        private readonly ReservationService $reservations,
        private readonly NotificationService $notifications,
    ) {
    }

    public function create(Request $request): View|RedirectResponse
    {
        $all = Dinner::published()->upcoming()
            ->with(['sector', 'partner'])->withSeatsTaken()
            ->orderBy('starts_at')->get();

        $requested = $request->filled('dinner') ? $all->firstWhere('slug', $request->query('dinner')) : null;

        // Dîner demandé complet : on oriente vers la liste d'attente.
        if ($requested && $requested->isFull()) {
            return redirect()->route('contact.show', ['subject' => 'waiting_list', 'dinner' => $requested->slug]);
        }

        $bookable = $all->reject(fn (Dinner $d) => $d->isFull())->values();
        $dinner = $requested ?? $bookable->first();

        return view('pages.reservation', compact('dinner', 'bookable'));
    }

    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $dinner = Dinner::query()->where('slug', $request->validated('dinner'))->firstOrFail();

        try {
            $reservation = $this->reservations->create($dinner->id, $request->validated());
        } catch (ReservationException $e) {
            return back()->withInput()->withErrors(['form' => $e->getMessage()]);
        }

        // L'échec d'envoi d'un e-mail ne doit jamais annuler une réservation déjà enregistrée (géré par NotificationService).
        $this->notifications->reservationReceived($reservation->load('dinner'));

        return redirect()->route('reservations.show', [$reservation->reference, $reservation->access_token]);
    }

    public function show(string $reference, string $token): View
    {
        $reservation = $this->find($reference, $token);

        return view('pages.confirmation', [
            'reservation' => $reservation,
            'dinner' => $reservation->dinner,
            'canCancel' => $this->reservations->guestCanCancel($reservation),
        ]);
    }

    public function cancel(string $reference, string $token): RedirectResponse
    {
        $reservation = $this->find($reference, $token);

        try {
            $wasCancelled = $reservation->isCancelled();
            $reservation = $this->reservations->cancel($reservation, byGuest: true);
        } catch (ReservationException $e) {
            return back()->withErrors(['form' => $e->getMessage()]);
        }

        if (! $wasCancelled) {
            $this->notifications->reservationCancelled($reservation->load('dinner'));
        }

        return back()->with('status', 'Votre réservation a bien été annulée.');
    }

    /** Fichier .ics pour « Ajouter à mon agenda ». */
    public function calendar(string $reference, string $token): Response
    {
        $reservation = $this->find($reference, $token);
        $dinner = $reservation->dinner;
        abort_unless($dinner->starts_at, 404);

        $esc = fn (string $s) => str_replace(["\\", ';', ',', "\n"], ["\\\\", '\;', '\,', '\n'], $s);
        $start = $dinner->starts_at->copy()->utc();
        $end = $dinner->starts_at->copy()->addHours(3)->utc();

        $ics = implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Entre nous//Diner prive//FR',
            'BEGIN:VEVENT',
            'UID:'.$reservation->reference.'@entre-nous',
            'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
            'DTSTART:'.$start->format('Ymd\THis\Z'),
            'DTEND:'.$end->format('Ymd\THis\Z'),
            'SUMMARY:'.$esc('Entre nous · '.$dinner->title.' '.$dinner->title_accent),
            'LOCATION:'.$esc($dinner->venueLine()),
            'DESCRIPTION:'.$esc('Réservation '.$reservation->reference),
            'END:VEVENT',
            'END:VCALENDAR',
        ])."\r\n";

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="entre-nous-'.$reservation->reference.'.ics"',
        ]);
    }

    private function find(string $reference, string $token): Reservation
    {
        $reservation = Reservation::query()->with(['dinner.partner', 'dinner.sector'])
            ->where('reference', $reference)->firstOrFail();

        abort_unless(hash_equals($reservation->access_token, $token), 404);

        return $reservation;
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Exceptions\ReservationException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReservationUpdateRequest;
use App\Models\Dinner;
use App\Models\Reservation;
use App\Services\NotificationService;
use App\Services\ReservationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReservationController extends Controller
{
    public function __construct(
        private readonly ReservationService $reservations,
        private readonly NotificationService $notifications,
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Reservation::class);

        $reservations = $this->filtered($request)->with('dinner')
            ->latest()->paginate(25)->withQueryString();

        return view('admin.reservations.index', [
            'reservations' => $reservations,
            'dinners' => Dinner::orderByDesc('starts_at')->get(['id', 'title', 'starts_at']),
            'statuses' => ReservationStatus::cases(),
        ]);
    }

    public function show(Reservation $reservation): View
    {
        $this->authorize('view', $reservation);

        return view('admin.reservations.show', [
            'reservation' => $reservation->load('dinner.partner', 'payments'),
            'statuses' => ReservationStatus::cases(),
            'paymentStatuses' => PaymentStatus::cases(),
        ]);
    }

    public function update(ReservationUpdateRequest $request, Reservation $reservation): RedirectResponse
    {
        $this->authorize('update', $reservation);

        try {
            $new = ReservationStatus::from($request->input('status'));
            if ($new !== $reservation->status) {
                $reservation = $this->reservations->changeStatus($reservation, $new);
            }
        } catch (ReservationException $e) {
            return back()->withInput()->withErrors(['form' => $e->getMessage()]);
        }

        $reservation->update([
            'payment_status' => $request->input('payment_status'),
            'admin_notes' => $request->input('admin_notes'),
        ]);

        return back()->with('status', 'Réservation mise à jour.');
    }

    public function markPaid(Reservation $reservation): RedirectResponse
    {
        $this->authorize('update', $reservation);

        try {
            $wasPaid = $reservation->payment_status === PaymentStatus::Paid;
            $reservation = $this->reservations->markPaid($reservation);
        } catch (ReservationException $e) {
            return back()->withErrors(['form' => $e->getMessage()]);
        }

        if (! $wasPaid) {
            $this->notifications->paymentConfirmed($reservation->load('dinner'));
        }

        return back()->with('status', 'Paiement enregistré : la réservation est confirmée.');
    }

    public function cancel(Reservation $reservation): RedirectResponse
    {
        $this->authorize('update', $reservation);

        $wasCancelled = $reservation->isCancelled();
        $reservation = $this->reservations->cancel($reservation, byGuest: false);

        if (! $wasCancelled) {
            $this->notifications->reservationCancelled($reservation->load('dinner'));
        }

        return back()->with('status', 'Réservation annulée : la place est de nouveau disponible.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $this->authorize('delete', $reservation);

        $reservation->delete();

        return redirect()->route('admin.reservations.index')->with('status', 'Réservation supprimée.');
    }

    /** Export CSV (séparateur « ; », compatible Excel) avec neutralisation des formules. */
    public function export(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', Reservation::class);

        $query = $this->filtered($request)->with('dinner');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Référence', 'Dîner', 'Prénom', 'Nom', 'Fonction', 'Structure', 'Téléphone', 'E-mail',
                'Statut', 'Paiement', 'Mode', 'Total FCFA', 'Créée le'], ';');

            $safe = fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v;

            $query->orderBy('id')->chunk(200, function ($rows) use ($out, $safe) {
                foreach ($rows as $r) {
                    fputcsv($out, array_map($safe, [
                        $r->reference, $r->dinner->title, $r->first_name, $r->last_name, $r->job_title, $r->company,
                        $r->phone, $r->email, $r->status->label(), $r->payment_status->label(),
                        $r->payment_method->label(), $r->total_fcfa, $r->created_at->format('Y-m-d H:i'),
                    ]), ';');
                }
            });
            fclose($out);
        }, 'reservations.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filtered(Request $request): Builder
    {
        return Reservation::query()
            ->when($request->filled('dinner'), fn ($q) => $q->where('dinner_id', $request->query('dinner')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $request->query('q')).'%';
                $q->where(fn ($w) => $w->where('reference', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('last_name', 'like', $term)
                    ->orWhere('first_name', 'like', $term)
                    ->orWhere('company', 'like', $term));
            });
    }
}
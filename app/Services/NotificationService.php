<?php

namespace App\Services;

use App\Mail\AdminNotification;
use App\Mail\ContactAcknowledgement;
use App\Mail\ContactReply;
use App\Mail\ReservationCancelled;
use App\Mail\ReservationConfirmed;
use App\Mail\ReservationReceived;
use App\Models\ContactMessage;
use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Point unique d'envoi des e-mails de l'application.
 * Un échec d'envoi est journalisé mais ne remonte jamais : il ne doit pas annuler une réservation ou un paiement déjà enregistrés.
 */
class NotificationService
{
    public function reservationReceived(Reservation $reservation): void
    {
        $this->send($reservation->email, new ReservationReceived($reservation));
        $this->admin('Nouvelle réservation '.$reservation->reference, [
            $reservation->fullName().' · '.$reservation->company.' ('.$reservation->job_title.')',
            'Dîner : '.$reservation->dinner->title.' · '.$reservation->dinner->formattedDateTime(),
            'Montant : '.number_format($reservation->total_fcfa, 0, ',', ' ').' FCFA · '.$reservation->payment_method->label(),
        ], route('admin.reservations.show', $reservation));
    }

    public function paymentConfirmed(Reservation $reservation): void
    {
        $this->send($reservation->email, new ReservationConfirmed($reservation));
        $this->admin('Paiement reçu '.$reservation->reference, [
            $reservation->fullName().' a payé '.number_format($reservation->total_fcfa, 0, ',', ' ').' FCFA. La réservation est confirmée.',
        ], route('admin.reservations.show', $reservation));
    }

    public function reservationCancelled(Reservation $reservation): void
    {
        $this->send($reservation->email, new ReservationCancelled($reservation));
    }

    /** Paiement approuvé alors que la réservation était déjà annulée : l'équipe doit rembourser. */
    public function paymentOnCancelledReservation(Reservation $reservation): void
    {
        $this->admin('Remboursement à traiter '.$reservation->reference, [
            'Un paiement de '.number_format($reservation->total_fcfa, 0, ',', ' ').' FCFA a été reçu pour une réservation déjà annulée ('.$reservation->fullName().', '.$reservation->email.').',
            'Aucune confirmation n\'a été envoyée au client : remboursez-le puis marquez la réservation comme remboursée.',
        ], route('admin.reservations.show', $reservation));
    }

    /** Paiement dont le montant ne correspond pas à la réservation : vérification manuelle. */
    public function paymentNeedsReview(Reservation $reservation, int $paid): void
    {
        $this->admin('Paiement à vérifier '.$reservation->reference, [
            'Montant attendu : '.number_format($reservation->total_fcfa, 0, ',', ' ').' FCFA, montant reçu : '.number_format($paid, 0, ',', ' ').' FCFA.',
            'La réservation n\'a pas été confirmée automatiquement.',
        ], route('admin.reservations.show', $reservation));
    }

    public function contactReceived(ContactMessage $message): void
    {
        $this->admin('Nouveau message : '.$message->subject->label(), [
            $message->name.($message->company ? ' · '.$message->company : '').($message->email ? ' · '.$message->email : '').($message->phone ? ' · '.$message->phone : ''),
            $message->message,
        ], route('admin.messages.show', $message), 'Lire et répondre');

        if ($message->email) {
            $this->send($message->email, new ContactAcknowledgement($message));
        }
    }

    public function contactReply(ContactMessage $message, string $body): bool
    {
        return $this->send($message->email, new ContactReply($message, $body, $this->adminAddress()));
    }

    /** @param  list<string>  $lines */
    private function admin(string $heading, array $lines, ?string $url = null, string $label = 'Ouvrir dans l\'administration'): void
    {
        if ($to = $this->adminAddress()) {
            $this->send($to, new AdminNotification($heading, $lines, $url, $label));
        }
    }

    private function adminAddress(): ?string
    {
        $address = config('entrenous.admin_notification_email') ?: Setting::get('contact_email');

        return $address ? (string) $address : null;
    }

    private function send(?string $to, $mailable): bool
    {
        if (! $to) {
            return false;
        }

        try {
            Mail::to($to)->send($mailable);

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }
}
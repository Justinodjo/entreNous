<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Paiement reçu – réservation '.$this->reservation->reference.' · Entre nous');
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.reservation-confirmed',
            with: [
                'reservation' => $this->reservation->loadMissing('dinner.partner'),
                'url' => route('reservations.show', [$this->reservation->reference, $this->reservation->access_token]),
                'passUrl' => route('reservations.pass', [$this->reservation->reference, $this->reservation->access_token]),
            ],
        );
    }
}
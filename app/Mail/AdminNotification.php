<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Alerte interne envoyée à l'équipe (nouvelle réservation, paiement, message…). */
class AdminNotification extends Mailable
{
    use Queueable, SerializesModels;

    /** @param  list<string>  $lines */
    public function __construct(
        public string $heading,
        public array $lines,
        public ?string $url = null,
        public string $urlLabel = 'Ouvrir dans l\'administration',
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: '[Entre nous] '.$this->heading);
    }

    public function content(): Content
    {
        return new Content(view: 'mail.admin-notification');
    }
}
<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Accusé de réception envoyé au visiteur qui vient d'écrire via le formulaire de contact. */
class ContactAcknowledgement extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ContactMessage $contactMessage)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Nous avons bien reçu votre message · Entre nous');
    }

    public function content(): Content
    {
        return new Content(view: 'mail.contact-acknowledgement', with: ['contactMessage' => $this->contactMessage]);
    }
}
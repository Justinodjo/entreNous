<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Réponse de l'équipe à un message reçu, rédigée depuis l'administration. */
class ContactReply extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ContactMessage $contactMessage, public string $body, public ?string $replyTo = null)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Re : '.$this->contactMessage->subject->label().' · Entre nous',
            replyTo: $this->replyTo ? [new Address($this->replyTo)] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.contact-reply', with: ['contactMessage' => $this->contactMessage, 'body' => $this->body]);
    }
}
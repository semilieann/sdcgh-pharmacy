<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMessageReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $senderName,
        public ?string $senderEmail,
        public ?string $senderPhone,
        public string $body,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New website message: ' . $this->senderName,
            // Replying to the email goes to the sender when they gave an address
            replyTo: $this->senderEmail ? [new Address($this->senderEmail, $this->senderName)] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.contact-message');
    }
}

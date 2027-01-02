<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * An admin's answer to a message from the website, sent to the customer
 */
class ContactMessageReply extends Mailable
{
    use Queueable, SerializesModels;

    public const HOSPITAL = 'Sto. Niño De Casipit Hospital';

    public function __construct(public ContactMessage $question, public string $reply)
    {
    }

    public function envelope(): Envelope
    {
        $inbox = readConfig('notify_email_address');

        return new Envelope(
            from: new Address(config('mail.from.address'), self::HOSPITAL),
            subject: 'Reply to your message - ' . self::HOSPITAL,
            // If the customer answers, it goes to the hospital's inbox
            replyTo: $inbox ? [new Address($inbox, self::HOSPITAL)] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.contact-reply');
    }
}

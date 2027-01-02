<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentRequested extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Appointment $appointment)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New appointment request: ' . $this->appointment->full_name,
            // Replying to the email goes to the patient when they gave an address
            replyTo: $this->appointment->email
                ? [new Address($this->appointment->email, $this->appointment->full_name)]
                : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.appointment-requested');
    }
}

<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reservation Created - ' . $this->reservation->resource->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reservations.created',
            with: [
                'reservation' => $this->reservation,
                'resource' => $this->reservation->resource,
                'user' => $this->reservation->user,
            ],
        );
    }
}

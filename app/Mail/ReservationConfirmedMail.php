<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class ReservationConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reservation Confirmed - ' . $this->reservation->resource->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reservations.confirmed',
        );
    }

    public function attachments(): array
    {
        // Générer fichier iCal
        return [
            Attachment::fromData(fn () => $this->generateIcal(), 'reservation.ics')
                ->withMime('text/calendar'),
        ];
    }

    protected function generateIcal(): string
    {
        $reservation = $this->reservation;

        $ical = "BEGIN:VCALENDAR\r\n";
        $ical .= "VERSION:2.0\r\n";
        $ical .= "PRODID:-//Your Company//Reservation System//EN\r\n";
        $ical .= "METHOD:REQUEST\r\n";
        $ical .= "BEGIN:VEVENT\r\n";
        $ical .= "UID:" . $reservation->id . "@yourcompany.com\r\n";
        $ical .= "DTSTAMP:" . now()->format('Ymd\THis\Z') . "\r\n";
        $ical .= "DTSTART:" . $reservation->start_at->format('Ymd\THis\Z') . "\r\n";
        $ical .= "DTEND:" . $reservation->end_at->format('Ymd\THis\Z') . "\r\n";
        $ical .= "SUMMARY:Reservation - " . $reservation->resource->name . "\r\n";
        $ical .= "DESCRIPTION:Your reservation for " . $reservation->resource->name . "\r\n";
        $ical .= "LOCATION:" . $reservation->resource->location . "\r\n";
        $ical .= "STATUS:CONFIRMED\r\n";
        $ical .= "SEQUENCE:0\r\n";
        $ical .= "END:VEVENT\r\n";
        $ical .= "END:VCALENDAR\r\n";

        return $ical;
    }
}

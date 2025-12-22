<?php

namespace App\Listeners;

use App\Events\ReservationConfirmed;
use App\Models\Notification;
use App\Mail\ReservationConfirmedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendReservationConfirmedNotification implements ShouldQueue
{
    public function handle(ReservationConfirmed $event): void
    {
        $reservation = $event->reservation;

        Notification::create([
            'user_id' => $reservation->user_id,
            'type' => 'email',
            'payload' => json_encode([
                'title' => 'Reservation Confirmed',
                'message' => "Your reservation for {$reservation->resource->name} has been confirmed!",
                'reservation_id' => $reservation->id,
            ]),
        ]);

        Mail::to($reservation->user->email)
            ->queue(new ReservationConfirmedMail($reservation));
    }
}

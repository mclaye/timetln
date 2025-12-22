<?php

namespace App\Listeners;

use App\Events\ReservationCreated;
use App\Models\Notification;
use App\Mail\ReservationCreatedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendReservationCreatedNotification implements ShouldQueue
{
    public function handle(ReservationCreated $event): void
    {
        $reservation = $event->reservation->load(['user', 'resource']);

        // Créer notification in-app
        Notification::create([
            'user_id' => $reservation->user_id,
            'type' => 'in_app',
            'payload' => json_encode([
                'title' => 'Reservation Created',
                'message' => "Your reservation for {$reservation->resource->name} has been created.",
                'reservation_id' => $reservation->id,
            ]),
        ]);

        // Envoyer email
        Mail::to($reservation->user->email)
            ->queue(new ReservationCreatedMail($reservation));
    }
}

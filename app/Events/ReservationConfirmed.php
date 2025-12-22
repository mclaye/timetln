<?php

namespace App\Events;

use App\Models\Reservation;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReservationConfirmed implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public Reservation $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation->load(['user', 'resource']);
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('user.' . $this->reservation->user_id),
            new Channel('reservations'),
        ];
    }
}

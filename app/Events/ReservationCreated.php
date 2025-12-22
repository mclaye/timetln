<?php

namespace App\Events;

use App\Models\Reservation;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReservationCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Reservation $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('reservations'),
            new Channel('resource.' . $this->reservation->resource_id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->reservation->id,
            'resource_id' => $this->reservation->resource_id,
            'start_at' => $this->reservation->start_at,
            'end_at' => $this->reservation->end_at,
            'status' => $this->reservation->status,
        ];
    }
}

<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\ReservationCreated;
use App\Events\ReservationConfirmed;
use App\Events\ReservationCancelled;
use App\Listeners\SendReservationCreatedNotification;
use App\Listeners\SendReservationConfirmedNotification;
use App\Listeners\SendReservationCancelledNotification;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        ReservationCreated::class => [
            SendReservationCreatedNotification::class,
        ],
        ReservationConfirmed::class => [
            SendReservationConfirmedNotification::class,
        ],
        ReservationCancelled::class => [
            SendReservationCancelledNotification::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}

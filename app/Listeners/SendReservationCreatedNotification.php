<?php

namespace App\Listeners;

use App\Events\ReservationCreated;
use App\Models\Notification;
use App\Mail\ReservationCreatedMail;
use App\Services\GoogleCalendarService;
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

        $this->createGoogleCalendarEvent($reservation);
    }

    /**
     * Crée l'événement dans Google Calendar
     */
    protected function createGoogleCalendarEvent($reservation): void
    {
        try {
            Log::info('📅 LISTENER: Création événement Google Calendar', [
                'reservation_id' => $reservation->id,
            ]);

            $googleCalendarService = app(GoogleCalendarService::class);

            // Créer l'événement
            $eventId = $googleCalendarService->createEvent($reservation);

            if ($eventId) {
                // Sauvegarder l'ID de l'événement Google
                $reservation->update(['google_event_id' => $eventId]);

                Log::info(' LISTENER: Événement Google Calendar créé', [
                    'reservation_id' => $reservation->id,
                    'google_event_id' => $eventId,
                ]);
            } else {
                Log::warning('LISTENER: Échec création Google Calendar', [
                    'reservation_id' => $reservation->id,
                ]);
            }

        } catch (\Exception $e) {
            Log::error('LISTENER: Erreur Google Calendar', [
                'message' => $e->getMessage(),
                'reservation_id' => $reservation->id,
                'trace' => $e->getTraceAsString(),
            ]);

            // Ne pas bloquer si Google Calendar échoue
        }
    }
}

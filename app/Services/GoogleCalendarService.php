<?php

// ============================================
// 1. SERVICE: GoogleCalendarService.php
// app/Services/GoogleCalendarService.php
// ============================================

namespace App\Services;

use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Google\Service\Calendar\EventDateTime;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class GoogleCalendarService
{
    protected Client $client;
    protected Calendar $service;
    protected string $calendarId;

    public function __construct()
    {
        $this->client = $this->getClient();
        $this->service = new Calendar($this->client);
        $this->calendarId = config('services.google.calendar_id');
    }

    /**
     * Initialise le client Google
     */
    protected function getClient(): Client
    {
        $client = new Client();
        $client->setApplicationName(config('app.name'));
        $client->setScopes([Calendar::CALENDAR]);
        $client->setAuthConfig(storage_path('app/google/service-account.json'));
        $client->setAccessType('offline');

        return $client;
    }

    /**
     * Crée un événement dans Google Calendar
     */
    public function createEvent(Reservation $reservation): ?string
    {
        try {
            $event = new Event([
                'summary' => "Reservation - {$reservation->resource->name}",
                'location' => $reservation->resource->location,
                'description' => $this->buildDescription($reservation),
                'start' => new EventDateTime([
                    'dateTime' => $reservation->start_at->toRfc3339String(),
                    'timeZone' => config('app.timezone'),
                ]),
                'end' => new EventDateTime([
                    'dateTime' => $reservation->end_at->toRfc3339String(),
                    'timeZone' => config('app.timezone'),
                ]),
                'attendees' => [
                    ['email' => $reservation->user->email],
                ],
                'reminders' => [
                    'useDefault' => false,
                    'overrides' => [
                        ['method' => 'email', 'minutes' => 24 * 60], // 1 jour avant
                        ['method' => 'popup', 'minutes' => 60], // 1 heure avant
                    ],
                ],
                'extendedProperties' => [
                    'private' => [
                        'reservation_id' => (string) $reservation->id,
                        'user_id' => (string) $reservation->user_id,
                        'resource_id' => (string) $reservation->resource_id,
                    ],
                ],
            ]);

            // Ajouter des couleurs selon le statut
            $event->setColorId($this->getColorIdByStatus($reservation->status));

            $createdEvent = $this->service->events->insert($this->calendarId, $event);

            Log::info('Google Calendar event created', [
                'reservation_id' => $reservation->id,
                'event_id' => $createdEvent->getId(),
            ]);

            return $createdEvent->getId();
        } catch (\Exception $e) {
            Log::error('Failed to create Google Calendar event', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Met à jour un événement dans Google Calendar
     */
    public function updateEvent(Reservation $reservation, string $eventId): bool
    {
        try {
            $event = $this->service->events->get($this->calendarId, $eventId);

            $event->setSummary("Reservation - {$reservation->resource->name}");
            $event->setLocation($reservation->resource->location);
            $event->setDescription($this->buildDescription($reservation));

            $event->setStart(new EventDateTime([
                'dateTime' => $reservation->start_at->toRfc3339String(),
                'timeZone' => config('app.timezone'),
            ]));

            $event->setEnd(new EventDateTime([
                'dateTime' => $reservation->end_at->toRfc3339String(),
                'timeZone' => config('app.timezone'),
            ]));

            $event->setColorId($this->getColorIdByStatus($reservation->status));

            $this->service->events->update($this->calendarId, $eventId, $event);

            Log::info('Google Calendar event updated', [
                'reservation_id' => $reservation->id,
                'event_id' => $eventId,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to update Google Calendar event', [
                'reservation_id' => $reservation->id,
                'event_id' => $eventId,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Supprime un événement de Google Calendar
     */
    public function deleteEvent(string $eventId): bool
    {
        try {
            $this->service->events->delete($this->calendarId, $eventId);

            Log::info('Google Calendar event deleted', ['event_id' => $eventId]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to delete Google Calendar event', [
                'event_id' => $eventId,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Récupère les événements d'un calendrier pour une période donnée
     */
    public function getEvents(Carbon $startDate, Carbon $endDate, ?int $resourceId = null): array
    {
        try {
            $optParams = [
                'timeMin' => $startDate->toRfc3339String(),
                'timeMax' => $endDate->toRfc3339String(),
                'singleEvents' => true,
                'orderBy' => 'startTime',
            ];

            // Filtrer par ressource si spécifié
            if ($resourceId) {
                $optParams['privateExtendedProperty'] = "resource_id={$resourceId}";
            }

            $results = $this->service->events->listEvents($this->calendarId, $optParams);
            $events = $results->getItems();

            $formatted = [];
            foreach ($events as $event) {
                $formatted[] = [
                    'id' => $event->getId(),
                    'title' => $event->getSummary(),
                    'start' => $event->getStart()->getDateTime(),
                    'end' => $event->getEnd()->getDateTime(),
                    'description' => $event->getDescription(),
                    'reservation_id' => $event->getExtendedProperties()?->getPrivate()['reservation_id'] ?? null,
                ];
            }

            return $formatted;
        } catch (\Exception $e) {
            Log::error('Failed to fetch Google Calendar events', ['error' => $e->getMessage()]);

            return [];
        }
    }

    /**
     * Synchronise les événements Google Calendar avec les réservations
     */
    public function syncReservationsToCalendar(): array
    {
        $stats = ['created' => 0, 'updated' => 0, 'errors' => 0];

        $reservations = Reservation::with(['resource', 'user'])
            ->where('status', 'confirmed')
            ->whereNull('google_event_id') // Pas encore synchronisées
            ->get();

        foreach ($reservations as $reservation) {
            $eventId = $this->createEvent($reservation);

            if ($eventId) {
                $reservation->update(['google_event_id' => $eventId]);
                $stats['created']++;
            } else {
                $stats['errors']++;
            }
        }

        return $stats;
    }

    /**
     * Construit la description de l'événement
     */
    protected function buildDescription(Reservation $reservation): string
    {
        $description = "Reservation Details:\n\n";
        $description .= "Resource: {$reservation->resource->name}\n";
        $description .= "Location: {$reservation->resource->location}\n";
        $description .= "User: {$reservation->user->name}\n";
        $description .= "Email: {$reservation->user->email}\n";
        $description .= "Status: " . strtoupper($reservation->status) . "\n";

        if ($reservation->price) {
            $description .= "Price: $" . number_format($reservation->price, 2) . "\n";
        }

        $description .= "\nReservation ID: {$reservation->id}\n";
        $description .= "Booking Date: {$reservation->created_at->format('Y-m-d H:i')}\n";

        return $description;
    }

    /**
     * Obtient l'ID de couleur selon le statut
     */
    protected function getColorIdByStatus(string $status): string
    {
        return match($status) {
            'pending' => '5',    // Jaune
            'confirmed' => '10', // Vert
            'cancelled' => '11', // Rouge
            'completed' => '9',  // Bleu
            default => '1',      // Lavande
        };
    }
}

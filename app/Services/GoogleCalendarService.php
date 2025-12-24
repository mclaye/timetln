<?php

namespace App\Services;

use Google\Client as GoogleClient;
use Google\Service\Calendar as GoogleCalendar;
use Google\Service\Calendar\Event as GoogleEvent;
use Google\Service\Calendar\EventDateTime;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class GoogleCalendarService
{
    protected GoogleClient $client;
    protected GoogleCalendar $service;
    protected string $calendarId;

    public function __construct()
    {
        $this->client = $this->getClient();

        // Fix certificat SSL
        $httpClient = new \GuzzleHttp\Client([
            'verify' => false,
            'timeout' => 30,
        ]);
        $this->client->setHttpClient($httpClient);

        $this->service = new GoogleCalendar($this->client);
        $this->calendarId = config('services.google.calendar_id');
    }

    /**
     * Initialise le client Google
     */
    protected function getClient(): GoogleClient
    {
        $client = new GoogleClient();
        $client->setApplicationName(config('services.google.application_name', config('app.name')));
        $client->setScopes([GoogleCalendar::CALENDAR]);

        // Chemin vers le fichier service account
        $credentialsPath = storage_path('app/google/service-account.json');

        if (!file_exists($credentialsPath)) {
            throw new \Exception("Fichier credentials non trouvé : {$credentialsPath}");
        }

        $client->setAuthConfig($credentialsPath);
        $client->setAccessType('offline');

        return $client;
    }

    /**
     * Obtient la date de début de la réservation (gère plusieurs noms de colonnes)
     */
    protected function getStartTime(Reservation $reservation): Carbon
    {
        // Essayer différents noms de colonnes
        $possibleColumns = ['start_time', 'start_at', 'start_date', 'date_debut'];

        foreach ($possibleColumns as $column) {
            if (isset($reservation->$column) && $reservation->$column) {
                return $reservation->$column;
            }
        }

        throw new \Exception("Aucune colonne de date de début trouvée dans la réservation #{$reservation->id}");
    }

    /**
     * Obtient la date de fin de la réservation (gère plusieurs noms de colonnes)
     */
    protected function getEndTime(Reservation $reservation): Carbon
    {
        // Essayer différents noms de colonnes
        $possibleColumns = ['end_time', 'end_at', 'end_date', 'date_fin'];

        foreach ($possibleColumns as $column) {
            if (isset($reservation->$column) && $reservation->$column) {
                return $reservation->$column;
            }
        }

        throw new \Exception("Aucune colonne de date de fin trouvée dans la réservation #{$reservation->id}");
    }

    /**
     * Crée un événement dans Google Calendar
     *
     * @param Reservation|array $data Objet Reservation ou tableau d'événement
     * @return string|null ID de l'événement créé ou null en cas d'erreur
     */
    public function createEvent($data): ?string
    {
        try {
            // Déterminer le type de données reçues
            if ($data instanceof Reservation) {
                // C'est un objet Reservation - construire l'événement depuis la réservation
                $eventData = $this->buildEventFromReservation($data);
            } elseif (is_array($data)) {
                // C'est un tableau - l'utiliser directement
                $eventData = $data;
            } else {
                throw new \Exception("Type de données invalide pour createEvent. Attendu: Reservation ou array, reçu: " . gettype($data));
            }

            $event = new GoogleEvent($eventData);
            $createdEvent = $this->service->events->insert($this->calendarId, $event);

            Log::info(' Google Calendar event created', [
                'event_id' => $createdEvent->getId(),
                'summary' => $createdEvent->getSummary(),
                'calendar_id' => $this->calendarId,
                'html_link' => $createdEvent->getHtmlLink(),
            ]);

            return $createdEvent->getId();

        } catch (\Exception $e) {
            Log::error(' Failed to create Google Calendar event', [
                'error' => $e->getMessage(),
                'calendar_id' => $this->calendarId ?? 'non défini',
                'data_type' => is_object($data) ? get_class($data) : gettype($data),
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }

    /**
     * Construit un événement Google Calendar depuis une Reservation
     */
    protected function buildEventFromReservation(Reservation $reservation): array
    {
        // Obtenir les dates (gère automatiquement différents noms de colonnes)
        $startTime = $this->getStartTime($reservation);
        $endTime = $this->getEndTime($reservation);

        // Déterminer le nom à utiliser pour le titre
        $clientName = $reservation->client_name ?? ($reservation->user ? $reservation->user->name : 'Client');

        $eventData = [
            'summary' => "Réservation - {$reservation->resource->name} ({$clientName})",
            'location' => $reservation->resource->location ?? '',
            'description' => $this->buildDescription($reservation),
            'start' => [
                'dateTime' => $startTime->toRfc3339String(),
                'timeZone' => config('app.timezone', 'UTC'),
            ],
            'end' => [
                'dateTime' => $endTime->toRfc3339String(),
                'timeZone' => config('app.timezone', 'UTC'),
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
                    'user_id' => (string) ($reservation->user_id ?? ''),
                    'resource_id' => (string) ($reservation->resource_id ?? ''),
                ],
            ],
            'colorId' => $this->getColorIdByStatus($reservation->status),
        ];

        // NOTE: Les Service Accounts ne peuvent pas inviter des attendees
        // sans Domain-Wide Delegation. On met l'email dans la description à la place.
        // $attendeeEmail = $reservation->client_email ?? ($reservation->user ? $reservation->user->email : null);
        // if ($attendeeEmail) {
        //     $eventData['attendees'] = [
        //         ['email' => $attendeeEmail],
        //     ];
        // }

        return $eventData;
    }

    /**
     * Met à jour un événement dans Google Calendar
     */
    public function updateEvent(Reservation $reservation, string $eventId): bool
    {
        try {
            $event = $this->service->events->get($this->calendarId, $eventId);

            // Obtenir les dates
            $startTime = $this->getStartTime($reservation);
            $endTime = $this->getEndTime($reservation);

            $event->setSummary("Réservation - {$reservation->resource->name}");
            $event->setLocation($reservation->resource->location ?? '');
            $event->setDescription($this->buildDescription($reservation));

            $event->setStart(new EventDateTime([
                'dateTime' => $startTime->toRfc3339String(),
                'timeZone' => config('app.timezone', 'UTC'),
            ]));

            $event->setEnd(new EventDateTime([
                'dateTime' => $endTime->toRfc3339String(),
                'timeZone' => config('app.timezone', 'UTC'),
            ]));

            $event->setColorId($this->getColorIdByStatus($reservation->status));

            $this->service->events->update($this->calendarId, $eventId, $event);

            Log::info(' Google Calendar event updated', [
                'reservation_id' => $reservation->id,
                'event_id' => $eventId,
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error(' Failed to update Google Calendar event', [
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

            Log::info(' Google Calendar event deleted', [
                'event_id' => $eventId,
                'calendar_id' => $this->calendarId,
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error(' Failed to delete Google Calendar event', [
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

            Log::info(' Retrieved Google Calendar events', [
                'count' => count($formatted),
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
            ]);

            return $formatted;

        } catch (\Exception $e) {
            Log::error(' Failed to fetch Google Calendar events', [
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }

    /**
     * Synchronise les réservations vers Google Calendar
     */
    public function syncReservationsToCalendar(): array
    {
        $stats = ['created' => 0, 'updated' => 0, 'errors' => 0];

        $reservations = Reservation::with(['resource', 'user'])
            ->where('status', 'confirmed')
            ->whereNull('google_event_id')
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

        Log::info('📊 Synchronisation Google Calendar terminée', $stats);

        return $stats;
    }

    /**
     * Liste tous les calendriers accessibles
     */
    public function listCalendars(): array
    {
        try {
            $calendarList = $this->service->calendarList->listCalendarList();
            $calendars = [];

            foreach ($calendarList->getItems() as $calendar) {
                $calendars[] = [
                    'id' => $calendar->getId(),
                    'name' => $calendar->getSummary(),
                    'description' => $calendar->getDescription(),
                    'timezone' => $calendar->getTimeZone(),
                    'primary' => $calendar->getPrimary() ?? false,
                    'access_role' => $calendar->getAccessRole(),
                ];
            }

            return $calendars;

        } catch (\Exception $e) {
            Log::error(' Failed to list calendars', [
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }

    /**
     * Trouve un événement dans tous les calendriers accessibles
     */
    public function findEventInAllCalendars(string $eventId): ?array
    {
        try {
            $calendarList = $this->service->calendarList->listCalendarList();

            foreach ($calendarList->getItems() as $calendar) {
                try {
                    $event = $this->service->events->get($calendar->getId(), $eventId);

                    return [
                        'calendar_id' => $calendar->getId(),
                        'calendar_name' => $calendar->getSummary(),
                        'event_id' => $event->getId(),
                        'event_title' => $event->getSummary(),
                        'start' => $event->getStart()->getDateTime(),
                        'html_link' => $event->getHtmlLink(),
                    ];

                } catch (\Exception $e) {
                    // Événement pas dans ce calendrier, continuer
                    continue;
                }
            }

            return null;

        } catch (\Exception $e) {
            Log::error(' Failed to search event', [
                'event_id' => $eventId,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Construit la description de l'événement
     */
    protected function buildDescription(Reservation $reservation): string
    {
        $description = "📋 Détails de la Réservation\n\n";

        $description .= "🏢 Ressource: {$reservation->resource->name}\n";

        if ($reservation->resource->location) {
            $description .= "📍 Lieu: {$reservation->resource->location}\n";
        }

        // Déterminer le nom et email à utiliser
        $clientName = $reservation->client_name ?? ($reservation->user ? $reservation->user->name : 'N/A');
        $clientEmail = $reservation->client_email ?? ($reservation->user ? $reservation->user->email : 'N/A');
        $clientPhone = $reservation->client_phone ?? null;

        // Informations client
        $description .= "\n👤 Client: {$clientName}\n";
        $description .= "📧 Email: {$clientEmail}\n";

        if ($clientPhone) {
            $description .= "📞 Téléphone: {$clientPhone}\n";
        }

        // Informations utilisateur (si différent du client)
        if ($reservation->user && $reservation->client_name && $reservation->client_name !== $reservation->user->name) {
            $description .= "\n👤 Utilisateur système: {$reservation->user->name}\n";
            $description .= "📧 Email utilisateur: {$reservation->user->email}\n";
        }

        $description .= "\n📊 Statut: " . strtoupper($reservation->status) . "\n";

        if (isset($reservation->price) && $reservation->price > 0) {
            $description .= "💰 Prix: " . number_format($reservation->price, 0, ',', ' ') . " FCFA\n";
        }

        // Dates
        try {
            $startTime = $this->getStartTime($reservation);
            $endTime = $this->getEndTime($reservation);

            $description .= "\n⏰ Début: " . $startTime->format('d/m/Y H:i') . "\n";
            $description .= "⏰ Fin: " . $endTime->format('d/m/Y H:i') . "\n";
        } catch (\Exception $e) {
            // Ne pas bloquer si les dates ne sont pas trouvées
        }

        $description .= "\n🆔 ID Réservation: #{$reservation->id}\n";
        $description .= "📅 Date de création: {$reservation->created_at->format('d/m/Y H:i')}\n";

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
            default => '2',      // Vert clair (par défaut)
        };
    }
}

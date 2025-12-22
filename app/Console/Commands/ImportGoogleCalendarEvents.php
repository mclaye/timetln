<?php

namespace App\Console\Commands;

use App\Services\GoogleCalendarService;
use App\Models\Reservation;
use App\Models\Resource;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ImportGoogleCalendarEvents extends Command
{
    protected $signature = 'calendar:import';
    protected $description = 'Import events from Google Calendar to block time slots';

    public function handle(GoogleCalendarService $calendarService): int
    {
        $this->info('Starting Google Calendar import...');

        $imported = 0;
        $skipped = 0;

        // Importer pour les 7 prochains jours
        $startDate = now();
        $endDate = now()->addDays(7);

        $resources = Resource::where('type', 'room')->get();

        foreach ($resources as $resource) {
            $events = $calendarService->getEvents($startDate, $endDate, $resource->id);

            foreach ($events as $event) {
                // Vérifier si déjà importé
                $exists = Reservation::where('google_event_id', $event['id'])->exists();

                if (!$exists && !isset($event['reservation_id'])) {
                    // Créer une réservation de blocage
                    Reservation::create([
                        'user_id' => 1, // Admin ou système
                        'resource_id' => $resource->id,
                        'start_at' => Carbon::parse($event['start']),
                        'end_at' => Carbon::parse($event['end']),
                        'status' => 'confirmed',
                        'payment_status' => 'free',
                        'google_event_id' => $event['id'],
                    ]);

                    $imported++;
                } else {
                    $skipped++;
                }
            }
        }

        $this->info("Import completed! Imported: {$imported}, Skipped: {$skipped}");

        return Command::SUCCESS;
    }
}

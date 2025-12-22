<?php

namespace App\Console\Commands;

use App\Services\GoogleCalendarService;
use Illuminate\Console\Command;

class SyncGoogleCalendar extends Command
{
    protected $signature = 'calendar:sync';
    protected $description = 'Sync reservations with Google Calendar';

    public function handle(GoogleCalendarService $calendarService): int
    {
        $this->info('Starting Google Calendar sync...');

        $stats = $calendarService->syncReservationsToCalendar();

        $this->info("Sync completed!");
        $this->table(
            ['Action', 'Count'],
            [
                ['Created', $stats['created']],
                ['Updated', $stats['updated']],
                ['Errors', $stats['errors']],
            ]
        );

        return Command::SUCCESS;
    }
}

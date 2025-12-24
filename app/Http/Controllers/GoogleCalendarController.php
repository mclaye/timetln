<?php

namespace App\Http\Controllers;

use App\Services\GoogleCalendarService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GoogleCalendarController extends Controller
{
    protected $googleCalendarService;

    public function __construct(GoogleCalendarService $googleCalendarService)
    {
        $this->googleCalendarService = $googleCalendarService;
    }

    /**
     * Afficher le calendrier
     */
    public function index(Request $request)
    {
        $currentDate = $request->get('date', Carbon::now()->format('Y-m-d'));

        try {
            // Calculer le début et la fin du mois
            $startDate = Carbon::parse($currentDate)->startOfMonth();
            $endDate = Carbon::parse($currentDate)->endOfMonth();

            // Récupérer les événements depuis Google Calendar
            $googleEvents = $this->googleCalendarService->getEvents($startDate, $endDate);

            // Formater les événements pour FullCalendar
            $events = collect($googleEvents)->map(function ($event) {
                return [
                    'id' => $event['id'],
                    'title' => $event['title'],
                    'start' => $event['start'],
                    'end' => $event['end'],
                    'description' => $event['description'],
                    'backgroundColor' => '#10b981',
                    'borderColor' => '#059669',
                ];
            })->toArray();

            return view('calendar.index', [
                'events' => $events,
                'currentDate' => $currentDate,
                'currentMonthName' => Carbon::parse($currentDate)->locale('fr')->translatedFormat('F Y'),
            ]);

        } catch (\Exception $e) {
            return view('calendar.index', [
                'events' => [],
                'currentDate' => $currentDate,
                'currentMonthName' => Carbon::parse($currentDate)->locale('fr')->translatedFormat('F Y'),
                'error' => 'Erreur lors du chargement des événements : ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * API pour récupérer les événements (pour FullCalendar)
     */
    public function getEvents(Request $request)
    {
        try {
            $start = $request->get('start');
            $end = $request->get('end');

            if (!$start || !$end) {
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
            } else {
                $startDate = Carbon::parse($start);
                $endDate = Carbon::parse($end);
            }

            $googleEvents = $this->googleCalendarService->getEvents($startDate, $endDate);

            // Formater pour FullCalendar
            $events = collect($googleEvents)->map(function ($event) {
                return [
                    'id' => $event['id'],
                    'title' => $event['title'],
                    'start' => $event['start'],
                    'end' => $event['end'],
                    'description' => $event['description'] ?? '',
                    'backgroundColor' => '#10b981',
                    'borderColor' => '#059669',
                ];
            })->toArray();

            return response()->json($events);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Afficher la version iframe
     */
    public function embed()
    {
        $calendarId = config('services.google.calendar_id');

        return view('calendar.embed', [
            'calendarId' => $calendarId,
        ]);
    }
}

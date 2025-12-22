<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AvailabilityService;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservationController extends Controller
{
    protected AvailabilityService $availabilityService;
    protected ReservationService $reservationService;

    public function __construct(
        AvailabilityService $availabilityService,
        ReservationService $reservationService
    ) {
        $this->availabilityService = $availabilityService;
        $this->reservationService = $reservationService;
    }

    /**
     * GET /api/availability
     * Vérifie la disponibilité d'une ressource
     */
    public function checkAvailability(Request $request)
    {
        $validated = $request->validate([
            'resource_id' => 'required|exists:resources,id',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
        ]);

        $result = $this->availabilityService->checkAvailability(
            $validated['resource_id'],
            Carbon::parse($validated['start_at']),
            Carbon::parse($validated['end_at'])
        );

        return response()->json($result);
    }

    /**
     * GET /api/availability/day
     * Obtient les créneaux disponibles pour une journée
     */
    public function getDayAvailability(Request $request)
    {
        $validated = $request->validate([
            'resource_id' => 'required|exists:resources,id',
            'date' => 'required|date',
        ]);

        $slots = $this->availabilityService->getDayAvailability(
            $validated['resource_id'],
            Carbon::parse($validated['date'])
        );

        return response()->json(['slots' => $slots]);
    }

    /**
     * POST /api/reservations
     * Crée une nouvelle réservation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'resource_id' => 'required|exists:resources,id',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'recurrence_rule_id' => 'nullable|exists:recurrence_rules,id',
            'price' => 'nullable|numeric|min:0',
        ]);

        $validated['user_id'] = auth()->id();

        $result = $this->reservationService->createReservation($validated);

        return response()->json($result, $result['success'] ? 201 : 422);
    }

    /**
     * POST /api/reservations/{id}/confirm
     * Confirme une réservation
     */
    public function confirm(int $id)
    {
        $result = $this->reservationService->confirmReservation($id);

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    /**
     * POST /api/reservations/{id}/cancel
     * Annule une réservation
     */
    public function cancel(int $id)
    {
        $result = $this->reservationService->cancelReservation($id, auth()->id());

        return response()->json($result, $result['success'] ? 200 : 422);
    }
}

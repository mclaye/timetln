<?php

namespace App\Services;

use App\Models\Reservation;
use App\Events\ReservationCreated;
use App\Events\ReservationConfirmed;
use App\Events\ReservationCancelled;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ReservationService
{
    protected AvailabilityService $availabilityService;
    protected GoogleCalendarService $calendarService;

    public function __construct(
        AvailabilityService $availabilityService,
        GoogleCalendarService $calendarService
    ) {
        $this->availabilityService = $availabilityService;
        $this->calendarService = $calendarService;
    }

    public function createReservation(array $data): array
    {
        try {
            return DB::transaction(function () use ($data) {
                $availability = $this->availabilityService->checkAvailability(
                    $data['resource_id'],
                    Carbon::parse($data['start_at']),
                    Carbon::parse($data['end_at'])
                );

                if (!$availability['available']) {
                    return [
                        'success' => false,
                        'message' => $availability['message'],
                        'data' => $availability,
                    ];
                }

                $hasConflict = Reservation::where('resource_id', $data['resource_id'])
                    ->whereIn('status', ['confirmed', 'pending'])
                    ->where(function ($query) use ($data) {
                        $query->whereBetween('start_at', [$data['start_at'], $data['end_at']])
                            ->orWhereBetween('end_at', [$data['start_at'], $data['end_at']])
                            ->orWhere(function ($q) use ($data) {
                                $q->where('start_at', '<=', $data['start_at'])
                                  ->where('end_at', '>=', $data['end_at']);
                            });
                    })
                    ->lockForUpdate()
                    ->exists();

                if ($hasConflict) {
                    return [
                        'success' => false,
                        'message' => 'Conflict detected during final check. Please try again.',
                        'reason' => 'race_condition',
                    ];
                }

                $status = $this->determineInitialStatus($data);

                $reservation = Reservation::create([
                    'user_id' => $data['user_id'],
                    'resource_id' => $data['resource_id'],
                    'start_at' => $data['start_at'],
                    'end_at' => $data['end_at'],
                    'status' => $status,
                    'recurrence_rule_id' => $data['recurrence_rule_id'] ?? null,
                    'price' => $data['price'] ?? null,
                    'payment_status' => $data['price'] ? 'unpaid' : null,
                ]);

                // 🆕 Créer événement Google Calendar si confirmé
                if ($status === 'confirmed') {
                    $eventId = $this->calendarService->createEvent($reservation);
                    if ($eventId) {
                        $reservation->update(['google_event_id' => $eventId]);
                    }
                }

                event(new ReservationCreated($reservation));

                return [
                    'success' => true,
                    'message' => 'Reservation créé avec succès',
                    'reservation' => $reservation->fresh(),
                    'requires_payment' => !empty($data['price']),
                    'requires_approval' => $status === 'pending',
                ];
            });
        } catch (\Exception $e) {
            Log::error('Reservation creation failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'An error occurred while creating the reservation',
                'error' => $e->getMessage(),
            ];
        }
    }

    public function confirmReservation(int $reservationId): array
    {
        try {
            return DB::transaction(function () use ($reservationId) {
                $reservation = Reservation::lockForUpdate()->findOrFail($reservationId);

                if ($reservation->status === 'confirmed') {
                    return [
                        'success' => false,
                        'message' => 'Reservation is already confirmed',
                    ];
                }

                $reservation->update(['status' => 'confirmed']);

                // 🆕 Créer ou mettre à jour événement Google Calendar
                if ($reservation->google_event_id) {
                    $this->calendarService->updateEvent($reservation, $reservation->google_event_id);
                } else {
                    $eventId = $this->calendarService->createEvent($reservation);
                    if ($eventId) {
                        $reservation->update(['google_event_id' => $eventId]);
                    }
                }

                event(new ReservationConfirmed($reservation));

                return [
                    'success' => true,
                    'message' => 'Reservation confirmed successfully',
                    'reservation' => $reservation->fresh(),
                ];
            });
        } catch (\Exception $e) {
            Log::error('Reservation confirmation failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Error confirming reservation',
            ];
        }
    }

    public function cancelReservation(int $reservationId, ?int $userId = null): array
    {
        try {
            return DB::transaction(function () use ($reservationId, $userId) {
                $reservation = Reservation::lockForUpdate()->findOrFail($reservationId);

                if ($userId && $reservation->user_id !== $userId) {
                    return [
                        'success' => false,
                        'message' => 'Unauthorized to cancel this reservation',
                    ];
                }

                if ($reservation->status === 'cancelled') {
                    return [
                        'success' => false,
                        'message' => 'Reservation is already cancelled',
                    ];
                }

                $reservation->update(['status' => 'cancelled']);

                // 🆕 Supprimer événement Google Calendar
                if ($reservation->google_event_id) {
                    $this->calendarService->deleteEvent($reservation->google_event_id);
                }

                event(new ReservationCancelled($reservation));

                return [
                    'success' => true,
                    'message' => 'Reservation cancelled successfully',
                    'reservation' => $reservation->fresh(),
                ];
            });
        } catch (\Exception $e) {
            Log::error('Reservation cancellation failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Error cancelling reservation',
            ];
        }
    }

    protected function determineInitialStatus(array $data): string
    {
        if (!empty($data['price'])) {
            return 'pending';
        }

        $requiresApproval = \App\Models\Setting::get('requires_manual_approval', false);

        return $requiresApproval ? 'pending' : 'confirmed';
    }
}

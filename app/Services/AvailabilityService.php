<?php

namespace App\Services;

use App\Models\Resource;
use App\Models\AvailabilityRule;
use App\Models\Reservation;
use Carbon\Carbon;

class AvailabilityService
{
    /**
     * Vérifie si une ressource est disponible pour un créneau donné
     */
    public function checkAvailability(int $resourceId, Carbon $startAt, Carbon $endAt): array
    {
        $resource = Resource::findOrFail($resourceId);

        // 1. Vérifier les règles de disponibilité
        $rulesCheck = $this->checkAvailabilityRules($resource, $startAt, $endAt);
        if (!$rulesCheck['available']) {
            return $rulesCheck;
        }

        // 2. Vérifier les conflits avec réservations existantes
        $conflictsCheck = $this->checkReservationConflicts($resource, $startAt, $endAt);
        if (!$conflictsCheck['available']) {
            return $conflictsCheck;
        }

        // 3. Vérifier la capacité si applicable
        $capacityCheck = $this->checkCapacity($resource, $startAt, $endAt);
        if (!$capacityCheck['available']) {
            return $capacityCheck;
        }

        return [
            'available' => true,
            'message' => 'Resource is available for the selected time slot.',
            'resource' => $resource,
        ];
    }

    /**
     * Vérifie les règles de disponibilité (horaires, jours)
     */
protected function checkAvailabilityRules(Resource $resource, Carbon $startAt, Carbon $endAt): array
{
    $rules = AvailabilityRule::where('resource_id', $resource->id)
        ->where('active', true)
        ->get();

    if ($rules->isEmpty()) {
        return ['available' => false, 'message' => 'No availability rules defined', 'reason' => 'no_rules'];
    }

    // 🔧 Variable pour tracker si AU MOINS une règle correspond
    $foundValidRule = false;

    foreach ($rules as $rule) {
        // Vérifier le jour de la semaine
        $weekday = $startAt->dayOfWeek;
        $allowedWeekdays = array_map('trim', explode(',', $rule->weekdays));

        // 🔧 Si le jour ne correspond pas, passer à la règle suivante
        if (!in_array((string)$weekday, $allowedWeekdays, false)) {
            continue; // Passer à la règle suivante au lieu de retourner false
        }

        // Gérer l'objet Carbon
        if ($rule->start_time instanceof \Carbon\Carbon) {
            $ruleStartHour = $rule->start_time->hour;
            $ruleStartMin = $rule->start_time->minute;
            $ruleEndHour = $rule->end_time->hour;
            $ruleEndMin = $rule->end_time->minute;
        } else {
            $startTime = substr($rule->start_time, 0, 5);
            $endTime = substr($rule->end_time, 0, 5);
            [$ruleStartHour, $ruleStartMin] = explode(':', $startTime);
            [$ruleEndHour, $ruleEndMin] = explode(':', $endTime);
        }

        $ruleStart = Carbon::create($startAt->year, $startAt->month, $startAt->day, (int)$ruleStartHour, (int)$ruleStartMin, 0);
        $ruleEnd = Carbon::create($startAt->year, $startAt->month, $startAt->day, (int)$ruleEndHour, (int)$ruleEndMin, 0);

        $requestStart = $startAt->copy();
        $requestEnd = $endAt->copy();

        // 🔧 Vérifier si le créneau demandé est dans les horaires de la règle
        if ($requestStart->gte($ruleStart) && $requestEnd->lte($ruleEnd)) {
            $foundValidRule = true;
            break; // Une règle valide trouvée, on sort de la boucle
        }
    }

    if (!$foundValidRule) {
        return [
            'available' => false,
            'message' => "Resource is not available for the selected time",
            'reason' => 'outside_operating_hours',
        ];
    }

    return ['available' => true];
}

    /**
     * Vérifie les conflits avec les réservations existantes
     */
 protected function checkReservationConflicts(Resource $resource, Carbon $startAt, Carbon $endAt): array
{
    // 1. Vérifier réservations locales
    $conflicts = Reservation::where('resource_id', $resource->id)
        ->whereIn('status', ['confirmed', 'pending'])
        ->where(function ($query) use ($startAt, $endAt) {
            $query->whereBetween('start_at', [$startAt, $endAt])
                ->orWhereBetween('end_at', [$startAt, $endAt])
                ->orWhere(function ($q) use ($startAt, $endAt) {
                    $q->where('start_at', '<=', $startAt)
                      ->where('end_at', '>=', $endAt);
                });
        })
        ->get();

    // 2. 🆕 Vérifier Google Calendar
    try {
        $calendarService = app(\App\Services\GoogleCalendarService::class);
        $googleEvents = $calendarService->getEvents($startAt, $endAt, $resource->id);

        if (!empty($googleEvents)) {
            return [
                'available' => false,
                'message' => 'This time slot is already booked in Google Calendar',
                'reason' => 'google_calendar_conflict',
                'conflicts' => $googleEvents,
            ];
        }
    } catch (\Exception $e) {
        \Log::warning('Google Calendar check failed', ['error' => $e->getMessage()]);
        // Continue même si Google Calendar échoue
    }

    if ($conflicts->isNotEmpty()) {
        return [
            'available' => false,
            'message' => 'This time slot is already booked',
            'reason' => 'conflict',
            'conflicts' => $conflicts->map(fn($r) => [
                'id' => $r->id,
                'start_at' => $r->start_at->format('Y-m-d H:i'),
                'end_at' => $r->end_at->format('Y-m-d H:i'),
                'status' => $r->status,
            ]),
        ];
    }

    return ['available' => true];
}

    /**
     * Vérifie la capacité de la ressource
     */
    protected function checkCapacity(Resource $resource, Carbon $startAt, Carbon $endAt): array
    {
        if (!$resource->capacity) {
            return ['available' => true];
        }

        $currentReservations = Reservation::where('resource_id', $resource->id)
            ->where('status', 'confirmed')
            ->where(function ($query) use ($startAt, $endAt) {
                $query->whereBetween('start_at', [$startAt, $endAt])
                    ->orWhereBetween('end_at', [$startAt, $endAt]);
            })
            ->count();

        if ($currentReservations >= $resource->capacity) {
            return [
                'available' => false,
                'message' => 'Resource has reached maximum capacity for this time slot',
                'reason' => 'capacity_exceeded',
                'capacity' => $resource->capacity,
                'current_bookings' => $currentReservations,
            ];
        }

        return ['available' => true];
    }

    /**
     * Trouve des créneaux alternatifs disponibles
     */
    protected function findAlternativeSlots(Resource $resource, Carbon $startAt, Carbon $endAt): array
    {
        $duration = $startAt->diffInMinutes($endAt);
        $alternatives = [];
        $searchDate = $startAt->copy();

        for ($i = 0; $i < 7; $i++) {
            $searchDate->addDay();
            $testStart = $searchDate->copy()->setTime($startAt->hour, $startAt->minute);
            $testEnd = $testStart->copy()->addMinutes($duration);

            $check = $this->checkAvailability($resource->id, $testStart, $testEnd);

            if ($check['available']) {
                $alternatives[] = [
                    'start_at' => $testStart->format('Y-m-d H:i'),
                    'end_at' => $testEnd->format('Y-m-d H:i'),
                ];

                if (count($alternatives) >= 3) {
                    break;
                }
            }
        }

        return $alternatives;
    }

    /**
     * Obtient les créneaux disponibles pour une journée
     */
public function getDayAvailability(int $resourceId, Carbon $date): array
{
    $resource = Resource::findOrFail($resourceId);
    $slots = [];

    $rules = AvailabilityRule::where('resource_id', $resourceId)
        ->where('active', true)
        ->get();

    if ($rules->isEmpty()) {
        return [];
    }

    foreach ($rules as $rule) {
        // Vérifier le jour de la semaine
        $weekday = $date->dayOfWeek;
        $allowedWeekdays = explode(',', trim($rule->weekdays));

        if (!in_array($weekday, $allowedWeekdays)) {
            continue;
        }

        // 🔧 Gérer l'objet Carbon ou string
        if ($rule->start_time instanceof \Carbon\Carbon) {
            $startHour = $rule->start_time->hour;
            $startMin = $rule->start_time->minute;
            $endHour = $rule->end_time->hour;
            $endMin = $rule->end_time->minute;
        } else {
            // Si c'est une string
            $startTime = substr($rule->start_time, 0, 5);
            $endTime = substr($rule->end_time, 0, 5);
            [$startHour, $startMin] = explode(':', $startTime);
            [$endHour, $endMin] = explode(':', $endTime);
        }

        // Créer les timestamps avec la date sélectionnée
        $slotStart = $date->copy()->setTime((int)$startHour, (int)$startMin, 0);
        $slotEnd = $date->copy()->setTime((int)$endHour, (int)$endMin, 0);

        // Créneaux de 30 minutes
        $currentSlot = $slotStart->copy();
        while ($currentSlot->lt($slotEnd)) {
            $slotEndTime = $currentSlot->copy()->addMinutes(30);

            if ($slotEndTime->lte($slotEnd)) {
                $check = $this->checkAvailability($resourceId, $currentSlot, $slotEndTime);

                $slots[] = [
                    'start' => $currentSlot->format('H:i'),
                    'end' => $slotEndTime->format('H:i'),
                    'available' => $check['available'],
                ];
            }

            $currentSlot->addMinutes(30);
        }
    }

    return $slots;
}

    /**
     * Parse un time string en Carbon en ajoutant la date si nécessaire
     */
    protected function parseTimeWithDate(string $timeString, Carbon $date): Carbon
    {
        // Si la chaîne ressemble à une heure seulement (HH:MM ou HH:MM:SS)
        if (preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $timeString)) {
            return Carbon::parse($date->format('Y-m-d') . ' ' . $timeString);
        }

        // Sinon, parse directement (date complète)
        return Carbon::parse($timeString);
    }
}

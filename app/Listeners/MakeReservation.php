<?php

// ============================================
// COMPOSANT LIVEWIRE: MakeReservation.php
// app/Livewire/MakeReservation.php
// ============================================

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\On;
use App\Models\Resource;
use App\Models\AvailabilityRule;
use App\Services\AvailabilityService;
use App\Services\ReservationService;
use Carbon\Carbon;

#[Title('Make a Reservation')]
class MakeReservation extends Component
{
    // Step management
    public $currentStep = 1;

    // Step 1: Resource selection
    public $selectedResourceId = null;
    public $selectedResource = null;

    // Step 2: Date & Time
    public $selectedDate = null;
    public $selectedStartTime = null;
    public $selectedEndTime = null;
    public $availableSlots = [];

    // Step 3: Confirmation
    public $availabilityCheck = null;
    public $showConfirmation = false;

    // Messages
    public $successMessage = null;
    public $errorMessage = null;

    protected AvailabilityService $availabilityService;
    protected ReservationService $reservationService;

    public function boot(
        AvailabilityService $availabilityService,
        ReservationService $reservationService
    ) {
        $this->availabilityService = $availabilityService;
        $this->reservationService = $reservationService;
    }

    public function mount()
    {
        $this->selectedDate = now()->format('Y-m-d');
    }

    // ==========================================
    // STEP 1: Resource Selection
    // ==========================================

    public function selectResource($resourceId)
    {
        $this->selectedResourceId = $resourceId;
        $this->selectedResource = Resource::with('availabilityRules')->find($resourceId);
        $this->currentStep = 2;
        $this->loadAvailableSlots();
    }

    // ==========================================
    // STEP 2: Date & Time Selection
    // ==========================================

    public function updatedSelectedDate()
    {
        $this->loadAvailableSlots();
        $this->selectedStartTime = null;
        $this->selectedEndTime = null;
    }

   public function loadAvailableSlots()
{
    if (!$this->selectedResourceId || !$this->selectedDate) {
        return;
    }

    $this->availableSlots = $this->availabilityService->getDayAvailability(
        $this->selectedResourceId,
        Carbon::parse($this->selectedDate)
    );

    // 🔍 DEBUG
    \Log::info('Available slots loaded:', [
        'resource_id' => $this->selectedResourceId,
        'date' => $this->selectedDate,
        'slots_count' => count($this->availableSlots),
        'slots' => $this->availableSlots
    ]);
}

    public function selectTimeSlot($start, $end)
    {
        $this->selectedStartTime = $start;
        $this->selectedEndTime = $end;
    }

    public function checkAvailability()
    {
        $this->validate([
            'selectedResourceId' => 'required',
            'selectedDate' => 'required|date',
            'selectedStartTime' => 'required',
            'selectedEndTime' => 'required',
        ]);

        $startAt = Carbon::parse("{$this->selectedDate} {$this->selectedStartTime}");
        $endAt = Carbon::parse("{$this->selectedDate} {$this->selectedEndTime}");

        $this->availabilityCheck = $this->availabilityService->checkAvailability(
            $this->selectedResourceId,
            $startAt,
            $endAt
        );

        if ($this->availabilityCheck['available']) {
            $this->currentStep = 3;
        } else {
            $this->errorMessage = $this->availabilityCheck['message'];
        }
    }

    // ==========================================
    // STEP 3: Confirmation & Booking
    // ==========================================

    public function confirmReservation()
    {
        $startAt = Carbon::parse("{$this->selectedDate} {$this->selectedStartTime}");
        $endAt = Carbon::parse("{$this->selectedDate} {$this->selectedEndTime}");

        $result = $this->reservationService->createReservation([
            'user_id' => auth()->id(),
            'resource_id' => $this->selectedResourceId,
            'start_at' => $startAt,
            'end_at' => $endAt,
            'price' => $this->selectedResource->price ?? null,
        ]);

        if ($result['success']) {
            $this->successMessage = $result['message'];

            if ($result['requires_payment']) {
                // Rediriger vers paiement Stripe
                $this->redirectToPayment($result['reservation']);
            } elseif ($result['requires_approval']) {
                $this->successMessage .= ' Votre réservation est en attente d\'approbation.';
            } else {
                $this->successMessage .= ' Votre réservation est confirmée !';
            }

            $this->reset(['currentStep', 'selectedResourceId', 'selectedDate', 'selectedStartTime', 'selectedEndTime']);
            $this->currentStep = 1;

            // Dispatch browser event for real-time update
            $this->dispatch('reservation-created', ['reservation' => $result['reservation']]);
        } else {
            $this->errorMessage = $result['message'];
        }
    }

    protected function redirectToPayment($reservation)
    {
        // TODO: Implémenter intégration Stripe
        // return redirect()->route('payment.stripe', ['reservation' => $reservation->id]);
    }

    // ==========================================
    // Navigation
    // ==========================================

    public function goBack()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function resetReservation()
    {
        $this->reset();
        $this->currentStep = 1;
        $this->selectedDate = now()->format('Y-m-d');
    }

    // ==========================================
    // Real-time Updates
    // ==========================================

    #[On('echo:reservations,ReservationCreated')]
    public function onReservationCreated($data)
    {
        // Recharger les slots disponibles si on est sur la même ressource
        if ($this->selectedResourceId == $data['resource_id']) {
            $this->loadAvailableSlots();
        }
    }

    public function render()
    {
        $resources = Resource::where('type', '!=', 'equipment')
            ->with('availabilityRules')
            ->get();

        return view('livewire.make-reservation', [
            'resources' => $resources,
        ]);
    }
}

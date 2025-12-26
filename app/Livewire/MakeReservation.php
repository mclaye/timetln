<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\On;
use App\Models\Resource;
use App\Services\AvailabilityService;
use App\Services\ReservationService;
use Carbon\Carbon;

#[Title('Make a Reservation')]
class MakeReservation extends Component
{
    public $currentStep = 1;

    public $selectedResourceId = null;
    public $selectedResource = null;

    public $selectedDate = null;
    public $selectedStartTime = null;
    public $selectedEndTime = null;
    public $availableSlots = [];


    public $client_phone = null;

    public $availabilityCheck = null;
    public $showConfirmation = false;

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

        if (auth()->check() && auth()->user()->phone) {
            $this->client_phone = auth()->user()->phone;
        }
    }

    public function selectResource($resourceId)
    {
        $this->selectedResourceId = $resourceId;
        $this->selectedResource = Resource::with('availabilityRules')->find($resourceId);
        $this->currentStep = 2;
        $this->loadAvailableSlots();
    }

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

        \Log::info('Available slots loaded:', [
            'resource_id' => $this->selectedResourceId,
            'date' => $this->selectedDate,
            'slots_count' => count($this->availableSlots),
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

    /**
     * Passer à l'étape paiement (Step 4) ou confirmer directement
     */
    public function proceedToPayment()
    {
        if ($this->selectedResource && $this->selectedResource->price && $this->selectedResource->price > 0) {
            $this->currentStep = 4;
        } else {
            $this->confirmReservationWithoutPayment();
        }
    }

    /**
     * Confirmer la réservation SANS paiement (ressource gratuite)
     */
    public function confirmReservationWithoutPayment()
    {
        $this->validate([
            'client_phone' => 'required|string|min:9|max:20',
        ], [
            'client_phone.required' => 'Le numéro de téléphone est requis.',
            'client_phone.min' => 'Le numéro de téléphone doit contenir au moins 9 chiffres.',
        ]);

        $startAt = Carbon::parse("{$this->selectedDate} {$this->selectedStartTime}");
        $endAt = Carbon::parse("{$this->selectedDate} {$this->selectedEndTime}");

        $result = $this->reservationService->createReservation([
            'user_id' => auth()->id(),
            'resource_id' => $this->selectedResourceId,
            'start_at' => $startAt,
            'end_at' => $endAt,
            'price' => 0,
            'client_phone' => $this->client_phone,
        ]);

        if ($result['success']) {
            $this->successMessage = 'Réservation confirmée avec succès !';

            $this->reset(['currentStep', 'selectedResourceId', 'selectedResource', 'selectedDate', 'selectedStartTime', 'selectedEndTime', 'client_phone']);
            $this->currentStep = 1;
            $this->selectedDate = now()->format('Y-m-d');

            $this->dispatch('reservation-created', ['reservation' => $result['reservation']]);
        } else {
            $this->errorMessage = $result['message'];
        }
    }



    public function confirmReservationWithPayment()
    {

        $this->validate([
            'client_phone' => 'required|string|min:9|max:20',
        ], [
            'client_phone.required' => 'Le numéro de téléphone est requis.',
            'client_phone.min' => 'Le numéro de téléphone doit contenir au moins 9 chiffres.',
        ]);

        $startAt = Carbon::parse("{$this->selectedDate} {$this->selectedStartTime}");
        $endAt = Carbon::parse("{$this->selectedDate} {$this->selectedEndTime}");

        $result = $this->reservationService->createReservation([
            'user_id' => auth()->id(),
            'resource_id' => $this->selectedResourceId,
            'start_at' => $startAt,
            'end_at' => $endAt,
            'price' => $this->selectedResource->price,
            'client_phone' => $this->client_phone,
        ]);

        if ($result['success']) {

            if ($result['requires_payment']) {
            $this->redirectRoute('payment.checkout', ['reservation' => $result['reservation']->id]);
            }
        } else {
            $this->errorMessage = $result['message'];
        }
    }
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

    #[On('echo:reservations,ReservationCreated')]
    public function onReservationCreated($data)
    {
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

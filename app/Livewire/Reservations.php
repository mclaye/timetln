<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Resource;
use App\Models\RecurrenceRule;
use Illuminate\Support\Facades\DB;

#[Title('Reservations')]
class Reservations extends Component
{
    use WithPagination;

    public $search = '';
    public $filterUser = '';
    public $filterResource = '';
    public $filterRecurrenceRule = '';
    public $reservationId = null;
    public $isEditing = false;
    public $showModal = false;

    public $user_id = null;
    public $resource_id = null;
    public $start_at = '';
    public $end_at = '';
    public $status = '';
    public $recurrence_rule_id = null;
    public $price = '';
    public $payment_status = '';
    public $users = [];
    public $resources = [];
    public $recurrenceRules = [];


    protected function rules()
    {
        return [
            'user_id' => 'nullable',
            'resource_id' => 'nullable',
            'start_at' => 'required',
            'end_at' => 'required',
            'status' => 'required',
            'recurrence_rule_id' => 'nullable',
            'price' => 'required',
            'payment_status' => 'required'
        ];
    }

    public function mount()
    {
        $this->loadRelatedData();
    }

    protected function loadRelatedData()
    {
        $this->users = User::all();
        $this->resources = Resource::all();
        $this->recurrenceRules = RecurrenceRule::all();
    }

    public function create()
    {
        $this->resetForm();
        $this->isEditing = false;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $this->resetForm();
        $this->isEditing = true;
        $reservation = Reservation::with(['user', 'resource', 'recurrenceRule'])->findOrFail($id);
        $this->reservationId = $reservation->id;
        $this->user_id = $reservation->user_id;
        $this->resource_id = $reservation->resource_id;
        $this->start_at = $reservation->start_at;
        $this->end_at = $reservation->end_at;
        $this->status = $reservation->status;
        $this->recurrence_rule_id = $reservation->recurrence_rule_id;
        $this->price = $reservation->price;
        $this->payment_status = $reservation->payment_status;
        $this->showModal = true;
    }

    protected function generateNumeroReservation()
{
    $year = date('Y');

    do {
        $randomNumber = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $numero = "RESTPLN{$year}{$randomNumber}";
    } while (Reservation::where('numero_reservation', $numero)->exists());

    return $numero;
}


    public function save()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $data = [
            'user_id' => $this->user_id,
            'resource_id' => $this->resource_id,
            'start_at' => $this->start_at,
            'end_at' => $this->end_at,
            'status' => $this->status,
            'recurrence_rule_id' => $this->recurrence_rule_id,
            'price' => $this->price,
            'payment_status' => $this->payment_status,
            ];

            if ($this->isEditing) {
                Reservation::findOrFail($this->reservationId)->update($data);
                session()->flash('message', 'Réservation mise à jour avec succès.');
            } else {
                $data['numero_reservation'] = $this->generateNumeroReservation();
                Reservation::create($data); 
                session()->flash('message', 'Réservation créée avec succès.');
            }

            DB::commit();
            $this->closeModal();
            $this->resetPage();
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            Reservation::findOrFail($id)->delete();
            session()->flash('message', 'Réservation supprimée avec succès.');
        } catch (\Exception $e) {
            session()->flash('error', 'Error deleting.');
        }
    }


    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->user_id = null;
        $this->resource_id = null;
        $this->start_at = '';
        $this->end_at = '';
        $this->status = '';
        $this->recurrence_rule_id = null;
        $this->price = '';
        $this->payment_status = '';
        $this->reservationId = null;
        $this->resetErrorBag();
    }

    public function updatingSearch() { $this->resetPage(); }

    public function updatingfilterUser() { $this->resetPage(); }
    public function updatingfilterResource() { $this->resetPage(); }
    public function updatingfilterRecurrenceRule() { $this->resetPage(); }

    public function clearFilters()
    {
        $this->search = '';
        $this->filterUser = '';
        $this->filterResource = '';
        $this->filterRecurrenceRule = '';;
        $this->resetPage();
    }

    public function render()
    {
        $query = Reservation::with(['user', 'resource', 'recurrenceRule']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('id', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterUser) { $query->where('user_id', $this->filterUser); }
        if ($this->filterResource) { $query->where('resource_id', $this->filterResource); }
        if ($this->filterRecurrenceRule) { $query->where('recurrence_rule_id', $this->filterRecurrenceRule); }

        return view('livewire.reservations', [
            'items' => $query->latest()->paginate(15)
        ]);
    }
}

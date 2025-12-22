<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\ReservationConflict;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

#[Title('ReservationConflicts')]
class ReservationConflicts extends Component
{
    use WithPagination;

    public $search = '';
    public $filterReservation = '';
    public $filterConflictingReservation = '';
    public $reservationConflictId = null;
    public $isEditing = false;
    public $showModal = false;

    public $reservation_id = null;
    public $conflicting_reservation_id = null;
    public $resolved_at = '';
    public $reservations = [];


    protected function rules()
    {
        return [
            'reservation_id' => 'nullable',
            'conflicting_reservation_id' => 'nullable',
            'resolved_at' => 'required'
        ];
    }

    public function mount()
    {
        $this->loadRelatedData();
    }

    protected function loadRelatedData()
    {
        $this->reservations = Reservation::all();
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
        $reservationConflict = ReservationConflict::with(['reservation', 'conflictingReservation'])->findOrFail($id);
        $this->reservationConflictId = $reservationConflict->id;
        $this->reservation_id = $reservationConflict->reservation_id;
        $this->conflicting_reservation_id = $reservationConflict->conflicting_reservation_id;
        $this->resolved_at = $reservationConflict->resolved_at;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $data = [
            'reservation_id' => $this->reservation_id,
            'conflicting_reservation_id' => $this->conflicting_reservation_id,
            'resolved_at' => $this->resolved_at,
            ];

            if ($this->isEditing) {
                ReservationConflict::findOrFail($this->reservationConflictId)->update($data);
                session()->flash('message', 'Conflit de réservation mis à jour avec succès.');
            } else {
                ReservationConflict::create($data);
                session()->flash('message', 'Conflit de réservation créé avec succès.');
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
            ReservationConflict::findOrFail($id)->delete();
            session()->flash('message', 'Conflit de réservation supprimé avec succès.');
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
        $this->reservation_id = null;
        $this->conflicting_reservation_id = null;
        $this->resolved_at = '';
        $this->reservationConflictId = null;
        $this->resetErrorBag();
    }

    public function updatingSearch() { $this->resetPage(); }

    public function updatingfilterReservation() { $this->resetPage(); }
    public function updatingfilterConflictingReservation() { $this->resetPage(); }

    public function clearFilters()
    {
        $this->search = '';
        $this->filterReservation = '';
        $this->filterConflictingReservation = '';;
        $this->resetPage();
    }

    public function render()
    {
        $query = ReservationConflict::with(['reservation', 'conflictingReservation']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('id', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterReservation) { $query->where('reservation_id', $this->filterReservation); }
        if ($this->filterConflictingReservation) { $query->where('conflicting_reservation_id', $this->filterConflictingReservation); }

        return view('livewire.reservation-conflicts', [
            'items' => $query->latest()->paginate(15)
        ]);
    }
}

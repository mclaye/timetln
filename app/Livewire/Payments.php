<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

#[Title('Payments')]
class Payments extends Component
{
    use WithPagination;

    public $search = '';
    public $filterReservation = '';
    public $paymentId = null;
    public $isEditing = false;
    public $showModal = false;

    public $reservation_id = null;
    public $amount = '';
    public $provider = '';
    public $status = '';
    public $transaction_id = '';
    public $reservations = [];


    protected function rules()
    {
        return [
            'reservation_id' => 'nullable',
            'amount' => 'required',
            'provider' => 'required',
            'status' => 'required',
            'transaction_id' => 'required'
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
        $payment = Payment::with(['reservation'])->findOrFail($id);
        $this->paymentId = $payment->id;
        $this->reservation_id = $payment->reservation_id;
        $this->amount = $payment->amount;
        $this->provider = $payment->provider;
        $this->status = $payment->status;
        $this->transaction_id = $payment->transaction_id;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $data = [
            'reservation_id' => $this->reservation_id,
            'amount' => $this->amount,
            'provider' => $this->provider,
            'status' => $this->status,
            'transaction_id' => $this->transaction_id,
            ];

            if ($this->isEditing) {
                Payment::findOrFail($this->paymentId)->update($data);
                session()->flash('message', 'Paiement mis à jour avec succès.');
            } else {
                Payment::create($data);
                session()->flash('message', 'Paiement créé avec succès.');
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
            Payment::findOrFail($id)->delete();
            session()->flash('message', 'Paiement supprimé avec succès.');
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
        $this->amount = '';
        $this->provider = '';
        $this->status = '';
        $this->transaction_id = '';
        $this->paymentId = null;
        $this->resetErrorBag();
    }

    public function updatingSearch() { $this->resetPage(); }

    public function updatingfilterReservation() { $this->resetPage(); }

    public function clearFilters()
    {
        $this->search = '';
        $this->filterReservation = '';;
        $this->resetPage();
    }

    public function render()
    {
        $query = Payment::with(['reservation']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                    ->orWhere('transaction_id', 'like', '%' . $this->search . '%');;
            });
        }

        if ($this->filterReservation) { $query->where('reservation_id', $this->filterReservation); }

        return view('livewire.payments', [
            'items' => $query->latest()->paginate(15)
        ]);
    }
}
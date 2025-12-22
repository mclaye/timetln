<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\RecurrenceRule;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

#[Title('RecurrenceRules')]
class RecurrenceRules extends Component
{
    use WithPagination;

    public $search = '';
    public $showChildrenFor = null;
    public $recurrenceRuleId = null;
    public $isEditing = false;
    public $showModal = false;

    public $type = '';
    public $interval = '';
    public $count = '';
    public $until = '';


    protected function rules()
    {
        return [
            'type' => 'required',
            'interval' => 'required',
            'count' => 'required',
            'until' => 'required'
        ];
    }

    public function mount()
    {
        $this->loadRelatedData();
    }

    protected function loadRelatedData()
    {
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
        $recurrenceRule = RecurrenceRule::with(['reservations'])->findOrFail($id);
        $this->recurrenceRuleId = $recurrenceRule->id;
        $this->type = $recurrenceRule->type;
        $this->interval = $recurrenceRule->interval;
        $this->count = $recurrenceRule->count;
        $this->until = $recurrenceRule->until;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $data = [
            'type' => $this->type,
            'interval' => $this->interval,
            'count' => $this->count,
            'until' => $this->until,
            ];

            if ($this->isEditing) {
                RecurrenceRule::findOrFail($this->recurrenceRuleId)->update($data);
                session()->flash('message', 'Règle de récurrence mis à jour avec succès.');
            } else {
                RecurrenceRule::create($data);
                session()->flash('message', 'Règle de récurrence créé avec succès.');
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
            RecurrenceRule::findOrFail($id)->delete();
            session()->flash('message', 'Règle de récurrence supprimé avec succès.');
        } catch (\Exception $e) {
            session()->flash('error', 'Error deleting.');
        }
    }

    public function toggleChildren($id) { $this->showChildrenFor = $this->showChildrenFor === $id ? null : $id; }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->type = '';
        $this->interval = '';
        $this->count = '';
        $this->until = '';
        $this->recurrenceRuleId = null;
        $this->resetErrorBag();
    }

    public function updatingSearch() { $this->resetPage(); }


    public function clearFilters()
    {
        $this->search = '';;
        $this->resetPage();
    }

    public function render()
    {
        $query = RecurrenceRule::with(['reservations']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('id', 'like', '%' . $this->search . '%');
            });
        }


        return view('livewire.recurrence-rules', [
            'items' => $query->latest()->paginate(15)
        ]);
    }
}
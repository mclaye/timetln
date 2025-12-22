<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\AvailabilityRule;
use App\Models\Resource;
use Illuminate\Support\Facades\DB;

#[Title('AvailabilityRules')]
class AvailabilityRules extends Component
{
    use WithPagination;

    public $search = '';
    public $availabilityRuleId = null;
    public $isEditing = false;
    public $showModal = false;

    public $resource_id = null;
    public $start_time = '';
    public $end_time = '';
    public $weekdays = []; // Array pour les checkboxes
    public $active = 1;

    public $filterResource = '';
    public $resources = [];

    protected function rules()
    {
        return [
            'resource_id' => 'required|exists:resources,id',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'weekdays' => 'required|array|min:1',
            'active' => 'required',
        ];
    }

    protected $messages = [
        'weekdays.required' => 'Please select at least one day',
        'weekdays.min' => 'Please select at least one day',
        'end_time.after' => 'End time must be after start time',
    ];

    public function mount()
    {
        $this->loadRelatedData();
    }

    protected function loadRelatedData()
    {
        $this->resources = Resource::all();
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
        $availabilityRule = AvailabilityRule::with(['resource'])->findOrFail($id);

        $this->availabilityRuleId = $availabilityRule->id;
        $this->resource_id = $availabilityRule->resource_id;

        // Extraire HH:MM des timestamps
        if ($availabilityRule->start_time instanceof \Carbon\Carbon) {
            $this->start_time = $availabilityRule->start_time->format('H:i');
            $this->end_time = $availabilityRule->end_time->format('H:i');
        } else {
            $this->start_time = substr($availabilityRule->start_time, 0, 5);
            $this->end_time = substr($availabilityRule->end_time, 0, 5);
        }

        // Convertir string "1,2,3" en array [1,2,3]
        $this->weekdays = explode(',', trim($availabilityRule->weekdays));
        $this->active = $availabilityRule->active ? 1 : 0;

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            // Ajouter :00 pour le format HH:MM:SS
            $data = [
                'resource_id' => $this->resource_id,
                'start_time' => $this->start_time . ':00',
                'end_time' => $this->end_time . ':00',
                'weekdays' => implode(',', $this->weekdays), // Convertir array en string "1,2,3"
                'active' => (bool) $this->active,
            ];

            if ($this->isEditing) {
                AvailabilityRule::findOrFail($this->availabilityRuleId)->update($data);
                session()->flash('message', 'La règle de disponibilité a été mise à jour avec succès.');
            } else {
                AvailabilityRule::create($data);
                session()->flash('message', 'Règle de disponibilité créée avec succès.');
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
            AvailabilityRule::findOrFail($id)->delete();
            session()->flash('message', 'Règle de disponibilité supprimée avec succès.');
        } catch (\Exception $e) {
            session()->flash('error', 'Error deleting.');
        }
    }

    // Méthode pour sélection rapide des jours
    public function selectWeekdays($days)
    {
        $this->weekdays = explode(',', $days);
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->resource_id = null;
        $this->start_time = '';
        $this->end_time = '';
        $this->weekdays = [];
        $this->active = 1;
        $this->availabilityRuleId = null;
        $this->resetErrorBag();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterResource()
    {
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->filterResource = '';
        $this->resetPage();
    }

    public function render()
    {
        $query = AvailabilityRule::with(['resource']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('id', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterResource) {
            $query->where('resource_id', $this->filterResource);
        }

        return view('livewire.availability-rules', [
            'items' => $query->latest()->paginate(15)
        ]);
    }
}

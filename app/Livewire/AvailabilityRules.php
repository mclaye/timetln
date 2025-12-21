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
    public $filterResource = '';
    public $availabilityRuleId = null;
    public $isEditing = false;
    public $showModal = false;

    public $resource_id = null;
    public $start_time = '';
    public $end_time = '';
    public $weekdays = '';
    public $active = '';
    public $resources = [];


    protected function rules()
    {
        return [
            'resource_id' => 'nullable',
            'start_time' => 'required',
            'end_time' => 'required',
            'weekdays' => 'required',
            'active' => 'required'
        ];
    }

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
        $this->start_time = $availabilityRule->start_time;
        $this->end_time = $availabilityRule->end_time;
        $this->weekdays = $availabilityRule->weekdays;
        $this->active = $availabilityRule->active;
        $this->showModal = true;
    }

    private function formatTimeForPostgres($time)
{
    if (empty($time)) return null;

    // Si c'est déjà un objet Carbon/DateTime
    if ($time instanceof \DateTime) {
        return $time->format('H:i:s');
    }

    // Si c'est une string, la parser
    try {
        return \Carbon\Carbon::parse($time)->format('H:i:s');
    } catch (\Exception $e) {
        // Si c'est juste une heure (ex: "14:30")
        if (preg_match('/^(\d{1,2}):(\d{2})$/', $time, $matches)) {
            return sprintf('%02d:%02d:00', $matches[1], $matches[2]);
        }
        return $time;
    }
}

    public function save()
    {
        $this->validate();

        $start_time = $this->formatTimeForPostgres($this->start_time);
        $end_time = $this->formatTimeForPostgres($this->end_time);

        try {
            DB::beginTransaction();
            $data = [
            'resource_id' => $this->resource_id,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'weekdays' => $this->weekdays,
            'active' => $this->active,
            ];

            if ($this->isEditing) {
                AvailabilityRule::findOrFail($this->availabilityRuleId)->update($data);
                session()->flash('message', 'AvailabilityRule updated successfully.');
            } else {
                AvailabilityRule::create($data);
                session()->flash('message', 'AvailabilityRule created successfully.');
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
            session()->flash('message', 'AvailabilityRule deleted successfully.');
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
        $this->resource_id = null;
        $this->start_time = '';
        $this->end_time = '';
        $this->weekdays = '';
        $this->active = '';
        $this->availabilityRuleId = null;
        $this->resetErrorBag();
    }

    public function updatingSearch() { $this->resetPage(); }

    public function updatingfilterResource() { $this->resetPage(); }

    public function clearFilters()
    {
        $this->search = '';
        $this->filterResource = '';;
        $this->resetPage();
    }

    public function render()
    {
        $query = AvailabilityRule::with(['resource']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                    ->orWhere('weekdays', 'like', '%' . $this->search . '%');;
            });
        }

        if ($this->filterResource) { $query->where('resource_id', $this->filterResource); }

        return view('livewire.availability-rules', [
            'items' => $query->latest()->paginate(15)
        ]);
    }
}

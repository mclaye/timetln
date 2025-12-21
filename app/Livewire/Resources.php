<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Rule;
use App\Models\Resource;

#[Title('Resources')]
class Resources extends Component
{
    use WithPagination;

    public $search = '';
    public $resourceId = null;
    public $isEditing = false;
    public $showModal = false;

    public $name = '';
    public $type = '';
    public $capacity = '';
    public $location = '';
    public $metadata = '';


    protected function rules()
    {
        return [
            'name' => 'required',
            'type' => 'required',
            'capacity' => 'required',
            'location' => 'required',
            'metadata' => 'required'
        ];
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
        $resource = Resource::findOrFail($id);

        $this->resourceId = $resource->id;
        $this->name = $resource->name;
        $this->type = $resource->type;
        $this->capacity = $resource->capacity;
        $this->location = $resource->location;
        $this->metadata = $resource->metadata;

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->isEditing) {
            $resource = Resource::findOrFail($this->resourceId);
            $resource->update([
                'name' => $this->name,
                'type' => $this->type,
                'capacity' => $this->capacity,
                'location' => $this->location,
                'metadata' => $this->metadata,
            ]);
            session()->flash('message', 'Resource updated successfully.');
        } else {
            Resource::create([
                'name' => $this->name,
                'type' => $this->type,
                'capacity' => $this->capacity,
                'location' => $this->location,
                'metadata' => $this->metadata,
            ]);
            session()->flash('message', 'Resource created successfully.');
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        Resource::findOrFail($id)->delete();
        session()->flash('message', 'Resource deleted successfully.');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->name = '';
        $this->type = '';
        $this->capacity = '';
        $this->location = '';
        $this->metadata = '';
        $this->resourceId = null;
        $this->resetErrorBag();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.resources', [
            'items' => Resource::where(function($query) {
                $query->where('id', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10)
        ]);
    }
}
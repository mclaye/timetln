<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

#[Title('Settings')]
class Settings extends Component
{
    use WithPagination;

    public $search = '';
    public $settingId = null;
    public $isEditing = false;
    public $showModal = false;

    public $key = '';
    public $value = '';


    protected function rules()
    {
        return [
            'key' => 'required',
            'value' => 'required'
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
        $setting = Setting::with([])->findOrFail($id);
        $this->settingId = $setting->id;
        $this->key = $setting->key;
        $this->value = $setting->value;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $data = [
            'key' => $this->key,
            'value' => $this->value,
            ];

            if ($this->isEditing) {
                Setting::findOrFail($this->settingId)->update($data);
                session()->flash('message', 'Setting mis à jour avec succès.');
            } else {
                Setting::create($data);
                session()->flash('message', 'Setting créé avec succès.');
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
            Setting::findOrFail($id)->delete();
            session()->flash('message', 'Setting supprimé avec succès.');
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
        $this->key = '';
        $this->value = '';
        $this->settingId = null;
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
        $query = Setting::with([]);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                    ->orWhere('key', 'like', '%' . $this->search . '%')
                    ->orWhere('value', 'like', '%' . $this->search . '%');
            });
        }


        return view('livewire.settings', [
            'items' => $query->latest()->paginate(15)
        ]);
    }
}

<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\DB;

#[Title('Notifications')]
class Notifications extends Component
{
    use WithPagination;

    public $search = '';
    public $filterUser = '';
    public $notificationId = null;
    public $isEditing = false;
    public $showModal = false;

    public $user_id = null;
    public $type = '';
    public $payload = '';
    public $read_at = '';
    public $users = [];


    protected function rules()
    {
        return [
            'user_id' => 'nullable',
            'type' => 'required',
            'payload' => 'required',
            'read_at' => 'required'
        ];
    }

    public function mount()
    {
        $this->loadRelatedData();
    }

    protected function loadRelatedData()
    {
        $this->users = User::all();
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
        $notification = Notification::with(['user'])->findOrFail($id);
        $this->notificationId = $notification->id;
        $this->user_id = $notification->user_id;
        $this->type = $notification->type;
        $this->payload = $notification->payload;
        $this->read_at = $notification->read_at;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $data = [
            'user_id' => $this->user_id,
            'type' => $this->type,
            'payload' => $this->payload,
            'read_at' => $this->read_at,
            ];

            if ($this->isEditing) {
                Notification::findOrFail($this->notificationId)->update($data);
                session()->flash('message', 'Notification mis à jour avec succès.');
            } else {
                Notification::create($data);
                session()->flash('message', 'Notification créé avec succès.');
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
            Notification::findOrFail($id)->delete();
            session()->flash('message', 'Notification supprimé avec succès.');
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
        $this->type = '';
        $this->payload = '';
        $this->read_at = '';
        $this->notificationId = null;
        $this->resetErrorBag();
    }

    public function updatingSearch() { $this->resetPage(); }

    public function updatingfilterUser() { $this->resetPage(); }

    public function clearFilters()
    {
        $this->search = '';
        $this->filterUser = '';;
        $this->resetPage();
    }

    public function render()
    {
        $query = Notification::with(['user']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                    ->orWhere('payload', 'like', '%' . $this->search . '%');;
            });
        }

        if ($this->filterUser) { $query->where('user_id', $this->filterUser); }

        return view('livewire.notifications', [
            'items' => $query->latest()->paginate(15)
        ]);
    }
}
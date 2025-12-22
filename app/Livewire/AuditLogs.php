<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

#[Title('AuditLogs')]
class AuditLogs extends Component
{
    use WithPagination;

    public $search = '';
    public $filterUser = '';
    public $auditLogId = null;
    public $isEditing = false;
    public $showModal = false;

    public $user_id = null;
    public $action = '';
    public $target_type = '';
    public $target_id = '';
    public $meta = '';
    public $users = [];


    protected function rules()
    {
        return [
            'user_id' => 'nullable',
            'action' => 'required',
            'target_type' => 'required',
            'target_id' => 'required',
            'meta' => 'required'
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
        $auditLog = AuditLog::with(['user'])->findOrFail($id);
        $this->auditLogId = $auditLog->id;
        $this->user_id = $auditLog->user_id;
        $this->action = $auditLog->action;
        $this->target_type = $auditLog->target_type;
        $this->target_id = $auditLog->target_id;
        $this->meta = $auditLog->meta;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $data = [
            'user_id' => $this->user_id,
            'action' => $this->action,
            'target_type' => $this->target_type,
            'target_id' => $this->target_id,
            'meta' => $this->meta,
            ];

            if ($this->isEditing) {
                AuditLog::findOrFail($this->auditLogId)->update($data);
                session()->flash('message', 'AuditLog mis à jour avec succès.');
            } else {
                AuditLog::create($data);
                session()->flash('message', 'AuditLog créé avec succès.');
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
            AuditLog::findOrFail($id)->delete();
            session()->flash('message', 'AuditLog supprimé avec succès.');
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
        $this->action = '';
        $this->target_type = '';
        $this->target_id = '';
        $this->meta = '';
        $this->auditLogId = null;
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
        $query = AuditLog::with(['user']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                    ->orWhere('action', 'like', '%' . $this->search . '%')
                    ->orWhere('target_type', 'like', '%' . $this->search . '%')
                    ->orWhere('target_id', 'like', '%' . $this->search . '%')
                    ->orWhere('meta', 'like', '%' . $this->search . '%');;
            });
        }

        if ($this->filterUser) { $query->where('user_id', $this->filterUser); }

        return view('livewire.audit-logs', [
            'items' => $query->latest()->paginate(15)
        ]);
    }
}

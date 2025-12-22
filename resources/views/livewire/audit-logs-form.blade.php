<div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-lg w-full">
        <h3 class="text-lg font-bold mb-4">{{ $isEditing ? 'Edit' : 'Create' }} AuditLog</h3>
        <form wire:submit="save">
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">User</label>
    <select wire:model="user_id" class="w-full px-3 py-2 border rounded">
        <option value="">Select User</option>
        @foreach($users as $item)
            <option value="{{ $item->id }}">{{ $item->name }}</option>
        @endforeach
    </select>
    @error('user_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">action</label>
    <input wire:model="action" type="text" class="w-full px-3 py-2 border rounded">
    @error('action') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">target_type</label>
    <input wire:model="target_type" type="text" class="w-full px-3 py-2 border rounded">
    @error('target_type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">target_id</label>
    <input wire:model="target_id" type="text" class="w-full px-3 py-2 border rounded">
    @error('target_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">meta</label>
    <textarea wire:model="meta" rows="3" class="w-full px-3 py-2 border rounded"></textarea>
    @error('meta') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>

            <div class="flex justify-end space-x-2">
                <button type="button" wire:click="closeModal" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">{{ $isEditing ? 'Update' : 'Create' }}</button>
            </div>
        </form>
    </div>
</div>
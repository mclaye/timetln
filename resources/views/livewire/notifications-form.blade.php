<div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-lg w-full">
        <h3 class="text-lg font-bold mb-4">{{ $isEditing ? 'Edit' : 'Create' }} Notification</h3>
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
    <label class="block text-sm font-bold mb-2">type</label>
    <select wire:model="type" class="w-full px-3 py-2 border rounded">
        <option value="">Select</option>
        <option value="email">email</option>
        <option value="sms">sms</option>
        <option value="push">push</option>
        <option value="in_app">in_app</option>
    </select>
    @error('type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">payload</label>
    <textarea wire:model="payload" rows="3" class="w-full px-3 py-2 border rounded"></textarea>
    @error('payload') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">read_at</label>
    <input wire:model="read_at" type="datetime-local" class="w-full px-3 py-2 border rounded">
    @error('read_at') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>

            <div class="flex justify-end space-x-2">
                <button type="button" wire:click="closeModal" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">{{ $isEditing ? 'Update' : 'Create' }}</button>
            </div>
        </form>
    </div>
</div>
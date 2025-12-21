<div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-lg w-full">
        <h3 class="text-lg font-bold mb-4">{{ $isEditing ? 'Edit' : 'Create' }} AvailabilityRule</h3>
        <form wire:submit="save">
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">Resource</label>
    <select wire:model="resource_id" class="w-full px-3 py-2 border rounded">
        <option value="">Select Resource</option>
        @foreach($resources as $item)
            <option value="{{ $item->id }}">{{ $item->name }}</option>
        @endforeach
    </select>
    @error('resource_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">start_time</label>
    <input wire:model="start_time" type="datetime-local" class="w-full px-3 py-2 border rounded">
    @error('start_time') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">end_time</label>
    <input wire:model="end_time" type="datetime-local" class="w-full px-3 py-2 border rounded">
    @error('end_time') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">weekdays</label>
    <input wire:model="weekdays" type="text" class="w-full px-3 py-2 border rounded">
    @error('weekdays') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">active</label>
    <select wire:model="active" class="w-full px-3 py-2 border rounded">
        <option value="">Select</option>
        <option value="yes">yes</option>
        <option value="no">no</option>
    </select>
    @error('active') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>

            <div class="flex justify-end space-x-2">
                <button type="button" wire:click="closeModal" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">{{ $isEditing ? 'Update' : 'Create' }}</button>
            </div>
        </form>
    </div>
</div>

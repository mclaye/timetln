<div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-lg w-full">
        <h3 class="text-lg font-bold mb-4">{{ $isEditing ? 'Edit' : 'Create' }} RecurrenceRule</h3>
        <form wire:submit="save">
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">type</label>
    <select wire:model="type" class="w-full px-3 py-2 border rounded">
        <option value="">Select</option>
        <option value="daily">daily</option>
        <option value="weekly">weekly</option>
        <option value="monthly">monthly</option>
        <option value="yearly">yearly</option>
    </select>
    @error('type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">interval</label>
    <input wire:model="interval" type="number" class="w-full px-3 py-2 border rounded">
    @error('interval') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">count</label>
    <input wire:model="count" type="number" class="w-full px-3 py-2 border rounded">
    @error('count') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">until</label>
    <input wire:model="until" type="date" class="w-full px-3 py-2 border rounded">
    @error('until') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>

            <div class="flex justify-end space-x-2">
                <button type="button" wire:click="closeModal" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">{{ $isEditing ? 'Update' : 'Create' }}</button>
            </div>
        </form>
    </div>
</div>
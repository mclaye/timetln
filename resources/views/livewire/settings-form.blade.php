<div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-lg w-full">
        <h3 class="text-lg font-bold mb-4">{{ $isEditing ? 'Edit' : 'Create' }} Setting</h3>
        <form wire:submit="save">
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">key</label>
    <input wire:model="key" type="text" class="w-full px-3 py-2 border rounded">
    @error('key') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">value</label>
    <textarea wire:model="value" rows="3" class="w-full px-3 py-2 border rounded"></textarea>
    @error('value') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>

            <div class="flex justify-end space-x-2">
                <button type="button" wire:click="closeModal" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">{{ $isEditing ? 'Update' : 'Create' }}</button>
            </div>
        </form>
    </div>
</div>
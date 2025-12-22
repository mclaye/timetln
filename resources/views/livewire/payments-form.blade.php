<div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-lg w-full">
        <h3 class="text-lg font-bold mb-4">{{ $isEditing ? 'Edit' : 'Create' }} Payment</h3>
        <form wire:submit="save">
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">Reservation</label>
    <select wire:model="reservation_id" class="w-full px-3 py-2 border rounded">
        <option value="">Select Reservation</option>
        @foreach($reservations as $item)
            <option value="{{ $item->id }}">{{ $item->name }}</option>
        @endforeach
    </select>
    @error('reservation_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">amount</label>
    <input wire:model="amount" type="number" class="w-full px-3 py-2 border rounded">
    @error('amount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">provider</label>
    <select wire:model="provider" class="w-full px-3 py-2 border rounded">
        <option value="">Select</option>
        <option value="stripe">stripe</option>
        <option value="mollie">mollie</option>
        <option value="cash">cash</option>
    </select>
    @error('provider') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">status</label>
    <select wire:model="status" class="w-full px-3 py-2 border rounded">
        <option value="">Select</option>
        <option value="pending">pending</option>
        <option value="completed">completed</option>
        <option value="failed">failed</option>
        <option value="refunded">refunded</option>
    </select>
    @error('status') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">transaction_id</label>
    <input wire:model="transaction_id" type="text" class="w-full px-3 py-2 border rounded">
    @error('transaction_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
</div>

            <div class="flex justify-end space-x-2">
                <button type="button" wire:click="closeModal" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">{{ $isEditing ? 'Update' : 'Create' }}</button>
            </div>
        </form>
    </div>
</div>
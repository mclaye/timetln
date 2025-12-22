<div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-4xl w-full">
        <h3 class="text-lg font-bold mb-6">
            {{ $isEditing ? 'Edit' : 'Create' }} Reservation
        </h3>

        <form wire:submit="save">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- User -->
                <div>
                    <label class="block text-sm font-bold mb-2">User</label>
                    <select wire:model="user_id" class="w-full px-3 py-2 border rounded">
                        <option value="">Select User</option>
                        @foreach($users as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                    @error('user_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Resource -->
                <div>
                    <label class="block text-sm font-bold mb-2">Resource</label>
                    <select wire:model="resource_id" class="w-full px-3 py-2 border rounded">
                        <option value="">Select Resource</option>
                        @foreach($resources as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                    @error('resource_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Start At -->
                <div>
                    <label class="block text-sm font-bold mb-2">Start At</label>
                    <input wire:model="start_at" type="datetime-local" class="w-full px-3 py-2 border rounded">
                    @error('start_at') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- End At -->
                <div>
                    <label class="block text-sm font-bold mb-2">End At</label>
                    <input wire:model="end_at" type="datetime-local" class="w-full px-3 py-2 border rounded">
                    @error('end_at') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-bold mb-2">Status</label>
                    <select wire:model="status" class="w-full px-3 py-2 border rounded">
                        <option value="">Select</option>
                        <option value="pending">pending</option>
                        <option value="confirmed">confirmed</option>
                        <option value="cancelled">cancelled</option>
                        <option value="completed">completed</option>
                    </select>
                    @error('status') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Recurrence Rule -->
                <div>
                    <label class="block text-sm font-bold mb-2">Recurrence Rule</label>
                    <select wire:model="recurrence_rule_id" class="w-full px-3 py-2 border rounded">
                        <option value="">Select Recurrence Rule</option>
                        @foreach($recurrenceRules as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                    @error('recurrence_rule_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-bold mb-2">Price</label>
                    <input wire:model="price" type="number" class="w-full px-3 py-2 border rounded">
                    @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Payment Status -->
                <div>
                    <label class="block text-sm font-bold mb-2">Payment Status</label>
                    <select wire:model="payment_status" class="w-full px-3 py-2 border rounded">
                        <option value="">Select</option>
                        <option value="unpaid">unpaid</option>
                        <option value="paid">paid</option>
                        <option value="refunded">refunded</option>
                    </select>
                    @error('payment_status') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-2 mt-6">
                <button
                    type="button"
                    wire:click="closeModal"
                    class="px-4 py-2 bg-gray-300 rounded"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded"
                >
                    {{ $isEditing ? 'Update' : 'Create' }}
                </button>
            </div>
        </form>
    </div>
</div>

<div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-lg w-full max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-bold mb-4">{{ $isEditing ? 'Edit' : 'Create' }} AvailabilityRule</h3>
        <form wire:submit="save">
            <!-- Resource -->
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Resource <span class="text-red-500">*</span></label>
                <select wire:model="resource_id" class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Resource</option>
                    @foreach($resources as $item)
                        <option value="{{ $item->id }}">{{ $item->name }} - {{ $item->location }}</option>
                    @endforeach
                </select>
                @error('resource_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- Start Time -->
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Start Time <span class="text-red-500">*</span></label>
                <input wire:model="start_time"
                       type="time"
                       class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-blue-500"
                       placeholder="08:00">
                <p class="text-xs text-gray-500 mt-1">Format: HH:MM (ex: 08:00)</p>
                @error('start_time') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- End Time -->
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">End Time <span class="text-red-500">*</span></label>
                <input wire:model="end_time"
                       type="time"
                       class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-blue-500"
                       placeholder="18:00">
                <p class="text-xs text-gray-500 mt-1">Format: HH:MM (ex: 18:00)</p>
                @error('end_time') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- Weekdays (Multi-select) -->
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Days of the Week <span class="text-red-500">*</span></label>
                <div class="space-y-2 p-3 border rounded bg-gray-50">
                    <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-100 p-2 rounded">
                        <input type="checkbox" wire:model="weekdays" value="1" class="w-4 h-4 text-blue-600">
                        <span class="text-sm">Monday (Lundi)</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-100 p-2 rounded">
                        <input type="checkbox" wire:model="weekdays" value="2" class="w-4 h-4 text-blue-600">
                        <span class="text-sm">Tuesday (Mardi)</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-100 p-2 rounded">
                        <input type="checkbox" wire:model="weekdays" value="3" class="w-4 h-4 text-blue-600">
                        <span class="text-sm">Wednesday (Mercredi)</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-100 p-2 rounded">
                        <input type="checkbox" wire:model="weekdays" value="4" class="w-4 h-4 text-blue-600">
                        <span class="text-sm">Thursday (Jeudi)</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-100 p-2 rounded">
                        <input type="checkbox" wire:model="weekdays" value="5" class="w-4 h-4 text-blue-600">
                        <span class="text-sm">Friday (Vendredi)</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-100 p-2 rounded">
                        <input type="checkbox" wire:model="weekdays" value="6" class="w-4 h-4 text-blue-600">
                        <span class="text-sm">Saturday (Samedi)</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-100 p-2 rounded">
                        <input type="checkbox" wire:model="weekdays" value="0" class="w-4 h-4 text-blue-600">
                        <span class="text-sm">Sunday (Dimanche)</span>
                    </label>
                </div>
                <p class="text-xs text-gray-500 mt-1">Select all days when the resource is available</p>
                @error('weekdays') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- Quick Select Buttons -->
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Quick Select</label>
                <div class="flex gap-2 flex-wrap">
                    <button type="button"
                            wire:click="selectWeekdays('1,2,3,4,5')"
                            class="px-3 py-1 bg-blue-100 text-blue-700 rounded text-sm hover:bg-blue-200">
                        Mon-Fri
                    </button>
                    <button type="button"
                            wire:click="selectWeekdays('6')"
                            class="px-3 py-1 bg-purple-100 text-purple-700 rounded text-sm hover:bg-purple-200">
                        Saturday
                    </button>
                    <button type="button"
                            wire:click="selectWeekdays('0')"
                            class="px-3 py-1 bg-orange-100 text-orange-700 rounded text-sm hover:bg-orange-200">
                        Sunday
                    </button>
                    <button type="button"
                            wire:click="selectWeekdays('0,1,2,3,4,5,6')"
                            class="px-3 py-1 bg-green-100 text-green-700 rounded text-sm hover:bg-green-200">
                        All Days
                    </button>
                </div>
            </div>

            <!-- Active Status -->
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Status <span class="text-red-500">*</span></label>
                <div class="flex gap-4">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="radio" wire:model="active" value="1" class="w-4 h-4 text-blue-600">
                        <span class="text-sm">✅ Active</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="radio" wire:model="active" value="0" class="w-4 h-4 text-gray-600">
                        <span class="text-sm">❌ Inactive</span>
                    </label>
                </div>
                @error('active') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- Summary Preview -->
            @if($start_time && $end_time && !empty($weekdays))
                <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded">
                    <p class="text-sm font-semibold text-blue-900 mb-1">📋 Preview:</p>
                    <p class="text-sm text-blue-700">
                        Available from <strong>{{ $start_time }}</strong> to <strong>{{ $end_time }}</strong>
                        on <strong>{{ count($weekdays) }}</strong> selected day(s)
                    </p>
                </div>
            @endif

            <!-- Buttons -->
            <div class="flex justify-end space-x-2 pt-4 border-t">
                <button type="button"
                        wire:click="closeModal"
                        class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded transition">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded transition">
                    {{ $isEditing ? '💾 Update' : '➕ Create' }}
                </button>
            </div>
        </form>
    </div>
</div>

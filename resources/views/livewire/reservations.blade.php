<div class="py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between mb-6">
                <h2 class="text-2xl font-bold">Reservations</h2>
                <button wire:click="create" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Add New</button>
            </div>

            @if(session('message'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('message') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
            @endif

            <input wire:model.live="search" type="text" placeholder="Search..." class="w-full px-4 py-2 border rounded mb-4">

            <div class="grid grid-cols-4 gap-4 mb-4">
    <div>
        <select wire:model.live="filterUser" class="w-full px-3 py-2 border rounded">
            <option value="">All Users</option>
            @foreach($users as $item)
                <option value="{{ $item->id }}">{{ $item->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <select wire:model.live="filterResource" class="w-full px-3 py-2 border rounded">
            <option value="">All Resources</option>
            @foreach($resources as $item)
                <option value="{{ $item->id }}">{{ $item->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <select wire:model.live="filterRecurrenceRule" class="w-full px-3 py-2 border rounded">
            <option value="">All Recurrence_Rules</option>
            @foreach($recurrenceRules as $item)
                <option value="{{ $item->id }}">{{ $item->name }}</option>
            @endforeach
        </select>
    </div>
    <div><button wire:click="clearFilters" class="w-full px-4 py-2 bg-gray-200 rounded">Clear</button></div>
</div>


            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">User</th>
                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Resource</th>
                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Start_At</th>
                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">End_At</th>
                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Recurrence_Rule</th>
                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Price</th>
                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Payment_Status</th>
                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y">
                    @forelse($items as $item)
                        <tr>
                    <td class="px-6 py-4 text-sm">{{ $item->user->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm">{{ $item->resource->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm">{{ $item->start_at }}</td>
                    <td class="px-6 py-4 text-sm">{{ $item->end_at }}</td>
                    <td class="px-6 py-4 text-sm">{{ $item->status }}</td>
                    <td class="px-6 py-4 text-sm">{{ $item->recurrenceRule->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm">{{ $item->price }}</td>
                    <td class="px-6 py-4 text-sm">{{ $item->payment_status }}</td>
                    <td class="px-6 py-4 text-sm">
                                <button wire:click="edit({{ $item->id }})" class="text-blue-600 mr-2">Edit</button>
                                <button wire:click="delete({{ $item->id }})" wire:confirm="Sure?" class="text-red-600">Delete</button>
                            </td>
                        </tr>
                        
                    @empty
                        <tr><td colspan="100" class="text-center py-4 text-gray-500">No records</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ $items->links() }}</div>
        </div>
    </div>

    @if($showModal)
        @include('livewire.reservations-form')
    @endif
</div>
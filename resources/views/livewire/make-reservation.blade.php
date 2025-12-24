<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Faire une réservation</h1>
            <p class="mt-2 text-sm text-gray-600">Réservez votre ressource en 3 étapes faciles</p>
        </div>

        <!-- Progress Steps -->
        <div class="mb-8">
            <div class="flex items-center justify-center">
                <div class="flex items-center space-x-4">
                    <!-- Step 1 -->
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full {{ $currentStep >= 1 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' }}">
                            <span class="text-sm font-semibold">1</span>
                        </div>
                        <span class="ml-2 text-sm font-medium {{ $currentStep >= 1 ? 'text-blue-600' : 'text-gray-500' }}">Resource</span>
                    </div>

                    <div class="w-16 h-1 {{ $currentStep >= 2 ? 'bg-blue-600' : 'bg-gray-300' }}"></div>

                    <!-- Step 2 -->
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full {{ $currentStep >= 2 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' }}">
                            <span class="text-sm font-semibold">2</span>
                        </div>
                        <span class="ml-2 text-sm font-medium {{ $currentStep >= 2 ? 'text-blue-600' : 'text-gray-500' }}">Date et heure</span>
                    </div>

                    <div class="w-16 h-1 {{ $currentStep >= 3 ? 'bg-blue-600' : 'bg-gray-300' }}"></div>

                    <!-- Step 3 -->
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full {{ $currentStep >= 3 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' }}">
                            <span class="text-sm font-semibold">3</span>
                        </div>
                        <span class="ml-2 text-sm font-medium {{ $currentStep >= 3 ? 'text-blue-600' : 'text-gray-500' }}">Confirmer</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages -->
        @if($successMessage)
            <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded">
                <div class="flex">
                    <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="ml-3 text-sm text-green-700 font-medium">{{ $successMessage }}</p>
                </div>
            </div>
        @endif

        @if($errorMessage)
            <div class="mb-6 bg-red-50 border-l-4 border-red-400 p-4 rounded">
                <div class="flex">
                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="ml-3 text-sm text-red-700 font-medium">{{ $errorMessage }}</p>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-lg p-6">

            <!-- STEP 1: Resource Selection -->
            @if($currentStep === 1)
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Sélectionnez une ressource</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($resources as $resource)
                            <div wire:click="selectResource({{ $resource->id }})"
                                 class="border-2 border-gray-200 rounded-lg p-4 cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $resource->name }}</h3>
                                        <p class="text-sm text-gray-600 mt-1">{{ $resource->location }}</p>

                                        @if($resource->capacity)
                                            <div class="mt-2 flex items-center text-sm text-gray-500">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                </svg>
                                                Capacity: {{ $resource->capacity }}
                                            </div>
                                        @endif

                                        <div class="mt-2">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ ucfirst($resource->type) }}
                                            </span>
                                        </div>
                                    </div>

                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- STEP 2: Date & Time Selection -->
            @if($currentStep === 2)
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-gray-900">Sélectionnez la date et l'heure</h2>
                        <button wire:click="goBack" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            ← Retour aux ressources
                        </button>
                    </div>

                    <!-- Selected Resource Info -->
                    @if($selectedResource)
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $selectedResource->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $selectedResource->location }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Date Selection -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Date</label>
                        <input wire:model.live="selectedDate"
                               type="date"
                               min="{{ now()->format('Y-m-d') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                               <div class="form-group">
    <label for="client_phone">Téléphone *</label>
    <input type="tel"
           id="client_phone"
           name="client_phone"
           class="form-control"
           placeholder="77 123 45 67"
           required>
    <small class="form-text text-muted">
        Format : 77 123 45 67 ou +221 77 123 45 67
    </small>
</div>
                    </div>

                    <!-- Time Slots -->
                    @if(!empty($availableSlots))
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Créneaux horaires disponibles</label>
                            <div class="grid grid-cols-3 md:grid-cols-4 gap-3 max-h-96 overflow-y-auto">
                                @foreach($availableSlots as $slot)
                                    <button
                                        wire:click="selectTimeSlot('{{ $slot['start'] }}', '{{ $slot['end'] }}')"
                                        @if(!$slot['available']) disabled @endif
                                        class="px-4 py-3 text-sm font-medium rounded-lg border-2 transition
                                               @if($slot['available'])
                                                   @if($selectedStartTime === $slot['start'])
                                                       border-blue-600 bg-blue-600 text-white
                                                   @else
                                                       border-gray-300 hover:border-blue-500 hover:bg-blue-50 text-gray-700
                                                   @endif
                                               @else
                                                   border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed
                                               @endif">
                                        <div>{{ $slot['start'] }}</div>
                                        <div class="text-xs">to {{ $slot['end'] }}</div>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Continue Button -->
                        @if($selectedStartTime)
                            <div class="mt-6">
                                <button wire:click="checkAvailability"
                                        class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                                    Continuer vers Confirmation
                                </button>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">Aucune place disponible pour cette date</p>
                        </div>
                    @endif
                </div>
            @endif

            <!-- STEP 3: Confirmation -->
            @if($currentStep === 3)
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-gray-900">Confirmez votre réservation</h2>
                        <button wire:click="goBack" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            ← Retour à la sélection du temps
                        </button>
                    </div>

                    <!-- Reservation Summary -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h3 class="font-semibold text-gray-900 mb-4">Détails de la réservation</h3>

                        <dl class="space-y-3">
                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-600">Resource :</dt>
                                <dd class="text-sm font-medium text-gray-900">{{ $selectedResource->name }}</dd>
                            </div>

                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-600">Emplacement :</dt>
                                <dd class="text-sm font-medium text-gray-900">{{ $selectedResource->location }}</dd>
                            </div>

                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-600">Date :</dt>
                                <dd class="text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($selectedDate)->format('F d, Y') }}</dd>
                            </div>

                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-600">Heure :</dt>
                                <dd class="text-sm font-medium text-gray-900">{{ $selectedStartTime }} - {{ $selectedEndTime }}</dd>
                            </div>

                            @if($selectedResource->price)
                                <div class="flex justify-between pt-3 border-t border-gray-200">
                                    <dt class="text-sm font-semibold text-gray-900">Price:</dt>
                                    <dd class="text-sm font-bold text-blue-600">${{ number_format($selectedResource->price, 2) }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <!-- Confirmation Buttons -->
                    <div class="flex space-x-4">
                        <button wire:click="resetReservation"
                                class="flex-1 px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition">
                            Annuler
                        </button>

                        <button wire:click="confirmReservation"
                                class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                            Confirmer la réservation
                        </button>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>

<script>
 window.addEventListener('DOMContentLoaded', () => {
    if (typeof Echo !== 'undefined') {
        Echo.channel('reservations')
            .listen('ReservationCreated', (e) => {
                console.log('New reservation created:', e);
            });
    }
});
</script>

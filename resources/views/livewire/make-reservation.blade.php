<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Faire une réservation</h1>
            <p class="mt-2 text-sm text-gray-600">Réservez votre ressource en quelques étapes faciles</p>
        </div>

        <!-- Progress Steps -->
        <div class="mb-8">
            <div class="flex items-center justify-center">
                <div class="flex items-center space-x-2 md:space-x-4">
                    <!-- Step 1 -->
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full {{ $currentStep >= 1 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' }}">
                            <span class="text-sm font-semibold">1</span>
                        </div>
                        <span class="ml-2 text-xs md:text-sm font-medium {{ $currentStep >= 1 ? 'text-blue-600' : 'text-gray-500' }}">Ressource</span>
                    </div>

                    <div class="w-8 md:w-16 h-1 {{ $currentStep >= 2 ? 'bg-blue-600' : 'bg-gray-300' }}"></div>

                    <!-- Step 2 -->
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full {{ $currentStep >= 2 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' }}">
                            <span class="text-sm font-semibold">2</span>
                        </div>
                        <span class="ml-2 text-xs md:text-sm font-medium {{ $currentStep >= 2 ? 'text-blue-600' : 'text-gray-500' }}">Date</span>
                    </div>

                    <div class="w-8 md:w-16 h-1 {{ $currentStep >= 3 ? 'bg-blue-600' : 'bg-gray-300' }}"></div>

                    <!-- Step 3 -->
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full {{ $currentStep >= 3 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' }}">
                            <span class="text-sm font-semibold">3</span>
                        </div>
                        <span class="ml-2 text-xs md:text-sm font-medium {{ $currentStep >= 3 ? 'text-blue-600' : 'text-gray-500' }}">Résumé</span>
                    </div>

                    @if($selectedResource && $selectedResource->price && $selectedResource->price > 0)
                    <div class="w-8 md:w-16 h-1 {{ $currentStep >= 4 ? 'bg-blue-600' : 'bg-gray-300' }}"></div>

                    <!-- Step 4 (Paiement) -->
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full {{ $currentStep >= 4 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' }}">
                            <span class="text-sm font-semibold">4</span>
                        </div>
                        <span class="ml-2 text-xs md:text-sm font-medium {{ $currentStep >= 4 ? 'text-blue-600' : 'text-gray-500' }}">Paiement</span>
                    </div>
                    @endif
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
                                                Capacité: {{ $resource->capacity }}
                                            </div>
                                        @endif

                                        @if($resource->price)
                                            <div class="mt-2 flex items-center text-sm text-blue-600 font-semibold">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                {{ number_format($resource->price, 0, ',', ' ') }} FCFA
                                            </div>
                                        @else
                                            <div class="mt-2">
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    Gratuit
                                                </span>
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
                            ← Retour
                        </button>
                    </div>

                    <!-- Selected Resource Info -->
                    @if($selectedResource)
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $selectedResource->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $selectedResource->location }}</p>
                                    </div>
                                </div>
                                @if($selectedResource->price)
                                    <div class="text-right">
                                        <p class="text-sm text-gray-600">Prix</p>
                                        <p class="font-bold text-blue-600">{{ number_format($selectedResource->price, 0, ',', ' ') }} FCFA</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Date Selection -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sélectionnez la date</label>
                        <input wire:model.live="selectedDate"
                               type="date"
                               min="{{ now()->format('Y-m-d') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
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
                                        <div class="text-xs">à {{ $slot['end'] }}</div>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Continue Button -->
                        @if($selectedStartTime)
                            <div class="mt-6">
                                <button wire:click="checkAvailability"
                                        class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                                    Continuer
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

            <!-- STEP 3: Confirmation Summary -->
            @if($currentStep === 3 && $selectedResource)
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-gray-900">Résumé de votre réservation</h2>
                        <button wire:click="goBack" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            ← Retour
                        </button>
                    </div>

                    <!-- Reservation Summary -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg p-6 mb-6 border border-blue-200">
                        <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Détails de la réservation
                        </h3>

                        <dl class="space-y-3">
                            <div class="flex justify-between py-2 border-b border-blue-100">
                                <dt class="text-sm text-gray-600">Ressource :</dt>
                                <dd class="text-sm font-medium text-gray-900">{{ $selectedResource->name }}</dd>
                            </div>

                            <div class="flex justify-between py-2 border-b border-blue-100">
                                <dt class="text-sm text-gray-600">Emplacement :</dt>
                                <dd class="text-sm font-medium text-gray-900">{{ $selectedResource->location }}</dd>
                            </div>

                            <div class="flex justify-between py-2 border-b border-blue-100">
                                <dt class="text-sm text-gray-600">Date :</dt>
                                <dd class="text-sm font-medium text-gray-900">
                                    {{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}
                                </dd>
                            </div>

                            <div class="flex justify-between py-2 border-b border-blue-100">
                                <dt class="text-sm text-gray-600">Heure :</dt>
                                <dd class="text-sm font-medium text-gray-900">{{ $selectedStartTime }} - {{ $selectedEndTime }}</dd>
                            </div>

                            @if($selectedResource->price)
                                <div class="flex justify-between pt-3 border-t-2 border-blue-200">
                                    <dt class="text-base font-semibold text-gray-900">Montant à payer :</dt>
                                    <dd class="text-lg font-bold text-blue-600">{{ number_format($selectedResource->price, 0, ',', ' ') }} FCFA</dd>
                                </div>
                            @else
                                <div class="flex justify-between pt-3">
                                    <dt class="text-base font-semibold text-gray-900">Tarif :</dt>
                                    <dd class="text-lg font-bold text-green-600">Gratuit</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-4">
                        <button wire:click="resetReservation"
                                class="flex-1 px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition">
                            Annuler
                        </button>

                        <button wire:click="proceedToPayment"
                                class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                            Continuer
                        </button>
                    </div>
                </div>
            @endif

            <!-- STEP 4: Payment Information -->
            @if($currentStep === 4 && $selectedResource)
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-gray-900">Informations de paiement</h2>
                        <button wire:click="goBack" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            ← Retour
                        </button>
                    </div>

                    <!-- Montant à payer -->
                    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg p-6 mb-6 text-white">
                        <div class="text-center">
                            <p class="text-sm opacity-90 mb-2">Montant à payer</p>
                            <p class="text-4xl font-bold">{{ number_format($selectedResource->price, 0, ',', ' ') }} <span class="text-2xl">FCFA</span></p>
                            <p class="text-sm opacity-75 mt-2">{{ $selectedResource->name }}</p>
                        </div>
                    </div>

                    <!-- Champ Téléphone -->
                    <div class="mb-6">
                        <label for="client_phone" class="block text-sm font-medium text-gray-700 mb-2">
                            <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            Numéro de téléphone <span class="text-red-500">*</span>
                        </label>
                        <input wire:model="client_phone"
                               type="tel"
                               id="client_phone"
                               placeholder="77 123 45 67 ou +221 77 123 45 67"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('client_phone') border-red-500 @enderror">
                        @error('client_phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-xs text-gray-500 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Vous recevrez un SMS de confirmation à ce numéro
                        </p>
                    </div>

                    <!-- Informations de paiement -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-6">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-blue-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <div>
                                <h4 class="font-medium text-gray-900">Paiement sécurisé avec Stripe</h4>
                                <p class="text-sm text-gray-600 mt-1">
                                    Vos informations bancaires sont protégées par un cryptage SSL de niveau bancaire.
                                    Nous n'enregistrons pas vos données de carte.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Récapitulatif compact -->
                    <div class="bg-white border border-gray-200 rounded-lg p-4 mb-6">
                        <h4 class="font-medium text-gray-900 mb-3">Récapitulatif</h4>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Date :</span>
                                <span class="font-medium">{{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Heure :</span>
                                <span class="font-medium">{{ $selectedStartTime }} - {{ $selectedEndTime }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex space-x-4">
                        <button wire:click="resetReservation"
                                class="flex-1 px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition">
                            Annuler
                        </button>

                        <button wire:click="confirmReservationWithPayment"
                                class="flex-1 px-6 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-lg transition shadow-lg hover:shadow-xl">
                            <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                            Payer {{ number_format($selectedResource->price, 0, ',', ' ') }} FCFA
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

<div>
    @if($showModal)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-2 mx-auto p-6 border w-11/12 max-w-7xl shadow-lg rounded-md bg-white" style="max-width: 95vw; max-height: 95vh; overflow-y: auto;">
            <div class="mt-2">
                <!-- Header -->
                <div class="bg-green-600 text-white p-3 rounded-t-lg -m-3 mb-3 flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <h3 class="text-lg font-semibold">Add Client to Route</h3>
                    </div>
                    <button wire:click="closeModal" class="text-white hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="saveShipment">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Columna Izquierda -->
                        <div class="space-y-6">
                            <!-- Client Information -->
                            <div>
                                <h4 class="text-base font-semibold text-gray-800 mb-3 flex items-center">
                                    <svg class="h-4 w-4 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Client Information
                                </h4>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Search Client*</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                        </div>
                                        <select 
                                            wire:model="selectedClient"
                                            class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                        >
                                            <option value="">Search by name, phone or email...</option>
                                            @foreach($clients as $client)
                                            <option value="{{ $client->id }}">{{ $client->full_name }} - {{ $client->us_phone }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('selectedClient') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Tipo de Cálculo -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-3">
                                    Tipo de Cálculo*
                                    <span class="text-xs text-gray-500 ml-2">(Actual: {{ $calculationType }})</span>
                                </label>
                                <div class="grid grid-cols-2 gap-4">
                                    <label class="relative flex cursor-pointer rounded-lg p-4 focus:outline-none {{ $calculationType === 'dimensions' ? 'ring-2 ring-green-500 bg-green-50' : 'ring-1 ring-gray-300' }}" wire:click="$set('calculationType', 'dimensions')">
                                        <input 
                                            type="radio" 
                                            wire:model.live="calculationType" 
                                            value="dimensions" 
                                            class="sr-only"
                                        >
                                        <div class="flex flex-1">
                                            <div class="flex flex-col">
                                                <span class="block text-sm font-medium text-gray-900">📏 Por Dimensiones</span>
                                                <span class="mt-1 flex items-center text-sm text-gray-500">Ingresa dimensiones y precio manual</span>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="relative flex cursor-pointer rounded-lg p-4 focus:outline-none {{ $calculationType === 'weight' ? 'ring-2 ring-green-500 bg-green-50' : 'ring-1 ring-gray-300' }}" wire:click="$set('calculationType', 'weight')">
                                        <input 
                                            type="radio" 
                                            wire:model.live="calculationType" 
                                            value="weight" 
                                            class="sr-only"
                                        >
                                        <div class="flex flex-1">
                                            <div class="flex flex-col">
                                                <span class="block text-sm font-medium text-gray-900">⚖️ Por Peso</span>
                                                <span class="mt-1 flex items-center text-sm text-gray-500">Ingresa peso y costo por libra</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Packages to Ship -->
                            <div>
                                <h4 class="text-base font-semibold text-gray-800 mb-3 flex items-center">
                                    <svg class="h-4 w-4 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    Packages to Ship
                                </h4>
                                
                                <div class="mb-4">
                                    <button 
                                        type="button" 
                                        wire:click="addBox"
                                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium"
                                    >
                                        + Add Package
                                    </button>
                                </div>

                                @if(count($boxes) > 0)
                                    <div class="space-y-4">
                                        @foreach($boxes as $index => $box)
                                        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                                            <div class="flex justify-between items-center mb-4">
                                                <div>
                                                    <h5 class="font-medium text-gray-800">Package #{{ $index + 1 }}</h5>
                                                    <div class="text-xs text-gray-500 font-mono">
                                                        Code: {{ $box['unique_code'] }}
                                                    </div>
                                                </div>
                                                <button 
                                                    type="button" 
                                                    wire:click="removeBox({{ $index }})"
                                                    class="text-red-600 hover:text-red-800 text-sm"
                                                >
                                                    🗑️
                                                </button>
                                            </div>

                                            @if($calculationType === 'dimensions')
                                            <!-- Dimensiones -->
                                            <div class="grid grid-cols-3 gap-3 mb-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Largo (in)</label>
                                                    <input 
                                                        type="number" 
                                                        wire:model="boxes.{{ $index }}.length"
                                                        step="0.1"
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                                        placeholder="22"
                                                    >
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Ancho (in)</label>
                                                    <input 
                                                        type="number" 
                                                        wire:model="boxes.{{ $index }}.width"
                                                        step="0.1"
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                                        placeholder="22"
                                                    >
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Alto (in)</label>
                                                    <input 
                                                        type="number" 
                                                        wire:model="boxes.{{ $index }}.height"
                                                        step="0.1"
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                                        placeholder="22"
                                                    >
                                                </div>
                                            </div>
                                            @else
                                            <!-- Peso -->
                                            <div class="grid grid-cols-2 gap-3 mb-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Peso (lbs)</label>
                                                    <input 
                                                        type="number" 
                                                        wire:model="boxes.{{ $index }}.weight"
                                                        step="0.1"
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                                        placeholder="10.5"
                                                    >
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Costo por Libra ($)</label>
                                                    <input 
                                                        type="number" 
                                                        wire:model="boxes.{{ $index }}.weight_rate"
                                                        step="0.01"
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                                        placeholder="2.50"
                                                    >
                                                </div>
                                            </div>
                                            @endif

                                            <!-- Tipo de Servicio -->
                                            <div class="mb-4">
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Servicio*</label>
                                                <select 
                                                    wire:model="boxes.{{ $index }}.service_type"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                                    required
                                                >
                                                    <option value="">Seleccionar servicio...</option>
                                                    <option value="air">Aéreo</option>
                                                    <option value="maritime">Marítimo</option>
                                                </select>
                                                @error("boxes.{$index}.service_type") 
                                                    <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> 
                                                @enderror
                                            </div>

                                            @if($calculationType === 'dimensions')
                                            <!-- Precio por caja -->
                                            <div class="mb-4">
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Precio por caja (USD)*</label>
                                                <input 
                                                    type="number" 
                                                    wire:model="boxes.{{ $index }}.manual_price"
                                                    step="0.01"
                                                    min="0"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                                    placeholder="190.00"
                                                    required
                                                >
                                                @error("boxes.{$index}.manual_price") 
                                                    <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> 
                                                @enderror
                                            </div>

                                            <!-- Volumen estimado -->
                                            <div class="text-sm text-gray-600">
                                                Volumen estimado: {{ number_format(($box['length'] * $box['width'] * $box['height']) / 1728, 1) }} ft³
                                            </div>
                                            @else
                                            <!-- Cálculo por peso -->
                                            <div class="mb-4">
                                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                                    <div class="text-sm text-blue-800">
                                                        <strong>Cálculo automático:</strong> {{ $box['weight'] ?? 0 }} lbs × ${{ $box['weight_rate'] ?? 0 }} = ${{ number_format(($box['weight'] ?? 0) * ($box['weight_rate'] ?? 0), 2) }}
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-8 text-gray-500">
                                        <p>No packages added yet. Click "Add Package" to get started.</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Total Price -->
                            @if(count($boxes) > 0)
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="text-lg font-semibold text-green-800 flex items-center justify-between">
                                    <span>💰 Total Price:</span>
                                    <span class="text-2xl font-bold text-green-900">
                                        ${{ number_format($totalPrice, 2) }}
                                    </span>
                                </div>
                                <div class="text-sm text-green-600 mt-1">
                                    {{ count($boxes) }} package(s)
                                </div>
                            </div>
                            @endif

                            <!-- Additional Notes -->
                            <div>
                                <h4 class="text-base font-semibold text-gray-800 mb-3 flex items-center">
                                    <svg class="h-4 w-4 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Additional Notes
                                </h4>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Anotes</label>
                                    <textarea 
                                        wire:model="notes"
                                        rows="4"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                        placeholder="Additional information about the shipment..."
                                    ></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Columna Derecha -->
                        <div class="space-y-6">
                            <!-- Recipient Information -->
                            <div>
                                <h4 class="text-base font-semibold text-gray-800 mb-3 flex items-center">
                                    <svg class="h-4 w-4 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Recipient Information
                                </h4>
                                
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Route</label>
                                        <select 
                                            wire:model="selectedRoute"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                        >
                                            <option value="">Select route</option>
                                            <option value="{{ $route->id }}">{{ $route->month }} - {{ $route->responsible }}</option>
                                        </select>
                                        @error('selectedRoute') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                        <input 
                                            type="text" 
                                            wire:model="recipientName"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                            placeholder="Recipient full name"
                                        >
                                        @error('recipientName') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                                        <input 
                                            type="tel" 
                                            wire:model="recipientPhone"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                            placeholder="Phone number"
                                        >
                                        @error('recipientPhone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                                        <select 
                                            wire:model="recipientDepartment"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                        >
                                            <option value="">Select department...</option>
                                            <option value="Managua">Managua</option>
                                            <option value="León">León</option>
                                            <option value="Granada">Granada</option>
                                            <option value="Masaya">Masaya</option>
                                            <option value="Carazo">Carazo</option>
                                            <option value="Rivas">Rivas</option>
                                            <option value="Chinandega">Chinandega</option>
                                            <option value="Estelí">Estelí</option>
                                            <option value="Matagalpa">Matagalpa</option>
                                            <option value="Jinotega">Jinotega</option>
                                            <option value="Nueva Segovia">Nueva Segovia</option>
                                            <option value="Madriz">Madriz</option>
                                            <option value="Boaco">Boaco</option>
                                            <option value="Chontales">Chontales</option>
                                            <option value="Río San Juan">Río San Juan</option>
                                            <option value="RAAN">RAAN</option>
                                            <option value="RAAS">RAAS</option>
                                        </select>
                                        @error('recipientDepartment') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                                        <input 
                                            type="text" 
                                            wire:model="recipientCity"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                            placeholder="City"
                                        >
                                        @error('recipientCity') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                                        <textarea 
                                            wire:model="recipientAddress"
                                            rows="3"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                            placeholder="Complete address"
                                        ></textarea>
                                        @error('recipientAddress') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-gray-200">
                        <button 
                            type="button" 
                            wire:click="closeModal"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 border border-gray-300 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit"
                            class="px-6 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                            Save Shipment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>

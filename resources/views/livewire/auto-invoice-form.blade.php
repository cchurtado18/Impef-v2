<div>
    <!-- Flash Messages -->
    @if (session()->has('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Columna Izquierda - Formulario -->
        <div class="space-y-6">
            <!-- Client Search -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Buscar Cliente</label>
                <div class="relative">
                    <input 
                        type="text" 
                        wire:model.live="clientSearch"
                        placeholder="Escriba el nombre, teléfono o email del cliente..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
                
                <!-- Client Options -->
                @if($clientSearch && $filteredClients->count() > 0)
                <div class="mt-2 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-y-auto">
                    @foreach($filteredClients as $client)
                    <div 
                        class="w-full text-left px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0 focus:outline-none focus:bg-blue-50 transition-colors duration-200"
                        onclick="selectClientJS({{ $client->id }}, '{{ addslashes($client->full_name) }}')"
                        style="cursor: pointer;"
                    >
                        <div class="font-medium text-gray-900 flex items-center justify-between">
                            {{ $client->full_name }}
                            <svg wire:loading wire:target="selectClient" class="animate-spin h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        <div class="text-sm text-gray-600">{{ $client->phone }}</div>
                        @if($client->email)
                        <div class="text-sm text-gray-500">{{ $client->email }}</div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @elseif($clientSearch && $filteredClients->count() === 0)
                <div class="mt-2 bg-white border border-gray-300 rounded-md shadow-lg p-4 text-center text-gray-500">
                    No se encontraron clientes
                </div>
                @endif
            </div>

            <!-- Invoice Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Fecha de la Factura</label>
                <input 
                    type="date" 
                    wire:model.live="invoiceDate"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
            </div>

            <!-- Client Info Card -->
            @if($selectedClient)
            @php
                $client = $clients->find($selectedClient);
            @endphp
            @if($client)
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0">
                        <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-900">Nombre: {{ $client->full_name }}</div>
                        <div class="text-sm text-gray-600">Dirección: {{ $client->city }}, {{ $client->state }}</div>
                        <div class="text-sm text-gray-600">Teléfono: {{ $client->us_phone }}</div>
                    </div>
                </div>
            </div>
            @endif
            @endif

            <!-- Available Packages -->
            @if($selectedClient && count($availableShipments) > 0)
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-base font-semibold text-gray-800 flex items-center">
                        <svg class="h-4 w-4 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        Paquetes Disponibles ({{ count($availableShipments) }} paquetes disponibles)
                    </h4>
                    <div class="flex space-x-2">
                        <button wire:click="selectAll" class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Todos</button>
                        <button wire:click="selectNone" class="text-xs bg-gray-100 text-gray-800 px-2 py-1 rounded">Ninguno</button>
                    </div>
                </div>
                
                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">GUÍA</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SERVICIO</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DIMENSIONES</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PRECIO</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DELIVERY</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($availableShipments as $shipment)
                            <tr class="hover:bg-gray-50 cursor-pointer" wire:click="toggleShipmentSelection({{ $shipment->id }})">
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <input 
                                            type="checkbox" 
                                            {{ in_array($shipment->id, $selectedShipments) ? 'checked' : '' }}
                                            class="text-blue-600 focus:ring-blue-500 mr-2"
                                        >
                                        <span class="text-sm font-mono text-blue-600">{{ $shipment->unique_code ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $shipment->service_type == 'maritime' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $shipment->service_type == 'maritime' ? 'Marítimo' : 'Aéreo' }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-900">
                                    @if($shipment->custom_weight > 0 && $shipment->custom_weight_rate > 0)
                                        {{-- Envío por peso --}}
                                        <div class="text-sm font-medium text-gray-800">{{ $shipment->custom_weight }} lbs</div>
                                        <div class="text-xs text-gray-500">${{ $shipment->custom_weight_rate }}/lb</div>
                                    @elseif($shipment->box && $shipment->box->length_in > 0)
                                        {{-- Envío por dimensiones --}}
                                        {{ $shipment->box->length_in }}" × {{ $shipment->box->width_in }}" × {{ $shipment->box->height_in }}"
                                    @else
                                        {{-- Envío especial --}}
                                        <div class="text-sm text-gray-500">Special</div>
                                    @endif
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap text-sm font-semibold text-green-600">
                                    ${{ number_format($shipment->sale_price_usd, 2) }}
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    @if(in_array($shipment->id, $selectedShipments))
                                        <div class="flex flex-col space-y-1">
                                            <label class="flex items-center">
                                                <input 
                                                    type="checkbox" 
                                                    wire:click.stop="toggleShipmentDelivery({{ $shipment->id }})"
                                                    {{ $this->getShipmentHasDelivery($shipment->id) ? 'checked' : '' }}
                                                    class="text-blue-600 focus:ring-blue-500"
                                                >
                                                <span class="ml-1 text-xs text-gray-600">Con Delivery</span>
                                            </label>
                                            @if($this->getShipmentHasDelivery($shipment->id))
                                                <input 
                                                    type="number" 
                                                    wire:click.stop
                                                    wire:model.live="shipment_deliveries.{{ $shipment->id }}.amount"
                                                    step="0.01" 
                                                    min="0"
                                                    class="w-24 px-2 py-1 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500"
                                                    placeholder="0.00"
                                                >
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400">Selecciona primero</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @elseif($selectedClient && count($availableShipments) == 0)
            <div class="text-center py-8 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No hay paquetes disponibles</h3>
                <p class="mt-1 text-sm text-gray-500">Este cliente no tiene envíos sin facturar.</p>
            </div>
            @endif


            <!-- Invoice Status -->
            @if($selectedClient && count($selectedShipments) > 0)
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Estado de la Factura</label>
                <select 
                    wire:model.live="invoiceStatus"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="pending">Pendiente</option>
                    <option value="cancelled_by_cash">Cancelada por Efectivo</option>
                    <option value="cancelled_by_transfer">Cancelada por Transferencia</option>
                </select>
            </div>
            @endif

            <!-- Delivery Amount - Ahora se maneja individualmente por caja -->
            {{-- 
            @if($selectedClient && count($selectedShipments) > 0)
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Delivery Amount</label>
                <input 
                    type="number" 
                    wire:model.live="delivery_amount" 
                    step="0.01" 
                    min="0"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="0.00"
                />
            </div>
            @endif
            --}}

            <!-- Additional Notes -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nota</label>
                <textarea 
                    wire:model.live="notes"
                    rows="3"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Notas adicionales para la factura..."
                ></textarea>
            </div>
        </div>

        <!-- Columna Derecha - Preview -->
        <div class="space-y-6">
            <h4 class="text-lg font-semibold text-gray-800">Previsualización</h4>
            
            @if($selectedClient && count($selectedShipments) > 0)
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                <!-- Company Header -->
                <div class="bg-gray-50 border-b border-gray-200 p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">IMPERIO SHIPPING CORP.</h2>
                            <div class="mt-2 text-sm text-gray-600">
                                <div>Phone: +1 (305) 890-4018</div>
                                <div>Email: <a href="mailto:imperioshipping@usa.com" class="text-blue-600 hover:text-blue-800">imperioshipping@usa.com</a></div>
                                <div>Address: 8551 NW 72nd St Miami, FL 33166</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold text-lg">
                                #{{ str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT) }}-{{ date('y') }}{{ str_pad(date('n'), 2, '0', STR_PAD_LEFT) }}
                            </div>
                            <div class="mt-2 text-sm text-gray-600">
                                <div>Fecha: {{ $invoiceDate ? \Carbon\Carbon::parse($invoiceDate)->format('d/m/Y') : now()->format('d/m/Y') }}</div>
                                <div>Tiempo de Entrega: 25 a 30 días</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <!-- Client Info -->
                    @php
                        $client = $clients->find($selectedClient);
                        $selectedShipmentsData = $availableShipments->whereIn('id', $selectedShipments);
                        $totalAmount = $selectedShipmentsData->sum('sale_price_usd');
                        
                        // Calcular delivery total manualmente
                        $totalDeliveryAmount = 0;
                        foreach ($selectedShipments as $shipmentId) {
                            if (isset($this->shipment_deliveries[$shipmentId]) && 
                                $this->shipment_deliveries[$shipmentId]['has_delivery']) {
                                $totalDeliveryAmount += $this->shipment_deliveries[$shipmentId]['amount'] ?? 0;
                            }
                        }
                    @endphp
                    
                    <!-- Sender and Recipient Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Expedidor (Sender) -->
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <h5 class="font-semibold text-gray-900 mb-3">Expedidor</h5>
                            @if($client)
                            <div class="text-sm text-gray-600 space-y-1">
                                <div><strong>Nombre:</strong> {{ $client->full_name }}</div>
                                <div><strong>Teléfono:</strong> {{ $client->us_phone }}</div>
                                <div><strong>Dirección:</strong> {{ $client->us_address ?? $client->city }}</div>
                            </div>
                            @endif
                        </div>

                        <!-- Recibir (Recipient) -->
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <h5 class="font-semibold text-gray-900 mb-3">Recibir</h5>
                            @if($selectedShipmentsData->first() && $selectedShipmentsData->first()->recipient)
                            @php $recipient = $selectedShipmentsData->first()->recipient; @endphp
                            <div class="text-sm text-gray-600 space-y-1">
                                <div><strong>Nombre:</strong> {{ $recipient->full_name }}</div>
                                <div><strong>Teléfono:</strong> {{ $recipient->ni_phone }}</div>
                                <div><strong>Dirección:</strong> {{ $recipient->ni_department }}, {{ $recipient->ni_city }}, {{ $recipient->ni_address }}</div>
                            </div>
                            @else
                            <div class="text-sm text-gray-500">Selecciona paquetes para ver información del destinatario</div>
                            @endif
                        </div>
                    </div>

                    <!-- Invoice Details -->
                    <div class="mb-6">
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="font-medium text-gray-600">Fecha de Factura:</span>
                                <div>{{ $invoiceDate ? \Carbon\Carbon::parse($invoiceDate)->format('d/m/Y') : now()->format('d/m/Y') }}</div>
                            </div>
                            <div>
                                <span class="font-medium text-gray-600">Estado:</span>
                                <div>
                                    @if($invoiceStatus == 'pending')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            ⏳ Pendiente
                                        </span>
                                    @elseif($invoiceStatus == 'cancelled_by_cash')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            💰 Cancelada por Efectivo
                                        </span>
                                    @elseif($invoiceStatus == 'cancelled_by_transfer')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            🏦 Cancelada por Transferencia
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipments Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Servicio</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dimensiones</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Precio</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Delivery</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($selectedShipmentsData as $shipment)
                                <tr>
                                    <td class="px-4 py-3 text-sm font-mono text-blue-600 font-semibold">
                                        {{ $shipment->unique_code ?? 'N/A' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $shipment->service_type == 'maritime' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                            {{ $shipment->service_type == 'maritime' ? 'Marítimo' : 'Aéreo' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        @if($shipment->custom_weight > 0 && $shipment->custom_weight_rate > 0)
                                            {{-- Envío por peso --}}
                                            <div class="font-medium text-gray-800">{{ $shipment->custom_weight }} lbs</div>
                                            <div class="text-xs text-gray-500">${{ $shipment->custom_weight_rate }}/lb</div>
                                        @elseif($shipment->box && $shipment->box->length_in > 0)
                                            {{-- Envío por dimensiones --}}
                                            {{ $shipment->box->formatted_dimensions ?? 'N/A' }}
                                        @else
                                            {{-- Envío especial --}}
                                            <div class="text-sm text-gray-500">Special</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm font-semibold text-green-600">
                                        ${{ number_format($shipment->sale_price_usd, 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        @php
                                            $hasDelivery = isset($this->shipment_deliveries[$shipment->id]) && $this->shipment_deliveries[$shipment->id]['has_delivery'];
                                            $deliveryAmount = $hasDelivery ? ($this->shipment_deliveries[$shipment->id]['amount'] ?? 0) : 0;
                                        @endphp
                                        @if($hasDelivery && $deliveryAmount > 0)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                ${{ number_format($deliveryAmount, 2) }}
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">Sin delivery</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Notes Section -->
                    @if(!empty(trim($notes)))
                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <div class="text-sm">
                            <span class="font-medium text-gray-600">Notas Adicionales:</span>
                            <div class="mt-1 text-gray-700 bg-gray-50 p-3 rounded-md">
                                {{ trim($notes) }}
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Total -->
                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <div class="space-y-2">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Subtotal:</span>
                                <span class="text-sm font-medium text-gray-900">
                                    ${{ number_format($totalAmount, 2) }}
                                </span>
                            </div>
                            @if($totalDeliveryAmount > 0)
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Delivery Total:</span>
                                <span class="text-sm font-medium text-gray-900">
                                    ${{ number_format($totalDeliveryAmount, 2) }}
                                </span>
                            </div>
                            @endif
                            <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                                <span class="text-lg font-semibold text-gray-900">Total:</span>
                                <span class="text-2xl font-bold text-green-600">
                                    ${{ number_format($totalAmount + $totalDeliveryAmount, 2) }}
                                </span>
                            </div>
                        </div>
                        <div class="text-sm text-gray-500 mt-1">
                            {{ count($selectedShipments) }} paquete(s)
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="text-center py-12 text-gray-500">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Selecciona paquetes para previsualizar la factura</h3>
            </div>
            @endif
        </div>
    </div>

    <!-- Actions -->
    @if($selectedClient && count($selectedShipments) > 0)
    <div class="flex justify-end space-x-4 mt-6 pt-4 border-t">
        <button 
            type="button" 
            wire:click="clearForm"
            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50"
        >
            Limpiar
        </button>
        <button 
            type="button"
            wire:click="generateInvoice"
            wire:loading.attr="disabled"
            wire:loading.class="opacity-50"
            class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 font-medium disabled:opacity-50"
        >
            <span wire:loading.remove wire:target="generateInvoice">Generar Factura</span>
            <span wire:loading wire:target="generateInvoice">Generando...</span>
        </button>
    </div>
    @endif
</div>

<script>
function selectClientJS(clientId, clientName) {
    console.log('JavaScript: Selecting client:', clientId, clientName);
    
    // Mostrar indicador de carga
    const loadingDiv = document.createElement('div');
    loadingDiv.innerHTML = `
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <div class="flex items-center">
                    <svg class="animate-spin h-5 w-5 text-blue-600 mr-3" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Seleccionando cliente...
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(loadingDiv);
    
    // Usar una solución más simple: redireccionar con parámetros
    const url = new URL(window.location.href);
    url.searchParams.set('select_client', clientId);
    window.location.href = url.toString();
}
</script>

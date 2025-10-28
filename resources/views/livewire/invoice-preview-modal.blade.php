<div>
    <div id="invoicePreviewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-2 mx-auto p-6 border w-11/12 max-w-7xl shadow-lg rounded-md bg-white" style="max-width: 95vw; max-height: 95vh; overflow-y: auto;">
            <div class="mt-2">
                <!-- Header -->
                <div class="bg-blue-600 text-white p-4 rounded-t-lg -m-3 mb-4 flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="text-xl font-semibold">Create Invoice</h3>
                    </div>
                           <button onclick="document.getElementById('invoicePreviewModal').classList.add('hidden')" class="text-white hover:text-gray-200">
                               <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                               </svg>
                           </button>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Columna Izquierda - Formulario -->
                    <div class="space-y-6">
                        <!-- Client Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cliente</label>
                            <select 
                                wire:model.live="selectedClient"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >
                                <option value="">Seleccionar cliente...</option>
                                @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->full_name }}</option>
                                @endforeach
                            </select>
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
                        @if($selectedClient && count($shipments) > 0)
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-base font-semibold text-gray-800 flex items-center">
                                    <svg class="h-4 w-4 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    Paquetes Disponibles ({{ count($shipments) }} paquetes disponibles)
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
                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TRACKING</th>
                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SERVICIO</th>
                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PESO (LB)</th>
                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PRECIO UNIT.</th>
                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">MONTO</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($shipments as $shipment)
                                        <tr class="hover:bg-gray-50 cursor-pointer" wire:click="toggleShipment({{ $shipment->id }})">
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
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    {{ $shipment->code ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-2 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    Aéreo
                                                </span>
                                            </td>
                                            <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-900">
                                                {{ number_format(($shipment->box->length_in * $shipment->box->width_in * $shipment->box->height_in) / 1728 * 10, 2) }} lb
                                            </td>
                                            <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-900">
                                                ${{ number_format($shipment->sale_price_usd, 2) }}
                                            </td>
                                            <td class="px-3 py-2 whitespace-nowrap text-sm font-semibold text-green-600">
                                                ${{ number_format($shipment->sale_price_usd, 2) }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @elseif($selectedClient && count($shipments) == 0)
                        <div class="text-center py-8 text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No hay paquetes disponibles</h3>
                            <p class="mt-1 text-sm text-gray-500">Este cliente no tiene envíos sin facturar.</p>
                        </div>
                        @endif

                        <!-- Additional Notes -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nota</label>
                            <textarea 
                                wire:model="notes"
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
                            <div class="p-6">
                                <!-- Client Info -->
                                @php
                                    $client = $clients->find($selectedClient);
                                    $selectedShipmentsData = $shipments->whereIn('id', $selectedShipments);
                                @endphp
                                
                                @if($client)
                                <div class="mb-6">
                                    <h5 class="font-semibold text-gray-900 mb-2">Facturar a:</h5>
                                    <div class="text-sm text-gray-600">
                                        <div class="font-medium">{{ $client->full_name }}</div>
                                        <div>{{ $client->us_phone }}</div>
                                        <div>{{ $client->city }}, {{ $client->state }}</div>
                                    </div>
                                </div>
                                @endif

                                <!-- Invoice Details -->
                                <div class="mb-6">
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div>
                                            <span class="font-medium text-gray-600">Fecha de Factura:</span>
                                            <div>{{ now()->format('d/m/Y') }}</div>
                                        </div>
                                        <div>
                                            <span class="font-medium text-gray-600">Vencimiento:</span>
                                            <div>{{ now()->addDays(30)->format('d/m/Y') }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Shipments Table -->
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Destinatario</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dimensiones</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Precio</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($selectedShipmentsData as $shipment)
                                            <tr>
                                                <td class="px-4 py-3 text-sm font-mono text-blue-600 font-semibold">
                                                    {{ $shipment->unique_code ?? 'N/A' }}
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-900">
                                                    {{ $shipment->recipient->full_name ?? 'N/A' }}
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-900">
                                                    {{ $shipment->box->formatted_dimensions ?? 'N/A' }}
                                                </td>
                                                <td class="px-4 py-3 text-sm font-semibold text-green-600">
                                                    ${{ number_format($shipment->sale_price_usd, 2) }}
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Total -->
                                <div class="mt-6 pt-4 border-t border-gray-200">
                                    <div class="flex justify-between items-center">
                                        <span class="text-lg font-semibold text-gray-900">Total:</span>
                                        <span class="text-2xl font-bold text-green-600">
                                            ${{ number_format($totalAmount, 2) }}
                                        </span>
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
                <div class="flex justify-end space-x-4 mt-6 pt-4 border-t">
                           <button 
                               type="button" 
                               onclick="document.getElementById('invoicePreviewModal').classList.add('hidden')"
                               class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50"
                           >
                               Cancelar
                           </button>
                    @if($selectedClient && count($selectedShipments) > 0)
                    <button 
                        type="button"
                        wire:click="generateInvoice"
                        class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 font-medium"
                    >
                        Generar Factura
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

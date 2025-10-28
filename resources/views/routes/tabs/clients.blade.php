<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h3 class="text-lg font-medium text-gray-900">Route Clients Statistics</h3>
        <div class="text-sm text-gray-500">
            View client statistics and shipment history
        </div>
    </div>

    <!-- Route Clients -->
    <div class="bg-white border border-gray-200 rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h4 class="text-lg font-medium text-gray-900">Clients in this Route</h4>
        </div>
        <div class="p-6">
            @if($routeClients->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Client
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Contact
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Shipments
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total Value
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($routeClients as $client)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $client->full_name }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $client->email ?? 'No email' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $client->us_phone }}</div>
                                        <div class="text-sm text-gray-500">{{ $client->us_address }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <div class="flex flex-col space-y-1">
                                            <div class="font-semibold text-blue-600">
                                                {{ $client->shipments->count() }} packages
                                            </div>
                                            @if($client->shipments->count() > 0)
                                                <div class="text-xs text-gray-500">
                                                    @php
                                                        $totalBoxes = $client->shipments->count();
                                                        $totalValue = $client->shipments->sum('sale_price_usd');
                                                        $lastShipment = $client->shipments->sortByDesc('created_at')->first();
                                                    @endphp
                                                    <div class="space-y-1">
                                                        <div>📦 {{ $totalBoxes }} box{{ $totalBoxes > 1 ? 'es' : '' }}</div>
                                                        <div>💰 ${{ number_format($totalValue, 2) }}</div>
                                                        @if($lastShipment)
                                                            <div class="text-xs text-gray-400">
                                                                Last: {{ $lastShipment->created_at->format('M d') }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @else
                                                <div class="text-xs text-gray-400">No shipments yet</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        ${{ number_format($client->shipments->sum('sale_price_usd'), 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <button 
                                                onclick="viewClientDetails({{ $client->id }}, '{{ $client->full_name }}')"
                                                class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-purple-700 bg-purple-100 hover:bg-purple-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500"
                                                title="View client details"
                                            >
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                Ver
                                            </button>
                                            <button 
                                                onclick="viewClientShipments({{ $client->id }}, '{{ $client->full_name }}')"
                                                class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                                title="View shipment history"
                                            >
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                Envíos
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No clients in this route</h3>
                    <p class="mt-1 text-sm text-gray-500">No clients have been added to this route yet.</p>
                </div>
            @endif
        </div>
    </div>

        </div>


<!-- Client Details Modal -->
<div id="clientDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="bg-purple-600 text-white p-4 rounded-t-lg -m-5 mb-4 flex items-center justify-between">
                <h3 class="text-lg font-semibold" id="clientDetailsTitle">Detalles del Cliente</h3>
                <button onclick="closeClientDetailsModal()" class="text-white hover:text-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
                                            </div>
            
            <div id="clientDetailsContent" class="space-y-4">
                <!-- Content will be loaded here -->
                                            </div>
            
            <div class="flex justify-end mt-6 pt-4 border-t">
                                    <button 
                    type="button" 
                    onclick="closeClientDetailsModal()"
                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50"
                                    >
                    Cerrar
                                    </button>
            </div>
        </div>
    </div>
</div>

<!-- Client Shipments History Modal -->
<div id="clientShipmentsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="bg-blue-600 text-white p-4 rounded-t-lg -m-5 mb-4 flex items-center justify-between">
                <h3 class="text-lg font-semibold" id="clientShipmentsTitle">Client Shipment History</h3>
                <button onclick="closeClientShipmentsModal()" class="text-white hover:text-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div id="clientShipmentsContent" class="space-y-4">
                <!-- Content will be loaded here -->
            </div>
            
            <div class="flex justify-end mt-6 pt-4 border-t">
                <button 
                    type="button" 
                    onclick="closeClientShipmentsModal()"
                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50"
                >
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>

    function viewClientShipments(clientId, clientName) {
        document.getElementById('clientShipmentsTitle').textContent = `📋 ${clientName} - Shipment History`;
        document.getElementById('clientShipmentsContent').innerHTML = '<div class="text-center py-8"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div><p class="mt-2 text-gray-600">Loading shipment history...</p></div>';
        document.getElementById('clientShipmentsModal').classList.remove('hidden');

        fetch(`/routes/{{ $route->id }}/clients/${clientId}/shipments`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayClientShipments(data.shipments, data.client);
                } else {
                    document.getElementById('clientShipmentsContent').innerHTML = '<div class="text-center py-8 text-red-600">Error loading shipment history</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('clientShipmentsContent').innerHTML = '<div class="text-center py-8 text-red-600">Error loading shipment history</div>';
            });
    }

    function displayClientShipments(shipments, client) {
        const content = document.getElementById('clientShipmentsContent');
        
        if (shipments.length === 0) {
            content.innerHTML = `
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No shipments found</h3>
                    <p class="mt-1 text-sm text-gray-500">This client hasn't made any shipments in this route yet.</p>
                </div>
            `;
            return;
        }

        let totalValue = 0;
        let totalBoxes = shipments.length;

        shipments.forEach(shipment => {
            totalValue += parseFloat(shipment.sale_price_usd || 0);
        });

        content.innerHTML = `
            <div class="bg-blue-50 p-4 rounded-lg mb-6">
                <h4 class="text-lg font-semibold text-blue-900 mb-2">📊 Client Summary</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div class="bg-white p-3 rounded border">
                        <div class="font-medium text-gray-900">Total Packages</div>
                        <div class="text-2xl font-bold text-blue-600">${totalBoxes}</div>
                    </div>
                    <div class="bg-white p-3 rounded border">
                        <div class="font-medium text-gray-900">Total Value</div>
                        <div class="text-2xl font-bold text-green-600">$${totalValue.toFixed(2)}</div>
                    </div>
                    <div class="bg-white p-3 rounded border">
                        <div class="font-medium text-gray-900">Average per Package</div>
                        <div class="text-2xl font-bold text-purple-600">$${(totalValue / totalBoxes).toFixed(2)}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">📦 Shipment Details</h4>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Box Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recipient</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dimensions</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Value</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            ${shipments.map(shipment => `
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-mono text-blue-600 font-semibold">${shipment.unique_code || 'N/A'}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${shipment.service_type === 'air' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'}">
                                            ${shipment.service_type === 'air' ? '✈️ Aéreo' : '🚢 Marítimo'}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">${shipment.recipient?.full_name || 'N/A'}</div>
                                        <div class="text-sm text-gray-500">${shipment.recipient?.ni_phone || ''}</div>
                                        <div class="text-xs text-gray-400">${shipment.recipient?.ni_department || ''}, ${shipment.recipient?.ni_city || ''}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <div class="text-xs">${shipment.box ? `${shipment.box.length_in}" × ${shipment.box.width_in}" × ${shipment.box.height_in}"` : 'N/A'}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <div class="font-semibold text-green-600">$${parseFloat(shipment.sale_price_usd || 0).toFixed(2)}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStatusColor(shipment.shipment_status)}">
                                            ${getStatusIcon(shipment.shipment_status)} ${getStatusLabel(shipment.shipment_status)}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        ${new Date(shipment.created_at).toLocaleDateString()}
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }

    function getStatusColor(status) {
        const colors = {
            'por_recepcionar': 'bg-yellow-100 text-yellow-800',
            'recepcionado': 'bg-blue-100 text-blue-800',
            'dejado_almacen': 'bg-purple-100 text-purple-800',
            'en_nicaragua': 'bg-orange-100 text-orange-800',
            'entregado': 'bg-green-100 text-green-800',
            'cancelled': 'bg-red-100 text-red-800'
        };
        return colors[status] || 'bg-gray-100 text-gray-800';
    }

    function getStatusIcon(status) {
        const icons = {
            'por_recepcionar': '⏳',
            'recepcionado': '📦',
            'dejado_almacen': '🏪',
            'en_nicaragua': '🇳🇮',
            'entregado': '✅',
            'cancelled': '❌'
        };
        return icons[status] || '❓';
    }

    function getStatusLabel(status) {
        const labels = {
            'por_recepcionar': 'Por Recepcionar',
            'recepcionado': 'Recepcionado',
            'dejado_almacen': 'En Almacén',
            'en_nicaragua': 'En Nicaragua',
            'entregado': 'Entregado',
            'cancelled': 'Cancelado'
        };
        return labels[status] || status;
    }

    function closeClientShipmentsModal() {
        document.getElementById('clientShipmentsModal').classList.add('hidden');
    }

    function viewClientDetails(clientId, clientName) {
        document.getElementById('clientDetailsTitle').textContent = `👤 ${clientName} - Detalles del Cliente`;
        document.getElementById('clientDetailsContent').innerHTML = '<div class="text-center py-8"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600 mx-auto"></div><p class="mt-2 text-gray-600">Cargando detalles del cliente...</p></div>';
        document.getElementById('clientDetailsModal').classList.remove('hidden');

        fetch(`/routes/{{ $route->id }}/clients/${clientId}/shipments`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayClientDetails(data.shipments, data.client);
                } else {
                    document.getElementById('clientDetailsContent').innerHTML = '<div class="text-center py-8 text-red-600">Error cargando detalles del cliente</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('clientDetailsContent').innerHTML = '<div class="text-center py-8 text-red-600">Error cargando detalles del cliente</div>';
            });
    }

    function displayClientDetails(shipments, client) {
        const content = document.getElementById('clientDetailsContent');
        
        if (shipments.length === 0) {
            content.innerHTML = `
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No hay envíos</h3>
                    <p class="mt-1 text-sm text-gray-500">Este cliente no tiene envíos en esta ruta.</p>
                </div>
            `;
            return;
        }

        // Obtener información del destinatario del primer envío
        const firstShipment = shipments[0];
        const recipient = firstShipment.recipient;

        content.innerHTML = `
            <div class="bg-gradient-to-r from-purple-50 to-blue-50 p-6 rounded-lg mb-6">
                <h4 class="text-xl font-semibold text-purple-900 mb-4">👤 Información del Cliente</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white p-4 rounded-lg shadow-sm">
                        <h5 class="font-medium text-gray-900 mb-2">📧 Datos de Contacto</h5>
                        <div class="space-y-2 text-sm">
                            <div><span class="font-medium">Nombre:</span> ${client.full_name || 'N/A'}</div>
                            <div><span class="font-medium">Email:</span> ${client.email || 'N/A'}</div>
                            <div><span class="font-medium">Teléfono US:</span> ${client.us_phone || 'N/A'}</div>
                            <div><span class="font-medium">Dirección US:</span> ${client.us_address || 'N/A'}</div>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm">
                        <h5 class="font-medium text-gray-900 mb-2">📊 Estadísticas</h5>
                        <div class="space-y-2 text-sm">
                            <div><span class="font-medium">Total Envíos:</span> <span class="text-blue-600 font-semibold">${shipments.length}</span></div>
                            <div><span class="font-medium">Valor Total:</span> <span class="text-green-600 font-semibold">$${shipments.reduce((sum, s) => sum + parseFloat(s.sale_price_usd || 0), 0).toFixed(2)}</span></div>
                            <div><span class="font-medium">Promedio por Envío:</span> <span class="text-purple-600 font-semibold">$${(shipments.reduce((sum, s) => sum + parseFloat(s.sale_price_usd || 0), 0) / shipments.length).toFixed(2)}</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-green-50 to-teal-50 p-6 rounded-lg mb-6">
                <h4 class="text-xl font-semibold text-green-900 mb-4">🏠 Información del Destinatario en Nicaragua</h4>
                <div class="bg-white p-4 rounded-lg shadow-sm">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h5 class="font-medium text-gray-900 mb-2">👤 Datos Personales</h5>
                            <div class="space-y-2 text-sm">
                                <div><span class="font-medium">Nombre Completo:</span> ${recipient?.full_name || 'N/A'}</div>
                                <div><span class="font-medium">Teléfono:</span> ${recipient?.ni_phone || 'N/A'}</div>
                            </div>
                        </div>
                        <div>
                            <h5 class="font-medium text-gray-900 mb-2">📍 Dirección de Entrega</h5>
                            <div class="space-y-2 text-sm">
                                <div><span class="font-medium">Departamento:</span> ${recipient?.ni_department || 'N/A'}</div>
                                <div><span class="font-medium">Ciudad:</span> ${recipient?.ni_city || 'N/A'}</div>
                                <div><span class="font-medium">Dirección:</span> ${recipient?.ni_address || 'N/A'}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">📦 Historial de Envíos</h4>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Servicio</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dimensiones</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            ${shipments.map(shipment => `
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-mono text-blue-600 font-semibold">${shipment.unique_code || 'N/A'}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${shipment.service_type === 'air' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'}">
                                            ${shipment.service_type === 'air' ? '✈️ Aéreo' : '🚢 Marítimo'}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <div class="text-xs">${shipment.box ? `${shipment.box.length_in}" × ${shipment.box.width_in}" × ${shipment.box.height_in}"` : 'N/A'}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <div class="font-semibold text-green-600">$${parseFloat(shipment.sale_price_usd || 0).toFixed(2)}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStatusColor(shipment.shipment_status)}">
                                            ${getStatusIcon(shipment.shipment_status)} ${getStatusLabel(shipment.shipment_status)}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        ${new Date(shipment.created_at).toLocaleDateString()}
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }

    function closeClientDetailsModal() {
        document.getElementById('clientDetailsModal').classList.add('hidden');
    }
</script>


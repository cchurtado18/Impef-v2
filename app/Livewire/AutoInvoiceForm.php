<?php

namespace App\Livewire;

use App\Models\Client;
use App\Models\Shipment;
use App\Models\Route;
use Livewire\Component;

class AutoInvoiceForm extends Component
{
    public $selectedClient = null;
    public $selectedShipments = []; // Cambio: array para múltiples paquetes
    public $client = null;
    public $clients = [];
    public $availableShipments = [];
    public $invoice_status = 'pending';
    public $invoiceStatus = 'pending';
    
    protected $listeners = ['refreshComponent' => '$refresh'];
    
    // Método para seleccionar cliente
    public function selectClient($clientId)
    {
        \Log::info('selectClient called with ID: ' . $clientId);
        
        // Validar que el cliente existe
        $client = Client::find($clientId);
        if (!$client) {
            \Log::error('Client not found with ID: ' . $clientId);
            session()->flash('error', 'Cliente no encontrado');
            return;
        }
        
        // Actualizar propiedades
        $this->selectedClient = $clientId;
        $this->client = $client;
        $this->clientSearch = ''; // Limpiar búsqueda
        $this->filteredClients = $this->clients;
        
        \Log::info('Client found: ' . $client->full_name);
        
        // Cargar datos del cliente
        $this->loadClientData();
        $this->loadClientShipments();
        
        // Limpiar selecciones anteriores
        $this->selectedShipments = [];
        $this->clearShipmentData();
        
        \Log::info('Client selected successfully: ' . $this->selectedClient);
        
        // Mostrar mensaje de éxito
        session()->flash('success', 'Cliente seleccionado: ' . $client->full_name);
    }
    
    // Búsqueda de clientes
    public $clientSearch = '';
    public $filteredClients = [];
    
    // Fecha de la factura
    public $invoiceDate = '';
    
    // Datos del formulario
    public $sender_name = '';
    public $sender_phone = '';
    public $sender_address = '';
    public $recipient_name = '';
    public $recipient_phone = '';
    public $recipient_address = '';
    public $service_description = '';
    public $quantity = 1;
    public $unit_price = 0;
    public $tax = 0;
    public $tax_amount = 0;
    public $delivery_amount = 0; // Mantener para compatibilidad
    public $shipment_deliveries = []; // Array para delivery individual por shipment
    public $due_date = '';
    public $terms = '25 a 30 días';
    public $notes = '';

    public function mount()
    {
        $this->clients = Client::orderBy('full_name')->get();
        $this->filteredClients = $this->clients;
        $this->invoiceDate = now()->format('Y-m-d'); // Fecha actual por defecto
        $this->loadAvailableShipments();
        
        // Verificar si hay un parámetro de selección de cliente en la URL
        if (request()->has('select_client')) {
            $clientId = request()->get('select_client');
            $this->selectClient($clientId);
        }
    }

    public function updatedClientSearch()
    {
        if (empty($this->clientSearch)) {
            $this->filteredClients = $this->clients;
        } else {
            $this->filteredClients = $this->clients->filter(function ($client) {
                return stripos($client->full_name, $this->clientSearch) !== false ||
                       stripos($client->phone, $this->clientSearch) !== false ||
                       stripos($client->email, $this->clientSearch) !== false;
            });
        }
    }

    public function selectClientForInvoice($clientId)
    {
        \Log::info('selectClientForInvoice called with ID: ' . $clientId);
        
        try {
            // Validar que el cliente existe
            $client = Client::find($clientId);
            if (!$client) {
                \Log::error('Client not found with ID: ' . $clientId);
                session()->flash('error', 'Cliente no encontrado');
                return;
            }
            
            // Actualizar propiedades
            $this->selectedClient = $clientId;
            $this->client = $client;
            $this->clientSearch = ''; // Limpiar búsqueda
            $this->filteredClients = $this->clients;
            
            \Log::info('Client found: ' . $client->full_name);
            
            // Cargar datos del cliente
            $this->loadClientData();
            $this->loadClientShipments();
            
            // Limpiar selecciones anteriores
            $this->selectedShipments = [];
            $this->clearShipmentData();
            
            \Log::info('Client selected successfully: ' . $this->selectedClient);
            
            // Mostrar mensaje de éxito
            session()->flash('success', 'Cliente seleccionado: ' . $client->full_name);
            
        } catch (\Exception $e) {
            \Log::error('Error selecting client: ' . $e->getMessage());
            session()->flash('error', 'Error al seleccionar cliente: ' . $e->getMessage());
        }
    }

    public function updatedDeliveryAmount()
    {
        // Asegurar que delivery_amount siempre sea un número
        $this->delivery_amount = is_numeric($this->delivery_amount) ? (float)$this->delivery_amount : 0;
    }

    public function toggleShipmentDelivery($shipmentId)
    {
        if (!isset($this->shipment_deliveries[$shipmentId])) {
            $this->shipment_deliveries[$shipmentId] = [
                'has_delivery' => false,
                'amount' => 0
            ];
        }
        
        $this->shipment_deliveries[$shipmentId]['has_delivery'] = !$this->shipment_deliveries[$shipmentId]['has_delivery'];
        
        if (!$this->shipment_deliveries[$shipmentId]['has_delivery']) {
            $this->shipment_deliveries[$shipmentId]['amount'] = 0;
        }
    }

    public function updatedShipmentDeliveries($value, $key)
    {
        // Livewire automáticamente actualiza el array, solo necesitamos validar
        if (strpos($key, '.amount') !== false) {
            $shipmentId = str_replace('.amount', '', $key);
            if (isset($this->shipment_deliveries[$shipmentId])) {
                $this->shipment_deliveries[$shipmentId]['amount'] = is_numeric($value) ? (float)$value : 0;
            }
        }
    }

    public function getShipmentDeliveryAmount($shipmentId)
    {
        return $this->shipment_deliveries[$shipmentId]['amount'] ?? 0;
    }

    public function getShipmentHasDelivery($shipmentId)
    {
        return $this->shipment_deliveries[$shipmentId]['has_delivery'] ?? false;
    }

    public function getTotalDeliveryAmountProperty()
    {
        $total = 0;
        foreach ($this->shipment_deliveries as $delivery) {
            if ($delivery['has_delivery']) {
                $total += $delivery['amount'];
            }
        }
        return $total;
    }

    public function updatedSelectedClient()
    {
        if ($this->selectedClient) {
            $this->client = Client::find($this->selectedClient);
            $this->loadClientData();
            $this->loadClientShipments();
            
            // Debug: Log para verificar que se está ejecutando
            \Log::info('Client selected: ' . $this->selectedClient);
            if ($this->client) {
                \Log::info('Client data loaded: ' . $this->client->full_name);
            }
            
            // Forzar actualización de la vista
            $this->dispatch('$refresh');
        } else {
            $this->client = null;
            $this->availableShipments = [];
            $this->selectedShipment = null;
            $this->shipment = null;
        }
    }

    public function updatedSelectedShipment()
    {
        if ($this->selectedShipment) {
            $this->shipment = Shipment::with(['client', 'recipient', 'box', 'route'])->find($this->selectedShipment);
            $this->loadShipmentData();
        } else {
            $this->shipment = null;
        }
    }

    public function toggleShipmentSelection($shipmentId)
    {
        if (in_array($shipmentId, $this->selectedShipments)) {
            // Remover de la selección
            $this->selectedShipments = array_filter($this->selectedShipments, function($id) use ($shipmentId) {
                return $id != $shipmentId;
            });
            $this->selectedShipments = array_values($this->selectedShipments); // Reindexar array
        } else {
            // Agregar a la selección
            $this->selectedShipments[] = $shipmentId;
        }
        
        // Cargar datos del destinatario cuando se seleccionan shipments
        $this->loadMultipleShipmentsData();
        
        // Debug: Verificar que se está ejecutando
        \Log::info('toggleShipmentSelection executed, selectedShipments: ' . json_encode($this->selectedShipments));
        
        \Log::info('Selected shipments: ' . implode(',', $this->selectedShipments));
    }

    public function selectAll()
    {
        $this->selectedShipments = $this->availableShipments->pluck('id')->toArray();
        $this->loadMultipleShipmentsData();
    }

    public function selectNone()
    {
        $this->selectedShipments = [];
        $this->loadMultipleShipmentsData();
    }

    public function loadClientData()
    {
        if ($this->client) {
            $this->sender_name = $this->client->full_name;
            $this->sender_phone = $this->client->us_phone;
            $this->sender_address = $this->client->us_address ?? '';
            
            // Establecer fecha de vencimiento por defecto
            if (empty($this->due_date)) {
                $this->due_date = now()->addDays(30)->format('Y-m-d');
            }
            
            // Debug: Log para verificar que se están cargando los datos
            \Log::info('Client data loaded - Name: ' . $this->sender_name . ', Phone: ' . $this->sender_phone);
        }
    }

    public function loadClientShipments()
    {
        \Log::info('loadClientShipments called with selectedClient: ' . $this->selectedClient);
        
        if ($this->selectedClient) {
            // Buscar envíos del cliente en todas las rutas (activas y cerradas recientes)
            $allRoutes = Route::orderBy('created_at', 'desc')
                ->pluck('id')
                ->toArray();

            \Log::info('All routes found: ' . implode(', ', $allRoutes));

            // Obtener IDs de shipments ya facturados
            $invoicedShipmentIds = \DB::table('invoice_shipments')
                ->pluck('shipment_id')
                ->toArray();
            
            $this->availableShipments = Shipment::where('client_id', $this->selectedClient)
                ->whereIn('route_id', $allRoutes)
                ->whereIn('shipment_status', ['por_recepcionar', 'recepcionado', 'dejado_almacen'])
                ->where('invoiced', false) // Solo envíos no facturados
                ->whereNotIn('id', $invoicedShipmentIds) // Excluir shipments ya en facturas
                ->with(['client', 'recipient', 'box'])
                ->get();
            
            \Log::info('Available shipments loaded: ' . $this->availableShipments->count() . ' packages');
            
            // NO auto-seleccionar envíos - permitir selección manual
            $this->selectedShipments = [];
            \Log::info('Available shipments loaded: ' . $this->availableShipments->count() . ' packages');
        } else {
            $this->availableShipments = [];
            $this->selectedShipments = [];
        }
    }

    public function loadShipmentData()
    {
        if ($this->shipment) {
            // Cargar datos del receptor
            if ($this->shipment->recipient) {
                $this->recipient_name = $this->shipment->recipient->full_name;
                $this->recipient_phone = $this->shipment->recipient->ni_phone;
                $this->recipient_address = $this->shipment->recipient->ni_department . ', ' . 
                                         $this->shipment->recipient->ni_city . ', ' . 
                                         $this->shipment->recipient->ni_address;
            }

            // Cargar descripción del servicio con dimensiones de la caja
            if ($this->shipment->box) {
                $box = $this->shipment->box;
                $volume = ($box->length_in * $box->width_in * $box->height_in) / 1728; // Convertir a ft³
                $this->service_description = "Envío " . $box->code . " - Dimensiones: " . 
                                            $box->length_in . "\" × " . 
                                            $box->width_in . "\" × " . 
                                            $box->height_in . "\" (" . 
                                            number_format($volume, 2) . " ft³) - " . 
                                            ($this->shipment->recipient ? $this->shipment->recipient->ni_city : 'Destino');
            }

            // Cargar precio del envío (costo de la caja)
            $this->unit_price = $this->shipment->sale_price_usd ?? 0;
            
            // Si no hay precio en el envío, usar el precio de la caja
            if ($this->unit_price == 0 && $this->shipment->box) {
                $this->unit_price = $this->shipment->box->base_price_usd ?? 0;
            }
            
            // Agregar costo de transporte si existe
            if ($this->shipment->transport_cost > 0) {
                $this->unit_price += $this->shipment->transport_cost;
            }
            
            // Debug: Log para verificar el precio
            \Log::info('Unit price loaded: ' . $this->unit_price);
            \Log::info('Declared value: ' . ($this->shipment->declared_value ?? 0));
            \Log::info('Transport cost: ' . ($this->shipment->transport_cost ?? 0));
            $this->quantity = 1;

            // Cargar notas del envío
                // NO cargar notas automáticamente - solo si el usuario las escribe manualmente
                $this->notes = '';

            // Establecer fecha de vencimiento (30 días)
            $this->due_date = now()->addDays(30)->format('Y-m-d');
            
            // Debug: Log para verificar que se está ejecutando
            \Log::info('Shipment data loaded: ' . $this->shipment->code);
            \Log::info('Recipient: ' . $this->recipient_name . ', Price: ' . $this->unit_price);
            \Log::info('Service Description: ' . $this->service_description);
            
            // Forzar actualización de la vista
            $this->dispatch('$refresh');
        }
    }

    public function loadMultipleShipmentsData()
    {
        \Log::info('loadMultipleShipmentsData called with selectedShipments: ' . json_encode($this->selectedShipments));
        
        if (count($this->selectedShipments) > 0) {
            $shipments = Shipment::whereIn('id', $this->selectedShipments)
                ->with(['client', 'recipient', 'box', 'route'])
                ->get();

            \Log::info('Found shipments count: ' . $shipments->count());
            if ($shipments->count() > 0) {
                \Log::info('First shipment recipient: ' . ($shipments->first()->recipient ? json_encode($shipments->first()->recipient->toArray()) : 'No recipient'));
                \Log::info('First shipment box: ' . ($shipments->first()->box ? json_encode($shipments->first()->box->toArray()) : 'No box'));
            }

            if ($shipments->count() > 0) {
                // Usar el primer envío para datos del receptor (todos son del mismo cliente)
                $firstShipment = $shipments->first();
                
                // Cargar datos del receptor
                if ($firstShipment->recipient) {
                    $this->recipient_name = $firstShipment->recipient->full_name ?? 'N/A';
                    $this->recipient_phone = $firstShipment->recipient->ni_phone ?? 'N/A';
                    
                    // Construir dirección de manera más robusta
                    $addressParts = array_filter([
                        $firstShipment->recipient->ni_department,
                        $firstShipment->recipient->ni_city,
                        $firstShipment->recipient->ni_address
                    ]);
                    $this->recipient_address = !empty($addressParts) ? implode(', ', $addressParts) : 'N/A';
                } else {
                    // Si no hay recipient, usar datos por defecto
                    $this->recipient_name = 'N/A';
                    $this->recipient_phone = 'N/A';
                    $this->recipient_address = 'N/A';
                }
                
                // Debug: Log de los datos cargados
                \Log::info('Recipient data loaded:', [
                    'recipient_name' => $this->recipient_name,
                    'recipient_phone' => $this->recipient_phone,
                    'recipient_address' => $this->recipient_address,
                ]);

                // Crear descripción del servicio con múltiples paquetes
                $serviceDescriptions = [];
                $totalPrice = 0;
                
                foreach ($shipments as $shipment) {
                    if ($shipment->box) {
                        $box = $shipment->box;
                        
                        // Detectar si es envío por peso o por dimensiones
                        if ($shipment->custom_weight > 0 && $shipment->custom_weight_rate > 0) {
                            // Envío por peso (tiene custom_weight y custom_weight_rate)
                            $serviceDescriptions[] = "Envío " . $box->unique_code . " - Peso: " . 
                                                    $shipment->custom_weight . " lbs × $" . 
                                                    $shipment->custom_weight_rate . "/lb = $" . 
                                                    number_format($shipment->custom_weight * $shipment->custom_weight_rate, 2);
                        } else if ($box->length_in > 0 && $box->width_in > 0 && $box->height_in > 0) {
                            // Envío por dimensiones (tiene dimensiones válidas en la caja)
                            $volume = ($box->length_in * $box->width_in * $box->height_in) / 1728;
                            $serviceDescriptions[] = "Envío " . $box->unique_code . " - Dimensiones: " . 
                                                    $box->length_in . "\" × " . 
                                                    $box->width_in . "\" × " . 
                                                    $box->height_in . "\" (" . 
                                                    number_format($volume, 2) . " ft³)";
                        } else {
                            // Envío mixto o sin dimensiones específicas
                            $serviceDescriptions[] = "Envío " . $box->unique_code . " - Servicio especial";
                        }
                    }
                    
                    // Sumar precios
                    $shipmentPrice = $shipment->sale_price_usd ?? 0;
                    if ($shipmentPrice == 0 && $shipment->box) {
                        $shipmentPrice = $shipment->box->base_price_usd ?? 0;
                    }
                    if ($shipment->transport_cost > 0) {
                        $shipmentPrice += $shipment->transport_cost;
                    }
                    $totalPrice += $shipmentPrice;
                }
                
                $this->service_description = implode('; ', $serviceDescriptions);
                
                // Debug: Log de la descripción del servicio
                \Log::info('Service description created:', [
                    'service_description' => $this->service_description,
                    'total_price' => $totalPrice,
                ]);
                $this->unit_price = $totalPrice; // Precio total de todos los paquetes
                $this->quantity = 1; // Cantidad = 1 (una factura con múltiples paquetes)

                // NO cargar notas automáticamente - solo si el usuario las escribe manualmente
                $this->notes = '';

                // Establecer fecha de vencimiento (30 días)
                $this->due_date = now()->addDays(30)->format('Y-m-d');
                
                \Log::info('Multiple shipments loaded: ' . count($shipments) . ' packages');
                \Log::info('Total price: ' . $totalPrice);
                \Log::info('Service Description: ' . $this->service_description);
                
                // Forzar actualización de la vista
                $this->dispatch('$refresh');
            }
        }
    }

    public function loadAvailableShipments()
    {
        // Cargar todos los envíos disponibles para selección manual
        $this->shipments = Shipment::with(['client', 'recipient', 'box'])
            ->whereIn('shipment_status', ['por_recepcionar', 'recepcionado', 'dejado_almacen'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function clearShipmentData()
    {
        $this->recipient_name = '';
        $this->recipient_phone = '';
        $this->recipient_address = '';
        $this->service_description = '';
        $this->quantity = 1;
        $this->unit_price = 0;
        $this->tax_amount = 0;
        $this->delivery_amount = 0;
        $this->shipment_deliveries = [];
        $this->notes = '';
    }

    public function clearForm()
    {
        $this->selectedClient = null;
        $this->selectedShipment = null;
        $this->selectedShipments = [];
        $this->client = null;
        $this->shipment = null;
        $this->availableShipments = [];
        
        $this->sender_name = '';
        $this->sender_phone = '';
        $this->sender_address = '';
        $this->recipient_name = '';
        $this->recipient_phone = '';
        $this->recipient_address = '';
        $this->service_description = '';
        $this->quantity = 1;
        $this->unit_price = 0;
        $this->tax_amount = 0;
        $this->delivery_amount = 0;
        $this->shipment_deliveries = [];
        $this->due_date = '';
        $this->terms = '30 Days';
        $this->notes = '';
    }

    public function getSubtotalProperty()
    {
        return $this->quantity * $this->unit_price;
    }

    public function getTotalProperty()
    {
        return $this->subtotal + $this->tax_amount + $this->delivery_amount;
    }

    public function generateInvoice()
    {
        if (empty($this->selectedShipments)) {
            session()->flash('error', 'Please select at least one shipment.');
            return;
        }
        
        if (!$this->selectedClient) {
            session()->flash('error', 'Please select a client.');
            return;
        }
        
        try {
            // Cargar los shipments seleccionados con sus datos completos
            $selectedShipmentsData = \App\Models\Shipment::whereIn('id', $this->selectedShipments)
                ->with(['box', 'recipient'])
                ->get();
            
            $totalAmount = $selectedShipmentsData->sum('sale_price_usd');
            $client = \App\Models\Client::find($this->selectedClient);
            
            // Asegurar que los datos del destinatario estén cargados
            if (empty($this->recipient_name)) {
                $this->loadMultipleShipmentsData();
            }
            
            // Debug: Verificar que los datos estén cargados
            \Log::info('Invoice data before creation:', [
                'selected_shipments_count' => count($this->selectedShipments),
                'selected_shipments_ids' => $this->selectedShipments,
                'total_amount' => $totalAmount,
                'recipient_name' => $this->recipient_name,
                'recipient_phone' => $this->recipient_phone,
                'recipient_address' => $this->recipient_address,
                'sender_name' => $client->full_name ?? 'N/A',
                'sender_phone' => $client->us_phone ?? 'N/A',
                'sender_address' => $client->us_address ?? 'N/A',
                'service_description' => $this->service_description,
            ]);
            
            $invoice = \App\Models\Invoice::create([
                'client_id' => $this->selectedClient,
                'user_id' => auth()->id(),
                'shipment_id' => $this->selectedShipments[0] ?? null, // Primer shipment como referencia
                'sender_name' => $client->full_name ?? 'N/A',
                'sender_phone' => $client->us_phone ?? 'N/A',
                'sender_address' => $client->us_address ?? 'N/A',
                'recipient_name' => $this->recipient_name ?? 'N/A',
                'recipient_phone' => $this->recipient_phone ?? 'N/A',
                'recipient_address' => $this->recipient_address ?? 'N/A',
                'service_description' => 'Servicio de envío - ' . count($this->selectedShipments) . ' paquete(s)',
                'quantity' => count($this->selectedShipments),
                'unit_price' => $totalAmount,
                'invoice_number' => $this->generateShortInvoiceNumber(),
                'invoice_date' => $this->invoiceDate ? \Carbon\Carbon::parse($this->invoiceDate) : now(),
                'due_date' => now()->addDays(30),
                'subtotal' => $totalAmount,
                'tax_amount' => 0,
                'delivery_amount' => $this->totalDeliveryAmount,
                'total' => $totalAmount + $this->totalDeliveryAmount,
                'total_amount' => $totalAmount + $this->totalDeliveryAmount,
                'status' => 'draft',
                'notes' => $this->notes,
                'invoice_status' => $this->invoiceStatus,
            ]);
            
            // Asociar shipments y marcarlos como facturados
            $invoice->shipments()->attach($this->selectedShipments);
            \App\Models\Shipment::whereIn('id', $this->selectedShipments)->update(['invoiced' => true]);
            
            \Log::info('Invoice created successfully with ID: ' . $invoice->id);
            \Log::info('Attached shipments: ' . json_encode($this->selectedShipments));
            
            session()->flash('success', 'Invoice created successfully!');
            return redirect()->route('invoices.show', $invoice);
            
        } catch (\Exception $e) {
            session()->flash('error', 'Error creating invoice: ' . $e->getMessage());
        }
    }

    public function generateShortInvoiceNumber()
    {
        // Buscar el último número de factura con formato 0001, 0002, etc.
        $lastSimpleInvoice = \App\Models\Invoice::where('invoice_number', 'REGEXP', '^[0-9]{4}$')
            ->orderBy('invoice_number', 'desc')
            ->first();
        
        if ($lastSimpleInvoice) {
            // Si el formato es 4 dígitos, incrementar
            $nextNumber = (int)$lastSimpleInvoice->invoice_number + 1;
            return sprintf('%04d', $nextNumber);
        } else {
            // Si no hay facturas con formato 4 dígitos, empezar con 0001
            return '0001';
        }
    }

    public function render()
    {
        return view('livewire.auto-invoice-form');
    }
}

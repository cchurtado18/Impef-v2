<?php

namespace App\Livewire;

use App\Models\Client;
use App\Models\Recipient;
use App\Models\Route;
use App\Models\Shipment;
use Livewire\Component;

class CleanShipmentForm extends Component
{
    public $showModal = false;
    public $route;
    
    // Cliente y receptor
    public $selectedClient = null;
    public $selectedRoute = null;
    public $clients = [];
    
    // Datos del receptor
    public $recipientName = '';
    public $recipientPhone = '';
    public $recipientDepartment = '';
    public $recipientCity = '';
    public $recipientAddress = '';
    
    // Cajas
    public $boxes = [];
    public $totalPrice = 0;
    
    // Tipo de cálculo
    public $calculationType = 'dimensions'; // 'dimensions' o 'weight'
    
    // Formulario
    public $shipmentStatus = 'por_recepcionar';
    public $notes = '';
    
    protected $listeners = ['openCleanShipmentForm'];
    
    public function mount($route = null)
    {
        $this->route = $route;
        $this->loadData();
        $this->selectedRoute = $route ? $route->id : null;
    }
    
    public function loadData()
    {
        $this->clients = Client::all();
    }
    
    public function openCleanShipmentForm()
    {
        $this->resetForm();
        $this->selectedRoute = $this->route ? $this->route->id : null;
        $this->addBox(); // Agregar una caja inicial
        $this->showModal = true;
        
        // Forzar la actualización de los campos
        $this->dispatch('$refresh');
    }
    
    public function updatedSelectedClient()
    {
        // No necesitamos hacer nada especial cuando se selecciona un cliente
    }
    
    public function updatedCalculationType()
    {
        // Debug: Log the change
        \Log::info('Calculation type changed to: ' . $this->calculationType);
        
        // Recalcular el total cuando cambia el tipo de cálculo
        $this->calculateTotal();
        
        // Forzar actualización de la vista
        $this->dispatch('$refresh');
    }
    
    public function addBox()
    {
        $this->boxes[] = [
            'id' => uniqid(),
            'length' => 0,
            'width' => 0,
            'height' => 0,
            'weight' => 0,
            'weight_rate' => 0,
            'service_type' => 'air', // Default to air
            'manual_price' => 0,
            'unique_code' => $this->generateBoxUniqueCode()
        ];
        $this->calculateTotal();
    }
    
    public function generateBoxUniqueCode(): string
    {
        do {
            $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (in_array($code, array_column($this->boxes, 'unique_code')));
        
        return $code;
    }
    
    public function generateDimensionCode($length, $width, $height): string
    {
        return $length . 'x' . $width . 'x' . $height;
    }
    
    public function removeBox($index)
    {
        unset($this->boxes[$index]);
        $this->boxes = array_values($this->boxes);
        $this->calculateTotal();
    }
    
    // Livewire hook for updating nested properties
    public function updated($name, $value)
    {
        if (preg_match('/^boxes\.(\d+)\.(length|width|height|manual_price|weight|weight_rate)$/', $name, $matches)) {
            $this->calculateTotal();
        }
        
        // Si cambia el tipo de cálculo, recalcular
        if ($name === 'calculationType') {
            $this->calculateTotal();
        }
    }
    
    
    public function calculateTotal()
    {
        $total = 0;
        
        foreach ($this->boxes as $box) {
            if ($this->calculationType === 'weight') {
                // Calcular por peso: peso * costo por libra
                $weight = $box['weight'] ?? 0;
                $weightRate = $box['weight_rate'] ?? 0;
                $total += $weight * $weightRate;
            } else {
                // Calcular por precio manual (dimensiones)
                $total += $box['manual_price'] ?? 0;
            }
        }
        
        $this->totalPrice = $total;
    }
    
    public function saveShipment()
    {
        $validationRules = [
            'selectedClient' => 'required|exists:clients,id',
            'selectedRoute' => 'required|exists:routes,id',
            'recipientName' => 'required|string|max:255',
            'recipientPhone' => 'required|string|max:20',
            'recipientDepartment' => 'required|string|max:100',
            'recipientCity' => 'required|string|max:100',
            'recipientAddress' => 'required|string|max:500',
            'boxes' => 'required|array|min:1',
            'boxes.*.service_type' => 'required|in:air,maritime',
        ];

        if ($this->calculationType === 'dimensions') {
            $validationRules['boxes.*.length'] = 'required|numeric|min:0.1';
            $validationRules['boxes.*.width'] = 'required|numeric|min:0.1';
            $validationRules['boxes.*.height'] = 'required|numeric|min:0.1';
            $validationRules['boxes.*.manual_price'] = 'required|numeric|min:0';
        } else {
            $validationRules['boxes.*.weight'] = 'required|numeric|min:0.1';
            $validationRules['boxes.*.weight_rate'] = 'required|numeric|min:0.01';
        }

        $this->validate($validationRules);
        
        // Crear el receptor primero
        $recipient = Recipient::create([
            'client_id' => $this->selectedClient,
            'full_name' => $this->recipientName,
            'ni_phone' => $this->recipientPhone,
            'ni_department' => $this->recipientDepartment,
            'ni_city' => $this->recipientCity,
            'ni_address' => $this->recipientAddress,
        ]);
        
        // Crear envíos individuales para cada caja
        foreach ($this->boxes as $boxData) {
            if ($this->calculationType === 'dimensions') {
                // Crear la caja con dimensiones
                $box = \App\Models\Box::create([
                    'length_in' => (float) $boxData['length'],
                    'width_in' => (float) $boxData['width'],
                    'height_in' => (float) $boxData['height'],
                    'base_price_usd' => (float) $boxData['manual_price'],
                    'code' => $this->generateDimensionCode($boxData['length'], $boxData['width'], $boxData['height']),
                    'unique_code' => $boxData['unique_code'],
                    'active' => true,
                ]);
                
                $salePrice = (float) $boxData['manual_price'];
            } else {
                // Crear la caja con peso (dimensiones por defecto)
                $box = \App\Models\Box::create([
                    'length_in' => 0,
                    'width_in' => 0,
                    'height_in' => 0,
                    'base_price_usd' => (float) ($boxData['weight'] * $boxData['weight_rate']),
                    'code' => 'WEIGHT',
                    'unique_code' => $boxData['unique_code'],
                    'active' => true,
                ]);
                
                $salePrice = (float) ($boxData['weight'] * $boxData['weight_rate']);
            }
            
            // Crear el shipment
            Shipment::create([
                'client_id' => $this->selectedClient,
                'recipient_id' => $recipient->id,
                'route_id' => $this->selectedRoute,
                'box_id' => $box->id,
                'sale_price_usd' => $salePrice,
                'shipment_status' => $this->shipmentStatus,
                'service_type' => $boxData['service_type'],
                'notes' => $this->notes,
                'custom_length' => $this->calculationType === 'dimensions' ? (float) $boxData['length'] : 0,
                'custom_width' => $this->calculationType === 'dimensions' ? (float) $boxData['width'] : 0,
                'custom_height' => $this->calculationType === 'dimensions' ? (float) $boxData['height'] : 0,
                'custom_weight' => $this->calculationType === 'weight' ? (float) $boxData['weight'] : null,
                'custom_weight_rate' => $this->calculationType === 'weight' ? (float) $boxData['weight_rate'] : null,
                'manual_price' => $this->calculationType === 'dimensions' ? (float) $boxData['manual_price'] : 0,
                'price_mode' => 'manual',
                'unique_code' => $boxData['unique_code'],
            ]);
        }
        
        // Actualizar el cliente para asignarlo a la ruta si no está ya asignado
        $client = \App\Models\Client::find($this->selectedClient);
        if ($client && !$client->route_id) {
            $client->update(['route_id' => $this->selectedRoute]);
        }
        
        $this->showModal = false;
        $this->resetForm();
        
        $this->dispatch('shipmentSaved');
        session()->flash('message', 'Envío creado correctamente.');
    }
    
    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }
    
    public function resetForm()
    {
        $this->selectedClient = null;
        $this->selectedRoute = null;
        $this->recipientName = '';
        $this->recipientPhone = '';
        $this->recipientDepartment = '';
        $this->recipientCity = '';
        $this->recipientAddress = '';
        $this->boxes = [];
        $this->totalPrice = 0;
        $this->shipmentStatus = 'por_recepcionar';
        $this->notes = '';
    }
    
    public function render()
    {
        return view('livewire.clean-shipment-form');
    }
}

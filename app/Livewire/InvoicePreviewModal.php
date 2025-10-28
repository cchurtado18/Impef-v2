<?php

namespace App\Livewire;

use App\Models\Client;
use App\Models\Shipment;
use Livewire\Component;

class InvoicePreviewModal extends Component
{
    public $selectedClient = null;
    public $selectedShipments = [];
    public $clients = [];
    public $shipments = [];
    public $totalAmount = 0;
    public $notes = '';
    
    public function mount()
    {
        $this->clients = Client::all();
    }
    
    
    public function updatedSelectedClient()
    {
        if ($this->selectedClient) {
            $this->shipments = Shipment::where('client_id', $this->selectedClient)
                ->where('invoiced', false)
                ->with(['recipient', 'box', 'route'])
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $this->shipments = collect();
        }
        $this->selectedShipments = [];
        $this->calculateTotal();
    }
    
    public function toggleShipment($shipmentId)
    {
        if (in_array($shipmentId, $this->selectedShipments)) {
            $this->selectedShipments = array_diff($this->selectedShipments, [$shipmentId]);
        } else {
            $this->selectedShipments[] = $shipmentId;
        }
        $this->calculateTotal();
    }
    
    public function selectAll()
    {
        $this->selectedShipments = $this->shipments->pluck('id')->toArray();
        $this->calculateTotal();
    }
    
    public function selectNone()
    {
        $this->selectedShipments = [];
        $this->calculateTotal();
    }
    
    public function calculateTotal()
    {
        $this->totalAmount = 0;
        foreach ($this->selectedShipments as $shipmentId) {
            $shipment = $this->shipments->find($shipmentId);
            if ($shipment) {
                $this->totalAmount += $shipment->sale_price_usd;
            }
        }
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
        
        // Redirect to invoice creation with selected data
        $shipmentIds = implode(',', $this->selectedShipments);
        return redirect()->route('invoices.create', [
            'client_id' => $this->selectedClient,
            'shipment_ids' => $shipmentIds,
            'notes' => $this->notes
        ]);
    }
    
    
    public function resetForm()
    {
        $this->selectedClient = null;
        $this->selectedShipments = [];
        $this->shipments = collect();
        $this->totalAmount = 0;
        $this->notes = '';
    }
    
    public function render()
    {
        return view('livewire.invoice-preview-modal');
    }
}

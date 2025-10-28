<?php

namespace App\Http\Controllers;

use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RouteManagementController extends Controller
{
    public function index()
    {
        $routes = Route::with(['shipments', 'routeExpenses'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        $activeRoute = Route::where('is_active', true)->first();
        
        return view('routes.management', compact('routes', 'activeRoute'));
    }
    
    public function show(Route $route, Request $request)
    {
        $activeTab = $request->get('tab', 'overview');
        
        // Inicializar variables por defecto
        $shipments = collect();
        $expenses = collect();
        $projections = collect();
        $routeClients = collect();
        
        // Cargar datos según el tab activo
        switch ($activeTab) {
            case 'overview':
                $route->load(['shipments.client', 'routeExpenses']);
                $recentShipments = $route->shipments()
                    ->with('client')
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();
                break;
            case 'clients':
                // Cargar clientes únicos que tienen shipments en esta ruta
                $routeClients = $route->shipments()
                    ->with(['client', 'recipient', 'box'])
                    ->get()
                    ->groupBy('client_id')
                    ->map(function ($shipments) {
                        $client = $shipments->first()->client;
                        $client->shipments = $shipments;
                        return $client;
                    });
                break;
            case 'shipments':
                $route->load(['shipments.client', 'shipments.recipient']);
                break;
            case 'expenses':
                $route->load('routeExpenses');
                break;
            case 'reports':
                $route->load(['shipments.client', 'routeExpenses']);
                $shipments = $route->shipments()->with('client')->get();
                $expenses = $route->routeExpenses;
                $projections = collect(); // Por ahora vacío, se puede implementar después
                break;
        }
        
        return view('routes.dashboard', compact('route', 'activeTab', 'shipments', 'expenses', 'projections', 'routeClients'));
    }
    
    public function store(Request $request)
    {
        try {
            $request->validate([
                'month' => 'required|string|max:255',
                'responsible' => 'required|string|max:255',
                'states' => 'required|string',
            ]);
            
            // Desactivar todas las rutas activas
            Route::where('is_active', true)->update(['is_active' => false]);
            
            // Convertir states string a array para almacenar
            $statesArray = explode(',', $request->states);
            
            $route = Route::create([
                'month' => $request->month,
                'responsible' => $request->responsible,
                'states' => $statesArray,
                'status' => 'collecting',
                'is_active' => true,
            ]);
            
            \Log::info('Route created successfully', ['route_id' => $route->id, 'month' => $route->month]);
            
            return redirect()->route('routes.management.index')
                ->with('success', 'Route created successfully.');
                
        } catch (\Exception $e) {
            \Log::error('Error creating route', ['error' => $e->getMessage(), 'request' => $request->all()]);
            return redirect()->back()
                ->with('error', 'Error creating route: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    public function update(Request $request, Route $route)
    {
        $request->validate([
            'month' => 'required|string|max:255',
            'responsible' => 'required|string|max:255',
            'states' => 'required|string',
            'route_start_date' => 'required|date',
            'route_end_date' => 'required|date|after:route_start_date',
            'collection_start_at' => 'required|date',
            'cutoff_at' => 'required|date',
            'departure_at' => 'required|date',
            'arrival_at' => 'required|date',
            'total_budget' => 'nullable|numeric|min:0',
        ]);
        
        $route->update($request->all());
        
        return redirect()->route('routes.management.index')
            ->with('success', 'Route updated successfully.');
    }
    
    public function destroy(Route $route)
    {
        if ($route->shipments()->count() > 0 || $route->routeExpenses()->count() > 0) {
            return redirect()->route('routes.management.index')
                ->with('error', 'Cannot delete route with shipments or expenses.');
        }
        
        $route->delete();
        
        return redirect()->route('routes.management.index')
            ->with('success', 'Route deleted successfully.');
    }
    
    public function activate(Route $route)
    {
        // Desactivar todas las rutas activas
        Route::where('is_active', true)->update(['is_active' => false]);
        
        $route->update([
            'is_active' => true,
            'status' => 'active'
        ]);
        
        return redirect()->route('routes.management.index')
            ->with('success', 'Route activated successfully.');
    }
    
    public function reopen(Route $route)
    {
        $route->update(['status' => 'active']);
        
        return redirect()->route('routes.management.index')
            ->with('success', 'Route reopened successfully.');
    }
    
    public function close(Route $route)
    {
        if ($route->status === 'closed') {
            return redirect()->route('routes.management.index')
                ->with('error', 'Route is already closed.');
        }
        
        if ($route->status === 'archived') {
            return redirect()->route('routes.management.index')
                ->with('error', 'Cannot close archived route.');
        }
        
        try {
            $route->update([
                'status' => 'closed',
                'is_active' => false
            ]);
            
            return redirect()->route('routes.management.index')
                ->with('success', 'Route closed successfully.');
        } catch (\Exception $e) {
            return redirect()->route('routes.management.index')
                ->with('error', 'Error closing route: ' . $e->getMessage());
        }
    }
    
    public function archive(Route $route)
    {
        if ($route->status !== 'closed') {
            return redirect()->route('routes.management.index')
                ->with('error', 'Only closed routes can be archived.');
        }
        
        $route->update(['status' => 'archived']);
        
        return redirect()->route('routes.management.index')
            ->with('success', 'Route archived successfully.');
    }
    
    public function getClientShipments(Route $route, $clientId)
    {
        try {
            $client = \App\Models\Client::findOrFail($clientId);
            
            $shipments = $route->shipments()
                ->where('client_id', $clientId)
                ->with(['client', 'recipient', 'box'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            // Debug: Log shipment data
            \Log::info('Client shipments data:', [
                'client_id' => $clientId,
                'shipments_count' => $shipments->count(),
                'first_shipment_box' => $shipments->first() ? $shipments->first()->box : null
            ]);
            
            return response()->json([
                'success' => true,
                'shipments' => $shipments,
                'client' => $client
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading client shipments: ' . $e->getMessage()
            ], 500);
        }
    }
}
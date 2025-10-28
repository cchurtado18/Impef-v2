<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Route Management') }}
            </h2>
            <button 
                onclick="openCreateRouteModal()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg text-sm font-semibold transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105"
            >
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Create New Route
            </button>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Route Selector -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Active Route</h3>
                        @if($activeRoute)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Active
                            </span>
                        @endif
                    </div>
                    
                    @if($activeRoute)
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-lg font-semibold text-green-900">
                                        {{ $activeRoute->month }} - {{ $activeRoute->responsible }}
                                    </h4>
                                    <p class="text-sm text-green-700 mt-1">
                                        {{ $activeRoute->formatted_states }}
                                    </p>
                                    <p class="text-xs text-green-600 mt-2">
                                        Status: <span class="font-medium">{{ ucfirst($activeRoute->status) }}</span>
                                    </p>
                                </div>
                                <div class="flex space-x-2">
                                    <a 
                                        href="{{ route('routes.management.show', $activeRoute) }}"
                                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-150"
                                    >
                                        Manage Route
                                    </a>
                                    @if($activeRoute->status !== 'closed')
                                        <form method="POST" action="{{ route('routes.management.close', $activeRoute) }}" class="inline">
                                            @csrf
                                            <button 
                                                type="submit"
                                                onclick="return confirm('Are you sure you want to close this route?')"
                                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-150"
                                            >
                                                Close Route
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-yellow-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                <p class="text-yellow-800">No active route found. Create a new route to get started.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Routes List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">All Routes</h3>
                        <button 
                            onclick="openCreateRouteModal()"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-150"
                        >
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Route
                        </button>
                    </div>
                    
                    @if($routes->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Route
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Shipments
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Expenses
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Created
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($routes as $route)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div>
                                                        <div class="text-sm font-medium text-gray-900">
                                                            {{ $route->month }} - {{ $route->responsible }}
                                                        </div>
                                                        <div class="text-sm text-gray-500">
                                                            {{ $route->formatted_states }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($route->is_active)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        Active
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        {{ ucfirst($route->status) }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $route->shipments_count ?? $route->shipments->count() }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                ${{ number_format($route->routeExpenses->sum('amount_usd'), 2) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $route->created_at->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex flex-wrap gap-2">
                                                    <!-- View Button -->
                                                    <a 
                                                        href="{{ route('routes.management.show', $route) }}"
                                                        class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                                    >
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                        </svg>
                                                        View
                                                    </a>

                                                    <!-- Edit Button -->
                                                    <button 
                                                        onclick="openEditRouteModal({{ $route->id }}, '{{ $route->month }}', '{{ $route->responsible }}', '{{ $route->formatted_states }}')"
                                                        class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-yellow-700 bg-yellow-100 hover:bg-yellow-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500"
                                                    >
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                        </svg>
                                                        Edit
                                                    </button>

                                                    <!-- Activate Button -->
                                                    @if(!$route->is_active && $route->status !== 'closed')
                                                        <form method="POST" action="{{ route('routes.management.activate', $route) }}" class="inline">
                                                            @csrf
                                                            <button 
                                                                type="submit"
                                                                class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-green-700 bg-green-100 hover:bg-green-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
                                                            >
                                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                                </svg>
                                                                Activate
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <!-- Close Route Button -->
                                                    @if($route->is_active && $route->status !== 'closed')
                                                        <form method="POST" action="{{ route('routes.management.close', $route) }}" class="inline">
                                                            @csrf
                                                            <button 
                                                                type="submit"
                                                                onclick="return confirm('Are you sure you want to close this route? This action cannot be undone.')"
                                                                class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-orange-700 bg-orange-100 hover:bg-orange-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500"
                                                            >
                                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                                </svg>
                                                                Close Route
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <!-- Reopen Button -->
                                                    @if($route->status === 'closed')
                                                        <form method="POST" action="{{ route('routes.management.reopen', $route) }}" class="inline">
                                                            @csrf
                                                            <button 
                                                                type="submit"
                                                                class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-purple-700 bg-purple-100 hover:bg-purple-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500"
                                                            >
                                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                                                </svg>
                                                                Reopen
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <!-- Delete Button -->
                                                    @if($route->shipments->count() === 0 && $route->routeExpenses->count() === 0)
                                                        <form method="POST" action="{{ route('routes.management.destroy', $route) }}" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button 
                                                                type="submit"
                                                                onclick="return confirm('Are you sure you want to delete this route? This action cannot be undone.')"
                                                                class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                                                            >
                                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                                </svg>
                                                                Delete
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4">
                            {{ $routes->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No routes</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating a new route.</p>
                            <div class="mt-6">
                                <button 
                                    onclick="openCreateRouteModal()"
                                    class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700"
                                >
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Create Route
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Create Route Modal -->
    <div id="createRouteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-2xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="bg-green-600 text-white p-4 rounded-t-lg -m-5 mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Create New Route</h3>
                    <button onclick="closeCreateRouteModal()" class="text-white hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form method="POST" action="{{ route('routes.management.store') }}" id="createRouteForm">
                    @csrf
                    <div class="space-y-6">
                        <!-- Basic Information Section -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-blue-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Basic Information
                            </h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Month *</label>
                                <input 
                                    type="month" 
                                    name="month" 
                                    required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    value="{{ now()->format('Y-m') }}"
                                >
                            </div>
                            <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Responsible Person *</label>
                                    <select 
                                    name="responsible" 
                                    required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    >
                                        <option value="">Select responsible person...</option>
                                        <option value="Francisco">Francisco</option>
                                        <option value="Elmer">Elmer</option>
                                        <option value="Geovanni">Geovanni</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- States Selection Section -->
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-green-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Collection States
                            </h4>
                            
                            <!-- Quick Selection Buttons -->
                            <div class="mb-4">
                                <div class="flex flex-wrap gap-2 mb-3">
                                    <button type="button" onclick="selectAllStates()" 
                                            class="px-3 py-1 bg-blue-100 text-blue-700 text-sm rounded-md hover:bg-blue-200 transition-colors">
                                        Select All
                                    </button>
                                    <button type="button" onclick="clearAllStates()" 
                                            class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200 transition-colors">
                                        Clear All
                                    </button>
                                    <button type="button" onclick="selectEastCoast()" 
                                            class="px-3 py-1 bg-green-100 text-green-700 text-sm rounded-md hover:bg-green-200 transition-colors">
                                        East Coast
                                    </button>
                                    <button type="button" onclick="selectWestCoast()" 
                                            class="px-3 py-1 bg-purple-100 text-purple-700 text-sm rounded-md hover:bg-purple-200 transition-colors">
                                        West Coast
                                    </button>
                                </div>
                                
                                <!-- Selected States Counter -->
                                <div class="text-sm text-gray-600 mb-3">
                                    <span class="font-medium" id="selectedCount">0</span> states selected
                                </div>
                            </div>

                            <!-- States Grid -->
                            <div class="max-h-60 overflow-y-auto border border-gray-300 rounded-lg p-3 bg-white">
                                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2" id="statesGrid">
                                    <!-- States will be populated by JavaScript -->
                                </div>
                            </div>
                            
                            <!-- Hidden input for selected states -->
                            <input type="hidden" name="states" id="selectedStatesInput" required>
                        </div>
                        
                        <!-- Schedule Section -->
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-purple-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Route Schedule
                            </h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Collection Start *</label>
                                <input 
                                    type="datetime-local" 
                                    name="collection_start_at" 
                                    required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                >
                            </div>
                            <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Cutoff Date *</label>
                                <input 
                                    type="datetime-local" 
                                    name="cutoff_at" 
                                    required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                >
                            </div>
                            <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Departure Date *</label>
                                <input 
                                    type="datetime-local" 
                                    name="departure_at" 
                                    required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                    >
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                            <button 
                                type="button" 
                                onclick="closeCreateRouteModal()"
                                class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors"
                            >
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Cancel
                            </button>
                            <button 
                                type="submit"
                                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors shadow-sm"
                            >
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Create Route
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Route Modal -->
    <div id="editRouteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-2xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="bg-yellow-600 text-white p-4 rounded-t-lg -m-5 mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Edit Route</h3>
                    <button onclick="closeEditRouteModal()" class="text-white hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form id="editRouteForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-6">
                        <!-- Basic Information -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Month*</label>
                                    <input 
                                        type="text" 
                                        name="month" 
                                        id="editMonth"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500"
                                        placeholder="e.g., 2025-10"
                                        required
                                    >
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Responsible*</label>
                                    <select 
                                        name="responsible" 
                                        id="editResponsible"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500"
                                        required
                                    >
                                        <option value="">Select responsible...</option>
                                        <option value="Francisco">Francisco</option>
                                        <option value="Elmer">Elmer</option>
                                        <option value="Carlos">Carlos</option>
                                        <option value="Maria">Maria</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Collection States -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium text-gray-900 mb-4">Collection States</h4>
                            <p class="text-sm text-gray-600 mb-4">Select the states where packages will be collected</p>
                            
                            <div class="flex flex-wrap gap-2 mb-4">
                                <button type="button" onclick="selectAllStates()" class="px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">Select All</button>
                                <button type="button" onclick="clearAllStates()" class="px-3 py-1 bg-gray-600 text-white text-sm rounded hover:bg-gray-700">Clear All</button>
                                <button type="button" onclick="selectEastCoast()" class="px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700">East Coast</button>
                                <button type="button" onclick="selectWestCoast()" class="px-3 py-1 bg-purple-600 text-white text-sm rounded hover:bg-purple-700">West Coast</button>
                            </div>
                            
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-2" id="editStatesContainer">
                                <!-- States will be populated here -->
                            </div>
                            
                            <div class="mt-4">
                                <p class="text-sm text-gray-600">
                                    Selected: <span id="editSelectedCount" class="font-medium text-blue-600">0</span> states
                                </p>
                                <input type="hidden" name="states" id="editSelectedStatesInput" required>
                            </div>
                        </div>

                        <!-- Route Schedule -->
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h4 class="text-lg font-medium text-gray-900 mb-4">Route Schedule</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Collection Start*</label>
                                    <input 
                                        type="datetime-local" 
                                        name="collection_start_at" 
                                        id="editCollectionStart"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500"
                                        required
                                    >
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Cutoff Date*</label>
                                    <input 
                                        type="datetime-local" 
                                        name="cutoff_at" 
                                        id="editCutoff"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500"
                                        required
                                    >
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Departure*</label>
                                    <input 
                                        type="datetime-local" 
                                        name="departure_at" 
                                        id="editDeparture"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500"
                                        required
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-4 mt-6 pt-4 border-t">
                        <button 
                            type="button" 
                            onclick="closeEditRouteModal()"
                            class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors"
                        >
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Cancel
                        </button>
                        <button 
                            type="submit"
                            class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 transition-colors"
                        >
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Update Route
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Modal functions
        function openCreateRouteModal() {
            document.getElementById('createRouteModal').classList.remove('hidden');
            initializeStates();
        }

        function closeCreateRouteModal() {
            document.getElementById('createRouteModal').classList.add('hidden');
        }

        // Edit modal functions
        function openEditRouteModal(routeId, month, responsible, states) {
            document.getElementById('editRouteModal').classList.remove('hidden');
            
            // Set form action
            document.getElementById('editRouteForm').action = `/routes/management/${routeId}`;
            
            // Populate form fields
            document.getElementById('editMonth').value = month;
            document.getElementById('editResponsible').value = responsible;
            
            // Initialize states for edit modal
            initializeEditStates(states);
        }

        function closeEditRouteModal() {
            document.getElementById('editRouteModal').classList.add('hidden');
        }

        // States data
        const usStates = {
            'AL': 'Alabama', 'AK': 'Alaska', 'AZ': 'Arizona', 'AR': 'Arkansas', 'CA': 'California',
            'CO': 'Colorado', 'CT': 'Connecticut', 'DE': 'Delaware', 'FL': 'Florida', 'GA': 'Georgia',
            'HI': 'Hawaii', 'ID': 'Idaho', 'IL': 'Illinois', 'IN': 'Indiana', 'IA': 'Iowa',
            'KS': 'Kansas', 'KY': 'Kentucky', 'LA': 'Louisiana', 'ME': 'Maine', 'MD': 'Maryland',
            'MA': 'Massachusetts', 'MI': 'Michigan', 'MN': 'Minnesota', 'MS': 'Mississippi', 'MO': 'Missouri',
            'MT': 'Montana', 'NE': 'Nebraska', 'NV': 'Nevada', 'NH': 'New Hampshire', 'NJ': 'New Jersey',
            'NM': 'New Mexico', 'NY': 'New York', 'NC': 'North Carolina', 'ND': 'North Dakota', 'OH': 'Ohio',
            'OK': 'Oklahoma', 'OR': 'Oregon', 'PA': 'Pennsylvania', 'RI': 'Rhode Island', 'SC': 'South Carolina',
            'SD': 'South Dakota', 'TN': 'Tennessee', 'TX': 'Texas', 'UT': 'Utah', 'VT': 'Vermont',
            'VA': 'Virginia', 'WA': 'Washington', 'WV': 'West Virginia', 'WI': 'Wisconsin', 'WY': 'Wyoming'
        };

        let selectedStates = [];

        function initializeStates() {
            const statesGrid = document.getElementById('statesGrid');
            statesGrid.innerHTML = '';

            Object.entries(usStates).forEach(([code, name]) => {
                const stateElement = document.createElement('label');
                stateElement.className = 'flex items-center space-x-2 text-sm p-2 rounded hover:bg-gray-50 cursor-pointer transition-colors';
                stateElement.innerHTML = `
                    <input type="checkbox" 
                           value="${code}" 
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                           onchange="toggleState('${code}')">
                    <span class="flex-1">${name}</span>
                `;
                statesGrid.appendChild(stateElement);
            });
            
            updateSelectedCount();
        }

        function initializeEditStates(statesString) {
            const statesGrid = document.getElementById('editStatesContainer');
            statesGrid.innerHTML = '';
            
            // Parse states string (assuming it's comma-separated)
            const currentStates = statesString ? statesString.split(', ') : [];
            
            Object.entries(usStates).forEach(([code, name]) => {
                const stateElement = document.createElement('label');
                stateElement.className = 'flex items-center space-x-2 text-sm p-2 rounded hover:bg-gray-50 cursor-pointer transition-colors';
                const isChecked = currentStates.includes(name);
                stateElement.innerHTML = `
                    <input type="checkbox" 
                           value="${code}" 
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                           onchange="toggleEditState('${code}')"
                           ${isChecked ? 'checked' : ''}>
                    <span class="flex-1">${name}</span>
                `;
                if (isChecked) {
                    stateElement.classList.add('bg-blue-50', 'border', 'border-blue-200');
                }
                statesGrid.appendChild(stateElement);
            });
            
            // Initialize selected states for edit modal
            selectedStates = currentStates.map(stateName => {
                const entry = Object.entries(usStates).find(([code, name]) => name === stateName);
                return entry ? entry[0] : null;
            }).filter(Boolean);
            
            updateEditSelectedCount();
        }

        function toggleState(stateCode) {
            const checkbox = document.querySelector(`input[value="${stateCode}"]`);
            const stateElement = checkbox.closest('label');
            
            if (checkbox.checked) {
                if (!selectedStates.includes(stateCode)) {
                    selectedStates.push(stateCode);
                }
                stateElement.classList.add('bg-blue-50', 'border', 'border-blue-200');
            } else {
                selectedStates = selectedStates.filter(code => code !== stateCode);
                stateElement.classList.remove('bg-blue-50', 'border', 'border-blue-200');
            }
            
            updateSelectedCount();
            updateHiddenInput();
        }

        function toggleEditState(stateCode) {
            const checkbox = document.querySelector(`#editStatesContainer input[value="${stateCode}"]`);
            const stateElement = checkbox.closest('label');
            
            if (checkbox.checked) {
                if (!selectedStates.includes(stateCode)) {
                    selectedStates.push(stateCode);
                }
                stateElement.classList.add('bg-blue-50', 'border', 'border-blue-200');
            } else {
                selectedStates = selectedStates.filter(code => code !== stateCode);
                stateElement.classList.remove('bg-blue-50', 'border', 'border-blue-200');
            }
            
            updateEditSelectedCount();
            updateEditHiddenInput();
        }

        function updateSelectedCount() {
            document.getElementById('selectedCount').textContent = selectedStates.length;
        }

        function updateHiddenInput() {
            document.getElementById('selectedStatesInput').value = selectedStates.join(',');
        }

        function updateEditSelectedCount() {
            document.getElementById('editSelectedCount').textContent = selectedStates.length;
        }

        function updateEditHiddenInput() {
            document.getElementById('editSelectedStatesInput').value = selectedStates.join(',');
        }

        function selectAllStates() {
            selectedStates = Object.keys(usStates);
            document.querySelectorAll('#statesGrid input[type="checkbox"]').forEach(checkbox => {
                checkbox.checked = true;
                checkbox.closest('label').classList.add('bg-blue-50', 'border', 'border-blue-200');
            });
            updateSelectedCount();
            updateHiddenInput();
        }

        function clearAllStates() {
            selectedStates = [];
            document.querySelectorAll('#statesGrid input[type="checkbox"]').forEach(checkbox => {
                checkbox.checked = false;
                checkbox.closest('label').classList.remove('bg-blue-50', 'border', 'border-blue-200');
            });
            updateSelectedCount();
            updateHiddenInput();
        }

        function selectEastCoast() {
            const eastCoastStates = ['ME', 'NH', 'VT', 'MA', 'RI', 'CT', 'NY', 'NJ', 'PA', 'DE', 'MD', 'VA', 'WV', 'NC', 'SC', 'GA', 'FL'];
            eastCoastStates.forEach(stateCode => {
                if (!selectedStates.includes(stateCode)) {
                    selectedStates.push(stateCode);
                }
                const checkbox = document.querySelector(`input[value="${stateCode}"]`);
                if (checkbox) {
                    checkbox.checked = true;
                    checkbox.closest('label').classList.add('bg-blue-50', 'border', 'border-blue-200');
                }
            });
            updateSelectedCount();
            updateHiddenInput();
        }

        function selectWestCoast() {
            const westCoastStates = ['WA', 'OR', 'CA', 'NV', 'AZ', 'UT', 'CO', 'NM', 'WY', 'MT', 'ID'];
            westCoastStates.forEach(stateCode => {
                if (!selectedStates.includes(stateCode)) {
                    selectedStates.push(stateCode);
                }
                const checkbox = document.querySelector(`input[value="${stateCode}"]`);
                if (checkbox) {
                    checkbox.checked = true;
                    checkbox.closest('label').classList.add('bg-blue-50', 'border', 'border-blue-200');
                }
            });
            updateSelectedCount();
            updateHiddenInput();
        }

        // Form validation
        document.getElementById('createRouteForm').addEventListener('submit', function(e) {
            if (selectedStates.length === 0) {
                e.preventDefault();
                alert('Please select at least one state for the route.');
                return false;
            }
            
            // Debug: mostrar datos que se van a enviar
            console.log('Form data:', {
                month: document.querySelector('input[name="month"]').value,
                responsible: document.querySelector('select[name="responsible"]').value,
                states: document.getElementById('selectedStatesInput').value,
                collection_start_at: document.querySelector('input[name="collection_start_at"]').value,
                cutoff_at: document.querySelector('input[name="cutoff_at"]').value,
                departure_at: document.querySelector('input[name="departure_at"]').value
            });
        });
    </script>
</x-app-layout>


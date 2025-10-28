<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $route->month }} - {{ $route->responsible }}
                </h2>
                <p class="text-sm text-gray-600 mt-1">{{ $route->formatted_states }}</p>
            </div>
            <div class="flex space-x-2">
                <a 
                    href="{{ route('routes.management.index') }}"
                    class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-150"
                >
                    Back to Routes
                </a>
                @if($route->status !== 'closed')
                    <form method="POST" action="{{ route('routes.management.close', $route) }}" class="inline">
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
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Route Status Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-blue-600">Status</p>
                                    <p class="text-lg font-semibold text-blue-900">{{ ucfirst($route->status) }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-green-600">Shipments</p>
                                    <p class="text-lg font-semibold text-green-900">{{ $route->shipments->count() }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-yellow-600">Expenses</p>
                                    <p class="text-lg font-semibold text-yellow-900">${{ number_format($route->routeExpenses->sum('amount_usd'), 2) }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-purple-600">Revenue</p>
                                    <p class="text-lg font-semibold text-purple-900">${{ number_format($route->shipments->sum('sale_price_usd'), 2) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                        <a 
                            href="{{ route('routes.management.show', ['route' => $route, 'tab' => 'overview']) }}"
                            class="tab-link {{ $activeTab === 'overview' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
                        >
                            Overview
                        </a>
                        <a 
                            href="{{ route('routes.management.show', ['route' => $route, 'tab' => 'clients']) }}"
                            class="tab-link {{ $activeTab === 'clients' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
                        >
                            Clients
                        </a>
                        <a 
                            href="{{ route('routes.management.show', ['route' => $route, 'tab' => 'shipments']) }}"
                            class="tab-link {{ $activeTab === 'shipments' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
                        >
                            Shipments
                        </a>
                        <a 
                            href="{{ route('routes.management.show', ['route' => $route, 'tab' => 'expenses']) }}"
                            class="tab-link {{ $activeTab === 'expenses' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
                        >
                            Expenses
                        </a>
                        <a 
                            href="{{ route('routes.management.show', ['route' => $route, 'tab' => 'reports']) }}"
                            class="tab-link {{ $activeTab === 'reports' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
                        >
                            Reports
                        </a>
                        <a 
                            href="{{ route('routes.management.show', ['route' => $route, 'tab' => 'settings']) }}"
                            class="tab-link {{ $activeTab === 'settings' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
                        >
                            Settings
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @switch($activeTab)
                        @case('overview')
                            @include('routes.tabs.overview', ['route' => $route])
                            @break
                            
                        @case('clients')
                            @include('routes.tabs.clients', [
                                'route' => $route, 
                                'eligibleClients' => $eligibleClients ?? collect(),
                                'routeClients' => $routeClients ?? collect()
                            ])
                            @break
                            
                        @case('shipments')
                            @include('routes.tabs.shipments', [
                                'route' => $route,
                                'shipments' => $shipments ?? collect()
                            ])
                            @break
                            
                        @case('expenses')
                            @include('routes.tabs.expenses', [
                                'route' => $route,
                                'expenses' => $expenses ?? collect()
                            ])
                            @break
                            
                        @case('reports')
                            @include('routes.tabs.reports', [
                                'route' => $route,
                                'expenses' => $expenses ?? collect(),
                                'shipments' => $shipments ?? collect(),
                                'projections' => $projections ?? collect()
                            ])
                            @break
                            
                        @case('settings')
                            @include('routes.tabs.settings', [
                                'route' => $route,
                                'settings' => $settings ?? collect()
                            ])
                            @break
                            
                        @default
                            @include('routes.tabs.overview', ['route' => $route])
                    @endswitch
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


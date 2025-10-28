<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h3 class="text-lg font-medium text-gray-900">Route Overview</h3>
        <div class="flex space-x-2">
            <button 
                onclick="openAddShipmentModal()"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-150"
            >
                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Add Shipment
            </button>
            <button 
                onclick="openAddExpenseModal()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-150"
            >
                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Add Expense
            </button>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Recent Shipments -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-lg font-medium text-gray-900">Recent Shipments</h4>
                <a href="{{ route('routes.management.show', ['route' => $route, 'tab' => 'shipments']) }}" class="text-green-600 hover:text-green-700 text-sm font-medium">
                    View All
                </a>
            </div>
            <div class="space-y-3">
                @forelse($route->shipments()->with('client')->latest()->take(3)->get() as $shipment)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $shipment->client->full_name ?? 'Unknown Client' }}</p>
                            <p class="text-xs text-gray-500">{{ $shipment->created_at->format('M d, Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-green-600">${{ number_format($shipment->sale_price_usd, 2) }}</p>
                            <p class="text-xs text-gray-500">{{ $shipment->shipment_status }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-4">No shipments yet</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Expenses -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-lg font-medium text-gray-900">Recent Expenses</h4>
                <a href="{{ route('routes.management.show', ['route' => $route, 'tab' => 'expenses']) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                    View All
                </a>
            </div>
            <div class="space-y-3">
                @forelse($route->routeExpenses()->latest()->take(3)->get() as $expense)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $expense->description }}</p>
                            <p class="text-xs text-gray-500">{{ $expense->expense_date->format('M d, Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-red-600">${{ number_format($expense->amount_usd, 2) }}</p>
                            <p class="text-xs text-gray-500">{{ $expense->category }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-4">No expenses yet</p>
                @endforelse
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-lg font-medium text-gray-900">Financial Summary</h4>
                <a href="{{ route('routes.management.show', ['route' => $route, 'tab' => 'reports']) }}" class="text-purple-600 hover:text-purple-700 text-sm font-medium">
                    View Reports
                </a>
            </div>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Total Revenue</span>
                    <span class="text-sm font-medium text-green-600">${{ number_format($route->shipments->sum('sale_price_usd'), 2) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Total Expenses</span>
                    <span class="text-sm font-medium text-red-600">${{ number_format($route->routeExpenses->sum('amount_usd'), 2) }}</span>
                </div>
                <hr class="border-gray-200">
                <div class="flex justify-between items-center">
                    <span class="text-sm font-medium text-gray-900">Net Profit</span>
                    <span class="text-sm font-medium {{ ($route->shipments->sum('sale_price_usd') - $route->routeExpenses->sum('amount_usd')) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        ${{ number_format($route->shipments->sum('sale_price_usd') - $route->routeExpenses->sum('amount_usd'), 2) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Route Timeline -->
    <div class="bg-white border border-gray-200 rounded-lg p-6">
        <h4 class="text-lg font-medium text-gray-900 mb-4">Route Timeline</h4>
        <div class="flow-root">
            <ul class="-mb-8">
                <li>
                    <div class="relative pb-8">
                        <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                        <div class="relative flex space-x-3">
                            <div>
                                <span class="h-8 w-8 rounded-full bg-green-500 flex items-center justify-center ring-8 ring-white">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                <div>
                                    <p class="text-sm text-gray-500">Route created</p>
                                </div>
                                <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                    {{ $route->created_at->format('M d, Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                
                @if($route->collection_start_at)
                <li>
                    <div class="relative pb-8">
                        <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                        <div class="relative flex space-x-3">
                            <div>
                                <span class="h-8 w-8 rounded-full {{ $route->collection_start_at <= now() ? 'bg-blue-500' : 'bg-gray-300' }} flex items-center justify-center ring-8 ring-white">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                <div>
                                    <p class="text-sm text-gray-500">Collection started</p>
                                </div>
                                <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                    {{ $route->collection_start_at->format('M d, Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                @endif
                
                @if($route->cutoff_at)
                <li>
                    <div class="relative pb-8">
                        <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                        <div class="relative flex space-x-3">
                            <div>
                                <span class="h-8 w-8 rounded-full {{ $route->cutoff_at <= now() ? 'bg-yellow-500' : 'bg-gray-300' }} flex items-center justify-center ring-8 ring-white">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                <div>
                                    <p class="text-sm text-gray-500">Cutoff date</p>
                                </div>
                                <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                    {{ $route->cutoff_at->format('M d, Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                @endif
                
                @if($route->departure_at)
                <li>
                    <div class="relative pb-8">
                        <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                        <div class="relative flex space-x-3">
                            <div>
                                <span class="h-8 w-8 rounded-full {{ $route->departure_at <= now() ? 'bg-purple-500' : 'bg-gray-300' }} flex items-center justify-center ring-8 ring-white">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                <div>
                                    <p class="text-sm text-gray-500">Departure date</p>
                                </div>
                                <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                    {{ $route->departure_at->format('M d, Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                @endif
                
                @if($route->status === 'closed' && $route->arrival_at)
                <li>
                    <div class="relative">
                        <div class="relative flex space-x-3">
                            <div>
                                <span class="h-8 w-8 rounded-full bg-red-500 flex items-center justify-center ring-8 ring-white">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                <div>
                                    <p class="text-sm text-gray-500">Route closed</p>
                                </div>
                                <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                    {{ $route->arrival_at->format('M d, Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                @endif
            </ul>
        </div>
    </div>
</div>

<script>
    function openAddShipmentModal() {
        // Redirect to shipments tab with modal open
        window.location.href = "{{ route('routes.management.show', ['route' => $route, 'tab' => 'shipments']) }}";
    }

    function openAddExpenseModal() {
        // Redirect to expenses tab with modal open
        window.location.href = "{{ route('routes.management.show', ['route' => $route, 'tab' => 'expenses']) }}";
    }
</script>


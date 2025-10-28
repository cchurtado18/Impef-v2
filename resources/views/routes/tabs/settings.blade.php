<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h3 class="text-lg font-medium text-gray-900">Route Settings</h3>
        <button 
            onclick="saveSettings()"
            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-150"
        >
            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            Save Settings
        </button>
    </div>

    <!-- Route Information -->
    <div class="bg-white border border-gray-200 rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h4 class="text-lg font-medium text-gray-900">Route Information</h4>
        </div>
        <div class="p-6">
            <form id="routeSettingsForm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Month</label>
                        <input 
                            type="month" 
                            name="month"
                            value="{{ $route->month }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Responsible</label>
                        <input 
                            type="text" 
                            name="responsible"
                            value="{{ $route->responsible }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="Route responsible"
                        >
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">States</label>
                        <select 
                            name="states[]" 
                            multiple
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                            <option value="California" {{ in_array('California', $route->states ?? []) ? 'selected' : '' }}>California</option>
                            <option value="New York" {{ in_array('New York', $route->states ?? []) ? 'selected' : '' }}>New York</option>
                            <option value="Florida" {{ in_array('Florida', $route->states ?? []) ? 'selected' : '' }}>Florida</option>
                            <option value="Texas" {{ in_array('Texas', $route->states ?? []) ? 'selected' : '' }}>Texas</option>
                            <option value="Illinois" {{ in_array('Illinois', $route->states ?? []) ? 'selected' : '' }}>Illinois</option>
                            <option value="Pennsylvania" {{ in_array('Pennsylvania', $route->states ?? []) ? 'selected' : '' }}>Pennsylvania</option>
                            <option value="Ohio" {{ in_array('Ohio', $route->states ?? []) ? 'selected' : '' }}>Ohio</option>
                            <option value="Georgia" {{ in_array('Georgia', $route->states ?? []) ? 'selected' : '' }}>Georgia</option>
                            <option value="North Carolina" {{ in_array('North Carolina', $route->states ?? []) ? 'selected' : '' }}>North Carolina</option>
                            <option value="Michigan" {{ in_array('Michigan', $route->states ?? []) ? 'selected' : '' }}>Michigan</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Route Timeline -->
    <div class="bg-white border border-gray-200 rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h4 class="text-lg font-medium text-gray-900">Route Timeline</h4>
        </div>
        <div class="p-6">
            <form id="timelineForm">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Collection Start</label>
                        <input 
                            type="datetime-local" 
                            name="collection_start_at"
                            value="{{ $route->collection_start_at ? $route->collection_start_at->format('Y-m-d\TH:i') : '' }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cutoff Date</label>
                        <input 
                            type="datetime-local" 
                            name="cutoff_at"
                            value="{{ $route->cutoff_at ? $route->cutoff_at->format('Y-m-d\TH:i') : '' }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Departure Date</label>
                        <input 
                            type="datetime-local" 
                            name="departure_at"
                            value="{{ $route->departure_at ? $route->departure_at->format('Y-m-d\TH:i') : '' }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Route Status -->
    <div class="bg-white border border-gray-200 rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h4 class="text-lg font-medium text-gray-900">Route Status</h4>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Current Status</label>
                    <div class="flex items-center space-x-3">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @if($route->status === 'collecting') bg-blue-100 text-blue-800
                            @elseif($route->status === 'in_transit') bg-yellow-100 text-yellow-800
                            @elseif($route->status === 'arrived') bg-green-100 text-green-800
                            @elseif($route->status === 'closed') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst(str_replace('_', ' ', $route->status)) }}
                        </span>
                        @if($route->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Active
                            </span>
                        @endif
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Route Actions</label>
                    <div class="flex space-x-2">
                        @if($route->status !== 'closed')
                            <form method="POST" action="{{ route('routes.management.close', $route) }}" class="inline">
                                @csrf
                                <button 
                                    type="submit"
                                    onclick="return confirm('Are you sure you want to close this route?')"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-md text-sm font-medium transition-colors duration-150"
                                >
                                    Close Route
                                </button>
                            </form>
                        @else
                            <span class="text-sm text-gray-500">Route is closed</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Settings -->
    <div class="bg-white border border-gray-200 rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h4 class="text-lg font-medium text-gray-900">System Settings</h4>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h5 class="text-sm font-medium text-gray-900">Default Cutoff Day</h5>
                        <p class="text-sm text-gray-500">Day of the month when route collection ends</p>
                    </div>
                    <input 
                        type="number" 
                        min="1" 
                        max="31"
                        value="{{ $settings['cutoff_day'] ?? 12 }}"
                        class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                </div>
                
                <div class="flex items-center justify-between">
                    <div>
                        <h5 class="text-sm font-medium text-gray-900">Default Departure Day</h5>
                        <p class="text-sm text-gray-500">Day of the month when route departs</p>
                    </div>
                    <input 
                        type="number" 
                        min="1" 
                        max="31"
                        value="{{ $settings['departure_day'] ?? 13 }}"
                        class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                </div>
                
                <div class="flex items-center justify-between">
                    <div>
                        <h5 class="text-sm font-medium text-gray-900">Collection Start Time</h5>
                        <p class="text-sm text-gray-500">Default time when collection starts</p>
                    </div>
                    <input 
                        type="time" 
                        value="{{ $settings['default_times']['collection'] ?? '08:00' }}"
                        class="w-32 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                </div>
                
                <div class="flex items-center justify-between">
                    <div>
                        <h5 class="text-sm font-medium text-gray-900">Cutoff Time</h5>
                        <p class="text-sm text-gray-500">Default time when collection ends</p>
                    </div>
                    <input 
                        type="time" 
                        value="{{ $settings['default_times']['cutoff'] ?? '18:00' }}"
                        class="w-32 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                </div>
                
                <div class="flex items-center justify-between">
                    <div>
                        <h5 class="text-sm font-medium text-gray-900">Departure Time</h5>
                        <p class="text-sm text-gray-500">Default time when route departs</p>
                    </div>
                    <input 
                        type="time" 
                        value="{{ $settings['default_times']['departure'] ?? '09:00' }}"
                        class="w-32 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                </div>
            </div>
        </div>
    </div>

    <!-- Danger Zone -->
    <div class="bg-white border border-red-200 rounded-lg">
        <div class="px-6 py-4 border-b border-red-200 bg-red-50">
            <h4 class="text-lg font-medium text-red-900">Danger Zone</h4>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h5 class="text-sm font-medium text-red-900">Delete Route</h5>
                        <p class="text-sm text-red-700">Permanently delete this route and all associated data</p>
                    </div>
                    <button 
                        onclick="deleteRoute()"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-150"
                    >
                        Delete Route
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function saveSettings() {
        const routeForm = document.getElementById('routeSettingsForm');
        const timelineForm = document.getElementById('timelineForm');
        
        const formData = new FormData();
        
        // Route settings
        formData.append('month', routeForm.querySelector('[name="month"]').value);
        formData.append('responsible', routeForm.querySelector('[name="responsible"]').value);
        
        // States (multiple selection)
        const statesSelect = routeForm.querySelector('[name="states[]"]');
        const selectedStates = Array.from(statesSelect.selectedOptions).map(option => option.value);
        selectedStates.forEach(state => {
            formData.append('states[]', state);
        });
        
        // Timeline settings
        formData.append('collection_start_at', timelineForm.querySelector('[name="collection_start_at"]').value);
        formData.append('cutoff_at', timelineForm.querySelector('[name="cutoff_at"]').value);
        formData.append('departure_at', timelineForm.querySelector('[name="departure_at"]').value);
        
        fetch(`{{ route('routes.management.update', $route) }}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Settings saved successfully');
                location.reload();
            } else {
                alert('Error saving settings: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error saving settings');
        });
    }

    function deleteRoute() {
        if (confirm('Are you sure you want to delete this route? This action cannot be undone and will delete all associated shipments and expenses.')) {
            if (confirm('This will permanently delete the route. Type "DELETE" to confirm.')) {
                const confirmation = prompt('Type "DELETE" to confirm:');
                if (confirmation === 'DELETE') {
                    fetch(`{{ route('routes.management.destroy', $route) }}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Route deleted successfully');
                            window.location.href = "{{ route('routes.management.index') }}";
                        } else {
                            alert('Error deleting route: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error deleting route');
                    });
                }
            }
        }
    }
</script>








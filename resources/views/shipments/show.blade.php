<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Shipment Details
            </h2>
            <a href="{{ url()->previous() }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                Back
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Sender Information -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Sender Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Name</label>
                                    <p class="text-sm text-gray-900">{{ $shipment->client->full_name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                                    <p class="text-sm text-gray-900">{{ $shipment->client->us_phone }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email</label>
                                    <p class="text-sm text-gray-900">{{ $shipment->client->email }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">US State</label>
                                    <p class="text-sm text-gray-900">{{ $shipment->client->us_state }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Recipient Information -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Recipient Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Name</label>
                                    <p class="text-sm text-gray-900">{{ $shipment->recipient->full_name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                                    <p class="text-sm text-gray-900">{{ $shipment->recipient->ni_phone }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Department</label>
                                    <p class="text-sm text-gray-900">{{ $shipment->recipient->ni_department }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">City</label>
                                    <p class="text-sm text-gray-900">{{ $shipment->recipient->ni_city }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Address</label>
                                    <p class="text-sm text-gray-900">{{ $shipment->recipient->ni_address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Package Information -->
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Package Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Dimensions</label>
                                <p class="text-sm text-gray-900">
                                    {{ $shipment->custom_length }}" × {{ $shipment->custom_width }}" × {{ $shipment->custom_height }}"
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Volume</label>
                                <p class="text-sm text-gray-900">
                                    {{ number_format(($shipment->custom_length * $shipment->custom_width * $shipment->custom_height) / 1728, 2) }} ft³
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Price</label>
                                <p class="text-sm text-gray-900">${{ number_format($shipment->sale_price_usd, 2) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Route Information -->
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Route Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Route</label>
                                <p class="text-sm text-gray-900">{{ $shipment->route->month }} - {{ $shipment->route->responsible }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status</label>
                                <p class="text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $shipment->shipment_status)) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    @if($shipment->notes)
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Notes</h3>
                        <p class="text-sm text-gray-900">{{ $shipment->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

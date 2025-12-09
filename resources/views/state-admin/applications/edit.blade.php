@extends('layouts.app')

@section('title', 'Edit Application')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('state-admin.applications.show', $application) }}" class="text-blue-600 hover:text-blue-800 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Application
        </a>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h1 class="text-xl font-bold text-gray-900">Edit Application: {{ $application->reference_number }}</h1>
            <p class="text-gray-600">Customer: {{ $application->customer->name ?? 'N/A' }}</p>
        </div>

        <form method="POST" action="{{ route('state-admin.applications.update', $application) }}" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Status -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Application Status</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" id="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ $application->status === $status ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes (Optional)</label>
                        <input type="text" name="notes" id="notes" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Add notes about this change...">
                    </div>
                </div>
            </div>

            <!-- Vehicle Information (Read Only) -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Vehicle Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Vehicle RC</label>
                        <p class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">{{ $application->vehicleDetail?->vehicle_rc ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Vehicle Number</label>
                        <p class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">{{ $application->vehicleDetail?->vehicle_number ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Chassis Number</label>
                        <p class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">{{ $application->vehicleDetail?->chassis_number ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Engine Number</label>
                        <p class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">{{ $application->vehicleDetail?->engine_number ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Owner Information (Read Only) -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Owner Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Owner Name</label>
                        <p class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">{{ $application->vehicleDetail?->owner_name ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mobile Number</label>
                        <p class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">{{ $application->vehicleDetail?->mobile_number ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <p class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">{{ $application->vehicleDetail?->email ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">City / State</label>
                        <p class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">{{ $application->vehicleDetail?->city ?? '-' }}, {{ $application->vehicleDetail?->state ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                        <p class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">{{ $application->vehicleDetail?->location ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-4 pt-4 border-t border-gray-200">
                <a href="{{ route('state-admin.applications.show', $application) }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

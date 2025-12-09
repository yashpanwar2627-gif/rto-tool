@extends('layouts.app')

@section('title', 'Edit Application')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('admin.applications.show', $application) }}" class="text-blue-600 hover:text-blue-800 flex items-center">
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

        <form method="POST" action="{{ route('admin.applications.update', $application) }}" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Vehicle Information -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Vehicle Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="vehicle_rc" class="block text-sm font-medium text-gray-700 mb-1">Vehicle RC</label>
                        <input type="text" name="vehicle_rc" id="vehicle_rc" value="{{ old('vehicle_rc', $application->vehicleDetail?->vehicle_rc) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="vehicle_number" class="block text-sm font-medium text-gray-700 mb-1">Vehicle Number</label>
                        <input type="text" name="vehicle_number" id="vehicle_number" value="{{ old('vehicle_number', $application->vehicleDetail?->vehicle_number) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="chassis_number" class="block text-sm font-medium text-gray-700 mb-1">Chassis Number</label>
                        <input type="text" name="chassis_number" id="chassis_number" value="{{ old('chassis_number', $application->vehicleDetail?->chassis_number) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="engine_number" class="block text-sm font-medium text-gray-700 mb-1">Engine Number</label>
                        <input type="text" name="engine_number" id="engine_number" value="{{ old('engine_number', $application->vehicleDetail?->engine_number) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </div>

            <!-- Owner Information -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Owner Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="owner_name" class="block text-sm font-medium text-gray-700 mb-1">Owner Name</label>
                        <input type="text" name="owner_name" id="owner_name" value="{{ old('owner_name', $application->vehicleDetail?->owner_name) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="mobile_number" class="block text-sm font-medium text-gray-700 mb-1">Mobile Number</label>
                        <input type="text" name="mobile_number" id="mobile_number" value="{{ old('mobile_number', $application->vehicleDetail?->mobile_number) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $application->vehicleDetail?->email) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="driver_name" class="block text-sm font-medium text-gray-700 mb-1">Driver Name</label>
                        <input type="text" name="driver_name" id="driver_name" value="{{ old('driver_name', $application->vehicleDetail?->driver_name) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="co_owner_name" class="block text-sm font-medium text-gray-700 mb-1">Co-Owner Name</label>
                        <input type="text" name="co_owner_name" id="co_owner_name" value="{{ old('co_owner_name', $application->vehicleDetail?->co_owner_name) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="aadhar_number" class="block text-sm font-medium text-gray-700 mb-1">Aadhar Number</label>
                        <input type="text" name="aadhar_number" id="aadhar_number" value="{{ old('aadhar_number', $application->vehicleDetail?->aadhar_number) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </div>

            <!-- Location Information -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Location Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                        <input type="text" name="city" id="city" value="{{ old('city', $application->vehicleDetail?->city) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State</label>
                        <input type="text" name="state" id="state" value="{{ old('state', $application->vehicleDetail?->state) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="md:col-span-2">
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location / Address</label>
                        <textarea name="location" id="location" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('location', $application->vehicleDetail?->location) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Document Information -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Document Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="insurance_policy" class="block text-sm font-medium text-gray-700 mb-1">Insurance Policy</label>
                        <input type="text" name="insurance_policy" id="insurance_policy" value="{{ old('insurance_policy', $application->vehicleDetail?->insurance_policy) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="pucc_number" class="block text-sm font-medium text-gray-700 mb-1">PUCC Number</label>
                        <input type="text" name="pucc_number" id="pucc_number" value="{{ old('pucc_number', $application->vehicleDetail?->pucc_number) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-4 pt-4 border-t border-gray-200">
                <a href="{{ route('admin.applications.show', $application) }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

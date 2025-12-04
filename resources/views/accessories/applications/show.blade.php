@extends('layouts.app')

@section('title', 'Application Details - Accessories Manager')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('accessories.applications.index') }}" class="text-sm text-blue-600 hover:text-blue-800 mb-2 inline-block">← Back to Applications</a>
                <h1 class="text-2xl font-bold text-gray-900">Application: {{ $application->reference_number ?? 'N/A' }}</h1>
                @if($district)
                <p class="text-sm text-orange-600 mt-1">District: {{ $district->name }}</p>
                @endif
            </div>
            <span class="px-3 py-1 text-sm font-medium rounded-full 
                @if($application->status === 'completed') bg-green-100 text-green-800
                @elseif($application->status === 'pending' || $application->status === 'submitted') bg-yellow-100 text-yellow-800
                @elseif($application->status === 'rejected') bg-red-100 text-red-800
                @else bg-blue-100 text-blue-800 @endif">
                {{ ucwords(str_replace('_', ' ', $application->status ?? 'pending')) }}
            </span>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        {{ session('error') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Customer Details -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Customer Details</h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Name</dt>
                            <dd class="text-sm text-gray-900">{{ $application->customer->name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email</dt>
                            <dd class="text-sm text-gray-900">{{ $application->customer->email ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Phone</dt>
                            <dd class="text-sm text-gray-900">{{ $application->customer->phone ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Submitted At</dt>
                            <dd class="text-sm text-gray-900">{{ $application->submitted_at ? $application->submitted_at->format('d M Y, h:i A') : 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Vehicle Details -->
            @if($application->vehicleDetail)
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Vehicle Details</h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Vehicle Number</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->vehicle_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Owner Name</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->owner_name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Chassis Number</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->chassis_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Engine Number</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->engine_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">City</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->city ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">State</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->state ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
            @endif

            <!-- Documents -->
            @if($application->documents->count() > 0)
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Documents ({{ $application->documents->count() }})</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($application->documents->whereNull('parent_document_id') as $document)
                        <div class="border rounded-lg p-3">
                            <p class="text-sm font-medium text-gray-900 capitalize">{{ str_replace('_', ' ', $document->document_type) }}</p>
                            <p class="text-xs text-gray-500">{{ $document->created_at->format('d M Y') }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Status History -->
            @if($application->statusHistory->count() > 0)
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Status History</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($application->statusHistory->reverse() as $history)
                        <div class="flex items-start gap-3">
                            <div class="w-2 h-2 mt-2 rounded-full bg-blue-500"></div>
                            <div>
                                <p class="text-sm text-gray-900">
                                    <span class="capitalize">{{ str_replace('_', ' ', $history->from_status) }}</span>
                                    → 
                                    <span class="capitalize font-medium">{{ str_replace('_', ' ', $history->to_status) }}</span>
                                </p>
                                @if($history->notes)
                                <p class="text-sm text-gray-600">{{ $history->notes }}</p>
                                @endif
                                <p class="text-xs text-gray-500">
                                    {{ $history->created_at->format('d M Y, h:i A') }}
                                    @if($history->changedBy)
                                    by {{ $history->changedBy->name }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar - Assignment -->
        <div class="space-y-6">
            <!-- Current Assignment -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Processor Assignment</h2>
                </div>
                <div class="p-6">
                    @if($application->assignedProcessor)
                    <div class="mb-4">
                        <p class="text-sm text-gray-500">Currently Assigned To:</p>
                        <p class="text-lg font-medium text-gray-900">{{ $application->assignedProcessor->name }}</p>
                        <p class="text-sm text-gray-500">{{ $application->assignedProcessor->email }}</p>
                    </div>
                    <form action="{{ route('accessories.applications.unassign', $application) }}" method="POST" class="mb-4">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition" onclick="return confirm('Are you sure you want to unassign this processor?')">
                            Unassign Processor
                        </button>
                    </form>
                    <hr class="my-4">
                    <p class="text-sm text-gray-500 mb-2">Reassign to:</p>
                    @else
                    <p class="text-sm text-orange-500 mb-4">No processor assigned yet.</p>
                    <p class="text-sm text-gray-500 mb-2">Assign to:</p>
                    @endif

                    <form action="{{ route('accessories.applications.assign', $application) }}" method="POST">
                        @csrf
                        <select name="processor_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 mb-3" required>
                            <option value="">Select Processor</option>
                            @foreach($processors as $processor)
                            <option value="{{ $processor->id }}" {{ $application->assigned_to == $processor->id ? 'selected' : '' }}>
                                {{ $processor->name }}
                            </option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            {{ $application->assignedProcessor ? 'Reassign' : 'Assign' }} Processor
                        </button>
                    </form>

                    @if($processors->isEmpty())
                    <p class="text-sm text-red-500 mt-3">No active processors available in your district.</p>
                    @endif
                </div>
            </div>

            <!-- Quick Info -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Quick Info</h2>
                </div>
                <div class="p-6">
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Application ID</dt>
                            <dd class="text-sm text-gray-900">#{{ $application->id }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Created</dt>
                            <dd class="text-sm text-gray-900">{{ $application->created_at->format('d M Y, h:i A') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                            <dd class="text-sm text-gray-900">{{ $application->updated_at->format('d M Y, h:i A') }}</dd>
                        </div>
                        @if($application->completed_at)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Completed</dt>
                            <dd class="text-sm text-gray-900">{{ $application->completed_at->format('d M Y, h:i A') }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

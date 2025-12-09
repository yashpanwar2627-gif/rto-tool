@extends('layouts.app')

@section('title', $sectionLabel . ' Section - Application Details')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('section.applications.index') }}" class="text-sm text-teal-600 hover:text-teal-800 mb-2 inline-block">← Back to Applications</a>
                <h1 class="text-2xl font-bold text-gray-900">Application: {{ $application->reference_number ?? 'N/A' }}</h1>
                <p class="text-sm text-teal-600 mt-1">{{ $sectionLabel }} Section @if($district) - {{ $district->name }} @endif</p>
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

    <!-- Application Progress -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Application Progress</h2>
        </div>
        <div class="p-6">
            @php
                $statuses = ['draft', 'submitted', 'under_review', 'verified', 'completed'];
                $currentIndex = array_search($application->status, $statuses);
                if ($currentIndex === false) $currentIndex = -1;
            @endphp
            <div class="flex items-center justify-between">
                @foreach($statuses as $index => $status)
                <div class="flex flex-col items-center flex-1">
                    <div class="flex items-center w-full">
                        @if($index > 0)
                        <div class="flex-1 h-1 {{ $index <= $currentIndex ? 'bg-teal-500' : 'bg-gray-200' }}"></div>
                        @endif
                        <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $index <= $currentIndex ? 'bg-teal-500 text-white' : 'bg-gray-200 text-gray-500' }}">
                            @if($index < $currentIndex)
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            @else
                            {{ $index + 1 }}
                            @endif
                        </div>
                        @if($index < count($statuses) - 1)
                        <div class="flex-1 h-1 {{ $index < $currentIndex ? 'bg-teal-500' : 'bg-gray-200' }}"></div>
                        @endif
                    </div>
                    <span class="text-xs mt-2 text-center {{ $index <= $currentIndex ? 'text-teal-600 font-medium' : 'text-gray-500' }}">{{ ucwords(str_replace('_', ' ', $status)) }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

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
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Assigned Processor -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Assigned Processor</h2>
                </div>
                <div class="p-6">
                    @if($application->assignedProcessor)
                    <div>
                        <p class="text-lg font-medium text-gray-900">{{ $application->assignedProcessor->name }}</p>
                        <p class="text-sm text-gray-500">{{ $application->assignedProcessor->email }}</p>
                    </div>
                    @else
                    <p class="text-sm text-gray-500">No processor assigned.</p>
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

            <!-- Section Info -->
            <div class="bg-teal-50 rounded-lg p-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-teal-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-teal-800">{{ $sectionLabel }} Section</p>
                        <p class="text-xs text-teal-600">Review and process {{ strtolower($sectionLabel) }} requirements</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status History -->
    @php
        $filteredHistory = $application->statusHistory->filter(function($history) {
            return $history->from_status !== $history->to_status;
        });
    @endphp
    @if($filteredHistory->count() > 0)
    <div class="mt-6 bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Status History</h2>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($filteredHistory->reverse() as $history)
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 mt-2 rounded-full bg-teal-500"></div>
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
@endsection

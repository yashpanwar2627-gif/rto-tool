@extends('layouts.app')

@section('title', 'Application Details')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-6 flex justify-between items-start">
        <div>
            <a href="{{ route('state-admin.applications.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center mb-2">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Applications
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Application: {{ $application->reference_number }}</h1>
            <p class="text-gray-600">Customer: {{ $application->customer->name ?? 'N/A' }} ({{ $application->customer->email ?? '' }})</p>
        </div>
        <div class="flex items-center space-x-3">
            <span class="px-3 py-1 text-sm font-medium rounded-full 
                @if($application->status === 'draft') bg-gray-100 text-gray-800
                @elseif($application->status === 'submitted') bg-blue-100 text-blue-800
                @elseif($application->status === 'under_review') bg-yellow-100 text-yellow-800
                @elseif($application->status === 'verified') bg-purple-100 text-purple-800
                @elseif($application->status === 'completed') bg-green-100 text-green-800
                @else bg-red-100 text-red-800
                @endif">
                {{ ucwords(str_replace('_', ' ', $application->status)) }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Vehicle Details -->
            @if($application->vehicleDetail)
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Vehicle Information</h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                        <div>
                            <dt class="text-sm text-gray-500">Vehicle RC</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->vehicle_rc ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Vehicle Number</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->vehicle_number ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Owner Name</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->owner_name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Mobile Number</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->mobile_number ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Chassis Number</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->chassis_number ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Engine Number</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->engine_number ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">City / State</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->city ?? '-' }}, {{ $application->vehicleDetail->state ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Location</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->location ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Insurance Policy</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->insurance_policy ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">PUCC Number</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->pucc_number ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Aadhar Number</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->aadhar_number ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Driver Name</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->driver_name ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
            @endif

            <!-- Documents -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Documents</h2>
                </div>
                <div class="p-6">
                    @if($application->documents && $application->documents->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($application->documents as $document)
                        <div class="relative group bg-gray-50 rounded-lg overflow-hidden border border-gray-200">
                            <div class="aspect-square bg-gray-100 flex items-center justify-center">
                                @if(Str::startsWith($document->file_type ?? '', 'image/'))
                                <img src="{{ route('admin.documents.show', $document) }}" alt="{{ $document->original_filename }}" class="w-full h-full object-cover">
                                @else
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                @endif
                            </div>
                            <div class="p-2">
                                <p class="text-xs font-medium text-gray-900 truncate">{{ $document->original_filename }}</p>
                                @if($document->label)
                                <p class="text-xs text-gray-500">{{ ucwords(str_replace('_', ' ', $document->label)) }}</p>
                                @endif
                                <span class="inline-block mt-1 px-2 py-0.5 text-xs font-medium rounded-full 
                                    @if($document->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($document->status === 'verified') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ ucfirst($document->status) }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-gray-500 text-center py-4">No documents uploaded</p>
                    @endif
                </div>
            </div>

            <!-- Status History -->
            @if($application->statusHistory && $application->statusHistory->count() > 0)
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Status History</h2>
                </div>
                <div class="p-6">
                    <div class="flow-root">
                        <ul class="-mb-8">
                            @foreach($application->statusHistory as $index => $history)
                            <li>
                                <div class="relative pb-8">
                                    @if(!$loop->last)
                                    <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"></span>
                                    @endif
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center ring-8 ring-white">
                                                <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="min-w-0 flex-1 pt-1.5">
                                            <p class="text-sm text-gray-900">
                                                Status changed to <span class="font-medium">{{ ucwords(str_replace('_', ' ', $history->to_status)) }}</span>
                                                @if($history->changedBy)
                                                <span class="text-gray-500">by {{ $history->changedBy->name }}</span>
                                                @endif
                                            </p>
                                            @if($history->notes)
                                            <p class="text-sm text-gray-500 mt-1">{{ $history->notes }}</p>
                                            @endif
                                            <p class="text-xs text-gray-400 mt-1">{{ $history->created_at->format('M j, Y g:i A') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Application Info -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Application Info</h2>
                </div>
                <div class="p-6 space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">Created</p>
                        <p class="text-sm font-medium text-gray-900">{{ $application->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Submitted</p>
                        <p class="text-sm font-medium text-gray-900">{{ $application->submitted_at?->format('M d, Y H:i') ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Completed</p>
                        <p class="text-sm font-medium text-gray-900">{{ $application->completed_at?->format('M d, Y H:i') ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Last Updated</p>
                        <p class="text-sm font-medium text-gray-900">{{ $application->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Customer Info -->
            @if($application->customer)
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Customer Info</h2>
                </div>
                <div class="p-6 space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">Name</p>
                        <p class="text-sm font-medium text-gray-900">{{ $application->customer->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="text-sm font-medium text-gray-900">{{ $application->customer->email }}</p>
                    </div>
                    @if($application->customer->phone)
                    <div>
                        <p class="text-sm text-gray-500">Phone</p>
                        <p class="text-sm font-medium text-gray-900">{{ $application->customer->phone }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

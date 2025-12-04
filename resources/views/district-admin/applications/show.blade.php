@extends('layouts.app')

@section('title', 'Application Details')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-6 flex justify-between items-start">
        <div>
            <a href="{{ route('district-admin.applications.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center mb-2">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Applications
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Application: {{ $application->reference_number }}</h1>
            <p class="text-gray-600">Customer: {{ $application->customer->name ?? 'N/A' }}</p>
        </div>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            @if($application->vehicleDetail)
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Vehicle Information</h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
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
                            <dt class="text-sm text-gray-500">City / State</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->city ?? '-' }}, {{ $application->vehicleDetail->state ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
            @endif

            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Documents</h2>
                </div>
                <div class="p-6">
                    @if($application->documents && $application->documents->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($application->documents as $document)
                        <div class="bg-gray-50 rounded-lg p-3 border">
                            <p class="text-xs font-medium text-gray-900 truncate">{{ $document->original_filename }}</p>
                            <span class="text-xs px-2 py-0.5 rounded-full {{ $document->status === 'verified' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">{{ ucfirst($document->status) }}</span>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-gray-500">No documents uploaded</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-6">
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
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

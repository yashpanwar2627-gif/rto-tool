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
            <div class="flex gap-2">
                <span class="px-3 py-1 text-sm font-medium rounded-full 
                    @if($application->status === 'completed') bg-green-100 text-green-800
                    @elseif($application->status === 'submitted') bg-yellow-100 text-yellow-800
                    @elseif($application->status === 'rejected') bg-red-100 text-red-800
                    @else bg-blue-100 text-blue-800 @endif">
                    {{ ucwords(str_replace('_', ' ', $application->status ?? 'pending')) }}
                </span>
                <span class="px-3 py-1 text-sm font-medium rounded-full 
                    @if($application->payment_status === 'paid') bg-green-100 text-green-800
                    @elseif($application->payment_status === 'pending') bg-yellow-100 text-yellow-800
                    @elseif($application->payment_status === 'failed') bg-red-100 text-red-800
                    @else bg-gray-100 text-gray-800 @endif">
                    Payment: {{ ucfirst($application->payment_status ?? 'pending') }}
                </span>
            </div>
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

    @if(session('info'))
    <div class="mb-6 bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded">
        {{ session('info') }}
    </div>
    @endif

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
                        <div class="flex-1 h-1 {{ $index <= $currentIndex ? 'bg-blue-500' : 'bg-gray-200' }}"></div>
                        @endif
                        <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $index <= $currentIndex ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-500' }}">
                            @if($index < $currentIndex)
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            @else
                            {{ $index + 1 }}
                            @endif
                        </div>
                        @if($index < count($statuses) - 1)
                        <div class="flex-1 h-1 {{ $index < $currentIndex ? 'bg-blue-500' : 'bg-gray-200' }}"></div>
                        @endif
                    </div>
                    <span class="text-xs mt-2 text-center {{ $index <= $currentIndex ? 'text-blue-600 font-medium' : 'text-gray-500' }}">{{ ucwords(str_replace('_', ' ', $status)) }}</span>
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
                            <dt class="text-sm font-medium text-gray-500">Owner Name</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->owner_name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->email ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Phone</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->mobile_number ?? 'N/A' }}</dd>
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

            <!-- Assigned Section Managers -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Assigned Section Managers ({{ $application->sectionAssignments->count() }})</h2>
                </div>
                <div class="p-6">
                    @if($application->sectionAssignments->count() > 0)
                    <div class="space-y-3">
                        @foreach($application->sectionAssignments as $assignment)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $assignment->sectionManager->name ?? 'Unknown' }}</p>
                                <p class="text-xs text-gray-500">{{ ucwords(str_replace('_', ' ', str_replace('section_', '', $assignment->sectionManager->role ?? ''))) }}</p>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium mt-1
                                    @if($assignment->status === 'completed') bg-green-100 text-green-800
                                    @elseif($assignment->status === 'in_progress') bg-blue-100 text-blue-800
                                    @elseif($assignment->status === 'rejected') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $assignment->status)) }}
                                </span>
                            </div>
                            <form action="{{ route('accessories.applications.unassign-section', $application) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="section_manager_id" value="{{ $assignment->section_manager_id }}">
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Remove this section manager?')">
                                    Remove
                                </button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-sm text-gray-500">No section managers assigned yet.</p>
                    @endif
                </div>
            </div>

            <!-- Documents -->
            @php
                $documentsByCategory = $application->documents->whereNull('parent_document_id')->groupBy('category');
            @endphp
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-lg font-medium text-gray-900">Documents</h2>
                    <!-- View Toggle -->
                    <div class="flex items-center space-x-2">
                        <button type="button" onclick="setDocumentView('grid')" id="gridViewBtn" class="p-2 rounded-lg bg-blue-100 text-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                            </svg>
                        </button>
                        <button type="button" onclick="setDocumentView('list')" id="listViewBtn" class="p-2 rounded-lg text-gray-400 hover:bg-gray-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    @forelse($documentsByCategory as $category => $documents)
                    <div class="mb-6 last:mb-0">
                        <h4 class="text-sm font-medium text-gray-700 mb-3">{{ ucwords(str_replace('_', ' ', $category)) }}</h4>
                        
                        <!-- Grid View -->
                        <div id="gridView-{{ Str::slug($category) }}" class="grid-view grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @foreach($documents as $document)
                            <div class="relative group bg-gray-50 rounded-lg overflow-hidden border border-gray-200 hover:shadow-md transition">
                                <!-- Preview Thumbnail -->
                                <div class="aspect-square bg-gray-100 flex items-center justify-center cursor-pointer" onclick="openPreview('{{ route('accessories.documents.show', $document) }}', '{{ $document->original_filename }}', '{{ $document->file_type ?? 'application/octet-stream' }}')">
                                    @if(Str::startsWith($document->file_type ?? '', 'image/'))
                                    <img src="{{ route('accessories.documents.show', $document) }}" alt="{{ $document->original_filename }}" class="w-full h-full object-cover">
                                    @else
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                    </svg>
                                    @endif
                                    <!-- Hover Overlay -->
                                    <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <!-- Info -->
                                <div class="p-2">
                                    <p class="text-xs font-medium text-gray-900 truncate" title="{{ $document->original_filename }}">{{ $document->original_filename }}</p>
                                    @if($document->label)
                                    <p class="text-xs text-gray-500">{{ ucwords(str_replace('_', ' ', $document->label)) }}</p>
                                    @endif
                                    <span class="inline-block mt-1 px-2 py-0.5 text-xs font-medium rounded-full 
                                        @if($document->status === 'pending' || $document->status === 'uploaded') bg-blue-100 text-blue-800
                                        @elseif($document->status === 'verified') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        @if($document->status === 'pending' || $document->status === 'uploaded')
                                            Uploaded
                                        @else
                                            {{ ucfirst($document->status) }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- List View -->
                        <div id="listView-{{ Str::slug($category) }}" class="list-view hidden space-y-2">
                            @foreach($documents as $document)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                <div class="flex items-center flex-1 min-w-0">
                                    <!-- Thumbnail -->
                                    <div class="w-12 h-12 rounded-lg overflow-hidden bg-gray-200 flex-shrink-0 mr-3 cursor-pointer" onclick="openPreview('{{ route('accessories.documents.show', $document) }}', '{{ $document->original_filename }}', '{{ $document->file_type ?? 'application/octet-stream' }}')">
                                        @if(Str::startsWith($document->file_type ?? '', 'image/'))
                                        <img src="{{ route('accessories.documents.show', $document) }}" alt="{{ $document->original_filename }}" class="w-full h-full object-cover">
                                        @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $document->original_filename }}</p>
                                        @if($document->label)
                                        <p class="text-xs text-gray-500">{{ ucwords(str_replace('_', ' ', $document->label)) }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3 ml-4">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full 
                                        @if($document->status === 'pending' || $document->status === 'uploaded') bg-blue-100 text-blue-800
                                        @elseif($document->status === 'verified') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        @if($document->status === 'pending' || $document->status === 'uploaded')
                                            Uploaded
                                        @else
                                            {{ ucfirst($document->status) }}
                                        @endif
                                    </span>
                                    <button type="button" onclick="openPreview('{{ route('accessories.documents.show', $document) }}', '{{ $document->original_filename }}', '{{ $document->file_type ?? 'application/octet-stream' }}')" class="text-blue-600 hover:text-blue-800" title="Preview">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">No documents uploaded</p>
                    @endforelse
                </div>
            </div>

            <!-- Status History -->
            @php
                $filteredHistory = $application->statusHistory->filter(function($history, $key) use ($application) {
                    // Skip if from_status and to_status are same (no actual status change)
                    if ($history->from_status === $history->to_status) {
                        return false;
                    }
                    return true;
                });
            @endphp
            @if($filteredHistory->count() > 0)
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Status History</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($filteredHistory->reverse() as $history)
                        <div class="flex items-start gap-3">
                            <div class="w-2 h-2 mt-2 rounded-full bg-blue-500"></div>
                            <div>
                                <p class="text-sm text-gray-900">
                                    @if($history->from_status)
                                    <span class="capitalize">{{ str_replace('_', ' ', $history->from_status) }}</span>
                                    → 
                                    @endif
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

        <!-- Sidebar - Assignments -->
        <div class="space-y-6">
            <!-- Document Processor Info -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Document Processor</h2>
                </div>
                <div class="p-6">
                    @if($application->assignedProcessor)
                    <p class="text-sm font-medium text-gray-900">{{ $application->assignedProcessor->name }}</p>
                    <p class="text-sm text-gray-500">{{ $application->assignedProcessor->email }}</p>
                    @else
                    <p class="text-sm text-gray-500">Not assigned</p>
                    @endif
                </div>
            </div>

            <!-- Assign to Section Managers (Multiple) -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Assign to Sections</h2>
                </div>
                <div class="p-6">
                    @if($sectionManagers->count() > 0)
                    <form action="{{ route('accessories.applications.assign-section', $application) }}" method="POST">
                        @csrf
                        <p class="text-sm text-gray-500 mb-3">Select one or more section managers:</p>
                        <div class="space-y-2 max-h-64 overflow-y-auto mb-4">
                            @foreach($sectionManagers as $manager)
                            @php
                                $isAssigned = in_array($manager->id, $assignedSectionManagerIds ?? []);
                            @endphp
                            <label class="flex items-center p-2 rounded hover:bg-gray-50 {{ $isAssigned ? 'bg-green-50' : '' }}">
                                <input type="checkbox" name="section_manager_ids[]" value="{{ $manager->id }}" 
                                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                    {{ $isAssigned ? 'disabled' : '' }}>
                                <span class="ml-2 text-sm {{ $isAssigned ? 'text-green-700' : 'text-gray-700' }}">
                                    {{ $manager->name }}
                                    <span class="text-xs text-gray-500">({{ ucwords(str_replace('_', ' ', str_replace('section_', '', $manager->role))) }})</span>
                                    @if($isAssigned)
                                    <span class="text-xs text-green-600 ml-1">✓ Assigned</span>
                                    @endif
                                </span>
                            </label>
                            @endforeach
                        </div>
                        <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Assign Selected Sections
                        </button>
                    </form>
                    @else
                    <p class="text-sm text-red-500">No section managers available in your district.</p>
                    @endif
                </div>
            </div>

            <!-- Assign to Billing Manager -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Send to Billing</h2>
                </div>
                <div class="p-6">
                    @if($application->assignedBillingManager)
                    <div class="mb-4 p-3 bg-green-50 rounded-lg">
                        <p class="text-sm text-gray-500">Sent to:</p>
                        <p class="text-sm font-medium text-green-800">{{ $application->assignedBillingManager->name }}</p>
                        @if($application->payment_amount)
                        <p class="text-sm text-green-600">Amount: ₹{{ number_format($application->payment_amount, 2) }}</p>
                        @endif
                    </div>
                    <form action="{{ route('accessories.applications.unassign-billing', $application) }}" method="POST" class="mb-4">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition" onclick="return confirm('Are you sure you want to remove from billing?')">
                            Remove from Billing
                        </button>
                    </form>
                    <hr class="my-4">
                    <p class="text-sm text-gray-500 mb-2">Reassign to:</p>
                    @else
                    <p class="text-sm text-orange-500 mb-4">Not sent to billing yet.</p>
                    @endif

                    @if($billingManagers->count() > 0)
                    <form action="{{ route('accessories.applications.assign-billing', $application) }}" method="POST">
                        @csrf
                        <select name="billing_manager_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 mb-3" required>
                            <option value="">Select Billing Manager</option>
                            @foreach($billingManagers as $manager)
                            <option value="{{ $manager->id }}" {{ $application->assigned_billing_manager_id == $manager->id ? 'selected' : '' }}>
                                {{ $manager->name }}
                            </option>
                            @endforeach
                        </select>
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Payment Amount (₹)</label>
                            <input type="number" name="payment_amount" step="0.01" min="0" value="{{ $application->payment_amount }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Enter amount">
                        </div>
                        <button type="submit" class="w-full px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
                            {{ $application->assignedBillingManager ? 'Reassign' : 'Send' }} to Billing
                        </button>
                    </form>
                    @else
                    <p class="text-sm text-red-500">No billing managers available in your district.</p>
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
                        @if($application->paid_at)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Paid At</dt>
                            <dd class="text-sm text-gray-900">{{ $application->paid_at->format('d M Y, h:i A') }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Document Preview Modal -->
<div id="previewModal" class="fixed inset-0 z-[9999] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true" onclick="handleModalClick(event)">
    <div class="fixed inset-0 bg-black/40 backdrop-blur-sm transition-opacity"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4" id="modalContainer">
        <div class="bg-white rounded-lg shadow-2xl max-w-4xl w-full max-h-[90vh] flex flex-col">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 flex-shrink-0">
                <h3 id="previewTitle" class="text-lg font-medium text-gray-900 truncate">Document Preview</h3>
                <button type="button" onclick="closePreview()" class="text-gray-400 hover:text-gray-600 ml-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div id="previewContent" class="flex-1 flex items-center justify-center p-4 bg-gray-100 overflow-auto min-h-[300px]">
                <!-- Preview content will be inserted here -->
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3 flex-shrink-0">
                <a id="downloadLink" href="#" download class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Download
                </a>
                <button type="button" onclick="closePreview()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // View Toggle
    function setDocumentView(view) {
        const gridViews = document.querySelectorAll('.grid-view');
        const listViews = document.querySelectorAll('.list-view');
        const gridBtn = document.getElementById('gridViewBtn');
        const listBtn = document.getElementById('listViewBtn');

        if (view === 'grid') {
            gridViews.forEach(el => el.classList.remove('hidden'));
            listViews.forEach(el => el.classList.add('hidden'));
            gridBtn.classList.add('bg-blue-100', 'text-blue-600');
            gridBtn.classList.remove('text-gray-400');
            listBtn.classList.remove('bg-blue-100', 'text-blue-600');
            listBtn.classList.add('text-gray-400');
        } else {
            gridViews.forEach(el => el.classList.add('hidden'));
            listViews.forEach(el => el.classList.remove('hidden'));
            listBtn.classList.add('bg-blue-100', 'text-blue-600');
            listBtn.classList.remove('text-gray-400');
            gridBtn.classList.remove('bg-blue-100', 'text-blue-600');
            gridBtn.classList.add('text-gray-400');
        }

        localStorage.setItem('documentView', view);
    }

    // Load saved view preference
    document.addEventListener('DOMContentLoaded', function() {
        const savedView = localStorage.getItem('documentView') || 'grid';
        setDocumentView(savedView);
    });

    // Preview Modal
    function openPreview(url, filename, mimeType) {
        const modal = document.getElementById('previewModal');
        const content = document.getElementById('previewContent');
        const title = document.getElementById('previewTitle');
        const downloadLink = document.getElementById('downloadLink');

        title.textContent = filename;
        downloadLink.href = url;

        // Clear previous content
        content.innerHTML = '<div class="text-gray-500">Loading...</div>';

        // Determine content type and render accordingly
        if (mimeType.startsWith('image/')) {
            content.innerHTML = `<img src="${url}" alt="${filename}" class="max-w-full max-h-full object-contain rounded-lg shadow-lg">`;
        } else if (mimeType === 'application/pdf') {
            content.innerHTML = `<iframe src="${url}" class="w-full h-full min-h-[500px] rounded-lg" frameborder="0"></iframe>`;
        } else if (mimeType.startsWith('video/')) {
            content.innerHTML = `<video src="${url}" controls class="max-w-full max-h-full rounded-lg shadow-lg"><source src="${url}" type="${mimeType}">Your browser does not support the video tag.</video>`;
        } else {
            content.innerHTML = `
                <div class="text-center">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    <p class="text-gray-600 mb-4">Preview not available for this file type</p>
                    <a href="${url}" download class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Download File</a>
                </div>
            `;
        }

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closePreview() {
        const modal = document.getElementById('previewModal');
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }

    function handleModalClick(event) {
        if (event.target.id === 'previewModal' || event.target.id === 'modalContainer') {
            closePreview();
        }
    }

    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePreview();
        }
    });
</script>
@endsection

@extends('layouts.app')

@section('title', 'Application Details')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-start mb-8">
            <div>
                <a href="{{ route('processor.applications.index') }}" class="text-blue-600 hover:text-blue-800 text-sm mb-2 inline-block">
                    ← Back to Applications
                </a>
                <h1 class="text-2xl font-bold text-gray-900">Application Details</h1>
                <p class="text-gray-600">Reference: {{ $application->reference_number }}</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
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

        <!-- Progress Indicator -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h3 class="text-sm font-medium text-gray-500 mb-4">Application Progress</h3>
            <div class="flex items-center justify-between">
                @php
                    $stages = ['draft', 'submitted', 'under_review', 'verified', 'completed'];
                    $currentIndex = array_search($application->status, $stages);
                    if ($application->status === 'rejected') $currentIndex = -1;
                @endphp
                @foreach($stages as $index => $stage)
                <div class="flex items-center {{ $index < count($stages) - 1 ? 'flex-1' : '' }}">
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center
                            @if($index <= $currentIndex) bg-blue-600 text-white
                            @else bg-gray-200 text-gray-500
                            @endif">
                            @if($index < $currentIndex)
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            @else
                            {{ $index + 1 }}
                            @endif
                        </div>
                        <span class="text-xs mt-1 text-gray-500">{{ ucwords(str_replace('_', ' ', $stage)) }}</span>
                    </div>
                    @if($index < count($stages) - 1)
                    <div class="flex-1 h-1 mx-2 {{ $index < $currentIndex ? 'bg-blue-600' : 'bg-gray-200' }}"></div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
        @endif

        <!-- Vehicle Details -->
        @if($application->vehicleDetail)
        <div class="bg-white rounded-lg shadow mb-6">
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
                        <dt class="text-sm text-gray-500">Email</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->email ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Mobile Number</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->mobile_number ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Driver Name</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->driver_name ?? '-' }}</dd>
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
                </dl>
            </div>
        </div>
        @endif

        <!-- Documents -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Documents</h2>
            </div>
            <div class="p-6">
                @forelse($documentsByCategory as $category => $documents)
                <div class="mb-4 last:mb-0">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">{{ ucwords(str_replace('_', ' ', $category)) }}</h4>
                    <div class="space-y-2">
                        @foreach($documents as $document)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $document->original_filename }}</p>
                                    @if($document->label)
                                    <p class="text-xs text-gray-500">{{ ucwords(str_replace('_', ' ', $document->label)) }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                    @if($document->status === 'pending') bg-blue-100 text-blue-800
                                    @elseif($document->status === 'verified') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    @if($document->status === 'pending')
                                        Uploaded
                                    @elseif($document->status === 'verified')
                                        Verified
                                    @else
                                        {{ ucfirst($document->status) }}
                                    @endif
                                </span>
                                <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $document) }}', '{{ $document->original_filename }}')" class="text-blue-600 hover:text-blue-800 text-sm">View</button>
                            </div>
                        </div>
                        @if($document->status === 'rejected' && $document->rejection_reason)
                        <p class="text-sm text-red-600 ml-8">Reason: {{ $document->rejection_reason }}</p>
                        @endif
                        @endforeach
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">No documents uploaded</p>
                @endforelse
            </div>
        </div>

        <!-- Assign to Accessories Manager -->
        @if($application->status === 'submitted' || $application->status === 'under_review')
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Assign to Accessories Manager</h2>
            </div>
            <div class="p-6">
                @if($application->assignedAccessoriesManager)
                <div class="flex items-center justify-between mb-4 p-3 bg-green-50 rounded-lg">
                    <div>
                        <p class="text-sm font-medium text-green-800">Currently assigned to:</p>
                        <p class="text-sm text-green-700">{{ $application->assignedAccessoriesManager->name }}</p>
                    </div>
                </div>
                @endif
                
                @php
                    $accessoriesManagers = \App\Models\User::where('district_id', auth()->user()->district_id)
                        ->where('role', \App\Models\User::ROLE_ACCESSORIES_MANAGER)
                        ->where('status', \App\Models\User::STATUS_ACTIVE)
                        ->orderBy('name')
                        ->get();
                @endphp
                
                @if($accessoriesManagers->count() > 0)
                <form action="{{ route('processor.applications.assign-accessories', $application) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select Accessories Manager</label>
                        <select name="accessories_manager_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            <option value="">-- Select --</option>
                            @foreach($accessoriesManagers as $manager)
                            <option value="{{ $manager->id }}" {{ $application->assigned_accessories_manager_id == $manager->id ? 'selected' : '' }}>
                                {{ $manager->name }} ({{ $manager->email }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        {{ $application->assignedAccessoriesManager ? 'Reassign' : 'Assign' }} to Accessories Manager
                    </button>
                </form>
                @else
                <p class="text-sm text-gray-500">No accessories managers available in your district.</p>
                @endif
            </div>
        </div>
        @endif

        <!-- Status History -->
        @php
            $filteredHistory = $application->statusHistory->filter(function($history) {
                return $history->from_status !== $history->to_status;
            });
        @endphp
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Status History</h2>
            </div>
            <div class="p-6">
                <div class="flow-root">
                    <ul class="-mb-8">
                        @foreach($filteredHistory as $index => $history)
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
    </div>
</div>

<script>
// View existing document in modal
function viewExistingDocument(url, filename) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm';
    modal.id = 'existingDocModal';
    modal.onclick = function(e) { if (e.target === modal) modal.remove(); };
    
    const ext = filename.split('.').pop().toLowerCase();
    const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
    const isPdf = ext === 'pdf';
    const isVideo = ['mp4', 'mov', 'avi', 'webm'].includes(ext);
    
    let contentHtml = '';
    
    if (isImage) {
        contentHtml = `<img src="${url}" alt="${filename}" class="max-w-full max-h-[85vh] rounded-lg shadow-2xl">`;
    } else if (isPdf) {
        contentHtml = `<iframe src="${url}" class="w-[90vw] h-[85vh] rounded-lg shadow-2xl bg-white"></iframe>`;
    } else if (isVideo) {
        contentHtml = `<video src="${url}" class="max-w-full max-h-[85vh] rounded-lg shadow-2xl" controls autoplay></video>`;
    } else {
        contentHtml = `<div class="bg-white p-8 rounded-lg text-center"><p class="text-gray-600">Preview not available for this file type.</p><a href="${url}" target="_blank" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg">Download File</a></div>`;
    }
    
    modal.innerHTML = `
        <div class="relative">
            <button onclick="document.getElementById('existingDocModal').remove()" class="absolute -top-4 -right-4 w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-lg hover:bg-gray-100 z-10">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <div class="text-center mb-3">
                <span class="text-white text-sm bg-black/50 px-3 py-1 rounded-full">${filename}</span>
            </div>
            ${contentHtml}
        </div>
    `;
    
    document.body.appendChild(modal);
}
</script>
@endsection

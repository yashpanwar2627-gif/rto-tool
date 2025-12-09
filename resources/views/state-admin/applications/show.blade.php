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
                            <dt class="text-sm text-gray-500">Email</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->email ?? '-' }}</dd>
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
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-900">Documents</h2>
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
                    @php
                        $documentsByCategory = $application->documents->groupBy('category');
                    @endphp
                    @forelse($documentsByCategory as $category => $documents)
                    <div class="mb-6 last:mb-0">
                        <h4 class="text-sm font-medium text-gray-700 mb-3">{{ ucwords(str_replace('_', ' ', $category)) }}</h4>
                        
                        <!-- Grid View -->
                        <div id="gridView-{{ Str::slug($category) }}" class="grid-view grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @foreach($documents as $document)
                            <div class="relative group bg-gray-50 rounded-lg overflow-hidden border border-gray-200 hover:shadow-md transition">
                                <div class="aspect-square bg-gray-100 flex items-center justify-center cursor-pointer" onclick="openPreview('{{ route('state-admin.documents.show', $document) }}', '{{ $document->original_filename }}', '{{ $document->file_type ?? 'application/octet-stream' }}')">
                                    @if(Str::startsWith($document->file_type ?? '', 'image/'))
                                    <img src="{{ route('state-admin.documents.show', $document) }}" alt="{{ $document->original_filename }}" class="w-full h-full object-cover">
                                    @else
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                    </svg>
                                    @endif
                                    <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="p-2">
                                    <p class="text-xs font-medium text-gray-900 truncate" title="{{ $document->original_filename }}">{{ $document->original_filename }}</p>
                                    @if($document->label)
                                    <p class="text-xs text-gray-500">{{ ucwords(str_replace('_', ' ', $document->label)) }}</p>
                                    @endif
                                    <span class="inline-block mt-1 px-2 py-0.5 text-xs font-medium rounded-full 
                                        @if($document->status === 'uploaded') bg-blue-100 text-blue-800
                                        @elseif($document->status === 'verified') bg-green-100 text-green-800
                                        @elseif($document->status === 'rejected') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800
                                        @endif">
                                        {{ ucfirst($document->status) }}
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
                                    <div class="w-12 h-12 rounded-lg overflow-hidden bg-gray-200 flex-shrink-0 mr-3 cursor-pointer" onclick="openPreview('{{ route('state-admin.documents.show', $document) }}', '{{ $document->original_filename }}', '{{ $document->file_type ?? 'application/octet-stream' }}')">
                                        @if(Str::startsWith($document->file_type ?? '', 'image/'))
                                        <img src="{{ route('state-admin.documents.show', $document) }}" alt="{{ $document->original_filename }}" class="w-full h-full object-cover">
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
                                        @if($document->status === 'uploaded') bg-blue-100 text-blue-800
                                        @elseif($document->status === 'verified') bg-green-100 text-green-800
                                        @elseif($document->status === 'rejected') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800
                                        @endif">
                                        {{ ucfirst($document->status) }}
                                    </span>
                                    <button type="button" onclick="openPreview('{{ route('state-admin.documents.show', $document) }}', '{{ $document->original_filename }}', '{{ $document->file_type ?? 'application/octet-stream' }}')" class="text-blue-600 hover:text-blue-800" title="Preview">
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
                $filteredHistory = $application->statusHistory ? $application->statusHistory->filter(function($history) {
                    return $history->from_status !== $history->to_status;
                }) : collect();
            @endphp
            @if($filteredHistory->count() > 0)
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
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3 flex-shrink-0">
                <a id="downloadLink" href="#" download class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Download</a>
                <button type="button" onclick="closePreview()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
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

    document.addEventListener('DOMContentLoaded', function() {
        const savedView = localStorage.getItem('documentView') || 'grid';
        setDocumentView(savedView);
    });

    function openPreview(url, filename, mimeType) {
        const modal = document.getElementById('previewModal');
        const content = document.getElementById('previewContent');
        const title = document.getElementById('previewTitle');
        const downloadLink = document.getElementById('downloadLink');

        title.textContent = filename;
        downloadLink.href = url;

        content.innerHTML = '<div class="text-center"><svg class="animate-spin h-10 w-10 text-blue-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><p class="mt-2 text-gray-600">Loading...</p></div>';

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        if (mimeType.startsWith('image/')) {
            content.innerHTML = `<img src="${url}" alt="${filename}" class="max-w-full max-h-full object-contain">`;
        } else if (mimeType === 'application/pdf') {
            content.innerHTML = `<iframe src="${url}" class="w-full h-full min-h-[500px]" frameborder="0"></iframe>`;
        } else if (mimeType.startsWith('video/')) {
            content.innerHTML = `<video src="${url}" controls class="max-w-full max-h-full"><source src="${url}" type="${mimeType}">Your browser does not support the video tag.</video>`;
        } else {
            content.innerHTML = `<div class="text-center"><svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg><p class="text-gray-600">Preview not available for this file type</p><p class="text-sm text-gray-500 mt-1">Click Download to view the file</p></div>`;
        }
    }

    function closePreview() {
        const modal = document.getElementById('previewModal');
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }

    function handleModalClick(event) {
        if (event.target.id === 'modalContainer' || event.target.closest('.fixed.inset-0.bg-black\\/40')) {
            closePreview();
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closePreview();
    });
</script>
@endpush
@endsection

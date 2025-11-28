@extends('layouts.app')

@section('title', 'Edit Application')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-start mb-8">
            <div>
                <a href="{{ route('customer.applications.index') }}" class="text-blue-600 hover:text-blue-800 text-sm mb-2 inline-block">
                    ← Back to Applications
                </a>
                <h1 class="text-2xl font-bold text-gray-900">Edit Application</h1>
                <p class="text-gray-600">Reference: {{ $application->reference_number }}</p>
            </div>
            <div class="text-right">
                <div class="text-sm text-gray-500 mb-2">
                    Completion: <span id="completionPercentage" class="font-medium">{{ $completionPercentage }}%</span>
                </div>
                <div class="w-32 bg-gray-200 rounded-full h-2">
                    <div id="completionBar" class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ $completionPercentage }}%"></div>
                </div>
                <div id="saveStatus" class="text-xs text-gray-500 mt-2"></div>
            </div>
        </div>

        @if(isset($vehiclePhotoValidation) && !$vehiclePhotoValidation['valid'])
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded mb-6">
            <strong>Missing Vehicle Photos:</strong> {{ implode(', ', array_map(fn($l) => ucwords(str_replace('_', ' ', $l)), $vehiclePhotoValidation['missing'])) }}
        </div>
        @endif

        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('customer.applications.update', $application) }}" method="POST" id="applicationForm">
            @csrf
            @method('PUT')
            @include('customer.applications._form', ['application' => $application])
        </form>

        <!-- Submit Application Button -->
        @if($application->status === 'draft')
        <div class="mt-6 bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Ready to Submit?</h3>
                    <p class="text-sm text-gray-500">Once submitted, your application will be reviewed by our team.</p>
                </div>
                <form action="{{ route('customer.applications.submit', $application) }}" method="POST" onsubmit="return confirm('Are you sure you want to submit this application? You won\'t be able to edit it after submission.')">
                    @csrf
                    <button type="submit" class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition">
                        Submit Application for Review
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Auto-save functionality
    let saveTimeout;
    const form = document.getElementById('applicationForm');
    const saveStatus = document.getElementById('saveStatus');
    
    function autoSave() {
        clearTimeout(saveTimeout);
        saveTimeout = setTimeout(() => {
            saveDraft();
        }, 30000); // Auto-save every 30 seconds of inactivity
    }

    function saveDraft() {
        const formData = new FormData(form);
        saveStatus.textContent = 'Saving...';
        
        fetch('{{ route("customer.applications.save-draft", $application) }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                saveStatus.textContent = 'Saved at ' + data.updated_at;
                document.getElementById('completionPercentage').textContent = data.completion_percentage + '%';
                document.getElementById('completionBar').style.width = data.completion_percentage + '%';
            } else {
                saveStatus.textContent = 'Save failed';
            }
        })
        .catch(() => {
            saveStatus.textContent = 'Save failed';
        });
    }

    // Listen for form changes
    form.addEventListener('input', autoSave);

    // Unsaved changes warning
    let formChanged = false;
    form.addEventListener('change', () => { formChanged = true; });
    
    window.addEventListener('beforeunload', (e) => {
        if (formChanged) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    form.addEventListener('submit', () => { formChanged = false; });
</script>
@endpush
@endsection

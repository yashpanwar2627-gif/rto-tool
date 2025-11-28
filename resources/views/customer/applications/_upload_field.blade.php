@php
    $fieldId = $category . ($photoLabel ?? '');
    $hasExisting = isset($existingDoc) && $existingDoc;
    $isCompact = $compact ?? false;
@endphp

<div class="{{ $isCompact ? '' : 'border border-gray-200 rounded-lg p-4' }}">
    @if(!$isCompact)
    <h3 class="text-md font-medium text-gray-900 mb-1">{{ $label }} {{ $required ? '*' : '' }}</h3>
    <p class="text-sm text-gray-500 mb-3">{{ $description }}</p>
    @endif

    <div class="upload-zone relative" 
         id="upload-zone-{{ $fieldId }}"
         data-category="{{ $category }}"
         data-label="{{ $photoLabel ?? '' }}"
         data-application-id="{{ $application?->id ?? '' }}">
        
        <!-- Existing Document Preview -->
        <div id="preview-{{ $fieldId }}" class="{{ $hasExisting ? '' : 'hidden' }}">
            <div class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded-lg">
                <div class="flex items-center">
                    @if($hasExisting && str_starts_with($existingDoc->file_type ?? '', 'image'))
                    <img src="{{ route('customer.documents.show', $existingDoc->id ?? 0) }}" 
                         class="w-12 h-12 object-cover rounded mr-3" alt="Preview">
                    @else
                    <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm font-medium text-gray-900" id="filename-{{ $fieldId }}">
                            {{ $hasExisting ? $existingDoc->original_filename : '' }}
                        </p>
                        <p class="text-xs text-green-600">
                            <span class="status-badge">{{ $hasExisting ? ucfirst($existingDoc->status) : 'Uploaded' }}</span>
                        </p>
                    </div>
                </div>
                <button type="button" onclick="removeFile('{{ $fieldId }}')" class="text-red-500 hover:text-red-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Drop Zone -->
        <div id="dropzone-{{ $fieldId }}" 
             class="dropzone border-2 border-dashed border-gray-300 rounded-lg p-{{ $isCompact ? '4' : '6' }} text-center hover:border-blue-400 hover:bg-blue-50 transition cursor-pointer {{ $hasExisting ? 'hidden' : '' }}"
             ondragover="handleDragOver(event, '{{ $fieldId }}')"
             ondragleave="handleDragLeave(event, '{{ $fieldId }}')"
             ondrop="handleDrop(event, '{{ $fieldId }}')"
             onclick="document.getElementById('file-{{ $fieldId }}').click()">
            
            <input type="file" 
                   id="file-{{ $fieldId }}" 
                   class="hidden" 
                   accept="image/jpeg,image/png,image/jpg,application/pdf"
                   onchange="handleFileSelect(event, '{{ $fieldId }}')">
            
            <div class="upload-icon">
                <svg class="mx-auto h-{{ $isCompact ? '8' : '12' }} w-{{ $isCompact ? '8' : '12' }} text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            
            @if($isCompact)
            <p class="mt-1 text-xs text-gray-600">{{ $label }}</p>
            <p class="text-xs text-gray-400">Drop or click</p>
            @else
            <p class="mt-2 text-sm text-gray-600">
                <span class="font-medium text-blue-600">Click to upload</span> or drag and drop
            </p>
            <p class="mt-1 text-xs text-gray-500">JPG, PNG up to 5MB or PDF up to 10MB</p>
            @endif
        </div>

        <!-- Upload Progress -->
        <div id="progress-{{ $fieldId }}" class="hidden mt-2">
            <div class="flex items-center">
                <div class="flex-1 bg-gray-200 rounded-full h-2">
                    <div id="progress-bar-{{ $fieldId }}" class="bg-blue-600 h-2 rounded-full transition-all" style="width: 0%"></div>
                </div>
                <span id="progress-text-{{ $fieldId }}" class="ml-2 text-sm text-gray-600">0%</span>
            </div>
        </div>

        <!-- Error Message -->
        <div id="error-{{ $fieldId }}" class="hidden mt-2 text-sm text-red-600"></div>
    </div>
</div>

<script>
function handleDragOver(event, fieldId) {
    event.preventDefault();
    event.stopPropagation();
    document.getElementById('dropzone-' + fieldId).classList.add('border-blue-500', 'bg-blue-50');
}

function handleDragLeave(event, fieldId) {
    event.preventDefault();
    event.stopPropagation();
    document.getElementById('dropzone-' + fieldId).classList.remove('border-blue-500', 'bg-blue-50');
}

function handleDrop(event, fieldId) {
    event.preventDefault();
    event.stopPropagation();
    document.getElementById('dropzone-' + fieldId).classList.remove('border-blue-500', 'bg-blue-50');
    
    const files = event.dataTransfer.files;
    if (files.length > 0) {
        uploadFile(files[0], fieldId);
    }
}

function handleFileSelect(event, fieldId) {
    const files = event.target.files;
    if (files.length > 0) {
        uploadFile(files[0], fieldId);
    }
}

function uploadFile(file, fieldId) {
    const zone = document.getElementById('upload-zone-' + fieldId);
    const category = zone.dataset.category;
    const label = zone.dataset.label;
    const applicationId = zone.dataset.applicationId;
    
    // Validate file
    const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
    if (!validTypes.includes(file.type)) {
        showError(fieldId, 'Invalid file type. Only JPG, PNG, and PDF are allowed.');
        return;
    }
    
    const maxSize = file.type === 'application/pdf' ? 10 * 1024 * 1024 : 5 * 1024 * 1024;
    if (file.size > maxSize) {
        showError(fieldId, file.type === 'application/pdf' ? 'PDF must be under 10MB.' : 'Image must be under 5MB.');
        return;
    }
    
    if (!applicationId) {
        // Store file locally for new applications
        showPreview(fieldId, file);
        return;
    }
    
    // Upload file
    const formData = new FormData();
    formData.append('file', file);
    formData.append('category', category);
    if (label) formData.append('label', label);
    
    showProgress(fieldId);
    
    fetch(`/customer/applications/${applicationId}/documents`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        hideProgress(fieldId);
        if (data.success) {
            showUploadedPreview(fieldId, data.document, file);
        } else {
            showError(fieldId, data.message || 'Upload failed');
        }
    })
    .catch(error => {
        hideProgress(fieldId);
        showError(fieldId, 'Upload failed. Please try again.');
    });
}

function showProgress(fieldId) {
    document.getElementById('dropzone-' + fieldId).classList.add('hidden');
    document.getElementById('progress-' + fieldId).classList.remove('hidden');
    document.getElementById('error-' + fieldId).classList.add('hidden');
    
    // Simulate progress
    let progress = 0;
    const interval = setInterval(() => {
        progress += 10;
        if (progress <= 90) {
            document.getElementById('progress-bar-' + fieldId).style.width = progress + '%';
            document.getElementById('progress-text-' + fieldId).textContent = progress + '%';
        } else {
            clearInterval(interval);
        }
    }, 100);
}

function hideProgress(fieldId) {
    document.getElementById('progress-' + fieldId).classList.add('hidden');
    document.getElementById('progress-bar-' + fieldId).style.width = '0%';
}

function showPreview(fieldId, file) {
    document.getElementById('dropzone-' + fieldId).classList.add('hidden');
    document.getElementById('preview-' + fieldId).classList.remove('hidden');
    document.getElementById('filename-' + fieldId).textContent = file.name;
    
    // Show image preview if it's an image
    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.querySelector('#preview-' + fieldId + ' img');
            if (img) {
                img.src = e.target.result;
            }
        };
        reader.readAsDataURL(file);
    }
}

function showUploadedPreview(fieldId, docData, file) {
    window.document.getElementById('dropzone-' + fieldId).classList.add('hidden');
    window.document.getElementById('preview-' + fieldId).classList.remove('hidden');
    window.document.getElementById('filename-' + fieldId).textContent = docData.original_filename;
}

function showError(fieldId, message) {
    const errorEl = document.getElementById('error-' + fieldId);
    errorEl.textContent = message;
    errorEl.classList.remove('hidden');
    document.getElementById('dropzone-' + fieldId).classList.remove('hidden');
}

function removeFile(fieldId) {
    document.getElementById('preview-' + fieldId).classList.add('hidden');
    document.getElementById('dropzone-' + fieldId).classList.remove('hidden');
    document.getElementById('file-' + fieldId).value = '';
    document.getElementById('error-' + fieldId).classList.add('hidden');
}
</script>

@php
    $vehicleDetail = $application?->vehicleDetail;
    $documents = $application ? $application->documents->groupBy('category') : collect();
@endphp

<!-- Leaflet CSS for Map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- Validation Error Alert -->
<div id="validationAlert" class="hidden bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
    <div class="flex items-center">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
        </svg>
        <span id="validationMessage">Please fill all required fields before proceeding.</span>
    </div>
</div>

<!-- Multi-Step Progress -->
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div class="flex items-center cursor-pointer step-indicator" data-step="1">
            <div class="step-circle w-10 h-10 rounded-full flex items-center justify-center bg-blue-600 text-white font-semibold" id="circle-1">1</div>
            <span class="ml-2 text-sm font-medium text-gray-900" id="label-1">Basic Info</span>
        </div>
        <div class="flex-1 h-1 mx-4 bg-gray-200"><div class="step-progress h-full bg-blue-600 transition-all" id="progress-1" style="width: 0%"></div></div>
        <div class="flex items-center cursor-pointer step-indicator" data-step="2">
            <div class="step-circle w-10 h-10 rounded-full flex items-center justify-center bg-gray-200 text-gray-600 font-semibold" id="circle-2">2</div>
            <span class="ml-2 text-sm font-medium text-gray-500" id="label-2">Ownership</span>
        </div>
        <div class="flex-1 h-1 mx-4 bg-gray-200"><div class="step-progress h-full bg-blue-600 transition-all" id="progress-2" style="width: 0%"></div></div>
        <div class="flex items-center cursor-pointer step-indicator" data-step="3">
            <div class="step-circle w-10 h-10 rounded-full flex items-center justify-center bg-gray-200 text-gray-600 font-semibold" id="circle-3">3</div>
            <span class="ml-2 text-sm font-medium text-gray-500" id="label-3">Vehicle</span>
        </div>
        <div class="flex-1 h-1 mx-4 bg-gray-200"><div class="step-progress h-full bg-blue-600 transition-all" id="progress-3" style="width: 0%"></div></div>
        <div class="flex items-center cursor-pointer step-indicator" data-step="4">
            <div class="step-circle w-10 h-10 rounded-full flex items-center justify-center bg-gray-200 text-gray-600 font-semibold" id="circle-4">4</div>
            <span class="ml-2 text-sm font-medium text-gray-500" id="label-4">Documents</span>
        </div>
    </div>
</div>

<!-- Step 1: Basic Information -->
<div class="step-content" id="step-1">
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Step 1: Basic Information</h2>
            <p class="text-sm text-gray-500">Vehicle RC, Insurance, PUCC, and Aadhar details</p>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="vehicle_rc" class="block text-sm font-medium text-gray-700 mb-1">Vehicle RC Number *</label>
                <input type="text" name="vehicle_rc" id="vehicle_rc" data-required="true"
                    value="{{ old('vehicle_rc', $vehicleDetail?->vehicle_rc) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="MH12AB1234">
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
            </div>
            <div>
                <label for="insurance_policy" class="block text-sm font-medium text-gray-700 mb-1">Insurance Policy Number *</label>
                <input type="text" name="insurance_policy" id="insurance_policy" data-required="true"
                    value="{{ old('insurance_policy', $vehicleDetail?->insurance_policy) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
            </div>
            <div>
                <label for="insurance_expiry" class="block text-sm font-medium text-gray-700 mb-1">Insurance Expiry Date</label>
                <input type="date" name="insurance_expiry" id="insurance_expiry"
                    value="{{ old('insurance_expiry', $vehicleDetail?->insurance_expiry?->format('Y-m-d')) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="pucc_number" class="block text-sm font-medium text-gray-700 mb-1">PUCC/Freight Number *</label>
                <input type="text" name="pucc_number" id="pucc_number" data-required="true"
                    value="{{ old('pucc_number', $vehicleDetail?->pucc_number) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
            </div>
            <div>
                <label for="pucc_expiry" class="block text-sm font-medium text-gray-700 mb-1">PUCC Expiry Date</label>
                <input type="date" name="pucc_expiry" id="pucc_expiry"
                    value="{{ old('pucc_expiry', $vehicleDetail?->pucc_expiry?->format('Y-m-d')) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="aadhar_number" class="block text-sm font-medium text-gray-700 mb-1">Aadhar Card Number *</label>
                <input type="text" name="aadhar_number" id="aadhar_number" data-required="true" data-pattern="^\d{12}$" data-pattern-msg="Aadhar must be 12 digits"
                    value="{{ old('aadhar_number', $vehicleDetail?->aadhar_number) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="123456789012" maxlength="12">
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
            </div>
            <div>
                <label for="tax_receipt_number" class="block text-sm font-medium text-gray-700 mb-1">Tax Receipt Number</label>
                <input type="text" name="tax_receipt_number" id="tax_receipt_number"
                    value="{{ old('tax_receipt_number', $vehicleDetail?->tax_receipt_number) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Enter tax receipt number">
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
            <button type="button" onclick="validateAndNext(2)" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                Next: Ownership Details →
            </button>
        </div>
    </div>
</div>

<!-- Step 2: Ownership Details -->
<div class="step-content hidden" id="step-2">
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Step 2: Ownership Details</h2>
            <p class="text-sm text-gray-500">Owner/Driver information and contact details</p>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="owner_name" class="block text-sm font-medium text-gray-700 mb-1">Owner Name *</label>
                <input type="text" name="owner_name" id="owner_name" data-required="true"
                    value="{{ old('owner_name', $vehicleDetail?->owner_name) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
            </div>
            <div>
                <label for="driver_name" class="block text-sm font-medium text-gray-700 mb-1">Driver Name</label>
                <input type="text" name="driver_name" id="driver_name"
                    value="{{ old('driver_name', $vehicleDetail?->driver_name) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="co_owner_name" class="block text-sm font-medium text-gray-700 mb-1">Co-owner Name</label>
                <input type="text" name="co_owner_name" id="co_owner_name"
                    value="{{ old('co_owner_name', $vehicleDetail?->co_owner_name) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="mobile_number" class="block text-sm font-medium text-gray-700 mb-1">Mobile Number *</label>
                <input type="text" name="mobile_number" id="mobile_number" data-required="true" data-pattern="^\d{10}$" data-pattern-msg="Mobile must be 10 digits"
                    value="{{ old('mobile_number', $vehicleDetail?->mobile_number) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="9876543210" maxlength="10">
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" id="email"
                    value="{{ old('email', $vehicleDetail?->email) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="example@email.com">
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
            </div>
            <div class="md:col-span-2">
                <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location *</label>
                <div class="flex gap-2">
                    <input type="text" name="location" id="location" data-required="true"
                        value="{{ old('location', $vehicleDetail?->location) }}"
                        class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter location or select from map">
                    <button type="button" onclick="openMapModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded-lg text-gray-700 transition flex items-center">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Map
                    </button>
                </div>
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $vehicleDetail?->latitude) }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $vehicleDetail?->longitude) }}">
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 flex justify-between">
            <button type="button" onclick="goToStep(1)" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition">← Back</button>
            <button type="button" onclick="validateAndNext(3)" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">Next: Vehicle Details →</button>
        </div>
    </div>
</div>

<!-- Step 3: Vehicle Details -->
<div class="step-content hidden" id="step-3">
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Step 3: Vehicle Details</h2>
            <p class="text-sm text-gray-500">Vehicle number, chassis, engine and registration details</p>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                <select name="state" id="state" data-required="true"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select State</option>
                    @foreach($states ?? [] as $state)
                        <option value="{{ $state->name }}" data-state-id="{{ $state->id }}"
                            {{ old('state', $vehicleDetail?->state) == $state->name ? 'selected' : '' }}>
                            {{ $state->name }}
                        </option>
                    @endforeach
                </select>
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
            </div>
            <div>
                <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City/District *</label>
                <div class="relative" id="district-dropdown-container">
                    <input type="text" id="district-search" placeholder="Search district..." 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        autocomplete="off">
                    <input type="hidden" name="city" id="city" data-required="true" value="{{ old('city', $vehicleDetail?->city) }}">
                    <div id="district-dropdown" class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto hidden">
                    </div>
                </div>
                <input type="hidden" id="selected_city" value="{{ old('city', $vehicleDetail?->city) }}">
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
            </div>
            <div>
                <label for="vehicle_number" class="block text-sm font-medium text-gray-700 mb-1">Vehicle Number *</label>
                <input type="text" name="vehicle_number" id="vehicle_number" data-required="true"
                    value="{{ old('vehicle_number', $vehicleDetail?->vehicle_number) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
            </div>
            <div>
                <label for="chassis_number" class="block text-sm font-medium text-gray-700 mb-1">Chassis Number *</label>
                <input type="text" name="chassis_number" id="chassis_number" data-required="true" data-pattern="^[A-Za-z0-9]{17}$" data-pattern-msg="Chassis must be 17 alphanumeric"
                    value="{{ old('chassis_number', $vehicleDetail?->chassis_number) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" maxlength="17">
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
            </div>
            <div>
                <label for="engine_number" class="block text-sm font-medium text-gray-700 mb-1">Engine Number *</label>
                <input type="text" name="engine_number" id="engine_number" data-required="true" data-pattern="^[A-Za-z0-9]{6,20}$" data-pattern-msg="Engine must be 6-20 alphanumeric"
                    value="{{ old('engine_number', $vehicleDetail?->engine_number) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" maxlength="20">
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
            </div>
            <div>
                <label for="registration_form_number" class="block text-sm font-medium text-gray-700 mb-1">Registered Phone No</label>
                <input type="text" name="registration_form_number" id="registration_form_number"
                    value="{{ old('registration_form_number', $vehicleDetail?->registration_form_number) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Enter registered phone number" maxlength="10">
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 flex justify-between">
            <button type="button" onclick="goToStep(2)" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition">← Back</button>
            <button type="button" onclick="validateAndNext(4)" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">Next: Upload Documents →</button>
        </div>
    </div>
</div>

<!-- Step 4: Document Uploads -->
<div class="step-content hidden" id="step-4">
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Step 4: Upload Documents</h2>
            <p class="text-sm text-gray-500">Upload all required documents (JPG, PNG up to 5MB or PDF up to 10MB)</p>
        </div>
        <div class="p-6 space-y-6">
            <!-- Custom File Upload Style -->
            <style>
                .custom-file-input {
                    position: relative;
                    display: inline-block;
                    width: 100%;
                }
                .custom-file-input input[type="file"] {
                    position: absolute;
                    left: 0;
                    top: 0;
                    opacity: 0;
                    width: 100%;
                    height: 100%;
                    cursor: pointer;
                }
                .custom-file-label {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 12px 16px;
                    background-color: #f3f4f6;
                    border: 2px dashed #d1d5db;
                    border-radius: 8px;
                    cursor: pointer;
                    transition: all 0.2s;
                }
                .custom-file-label:hover {
                    background-color: #e5e7eb;
                    border-color: #3b82f6;
                }
                .custom-file-label.has-file {
                    background-color: #ecfdf5;
                    border-color: #10b981;
                    border-style: solid;
                }
            </style>

            <!-- Document Upload Fields - Custom styled file inputs -->
            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Vehicle RC Document *</h3>
                <p class="text-sm text-gray-500 mb-3">Upload your Vehicle Registration Certificate</p>
                <div class="custom-file-input">
                    <div class="custom-file-label" id="label-vehicle_rc">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span class="file-name text-gray-600">Click to upload file</span>
                    </div>
                    <input type="file" name="documents[vehicle_rc]" accept="image/jpeg,image/png,image/jpg,application/pdf" onchange="updateFileName(this, 'label-vehicle_rc')">
                </div>
                @if($application && $documents->get('vehicle_rc')?->first())
                @php $doc = $documents->get('vehicle_rc')->first(); @endphp
                <div class="mt-3 p-3 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-vehicle_rc">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $doc->original_filename }}</p>
                            <p class="text-xs text-green-600">✓ Uploaded</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $doc) }}', '{{ $doc->original_filename }}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View
                            </button>
                            <button type="button" onclick="deleteExistingDocument({{ $doc->id }}, 'existing-vehicle_rc')" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-medium rounded-lg transition">Remove</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Insurance Document *</h3>
                <p class="text-sm text-gray-500 mb-3">Upload your vehicle insurance policy</p>
                <div class="custom-file-input">
                    <div class="custom-file-label" id="label-insurance">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span class="file-name text-gray-600">Click to upload file</span>
                    </div>
                    <input type="file" name="documents[insurance]" accept="image/jpeg,image/png,image/jpg,application/pdf" onchange="updateFileName(this, 'label-insurance')">
                </div>
                @if($application && $documents->get('insurance')?->first())
                @php $doc = $documents->get('insurance')->first(); @endphp
                <div class="mt-3 p-3 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-insurance">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $doc->original_filename }}</p>
                            <p class="text-xs text-green-600">✓ Uploaded</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $doc) }}', '{{ $doc->original_filename }}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View
                            </button>
                            <button type="button" onclick="deleteExistingDocument({{ $doc->id }}, 'existing-insurance')" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-medium rounded-lg transition">Remove</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">PUCC/Freight Receipt *</h3>
                <p class="text-sm text-gray-500 mb-3">Upload your Pollution Under Control Certificate</p>
                <div class="custom-file-input">
                    <div class="custom-file-label" id="label-pucc">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span class="file-name text-gray-600">Click to upload file</span>
                    </div>
                    <input type="file" name="documents[pucc]" accept="image/jpeg,image/png,image/jpg,application/pdf" onchange="updateFileName(this, 'label-pucc')">
                </div>
                @if($application && $documents->get('pucc')?->first())
                @php $doc = $documents->get('pucc')->first(); @endphp
                <div class="mt-3 p-3 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-pucc">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $doc->original_filename }}</p>
                            <p class="text-xs text-green-600">✓ Uploaded</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $doc) }}', '{{ $doc->original_filename }}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View
                            </button>
                            <button type="button" onclick="deleteExistingDocument({{ $doc->id }}, 'existing-pucc')" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-medium rounded-lg transition">Remove</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Aadhar Card *</h3>
                <p class="text-sm text-gray-500 mb-3">Upload your Aadhar Card (front and back)</p>
                <div class="custom-file-input">
                    <div class="custom-file-label" id="label-aadhar">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span class="file-name text-gray-600">Click to upload file</span>
                    </div>
                    <input type="file" name="documents[aadhar]" accept="image/jpeg,image/png,image/jpg,application/pdf" onchange="updateFileName(this, 'label-aadhar')">
                </div>
                @if($application && $documents->get('aadhar')?->first())
                @php $doc = $documents->get('aadhar')->first(); @endphp
                <div class="mt-3 p-3 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-aadhar">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $doc->original_filename }}</p>
                            <p class="text-xs text-green-600">✓ Uploaded</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $doc) }}', '{{ $doc->original_filename }}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View
                            </button>
                            <button type="button" onclick="deleteExistingDocument({{ $doc->id }}, 'existing-aadhar')" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-medium rounded-lg transition">Remove</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Tax Receipt</h3>
                <p class="text-sm text-gray-500 mb-3">Upload your vehicle tax receipt</p>
                <div class="custom-file-input">
                    <div class="custom-file-label" id="label-tax_receipt">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span class="file-name text-gray-600">Click to upload file</span>
                    </div>
                    <input type="file" name="documents[tax_receipt]" accept="image/jpeg,image/png,image/jpg,application/pdf" onchange="updateFileName(this, 'label-tax_receipt')">
                </div>
                @if($application && $documents->get('tax_receipt')?->first())
                @php $doc = $documents->get('tax_receipt')->first(); @endphp
                <div class="mt-3 p-3 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-tax_receipt">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $doc->original_filename }}</p>
                            <p class="text-xs text-green-600">✓ Uploaded</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $doc) }}', '{{ $doc->original_filename }}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View
                            </button>
                            <button type="button" onclick="deleteExistingDocument({{ $doc->id }}, 'existing-tax_receipt')" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-medium rounded-lg transition">Remove</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Photo of Owner *</h3>
                <p class="text-sm text-gray-500 mb-3">Upload a recent passport size photo of the owner</p>
                <div class="custom-file-input">
                    <div class="custom-file-label" id="label-owner_photo">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span class="file-name text-gray-600">Click to upload file</span>
                    </div>
                    <input type="file" name="documents[owner_photo]" accept="image/jpeg,image/png,image/jpg" onchange="updateFileName(this, 'label-owner_photo')">
                </div>
                @if($application && $documents->get('owner_photo')?->first())
                @php $doc = $documents->get('owner_photo')->first(); @endphp
                <div class="mt-3 p-3 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-owner_photo">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $doc->original_filename }}</p>
                            <p class="text-xs text-green-600">✓ Uploaded</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $doc) }}', '{{ $doc->original_filename }}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View
                            </button>
                            <button type="button" onclick="deleteExistingDocument({{ $doc->id }}, 'existing-owner_photo')" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-medium rounded-lg transition">Remove</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Photo of Present Driver</h3>
                <p class="text-sm text-gray-500 mb-3">Upload a recent passport size photo of the present driver</p>
                <div class="custom-file-input">
                    <div class="custom-file-label" id="label-driver_photo">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span class="file-name text-gray-600">Click to upload file</span>
                    </div>
                    <input type="file" name="documents[driver_photo]" accept="image/jpeg,image/png,image/jpg" onchange="updateFileName(this, 'label-driver_photo')">
                </div>
                @if($application && $documents->get('driver_photo')?->first())
                @php $doc = $documents->get('driver_photo')->first(); @endphp
                <div class="mt-3 p-3 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-driver_photo">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $doc->original_filename }}</p>
                            <p class="text-xs text-green-600">✓ Uploaded</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $doc) }}', '{{ $doc->original_filename }}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View
                            </button>
                            <button type="button" onclick="deleteExistingDocument({{ $doc->id }}, 'existing-driver_photo')" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-medium rounded-lg transition">Remove</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-2">Chassis to Chassis Video *</h3>
                <p class="text-sm text-gray-500 mb-3">Upload a video showing chassis number verification (MP4, MOV, AVI up to 50MB)</p>
                <div class="custom-file-input">
                    <div class="custom-file-label" id="label-chassis_video">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span class="file-name text-gray-600">Click to upload file</span>
                    </div>
                    <input type="file" name="documents[chassis_video]" accept="video/mp4,video/quicktime,video/x-msvideo,video/avi" onchange="updateFileName(this, 'label-chassis_video')">
                </div>
                @if($application && $documents->get('chassis_video')?->first())
                @php $doc = $documents->get('chassis_video')->first(); @endphp
                <div class="mt-3 p-3 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-chassis_video">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $doc->original_filename }}</p>
                            <p class="text-xs text-green-600">✓ Uploaded</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $doc) }}', '{{ $doc->original_filename }}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View
                            </button>
                            <button type="button" onclick="deleteExistingDocument({{ $doc->id }}, 'existing-chassis_video')" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-medium rounded-lg transition">Remove</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Fitness Certificate</h3>
                <p class="text-sm text-gray-500 mb-3">Upload your vehicle fitness certificate</p>
                <div class="custom-file-input">
                    <div class="custom-file-label" id="label-fitness_certificate">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span class="file-name text-gray-600">Click to upload file</span>
                    </div>
                    <input type="file" name="documents[fitness_certificate]" accept="image/jpeg,image/png,image/jpg,application/pdf" onchange="updateFileName(this, 'label-fitness_certificate')">
                </div>
                @if($application && $documents->get('fitness_certificate')?->first())
                @php $doc = $documents->get('fitness_certificate')->first(); @endphp
                <div class="mt-3 p-3 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-fitness_certificate">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $doc->original_filename }}</p>
                            <p class="text-xs text-green-600">✓ Uploaded</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $doc) }}', '{{ $doc->original_filename }}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View
                            </button>
                            <button type="button" onclick="deleteExistingDocument({{ $doc->id }}, 'existing-fitness_certificate')" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-medium rounded-lg transition">Remove</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">GPS Certificate</h3>
                <p class="text-sm text-gray-500 mb-3">Upload your GPS certificate</p>
                <div class="custom-file-input">
                    <div class="custom-file-label" id="label-gps_certificate">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span class="file-name text-gray-600">Click to upload file</span>
                    </div>
                    <input type="file" name="documents[gps_certificate]" accept="image/jpeg,image/png,image/jpg,application/pdf" onchange="updateFileName(this, 'label-gps_certificate')">
                </div>
                @if($application && $documents->get('gps_certificate')?->first())
                @php $doc = $documents->get('gps_certificate')->first(); @endphp
                <div class="mt-3 p-3 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-gps_certificate">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $doc->original_filename }}</p>
                            <p class="text-xs text-green-600">✓ Uploaded</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $doc) }}', '{{ $doc->original_filename }}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View
                            </button>
                            <button type="button" onclick="deleteExistingDocument({{ $doc->id }}, 'existing-gps_certificate')" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-medium rounded-lg transition">Remove</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Speed Control Certificate</h3>
                <p class="text-sm text-gray-500 mb-3">Upload your speed control certificate</p>
                <div class="custom-file-input">
                    <div class="custom-file-label" id="label-speed_control_certificate">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span class="file-name text-gray-600">Click to upload file</span>
                    </div>
                    <input type="file" name="documents[speed_control_certificate]" accept="image/jpeg,image/png,image/jpg,application/pdf" onchange="updateFileName(this, 'label-speed_control_certificate')">
                </div>
                @if($application && $documents->get('speed_control_certificate')?->first())
                @php $doc = $documents->get('speed_control_certificate')->first(); @endphp
                <div class="mt-3 p-3 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-speed_control_certificate">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $doc->original_filename }}</p>
                            <p class="text-xs text-green-600">✓ Uploaded</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $doc) }}', '{{ $doc->original_filename }}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View
                            </button>
                            <button type="button" onclick="deleteExistingDocument({{ $doc->id }}, 'existing-speed_control_certificate')" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-medium rounded-lg transition">Remove</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Old Fitness Certificate</h3>
                <p class="text-sm text-gray-500 mb-3">Upload your old fitness certificate</p>
                <div class="custom-file-input">
                    <div class="custom-file-label" id="label-old_fitness_certificate">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span class="file-name text-gray-600">Click to upload file</span>
                    </div>
                    <input type="file" name="documents[old_fitness_certificate]" accept="image/jpeg,image/png,image/jpg,application/pdf" onchange="updateFileName(this, 'label-old_fitness_certificate')">
                </div>
                @if($application && $documents->get('old_fitness_certificate')?->first())
                @php $doc = $documents->get('old_fitness_certificate')->first(); @endphp
                <div class="mt-3 p-3 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-old_fitness_certificate">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $doc->original_filename }}</p>
                            <p class="text-xs text-green-600">✓ Uploaded</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $doc) }}', '{{ $doc->original_filename }}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View
                            </button>
                            <button type="button" onclick="deleteExistingDocument({{ $doc->id }}, 'existing-old_fitness_certificate')" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-medium rounded-lg transition">Remove</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Vehicle Chassis No Photo</h3>
                <p class="text-sm text-gray-500 mb-3">Upload a photo of the vehicle chassis number</p>
                <div class="custom-file-input">
                    <div class="custom-file-label" id="label-chassis_photo">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span class="file-name text-gray-600">Click to upload file</span>
                    </div>
                    <input type="file" name="documents[chassis_photo]" accept="image/jpeg,image/png,image/jpg" onchange="updateFileName(this, 'label-chassis_photo')">
                </div>
                @if($application && $documents->get('chassis_photo')?->first())
                @php $doc = $documents->get('chassis_photo')->first(); @endphp
                <div class="mt-3 p-3 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-chassis_photo">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $doc->original_filename }}</p>
                            <p class="text-xs text-green-600">✓ Uploaded</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $doc) }}', '{{ $doc->original_filename }}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View
                            </button>
                            <button type="button" onclick="deleteExistingDocument({{ $doc->id }}, 'existing-chassis_photo')" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-medium rounded-lg transition">Remove</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-2">Vehicle Photos (4 Sides) *</h3>
                <p class="text-sm text-gray-500 mb-4">Upload photos of your vehicle from all 4 sides</p>
                @php
                    $vehiclePhotos = $documents->get('vehicle_photo') ?? collect();
                    $frontPhoto = $vehiclePhotos->firstWhere('label', 'front');
                    $backPhoto = $vehiclePhotos->firstWhere('label', 'back');
                    $leftPhoto = $vehiclePhotos->firstWhere('label', 'left_side');
                    $rightPhoto = $vehiclePhotos->firstWhere('label', 'right_side');
                @endphp
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Front View</label>
                        <div class="custom-file-input">
                            <div class="custom-file-label" id="label-vehicle_photo_front">
                                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                <span class="file-name text-gray-600">Click to upload</span>
                            </div>
                            <input type="file" name="documents[vehicle_photo_front]" accept="image/jpeg,image/png,image/jpg" onchange="updateFileName(this, 'label-vehicle_photo_front')">
                        </div>
                        @if($frontPhoto)
                        <div class="mt-2 p-2 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-vehicle_photo_front">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="text-xs text-gray-700 truncate max-w-[120px]">{{ $frontPhoto->original_filename }}</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $frontPhoto) }}', '{{ $frontPhoto->original_filename }}')" class="px-2 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded">View</button>
                                    <button type="button" onclick="deleteExistingDocument({{ $frontPhoto->id }}, 'existing-vehicle_photo_front')" class="px-2 py-1 bg-red-100 hover:bg-red-200 text-red-600 text-xs rounded">Remove</button>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Back View</label>
                        <div class="custom-file-input">
                            <div class="custom-file-label" id="label-vehicle_photo_back">
                                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                <span class="file-name text-gray-600">Click to upload</span>
                            </div>
                            <input type="file" name="documents[vehicle_photo_back]" accept="image/jpeg,image/png,image/jpg" onchange="updateFileName(this, 'label-vehicle_photo_back')">
                        </div>
                        @if($backPhoto)
                        <div class="mt-2 p-2 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-vehicle_photo_back">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="text-xs text-gray-700 truncate max-w-[120px]">{{ $backPhoto->original_filename }}</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $backPhoto) }}', '{{ $backPhoto->original_filename }}')" class="px-2 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded">View</button>
                                    <button type="button" onclick="deleteExistingDocument({{ $backPhoto->id }}, 'existing-vehicle_photo_back')" class="px-2 py-1 bg-red-100 hover:bg-red-200 text-red-600 text-xs rounded">Remove</button>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Left Side</label>
                        <div class="custom-file-input">
                            <div class="custom-file-label" id="label-vehicle_photo_left">
                                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                <span class="file-name text-gray-600">Click to upload</span>
                            </div>
                            <input type="file" name="documents[vehicle_photo_left]" accept="image/jpeg,image/png,image/jpg" onchange="updateFileName(this, 'label-vehicle_photo_left')">
                        </div>
                        @if($leftPhoto)
                        <div class="mt-2 p-2 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-vehicle_photo_left">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="text-xs text-gray-700 truncate max-w-[120px]">{{ $leftPhoto->original_filename }}</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $leftPhoto) }}', '{{ $leftPhoto->original_filename }}')" class="px-2 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded">View</button>
                                    <button type="button" onclick="deleteExistingDocument({{ $leftPhoto->id }}, 'existing-vehicle_photo_left')" class="px-2 py-1 bg-red-100 hover:bg-red-200 text-red-600 text-xs rounded">Remove</button>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Right Side</label>
                        <div class="custom-file-input">
                            <div class="custom-file-label" id="label-vehicle_photo_right">
                                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                <span class="file-name text-gray-600">Click to upload</span>
                            </div>
                            <input type="file" name="documents[vehicle_photo_right]" accept="image/jpeg,image/png,image/jpg" onchange="updateFileName(this, 'label-vehicle_photo_right')">
                        </div>
                        @if($rightPhoto)
                        <div class="mt-2 p-2 bg-green-50 rounded-lg border border-green-200 existing-doc" id="existing-vehicle_photo_right">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="text-xs text-gray-700 truncate max-w-[120px]">{{ $rightPhoto->original_filename }}</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <button type="button" onclick="viewExistingDocument('{{ route('processor.documents.show', $rightPhoto) }}', '{{ $rightPhoto->original_filename }}')" class="px-2 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded">View</button>
                                    <button type="button" onclick="deleteExistingDocument({{ $rightPhoto->id }}, 'existing-vehicle_photo_right')" class="px-2 py-1 bg-red-100 hover:bg-red-200 text-red-600 text-xs rounded">Remove</button>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-sm text-blue-700">
                    <strong>Note:</strong> Documents are optional during creation. You can upload them now or add them later after the application is created.
                </p>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 flex justify-between">
            <button type="button" onclick="goToStep(3)" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition">← Back</button>
            <div class="space-x-4">
                @if($application)
                <button type="button" onclick="saveDraft()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">Save Draft</button>
                <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition">Save Application</button>
                @else
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">Create Application</button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div id="toast" class="fixed top-4 right-4 z-50 hidden transform transition-all duration-300">
    <div id="toast-container" class="bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center max-w-md">
        <svg id="toast-icon" class="w-6 h-6 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
        </svg>
        <span id="toast-message" class="font-medium">Please fill all required fields</span>
    </div>
</div>

<script>
let currentStep = 1;
const totalSteps = 4;
let completedSteps = [];

// Toast notification function
function showToast(message, type = 'error') {
    const toast = document.getElementById('toast');
    const toastContainer = document.getElementById('toast-container');
    const toastMessage = document.getElementById('toast-message');
    const toastIcon = document.getElementById('toast-icon');
    
    toastMessage.textContent = message;
    
    // Change styling based on type
    if (type === 'error') {
        toastContainer.className = 'bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center max-w-md';
        toastIcon.innerHTML = '<path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>';
    } else if (type === 'success') {
        toastContainer.className = 'bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center max-w-md';
        toastIcon.innerHTML = '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>';
    }
    
    // Show toast with animation
    toast.classList.remove('hidden');
    toast.classList.add('animate-slide-in');
    
    // Auto hide after 4 seconds
    setTimeout(() => {
        toast.classList.add('hidden');
        toast.classList.remove('animate-slide-in');
    }, 4000);
}

// Validate current step
function validateCurrentStep(step) {
    const stepElement = document.getElementById(`step-${step}`);
    const requiredFields = stepElement.querySelectorAll('[data-required="true"]');
    let isValid = true;
    let firstInvalidField = null;
    let emptyFieldsCount = 0;
    
    // Clear previous errors
    stepElement.querySelectorAll('.field-error').forEach(error => {
        error.classList.add('hidden');
        error.textContent = '';
    });
    
    stepElement.querySelectorAll('input').forEach(input => {
        input.classList.remove('border-red-500', 'border-green-500');
    });
    
    requiredFields.forEach(field => {
        const value = field.value.trim();
        const errorElement = field.parentElement.querySelector('.field-error');
        
        // Check if field is empty
        if (!value) {
            isValid = false;
            emptyFieldsCount++;
            if (!firstInvalidField) firstInvalidField = field;
            field.classList.add('border-red-500');
            if (errorElement) {
                errorElement.textContent = 'This field is required';
                errorElement.classList.remove('hidden');
            }
            return;
        }
        
        // Check pattern validation
        const pattern = field.dataset.pattern;
        if (pattern && !new RegExp(pattern).test(value)) {
            isValid = false;
            if (!firstInvalidField) firstInvalidField = field;
            field.classList.add('border-red-500');
            if (errorElement) {
                errorElement.textContent = field.dataset.patternMsg || 'Invalid format';
                errorElement.classList.remove('hidden');
            }
        } else {
            field.classList.add('border-green-500');
        }
    });
    
    if (!isValid && firstInvalidField) {
        firstInvalidField.focus();
        if (emptyFieldsCount > 0) {
            showToast(`Please fill all ${emptyFieldsCount} required field(s) before proceeding to the next step.`, 'error');
        } else {
            showToast('Please correct the invalid fields before proceeding.', 'error');
        }
    }
    
    return isValid;
}

// Validate and move to next step
function validateAndNext(nextStep) {
    if (validateCurrentStep(currentStep)) {
        // Mark current step as completed
        if (!completedSteps.includes(currentStep)) {
            completedSteps.push(currentStep);
        }
        
        currentStep = nextStep;
        updateStepUI();
        showToast('Step completed successfully!', 'success');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

// Go to specific step
function goToStep(step) {
    if (step < currentStep || completedSteps.includes(step - 1) || step === 1) {
        currentStep = step;
        updateStepUI();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    } else {
        showToast('Please complete the previous steps first.', 'error');
    }
}

// Update step UI
function updateStepUI() {
    for (let i = 1; i <= totalSteps; i++) {
        const circle = document.getElementById(`circle-${i}`);
        const label = document.getElementById(`label-${i}`);
        const progress = document.getElementById(`progress-${i}`);
        
        if (completedSteps.includes(i)) {
            circle.className = 'step-circle w-10 h-10 rounded-full flex items-center justify-center bg-green-500 text-white font-semibold';
            circle.innerHTML = '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>';
            label.className = 'ml-2 text-sm font-medium text-green-600';
            if (progress) progress.style.width = '100%';
        } else if (i === currentStep) {
            circle.className = 'step-circle w-10 h-10 rounded-full flex items-center justify-center bg-blue-600 text-white font-semibold';
            circle.textContent = i;
            label.className = 'ml-2 text-sm font-medium text-gray-900';
            if (progress) progress.style.width = '0%';
        } else {
            circle.className = 'step-circle w-10 h-10 rounded-full flex items-center justify-center bg-gray-200 text-gray-600 font-semibold';
            circle.textContent = i;
            label.className = 'ml-2 text-sm font-medium text-gray-500';
            if (progress) progress.style.width = '0%';
        }
    }
    
    for (let i = 1; i <= totalSteps; i++) {
        const content = document.getElementById(`step-${i}`);
        if (i === currentStep) {
            content.classList.remove('hidden');
        } else {
            content.classList.add('hidden');
        }
    }
}

// Step indicator click handlers
document.querySelectorAll('.step-indicator').forEach(indicator => {
    indicator.addEventListener('click', () => {
        const step = parseInt(indicator.dataset.step);
        goToStep(step);
    });
});

// Real-time validation on blur
document.querySelectorAll('input[data-required="true"]').forEach(input => {
    input.addEventListener('blur', () => {
        const value = input.value.trim();
        const errorElement = input.parentElement.querySelector('.field-error');
        
        input.classList.remove('border-red-500', 'border-green-500');
        if (errorElement) errorElement.classList.add('hidden');
        
        if (!value) {
            input.classList.add('border-red-500');
            if (errorElement) {
                errorElement.textContent = 'This field is required';
                errorElement.classList.remove('hidden');
            }
        } else {
            const pattern = input.dataset.pattern;
            if (pattern && !new RegExp(pattern).test(value)) {
                input.classList.add('border-red-500');
                if (errorElement) {
                    errorElement.textContent = input.dataset.patternMsg || 'Invalid format';
                    errorElement.classList.remove('hidden');
                }
            } else {
                input.classList.add('border-green-500');
            }
        }
    });
});

// Warn before leaving with unsaved changes
@if($application)
let formChanged = false;
const form = document.getElementById('applicationForm');
form.addEventListener('change', () => { formChanged = true; });
window.addEventListener('beforeunload', (e) => {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = '';
    }
});
form.addEventListener('submit', () => { formChanged = false; });
@endif

// Delete existing document
function deleteExistingDocument(documentId, elementId) {
    if (!confirm('Are you sure you want to remove this document?')) {
        return;
    }
    
    fetch(`/customer/documents/${documentId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const element = document.getElementById(elementId);
            if (element) {
                element.remove();
            }
            showToast('Document removed successfully!', 'success');
        } else {
            showToast(data.message || 'Failed to remove document', 'error');
        }
    })
    .catch(() => {
        showToast('Failed to remove document', 'error');
    });
}

// Initialize
updateStepUI();

// Store file data for preview
let fileDataStore = {};

// Update file name when file is selected - show View button only
function updateFileName(input, labelId) {
    const label = document.getElementById(labelId);
    const fileNameSpan = label.querySelector('.file-name');
    const container = label.closest('.custom-file-input');
    
    // Remove existing preview info
    const existingPreview = container.parentElement.querySelector('.file-preview');
    if (existingPreview) {
        existingPreview.remove();
    }
    
    if (input.files && input.files.length > 0) {
        const file = input.files[0];
        const fileId = labelId + '_' + Date.now();
        
        fileNameSpan.textContent = file.name;
        fileNameSpan.classList.remove('text-gray-600');
        fileNameSpan.classList.add('text-green-600');
        label.classList.add('has-file');
        
        // Read and store file data
        const reader = new FileReader();
        reader.onload = function(e) {
            fileDataStore[fileId] = {
                data: e.target.result,
                type: file.type,
                name: file.name
            };
        };
        reader.readAsDataURL(file);
        
        // Create info container with View button
        const previewDiv = document.createElement('div');
        previewDiv.className = 'file-preview mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200';
        
        const fileType = file.type;
        const fileName = file.name.toLowerCase();
        
        // Determine icon based on file type
        let iconHtml = '';
        let iconBg = 'bg-blue-100';
        let iconColor = 'text-blue-600';
        
        if (fileType.startsWith('image/')) {
            iconHtml = `<svg class="w-6 h-6 ${iconColor}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>`;
            iconBg = 'bg-green-100';
            iconColor = 'text-green-600';
        } else if (fileType.startsWith('video/')) {
            iconHtml = `<svg class="w-6 h-6 ${iconColor}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>`;
            iconBg = 'bg-purple-100';
            iconColor = 'text-purple-600';
        } else if (fileType === 'application/pdf' || fileName.endsWith('.pdf')) {
            iconHtml = `<svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path></svg>`;
            iconBg = 'bg-red-100';
        } else {
            iconHtml = `<svg class="w-6 h-6 ${iconColor}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>`;
        }
        
        previewDiv.innerHTML = `
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 ${iconBg} rounded-lg flex items-center justify-center flex-shrink-0">
                    ${iconHtml}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-700 truncate">${file.name}</p>
                    <p class="text-xs text-gray-500">${formatFileSize(file.size)}</p>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <button type="button" onclick="viewFilePreview('${fileId}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        View
                    </button>
                    <button type="button" onclick="clearFileInput('${input.name}', '${labelId}')" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-medium rounded-lg transition">
                        Remove
                    </button>
                </div>
            </div>
        `;
        
        container.parentElement.appendChild(previewDiv);
    } else {
        fileNameSpan.textContent = 'Click to upload file';
        fileNameSpan.classList.remove('text-green-600');
        fileNameSpan.classList.add('text-gray-600');
        label.classList.remove('has-file');
    }
}

// View file preview in modal
function viewFilePreview(fileId) {
    const fileData = fileDataStore[fileId];
    if (!fileData) {
        showToast('File not ready yet, please try again', 'error');
        return;
    }
    
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-80';
    modal.id = 'filePreviewModal';
    modal.onclick = function(e) { if (e.target === modal) modal.remove(); };
    
    let contentHtml = '';
    
    if (fileData.type.startsWith('image/')) {
        contentHtml = `<img src="${fileData.data}" alt="${fileData.name}" class="max-w-full max-h-[85vh] rounded-lg shadow-2xl">`;
    } else if (fileData.type.startsWith('video/')) {
        contentHtml = `<video src="${fileData.data}" class="max-w-full max-h-[85vh] rounded-lg shadow-2xl" controls autoplay></video>`;
    } else if (fileData.type === 'application/pdf') {
        contentHtml = `<iframe src="${fileData.data}" class="w-[90vw] h-[85vh] rounded-lg shadow-2xl bg-white"></iframe>`;
    }
    
    modal.innerHTML = `
        <div class="relative">
            <button onclick="document.getElementById('filePreviewModal').remove()" class="absolute -top-4 -right-4 w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-lg hover:bg-gray-100 z-10">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <div class="text-center mb-3">
                <span class="text-white text-sm bg-black bg-opacity-50 px-3 py-1 rounded-full">${fileData.name}</span>
            </div>
            ${contentHtml}
        </div>
    `;
    
    document.body.appendChild(modal);
}

// Format file size
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Clear file input
function clearFileInput(inputName, labelId) {
    const input = document.querySelector(`input[name="${inputName}"]`);
    if (input) {
        input.value = '';
        updateFileName(input, labelId);
    }
}

// Open preview modal for full view
function openPreviewModal(src, type) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm';
    modal.onclick = function(e) { if (e.target === modal) modal.remove(); };
    
    if (type === 'image') {
        modal.innerHTML = `
            <div class="relative max-w-4xl max-h-[90vh] p-2">
                <button onclick="this.closest('.fixed').remove()" class="absolute -top-2 -right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-lg hover:bg-gray-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                <img src="${src}" class="max-w-full max-h-[85vh] rounded-lg">
            </div>
        `;
    }
    
    document.body.appendChild(modal);
}

// View existing document in modal (for already uploaded documents)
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

<style>
@keyframes slideIn {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
.animate-slide-in {
    animation: slideIn 0.3s ease-out;
}
</style>

<!-- Map Modal -->
<div id="mapModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" onclick="closeMapModal()"></div>
        <div class="relative inline-block w-full max-w-3xl p-6 overflow-hidden text-left align-middle transition-all transform bg-white rounded-lg shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Select Location on Map</h3>
                <button type="button" onclick="closeMapModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="mb-4">
                <input type="text" id="mapSearchInput" placeholder="Search for a location..." 
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div id="locationMap" style="height: 400px; width: 100%;" class="rounded-lg border border-gray-300"></div>
            <p class="mt-2 text-sm text-gray-500">Click on the map to select a location or search above</p>
            <div class="mt-4 flex justify-end space-x-3">
                <button type="button" onclick="closeMapModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                <button type="button" onclick="confirmLocation()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Confirm Location</button>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
let map = null;
let marker = null;
let selectedLocation = { lat: null, lng: null, address: '' };

function openMapModal() {
    document.getElementById('mapModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    setTimeout(() => {
        if (!map) {
            // Default to India center
            map = L.map('locationMap').setView([20.5937, 78.9629], 5);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
            
            // Click on map to select location
            map.on('click', function(e) {
                setMarker(e.latlng.lat, e.latlng.lng);
                reverseGeocode(e.latlng.lat, e.latlng.lng);
            });
        }
        map.invalidateSize();
        
        // Try to get user's current location
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                map.setView([position.coords.latitude, position.coords.longitude], 13);
            }, function() {
                // If denied, stay at default
            });
        }
    }, 100);
}

function closeMapModal() {
    document.getElementById('mapModal').classList.add('hidden');
    document.body.style.overflow = '';
}

function setMarker(lat, lng) {
    if (marker) {
        marker.setLatLng([lat, lng]);
    } else {
        marker = L.marker([lat, lng], { draggable: true }).addTo(map);
        marker.on('dragend', function(e) {
            const pos = e.target.getLatLng();
            reverseGeocode(pos.lat, pos.lng);
        });
    }
    selectedLocation.lat = lat;
    selectedLocation.lng = lng;
}

function reverseGeocode(lat, lng) {
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(response => response.json())
        .then(data => {
            if (data.display_name) {
                selectedLocation.address = data.display_name;
                document.getElementById('mapSearchInput').value = data.display_name;
            }
        })
        .catch(() => {
            selectedLocation.address = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        });
}

function confirmLocation() {
    if (selectedLocation.address) {
        document.getElementById('location').value = selectedLocation.address;
    }
    if (selectedLocation.lat && selectedLocation.lng) {
        document.getElementById('latitude').value = selectedLocation.lat;
        document.getElementById('longitude').value = selectedLocation.lng;
    }
    closeMapModal();
    showToast('Location selected successfully!', 'success');
}

// Search functionality
document.getElementById('mapSearchInput')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        const query = this.value;
        if (query.length > 2) {
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        const result = data[0];
                        map.setView([result.lat, result.lon], 15);
                        setMarker(result.lat, result.lon);
                        selectedLocation.address = result.display_name;
                    } else {
                        showToast('Location not found. Try a different search.', 'error');
                    }
                });
        }
    }
});

// State and City/District dropdown functionality
document.addEventListener('DOMContentLoaded', function() {
    const stateSelect = document.getElementById('state');
    const cityInput = document.getElementById('city');
    const districtSearch = document.getElementById('district-search');
    const districtDropdown = document.getElementById('district-dropdown');
    const selectedCityInput = document.getElementById('selected_city');
    
    let allDistricts = [];
    
    if (stateSelect && districtSearch) {
        // Load districts when state changes
        stateSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const stateId = selectedOption.getAttribute('data-state-id');
            
            // Clear selection
            districtSearch.value = '';
            cityInput.value = '';
            allDistricts = [];
            
            if (stateId) {
                loadDistricts(stateId);
            }
        });
        
        // Search input events
        districtSearch.addEventListener('focus', function() {
            if (allDistricts.length > 0) {
                showDropdown(allDistricts);
            }
        });
        
        districtSearch.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            const filtered = allDistricts.filter(d => d.name.toLowerCase().includes(query));
            showDropdown(filtered);
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('#district-dropdown-container')) {
                districtDropdown.classList.add('hidden');
            }
        });
        
        // Load districts on page load if state is already selected (for edit form)
        const selectedStateOption = stateSelect.options[stateSelect.selectedIndex];
        if (selectedStateOption && selectedStateOption.value) {
            const stateId = selectedStateOption.getAttribute('data-state-id');
            if (stateId) {
                loadDistricts(stateId, selectedCityInput?.value);
            }
        }
    }
    
    function loadDistricts(stateId, preselectedCity = null) {
        fetch(`/api/districts?state_id=${stateId}`)
            .then(response => response.json())
            .then(data => {
                if (data.districts) {
                    allDistricts = data.districts;
                    
                    // If preselected, set the value
                    if (preselectedCity) {
                        const found = allDistricts.find(d => d.name === preselectedCity);
                        if (found) {
                            districtSearch.value = found.name;
                            cityInput.value = found.name;
                        }
                    }
                }
            })
            .catch(error => {
                console.error('Error loading districts:', error);
            });
    }
    
    function showDropdown(districts) {
        districtDropdown.innerHTML = '';
        
        if (districts.length === 0) {
            districtDropdown.innerHTML = '<div class="px-3 py-2 text-gray-500 text-sm">No districts found</div>';
            districtDropdown.classList.remove('hidden');
            return;
        }
        
        districts.forEach(district => {
            const item = document.createElement('div');
            item.className = 'px-3 py-2 hover:bg-blue-50 cursor-pointer flex justify-between items-center';
            
            if (district.is_user_district) {
                item.classList.add('bg-blue-50', 'border-l-4', 'border-blue-500');
            }
            
            let badge = '';
            if (district.is_user_district) {
                badge = '<span class="text-xs bg-blue-500 text-white px-2 py-0.5 rounded-full">Your District</span>';
            } else if (district.users_count > 0) {
                badge = `<span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">${district.users_count} users</span>`;
            }
            
            item.innerHTML = `
                <span class="text-gray-800">${district.name}</span>
                ${badge}
            `;
            
            item.addEventListener('click', function() {
                districtSearch.value = district.name;
                cityInput.value = district.name;
                districtDropdown.classList.add('hidden');
            });
            
            districtDropdown.appendChild(item);
        });
        
        districtDropdown.classList.remove('hidden');
    }
});
</script>

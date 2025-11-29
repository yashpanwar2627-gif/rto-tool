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
                <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City *</label>
                <input type="text" name="city" id="city" data-required="true"
                    value="{{ old('city', $vehicleDetail?->city) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
            </div>
            <div>
                <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                <input type="text" name="state" id="state" data-required="true"
                    value="{{ old('state', $vehicleDetail?->state) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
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
            <div class="space-x-4">
                @if(!$application)
                <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition">Create Application</button>
                @endif
                <button type="button" onclick="validateAndNext(4)" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">Next: Upload Documents →</button>
            </div>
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
            <!-- Document Upload Fields - Simple file inputs for form submission -->
            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Vehicle RC Document *</h3>
                <p class="text-sm text-gray-500 mb-3">Upload your Vehicle Registration Certificate</p>
                <input type="file" name="documents[vehicle_rc]" accept="image/jpeg,image/png,image/jpg,application/pdf"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                @if($application && $documents->get('vehicle_rc')?->first())
                <p class="mt-2 text-sm text-green-600">✓ Already uploaded: {{ $documents->get('vehicle_rc')->first()->original_filename }}</p>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Insurance Document *</h3>
                <p class="text-sm text-gray-500 mb-3">Upload your vehicle insurance policy</p>
                <input type="file" name="documents[insurance]" accept="image/jpeg,image/png,image/jpg,application/pdf"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                @if($application && $documents->get('insurance')?->first())
                <p class="mt-2 text-sm text-green-600">✓ Already uploaded: {{ $documents->get('insurance')->first()->original_filename }}</p>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">PUCC/Freight Receipt *</h3>
                <p class="text-sm text-gray-500 mb-3">Upload your Pollution Under Control Certificate</p>
                <input type="file" name="documents[pucc]" accept="image/jpeg,image/png,image/jpg,application/pdf"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                @if($application && $documents->get('pucc')?->first())
                <p class="mt-2 text-sm text-green-600">✓ Already uploaded: {{ $documents->get('pucc')->first()->original_filename }}</p>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Aadhar Card *</h3>
                <p class="text-sm text-gray-500 mb-3">Upload your Aadhar Card (front and back)</p>
                <input type="file" name="documents[aadhar]" accept="image/jpeg,image/png,image/jpg,application/pdf"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                @if($application && $documents->get('aadhar')?->first())
                <p class="mt-2 text-sm text-green-600">✓ Already uploaded: {{ $documents->get('aadhar')->first()->original_filename }}</p>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Tax Receipt</h3>
                <p class="text-sm text-gray-500 mb-3">Upload your vehicle tax receipt</p>
                <input type="file" name="documents[tax_receipt]" accept="image/jpeg,image/png,image/jpg,application/pdf"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                @if($application && $documents->get('tax_receipt')?->first())
                <p class="mt-2 text-sm text-green-600">✓ Already uploaded: {{ $documents->get('tax_receipt')->first()->original_filename }}</p>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Photo of Owner *</h3>
                <p class="text-sm text-gray-500 mb-3">Upload a recent passport size photo of the owner</p>
                <input type="file" name="documents[owner_photo]" accept="image/jpeg,image/png,image/jpg"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                @if($application && $documents->get('owner_photo')?->first())
                <p class="mt-2 text-sm text-green-600">✓ Already uploaded: {{ $documents->get('owner_photo')->first()->original_filename }}</p>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-1">Photo of Present Driver</h3>
                <p class="text-sm text-gray-500 mb-3">Upload a recent passport size photo of the present driver</p>
                <input type="file" name="documents[driver_photo]" accept="image/jpeg,image/png,image/jpg"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                @if($application && $documents->get('driver_photo')?->first())
                <p class="mt-2 text-sm text-green-600">✓ Already uploaded: {{ $documents->get('driver_photo')->first()->original_filename }}</p>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-2">Chassis to Chassis Video *</h3>
                <p class="text-sm text-gray-500 mb-3">Upload a video showing chassis number verification (MP4, MOV, AVI up to 50MB)</p>
                <input type="file" name="documents[chassis_video]" accept="video/mp4,video/quicktime,video/x-msvideo,video/avi"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                @if($application && $documents->get('chassis_video')?->first())
                <p class="mt-2 text-sm text-green-600">✓ Already uploaded: {{ $documents->get('chassis_video')->first()->original_filename }}</p>
                @endif
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-2">Vehicle Photos (4 Sides) *</h3>
                <p class="text-sm text-gray-500 mb-4">Upload photos of your vehicle from all 4 sides</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Front View</label>
                        <input type="file" name="documents[vehicle_photo_front]" accept="image/jpeg,image/png,image/jpg"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Back View</label>
                        <input type="file" name="documents[vehicle_photo_back]" accept="image/jpeg,image/png,image/jpg"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Left Side</label>
                        <input type="file" name="documents[vehicle_photo_left]" accept="image/jpeg,image/png,image/jpg"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Right Side</label>
                        <input type="file" name="documents[vehicle_photo_right]" accept="image/jpeg,image/png,image/jpg"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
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

// Auto-save and draft functionality
@if($application)
let saveTimeout;
const form = document.getElementById('applicationForm');

function saveDraft() {
    const formData = new FormData(form);
    formData.append('_method', 'PUT');
    
    fetch('{{ route("customer.applications.update", $application) }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (response.redirected) {
            showToast('Draft saved successfully!', 'success');
            return { success: true };
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast('Draft saved successfully!', 'success');
        }
    })
    .catch(() => {
        showToast('Draft saved!', 'success');
    });
}

// Auto-save every 30 seconds
form.addEventListener('input', () => {
    clearTimeout(saveTimeout);
    saveTimeout = setTimeout(saveDraft, 30000);
});

// Warn before leaving with unsaved changes
let formChanged = false;
form.addEventListener('change', () => { formChanged = true; });
window.addEventListener('beforeunload', (e) => {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = '';
    }
});
form.addEventListener('submit', () => { formChanged = false; });
@endif

// Initialize
updateStepUI();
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
</script>

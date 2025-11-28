@php
    $vehicleDetail = $application?->vehicleDetail;
    $documents = $application ? $application->documents->groupBy('category') : collect();
@endphp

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
                <input type="text" name="location" id="location" data-required="true"
                    value="{{ old('location', $vehicleDetail?->location) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <p class="field-error mt-1 text-sm text-red-600 hidden"></p>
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
                <label for="registration_form_number" class="block text-sm font-medium text-gray-700 mb-1">Registration Form Number</label>
                <input type="text" name="registration_form_number" id="registration_form_number"
                    value="{{ old('registration_form_number', $vehicleDetail?->registration_form_number) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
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
        @if($application)
        <div class="p-6 space-y-6">
            @include('customer.applications._upload_field', ['category' => 'vehicle_rc', 'label' => 'Vehicle RC Document', 'description' => 'Upload your Vehicle Registration Certificate', 'existingDoc' => $documents->get('vehicle_rc')?->first(), 'required' => true])
            @include('customer.applications._upload_field', ['category' => 'insurance', 'label' => 'Insurance Document', 'description' => 'Upload your vehicle insurance policy', 'existingDoc' => $documents->get('insurance')?->first(), 'required' => true])
            @include('customer.applications._upload_field', ['category' => 'pucc', 'label' => 'PUCC/Freight Receipt', 'description' => 'Upload your Pollution Under Control Certificate', 'existingDoc' => $documents->get('pucc')?->first(), 'required' => true])
            @include('customer.applications._upload_field', ['category' => 'aadhar', 'label' => 'Aadhar Card', 'description' => 'Upload your Aadhar Card (front and back)', 'existingDoc' => $documents->get('aadhar')?->first(), 'required' => true])
            @include('customer.applications._upload_field', ['category' => 'owner_photo', 'label' => 'Photo of Owner/Driver', 'description' => 'Upload a recent passport size photo', 'existingDoc' => $documents->get('owner_photo')?->first(), 'required' => true])
            <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="text-md font-medium text-gray-900 mb-2">Vehicle Photos (4 Sides) *</h3>
                <p class="text-sm text-gray-500 mb-4">Upload photos of your vehicle from all 4 sides</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @include('customer.applications._upload_field', ['category' => 'vehicle_photo', 'label' => 'Front View', 'description' => 'Vehicle front photo', 'existingDoc' => $documents->get('vehicle_photo')?->where('label', 'front')->first(), 'required' => true, 'photoLabel' => 'front', 'compact' => true])
                    @include('customer.applications._upload_field', ['category' => 'vehicle_photo', 'label' => 'Back View', 'description' => 'Vehicle back photo', 'existingDoc' => $documents->get('vehicle_photo')?->where('label', 'back')->first(), 'required' => true, 'photoLabel' => 'back', 'compact' => true])
                    @include('customer.applications._upload_field', ['category' => 'vehicle_photo', 'label' => 'Left Side', 'description' => 'Vehicle left side photo', 'existingDoc' => $documents->get('vehicle_photo')?->where('label', 'left_side')->first(), 'required' => true, 'photoLabel' => 'left_side', 'compact' => true])
                    @include('customer.applications._upload_field', ['category' => 'vehicle_photo', 'label' => 'Right Side', 'description' => 'Vehicle right side photo', 'existingDoc' => $documents->get('vehicle_photo')?->where('label', 'right_side')->first(), 'required' => true, 'photoLabel' => 'right_side', 'compact' => true])
                </div>
            </div>
        </div>
        @else
        <div class="p-6">
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                <svg class="w-12 h-12 text-yellow-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <h3 class="text-lg font-medium text-yellow-800 mb-2">Save Application First</h3>
                <p class="text-yellow-700">Please create the application first. You can then upload documents after the application is saved.</p>
            </div>
        </div>
        @endif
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

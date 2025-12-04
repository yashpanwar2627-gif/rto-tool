@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="max-w-2xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">Profile Settings</h1>

    @if (session('success'))
        <div class="alert alert-success mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Profile Information -->
    <div class="card mb-6">
        <div class="card-header">
            <h2 class="text-lg font-medium text-gray-900">Profile Information</h2>
            <p class="text-sm text-gray-600">Update your account's profile information.</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name" class="label">Full name</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name', $user->name) }}" 
                        class="input @error('name') input-error @enderror" 
                        required
                    >
                    @error('name')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="label">Email address</label>
                    <input 
                        type="email" 
                        id="email" 
                        value="{{ $user->email }}" 
                        class="input bg-gray-50" 
                        disabled
                    >
                    <p class="text-xs text-gray-500 mt-1">Email cannot be changed.</p>
                </div>

                <div class="form-group">
                    <label for="phone" class="label">Phone number</label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        value="{{ old('phone', $user->phone) }}" 
                        class="input @error('phone') input-error @enderror" 
                        placeholder="9876543210"
                    >
                    @error('phone')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                @if(!auth()->user()->isSuperAdmin() && !auth()->user()->isPartner())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-group">
                        <label for="state_id" class="label">State</label>
                        <div class="searchable-select-wrapper relative">
                            <input type="hidden" name="state_id" id="state_id_input" value="{{ old('state_id', $user->state_id) }}">
                            <div class="searchable-select input cursor-pointer flex items-center justify-between @error('state_id') input-error @enderror" id="state_select_trigger">
                                <span id="state_selected_text">{{ $user->state ? $user->state->name : 'Select State' }}</span>
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                            <div class="searchable-dropdown hidden absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg" id="state_dropdown">
                                <input type="text" class="w-full px-3 py-2 border-b border-gray-200 focus:outline-none" placeholder="Search state..." id="state_search">
                                <div class="max-h-48 overflow-y-auto" id="state_options">
                                    <div class="px-3 py-2 hover:bg-gray-100 cursor-pointer" data-value="">Select State</div>
                                    @foreach($states as $state)
                                        <div class="px-3 py-2 hover:bg-gray-100 cursor-pointer state-option" data-value="{{ $state->id }}">{{ $state->name }}</div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @error('state_id')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="district_id" class="label">City / District</label>
                        <div class="searchable-select-wrapper relative">
                            <input type="hidden" name="district_id" id="district_id_input" value="{{ old('district_id', $user->district_id) }}">
                            <div class="searchable-select input cursor-pointer flex items-center justify-between @error('district_id') input-error @enderror" id="district_select_trigger">
                                <span id="district_selected_text">{{ $user->district ? $user->district->name : 'Select District' }}</span>
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                            <div class="searchable-dropdown hidden absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg" id="district_dropdown">
                                <input type="text" class="w-full px-3 py-2 border-b border-gray-200 focus:outline-none" placeholder="Search district..." id="district_search">
                                <div class="max-h-48 overflow-y-auto" id="district_options">
                                    <div class="px-3 py-2 hover:bg-gray-100 cursor-pointer" data-value="">Select District</div>
                                    @foreach($districts as $district)
                                        <div class="px-3 py-2 hover:bg-gray-100 cursor-pointer district-option" data-value="{{ $district->id }}">{{ $district->name }}</div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @error('district_id')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="pincode" class="label">Pin Code</label>
                    <input 
                        type="text" 
                        id="pincode" 
                        name="pincode" 
                        value="{{ old('pincode', $user->pincode) }}" 
                        class="input @error('pincode') input-error @enderror" 
                        placeholder="e.g., 226001"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        {{ auth()->user()->isCustomer() ? 'required' : '' }}
                    >
                    @error('pincode')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address" class="label">Address</label>
                    <input 
                        type="text" 
                        id="address" 
                        name="address" 
                        value="{{ old('address', $user->address) }}"
                        class="input @error('address') input-error @enderror" 
                        placeholder="Your full address"
                        {{ auth()->user()->isCustomer() ? 'required' : '' }}
                    >
                    @error('address')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
                @endif

                @if(auth()->user()->isCustomer() && !auth()->user()->profile_completed)
                <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-sm text-yellow-800">
                        <strong>Note:</strong> Please complete all required fields to access applications.
                    </p>
                </div>
                @endif

                <div class="flex justify-end">
                    <button type="submit" class="btn btn-primary">
                        Save changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Change Password -->
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-medium text-gray-900">Change Password</h2>
            <p class="text-sm text-gray-600">Ensure your account is using a secure password.</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="current_password" class="label">Current password</label>
                    <input 
                        type="password" 
                        id="current_password" 
                        name="current_password" 
                        class="input @error('current_password') input-error @enderror" 
                        required
                    >
                    @error('current_password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="label">New password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="input @error('password') input-error @enderror" 
                        required
                    >
                    <p class="text-xs text-gray-500 mt-1">
                        Min 8 characters with uppercase, lowercase, and numbers
                    </p>
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="label">Confirm new password</label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        class="input" 
                        required
                    >
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn btn-primary">
                        Update password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Searchable Select for State
    const stateTrigger = document.getElementById('state_select_trigger');
    
    // Only initialize if state/district fields exist (not for super admin)
    if (!stateTrigger) return;
    
    const stateDropdown = document.getElementById('state_dropdown');
    const stateSearch = document.getElementById('state_search');
    const stateOptions = document.getElementById('state_options');
    const stateInput = document.getElementById('state_id_input');
    const stateSelectedText = document.getElementById('state_selected_text');
    
    // Searchable Select for District
    const districtTrigger = document.getElementById('district_select_trigger');
    const districtDropdown = document.getElementById('district_dropdown');
    const districtSearch = document.getElementById('district_search');
    const districtOptions = document.getElementById('district_options');
    const districtInput = document.getElementById('district_id_input');
    const districtSelectedText = document.getElementById('district_selected_text');
    
    // Toggle State Dropdown
    stateTrigger.addEventListener('click', function() {
        stateDropdown.classList.toggle('hidden');
        districtDropdown.classList.add('hidden');
        if (!stateDropdown.classList.contains('hidden')) {
            stateSearch.focus();
        }
    });
    
    // Toggle District Dropdown
    districtTrigger.addEventListener('click', function() {
        districtDropdown.classList.toggle('hidden');
        stateDropdown.classList.add('hidden');
        if (!districtDropdown.classList.contains('hidden')) {
            districtSearch.focus();
        }
    });
    
    // Close dropdowns on outside click
    document.addEventListener('click', function(e) {
        if (!stateTrigger.contains(e.target) && !stateDropdown.contains(e.target)) {
            stateDropdown.classList.add('hidden');
        }
        if (!districtTrigger.contains(e.target) && !districtDropdown.contains(e.target)) {
            districtDropdown.classList.add('hidden');
        }
    });
    
    // State Search Filter
    stateSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const options = stateOptions.querySelectorAll('.state-option');
        options.forEach(option => {
            const text = option.textContent.toLowerCase();
            option.style.display = text.includes(searchTerm) ? 'block' : 'none';
        });
    });
    
    // District Search Filter
    districtSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const options = districtOptions.querySelectorAll('.district-option');
        options.forEach(option => {
            const text = option.textContent.toLowerCase();
            option.style.display = text.includes(searchTerm) ? 'block' : 'none';
        });
    });
    
    // State Option Selection
    stateOptions.addEventListener('click', function(e) {
        const option = e.target.closest('[data-value]');
        if (option) {
            const value = option.dataset.value;
            const text = option.textContent;
            stateInput.value = value;
            stateSelectedText.textContent = text;
            stateDropdown.classList.add('hidden');
            stateSearch.value = '';
            
            // Reset district
            districtInput.value = '';
            districtSelectedText.textContent = 'Select District';
            
            // Load districts for selected state
            if (value) {
                loadDistricts(value);
            } else {
                districtOptions.innerHTML = '<div class="px-3 py-2 hover:bg-gray-100 cursor-pointer" data-value="">Select District</div>';
            }
        }
    });
    
    // District Option Selection
    districtOptions.addEventListener('click', function(e) {
        const option = e.target.closest('[data-value]');
        if (option) {
            const value = option.dataset.value;
            const text = option.textContent;
            districtInput.value = value;
            districtSelectedText.textContent = text;
            districtDropdown.classList.add('hidden');
            districtSearch.value = '';
        }
    });
    
    // Load Districts via AJAX
    function loadDistricts(stateId, preselectedId = null) {
        districtOptions.innerHTML = '<div class="px-3 py-2 text-gray-500">Loading...</div>';
        
        fetch(`/api/districts?state_id=${stateId}`)
            .then(response => response.json())
            .then(data => {
                let html = '<div class="px-3 py-2 hover:bg-gray-100 cursor-pointer" data-value="">Select District</div>';
                const districts = data.districts || data;
                districts.forEach(district => {
                    html += `<div class="px-3 py-2 hover:bg-gray-100 cursor-pointer district-option" data-value="${district.id}">${district.name}</div>`;
                    if (preselectedId && district.id == preselectedId) {
                        districtSelectedText.textContent = district.name;
                    }
                });
                districtOptions.innerHTML = html;
            })
            .catch(() => {
                districtOptions.innerHTML = '<div class="px-3 py-2 hover:bg-gray-100 cursor-pointer" data-value="">Select District</div>';
            });
    }
    
    // Load districts on page load if state is already selected
    const initialStateId = stateInput.value;
    const initialDistrictId = districtInput.value;
    if (initialStateId) {
        loadDistricts(initialStateId, initialDistrictId);
    }
});
</script>
@endpush

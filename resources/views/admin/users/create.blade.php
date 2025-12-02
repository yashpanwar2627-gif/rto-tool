@extends('layouts.app')

@section('title', 'Create User')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Users
        </a>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h1 class="text-xl font-bold text-gray-900">Create New User</h1>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}" class="p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
                    @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror">
                    @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-500 @enderror">
                    @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                    <select name="role" id="role" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('role') border-red-500 @enderror">
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                        <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $role)) }}</option>
                        @endforeach
                    </select>
                    @error('role')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror">
                        @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ old('status', 'active') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('phone') border-red-500 @enderror">
                    @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="partner_id" class="block text-sm font-medium text-gray-700 mb-1">Partner (Optional)</label>
                    <select name="partner_id" id="partner_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">No Partner</option>
                        @foreach($partners as $partner)
                        <option value="{{ $partner->id }}" {{ old('partner_id') == $partner->id ? 'selected' : '' }}>{{ $partner->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- State (for Partner role) -->
                <div id="stateField" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">State (for Partner)</label>
                    <div class="relative">
                        <input type="text" id="stateSearch" placeholder="Search state..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" autocomplete="off">
                        <input type="hidden" name="state_id" id="state_id" value="{{ old('state_id') }}">
                        <div id="stateDropdown" class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-64 overflow-y-scroll hidden" style="scrollbar-width: thin;">
                            @foreach($states as $state)
                            <div class="state-option px-4 py-2 hover:bg-blue-50 cursor-pointer" data-id="{{ $state->id }}" data-name="{{ $state->name }}">
                                {{ $state->name }}
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- District (for Admin role) -->
                <div id="districtField" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">District (for Admin)</label>
                    <div class="relative">
                        <input type="text" id="districtSearch" placeholder="Search district..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" autocomplete="off">
                        <input type="hidden" name="district_id" id="district_id" value="{{ old('district_id') }}">
                        <div id="districtDropdown" class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-64 overflow-y-scroll hidden" style="scrollbar-width: thin;">
                            @foreach($districts as $district)
                            <div class="district-option px-4 py-2 hover:bg-blue-50 cursor-pointer" data-id="{{ $district->id }}" data-name="{{ $district->name }} ({{ $district->state->name }})" data-state="{{ $district->state_id }}">
                                {{ $district->name }} <span class="text-gray-500 text-sm">({{ $district->state->name }})</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <textarea name="address" id="address" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                @error('address')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.users.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Create User</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleSelect = document.getElementById('role');
        const stateField = document.getElementById('stateField');
        const districtField = document.getElementById('districtField');

        function toggleFields() {
            const role = roleSelect.value;
            
            // Show state field for Partner
            if (role === 'partner') {
                stateField.classList.remove('hidden');
            } else {
                stateField.classList.add('hidden');
            }
            
            // Show district field for Admin
            if (role === 'admin') {
                districtField.classList.remove('hidden');
            } else {
                districtField.classList.add('hidden');
            }
        }

        roleSelect.addEventListener('change', toggleFields);
        toggleFields(); // Initial check

        // Searchable State Dropdown
        const stateSearch = document.getElementById('stateSearch');
        const stateDropdown = document.getElementById('stateDropdown');
        const stateInput = document.getElementById('state_id');
        const stateOptions = document.querySelectorAll('.state-option');

        stateSearch.addEventListener('focus', function() {
            stateDropdown.classList.remove('hidden');
            filterStates();
        });

        stateSearch.addEventListener('input', function() {
            filterStates();
        });

        function filterStates() {
            const searchTerm = stateSearch.value.toLowerCase();
            stateOptions.forEach(option => {
                const name = option.dataset.name.toLowerCase();
                if (name.includes(searchTerm)) {
                    option.classList.remove('hidden');
                } else {
                    option.classList.add('hidden');
                }
            });
            stateDropdown.classList.remove('hidden');
        }

        stateOptions.forEach(option => {
            option.addEventListener('click', function() {
                stateInput.value = this.dataset.id;
                stateSearch.value = this.dataset.name;
                stateDropdown.classList.add('hidden');
            });
        });

        document.addEventListener('click', function(e) {
            if (!stateSearch.contains(e.target) && !stateDropdown.contains(e.target)) {
                stateDropdown.classList.add('hidden');
            }
        });

        const initialStateId = stateInput.value;
        if (initialStateId) {
            const selectedState = document.querySelector(`.state-option[data-id="${initialStateId}"]`);
            if (selectedState) {
                stateSearch.value = selectedState.dataset.name;
            }
        }

        // Searchable District Dropdown
        const districtSearch = document.getElementById('districtSearch');
        const districtDropdown = document.getElementById('districtDropdown');
        const districtInput = document.getElementById('district_id');
        const districtOptions = document.querySelectorAll('.district-option');

        // Show dropdown on focus
        districtSearch.addEventListener('focus', function() {
            districtDropdown.classList.remove('hidden');
            filterDistricts();
        });

        // Filter districts on input
        districtSearch.addEventListener('input', function() {
            filterDistricts();
        });

        function filterDistricts() {
            const searchTerm = districtSearch.value.toLowerCase();
            let hasVisible = false;
            
            districtOptions.forEach(option => {
                const name = option.dataset.name.toLowerCase();
                if (name.includes(searchTerm)) {
                    option.classList.remove('hidden');
                    hasVisible = true;
                } else {
                    option.classList.add('hidden');
                }
            });

            if (hasVisible) {
                districtDropdown.classList.remove('hidden');
            }
        }

        // Select district on click
        districtOptions.forEach(option => {
            option.addEventListener('click', function() {
                districtInput.value = this.dataset.id;
                districtSearch.value = this.dataset.name;
                districtDropdown.classList.add('hidden');
            });
        });

        // Hide dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!districtSearch.contains(e.target) && !districtDropdown.contains(e.target)) {
                districtDropdown.classList.add('hidden');
            }
        });

        // Set initial value if exists
        const initialDistrictId = districtInput.value;
        if (initialDistrictId) {
            const selectedOption = document.querySelector(`.district-option[data-id="${initialDistrictId}"]`);
            if (selectedOption) {
                districtSearch.value = selectedOption.dataset.name;
            }
        }
    });
</script>
@endpush
@endsection

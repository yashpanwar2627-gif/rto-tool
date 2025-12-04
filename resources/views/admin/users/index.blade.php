@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manage Users</h1>
            <p class="text-gray-600">View and manage all system users</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Add User
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-4">
            <div class="flex flex-wrap gap-4" id="filterForm">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" id="searchInput" value="{{ request('search') }}" placeholder="Search by name or email..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <select id="roleFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Roles</option>
                        @foreach($roles as $role)
                            @if($role !== 'super_admin')
                        <option value="{{ $role }}" {{ request('role') === $role ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $role)) }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div>
                    <select id="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Status</option>
                        @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div id="stateFilterWrapper">
                    <select id="stateFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All States</option>
                        @foreach($states as $state)
                        <option value="{{ $state->id }}" {{ request('state_id') == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div id="districtFilterWrapper">
                    <select id="districtFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Districts</option>
                        @foreach($districts as $district)
                        <option value="{{ $district->id }}" {{ request('district_id') == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="button" id="filterBtn" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition inline-flex items-center">
                    <span id="filterBtnText">Filter</span>
                    <svg id="filterSpinner" class="animate-spin h-4 w-4 ml-2" fill="none" viewBox="0 0 24 24" style="display: none;">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
                <button type="button" id="resetBtn" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Reset</button>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody id="usersTableBody" class="bg-white divide-y divide-gray-200">
                @include('admin.users._table_rows', ['users' => $users])
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6" id="paginationContainer">
        {{ $users->withQueryString()->links() }}
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const roleFilter = document.getElementById('roleFilter');
    const statusFilter = document.getElementById('statusFilter');
    const stateFilter = document.getElementById('stateFilter');
    const districtFilter = document.getElementById('districtFilter');
    const filterBtn = document.getElementById('filterBtn');
    const resetBtn = document.getElementById('resetBtn');
    const filterBtnText = document.getElementById('filterBtnText');
    const filterSpinner = document.getElementById('filterSpinner');
    const usersTableBody = document.getElementById('usersTableBody');
    const paginationContainer = document.getElementById('paginationContainer');
    const stateFilterWrapper = document.getElementById('stateFilterWrapper');
    const districtFilterWrapper = document.getElementById('districtFilterWrapper');

    // Filter on Enter key in search input
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            filterUsers();
        }
    });

    // Filter button click - only way to apply filters
    filterBtn.addEventListener('click', filterUsers);

    // Reset button click
    resetBtn.addEventListener('click', function() {
        searchInput.value = '';
        roleFilter.value = '';
        statusFilter.value = '';
        stateFilter.value = '';
        districtFilter.value = '';
        filterUsers();
        // Update URL without reload
        window.history.pushState({}, '', '{{ route("admin.users.index") }}');
    });

    // Load districts when state changes (no auto-filter)
    stateFilter.addEventListener('change', function() {
        loadDistricts(this.value);
    });

    // Toggle filters based on role (no auto-filter)
    roleFilter.addEventListener('change', toggleFiltersBasedOnRole);
    toggleFiltersBasedOnRole();

    function toggleFiltersBasedOnRole() {
        const selectedRole = roleFilter.value;
        if (selectedRole === 'admin_state') {
            stateFilterWrapper.classList.remove('hidden');
            districtFilterWrapper.classList.add('hidden');
            districtFilter.value = '';
        } else if (selectedRole === 'admin_district') {
            stateFilterWrapper.classList.add('hidden');
            districtFilterWrapper.classList.remove('hidden');
            stateFilter.value = '';
        } else {
            stateFilterWrapper.classList.remove('hidden');
            districtFilterWrapper.classList.remove('hidden');
        }
    }

    function filterUsers(page = 1) {
        // Show loading state
        filterBtnText.textContent = 'Loading...';
        filterSpinner.style.display = 'inline-block';
        filterBtn.disabled = true;
        usersTableBody.style.opacity = '0.5';

        const params = new URLSearchParams();
        if (searchInput.value) params.append('search', searchInput.value);
        if (roleFilter.value) params.append('role', roleFilter.value);
        if (statusFilter.value) params.append('status', statusFilter.value);
        if (stateFilter.value) params.append('state_id', stateFilter.value);
        if (districtFilter.value) params.append('district_id', districtFilter.value);
        if (page > 1) params.append('page', page);

        const url = '{{ route("admin.users.index") }}?' + params.toString();

        // Update URL without reload
        window.history.pushState({}, '', url);

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            const contentType = response.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                return response.json();
            }
            throw new Error('Response is not JSON');
        })
        .then(data => {
            if (data.html !== undefined) {
                usersTableBody.innerHTML = data.html;
                paginationContainer.innerHTML = data.pagination || '';
                attachPaginationListeners();
            }
            // Reset button state
            filterBtnText.textContent = 'Filter';
            filterSpinner.style.display = 'none';
            filterBtn.disabled = false;
            usersTableBody.style.opacity = '1';
        })
        .catch(error => {
            console.error('AJAX Error:', error);
            // Reset button state on error
            filterBtnText.textContent = 'Filter';
            filterSpinner.style.display = 'none';
            filterBtn.disabled = false;
            usersTableBody.style.opacity = '1';
            // Show error message
            alert('Filter failed. Please try again.');
        });
    }

    function attachPaginationListeners() {
        paginationContainer.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const url = new URL(this.href);
                const page = url.searchParams.get('page') || 1;
                filterUsers(page);
            });
        });
    }

    // Attach listeners on initial load
    attachPaginationListeners();

    function loadDistricts(stateId, preselectedId = null) {
        districtFilter.innerHTML = '<option value="">All Districts</option>';
        if (!stateId) return;

        fetch(`/api/districts?state_id=${stateId}`)
            .then(response => response.json())
            .then(data => {
                if (data.districts) {
                    data.districts.forEach(district => {
                        const option = document.createElement('option');
                        option.value = district.id;
                        option.textContent = district.name;
                        if (preselectedId && district.id == preselectedId) {
                            option.selected = true;
                        }
                        districtFilter.appendChild(option);
                    });
                }
            })
            .catch(error => console.error('Error loading districts:', error));
    }

    // Load districts on page load if state is selected
    if (stateFilter.value) {
        loadDistricts(stateFilter.value, '{{ request("district_id") }}');
    }
});
</script>
@endpush
@endsection

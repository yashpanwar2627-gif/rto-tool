@extends('layouts.app')

@section('title', 'State Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <!-- <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1> -->
            <x-role-badge size="md" />
        </div>
        <!-- <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}</p> -->
        @if($state)
        <p class="text-sm text-purple-600 mt-1">Managing: {{ $state->name }}</p>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition" onclick="toggleSection('totalUsers')">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total Users</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
                </div>
                <div class="ml-auto">
                    <svg class="w-5 h-5 text-gray-400 transform transition" id="totalUsersArrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition" onclick="toggleSection('activeUsers')">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Active Users</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['active_users'] }}</p>
                </div>
                <div class="ml-auto">
                    <svg class="w-5 h-5 text-gray-400 transform transition" id="activeUsersArrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition" onclick="toggleSection('districtAdmins')">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-indigo-100 text-indigo-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">District Admins</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['district_admins'] }}</p>
                </div>
                <div class="ml-auto">
                    <svg class="w-5 h-5 text-gray-400 transform transition" id="districtAdminsArrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition" onclick="toggleSection('applications')">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Applications</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['applications'] }}</p>
                </div>
                <div class="ml-auto">
                    <svg class="w-5 h-5 text-gray-400 transform transition" id="applicationsArrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Users by District Section -->
    <div id="totalUsersSection" class="hidden mb-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Total Users by District</h2>
                <button onclick="toggleSection('totalUsers')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="px-6 py-3 border-b border-gray-200">
                <input type="text" id="searchTotalUsers" placeholder="Search district..." class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" onkeyup="filterList('totalUsers')">
            </div>
            <div class="max-h-64 overflow-y-auto">
                <div class="divide-y divide-gray-200" id="totalUsersList">
                    @php
                        $sortedDistricts = collect($districtStats)->sortBy([
                            fn($a, $b) => $b['users_count'] <=> $a['users_count'] ?: 0,
                            fn($a, $b) => $a['users_count'] == 0 && $b['users_count'] == 0 ? strcmp($a['name'], $b['name']) : 0
                        ])->sortByDesc('users_count')->values();
                        // Re-sort: districts with users first (desc by count), then alphabetically for 0 count
                        $withUsers = $sortedDistricts->filter(fn($d) => $d['users_count'] > 0)->sortByDesc('users_count');
                        $withoutUsers = $sortedDistricts->filter(fn($d) => $d['users_count'] == 0)->sortBy('name');
                        $sortedDistricts = $withUsers->concat($withoutUsers);
                    @endphp
                    @foreach($sortedDistricts as $district)
                    <a href="{{ route('state-admin.users.index', ['district_id' => $district['id']]) }}" class="district-item flex items-center justify-between px-6 py-3 hover:bg-blue-50 transition" data-name="{{ strtolower($district['name']) }}">
                        <span class="text-sm font-medium text-gray-900">{{ $district['name'] }}</span>
                        <span class="px-3 py-1 text-sm font-bold {{ $district['users_count'] > 0 ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-600' }} rounded-full">{{ $district['users_count'] }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Active Users by District Section -->
    <div id="activeUsersSection" class="hidden mb-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Active Users by District</h2>
                <button onclick="toggleSection('activeUsers')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="px-6 py-3 border-b border-gray-200">
                <input type="text" id="searchActiveUsers" placeholder="Search district..." class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500" onkeyup="filterList('activeUsers')">
            </div>
            <div class="max-h-64 overflow-y-auto">
                <div class="divide-y divide-gray-200" id="activeUsersList">
                    @php
                        $withActive = collect($districtStats)->filter(fn($d) => $d['active_count'] > 0)->sortByDesc('active_count');
                        $withoutActive = collect($districtStats)->filter(fn($d) => $d['active_count'] == 0)->sortBy('name');
                        $sortedActive = $withActive->concat($withoutActive);
                    @endphp
                    @foreach($sortedActive as $district)
                    <a href="{{ route('state-admin.users.index', ['district_id' => $district['id'], 'status' => 'active']) }}" class="district-item flex items-center justify-between px-6 py-3 hover:bg-green-50 transition" data-name="{{ strtolower($district['name']) }}">
                        <span class="text-sm font-medium text-gray-900">{{ $district['name'] }}</span>
                        <span class="px-3 py-1 text-sm font-bold {{ $district['active_count'] > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }} rounded-full">{{ $district['active_count'] }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- District Admins by District Section -->
    <div id="districtAdminsSection" class="hidden mb-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">District Admins by District</h2>
                <button onclick="toggleSection('districtAdmins')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="px-6 py-3 border-b border-gray-200">
                <input type="text" id="searchDistrictAdmins" placeholder="Search district..." class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" onkeyup="filterList('districtAdmins')">
            </div>
            <div class="max-h-64 overflow-y-auto">
                <div class="divide-y divide-gray-200" id="districtAdminsList">
                    @php
                        $withAdmins = collect($districtStats)->filter(fn($d) => $d['admin_count'] > 0)->sortByDesc('admin_count');
                        $withoutAdmins = collect($districtStats)->filter(fn($d) => $d['admin_count'] == 0)->sortBy('name');
                        $sortedAdmins = $withAdmins->concat($withoutAdmins);
                    @endphp
                    @foreach($sortedAdmins as $district)
                    <a href="{{ route('state-admin.users.index', ['district_id' => $district['id'], 'role' => 'admin_district']) }}" class="district-item flex items-center justify-between px-6 py-3 hover:bg-indigo-50 transition" data-name="{{ strtolower($district['name']) }}">
                        <span class="text-sm font-medium text-gray-900">{{ $district['name'] }}</span>
                        <span class="px-3 py-1 text-sm font-bold {{ $district['admin_count'] > 0 ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-100 text-gray-600' }} rounded-full">{{ $district['admin_count'] }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Applications by District Section -->
    <div id="applicationsSection" class="hidden mb-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Applications by District</h2>
                <button onclick="toggleSection('applications')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="px-6 py-3 border-b border-gray-200">
                <input type="text" id="searchApplications" placeholder="Search district..." class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-yellow-500 focus:border-yellow-500" onkeyup="filterList('applications')">
            </div>
            <div class="max-h-64 overflow-y-auto">
                <div class="divide-y divide-gray-200" id="applicationsList">
                    @php
                        $withApps = collect($districtStats)->filter(fn($d) => $d['applications_count'] > 0)->sortByDesc('applications_count');
                        $withoutApps = collect($districtStats)->filter(fn($d) => $d['applications_count'] == 0)->sortBy('name');
                        $sortedApps = $withApps->concat($withoutApps);
                    @endphp
                    @foreach($sortedApps as $district)
                    <a href="{{ route('state-admin.applications.index', ['city' => $district['name']]) }}" class="district-item flex items-center justify-between px-6 py-3 hover:bg-yellow-50 transition" data-name="{{ strtolower($district['name']) }}">
                        <span class="text-sm font-medium text-gray-900">{{ $district['name'] }}</span>
                        <span class="px-3 py-1 text-sm font-bold {{ $district['applications_count'] > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-600' }} rounded-full">{{ $district['applications_count'] }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Users & Applications -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Users -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Recent Users</h2>
                <a href="{{ route('state-admin.users.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($recentUsers as $user)
                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    </div>
                    <x-role-badge :role="$user->role" size="sm" />
                </div>
                @empty
                <div class="px-6 py-4 text-sm text-gray-500">No users found.</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Applications -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Recent Applications</h2>
                <a href="{{ route('state-admin.applications.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($recentApplications as $application)
                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $application->reference_number ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-500">{{ $application->customer->name ?? 'Unknown' }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs font-medium rounded-full 
                        @if($application->status === 'completed') bg-green-100 text-green-800
                        @elseif($application->status === 'under_review') bg-yellow-100 text-yellow-800
                        @elseif($application->status === 'rejected') bg-red-100 text-red-800
                        @else bg-blue-100 text-blue-800
                        @endif">
                        {{ ucwords(str_replace('_', ' ', $application->status ?? 'pending')) }}
                    </span>
                </div>
                @empty
                <div class="px-6 py-4 text-sm text-gray-500">No applications found.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
const allSections = ['totalUsers', 'activeUsers', 'districtAdmins', 'applications'];

function toggleSection(type) {
    const section = document.getElementById(type + 'Section');
    const arrow = document.getElementById(type + 'Arrow');
    
    if (section.classList.contains('hidden')) {
        // Close all other sections first
        allSections.forEach(s => {
            if (s !== type) {
                document.getElementById(s + 'Section').classList.add('hidden');
                document.getElementById(s + 'Arrow').classList.remove('rotate-180');
            }
        });
        
        section.classList.remove('hidden');
        arrow.classList.add('rotate-180');
    } else {
        section.classList.add('hidden');
        arrow.classList.remove('rotate-180');
    }
}

function filterList(type) {
    const searchInput = document.getElementById('search' + type.charAt(0).toUpperCase() + type.slice(1));
    const list = document.getElementById(type + 'List');
    const items = list.querySelectorAll('.district-item');
    const searchTerm = searchInput.value.toLowerCase();
    
    items.forEach(item => {
        const name = item.getAttribute('data-name');
        if (name.includes(searchTerm)) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>
@endsection

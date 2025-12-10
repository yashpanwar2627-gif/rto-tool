@extends('layouts.app')

@php
    $dashboardTitle = match(auth()->user()->role) {
        'super_admin' => 'Super Admin Dashboard',
        'partner' => 'Partner Dashboard',
        'admin_state' => 'State Admin Dashboard',
        'admin_district' => 'District Admin Dashboard',
        default => 'Admin Dashboard'
    };
@endphp

@section('title', $dashboardTitle)

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">


    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition" onclick="toggleStateUsers()">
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
                    <svg class="w-5 h-5 text-gray-400 transform transition" id="stateUsersArrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition" onclick="toggleStatsSection('active')">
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
                    <svg class="w-5 h-5 text-gray-400 transform transition" id="activeArrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>

        @if(auth()->user()->isSuperAdmin())
        <div class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition" onclick="toggleStatsSection('partners')">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Partners</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['partners'] }}</p>
                </div>
                <div class="ml-auto">
                    <svg class="w-5 h-5 text-gray-400 transform transition" id="partnersArrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>
        @else
        <div class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition" onclick="toggleStatsSection('admins')">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Admins</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['admins'] }}</p>
                </div>
                <div class="ml-auto">
                    <svg class="w-5 h-5 text-gray-400 transform transition" id="adminsArrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition" onclick="toggleStatsSection('applications')">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Applications</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_applications'] }}</p>
                </div>
                <div class="ml-auto">
                    <svg class="w-5 h-5 text-gray-400 transform transition" id="applicationsArrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- State-wise Active Users (Hidden by default) -->
    <div id="activeSection" class="hidden mb-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Active Users by State</h2>
                <button onclick="toggleStatsSection('active')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="p-6" id="activeStatesContainer">
                <p class="text-gray-500">Loading...</p>
            </div>
        </div>
    </div>

    <!-- State-wise Partners/Admins (Hidden by default) -->
    @if(auth()->user()->isSuperAdmin())
    <div id="partnersSection" class="hidden mb-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Partners by State</h2>
                <button onclick="toggleStatsSection('partners')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="p-6" id="partnersStatesContainer">
                <p class="text-gray-500">Loading...</p>
            </div>
        </div>
    </div>
    @else
    <div id="adminsSection" class="hidden mb-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Admins by State & District</h2>
                <button onclick="toggleStatsSection('admins')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="p-6" id="adminsStatesContainer">
                <p class="text-gray-500">Loading...</p>
            </div>
        </div>
    </div>
    @endif

    <!-- State-wise Applications (Hidden by default) -->
    <div id="applicationsSection" class="hidden mb-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Applications by State</h2>
                <button onclick="toggleStatsSection('applications')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="p-6" id="applicationsStatesContainer">
                <p class="text-gray-500">Loading...</p>
            </div>
        </div>
    </div>

    <!-- Users by State & District (Hidden by default) -->
    <div id="stateUsersSection" class="hidden mb-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Users by State & District</h2>
                <button onclick="toggleStateUsers()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- States with Districts -->
            <div class="p-4 max-h-[500px] overflow-y-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($usersByState as $state)
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-3 cursor-pointer" onclick="toggleStateDistricts({{ $state->id }})">
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $state->name }}</p>
                                <p class="text-xs text-gray-500">Click to expand</p>
                            </div>
                            <span class="px-3 py-1 text-lg font-bold {{ $state->users_count > 0 ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-500' }} rounded-full">{{ $state->users_count }}</span>
                        </div>
                        <!-- Districts List -->
                        <div class="hidden border-t border-gray-200 pt-3 mt-2" id="state-districts-{{ $state->id }}">
                            <p class="text-xs text-gray-500 mb-2">Loading districts...</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="px-6 py-3 border-t border-gray-200 bg-gray-50">
                <a href="{{ route('admin.users.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All Users →</a>
            </div>
        </div>
    </div>
    
    <!-- Users by State & Role Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Users by State</h2>
            </div>
            <div class="p-4 max-h-80 overflow-y-auto">
                <div class="space-y-2">
                    @foreach($usersByState as $state)
                    @if($state->users_count > 0)
                    <a href="{{ route('admin.users.index', ['state_id' => $state->id]) }}" class="flex items-center justify-between p-2 rounded hover:bg-gray-50 transition">
                        <span class="text-sm text-gray-700">{{ $state->name }}</span>
                        <span class="px-3 py-1 text-sm font-medium bg-blue-100 text-blue-800 rounded-full">{{ $state->users_count }}</span>
                    </a>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
        
        <!-- Users by Role Summary -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Count users by Role</h2>
            </div>
            <div class="p-4 max-h-80 overflow-y-auto">
                <div class="space-y-2">
                    @foreach($usersByRole as $role => $count)
                    <a href="{{ route('admin.users.index', ['role' => $role]) }}" class="flex items-center justify-between p-2 rounded hover:bg-gray-50 transition">
                        <span class="text-sm text-gray-700 capitalize">{{ str_replace('_', ' ', $role) }}</span>
                        <span class="px-3 py-1 text-sm font-medium bg-blue-100 text-blue-800 rounded-full">{{ $count }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Quick Actions</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('admin.users.index') }}" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                    <span class="ml-3 text-sm font-medium text-gray-900">Manage Users</span>
                </a>
                <a href="{{ route('admin.users.create') }}" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                    <span class="ml-3 text-sm font-medium text-gray-900">Add User</span>
                </a>
                <a href="{{ route('admin.applications.index') }}" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="ml-3 text-sm font-medium text-gray-900">Applications</span>
                </a>
                <a href="{{ route('vahan.afms') }}" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                    <span class="ml-3 text-sm font-medium text-gray-900">Vahan AFMS</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Users & Applications -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Users -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Recent Users</h2>
                <a href="{{ route('admin.users.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($recentUsers as $user)
                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs font-medium rounded-full 
                        @if($user->status === 'active') bg-green-100 text-green-800
                        @elseif($user->status === 'pending') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($user->status) }}
                    </span>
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
                <a href="{{ route('admin.applications.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($recentApplications as $application)
                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $application->application_number ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-500">{{ $application->customer->name ?? 'Unknown' }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                        {{ ucfirst($application->status ?? 'pending') }}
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
// All section types for accordion behavior
const allSectionTypes = ['stateUsers', 'active', 'partners', 'admins', 'applications'];

function closeAllSections(exceptType = null) {
    allSectionTypes.forEach(type => {
        if (type === exceptType) return;
        
        const sectionId = type === 'stateUsers' ? 'stateUsersSection' : type + 'Section';
        const arrowId = type === 'stateUsers' ? 'stateUsersArrow' : type + 'Arrow';
        
        const section = document.getElementById(sectionId);
        const arrow = document.getElementById(arrowId);
        
        if (section && !section.classList.contains('hidden')) {
            section.classList.add('hidden');
        }
        if (arrow) {
            arrow.classList.remove('rotate-180');
        }
    });
}

function toggleStateUsers() {
    const section = document.getElementById('stateUsersSection');
    const arrow = document.getElementById('stateUsersArrow');
    
    if (section.classList.contains('hidden')) {
        closeAllSections('stateUsers');
        section.classList.remove('hidden');
        arrow.classList.add('rotate-180');
    } else {
        section.classList.add('hidden');
        arrow.classList.remove('rotate-180');
    }
}

// Store state districts cache for search
let stateDistrictsCache = {};

// Toggle state districts with user details
function toggleStateDistricts(stateId) {
    const container = document.getElementById('state-districts-' + stateId);
    
    if (container.classList.contains('hidden')) {
        container.classList.remove('hidden');
        container.innerHTML = '<p class="text-xs text-gray-500">Loading districts...</p>';
        
        fetch(`/admin/api/district-users?state_id=${stateId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('HTTP error! status: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (data.districts && data.districts.length > 0) {
                    // Sort: users wali districts pehle (descending), phir alphabetically
                    const sorted = data.districts.sort((a, b) => {
                        const countA = a.users_count || 0;
                        const countB = b.users_count || 0;
                        if (countA > 0 && countB === 0) return -1;
                        if (countA === 0 && countB > 0) return 1;
                        if (countA > 0 && countB > 0) return countB - countA;
                        return a.name.localeCompare(b.name);
                    });
                    
                    stateDistrictsCache[stateId] = sorted;
                    renderStateDistrictList(stateId, sorted);
                } else {
                    container.innerHTML = '<p class="text-xs text-gray-500">No districts found for this state</p>';
                }
            })
            .catch(error => {
                console.error('Error loading districts:', error);
                container.innerHTML = '<p class="text-xs text-gray-500">No districts available</p>';
            });
    } else {
        container.classList.add('hidden');
    }
}

// Render district list with search bar
function renderStateDistrictList(stateId, districts) {
    const container = document.getElementById('state-districts-' + stateId);
    
    let html = `
        <div class="mb-3" onclick="event.stopPropagation()">
            <input type="text" placeholder="Search district..." 
                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                onclick="event.stopPropagation()"
                onkeyup="filterStateDistricts(${stateId}, this.value)">
        </div>
        <div class="space-y-2 max-h-64 overflow-y-auto" id="state-district-list-${stateId}">
    `;
    
    districts.forEach(district => {
        const count = district.users_count || 0;
        const countClass = count > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-500';
        html += `
            <a href="/admin/users?district_id=${district.id}" class="block bg-white rounded p-2 hover:bg-blue-50">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-700">${district.name}</span>
                    <span class="px-2 py-0.5 text-xs font-medium ${countClass} rounded-full">${count}</span>
                </div>
            </a>
        `;
    });
    html += '</div>';
    container.innerHTML = html;
}

// Filter districts by search query
function filterStateDistricts(stateId, query) {
    const districts = stateDistrictsCache[stateId] || [];
    const filtered = districts.filter(d => d.name.toLowerCase().includes(query.toLowerCase()));
    
    const listDiv = document.getElementById('state-district-list-' + stateId);
    if (!listDiv) return;
    
    if (filtered.length === 0) {
        listDiv.innerHTML = '<p class="text-xs text-gray-500 p-2">No districts found</p>';
        return;
    }
    
    let html = '';
    filtered.forEach(district => {
        const count = district.users_count || 0;
        const countClass = count > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-500';
        html += `
            <a href="/admin/users?district_id=${district.id}" class="block bg-white rounded p-2 hover:bg-blue-50">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-700">${district.name}</span>
                    <span class="px-2 py-0.5 text-xs font-medium ${countClass} rounded-full">${count}</span>
                </div>
            </a>
        `;
    });
    listDiv.innerHTML = html;
}

function toggleStatsSection(type) {
    const section = document.getElementById(type + 'Section');
    const arrow = document.getElementById(type + 'Arrow');
    const container = document.getElementById(type + 'StatesContainer');
    
    if (section.classList.contains('hidden')) {
        closeAllSections(type);
        section.classList.remove('hidden');
        arrow.classList.add('rotate-180');
        loadStateStats(type, container);
    } else {
        section.classList.add('hidden');
        arrow.classList.remove('rotate-180');
    }
}

function loadStateStats(type, container) {
    container.innerHTML = '<p class="text-gray-500">Loading...</p>';
    
    fetch(`/admin/api/state-stats?type=${type}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('HTTP error! status: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log('State stats data:', data);
            if (data.states && data.states.length > 0) {
                let html = '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">';
                data.states.forEach(state => {
                    const bgColor = type === 'active' ? 'bg-green-100 text-green-800' : 
                                   type === 'admins' ? 'bg-purple-100 text-purple-800' : 
                                   type === 'partners' ? 'bg-purple-100 text-purple-800' :
                                   'bg-yellow-100 text-yellow-800';
                    
                    // All types show districts on click
                    if (false) {
                        // Placeholder - not used
                    } else {
                        html += `
                            <div class="bg-gray-50 rounded-lg p-4 cursor-pointer hover:bg-gray-100 transition" onclick="toggleTypeDistricts('${type}', ${state.id}, '${state.name}', this)">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">${state.name}</p>
                                        <p class="text-xs text-gray-500">Click to view districts</p>
                                    </div>
                                    <span class="px-3 py-1 text-lg font-bold ${bgColor} rounded-full">${state.count}</span>
                                </div>
                                <div class="district-breakdown hidden mt-4 pt-4 border-t border-gray-200 max-h-64 overflow-y-auto" id="${type}-districts-${state.id}">
                                    <p class="text-xs text-gray-500">Loading districts...</p>
                                </div>
                            </div>
                        `;
                    }
                });
                html += '</div>';
                container.innerHTML = html;
            } else {
                container.innerHTML = '<p class="text-gray-500">No data found</p>';
            }
        })
        .catch(error => {
            console.error('Error loading state stats:', error);
            container.innerHTML = '<p class="text-red-500">Error loading data: ' + error.message + '</p>';
        });
}

// Store type districts data for search
let typeDistrictsCache = {};

function toggleTypeDistricts(type, stateId, stateName, element) {
    const districtDiv = document.getElementById(type + '-districts-' + stateId);
    const cacheKey = type + '-' + stateId;
    
    if (districtDiv.classList.contains('hidden')) {
        districtDiv.classList.remove('hidden');
        districtDiv.innerHTML = '<p class="text-xs text-gray-500">Loading districts...</p>';
        
        let url = type === 'applications' 
            ? `/admin/api/district-applications?state_name=${encodeURIComponent(stateName)}`
            : `/admin/api/district-users?state_id=${stateId}&type=${type}`;
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.districts && data.districts.length > 0) {
                    // Sort: districts with count > 0 first (by count desc), then alphabetically
                    const sorted = data.districts.sort((a, b) => {
                        const countA = a.users_count !== undefined ? a.users_count : a.count;
                        const countB = b.users_count !== undefined ? b.users_count : b.count;
                        if (countA > 0 && countB === 0) return -1;
                        if (countA === 0 && countB > 0) return 1;
                        if (countA > 0 && countB > 0) return countB - countA;
                        return a.name.localeCompare(b.name);
                    });
                    
                    typeDistrictsCache[cacheKey] = { districts: sorted, type: type };
                    renderTypeDistrictList(type, stateId, sorted);
                } else {
                    districtDiv.innerHTML = '<p class="text-xs text-gray-500">No districts found</p>';
                }
            })
            .catch(error => {
                console.error('Error loading type districts:', error);
                districtDiv.innerHTML = '<p class="text-xs text-gray-500">No districts available</p>';
            });
    } else {
        districtDiv.classList.add('hidden');
    }
}

function renderTypeDistrictList(type, stateId, districts) {
    const districtDiv = document.getElementById(type + '-districts-' + stateId);
    const cacheKey = type + '-' + stateId;
    
    const bgColor = type === 'active' ? 'bg-green-100 text-green-800' : 
                   type === 'admins' ? 'bg-purple-100 text-purple-800' : 
                   'bg-yellow-100 text-yellow-800';
    const zeroBgColor = 'bg-gray-100 text-gray-600';
    
    let html = `
        <div class="mb-3" onclick="event.stopPropagation()">
            <input type="text" placeholder="Search district..." 
                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                onclick="event.stopPropagation()"
                onkeyup="filterTypeDistricts('${cacheKey}', this.value)">
        </div>
        <div class="space-y-2" id="type-district-list-${cacheKey}">
    `;
    
    districts.forEach(district => {
        const count = district.users_count !== undefined ? district.users_count : district.count;
        let link = `/admin/users?district_id=${district.id}`;
        if (type === 'applications') {
            link = `/admin/applications?city=${encodeURIComponent(district.name)}`;
        } else if (type === 'admins') {
            link = `/admin/users?district_id=${district.id}&admin_roles=1`;
        } else if (type === 'partners') {
            link = `/admin/users?district_id=${district.id}&role=partner`;
        } else if (type === 'active') {
            link = `/admin/users?district_id=${district.id}&status=active`;
        }
        const countClass = count > 0 ? bgColor : zeroBgColor;
        html += `
            <a href="${link}" class="flex items-center justify-between p-2 bg-white rounded hover:bg-blue-50 transition">
                <span class="text-sm text-gray-700">${district.name}</span>
                <span class="px-2 py-0.5 text-xs font-medium ${countClass} rounded-full">${count}</span>
            </a>
        `;
    });
    html += '</div>';
    districtDiv.innerHTML = html;
}

function filterTypeDistricts(cacheKey, query) {
    const cached = typeDistrictsCache[cacheKey];
    if (!cached) return;
    
    const districts = cached.districts;
    const type = cached.type;
    const filtered = districts.filter(d => d.name.toLowerCase().includes(query.toLowerCase()));
    
    const listDiv = document.getElementById('type-district-list-' + cacheKey);
    if (!listDiv) return;
    
    if (filtered.length === 0) {
        listDiv.innerHTML = '<p class="text-xs text-gray-500 p-2">No districts found</p>';
        return;
    }
    
    const bgColor = type === 'active' ? 'bg-green-100 text-green-800' : 
                   type === 'admins' ? 'bg-purple-100 text-purple-800' : 
                   'bg-yellow-100 text-yellow-800';
    const zeroBgColor = 'bg-gray-100 text-gray-600';
    
    let html = '';
    filtered.forEach(district => {
        const count = district.users_count !== undefined ? district.users_count : district.count;
        let link = `/admin/users?district_id=${district.id}`;
        if (type === 'applications') {
            link = `/admin/applications?city=${encodeURIComponent(district.name)}`;
        } else if (type === 'admins') {
            link = `/admin/users?district_id=${district.id}&admin_roles=1`;
        } else if (type === 'partners') {
            link = `/admin/users?district_id=${district.id}&role=partner`;
        } else if (type === 'active') {
            link = `/admin/users?district_id=${district.id}&status=active`;
        }
        const countClass = count > 0 ? bgColor : zeroBgColor;
        html += `
            <a href="${link}" class="flex items-center justify-between p-2 bg-white rounded hover:bg-blue-50 transition">
                <span class="text-sm text-gray-700">${district.name}</span>
                <span class="px-2 py-0.5 text-xs font-medium ${countClass} rounded-full">${count}</span>
            </a>
        `;
    });
    listDiv.innerHTML = html;
}

// Store districts data for search
let districtsCache = {};

function toggleDistrictUsers(stateId, stateName) {
    const districtDiv = document.getElementById('districts-' + stateId);
    
    if (districtDiv.classList.contains('hidden')) {
        districtDiv.classList.remove('hidden');
        districtDiv.innerHTML = '<p class="text-xs text-gray-500">Loading districts...</p>';
        
        fetch(`/admin/api/district-users?state_id=${stateId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('HTTP error! status: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (data.districts && data.districts.length > 0) {
                    // Sort: districts with users first (by count desc), then alphabetically
                    const sorted = data.districts.sort((a, b) => {
                        if (a.users_count > 0 && b.users_count === 0) return -1;
                        if (a.users_count === 0 && b.users_count > 0) return 1;
                        if (a.users_count > 0 && b.users_count > 0) return b.users_count - a.users_count;
                        return a.name.localeCompare(b.name);
                    });
                    
                    districtsCache[stateId] = sorted;
                    renderDistrictList(stateId, sorted);
                } else {
                    districtDiv.innerHTML = '<p class="text-xs text-gray-500">No districts found for this state</p>';
                }
            })
            .catch(error => {
                console.error('Error loading districts:', error);
                districtDiv.innerHTML = '<p class="text-xs text-gray-500">No districts available</p>';
            });
    } else {
        districtDiv.classList.add('hidden');
    }
}

function renderDistrictList(stateId, districts) {
    const districtDiv = document.getElementById('districts-' + stateId);
    
    let html = `
        <div class="mb-3" onclick="event.stopPropagation()">
            <input type="text" placeholder="Search district..." 
                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                onclick="event.stopPropagation()"
                onkeyup="filterDistricts(${stateId}, this.value)">
        </div>
        <div class="space-y-2" id="district-list-${stateId}">
    `;
    
    districts.forEach(district => {
        const countClass = district.users_count > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600';
        html += `
            <a href="/admin/users?district_id=${district.id}" class="flex items-center justify-between p-2 bg-white rounded hover:bg-blue-50 transition">
                <span class="text-sm text-gray-700">${district.name}</span>
                <span class="px-2 py-0.5 text-xs font-medium ${countClass} rounded-full">${district.users_count}</span>
            </a>
        `;
    });
    html += '</div>';
    districtDiv.innerHTML = html;
}

function filterDistricts(stateId, query) {
    const districts = districtsCache[stateId] || [];
    const filtered = districts.filter(d => d.name.toLowerCase().includes(query.toLowerCase()));
    
    const listDiv = document.getElementById('district-list-' + stateId);
    if (!listDiv) return;
    
    if (filtered.length === 0) {
        listDiv.innerHTML = '<p class="text-xs text-gray-500 p-2">No districts found</p>';
        return;
    }
    
    let html = '';
    filtered.forEach(district => {
        const countClass = district.users_count > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600';
        html += `
            <a href="/admin/users?district_id=${district.id}" class="flex items-center justify-between p-2 bg-white rounded hover:bg-blue-50 transition">
                <span class="text-sm text-gray-700">${district.name}</span>
                <span class="px-2 py-0.5 text-xs font-medium ${countClass} rounded-full">${district.users_count}</span>
            </a>
        `;
    });
    listDiv.innerHTML = html;
}
</script>
@endsection

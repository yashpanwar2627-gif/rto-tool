@extends('layouts.app')

@section('title', 'District Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <!-- <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1> -->
            <x-role-badge size="md" />
        </div>
        <!-- <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}</p> -->
        @if($district)
        <p class="text-sm text-indigo-600 mt-1">Managing: {{ $district->name }}, {{ $district->state->name ?? '' }}</p>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Users Card -->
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

        <!-- Active Users Card -->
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

        <!-- Processors Card -->
        <div class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition" onclick="toggleSection('processors')">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Processors</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['processors'] }}</p>
                </div>
                <div class="ml-auto">
                    <svg class="w-5 h-5 text-gray-400 transform transition" id="processorsArrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Applications Card -->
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

    <!-- Total Users by Role Section -->
    <div id="totalUsersSection" class="hidden mb-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Total Users by Role</h2>
                <button onclick="toggleSection('totalUsers')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($usersByRole as $role => $count)
                <a href="{{ route('district-admin.users.index', ['role' => $role]) }}" class="flex items-center justify-between px-6 py-3 hover:bg-blue-50 transition">
                    <span class="text-sm font-medium text-gray-900 capitalize">{{ str_replace('_', ' ', $role) }}</span>
                    <span class="px-3 py-1 text-sm font-bold {{ $count > 0 ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-600' }} rounded-full">{{ $count }}</span>
                </a>
                @empty
                <div class="px-6 py-4 text-sm text-gray-500">No users found.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Active Users by Role Section -->
    <div id="activeUsersSection" class="hidden mb-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Active Users by Role</h2>
                <button onclick="toggleSection('activeUsers')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($activeUsersByRole as $role => $count)
                <a href="{{ route('district-admin.users.index', ['role' => $role, 'status' => 'active']) }}" class="flex items-center justify-between px-6 py-3 hover:bg-green-50 transition">
                    <span class="text-sm font-medium text-gray-900 capitalize">{{ str_replace('_', ' ', $role) }}</span>
                    <span class="px-3 py-1 text-sm font-bold {{ $count > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }} rounded-full">{{ $count }}</span>
                </a>
                @empty
                <div class="px-6 py-4 text-sm text-gray-500">No active users found.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Processors List Section -->
    <div id="processorsSection" class="hidden mb-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Document Processors</h2>
                <button onclick="toggleSection('processors')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="divide-y divide-gray-200 max-h-64 overflow-y-auto">
                @forelse($processorsList as $processor)
                <a href="{{ route('district-admin.users.show', $processor->id) }}" class="flex items-center justify-between px-6 py-3 hover:bg-purple-50 transition">
                    <div>
                        <span class="text-sm font-medium text-gray-900">{{ $processor->name }}</span>
                        <p class="text-xs text-gray-500">{{ $processor->email }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs font-medium {{ $processor->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }} rounded-full">
                        {{ ucfirst($processor->status) }}
                    </span>
                </a>
                @empty
                <div class="px-6 py-4 text-sm text-gray-500">No processors found.</div>
                @endforelse
            </div>
            <div class="px-6 py-3 border-t border-gray-200">
                <a href="{{ route('district-admin.users.index', ['role' => 'document_processor']) }}" class="text-sm text-purple-600 hover:text-purple-800">View All Processors →</a>
            </div>
        </div>
    </div>

    <!-- Applications by Status Section -->
    <div id="applicationsSection" class="hidden mb-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Applications by Status</h2>
                <button onclick="toggleSection('applications')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($applicationsByStatus as $status => $count)
                <a href="{{ route('district-admin.applications.index', ['status' => $status]) }}" class="flex items-center justify-between px-6 py-3 hover:bg-yellow-50 transition">
                    <span class="text-sm font-medium text-gray-900 capitalize">{{ str_replace('_', ' ', $status) }}</span>
                    <span class="px-3 py-1 text-sm font-bold 
                        @if($status === 'completed') bg-green-100 text-green-800
                        @elseif($status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($status === 'rejected') bg-red-100 text-red-800
                        @else bg-blue-100 text-blue-800 @endif rounded-full">{{ $count }}</span>
                </a>
                @empty
                <div class="px-6 py-4 text-sm text-gray-500">No applications found.</div>
                @endforelse
            </div>
            <div class="px-6 py-3 border-t border-gray-200">
                <a href="{{ route('district-admin.applications.index') }}" class="text-sm text-yellow-600 hover:text-yellow-800">View All Applications →</a>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="{{ route('district-admin.applications.index', ['pending' => '1']) }}" class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition cursor-pointer">
            <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_applications'] }}</p>
            <p class="text-sm text-gray-600 mt-1">Pending Applications</p>
        </a>
        <a href="{{ route('district-admin.applications.index', ['status' => 'completed']) }}" class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition cursor-pointer">
            <p class="text-3xl font-bold text-green-600">{{ $stats['completed_applications'] }}</p>
            <p class="text-sm text-gray-600 mt-1">Completed Applications</p>
        </a>
        <a href="{{ route('district-admin.users.index', ['role' => 'customer']) }}" class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition cursor-pointer">
            <p class="text-3xl font-bold text-gray-600">{{ $stats['customers'] }}</p>
            <p class="text-sm text-gray-600 mt-1">Customers</p>
        </a>
    </div>

    <!-- Recent Users & Applications -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Users -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Recent Users</h2>
                <a href="{{ route('district-admin.users.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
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
                <a href="{{ route('district-admin.applications.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($recentApplications as $application)
                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $application->application_number ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-500">{{ $application->customer->name ?? 'Unknown' }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs font-medium rounded-full 
                        @if($application->status === 'completed') bg-green-100 text-green-800
                        @elseif($application->status === 'pending') bg-yellow-100 text-yellow-800
                        @else bg-blue-100 text-blue-800 @endif">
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
const allSections = ['totalUsers', 'activeUsers', 'processors', 'applications'];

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
</script>
@endsection

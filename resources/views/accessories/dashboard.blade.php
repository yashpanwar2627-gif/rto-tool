@extends('layouts.app')

@section('title', 'Accessories Manager Dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <!-- <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1> -->
            <x-role-badge size="md" />
        </div>
        <!-- <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}</p> -->
        @if($district)
        <p class="text-sm text-orange-600 mt-1">Managing: {{ $district->name }}, {{ $district->state->name ?? '' }}</p>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <a href="{{ route('accessories.applications.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">My Applications</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_applications'] }}</p>
                </div>
            </div>
        </a>

        <a href="{{ route('accessories.applications.index', ['pending_section' => '1']) }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Pending Section</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_section'] }}</p>
                </div>
            </div>
        </a>

        <a href="{{ route('accessories.applications.index', ['pending_billing' => '1']) }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Pending Billing</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_billing'] }}</p>
                </div>
            </div>
        </a>

        <a href="{{ route('accessories.applications.index', ['payment_status' => 'pending']) }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Pending Payment</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_payment'] }}</p>
                </div>
            </div>
        </a>

        <a href="{{ route('accessories.applications.index', ['status' => 'completed']) }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Completed</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['completed_applications'] }}</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Applications by Status & Payment Status -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Applications by Status -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">Applications by Status</h2>
                <a href="{{ route('accessories.applications.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($applicationsByStatus as $status => $count)
                    <a href="{{ route('accessories.applications.index', ['status' => $status]) }}" class="flex items-center justify-between hover:bg-gray-50 p-2 rounded transition">
                        <span class="text-sm text-gray-600 capitalize">{{ str_replace('_', ' ', $status) }}</span>
                        <span class="px-3 py-1 text-sm font-medium rounded-full 
                            @if($status === 'completed') bg-green-100 text-green-800
                            @elseif($status === 'pending' || $status === 'submitted') bg-yellow-100 text-yellow-800
                            @elseif($status === 'rejected') bg-red-100 text-red-800
                            @else bg-blue-100 text-blue-800 @endif">
                            {{ $count }}
                        </span>
                    </a>
                    @empty
                    <p class="text-sm text-gray-500">No applications yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Applications by Payment Status -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Payment Status</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($applicationsByPaymentStatus as $status => $count)
                    <a href="{{ route('accessories.applications.index', ['payment_status' => $status]) }}" class="flex items-center justify-between hover:bg-gray-50 p-2 rounded transition">
                        <span class="text-sm text-gray-600 capitalize">{{ $status ?? 'pending' }}</span>
                        <span class="px-3 py-1 text-sm font-medium rounded-full 
                            @if($status === 'paid') bg-green-100 text-green-800
                            @elseif($status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($status === 'failed') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $count }}
                        </span>
                    </a>
                    @empty
                    <p class="text-sm text-gray-500">No payment data yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Available Staff -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Section Managers -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Section Managers</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($sectionManagers as $manager)
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-sm font-medium text-gray-900">{{ $manager->name }}</span>
                            <p class="text-xs text-gray-500">{{ ucwords(str_replace('_', ' ', str_replace('section_', '', $manager->role))) }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Active</span>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500">No section managers available in your district.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Billing Managers -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Billing Managers</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($billingManagers as $manager)
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-sm font-medium text-gray-900">{{ $manager->name }}</span>
                            <p class="text-xs text-gray-500">{{ $manager->email }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Active</span>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500">No billing managers available in your district.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Applications -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-lg font-medium text-gray-900">Recent Applications</h2>
            <a href="{{ route('accessories.applications.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentApplications as $application)
            <a href="{{ route('accessories.applications.show', $application) }}" class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $application->reference_number ?? 'N/A' }}</p>
                    <p class="text-sm text-gray-500">{{ $application->customer->name ?? 'Unknown' }}</p>
                    @if($application->vehicleDetail)
                    <p class="text-xs text-gray-400">{{ $application->vehicleDetail->vehicle_number ?? '' }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <div class="flex gap-2 mb-1">
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            @if($application->status === 'completed') bg-green-100 text-green-800
                            @elseif($application->status === 'submitted') bg-yellow-100 text-yellow-800
                            @else bg-blue-100 text-blue-800 @endif">
                            {{ ucwords(str_replace('_', ' ', $application->status ?? 'pending')) }}
                        </span>
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            @if($application->payment_status === 'paid') bg-green-100 text-green-800
                            @elseif($application->payment_status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($application->payment_status ?? 'pending') }}
                        </span>
                    </div>
                    @if($application->assignedSectionManager)
                    <p class="text-xs text-gray-500">Section: {{ $application->assignedSectionManager->name }}</p>
                    @else
                    <p class="text-xs text-orange-500">Section: Not Assigned</p>
                    @endif
                </div>
            </a>
            @empty
            <div class="px-6 py-4 text-sm text-gray-500">No applications assigned to you yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Customer Dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Welcome, {{ auth()->user()->name }}</h1>
            <p class="text-gray-600">Manage your vehicle registration applications</p>
        </div>
        <div class="flex items-center space-x-4">
            <!-- Notification Badge -->
            @if($notificationBadgeCount > 0)
            <div class="relative">
                <button class="p-2 text-gray-600 hover:text-gray-900 relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                        {{ $notificationBadgeCount }}
                    </span>
                </button>
            </div>
            @endif
            <a href="{{ route('customer.applications.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition">
                + New Application
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Applications</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-full">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Pending</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['pending'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Completed</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['completed'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-full">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Rejected</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['rejected'] }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($summary['total'] === 0)
    <!-- Empty State -->
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No applications yet</h3>
        <p class="text-gray-500 mb-6">Get started by creating your first vehicle registration application.</p>
        <a href="{{ route('customer.applications.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition inline-block">
            Create Your First Application
        </a>
    </div>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Applications -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Recent Applications</h2>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($recentApplications as $application)
                <a href="{{ route('customer.applications.show', $application) }}" class="block px-6 py-4 hover:bg-gray-50 transition">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium text-gray-900">{{ $application->reference_number }}</p>
                            <p class="text-sm text-gray-500">{{ $application->vehicleDetail?->vehicle_number ?? 'No vehicle number' }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($application->status === 'draft') bg-gray-100 text-gray-800
                                @elseif($application->status === 'submitted') bg-blue-100 text-blue-800
                                @elseif($application->status === 'under_review') bg-yellow-100 text-yellow-800
                                @elseif($application->status === 'verified') bg-purple-100 text-purple-800
                                @elseif($application->status === 'completed') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucwords(str_replace('_', ' ', $application->status)) }}
                            </span>
                            <p class="text-xs text-gray-500 mt-1">{{ $application->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </a>
                @empty
                <div class="px-6 py-4 text-gray-500 text-center">No recent applications</div>
                @endforelse
            </div>
            @if($summary['total'] > 5)
            <div class="px-6 py-4 border-t border-gray-200">
                <a href="{{ route('customer.applications.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    View all applications →
                </a>
            </div>
            @endif
        </div>

        <!-- Draft Applications -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Draft Applications</h2>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($drafts as $draft)
                <a href="{{ route('customer.applications.edit', $draft) }}" class="block px-6 py-4 hover:bg-gray-50 transition">
                    <div class="flex justify-between items-center mb-2">
                        <div>
                            <p class="font-medium text-gray-900">{{ $draft->reference_number }}</p>
                            <p class="text-sm text-gray-500">{{ $draft->vehicleDetail?->vehicle_number ?? 'No vehicle number' }}</p>
                        </div>
                        <span class="text-sm text-gray-500">{{ $draft->completion_percentage }}% complete</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $draft->completion_percentage }}%"></div>
                    </div>
                </a>
                @empty
                <div class="px-6 py-4 text-gray-500 text-center">No draft applications</div>
                @endforelse
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

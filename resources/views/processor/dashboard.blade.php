@extends('layouts.app')

@section('title', 'Document Processor Dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Welcome, {{ auth()->user()->name }}</h1>
            <p class="text-gray-600">Manage vehicle registration applications</p>
        </div>
        <a href="{{ route('processor.applications.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition">
            + New Application
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <a href="{{ route('processor.applications.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Applications</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_applications'] }}</p>
                </div>
            </div>
        </a>

        <a href="{{ route('processor.applications.index', ['status' => 'draft']) }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 bg-gray-100 rounded-full">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Draft</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['draft_applications'] }}</p>
                </div>
            </div>
        </a>

        <a href="{{ route('processor.applications.index', ['status' => 'submitted']) }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-full">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Submitted</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['submitted_applications'] }}</p>
                </div>
            </div>
        </a>

        <a href="{{ route('processor.applications.index', ['status' => 'completed']) }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Completed</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['completed_applications'] }}</p>
                </div>
            </div>
        </a>
    </div>

    @if($stats['total_applications'] === 0)
    <!-- Empty State -->
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No applications yet</h3>
        <p class="text-gray-500 mb-6">Get started by creating your first vehicle registration application.</p>
        <a href="{{ route('processor.applications.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition inline-block">
            Create Your First Application
        </a>
    </div>
    @else
    <!-- Recent Applications -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-900">Recent Applications</h2>
            <a href="{{ route('processor.applications.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                View all →
            </a>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentApplications as $application)
            <a href="{{ route('processor.applications.show', $application) }}" class="block px-6 py-4 hover:bg-gray-50 transition">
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
    </div>
    @endif
</div>
@endsection

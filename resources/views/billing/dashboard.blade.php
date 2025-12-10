@extends('layouts.app')

@section('title', 'Billing Manager Dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <!-- <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1> -->
            <!-- <x-role-badge size="md" /> -->
        </div>
        <!-- <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}</p> -->
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="{{ route('billing.applications.index', ['payment_status' => 'pending']) }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Pending Payments</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $pendingPayments }}</p>
                </div>
            </div>
        </a>

        <a href="{{ route('billing.applications.index', ['payment_status' => 'paid']) }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Completed Payments</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $completedPayments }}</p>
                </div>
            </div>
        </a>

        <a href="{{ route('billing.applications.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total Collected</p>
                    <p class="text-2xl font-bold text-gray-900">₹{{ number_format($totalAmount, 2) }}</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Recent Applications -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-lg font-medium text-gray-900">Recent Applications</h2>
            <a href="{{ route('billing.applications.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentApplications as $application)
            <a href="{{ route('billing.applications.show', $application) }}" class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $application->reference_number ?? 'N/A' }}</p>
                    <p class="text-sm text-gray-500">{{ $application->customer->name ?? 'Unknown' }}</p>
                    @if($application->vehicleDetail)
                    <p class="text-xs text-gray-400">{{ $application->vehicleDetail->vehicle_number ?? '' }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <span class="px-2 py-1 text-xs font-medium rounded-full 
                        @if($application->payment_status === 'paid') bg-green-100 text-green-800
                        @elseif($application->payment_status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($application->payment_status === 'failed') bg-red-100 text-red-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst($application->payment_status ?? 'pending') }}
                    </span>
                    @if($application->payment_amount)
                    <p class="text-sm text-gray-600 mt-1">₹{{ number_format($application->payment_amount, 2) }}</p>
                    @endif
                </div>
            </a>
            @empty
            <div class="px-6 py-4 text-sm text-gray-500">No applications assigned yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

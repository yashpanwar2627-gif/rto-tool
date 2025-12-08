@extends('layouts.app')

@section('title', 'Applications')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Applications</h1>
            <p class="text-gray-600">View and manage all vehicle registration applications</p>
        </div>
        <a href="{{ route('processor.applications.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition">
            + New Application
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        {{ session('error') }}
    </div>
    @endif

    <!-- Status Filter Tabs -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px">
                <a href="{{ route('processor.applications.index') }}" 
                   class="px-6 py-3 border-b-2 text-sm font-medium {{ !isset($currentStatus) || !$currentStatus ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    All
                </a>
                <a href="{{ route('processor.applications.index', ['status' => 'draft']) }}" 
                   class="px-6 py-3 border-b-2 text-sm font-medium {{ ($currentStatus ?? '') === 'draft' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Draft
                </a>
                <a href="{{ route('processor.applications.index', ['status' => 'submitted']) }}" 
                   class="px-6 py-3 border-b-2 text-sm font-medium {{ ($currentStatus ?? '') === 'submitted' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Submitted
                </a>
                <a href="{{ route('processor.applications.index', ['status' => 'under_review']) }}" 
                   class="px-6 py-3 border-b-2 text-sm font-medium {{ ($currentStatus ?? '') === 'under_review' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Under Review
                </a>
                <a href="{{ route('processor.applications.index', ['status' => 'completed']) }}" 
                   class="px-6 py-3 border-b-2 text-sm font-medium {{ ($currentStatus ?? '') === 'completed' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Completed
                </a>
            </nav>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reference</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Updated</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($applications as $application)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $application->reference_number }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $application->vehicleDetail?->vehicle_number ?? '-' }}</div>
                        <div class="text-sm text-gray-500">{{ $application->vehicleDetail?->vehicle_rc ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($application->status === 'draft') bg-gray-100 text-gray-800
                            @elseif($application->status === 'submitted') bg-blue-100 text-blue-800
                            @elseif($application->status === 'under_review') bg-yellow-100 text-yellow-800
                            @elseif($application->status === 'completed') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucwords(str_replace('_', ' ', $application->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $application->submitted_at?->format('M j, Y') ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $application->updated_at->format('M j, Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                        <a href="{{ route('processor.applications.show', $application) }}" class="text-blue-600 hover:text-blue-900">View</a>
                        @if($application->status === 'draft')
                        <a href="{{ route('processor.applications.edit', $application) }}" class="text-green-600 hover:text-green-900">Edit</a>
                        <form action="{{ route('processor.applications.submit', $application) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to submit this application?')">
                            @csrf
                            <button type="submit" class="text-orange-600 hover:text-orange-900">Submit</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="text-lg font-medium">No applications found</p>
                        <p class="mt-1">Get started by creating your first application.</p>
                        <a href="{{ route('processor.applications.create') }}" class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition">
                            Create Application
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($applications->hasPages())
    <div class="mt-6">
        {{ $applications->appends(['status' => $currentStatus])->links() }}
    </div>
    @endif
</div>
@endsection

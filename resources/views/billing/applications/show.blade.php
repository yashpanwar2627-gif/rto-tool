@extends('layouts.app')

@section('title', 'Application Details - Billing Manager')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('billing.applications.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Applications
        </a>
    </div>

    @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
        {{ session('error') }}
    </div>
    @endif

    <!-- Application Progress -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Application Progress</h2>
        </div>
        <div class="p-6">
            @php
                $statuses = ['draft', 'submitted', 'under_review', 'verified', 'completed'];
                $currentIndex = array_search($application->status, $statuses);
                if ($currentIndex === false) $currentIndex = -1;
            @endphp
            <div class="flex items-center justify-between">
                @foreach($statuses as $index => $status)
                <div class="flex flex-col items-center flex-1">
                    <div class="flex items-center w-full">
                        @if($index > 0)
                        <div class="flex-1 h-1 {{ $index <= $currentIndex ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                        @endif
                        <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $index <= $currentIndex ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-500' }}">
                            @if($index < $currentIndex)
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            @else
                            {{ $index + 1 }}
                            @endif
                        </div>
                        @if($index < count($statuses) - 1)
                        <div class="flex-1 h-1 {{ $index < $currentIndex ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                        @endif
                    </div>
                    <span class="text-xs mt-2 text-center {{ $index <= $currentIndex ? 'text-green-600 font-medium' : 'text-gray-500' }}">{{ ucwords(str_replace('_', ' ', $status)) }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Application Info -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Application Details</h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm text-gray-500">Reference Number</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->reference_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Status</dt>
                            <dd>
                                <span class="px-2 py-1 text-xs font-medium rounded-full 
                                    @if($application->status === 'completed') bg-green-100 text-green-800
                                    @elseif($application->status === 'submitted') bg-yellow-100 text-yellow-800
                                    @else bg-blue-100 text-blue-800 @endif">
                                    {{ ucwords(str_replace('_', ' ', $application->status)) }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Customer</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->owner_name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Customer Email</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->email ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Submitted At</dt>
                            <dd class="text-sm text-gray-900">{{ $application->submitted_at?->format('M d, Y H:i') ?? 'Not submitted' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Created At</dt>
                            <dd class="text-sm text-gray-900">{{ $application->created_at->format('M d, Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Vehicle Details -->
            @if($application->vehicleDetail)
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Vehicle Details</h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm text-gray-500">Vehicle Number</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $application->vehicleDetail->vehicle_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Owner Name</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->owner_name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Chassis Number</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->chassis_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Engine Number</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->engine_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">City</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->city ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">State</dt>
                            <dd class="text-sm text-gray-900">{{ $application->vehicleDetail->state ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
            @endif

            <!-- Assignment Info -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Assignment Information</h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm text-gray-500">Document Processor</dt>
                            <dd class="text-sm text-gray-900">{{ $application->assignedProcessor->name ?? 'Not assigned' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Accessories Manager</dt>
                            <dd class="text-sm text-gray-900">{{ $application->assignedAccessoriesManager->name ?? 'Not assigned' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Section Manager</dt>
                            <dd class="text-sm text-gray-900">{{ $application->assignedSectionManager->name ?? 'Not assigned' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Status History -->
            @php
                $filteredHistory = $application->statusHistory->filter(function($history) {
                    return $history->from_status !== $history->to_status;
                });
            @endphp
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Status History</h2>
                </div>
                <div class="p-6">
                    <div class="flow-root">
                        <ul class="-mb-8">
                            @forelse($filteredHistory as $history)
                            <li>
                                <div class="relative pb-8">
                                    @if(!$loop->last)
                                    <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"></span>
                                    @endif
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center ring-8 ring-white">
                                                <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                            <div>
                                                <p class="text-sm text-gray-500">
                                                    @if($history->from_status)
                                                    {{ ucwords(str_replace('_', ' ', $history->from_status)) }} → 
                                                    @endif
                                                    {{ ucwords(str_replace('_', ' ', $history->to_status)) }}
                                                </p>
                                                @if($history->notes)
                                                <p class="text-xs text-gray-400 mt-1">{{ $history->notes }}</p>
                                                @endif
                                            </div>
                                            <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                                <p>{{ $history->created_at->format('M d, Y H:i') }}</p>
                                                @if($history->changedBy)
                                                <p class="text-xs">by {{ $history->changedBy->name }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            @empty
                            <li class="text-sm text-gray-500">No status history available.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar - Payment Actions -->
        <div class="space-y-6">
            <!-- Payment Status Card -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Payment Status</h2>
                </div>
                <div class="p-6">
                    <div class="text-center mb-4">
                        <span class="px-4 py-2 text-lg font-medium rounded-full 
                            @if($application->payment_status === 'paid') bg-green-100 text-green-800
                            @elseif($application->payment_status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($application->payment_status === 'failed') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($application->payment_status ?? 'pending') }}
                        </span>
                    </div>
                    @if($application->payment_amount)
                    <div class="text-center mb-4">
                        <p class="text-sm text-gray-500">Amount</p>
                        <p class="text-2xl font-bold text-gray-900">₹{{ number_format($application->payment_amount, 2) }}</p>
                    </div>
                    @endif
                    @if($application->paid_at)
                    <div class="text-center">
                        <p class="text-sm text-gray-500">Paid At</p>
                        <p class="text-sm text-gray-900">{{ $application->paid_at->format('M d, Y H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Payment Actions -->
            @if($application->payment_status === 'pending')
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Mark as Paid</h2>
                </div>
                <div class="p-6">
                    <form action="{{ route('billing.applications.mark-paid', $application) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Payment Amount (₹)</label>
                            <input type="number" name="payment_amount" step="0.01" min="0" 
                                value="{{ $application->payment_amount }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Notes (Optional)</label>
                            <textarea name="payment_notes" rows="2" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                        </div>
                        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                            Mark as Paid
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Mark as Failed</h2>
                </div>
                <div class="p-6">
                    <form action="{{ route('billing.applications.mark-failed', $application) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Failure Reason</label>
                            <textarea name="failure_reason" rows="2" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required></textarea>
                        </div>
                        <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                            Mark as Failed
                        </button>
                    </form>
                </div>
            </div>
            @endif

            @if($application->payment_status === 'paid')
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Process Refund</h2>
                </div>
                <div class="p-6">
                    <form action="{{ route('billing.applications.refund', $application) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Refund Reason</label>
                            <textarea name="refund_reason" rows="2" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required></textarea>
                        </div>
                        <button type="submit" class="w-full px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700"
                            onclick="return confirm('Are you sure you want to process this refund?')">
                            Process Refund
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Applications - Accessories Manager')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">My Applications</h1>
                <p class="text-gray-600">Applications assigned to you for review</p>
                @if($district)
                <p class="text-sm text-orange-600 mt-1">District: {{ $district->name }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-4">
            <form method="GET" action="{{ route('accessories.applications.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Reference, customer, vehicle..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Statuses</option>
                        @foreach(\App\Models\Application::getStatuses() as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Payment Status</label>
                    <select name="payment_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All</option>
                        <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="refunded" {{ request('payment_status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Section Assignment</label>
                    <select name="section_assignment" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All</option>
                        <option value="assigned" {{ request('section_assignment') === 'assigned' ? 'selected' : '' }}>Assigned to Section</option>
                        <option value="unassigned" {{ request('section_assignment') === 'unassigned' ? 'selected' : '' }}>Not Assigned</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Filter</button>
                    <a href="{{ route('accessories.applications.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Reset</a>
                </div>
            </form>
        </div>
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

    <!-- Applications Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reference</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Section</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Billing</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($applications as $application)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-medium text-gray-900">{{ $application->reference_number ?? 'N/A' }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $application->vehicleDetail->owner_name ?? 'Unknown' }}</div>
                        <div class="text-xs text-gray-500">{{ $application->vehicleDetail->email ?? '' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($application->vehicleDetail)
                        <div class="text-sm text-gray-900">{{ $application->vehicleDetail->vehicle_number ?? 'N/A' }}</div>
                        <div class="text-xs text-gray-500">{{ $application->vehicleDetail->mobile_number ?? '' }}</div>
                        @else
                        <span class="text-sm text-gray-500">N/A</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            @if($application->status === 'completed') bg-green-100 text-green-800
                            @elseif($application->status === 'submitted') bg-yellow-100 text-yellow-800
                            @elseif($application->status === 'rejected') bg-red-100 text-red-800
                            @else bg-blue-100 text-blue-800 @endif">
                            {{ ucwords(str_replace('_', ' ', $application->status ?? 'pending')) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            @if($application->payment_status === 'paid') bg-green-100 text-green-800
                            @elseif($application->payment_status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($application->payment_status === 'failed') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($application->payment_status ?? 'pending') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($application->sectionManagers && $application->sectionManagers->count() > 0)
                        <button type="button" onclick="showSectionModal{{ $application->id }}()" class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800 hover:bg-green-200 cursor-pointer">
                            Assigned ({{ $application->sectionManagers->count() }})
                        </button>
                        <!-- Section Modal -->
                        <div id="sectionModal{{ $application->id }}" class="fixed inset-0 hidden z-50" onclick="hideSectionModal{{ $application->id }}()">
                            <div id="sectionModalContent{{ $application->id }}" class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 absolute" style="top: 50%; left: 50%; transform: translate(-50%, -50%);" onclick="event.stopPropagation()">
                                <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center cursor-move" id="sectionModalHeader{{ $application->id }}">
                                    <h3 class="text-lg font-medium text-gray-900">Assigned Section Managers</h3>
                                    <button onclick="hideSectionModal{{ $application->id }}()" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                                </div>
                                <div class="p-4">
                                    <ul class="space-y-2">
                                        @foreach($application->sectionManagers as $manager)
                                        <li class="flex items-center justify-between p-2 bg-gray-50 rounded">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $manager->name }}</div>
                                                <div class="text-xs text-gray-500">{{ ucwords(str_replace('_', ' ', $manager->role)) }}</div>
                                            </div>
                                            <span class="px-2 py-1 text-xs rounded-full {{ $manager->pivot->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                {{ ucfirst($manager->pivot->status ?? 'pending') }}
                                            </span>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="px-4 py-3 border-t border-gray-200 text-right">
                                    <button onclick="hideSectionModal{{ $application->id }}()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Close</button>
                                </div>
                            </div>
                        </div>
                        <script>
                            function showSectionModal{{ $application->id }}() {
                                const modal = document.getElementById('sectionModal{{ $application->id }}');
                                const content = document.getElementById('sectionModalContent{{ $application->id }}');
                                content.style.top = '50%';
                                content.style.left = '50%';
                                content.style.transform = 'translate(-50%, -50%)';
                                modal.classList.remove('hidden');
                                makeDraggable{{ $application->id }}();
                            }
                            function hideSectionModal{{ $application->id }}() {
                                document.getElementById('sectionModal{{ $application->id }}').classList.add('hidden');
                            }
                            function makeDraggable{{ $application->id }}() {
                                const header = document.getElementById('sectionModalHeader{{ $application->id }}');
                                const content = document.getElementById('sectionModalContent{{ $application->id }}');
                                let isDragging = false, offsetX = 0, offsetY = 0;
                                header.onmousedown = function(e) {
                                    isDragging = true;
                                    content.style.transform = 'none';
                                    offsetX = e.clientX - content.offsetLeft;
                                    offsetY = e.clientY - content.offsetTop;
                                };
                                document.onmousemove = function(e) {
                                    if (isDragging) {
                                        content.style.left = (e.clientX - offsetX) + 'px';
                                        content.style.top = (e.clientY - offsetY) + 'px';
                                    }
                                };
                                document.onmouseup = function() { isDragging = false; };
                            }
                        </script>
                        @else
                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-orange-100 text-orange-800">Not Assigned</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($application->assignedBillingManager)
                        <div class="text-sm text-gray-900">{{ $application->assignedBillingManager->name }}</div>
                        @else
                        <span class="text-sm text-orange-500">Not Assigned</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('accessories.applications.show', $application) }}" class="text-blue-600 hover:text-blue-900">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-4 text-center text-gray-500">No applications assigned to you yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $applications->links() }}
    </div>
</div>
@endsection

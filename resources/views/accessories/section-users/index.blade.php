@extends('layouts.app')

@section('title', 'Section Users - Accessories Manager')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Section Users</h1>
                @if($district)
                <p class="text-sm text-orange-600 mt-1">District: {{ $district->name }}</p>
                @endif
            </div>
            <a href="{{ route('accessories.section-users.create') }}" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700">
                + Add Section User
            </a>
        </div>
    </div>

    <!-- Role Stats -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        @php
            $roleLabels = [
                'section_fitness' => 'Fitness',
                'section_gps' => 'GPS',
                'section_speed_cam' => 'Speed Cam',
                'section_reflective_tape' => 'Reflective Tape',
                'section_fire_cylinder' => 'Fire Cylinder',
                'section_first_aid' => 'First Aid',
            ];
        @endphp
        @foreach($roleLabels as $role => $label)
        <a href="{{ route('accessories.section-users.index', ['role' => $role]) }}" class="bg-white rounded-lg shadow p-4 text-center hover:shadow-lg transition {{ request('role') === $role ? 'ring-2 ring-orange-500' : '' }}">
            <p class="text-2xl font-bold text-gray-900">{{ $roleStats[$role] ?? 0 }}</p>
            <p class="text-xs text-gray-600">{{ $label }}</p>
        </a>
        @endforeach
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-4">
            <form method="GET" action="{{ route('accessories.section-users.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, phone..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Section Role</label>
                    <select name="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
                        <option value="">All Sections</option>
                        @foreach($roleLabels as $role => $label)
                        <option value="{{ $role }}" {{ request('role') === $role ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700">Filter</button>
                    <a href="{{ route('accessories.section-users.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Section</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($sectionUsers as $sectionUser)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-medium text-gray-900">{{ $sectionUser->name }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-600">{{ $sectionUser->email }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-600">{{ $sectionUser->phone ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <x-role-badge :role="$sectionUser->role" size="sm" />
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            @if($sectionUser->status === 'active') bg-green-100 text-green-800
                            @elseif($sectionUser->status === 'inactive') bg-gray-100 text-gray-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($sectionUser->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('accessories.section-users.show', $sectionUser) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                        <a href="{{ route('accessories.section-users.edit', $sectionUser) }}" class="text-orange-600 hover:text-orange-900">Edit</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No section users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $sectionUsers->links() }}
    </div>
</div>
@endsection

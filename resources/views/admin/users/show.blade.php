@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Users
        </a>
        <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
            Edit User
        </a>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0 h-16 w-16 bg-gray-200 rounded-full flex items-center justify-center">
                    <span class="text-2xl text-gray-600 font-medium">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                </div>
                <div class="ml-4">
                    <h1 class="text-xl font-bold text-gray-900">{{ $user->name }}</h1>
                    <p class="text-gray-500">{{ $user->email }}</p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Role</h3>
                    <p class="mt-1">
                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-blue-100 text-blue-800">
                            {{ ucwords(str_replace('_', ' ', $user->role)) }}
                        </span>
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Status</h3>
                    <p class="mt-1">
                        <span class="px-3 py-1 text-sm font-medium rounded-full 
                            @if($user->status === 'active') bg-green-100 text-green-800
                            @elseif($user->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($user->status === 'suspended') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($user->status) }}
                        </span>
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Phone</h3>
                    <p class="mt-1 text-gray-900">{{ $user->phone ?? 'Not provided' }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Email Verified</h3>
                    <p class="mt-1 text-gray-900">
                        @if($user->email_verified_at)
                        <span class="text-green-600">Yes - {{ $user->email_verified_at->format('M d, Y H:i') }}</span>
                        @else
                        <span class="text-red-600">No</span>
                        @endif
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Last Login</h3>
                    <p class="mt-1 text-gray-900">{{ $user->last_login_at ? $user->last_login_at->format('M d, Y H:i') : 'Never' }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Last Login IP</h3>
                    <p class="mt-1 text-gray-900">{{ $user->last_login_ip ?? 'N/A' }}</p>
                </div>

                @if($user->role === 'partner' && $user->state)
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Assigned State</h3>
                    <p class="mt-1">
                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-purple-100 text-purple-800">
                            {{ $user->state->name }}
                        </span>
                    </p>
                </div>
                @endif

                @if($user->role === 'admin' && $user->district)
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Assigned District</h3>
                    <p class="mt-1">
                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-indigo-100 text-indigo-800">
                            {{ $user->district->name }} ({{ $user->district->state->name }})
                        </span>
                    </p>
                </div>
                @endif

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Joined</h3>
                    <p class="mt-1 text-gray-900">{{ $user->created_at->format('M d, Y H:i') }}</p>
                </div>

                @if($user->partner)
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Partner</h3>
                    <p class="mt-1 text-gray-900">{{ $user->partner->name }}</p>
                </div>
                @endif
            </div>

            @if($user->address)
            <div class="mt-6">
                <h3 class="text-sm font-medium text-gray-500">Address</h3>
                <p class="mt-1 text-gray-900">{{ $user->address }}</p>
            </div>
            @endif
        </div>
    </div>

    @if($user->teamMembers->count() > 0)
    <div class="mt-6 bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Team Members ({{ $user->teamMembers->count() }})</h2>
        </div>
        <div class="divide-y divide-gray-200">
            @foreach($user->teamMembers as $member)
            <div class="px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $member->name }}</p>
                    <p class="text-sm text-gray-500">{{ $member->email }}</p>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                    {{ ucwords(str_replace('_', ' ', $member->role)) }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($user->applications->count() > 0)
    <div class="mt-6 bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Applications ({{ $user->applications->count() }})</h2>
        </div>
        <div class="divide-y divide-gray-200">
            @foreach($user->applications->take(5) as $application)
            <div class="px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $application->application_number ?? 'N/A' }}</p>
                    <p class="text-sm text-gray-500">{{ $application->created_at->format('M d, Y') }}</p>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                    {{ ucfirst($application->status ?? 'pending') }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

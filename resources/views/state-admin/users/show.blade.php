@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('state-admin.users.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Users
        </a>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-900">{{ $user->name }}</h1>
                <p class="text-sm text-gray-600">{{ $user->email }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <x-role-badge :role="$user->role" size="md" />
                <a href="{{ route('state-admin.users.edit', $user) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Edit</a>
            </div>
        </div>

        <div class="p-6">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            @if($user->status === 'active') bg-green-100 text-green-800
                            @elseif($user->status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($user->status) }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Phone</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $user->phone ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">State</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $user->state->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">District</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $user->district->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Joined</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $user->created_at->format('M d, Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Last Login</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $user->last_login_at?->format('M d, Y H:i') ?? 'Never' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Email Verified</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $user->email_verified_at ? 'Yes' : 'No' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Address</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $user->address ?? '-' }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection

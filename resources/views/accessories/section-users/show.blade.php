@extends('layouts.app')

@section('title', 'Section User Details - Accessories Manager')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <a href="{{ route('accessories.section-users.index') }}" class="text-sm text-orange-600 hover:text-orange-800 mb-2 inline-block">← Back to Section Users</a>
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">{{ $sectionUser->name }}</h1>
            <a href="{{ route('accessories.section-users.edit', $sectionUser) }}" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700">Edit</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-medium text-gray-900">User Details</h2>
            <x-role-badge :role="$sectionUser->role" size="md" />
        </div>
        <div class="p-6">
            <dl class="grid grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="text-sm text-gray-900 mt-1">{{ $sectionUser->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="text-sm text-gray-900 mt-1">{{ $sectionUser->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                    <dd class="text-sm text-gray-900 mt-1">{{ $sectionUser->phone ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            @if($sectionUser->status === 'active') bg-green-100 text-green-800
                            @elseif($sectionUser->status === 'inactive') bg-gray-100 text-gray-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($sectionUser->status) }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">District</dt>
                    <dd class="text-sm text-gray-900 mt-1">{{ $sectionUser->district->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">State</dt>
                    <dd class="text-sm text-gray-900 mt-1">{{ $sectionUser->state->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Created At</dt>
                    <dd class="text-sm text-gray-900 mt-1">{{ $sectionUser->created_at->format('d M Y, h:i A') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Last Login</dt>
                    <dd class="text-sm text-gray-900 mt-1">{{ $sectionUser->last_login_at ? $sectionUser->last_login_at->format('d M Y, h:i A') : 'Never' }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection

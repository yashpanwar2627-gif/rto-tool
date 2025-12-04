@extends('layouts.app')

@section('title', 'Edit Section User - Accessories Manager')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <a href="{{ route('accessories.section-users.index') }}" class="text-sm text-orange-600 hover:text-orange-800 mb-2 inline-block">← Back to Section Users</a>
        <h1 class="text-2xl font-bold text-gray-900">Edit Section User</h1>
        @if($district)
        <p class="text-sm text-orange-600 mt-1">District: {{ $district->name }}</p>
        @endif
    </div>

    @if($errors->any())
    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-lg shadow">
        <form action="{{ route('accessories.section-users.update', $sectionUser) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $sectionUser->name) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                <input type="email" name="email" id="email" value="{{ old('email', $sectionUser->email) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone *</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $sectionUser->phone) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Section Role *</label>
                <select name="role" id="role" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
                    @php
                        $roleLabels = [
                            'section_fitness' => 'Fitness Section',
                            'section_gps' => 'GPS Section',
                            'section_speed_cam' => 'Speed Cam Section',
                            'section_reflective_tape' => 'Reflective Tape Section',
                            'section_fire_cylinder' => 'Fire Cylinder Section',
                            'section_first_aid' => 'First Aid Kit Section',
                        ];
                    @endphp
                    @foreach($sectionRoles as $role)
                    <option value="{{ $role }}" {{ old('role', $sectionUser->role) === $role ? 'selected' : '' }}>{{ $roleLabels[$role] ?? ucwords(str_replace('_', ' ', $role)) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                <select name="status" id="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
                    <option value="active" {{ old('status', $sectionUser->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $sectionUser->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="suspended" {{ old('status', $sectionUser->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>

            <div class="border-t pt-4">
                <p class="text-sm text-gray-500 mb-3">Leave password fields empty to keep current password</p>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                        <input type="password" name="password" id="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-center pt-4 border-t">
                <form action="{{ route('accessories.section-users.destroy', $sectionUser) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200">Delete User</button>
                </form>
                <div class="flex gap-3">
                    <a href="{{ route('accessories.section-users.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Cancel</a>
                    <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700">Update User</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

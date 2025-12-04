@extends('layouts.app')

@section('title', 'Add User')

@section('content')
<div class="max-w-2xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('district-admin.users.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Users
        </a>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h1 class="text-xl font-bold text-gray-900">Add New User</h1>
            <p class="text-sm text-gray-600">District: {{ $district->name ?? 'N/A' }}</p>
        </div>

        <form method="POST" action="{{ route('district-admin.users.store') }}" class="p-6 space-y-6">
            @csrf

            <div class="form-group">
                <label for="name" class="label">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="input @error('name') input-error @enderror" required>
                @error('name')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="email" class="label">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="input @error('email') input-error @enderror" required>
                @error('email')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label for="password" class="label">Password</label>
                    <input type="password" id="password" name="password" class="input @error('password') input-error @enderror" required>
                    @error('password')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div class="form-group">
                    <label for="password_confirmation" class="label">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="input" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label for="role" class="label">Role</label>
                    <select id="role" name="role" class="input @error('role') input-error @enderror" required>
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                        <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $role)) }}</option>
                        @endforeach
                    </select>
                    @error('role')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div class="form-group">
                    <label for="status" class="label">Status</label>
                    <select id="status" name="status" class="input @error('status') input-error @enderror" required>
                        @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ old('status', 'active') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    @error('status')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="form-group">
                <label for="phone" class="label">Phone Number</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="input @error('phone') input-error @enderror">
                @error('phone')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end space-x-4 pt-4 border-t border-gray-200">
                <a href="{{ route('district-admin.users.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Create User</button>
            </div>
        </form>
    </div>
</div>
@endsection

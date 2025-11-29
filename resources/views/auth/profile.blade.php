@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="max-w-2xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">Profile Settings</h1>

    @if (session('success'))
        <div class="alert alert-success mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Profile Information -->
    <div class="card mb-6">
        <div class="card-header">
            <h2 class="text-lg font-medium text-gray-900">Profile Information</h2>
            <p class="text-sm text-gray-600">Update your account's profile information.</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name" class="label">Full name</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name', $user->name) }}" 
                        class="input @error('name') input-error @enderror" 
                        required
                    >
                    @error('name')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="label">Email address</label>
                    <input 
                        type="email" 
                        id="email" 
                        value="{{ $user->email }}" 
                        class="input bg-gray-50" 
                        disabled
                    >
                    <p class="text-xs text-gray-500 mt-1">Email cannot be changed.</p>
                </div>

                <div class="form-group">
                    <label for="phone" class="label">Phone number</label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        value="{{ old('phone', $user->phone) }}" 
                        class="input @error('phone') input-error @enderror" 
                        placeholder="9876543210"
                    >
                    @error('phone')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address" class="label">Address</label>
                    <textarea 
                        id="address" 
                        name="address" 
                        rows="6"
                        style="min-height: 120px; height: auto; overflow: visible;"
                        class="input @error('address') input-error @enderror w-full" 
                        placeholder="Your address"
                    >{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn btn-primary">
                        Save changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Change Password -->
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-medium text-gray-900">Change Password</h2>
            <p class="text-sm text-gray-600">Ensure your account is using a secure password.</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="current_password" class="label">Current password</label>
                    <input 
                        type="password" 
                        id="current_password" 
                        name="current_password" 
                        class="input @error('current_password') input-error @enderror" 
                        required
                    >
                    @error('current_password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="label">New password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="input @error('password') input-error @enderror" 
                        required
                    >
                    <p class="text-xs text-gray-500 mt-1">
                        Min 8 characters with uppercase, lowercase, and numbers
                    </p>
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="label">Confirm new password</label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        class="input" 
                        required
                    >
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn btn-primary">
                        Update password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

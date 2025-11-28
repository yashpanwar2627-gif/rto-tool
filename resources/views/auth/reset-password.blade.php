@extends('layouts.auth')

@section('title', 'Reset Password')
@section('heading', 'Set your new password')

@section('content')
<form method="POST" action="{{ route('password.update') }}" class="space-y-6">
    @csrf

    <input type="hidden" name="token" value="{{ $token }}">

    <div class="form-group">
        <label for="email" class="label">Email address</label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            value="{{ old('email') }}" 
            class="input @error('email') input-error @enderror" 
            placeholder="you@example.com"
            required 
            autofocus
        >
        @error('email')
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
            placeholder="••••••••"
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
            placeholder="••••••••"
            required
        >
    </div>

    <button type="submit" class="btn btn-primary w-full">
        Reset password
    </button>
</form>
@endsection

@section('footer')
    Remember your password? 
    <a href="{{ route('login') }}" class="font-medium text-gray-900 hover:underline">Sign in</a>
@endsection

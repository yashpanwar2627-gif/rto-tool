@extends('layouts.auth')

@section('title', 'Register')
@section('heading', 'Create your account')

@section('content')
<form method="POST" action="{{ route('register') }}" class="space-y-6">
    @csrf

    <div class="form-group">
        <label for="name" class="label">Full name <span class="text-red-500">*</span></label>
        <input 
            type="text" 
            id="name" 
            name="name" 
            value="{{ old('name') }}" 
            class="input @error('name') input-error @enderror" 
            placeholder="John Doe"
            required 
            autofocus
        >
        @error('name')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="email" class="label">Email address <span class="text-red-500">*</span></label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            value="{{ old('email') }}" 
            class="input @error('email') input-error @enderror" 
            placeholder="you@example.com"
            required
        >
        @error('email')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="phone" class="label">Phone number <span class="text-red-500">*</span></label>
        <input 
            type="tel" 
            id="phone" 
            name="phone" 
            value="{{ old('phone') }}" 
            class="input @error('phone') input-error @enderror" 
            placeholder="9876543210"
            required
        >
        @error('phone')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="password" class="label">Password <span class="text-red-500">*</span></label>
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
        <label for="password_confirmation" class="label">Confirm password <span class="text-red-500">*</span></label>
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
        Create account
    </button>
</form>
@endsection

@section('footer')
    Already have an account? 
    <a href="{{ route('login') }}" class="font-medium text-gray-900 hover:underline">Sign in</a>
@endsection

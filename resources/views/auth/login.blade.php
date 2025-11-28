@extends('layouts.auth')

@section('title', 'Login')
@section('heading', 'Sign in to your account')

@section('content')
<form method="POST" action="{{ route('login') }}" class="space-y-6">
    @csrf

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
        <label for="password" class="label">Password</label>
        <input 
            type="password" 
            id="password" 
            name="password" 
            class="input @error('password') input-error @enderror" 
            placeholder="••••••••"
            required
        >
        @error('password')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center justify-between">
        <div class="flex items-center">
            <input 
                type="checkbox" 
                id="remember" 
                name="remember" 
                class="checkbox"
                {{ old('remember') ? 'checked' : '' }}
            >
            <label for="remember" class="ml-2 text-sm text-gray-600">Remember me</label>
        </div>

        <a href="{{ route('password.request') }}" class="text-sm text-gray-600 hover:text-gray-900">
            Forgot password?
        </a>
    </div>

    <button type="submit" class="btn btn-primary w-full">
        Sign in
    </button>

    @if(session('resend_verification'))
        <div class="text-center">
            <form method="POST" action="{{ route('verification.resend') }}" class="inline">
                @csrf
                <input type="hidden" name="email" value="{{ old('email') }}">
                <button type="submit" class="text-sm text-blue-600 hover:text-blue-800">
                    Resend verification email
                </button>
            </form>
        </div>
    @endif
</form>
@endsection

@section('footer')
    Don't have an account? 
    <a href="{{ route('register') }}" class="font-medium text-gray-900 hover:underline">Sign up</a>
@endsection

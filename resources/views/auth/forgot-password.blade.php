@extends('layouts.auth')

@section('title', 'Forgot Password')
@section('heading', 'Reset your password')

@section('content')
<p class="text-sm text-gray-600 mb-6">
    Enter your email address and we'll send you a link to reset your password.
</p>

<form method="POST" action="{{ route('password.email') }}" class="space-y-6">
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

    <button type="submit" class="btn btn-primary w-full">
        Send reset link
    </button>
</form>
@endsection

@section('footer')
    Remember your password? 
    <a href="{{ route('login') }}" class="font-medium text-gray-900 hover:underline">Sign in</a>
@endsection

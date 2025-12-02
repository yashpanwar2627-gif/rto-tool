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
        <div class="relative">
            <input 
                type="password" 
                id="password" 
                name="password" 
                class="input @error('password') input-error @enderror pr-10" 
                placeholder="••••••••"
                required
            >
            <button type="button" onclick="togglePassword('password', 'eyeIcon')" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700">
                <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
            </button>
        </div>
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

@push('scripts')
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
            `;
        } else {
            input.type = 'password';
            icon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            `;
        }
    }
</script>
@endpush

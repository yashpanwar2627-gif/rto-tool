@extends('layouts.app')

@section('title', 'Customer Dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Welcome, {{ auth()->user()->name }}</h1>
        <p class="text-gray-600">Your customer dashboard</p>
    </div>

    <!-- Profile Card -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <div class="flex items-center">
            <div class="flex-shrink-0 h-16 w-16 bg-blue-100 rounded-full flex items-center justify-center">
                <span class="text-2xl font-bold text-blue-600">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
            </div>
            <div class="ml-6">
                <h2 class="text-xl font-semibold text-gray-900">{{ auth()->user()->name }}</h2>
                <p class="text-gray-600">{{ auth()->user()->email }}</p>
                @if(auth()->user()->phone)
                <p class="text-gray-500 text-sm">{{ auth()->user()->phone }}</p>
                @endif
            </div>
            <div class="ml-auto">
                <a href="{{ route('profile') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    Edit Profile →
                </a>
            </div>
        </div>
    </div>

    <!-- Info Card -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
        <div class="flex items-start">
            <svg class="w-6 h-6 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div class="ml-4">
                <h3 class="text-lg font-medium text-blue-900">Welcome to RTO Tool</h3>
                <p class="text-blue-700 mt-1">
                    Your profile is complete. If you need to update your information, please visit your profile page.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

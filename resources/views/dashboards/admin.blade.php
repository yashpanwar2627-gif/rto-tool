@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Super Admin Dashboard</h1>
        <p class="text-gray-600">Welcome back, {{ $user->name }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="card">
            <div class="card-body">
                <p class="text-sm text-gray-600">Total Users</p>
                <p class="text-2xl font-bold text-gray-900">-</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <p class="text-sm text-gray-600">Partners</p>
                <p class="text-2xl font-bold text-gray-900">-</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <p class="text-sm text-gray-600">Applications</p>
                <p class="text-2xl font-bold text-gray-900">-</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <p class="text-sm text-gray-600">Revenue</p>
                <p class="text-2xl font-bold text-gray-900">-</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-medium text-gray-900">Quick Actions</h2>
        </div>
        <div class="card-body">
            <p class="text-gray-600">Dashboard content will be added in future phases.</p>
        </div>
    </div>
</div>
@endsection

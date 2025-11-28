@extends('layouts.app')

@section('title', 'Document Processor Dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Document Processor Dashboard</h1>
        <p class="text-gray-600">Welcome back, {{ $user->name }}</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-medium text-gray-900">Pending Applications</h2>
        </div>
        <div class="card-body">
            <p class="text-gray-600">Dashboard content will be added in future phases.</p>
        </div>
    </div>
</div>
@endsection

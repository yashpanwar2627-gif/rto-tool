@extends('layouts.app')

@section('title', 'New Application')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('customer.applications.index') }}" class="text-blue-600 hover:text-blue-800 text-sm mb-2 inline-block">
                ← Back to Applications
            </a>
            <h1 class="text-2xl font-bold text-gray-900">New Vehicle Registration Application</h1>
            <p class="text-gray-600">Fill in the details below to start your application. Documents can be uploaded after creating the application.</p>
        </div>

        <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded mb-6">
            <strong>Note:</strong> First complete the basic information, then you'll be able to upload documents after saving.
        </div>

        <form action="{{ route('customer.applications.store') }}" method="POST" id="applicationForm">
            @csrf
            @include('customer.applications._form', ['application' => null])
        </form>
    </div>
</div>
@endsection

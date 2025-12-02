@extends('layouts.app')

@section('title', 'Edit Application')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('processor.applications.index') }}" class="text-blue-600 hover:text-blue-800 text-sm mb-2 inline-block">
                ← Back to Applications
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Edit Application</h1>
            <p class="text-gray-600">Reference: {{ $application->reference_number }}</p>
        </div>

        <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded mb-6">
            <strong>Note:</strong> Update your application details and upload any missing documents.
        </div>

        @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <strong>Please fix the following errors:</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('processor.applications.update', $application) }}" method="POST" id="applicationForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('processor.applications._form', ['application' => $application])
        </form>
    </div>
</div>
@endsection

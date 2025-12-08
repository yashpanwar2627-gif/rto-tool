@extends('layouts.app')

@section('title', 'Site Settings')

@section('content')
<div class="max-w-2xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">Site Settings</h1>

    <!-- Upload Logo -->
    <div class="card mb-6">
        <div class="card-header">
            <h2 class="text-lg font-medium text-gray-900">Upload Logo</h2>
            <p class="text-sm text-gray-600">Upload your site logo (PNG, JPG, SVG - Max 2MB)</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('site-settings.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                <!-- Current Logo Preview -->
                <div class="mb-4">
                    <label class="label mb-2">Current Logo</label>
                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 inline-block">
                        @if(file_exists(public_path('images/logo.png')))
                            <img src="{{ asset('images/logo.png') }}?v={{ time() }}" alt="Current Logo" class="h-12 w-auto">
                        @else
                            <span class="text-gray-400 text-sm">No logo uploaded</span>
                        @endif
                    </div>
                </div>

                <div class="form-group">
                    <label for="logo" class="label">Select New Logo</label>
                    <input 
                        type="file" 
                        id="logo" 
                        name="logo" 
                        accept="image/png,image/jpeg,image/jpg,image/svg+xml"
                        class="input @error('logo') input-error @enderror"
                    >
                    @error('logo')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn btn-primary">Upload Logo</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Upload Favicon -->
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-medium text-gray-900">Upload Favicon</h2>
            <p class="text-sm text-gray-600">Upload your site favicon (PNG, ICO - Max 1MB)</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('site-settings.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                <!-- Current Favicon Preview -->
                <div class="mb-4">
                    <label class="label mb-2">Current Favicon</label>
                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 inline-block">
                        @if(file_exists(public_path('favicon.ico')))
                            <img src="{{ asset('favicon.ico') }}?v={{ time() }}" alt="Current Favicon" class="h-8 w-8">
                        @else
                            <span class="text-gray-400 text-sm">No favicon uploaded</span>
                        @endif
                    </div>
                </div>

                <div class="form-group">
                    <label for="favicon" class="label">Select New Favicon</label>
                    <input 
                        type="file" 
                        id="favicon" 
                        name="favicon" 
                        accept="image/png,image/x-icon,.ico"
                        class="input @error('favicon') input-error @enderror"
                    >
                    @error('favicon')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn btn-primary">Upload Favicon</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

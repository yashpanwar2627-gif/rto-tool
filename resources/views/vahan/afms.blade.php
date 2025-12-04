@extends('layouts.app')

@section('title', 'Vahan AFMS')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="px-6 py-8 text-center">
            <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-blue-100 flex items-center justify-center">
                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
            </div>
            
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Vahan AFMS Portal</h1>
            <p class="text-gray-600 mb-6">Access the official Vahan Automated Fitness Management System portal from the Ministry of Road Transport & Highways.</p>
            
            <a href="https://vahan.parivahan.gov.in/AFMS/#/default" 
               target="_blank" 
               rel="noopener noreferrer"
               class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition shadow-md">
                <span>Open Vahan AFMS Portal</span>
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
            </a>
            
            <p class="text-sm text-gray-500 mt-4">Opens in a new tab</p>
        </div>
        
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            <h3 class="text-sm font-medium text-gray-700 mb-2">Quick Links:</h3>
            <div class="flex flex-wrap gap-3">
                <a href="https://vahan.parivahan.gov.in/AFMS/#/default" target="_blank" rel="noopener noreferrer" 
                   class="text-sm text-blue-600 hover:text-blue-800 hover:underline">AFMS Home</a>
                <a href="https://parivahan.gov.in/" target="_blank" rel="noopener noreferrer" 
                   class="text-sm text-blue-600 hover:text-blue-800 hover:underline">Parivahan Portal</a>
                <a href="https://vahan.parivahan.gov.in/vahan4dashboard/" target="_blank" rel="noopener noreferrer" 
                   class="text-sm text-blue-600 hover:text-blue-800 hover:underline">Vahan Dashboard</a>
            </div>
        </div>
    </div>
</div>
@endsection

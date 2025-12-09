<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'RTO Tool') }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Custom scrollbar for dropdowns */
        .overflow-y-scroll::-webkit-scrollbar {
            width: 8px;
        }
        .overflow-y-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        .overflow-y-scroll::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }
        .overflow-y-scroll::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-50 antialiased">
    @auth
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('dashboard') }}" class="flex items-center">
                            <img src="{{ asset('images/logo.png') }}" alt="RTO Universe" class="h-10 w-auto">
                        </a>
                        <span class="text-lg font-semibold text-gray-900">Welcome, {{ auth()->user()->name }}</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        <x-role-badge size="sm" />
                        <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900">Dashboard</a>
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isPartner())
                        <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Users</a>
                        <a href="{{ route('admin.applications.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Applications</a>
                        <a href="{{ route('vahan.afms') }}" class="text-sm text-gray-600 hover:text-gray-900">Vahan AFMS</a>
                        @endif
                        @if(auth()->user()->isAdminState())
                        <a href="{{ route('state-admin.users.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Users</a>
                        <a href="{{ route('state-admin.applications.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Applications</a>
                        <a href="{{ route('vahan.afms') }}" class="text-sm text-gray-600 hover:text-gray-900">Vahan AFMS</a>
                        @endif
                        @if(auth()->user()->isAdminDistrict())
                        <a href="{{ route('district-admin.users.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Users</a>
                        <a href="{{ route('district-admin.applications.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Applications</a>
                        <a href="{{ route('vahan.afms') }}" class="text-sm text-gray-600 hover:text-gray-900">Vahan AFMS</a>
                        @endif
                        @if(auth()->user()->role === 'accessories_manager')
                        <a href="{{ route('accessories.section-users.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Section Users</a>
                        <a href="{{ route('accessories.applications.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Applications</a>
                        @endif
                        @if(auth()->user()->isAccessorySection())
                        <a href="{{ route('section.applications.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Applications</a>
                        @endif
                        @if(auth()->user()->role === 'document_processor')
                        <a href="{{ route('processor.applications.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Applications</a>
                        @endif
                        @if(auth()->user()->role === 'billing_manager')
                        <a href="{{ route('billing.applications.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Applications</a>
                        @endif
                        @if(auth()->user()->isSuperAdmin())
                        <div class="relative" id="settingsDropdown">
                            <button onclick="toggleSettingsDropdown()" class="flex items-center text-sm text-gray-600 hover:text-gray-900">
                                Settings
                                <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div id="settingsMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200">
                                <a href="{{ route('site-settings') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Site Settings</a>
                                <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                            </div>
                        </div>
                        @else
                        <a href="{{ route('profile') }}" class="text-sm text-gray-600 hover:text-gray-900">Profile</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-gray-600 hover:text-gray-900">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    @endauth

    <main class="pt-6">
        @yield('content')
    </main>

    <!-- Toast Notification Container -->
    <div id="toastContainer" class="fixed top-4 right-4 z-[9999] space-y-2"></div>

    @stack('scripts')
    
    <script>
        // Toast Notification System
        function showToast(message, type = 'success', duration = 4000) {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            
            const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
            const icon = type === 'success' 
                ? '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>'
                : type === 'error'
                ? '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>'
                : '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
            
            toast.className = `${bgColor} text-white px-4 py-3 rounded-lg shadow-lg flex items-center space-x-3 transform translate-x-full transition-transform duration-300 min-w-[300px] max-w-md`;
            toast.innerHTML = `
                <span class="flex-shrink-0">${icon}</span>
                <span class="flex-1 text-sm font-medium">${message}</span>
                <button onclick="this.parentElement.remove()" class="flex-shrink-0 hover:opacity-75">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            `;
            
            container.appendChild(toast);
            
            // Animate in
            setTimeout(() => toast.classList.remove('translate-x-full'), 10);
            
            // Auto remove
            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => toast.remove(), 300);
            }, duration);
        }

        // Settings Dropdown Toggle
        function toggleSettingsDropdown() {
            const menu = document.getElementById('settingsMenu');
            menu.classList.toggle('hidden');
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('settingsDropdown');
            const menu = document.getElementById('settingsMenu');
            if (dropdown && menu && !dropdown.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });

        // Show toast from session flash messages
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                showToast("{{ session('success') }}", 'success');
            @endif
            @if(session('error'))
                showToast("{{ session('error') }}", 'error');
            @endif
            @if(session('info'))
                showToast("{{ session('info') }}", 'info');
            @endif
        });
    </script>
</body>
</html>

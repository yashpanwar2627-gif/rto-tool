@props(['role' => null, 'size' => 'md'])

@php
    $role = $role ?? auth()->user()->role;
    
    $colors = [
        'super_admin' => [
            'bg' => 'bg-red-100',
            'text' => 'text-red-800',
            'border' => 'border-red-200',
            'dot' => 'bg-red-500',
        ],
        'partner' => [
            'bg' => 'bg-purple-100',
            'text' => 'text-purple-800',
            'border' => 'border-purple-200',
            'dot' => 'bg-purple-500',
        ],
        'admin_state' => [
            'bg' => 'bg-blue-100',
            'text' => 'text-blue-800',
            'border' => 'border-blue-200',
            'dot' => 'bg-blue-500',
        ],
        'admin_district' => [
            'bg' => 'bg-indigo-100',
            'text' => 'text-indigo-800',
            'border' => 'border-indigo-200',
            'dot' => 'bg-indigo-500',
        ],
        'document_processor' => [
            'bg' => 'bg-green-100',
            'text' => 'text-green-800',
            'border' => 'border-green-200',
            'dot' => 'bg-green-500',
        ],
        'billing_manager' => [
            'bg' => 'bg-yellow-100',
            'text' => 'text-yellow-800',
            'border' => 'border-yellow-200',
            'dot' => 'bg-yellow-500',
        ],
        'accessories_manager' => [
            'bg' => 'bg-orange-100',
            'text' => 'text-orange-800',
            'border' => 'border-orange-200',
            'dot' => 'bg-orange-500',
        ],
        'customer' => [
            'bg' => 'bg-gray-100',
            'text' => 'text-gray-800',
            'border' => 'border-gray-200',
            'dot' => 'bg-gray-500',
        ],
    ];

    $roleLabels = [
        'super_admin' => 'Super Admin',
        'partner' => 'Partner',
        'admin_state' => 'State Admin',
        'admin_district' => 'District Admin',
        'document_processor' => 'Document Processor',
        'billing_manager' => 'Billing Manager',
        'accessories_manager' => 'Accessories Manager',
        'customer' => 'Customer',
    ];

    $color = $colors[$role] ?? $colors['customer'];
    $label = $roleLabels[$role] ?? ucwords(str_replace('_', ' ', $role));

    $sizeClasses = [
        'sm' => 'px-2 py-0.5 text-xs',
        'md' => 'px-2.5 py-1 text-sm',
        'lg' => 'px-3 py-1.5 text-base',
    ];
    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['md'];
@endphp

<span {{ $attributes->merge(['class' => "{$color['bg']} {$color['text']} {$color['border']} border {$sizeClass} font-medium rounded-full inline-flex items-center gap-1.5"]) }}>
    <span class="w-1.5 h-1.5 {{ $color['dot'] }} rounded-full"></span>
    {{ $slot->isEmpty() ? $label : $slot }}
</span>

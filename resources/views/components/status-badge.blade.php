@props(['status', 'class' => ''])

@php
    $statusClasses = [
        'published' => 'bg-success',
        'draft' => 'bg-warning',
        'archived' => 'bg-secondary'
    ];
    
    $statusText = [
        'published' => 'Published',
        'draft' => 'Draft',
        'archived' => 'Archived'
    ];
    
    $badgeClass = $statusClasses[$status] ?? 'bg-secondary';
    $badgeText = $statusText[$status] ?? 'Unknown';
@endphp

<span class="badge {{ $badgeClass }} {{ $class }}">{{ $badgeText }}</span>

@props(['status' => 'draft'])

@php
    $normalized = is_bool($status)
        ? ($status ? 'active' : 'inactive')
        : strtolower(trim($status));

    $styles = match ($normalized) {
        'published', 'live'      => 'bg-emerald-100 text-emerald-800',
        'active'                 => 'bg-emerald-100 text-emerald-800',
        'scheduled'              => 'bg-blue-100 text-blue-800',
        'draft'                  => 'bg-gray-100 text-gray-600',
        'archived'               => 'bg-red-100 text-red-800',
        'inactive'               => 'bg-gray-100 text-gray-500',
        default                  => 'bg-gray-100 text-gray-600',
    };

    $label = match ($normalized) {
        'published' => 'Published',
        'live'      => 'Live',
        'active'    => 'Active',
        'scheduled' => 'Scheduled',
        'draft'     => 'Draft',
        'archived'  => 'Archived',
        'inactive'  => 'Inactive',
        default     => ucfirst($normalized),
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium tracking-wide {$styles}"]) }}>
    {{ $label }}
</span>

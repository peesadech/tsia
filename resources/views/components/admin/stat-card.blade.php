@props(['value' => 0, 'label' => '', 'color' => 'primary', 'icon' => null])

@php
    $colorMap = [
        'primary' => 'bg-[#0d631b]/10 text-[#0d631b]',
        'blue'    => 'bg-blue-100 text-blue-600',
        'amber'   => 'bg-amber-100 text-amber-600',
        'red'     => 'bg-red-100 text-red-600',
        'gray'    => 'bg-gray-100 text-gray-600',
    ];
    $iconColor = $colorMap[$color] ?? $colorMap['primary'];
@endphp

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl shadow-sm shadow-black/5 p-5 flex items-center gap-4 border border-gray-100/60']) }}>
    {{-- Icon area --}}
    <div class="flex-shrink-0 w-12 h-12 rounded-lg {{ $iconColor }} flex items-center justify-center">
        @if($icon)
            <i class="{{ $icon }} text-lg"></i>
        @else
            {{ $slot }}
        @endif
    </div>

    {{-- Content --}}
    <div class="min-w-0">
        <p class="text-2xl font-bold text-gray-900 leading-tight">{{ $value }}</p>
        <p class="text-sm text-gray-500 mt-0.5">{{ $label }}</p>
    </div>

    {{-- Optional trend slot --}}
    @if(isset($trend))
        <div class="ml-auto flex-shrink-0">
            {{ $trend }}
        </div>
    @endif
</div>

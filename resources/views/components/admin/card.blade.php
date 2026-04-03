@props(['title' => null, 'padding' => true])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60']) }}>
    @if($title)
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-base font-semibold text-gray-900">{{ $title }}</h3>
        </div>
    @endif

    <div @class([ 'px-6 py-5' => $padding, ])>
        {{ $slot }}
    </div>
</div>

@props(['illustrator'])

<a href="{{ route('illustrators.show', [app()->getLocale(), $illustrator->slug]) }}"
   class="group block bg-white rounded-sm overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2">

    {{-- Profile Image --}}
    <div class="relative aspect-square overflow-hidden bg-gray-100">
        @if($illustrator->profile_image)
            <img src="{{ Storage::url($illustrator->profile_image) }}"
                 alt="{{ $illustrator->name }}"
                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                 loading="lazy">
        @elseif($illustrator->cover_image)
            <img src="{{ Storage::url($illustrator->cover_image) }}"
                 alt="{{ $illustrator->name }}"
                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                 loading="lazy">
        @else
            <div class="w-full h-full bg-gradient-to-br from-navy/10 to-gold/10 flex items-center justify-center">
                <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
        @endif

        {{-- Hover Overlay --}}
        <div class="absolute inset-0 bg-navy/0 group-hover:bg-navy/20 transition-colors duration-500"></div>
    </div>

    {{-- Card Content --}}
    <div class="p-6">
        <h3 class="font-display text-xl text-navy font-bold mb-1 group-hover:text-gold transition-colors duration-300">
            {{ $illustrator->name }}
        </h3>
        @if($illustrator->title)
            <p class="text-gold text-sm font-medium mb-3">
                {{ $illustrator->title }}
            </p>
        @endif
        @if($illustrator->short_bio)
            <p class="text-gray-500 text-sm leading-relaxed line-clamp-2">
                {{ $illustrator->short_bio }}
            </p>
        @endif

        {{-- View Profile Link --}}
        <div class="mt-4 flex items-center text-navy text-xs font-semibold uppercase tracking-wider group-hover:text-gold transition-colors duration-300">
            <span>{{ __('public.view_profile') }}</span>
            <svg class="w-3 h-3 ml-1.5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
        </div>
    </div>
</a>

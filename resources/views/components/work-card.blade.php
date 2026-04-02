@props(['work', 'illustrator'])

<a href="{{ route('illustrators.work', [app()->getLocale(), $illustrator->slug, $work->slug]) }}"
   class="group block bg-white rounded-sm overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2">

    {{-- Cover Image --}}
    <div class="relative aspect-[4/3] overflow-hidden bg-gray-100">
        @if($work->cover_image)
            <img src="{{ Storage::url($work->cover_image) }}"
                 alt="{{ $work->title }}"
                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                 loading="lazy">
        @elseif($work->thumbnail_image)
            <img src="{{ Storage::url($work->thumbnail_image) }}"
                 alt="{{ $work->title }}"
                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                 loading="lazy">
        @else
            <div class="w-full h-full bg-gradient-to-br from-navy/10 to-gold/10 flex items-center justify-center">
                <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        @endif

        {{-- Year Badge --}}
        @if($work->year)
            <div class="absolute top-4 right-4 px-3 py-1 bg-navy/80 backdrop-blur-sm text-white text-xs font-semibold rounded-sm">
                {{ $work->year }}
            </div>
        @endif

        {{-- Hover Overlay --}}
        <div class="absolute inset-0 bg-navy/0 group-hover:bg-navy/20 transition-colors duration-500 flex items-center justify-center">
            <div class="w-12 h-12 bg-gold/90 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transform scale-50 group-hover:scale-100 transition-all duration-500">
                <svg class="w-5 h-5 text-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Card Content --}}
    <div class="p-6">
        <h3 class="font-display text-lg text-navy font-bold mb-2 group-hover:text-gold transition-colors duration-300">
            {{ $work->title }}
        </h3>
        @if($work->short_description)
            <p class="text-gray-500 text-sm leading-relaxed line-clamp-2">
                {{ $work->short_description }}
            </p>
        @endif
    </div>
</a>

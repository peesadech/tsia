<div class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 overflow-hidden group text-center">
    {{-- Photo --}}
    <div class="relative pt-8 px-8">
        <div class="w-32 h-32 mx-auto rounded-full overflow-hidden bg-gray-100 ring-4 ring-white shadow-md">
            @if($person->image)
                <img src="{{ asset('storage/' . $person->image) }}"
                     alt="{{ $person->name }}"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-navy-light to-navy">
                    <span class="text-2xl font-bold text-white">{{ $person->initials }}</span>
                </div>
            @endif
        </div>
        @if($person->is_featured)
            <div class="absolute top-4 right-4">
                <svg class="w-5 h-5 text-gold" fill="currentColor" viewBox="0 0 24 24"><path d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
            </div>
        @endif
    </div>

    {{-- Content --}}
    <div class="p-5 pt-4">
        <h3 class="text-lg font-bold text-navy">{{ $person->name }}</h3>
        @if($person->display_position)
            <p class="text-sm text-gold font-medium mt-1">{{ $person->display_position }}</p>
        @endif

        @if($person->short_bio)
            <p class="text-sm text-gray-500 mt-3 line-clamp-3">{{ $person->short_bio }}</p>
        @endif

        {{-- Contact --}}
        @if($person->email || $person->phone)
            <div class="mt-4 pt-4 border-t border-gray-100 space-y-1.5">
                @if($person->email)
                    <a href="mailto:{{ $person->email }}" class="flex items-center justify-center gap-2 text-sm text-gray-500 hover:text-gold transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        {{ $person->email }}
                    </a>
                @endif
                @if($person->phone)
                    <a href="tel:{{ $person->phone }}" class="flex items-center justify-center gap-2 text-sm text-gray-500 hover:text-gold transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        {{ $person->phone }}
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>

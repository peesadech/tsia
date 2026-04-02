@extends('public.layouts.app')

@section('title', 'Our Illustrators - ' . ($siteSettings->site_name ?? 'TSIA'))
@section('meta_description', 'Discover our talented illustrators and their exceptional artwork.')

@section('content')

    {{-- Page Hero --}}
    <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 bg-navy overflow-hidden">
        {{-- Decorative Elements --}}
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-20 left-10 w-72 h-72 bg-gold rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 right-20 w-96 h-96 bg-gold rounded-full blur-3xl"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block text-gold text-sm font-semibold uppercase tracking-widest mb-4">The Artists</span>
            <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl text-white font-bold mb-6">
                {{ __('public.our_illustrators') }}
            </h1>
            <div class="w-20 h-1 bg-gold mx-auto mb-10"></div>

            {{-- Search Bar --}}
            <div class="max-w-xl mx-auto">
                <form action="{{ route('illustrators.index', app()->getLocale()) }}" method="GET" class="relative">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="{{ __('public.search_illustrators') }}"
                           class="w-full px-6 py-4 pl-14 bg-white/10 backdrop-blur-sm border border-white/20 rounded-sm text-white placeholder-gray-400 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold transition-all duration-300">
                    <svg class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </form>
            </div>
        </div>
    </section>

    {{-- Illustrators Grid --}}
    <section class="py-20 lg:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Search Results Notice --}}
            @if(request('search'))
                <div class="mb-12 flex items-center justify-between">
                    <p class="text-gray-600">
                        {{ __('public.search_results_for') }} <span class="font-semibold text-navy">"{{ request('search') }}"</span>
                    </p>
                    <a href="{{ route('illustrators.index', app()->getLocale()) }}"
                       class="text-sm text-gold hover:text-gold-dark transition-colors duration-300 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Clear search
                    </a>
                </div>
            @endif

            @if($illustrators->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($illustrators as $illustrator)
                        <a href="{{ route('illustrators.show', [app()->getLocale(), $illustrator->slug]) }}"
                           class="group block relative aspect-[3/4] rounded-sm overflow-hidden fade-in-up">

                            {{-- Cover Image --}}
                            <div class="absolute inset-0">
                                @if($illustrator->cover_image)
                                    <img src="{{ Storage::url($illustrator->cover_image) }}"
                                         alt="{{ $illustrator->name }}"
                                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                         loading="lazy">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-navy to-navy-light"></div>
                                @endif
                            </div>

                            {{-- Overlay --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-navy via-navy/20 to-transparent opacity-70 group-hover:opacity-90 transition-opacity duration-500"></div>

                            {{-- Content --}}
                            <div class="absolute bottom-0 left-0 right-0 p-8 transform translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                                <h3 class="font-display text-2xl text-white font-bold mb-1">
                                    {{ $illustrator->name }}
                                </h3>
                                @if($illustrator->title)
                                    <p class="text-gold text-sm font-medium tracking-wide">
                                        {{ $illustrator->title }}
                                    </p>
                                @endif

                                {{-- Arrow indicator --}}
                                <div class="mt-4 flex items-center text-white/0 group-hover:text-white/80 transition-all duration-500">
                                    <span class="text-xs uppercase tracking-widest mr-2">{{ __('public.view_profile') }}</span>
                                    <svg class="w-4 h-4 transform -translate-x-2 group-hover:translate-x-0 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                    </svg>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if(method_exists($illustrators, 'hasPages') && $illustrators->hasPages())
                    <div class="mt-16 flex justify-center">
                        {{ $illustrators->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                {{-- Empty State --}}
                <div class="text-center py-20">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <h3 class="font-display text-2xl text-navy font-bold mb-2">{{ __('public.no_illustrators_found') }}</h3>
                    <p class="text-gray-500">
                        @if(request('search'))
                            No results match your search. Try a different keyword.
                        @else
                            Check back soon for new artists.
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </section>

@endsection

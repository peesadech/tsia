@extends('public.layouts.app')

@section('title', $illustrator->name . ' - ' . ($siteSettings->site_name ?? 'TSIA'))
@section('meta_description', Str::limit($illustrator->short_bio, 160))

@section('content')

    {{-- Hero Section --}}
    <section class="relative h-[60vh] min-h-[500px] overflow-hidden">
        {{-- Background Image --}}
        <div class="absolute inset-0">
            @if($illustrator->cover_image)
                <img src="{{ Storage::url($illustrator->cover_image) }}"
                     alt="{{ $illustrator->name }}"
                     class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-gradient-to-br from-navy to-navy-light"></div>
            @endif
        </div>

        {{-- Overlays --}}
        <div class="absolute inset-0 bg-gradient-to-t from-navy via-navy/50 to-navy/30"></div>

        {{-- Content --}}
        <div class="absolute bottom-0 left-0 right-0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
                <span class="inline-block text-gold text-sm font-semibold uppercase tracking-widest mb-4">Illustrator</span>
                <h1 class="font-display text-4xl sm:text-5xl lg:text-7xl text-white font-bold leading-tight mb-3">
                    {{ $illustrator->name }}
                </h1>
                @if($illustrator->title)
                    <p class="text-gold-light text-xl font-medium tracking-wide">
                        {{ $illustrator->title }}
                    </p>
                @endif
            </div>
        </div>
    </section>

    {{-- Bio Section --}}
    <section class="py-20 lg:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto">
                <div class="flex flex-col md:flex-row gap-12 items-start fade-in-up">

                    {{-- Profile Image --}}
                    @if($illustrator->profile_image)
                        <div class="flex-shrink-0">
                            <div class="w-48 h-48 md:w-56 md:h-56 rounded-full overflow-hidden ring-4 ring-gold/20 shadow-xl">
                                <img src="{{ Storage::url($illustrator->profile_image) }}"
                                     alt="{{ $illustrator->name }}"
                                     class="w-full h-full object-cover">
                            </div>
                        </div>
                    @endif

                    {{-- Bio Text --}}
                    <div class="flex-1">
                        <h2 class="font-display text-3xl text-navy font-bold mb-6">About {{ $illustrator->name }}</h2>
                        <div class="prose prose-lg text-gray-600 leading-relaxed max-w-none">
                            {!! nl2br(e($illustrator->full_bio ?? $illustrator->short_bio)) !!}
                        </div>

                        {{-- Social Links --}}
                        @if($illustrator->website_url || $illustrator->facebook_url || $illustrator->instagram_url)
                            <div class="mt-10 pt-8 border-t border-gray-100">
                                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Connect</h3>
                                <div class="flex items-center space-x-4">
                                    @if($illustrator->website_url)
                                        <a href="{{ $illustrator->website_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center px-5 py-2.5 bg-navy/5 text-navy rounded-sm hover:bg-navy hover:text-white transition-all duration-300 text-sm font-medium">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                            </svg>
                                            Website
                                        </a>
                                    @endif
                                    @if($illustrator->facebook_url)
                                        <a href="{{ $illustrator->facebook_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center px-5 py-2.5 bg-navy/5 text-navy rounded-sm hover:bg-[#1877f2] hover:text-white transition-all duration-300 text-sm font-medium">
                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                            </svg>
                                            Facebook
                                        </a>
                                    @endif
                                    @if($illustrator->instagram_url)
                                        <a href="{{ $illustrator->instagram_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center px-5 py-2.5 bg-navy/5 text-navy rounded-sm hover:bg-gradient-to-r hover:from-purple-500 hover:to-pink-500 hover:text-white transition-all duration-300 text-sm font-medium">
                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                                            </svg>
                                            Instagram
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Works Section --}}
    @if($works->count())
        <section class="py-20 lg:py-28 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                {{-- Section Header --}}
                <div class="text-center mb-16 fade-in-up">
                    <span class="inline-block text-gold text-sm font-semibold uppercase tracking-widest mb-4">Portfolio</span>
                    <h2 class="font-display text-4xl lg:text-5xl text-navy font-bold">
                        {{ __('public.works_by', ['name' => $illustrator->name]) }}
                    </h2>
                    <div class="w-20 h-1 bg-gold mx-auto mt-8"></div>
                </div>

                {{-- Works Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($works as $work)
                        <div class="fade-in-up">
                            <x-work-card :work="$work" :illustrator="$illustrator" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Back Link --}}
    <section class="py-12 bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('illustrators.index', app()->getLocale()) }}"
               class="inline-flex items-center text-navy hover:text-gold transition-colors duration-300 group">
                <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/>
                </svg>
                <span class="text-sm font-medium uppercase tracking-wider">{{ __('public.back_to_illustrators') }}</span>
            </a>
        </div>
    </section>

@endsection

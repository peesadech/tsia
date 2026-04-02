@extends('public.layouts.app')

@section('title', $siteSettings->meta_title ?? $siteSettings->site_name ?? 'TSIA - Home')
@section('meta_description', $siteSettings->meta_description ?? 'Discover exceptional illustration art and creative talent.')

@section('content')

    {{-- Hero Banner / Carousel --}}
    <section x-data="{
        current: 0,
        total: {{ count($banners) }},
        autoplay: null,
        init() {
            if (this.total > 1) {
                this.startAutoplay();
            }
        },
        startAutoplay() {
            this.autoplay = setInterval(() => { this.next() }, 5000);
        },
        stopAutoplay() {
            clearInterval(this.autoplay);
        },
        next() {
            this.current = (this.current + 1) % this.total;
        },
        goTo(index) {
            this.current = index;
            this.stopAutoplay();
            this.startAutoplay();
        }
    }" class="relative h-screen min-h-[600px] overflow-hidden">

        @foreach($banners as $index => $banner)
            <div x-show="current === {{ $index }}"
                 x-transition:enter="transition-opacity ease-out duration-1000"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-700"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute inset-0">

                {{-- Background Image --}}
                <div class="absolute inset-0">
                    <img src="{{ Storage::url($banner->desktop_image) }}"
                         alt="{{ $banner->title }}"
                         class="w-full h-full object-cover"
                         loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                </div>

                {{-- Overlay Gradient --}}
                <div class="absolute inset-0 bg-gradient-to-r from-navy/90 via-navy/60 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-navy/80 via-transparent to-navy/30"></div>

                {{-- Content --}}
                <div class="relative h-full flex items-center">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                        <div class="max-w-2xl">
                            <h1 x-show="current === {{ $index }}"
                                x-transition:enter="transition ease-out duration-1000 delay-300"
                                x-transition:enter-start="opacity-0 translate-y-8"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="font-display text-4xl sm:text-5xl lg:text-7xl text-white font-bold leading-tight mb-6">
                                {{ $banner->title }}
                            </h1>
                            @if($banner->subtitle)
                                <p x-show="current === {{ $index }}"
                                   x-transition:enter="transition ease-out duration-1000 delay-500"
                                   x-transition:enter-start="opacity-0 translate-y-8"
                                   x-transition:enter-end="opacity-100 translate-y-0"
                                   class="text-lg sm:text-xl text-gray-300 mb-10 leading-relaxed">
                                    {{ $banner->subtitle }}
                                </p>
                            @endif
                            @if($banner->button_text && $banner->button_link)
                                <div x-show="current === {{ $index }}"
                                     x-transition:enter="transition ease-out duration-1000 delay-700"
                                     x-transition:enter-start="opacity-0 translate-y-8"
                                     x-transition:enter-end="opacity-100 translate-y-0">
                                    <a href="{{ $banner->button_link }}"
                                       class="inline-flex items-center px-8 py-4 bg-gold text-navy font-semibold text-sm uppercase tracking-wider rounded-sm hover:bg-gold-light transition-all duration-300 group">
                                        {{ $banner->button_text }}
                                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                        </svg>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Dots Navigation --}}
        @if(count($banners) > 1)
            <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 flex items-center space-x-3 z-10">
                @foreach($banners as $index => $banner)
                    <button @click="goTo({{ $index }})"
                            :class="current === {{ $index }} ? 'bg-gold w-10' : 'bg-white/40 w-3 hover:bg-white/70'"
                            class="h-3 rounded-full transition-all duration-500 focus:outline-none"
                            aria-label="Go to slide {{ $index + 1 }}">
                    </button>
                @endforeach
            </div>
        @endif

        {{-- Scroll Down Indicator --}}
        <div class="absolute bottom-10 right-10 z-10 hidden lg:block">
            <a href="#about" class="flex flex-col items-center text-white/50 hover:text-gold transition-colors duration-300">
                <span class="text-xs uppercase tracking-widest mb-2 rotate-90 origin-center">Scroll</span>
                <svg class="w-5 h-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
            </a>
        </div>
    </section>

    {{-- About Section --}}
    <section id="about" class="py-24 lg:py-32 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">

                {{-- Text Content --}}
                <div class="fade-in-up">
                    <span class="inline-block text-gold text-sm font-semibold uppercase tracking-widest mb-4">Discover</span>
                    <h2 class="font-display text-4xl lg:text-5xl text-navy font-bold leading-tight mb-8">
                        {{ __('public.about_section_title') }}
                    </h2>
                    @if($about && $about->short_description)
                        <p class="text-gray-600 text-lg leading-relaxed mb-10">
                            {{ $about->short_description }}
                        </p>
                    @else
                        <p class="text-gray-600 text-lg leading-relaxed mb-10">
                            A curated exhibition celebrating the finest contemporary illustration, where creativity meets artistic mastery.
                        </p>
                    @endif
                    <a href="{{ route('about', app()->getLocale()) }}"
                       class="inline-flex items-center text-navy font-semibold text-sm uppercase tracking-wider hover:text-gold transition-colors duration-300 group">
                        <span class="border-b-2 border-gold pb-1">{{ __('public.learn_more') }}</span>
                        <svg class="w-4 h-4 ml-3 transform group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>

                {{-- Decorative Image --}}
                <div class="fade-in-up relative">
                    <div class="aspect-[4/5] bg-gray-100 rounded-sm overflow-hidden">
                        @if($about && $about->cover_image)
                            <img src="{{ Storage::url($about->cover_image) }}"
                                 alt="About the Showcase"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-navy/5 to-gold/10 flex items-center justify-center">
                                <svg class="w-24 h-24 text-gold/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    {{-- Decorative accent --}}
                    <div class="absolute -bottom-6 -right-6 w-48 h-48 border-2 border-gold/20 rounded-sm -z-10"></div>
                    <div class="absolute -top-6 -left-6 w-24 h-24 bg-gold/10 rounded-sm -z-10"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured Illustrators --}}
    @if(isset($illustrators) && $illustrators->count())
        <section class="py-24 lg:py-32 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                {{-- Section Header --}}
                <div class="text-center mb-16 fade-in-up">
                    <span class="inline-block text-gold text-sm font-semibold uppercase tracking-widest mb-4">Featured Artists</span>
                    <h2 class="font-display text-4xl lg:text-5xl text-navy font-bold">
                        {{ __('public.featured_illustrators') }}
                    </h2>
                    <div class="w-20 h-1 bg-gold mx-auto mt-8"></div>
                </div>

                {{-- Illustrator Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($illustrators as $illustrator)
                        <div class="fade-in-up">
                            <x-illustrator-card :illustrator="$illustrator" />
                        </div>
                    @endforeach
                </div>

                {{-- View All Link --}}
                <div class="text-center mt-16 fade-in-up">
                    <a href="{{ route('illustrators.index', app()->getLocale()) }}"
                       class="inline-flex items-center px-10 py-4 border-2 border-navy text-navy font-semibold text-sm uppercase tracking-wider rounded-sm hover:bg-navy hover:text-white transition-all duration-300 group">
                        {{ __('public.view_all') }}
                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Call to Action --}}
    <section class="relative py-24 lg:py-32 overflow-hidden">
        {{-- Background --}}
        <div class="absolute inset-0 bg-gradient-to-r from-navy via-navy-light to-navy"></div>
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-96 h-96 bg-gold rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-gold rounded-full blur-3xl translate-x-1/2 translate-y-1/2"></div>
        </div>

        {{-- Content --}}
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center fade-in-up">
            <h2 class="font-display text-4xl lg:text-6xl text-white font-bold mb-6">
                {{ __('public.explore_collection') }}
            </h2>
            <p class="text-gray-400 text-lg mb-12 max-w-2xl mx-auto leading-relaxed">
                {{ __('public.explore_description') }}
            </p>
            <a href="{{ route('illustrators.index', app()->getLocale()) }}"
               class="inline-flex items-center px-10 py-4 bg-gold text-navy font-semibold text-sm uppercase tracking-wider rounded-sm hover:bg-gold-light transition-all duration-300 group">
                {{ __('public.explore_now') }}
                <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </section>

@endsection

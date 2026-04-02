@extends('public.layouts.app')

@section('title', $work->title . ' by ' . $illustrator->name . ' - ' . ($siteSettings->site_name ?? 'TSIA'))
@section('meta_description', Str::limit($work->short_description ?? $work->description, 160))

@section('content')

    {{-- Breadcrumb --}}
    <div class="bg-navy pt-24 pb-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center space-x-2 text-sm text-gray-400">
                <a href="{{ route('home', app()->getLocale()) }}" class="hover:text-gold transition-colors duration-300">{{ __('nav.home') }}</a>
                <svg class="w-3 h-3 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <a href="{{ route('illustrators.index', app()->getLocale()) }}" class="hover:text-gold transition-colors duration-300">{{ __('nav.illustrators') }}</a>
                <svg class="w-3 h-3 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <a href="{{ route('illustrators.show', [app()->getLocale(), $illustrator->slug]) }}" class="hover:text-gold transition-colors duration-300">{{ $illustrator->name }}</a>
                <svg class="w-3 h-3 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-gold">{{ $work->title }}</span>
            </nav>
        </div>
    </div>

    {{-- Hero Image --}}
    <section class="relative bg-navy">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
            <div class="aspect-[21/9] rounded-sm overflow-hidden shadow-2xl">
                @if($work->cover_image)
                    <img src="{{ Storage::url($work->cover_image) }}"
                         alt="{{ $work->title }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-navy-light to-navy flex items-center justify-center">
                        <svg class="w-24 h-24 text-gold/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Work Details --}}
    <section class="py-20 lg:py-28 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="fade-in-up">
                {{-- Title and Year --}}
                <div class="flex flex-wrap items-start gap-4 mb-8">
                    <h1 class="font-display text-4xl lg:text-5xl text-navy font-bold leading-tight flex-1">
                        {{ $work->title }}
                    </h1>
                    @if($work->year)
                        <span class="inline-flex items-center px-4 py-2 bg-gold/10 text-gold-dark font-semibold text-sm rounded-sm border border-gold/20">
                            {{ $work->year }}
                        </span>
                    @endif
                </div>

                {{-- Artist Attribution --}}
                <p class="text-gray-500 mb-10">
                    By
                    <a href="{{ route('illustrators.show', [app()->getLocale(), $illustrator->slug]) }}" class="text-gold hover:text-gold-dark transition-colors duration-300 font-medium">
                        {{ $illustrator->name }}
                    </a>
                </p>

                {{-- Description --}}
                @if($work->description)
                    <div class="prose prose-lg text-gray-600 leading-relaxed max-w-none">
                        {!! nl2br(e($work->description)) !!}
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Gallery Section --}}
    @if($galleries->count())
        <section class="py-20 lg:py-28 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                {{-- Section Header --}}
                <div class="text-center mb-16 fade-in-up">
                    <span class="inline-block text-gold text-sm font-semibold uppercase tracking-widest mb-4">{{ __('public.gallery') }}</span>
                    <h2 class="font-display text-3xl lg:text-4xl text-navy font-bold">
                        {{ __('public.gallery') }}
                    </h2>
                    <div class="w-20 h-1 bg-gold mx-auto mt-8"></div>
                </div>

                {{-- Gallery Grid --}}
                <div class="columns-1 sm:columns-2 lg:columns-3 gap-6 space-y-6">
                    @foreach($galleries as $gallery)
                        <div class="break-inside-avoid fade-in-up">
                            <a href="{{ Storage::url($gallery->image_path) }}"
                               data-gallery="work-gallery"
                               data-src="{{ Storage::url($gallery->image_path) }}"
                               data-caption="{{ $gallery->caption ?? '' }}"
                               class="group block relative rounded-sm overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-500">

                                <img src="{{ Storage::url($gallery->image_path) }}"
                                     alt="{{ $gallery->image_alt ?? $work->title }}"
                                     class="w-full h-auto object-cover transition-transform duration-700 group-hover:scale-105"
                                     loading="lazy">

                                {{-- Caption Overlay --}}
                                @if($gallery->caption)
                                    <div class="absolute inset-0 bg-gradient-to-t from-navy/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end">
                                        <p class="p-4 text-white text-sm leading-relaxed">
                                            {{ $gallery->caption }}
                                        </p>
                                    </div>
                                @endif

                                {{-- Zoom Icon --}}
                                <div class="absolute top-4 right-4 w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500 transform scale-75 group-hover:scale-100">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Other Works by Illustrator --}}
    @if(isset($otherWorks) && $otherWorks->count())
        <section class="py-20 lg:py-28 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                {{-- Section Header --}}
                <div class="text-center mb-16 fade-in-up">
                    <span class="inline-block text-gold text-sm font-semibold uppercase tracking-widest mb-4">More to Explore</span>
                    <h2 class="font-display text-3xl lg:text-4xl text-navy font-bold">
                        {{ __('public.other_works', ['name' => $illustrator->name]) }}
                    </h2>
                    <div class="w-20 h-1 bg-gold mx-auto mt-8"></div>
                </div>

                {{-- Works Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($otherWorks as $otherWork)
                        <div class="fade-in-up">
                            <x-work-card :work="$otherWork" :illustrator="$illustrator" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Back to Illustrator --}}
    <section class="py-12 bg-gray-50 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('illustrators.show', [app()->getLocale(), $illustrator->slug]) }}"
               class="inline-flex items-center text-navy hover:text-gold transition-colors duration-300 group">
                <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/>
                </svg>
                <span class="text-sm font-medium uppercase tracking-wider">{{ __('public.back_to_illustrator', ['name' => $illustrator->name]) }}</span>
            </a>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    // Simple lightbox functionality for gallery images
    document.addEventListener('DOMContentLoaded', function () {
        const galleryLinks = document.querySelectorAll('[data-gallery]');
        if (!galleryLinks.length) return;

        // Create lightbox overlay
        const overlay = document.createElement('div');
        overlay.id = 'lightbox';
        overlay.className = 'fixed inset-0 z-[100] bg-navy/95 backdrop-blur-sm hidden items-center justify-center p-4 cursor-pointer';
        overlay.innerHTML = `
            <button class="absolute top-6 right-6 text-white/70 hover:text-white transition-colors z-10">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <img src="" alt="" class="max-w-full max-h-[85vh] object-contain rounded shadow-2xl">
            <p class="absolute bottom-8 left-1/2 -translate-x-1/2 text-white/80 text-sm text-center max-w-lg"></p>
        `;
        document.body.appendChild(overlay);

        const lightboxImg = overlay.querySelector('img');
        const lightboxCaption = overlay.querySelector('p');

        galleryLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const src = this.getAttribute('data-src');
                const caption = this.getAttribute('data-caption');
                lightboxImg.src = src;
                lightboxImg.alt = caption || '';
                lightboxCaption.textContent = caption || '';
                lightboxCaption.style.display = caption ? 'block' : 'none';
                overlay.classList.remove('hidden');
                overlay.classList.add('flex');
                document.body.style.overflow = 'hidden';
            });
        });

        overlay.addEventListener('click', function (e) {
            if (e.target === overlay || e.target.closest('button')) {
                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
                document.body.style.overflow = '';
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !overlay.classList.contains('hidden')) {
                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
                document.body.style.overflow = '';
            }
        });
    });
</script>
@endpush

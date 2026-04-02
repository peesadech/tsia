@extends('public.layouts.app')

@section('title', ($page->meta_title ?? $page->title) . ' - ' . ($siteSettings->site_name ?? 'TSIA'))
@section('meta_description', $page->meta_description ?? Str::limit(strip_tags($page->content), 160))

@section('content')

    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden">
        {{-- Background --}}
        <div class="absolute inset-0">
            @if($page->cover_image)
                <img src="{{ Storage::url($page->cover_image) }}"
                     alt="{{ $page->title }}"
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-navy/80 backdrop-blur-sm"></div>
            @else
                <div class="bg-gradient-to-br from-navy via-navy-light to-navy w-full h-full"></div>
            @endif
        </div>

        {{-- Decorative --}}
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-20 right-20 w-96 h-96 bg-gold rounded-full blur-3xl"></div>
        </div>

        {{-- Content --}}
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl text-white font-bold mb-6">
                {{ $page->title }}
            </h1>
            @if($page->short_description)
                <p class="text-gray-300 text-lg max-w-2xl mx-auto leading-relaxed">
                    {{ $page->short_description }}
                </p>
            @endif
            <div class="w-20 h-1 bg-gold mx-auto mt-8"></div>
        </div>
    </section>

    {{-- Content Section --}}
    <section class="py-20 lg:py-28 bg-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="fade-in-up prose prose-lg max-w-none
                        prose-headings:font-display prose-headings:text-navy prose-headings:font-bold
                        prose-h2:text-3xl prose-h2:mt-12 prose-h2:mb-6
                        prose-h3:text-2xl prose-h3:mt-10 prose-h3:mb-4
                        prose-p:text-gray-600 prose-p:leading-relaxed prose-p:mb-6
                        prose-a:text-gold prose-a:no-underline hover:prose-a:text-gold-dark
                        prose-strong:text-navy
                        prose-img:rounded-sm prose-img:shadow-lg
                        prose-blockquote:border-gold prose-blockquote:bg-gold/5 prose-blockquote:rounded-r-sm prose-blockquote:py-1
                        prose-ul:text-gray-600 prose-ol:text-gray-600
                        prose-li:leading-relaxed">
                {!! $page->content !!}
            </div>
        </div>
    </section>

@endsection

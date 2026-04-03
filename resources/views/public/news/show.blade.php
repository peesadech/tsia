@extends('public.layouts.app')

@section('title', $post->seo_title ?? $post->title . ' - ' . ($siteSettings->site_name ?? 'TSIA'))
@section('meta_description', $post->seo_description ?? $post->summary ?? '')
@if($post->featured_image)@section('og_image', $post->featured_image_url)@endif

@section('content')
{{-- Header --}}
<section class="bg-navy pt-24 pb-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6">
            <a href="{{ route('home', app()->getLocale()) }}" class="hover:text-gold transition">Home</a>
            <span>/</span>
            <a href="{{ route('news.index', app()->getLocale()) }}" class="hover:text-gold transition">News</a>
            <span>/</span>
            <span class="text-gray-500 truncate max-w-[200px]">{{ $post->title }}</span>
        </nav>

        <div class="flex flex-wrap items-center gap-3 mb-4">
            @if($post->category)
                <a href="{{ route('news.index', [app()->getLocale(), 'category' => $post->category->slug]) }}"
                   class="px-3 py-1 bg-gold/20 text-gold text-xs font-bold uppercase rounded-full hover:bg-gold/30 transition">{{ $post->category->name }}</a>
            @endif
            <span class="text-sm text-gray-400">{{ $post->published_at?->format('d M Y') }}</span>
            @if($post->author)
                <span class="text-sm text-gray-400">&middot; By {{ $post->author->name }}</span>
            @endif
        </div>

        <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-white leading-tight">{{ $post->title }}</h1>

        @if($post->summary)
            <p class="mt-4 text-lg text-gray-400">{{ $post->summary }}</p>
        @endif
    </div>
</section>

{{-- Featured Image --}}
@if($post->featured_image)
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-4">
        <div class="rounded-2xl overflow-hidden shadow-lg">
            <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="w-full h-auto max-h-[500px] object-cover">
        </div>
    </div>
@endif

{{-- Content --}}
<article class="py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg prose-gray max-w-none
                    prose-headings:text-navy prose-headings:font-bold
                    prose-a:text-gold prose-a:no-underline hover:prose-a:underline
                    prose-img:rounded-xl">
            {!! $post->content !!}
        </div>

        {{-- Tags --}}
        @if($post->tags->isNotEmpty())
            <div class="mt-10 pt-8 border-t border-gray-200">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm font-semibold text-navy">Tags:</span>
                    @foreach($post->tags as $tag)
                        <a href="{{ route('news.index', [app()->getLocale(), 'tag' => $tag->slug]) }}"
                           class="px-3 py-1 bg-gray-100 text-gray-600 text-sm rounded-full hover:bg-gold/10 hover:text-gold transition">{{ $tag->name }}</a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</article>

{{-- Related Posts --}}
@if($relatedPosts->isNotEmpty())
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl font-bold text-navy mb-8">Related Articles</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedPosts as $related)
                    <a href="{{ route('news.show', [app()->getLocale(), $related->slug]) }}" class="group block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition">
                        <div class="h-40 bg-gray-100 overflow-hidden">
                            @if($related->featured_image)
                                <img src="{{ $related->featured_image_url }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-navy/10 to-gold/10"></div>
                            @endif
                        </div>
                        <div class="p-4">
                            @if($related->category)<span class="text-[10px] font-bold uppercase text-gold">{{ $related->category->name }}</span>@endif
                            <h3 class="text-sm font-bold text-navy group-hover:text-gold transition line-clamp-2 mt-1">{{ $related->title }}</h3>
                            <p class="text-xs text-gray-400 mt-2">{{ $related->published_at?->format('d M Y') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tailwindcss/typography@0.5.x/dist/typography.min.css">
@endpush

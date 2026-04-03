@extends('public.layouts.app')

@section('title', 'News & Updates - ' . ($siteSettings->site_name ?? 'TSIA'))

@section('content')
<section class="bg-navy pt-24 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl font-bold text-white font-display">News & Updates</h1>
        <p class="mt-3 text-gray-400 text-lg max-w-2xl mx-auto">Stay ahead with the latest industry insights, regulatory changes, and technical advancements.</p>
    </div>
</section>

<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Filters --}}
        <div class="mb-8 flex flex-wrap items-center gap-3">
            <form method="GET" action="{{ route('news.index', app()->getLocale()) }}" class="flex flex-wrap items-center gap-3 flex-1">
                <div class="relative flex-1 min-w-[200px]">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search articles..."
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none transition bg-white">
                </div>
                <select name="category" onchange="this.form.submit()" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>{{ $cat->name }} ({{ $cat->posts_count }})</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2.5 bg-gold text-white rounded-xl text-sm font-semibold hover:bg-gold-dark transition">Search</button>
                @if(request()->hasAny(['q','category','tag']))
                    <a href="{{ route('news.index', app()->getLocale()) }}" class="text-sm text-gray-500 hover:text-navy">Clear</a>
                @endif
            </form>
        </div>

        {{-- Featured Post --}}
        @if($featuredPost && !request()->hasAny(['q','category','tag']))
            <a href="{{ route('news.show', [app()->getLocale(), $featuredPost->slug]) }}"
               class="block mb-10 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow group">
                <div class="grid grid-cols-1 md:grid-cols-2">
                    <div class="h-64 md:h-auto bg-gray-100 overflow-hidden">
                        @if($featuredPost->featured_image)
                            <img src="{{ $featuredPost->featured_image_url }}" alt="{{ $featuredPost->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-navy/10 to-gold/10 flex items-center justify-center min-h-[200px]"><span class="text-gray-300 text-sm">No Image</span></div>
                        @endif
                    </div>
                    <div class="p-8 flex flex-col justify-center">
                        <span class="inline-block px-2.5 py-0.5 bg-gold/10 text-gold text-[10px] font-bold uppercase rounded w-fit mb-3">Featured</span>
                        <h2 class="text-xl md:text-2xl font-bold text-navy group-hover:text-gold transition line-clamp-2">{{ $featuredPost->title }}</h2>
                        @if($featuredPost->summary)<p class="text-gray-500 mt-3 line-clamp-3">{{ $featuredPost->summary }}</p>@endif
                        <div class="mt-4 flex items-center gap-3 text-xs text-gray-400">
                            @if($featuredPost->category)<span class="text-gold">{{ $featuredPost->category->name }}</span><span>&middot;</span>@endif
                            <span>{{ $featuredPost->published_at?->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </a>
        @endif

        {{-- Posts Grid --}}
        @if($posts->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($posts as $post)
                    <a href="{{ route('news.show', [app()->getLocale(), $post->slug]) }}" class="group block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <div class="h-48 bg-gray-100 overflow-hidden">
                            @if($post->featured_image)
                                <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-navy/10 to-gold/10 flex items-center justify-center"><svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5"/></svg></div>
                            @endif
                        </div>
                        <div class="p-5">
                            <div class="flex items-center gap-2 mb-2">
                                @if($post->category)<span class="px-2 py-0.5 bg-gold/10 text-gold text-[10px] font-bold uppercase rounded">{{ $post->category->name }}</span>@endif
                                <span class="text-xs text-gray-400">{{ $post->published_at?->format('d M Y') }}</span>
                            </div>
                            <h3 class="text-base font-bold text-navy group-hover:text-gold transition line-clamp-2">{{ $post->title }}</h3>
                            @if($post->summary)<p class="text-sm text-gray-500 mt-2 line-clamp-2">{{ $post->summary }}</p>@endif
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-10">{{ $posts->links() }}</div>
        @else
            <div class="text-center py-20">
                <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5"/></svg>
                <h3 class="text-xl font-bold text-navy mb-2">No Articles Found</h3>
                <p class="text-gray-500">Check back later for new content.</p>
            </div>
        @endif
    </div>
</section>
@endsection

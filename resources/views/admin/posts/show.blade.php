@extends('admin.layouts.app')

@section('title', $post->getTranslation('title', 'en'))

@section('content')
<div x-data="{ showDeleteModal: false }">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <x-admin.status-badge :status="$post->status ?? 'draft'" />
                @if($post->category)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary">
                        {{ $post->category->name }}
                    </span>
                @endif
                @if($post->is_featured)
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-secondary/10 text-secondary">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        Featured
                    </span>
                @endif
            </div>
            <h2 class="text-2xl font-display font-bold text-on-surface leading-tight">{{ $post->getTranslation('title', 'en') }}</h2>
            <div class="flex flex-wrap items-center gap-3 mt-2 text-sm text-on-surface/50">
                @if($post->author)
                    <span class="inline-flex items-center gap-1.5">
                        @if($post->author->avatar)
                            <img src="{{ asset('storage/' . $post->author->avatar) }}" alt="" class="w-5 h-5 rounded-full object-cover">
                        @else
                            <span class="w-5 h-5 rounded-full bg-primary/10 text-primary text-[10px] font-bold flex items-center justify-center">
                                {{ strtoupper(substr($post->author->name, 0, 1)) }}
                            </span>
                        @endif
                        {{ $post->author->name }}
                    </span>
                    <span class="text-on-surface/20">|</span>
                @endif
                <span>{{ $post->created_at?->format('M d, Y \a\t h:i A') }}</span>
                @if($post->published_at)
                    <span class="text-on-surface/20">|</span>
                    <span>Published: {{ $post->published_at->format('M d, Y') }}</span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2 flex-shrink-0">
            <a href="{{ route('admin.posts.edit', $post) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:shadow-lift hover:scale-[1.01] transition-all duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
            </a>
            <form method="POST" action="{{ route('admin.posts.duplicate', $post) }}">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-outline/20 text-on-surface/60 text-sm font-medium hover:bg-surface-low hover:text-on-surface transition-all duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75"/></svg>
                    Duplicate
                </button>
            </form>
            <button type="button" @click="showDeleteModal = true"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-red-200 text-red-600 text-sm font-medium hover:bg-red-50 transition-all duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Delete
            </button>
            <a href="{{ route('admin.posts.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-surface-low text-on-surface/60 text-sm font-medium hover:bg-surface-high hover:text-on-surface transition-all duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- ========================================== --}}
        {{-- LEFT COLUMN - Content (8 cols) --}}
        {{-- ========================================== --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- Featured Image --}}
            @if($post->featured_image)
                <div class="rounded-xl overflow-hidden shadow-card border border-outline/10">
                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->getTranslation('title', 'en') }}"
                         class="w-full h-auto max-h-96 object-cover">
                </div>
            @endif

            {{-- Summary --}}
            @if($post->getTranslation('summary', 'en', false))
                <x-admin.card title="Summary">
                    <div class="text-sm text-on-surface/70 leading-relaxed">
                        {{ $post->getTranslation('summary', 'en', false) }}
                    </div>
                    @if($post->getTranslation('summary', 'th', false))
                        <div class="mt-4 pt-4 border-t border-outline/10">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-surface-low text-on-surface/50 uppercase tracking-wider mb-2">TH</span>
                            <div class="text-sm text-on-surface/60 leading-relaxed">
                                {{ $post->getTranslation('summary', 'th', false) }}
                            </div>
                        </div>
                    @endif
                </x-admin.card>
            @endif

            {{-- Content (EN) --}}
            <x-admin.card title="Content (English)">
                <div class="prose prose-sm max-w-none text-on-surface/80 leading-relaxed">
                    {!! $post->getTranslation('content', 'en', false) !!}
                </div>
            </x-admin.card>

            {{-- Content (TH) --}}
            @if($post->getTranslation('content', 'th', false))
                <x-admin.card title="Content (Thai)">
                    <div class="prose prose-sm max-w-none text-on-surface/80 leading-relaxed">
                        {!! $post->getTranslation('content', 'th', false) !!}
                    </div>
                </x-admin.card>
            @endif

        </div>

        {{-- ========================================== --}}
        {{-- RIGHT COLUMN - Metadata Sidebar (4 cols) --}}
        {{-- ========================================== --}}
        <div class="lg:col-span-4 space-y-6">

            {{-- Author Info --}}
            @if($post->author)
                <x-admin.card title="Author">
                    <div class="flex items-center gap-3">
                        @if($post->author->avatar)
                            <img src="{{ asset('storage/' . $post->author->avatar) }}" alt="{{ $post->author->name }}"
                                 class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-primary-container flex items-center justify-center text-white text-sm font-bold">
                                {{ strtoupper(substr($post->author->name, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-semibold text-on-surface">{{ $post->author->name }}</p>
                            <p class="text-xs text-on-surface/50">{{ $post->author->email ?? '' }}</p>
                        </div>
                    </div>
                </x-admin.card>
            @endif

            {{-- Category --}}
            <x-admin.card title="Category">
                @if($post->category)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-primary/10 text-primary">
                        {{ $post->category->name }}
                    </span>
                @else
                    <p class="text-sm text-on-surface/40">No category assigned</p>
                @endif
            </x-admin.card>

            {{-- Tags --}}
            <x-admin.card title="Tags">
                @if($post->tags && $post->tags->count())
                    <div class="flex flex-wrap gap-2">
                        @foreach($post->tags as $tag)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-surface-low text-on-surface/60 border border-outline/10">
                                {{ $tag->name }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-on-surface/40">No tags assigned</p>
                @endif
            </x-admin.card>

            {{-- SEO Info --}}
            <x-admin.card title="SEO Information">
                <div class="space-y-4">
                    @if($post->getTranslation('seo_title', 'en', false))
                        <div>
                            <p class="text-xs font-semibold text-on-surface/40 uppercase tracking-wider mb-1">SEO Title (EN)</p>
                            <p class="text-sm text-on-surface/70">{{ $post->getTranslation('seo_title', 'en', false) }}</p>
                        </div>
                    @endif
                    @if($post->getTranslation('seo_title', 'th', false))
                        <div>
                            <p class="text-xs font-semibold text-on-surface/40 uppercase tracking-wider mb-1">SEO Title (TH)</p>
                            <p class="text-sm text-on-surface/70">{{ $post->getTranslation('seo_title', 'th', false) }}</p>
                        </div>
                    @endif
                    @if($post->getTranslation('seo_description', 'en', false))
                        <div>
                            <p class="text-xs font-semibold text-on-surface/40 uppercase tracking-wider mb-1">SEO Description (EN)</p>
                            <p class="text-sm text-on-surface/60">{{ $post->getTranslation('seo_description', 'en', false) }}</p>
                        </div>
                    @endif
                    @if($post->getTranslation('seo_description', 'th', false))
                        <div>
                            <p class="text-xs font-semibold text-on-surface/40 uppercase tracking-wider mb-1">SEO Description (TH)</p>
                            <p class="text-sm text-on-surface/60">{{ $post->getTranslation('seo_description', 'th', false) }}</p>
                        </div>
                    @endif
                    @if($post->meta_keywords)
                        <div>
                            <p class="text-xs font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Meta Keywords</p>
                            <p class="text-sm text-on-surface/60">{{ $post->meta_keywords }}</p>
                        </div>
                    @endif

                    @if(!$post->getTranslation('seo_title', 'en', false) && !$post->getTranslation('seo_description', 'en', false) && !$post->meta_keywords)
                        <p class="text-sm text-on-surface/40">No SEO data configured</p>
                    @endif
                </div>
            </x-admin.card>

            {{-- Version History --}}
            <x-admin.card title="Version History">
                @if($post->versions && $post->versions->count())
                    <div class="space-y-3">
                        @foreach($post->versions->take(5) as $version)
                            <div class="flex items-start gap-3">
                                <div class="w-2 h-2 rounded-full bg-primary/40 mt-1.5 flex-shrink-0"></div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs text-on-surface/70">
                                        {{ $version->created_at?->format('M d, Y h:i A') }}
                                    </p>
                                    @if($version->user)
                                        <p class="text-xs text-on-surface/40">by {{ $version->user->name }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        @if($post->versions->count() > 5)
                            <p class="text-xs text-on-surface/40">and {{ $post->versions->count() - 5 }} more...</p>
                        @endif
                    </div>
                    <div class="mt-4 pt-4 border-t border-outline/10">
                        <a href="{{ route('admin.versions.index', ['post', $post->id]) }}"
                           class="inline-flex items-center gap-1.5 text-sm font-medium text-primary hover:text-primary-dark transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            View all versions
                        </a>
                    </div>
                @else
                    <p class="text-sm text-on-surface/40">No version history available</p>
                @endif
            </x-admin.card>

            {{-- Post Details --}}
            <x-admin.card title="Details">
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-on-surface/50">Created</span>
                        <span class="text-on-surface/70 font-medium">{{ $post->created_at?->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-on-surface/50">Updated</span>
                        <span class="text-on-surface/70 font-medium">{{ $post->updated_at?->format('M d, Y') }}</span>
                    </div>
                    @if($post->published_at)
                        <div class="flex justify-between">
                            <span class="text-on-surface/50">Published</span>
                            <span class="text-on-surface/70 font-medium">{{ $post->published_at->format('M d, Y') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-on-surface/50">Slug</span>
                        <span class="text-on-surface/70 font-medium text-xs font-mono">{{ $post->slug }}</span>
                    </div>
                </div>
            </x-admin.card>

        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
        <div x-show="showDeleteModal" @click="showDeleteModal = false"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-on-surface/30 backdrop-blur-sm"></div>

        <div x-show="showDeleteModal"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
             class="relative bg-white rounded-2xl shadow-lift p-6 max-w-sm w-full mx-4 z-10">
            <div class="text-center">
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </div>
                <h3 class="text-lg font-display font-bold text-on-surface mb-2">Delete Article?</h3>
                <p class="text-sm text-on-surface/60 mb-6">This action cannot be undone. The article and all its data will be permanently removed.</p>
                <div class="flex items-center gap-3">
                    <button type="button" @click="showDeleteModal = false"
                            class="flex-1 px-4 py-2.5 rounded-xl bg-surface-low text-on-surface/70 text-sm font-semibold hover:bg-surface-high transition">
                        Cancel
                    </button>
                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full px-4 py-2.5 rounded-xl bg-red-600 text-white text-sm font-semibold hover:bg-red-700 transition">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div>
        <h1 class="text-2xl font-display font-bold text-on-surface">Dashboard</h1>
        <p class="text-sm text-on-surface/50 mt-1 font-label">Content Management Overview</p>
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-admin.stat-card :value="$publishedCount" label="Total Live Articles" color="primary">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" />
            </svg>
        </x-admin.stat-card>

        <x-admin.stat-card :value="$pendingCount" label="Pending Reviews" color="amber">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </x-admin.stat-card>

        <x-admin.stat-card :value="$scheduledCount" label="Scheduled Posts" color="blue">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
            </svg>
        </x-admin.stat-card>

        <x-admin.stat-card :value="$draftCount" label="Draft Articles" color="gray">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
        </x-admin.stat-card>
    </div>

    {{-- Two Column Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left Column: Recent Posts (8/12 = 2/3) --}}
        <div class="lg:col-span-2">
            <x-admin.card title="Recent Posts" :padding="false">
                @if($recentPosts->count())
                    <div class="divide-y divide-gray-100">
                        @foreach($recentPosts->take(5) as $post)
                            <div class="px-6 py-4 flex items-center gap-4 hover:bg-surface-low/50 transition">
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('admin.posts.edit', $post->id) }}"
                                       class="text-sm font-semibold text-on-surface hover:text-primary transition truncate block">
                                        {{ $post->title }}
                                    </a>
                                    <div class="flex items-center gap-3 mt-1.5">
                                        @if($post->category)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-label font-medium bg-primary/8 text-primary">
                                                {{ $post->category->name }}
                                            </span>
                                        @endif
                                        <x-admin.status-badge :status="$post->status" />
                                        <span class="text-xs text-on-surface/40 font-label">
                                            {{ $post->created_at->format('M d, Y') }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-shrink-0 text-right hidden sm:block">
                                    @if($post->author)
                                        <span class="text-xs text-on-surface/50 font-label">{{ $post->author->name }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="px-6 py-3 border-t border-gray-100">
                        <a href="{{ route('admin.posts.index') }}"
                           class="text-sm font-medium text-primary hover:text-primary-dark transition inline-flex items-center gap-1">
                            View All Posts
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <svg class="w-10 h-10 mx-auto text-on-surface/20 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12H9.75m3 0h3m-3-3h3m-6.75 3.75h7.5" />
                        </svg>
                        <p class="text-sm text-on-surface/40">No posts yet. Create your first article.</p>
                    </div>
                @endif
            </x-admin.card>
        </div>

        {{-- Right Column: CMS Summary + Activity --}}
        <div class="space-y-6">

            {{-- CMS Summary Card (dark green) --}}
            <div class="rounded-xl bg-gradient-to-br from-[#0d3618] to-[#0d631b] p-6 text-white shadow-ambient">
                <h3 class="text-sm font-label font-semibold uppercase tracking-wider text-white/60 mb-5">CMS Summary</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-white/70">Live Articles</span>
                        <span class="text-2xl font-display font-bold">{{ $publishedCount }}</span>
                    </div>
                    <div class="h-px bg-white/10"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-white/70">Pending Reviews</span>
                        <span class="text-2xl font-display font-bold text-amber-300">{{ $pendingCount }}</span>
                    </div>
                    <div class="h-px bg-white/10"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-white/70">Scheduled</span>
                        <span class="text-2xl font-display font-bold text-blue-300">{{ $scheduledCount }}</span>
                    </div>
                    <div class="h-px bg-white/10"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-white/70">Categories</span>
                        <span class="text-2xl font-display font-bold">{{ $categoriesCount }}</span>
                    </div>
                </div>
            </div>

            {{-- Recent Activity --}}
            <x-admin.card title="Recent Activity" :padding="false">
                @if($recentActivities->count())
                    <div class="divide-y divide-gray-50">
                        @foreach($recentActivities->take(8) as $activity)
                            @php
                                $dotColor = match(true) {
                                    str_contains(strtolower($activity->description ?? ''), 'created'),
                                    str_contains(strtolower($activity->description ?? ''), 'published') => 'bg-emerald-500',
                                    str_contains(strtolower($activity->description ?? ''), 'updated'),
                                    str_contains(strtolower($activity->description ?? ''), 'edited')    => 'bg-amber-400',
                                    str_contains(strtolower($activity->description ?? ''), 'deleted')   => 'bg-red-500',
                                    str_contains(strtolower($activity->description ?? ''), 'archived')  => 'bg-gray-400',
                                    default => 'bg-gray-300',
                                };
                            @endphp
                            <div class="px-6 py-3 flex items-start gap-3">
                                <span class="mt-1.5 flex-shrink-0 w-2 h-2 rounded-full {{ $dotColor }}"></span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm text-on-surface/80 leading-snug">{{ $activity->description }}</p>
                                    <p class="text-[11px] text-on-surface/40 font-label mt-0.5">
                                        @if($activity->admin)
                                            {{ $activity->admin->name }} &middot;
                                        @endif
                                        {{ $activity->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="px-6 py-8 text-center">
                        <p class="text-sm text-on-surface/40">No recent activity.</p>
                    </div>
                @endif
            </x-admin.card>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.posts.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary text-white text-sm font-semibold shadow-card hover:bg-primary-dark hover:shadow-lift transition-all duration-150">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            New Article
        </a>
        <a href="{{ route('admin.categories.index') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white text-on-surface text-sm font-semibold shadow-card border border-gray-100/60 hover:shadow-lift transition-all duration-150">
            <svg class="w-4 h-4 text-on-surface/50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
            </svg>
            Manage Categories
        </a>
        <a href="{{ route('admin.media.index') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white text-on-surface text-sm font-semibold shadow-card border border-gray-100/60 hover:shadow-lift transition-all duration-150">
            <svg class="w-4 h-4 text-on-surface/50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M2.25 18V6a2.25 2.25 0 012.25-2.25h15A2.25 2.25 0 0121.75 6v12A2.25 2.25 0 0119.5 20.25H4.5A2.25 2.25 0 012.25 18z" />
            </svg>
            Media Library
        </a>
    </div>

</div>
@endsection

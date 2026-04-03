@extends('admin.layouts.app')

@section('title', 'Tags')

@section('content')
<div>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-display font-bold text-on-surface">Tags</h2>
            <p class="mt-1 text-sm text-on-surface/50">Manage content tags</p>
        </div>
        <a href="{{ route('admin.tags.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Add Tag
        </a>
    </div>

    {{-- Inline Quick Add & Search --}}
    <div class="bg-surface-lowest rounded-xl shadow-card border border-outline/10 p-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">

            {{-- Quick Add --}}
            <form method="POST" action="{{ route('admin.tags.store') }}" class="flex items-center gap-2 flex-1">
                @csrf
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-primary/50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.941 3.53L3.53 7.94a2.25 2.25 0 000 3.182l8.485 8.485a2.25 2.25 0 003.182 0l4.41-4.41a2.25 2.25 0 000-3.182L11.12 3.53a2.25 2.25 0 00-3.182 0z"/></svg>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Quick add tag..."
                           class="pl-9 pr-3 py-2 w-full bg-surface-low rounded-lg text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition @error('name') ring-2 ring-red-400 @enderror"
                           required>
                </div>
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-medium hover:bg-primary/90 transition-colors flex-shrink-0">
                    Add
                </button>
            </form>

            {{-- Search --}}
            <form method="GET" action="{{ route('admin.tags.index') }}" class="flex items-center gap-2 flex-1">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-on-surface/40" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search tags..."
                           class="pl-9 pr-3 py-2 w-full bg-surface-low rounded-lg text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </div>
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-primary/10 text-primary text-sm font-medium hover:bg-primary/20 transition-colors flex-shrink-0">
                    Search
                </button>
            </form>
        </div>
        @error('name')
            <p class="mt-2 text-xs text-red-600 flex items-center gap-1">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                {{ $message }}
            </p>
        @enderror
    </div>

    @if($tags->count())
        {{-- Tags Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($tags as $tag)
                <div class="bg-surface-lowest rounded-xl shadow-card border border-outline/10 p-4 hover:shadow-ambient transition-shadow group">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('admin.tags.edit', $tag) }}"
                               class="text-sm font-semibold text-on-surface hover:text-primary transition-colors block truncate">
                                {{ $tag->name }}
                            </a>
                            <p class="text-xs text-on-surface/40 mt-1">
                                <code class="bg-surface-low px-1.5 py-0.5 rounded">{{ $tag->slug }}</code>
                            </p>
                        </div>
                        <span class="inline-flex items-center justify-center min-w-[28px] px-2 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary flex-shrink-0">
                            {{ $tag->posts_count ?? 0 }}
                        </span>
                    </div>
                    <div class="flex items-center gap-1 mt-3 pt-3 border-t border-outline/10">
                        <a href="{{ route('admin.tags.edit', $tag) }}"
                           class="p-1.5 rounded-lg text-on-surface/40 hover:text-primary hover:bg-primary/5 transition-colors" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" onsubmit="return confirm('Delete this tag?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="p-1.5 rounded-lg text-on-surface/40 hover:text-red-600 hover:bg-red-50 transition-colors" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $tags->withQueryString()->links('pagination::tailwind') }}
        </div>

    @else
        {{-- Empty State --}}
        <div class="flex flex-col items-center justify-center py-24">
            <div class="w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center mb-5">
                <svg class="w-10 h-10 text-primary/40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
                </svg>
            </div>
            <h3 class="text-lg font-display font-bold text-on-surface mb-1">No tags yet</h3>
            <p class="text-sm text-on-surface/50 mb-6">Use the quick add form above or create your first tag</p>
            <a href="{{ route('admin.tags.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Create your first tag
            </a>
        </div>
    @endif

</div>
@endsection

@extends('admin.layouts.app')

@section('title', 'Categories')

@section('content')
<div>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-display font-bold text-on-surface">Categories</h2>
            <p class="mt-1 text-sm text-on-surface/50">Manage content categories</p>
        </div>
        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Add Category
        </a>
    </div>

    {{-- Search Bar --}}
    <div class="bg-surface-lowest rounded-xl shadow-card border border-outline/10 p-4 mb-6">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="flex items-center gap-4">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-on-surface/40" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search categories..."
                       class="pl-9 pr-3 py-2 w-full bg-surface-low rounded-lg text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
            </div>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-primary/10 text-primary text-sm font-medium hover:bg-primary/20 transition-colors">
                Search
            </button>
        </form>
    </div>

    @if($categories->count())
        {{-- Table --}}
        <div class="bg-surface-lowest rounded-xl shadow-card border border-outline/10 overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-surface-low/50 border-b border-outline/10">
                    <tr>
                        <th class="px-4 py-3 font-semibold text-on-surface/50 text-xs uppercase tracking-wider">Name (EN)</th>
                        <th class="px-4 py-3 font-semibold text-on-surface/50 text-xs uppercase tracking-wider">Slug</th>
                        <th class="px-4 py-3 font-semibold text-on-surface/50 text-xs uppercase tracking-wider text-center">Posts</th>
                        <th class="px-4 py-3 font-semibold text-on-surface/50 text-xs uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 font-semibold text-on-surface/50 text-xs uppercase tracking-wider text-center">Sort Order</th>
                        <th class="px-4 py-3 font-semibold text-on-surface/50 text-xs uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline/5">
                    @foreach($categories as $category)
                        <tr class="hover:bg-surface-low/30 transition-colors">
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="font-medium text-on-surface hover:text-primary transition-colors">
                                    {{ $category->getTranslation('name', 'en', false) }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-on-surface/60">
                                <code class="text-xs bg-surface-low px-2 py-0.5 rounded">{{ $category->slug }}</code>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center justify-center min-w-[28px] px-2 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                    {{ $category->posts_count ?? 0 }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <x-admin.status-badge :status="$category->status ?? 'active'" />
                            </td>
                            <td class="px-4 py-3 text-center text-on-surface/60">
                                {{ $category->sort_order ?? 0 }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="p-1.5 rounded-lg text-on-surface/40 hover:text-primary hover:bg-primary/5 transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?')">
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
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $categories->withQueryString()->links('pagination::tailwind') }}
        </div>

    @else
        {{-- Empty State --}}
        <div class="flex flex-col items-center justify-center py-24">
            <div class="w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center mb-5">
                <svg class="w-10 h-10 text-primary/40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/>
                </svg>
            </div>
            <h3 class="text-lg font-display font-bold text-on-surface mb-1">No categories yet</h3>
            <p class="text-sm text-on-surface/50 mb-6">Create your first category to organize content</p>
            <a href="{{ route('admin.categories.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Create your first category
            </a>
        </div>
    @endif

</div>
@endsection

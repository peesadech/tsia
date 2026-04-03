@extends('admin.layouts.app')

@section('title', 'CMS')

@section('content')
<div x-data="{
    view: '{{ request('view', 'grid') }}',
    selectedPosts: [],
    togglePost(id) {
        const idx = this.selectedPosts.indexOf(id);
        if (idx > -1) { this.selectedPosts.splice(idx, 1); } else { this.selectedPosts.push(id); }
    },
    isSelected(id) { return this.selectedPosts.includes(id); },
    toggleAll(ids) {
        if (this.selectedPosts.length === ids.length) { this.selectedPosts = []; } else { this.selectedPosts = [...ids]; }
    },
    get hasSelection() { return this.selectedPosts.length > 0; }
}">

    {{-- Page Header --}}
    <div class="mb-6">
        <h2 class="text-2xl font-display font-bold text-on-surface">CMS</h2>
        <p class="mt-1 text-sm text-on-surface/50">Manage all content and articles</p>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-surface-lowest rounded-xl shadow-card border border-outline/10 p-4 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center gap-4">

            {{-- Category tabs --}}
            <div class="flex-1 flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.posts.index', request()->except(['category', 'page'])) }}"
                   class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold transition-colors
                          {{ !request('category') ? 'bg-primary text-white' : 'bg-surface-low text-on-surface/60 hover:bg-surface-high' }}">
                    All Articles
                    <span class="ml-1.5 text-[10px] opacity-70">({{ $posts->total() }})</span>
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('admin.posts.index', array_merge(request()->except('page'), ['category' => $cat->id])) }}"
                       class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold transition-colors
                              {{ request('category') == $cat->id ? 'bg-primary text-white' : 'bg-surface-low text-on-surface/60 hover:bg-surface-high' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            {{-- Right controls --}}
            <div class="flex items-center gap-3 flex-shrink-0">

                {{-- Search --}}
                <form method="GET" action="{{ route('admin.posts.index') }}" class="relative">
                    @foreach(request()->except(['search', 'page']) as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-on-surface/40" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles..."
                           class="pl-9 pr-3 py-1.5 w-44 bg-surface-low rounded-lg text-xs text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </form>

                {{-- Status filter --}}
                <form method="GET" action="{{ route('admin.posts.index') }}" id="statusForm">
                    @foreach(request()->except(['status', 'page']) as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                    <select name="status" onchange="document.getElementById('statusForm').submit()"
                            class="px-3 py-1.5 bg-surface-low rounded-lg text-xs text-on-surface/70 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer">
                        <option value="">All Status</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                    </select>
                </form>

                {{-- Author filter --}}
                <form method="GET" action="{{ route('admin.posts.index') }}" id="authorForm">
                    @foreach(request()->except(['author', 'page']) as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                    <select name="author" onchange="document.getElementById('authorForm').submit()"
                            class="px-3 py-1.5 bg-surface-low rounded-lg text-xs text-on-surface/70 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer">
                        <option value="">All Authors</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" {{ request('author') == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                        @endforeach
                    </select>
                </form>

                {{-- Sort dropdown --}}
                <form method="GET" action="{{ route('admin.posts.index') }}" id="sortForm">
                    @foreach(request()->except(['sort', 'page']) as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                    <select name="sort" onchange="document.getElementById('sortForm').submit()"
                            class="px-3 py-1.5 bg-surface-low rounded-lg text-xs text-on-surface/70 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer">
                        <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Sort: Newest First</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Sort: Oldest First</option>
                        <option value="published" {{ request('sort') === 'published' ? 'selected' : '' }}>Sort: Published</option>
                    </select>
                </form>

                {{-- View toggle --}}
                <div class="flex items-center bg-surface-low rounded-lg p-0.5">
                    <button @click="view = 'grid'" :class="view === 'grid' ? 'bg-white shadow-sm text-primary' : 'text-on-surface/40 hover:text-on-surface/60'"
                            class="p-1.5 rounded-md transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                    </button>
                    <button @click="view = 'list'" :class="view === 'list' ? 'bg-white shadow-sm text-primary' : 'text-on-surface/40 hover:text-on-surface/60'"
                            class="p-1.5 rounded-md transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if($posts->count())
        {{-- Grid View --}}
        <div x-show="view === 'grid'" x-cloak class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($posts as $post)
                <div class="relative">
                    {{-- Checkbox overlay --}}
                    <label class="absolute top-3 left-3 z-10 cursor-pointer"
                           @click.stop>
                        <input type="checkbox"
                               :checked="isSelected({{ $post->id }})"
                               @change="togglePost({{ $post->id }})"
                               class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary/30 cursor-pointer">
                    </label>
                    <x-admin.post-card :post="$post" />
                </div>
            @endforeach
        </div>

        {{-- List / Table View --}}
        <div x-show="view === 'list'" x-cloak>
            <div class="bg-surface-lowest rounded-xl shadow-card border border-outline/10 overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-surface-low/50 border-b border-outline/10">
                        <tr>
                            <th class="px-4 py-3 w-10">
                                <input type="checkbox"
                                       @change="toggleAll([{{ $posts->pluck('id')->implode(',') }}])"
                                       :checked="selectedPosts.length === {{ $posts->count() }} && selectedPosts.length > 0"
                                       class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary/30 cursor-pointer">
                            </th>
                            <th class="px-4 py-3 font-semibold text-on-surface/50 text-xs uppercase tracking-wider">Image</th>
                            <th class="px-4 py-3 font-semibold text-on-surface/50 text-xs uppercase tracking-wider">Title</th>
                            <th class="px-4 py-3 font-semibold text-on-surface/50 text-xs uppercase tracking-wider">Category</th>
                            <th class="px-4 py-3 font-semibold text-on-surface/50 text-xs uppercase tracking-wider">Author</th>
                            <th class="px-4 py-3 font-semibold text-on-surface/50 text-xs uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 font-semibold text-on-surface/50 text-xs uppercase tracking-wider">Date</th>
                            <th class="px-4 py-3 font-semibold text-on-surface/50 text-xs uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline/5">
                        @foreach($posts as $post)
                            <tr class="hover:bg-surface-low/30 transition-colors">
                                <td class="px-4 py-3">
                                    <input type="checkbox"
                                           :checked="isSelected({{ $post->id }})"
                                           @change="togglePost({{ $post->id }})"
                                           class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary/30 cursor-pointer">
                                </td>
                                <td class="px-4 py-3">
                                    @if($post->featured_image)
                                        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}"
                                             class="w-14 h-10 rounded-lg object-cover">
                                    @else
                                        <div class="w-14 h-10 rounded-lg bg-surface-low flex items-center justify-center">
                                            <svg class="w-5 h-5 text-on-surface/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="font-medium text-on-surface hover:text-primary transition-colors line-clamp-1">
                                        {{ $post->title }}
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    @if($post->category)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                            {{ $post->category->name }}
                                        </span>
                                    @else
                                        <span class="text-on-surface/30 text-xs">--</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($post->author)
                                        <div class="flex items-center gap-2">
                                            @if($post->author->avatar)
                                                <img src="{{ asset('storage/' . $post->author->avatar) }}" alt="" class="w-6 h-6 rounded-full object-cover">
                                            @else
                                                <span class="w-6 h-6 rounded-full bg-primary/10 text-primary text-[10px] font-bold flex items-center justify-center">
                                                    {{ strtoupper(substr($post->author->name, 0, 1)) }}
                                                </span>
                                            @endif
                                            <span class="text-xs text-on-surface/60">{{ $post->author->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-on-surface/30 text-xs">--</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <x-admin.status-badge :status="$post->status ?? 'draft'" />
                                </td>
                                <td class="px-4 py-3 text-xs text-on-surface/50 whitespace-nowrap">
                                    {{ $post->created_at?->format('M d, Y') }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-1">
                                        <a href="{{ route('admin.posts.edit', $post) }}"
                                           class="p-1.5 rounded-lg text-on-surface/40 hover:text-primary hover:bg-primary/5 transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?')">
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
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $posts->withQueryString()->links('pagination::tailwind') }}
        </div>

    @else
        {{-- Empty State --}}
        <div class="flex flex-col items-center justify-center py-24">
            <div class="w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center mb-5">
                <svg class="w-10 h-10 text-primary/40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z"/>
                </svg>
            </div>
            <h3 class="text-lg font-display font-bold text-on-surface mb-1">No articles yet</h3>
            <p class="text-sm text-on-surface/50 mb-6">Create your first article to get started</p>
            <a href="{{ route('admin.posts.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Create your first article
            </a>
        </div>
    @endif

    {{-- Bulk Actions Bar --}}
    <div x-show="hasSelection" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         class="fixed bottom-6 left-1/2 -translate-x-1/2 lg:left-[calc(50%+130px)] z-40">
        <div class="flex items-center gap-3 bg-on-surface text-white rounded-2xl shadow-lift px-5 py-3">
            <span class="text-sm font-medium" x-text="selectedPosts.length + ' selected'"></span>
            <div class="w-px h-5 bg-white/20"></div>

            <form method="POST" action="{{ route('admin.posts.bulk-action') }}" id="bulkForm">
                @csrf
                <template x-for="id in selectedPosts" :key="id">
                    <input type="hidden" name="ids[]" :value="id">
                </template>

                <div class="flex items-center gap-2">
                    <button type="submit" name="action" value="publish"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-semibold transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Publish
                    </button>
                    <button type="submit" name="action" value="draft"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/20 hover:bg-white/30 text-white text-xs font-semibold transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        Draft
                    </button>
                    <button type="submit" name="action" value="delete"
                            onclick="return confirm('Are you sure you want to delete the selected posts?')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-500 hover:bg-red-600 text-white text-xs font-semibold transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Delete
                    </button>
                </div>
            </form>

            <button @click="selectedPosts = []" class="p-1.5 rounded-lg hover:bg-white/20 transition-colors ml-1" title="Clear selection">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Floating Action Button --}}
    <a href="{{ route('admin.posts.create') }}"
       class="fixed bottom-6 right-6 z-30 w-14 h-14 rounded-full bg-gradient-to-br from-primary to-primary-container text-white shadow-lift hover:shadow-ambient hover:scale-110 transition-all duration-200 flex items-center justify-center group">
        <svg class="w-6 h-6 group-hover:rotate-90 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
    </a>

</div>
@endsection

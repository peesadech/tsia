@props(['post'])

@php
    $statusColors = [
        'published' => 'bg-emerald-100 text-emerald-800',
        'scheduled' => 'bg-blue-100 text-blue-800',
        'draft'     => 'bg-gray-100 text-gray-600',
    ];
    $statusClass = $statusColors[$post->status ?? 'draft'] ?? 'bg-gray-100 text-gray-600';
@endphp

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 overflow-hidden group hover:shadow-md transition-shadow duration-200']) }}>
    {{-- Image area --}}
    <div class="relative aspect-[16/10] bg-gray-100 overflow-hidden">
        @if($post->featured_image)
            <img
                src="{{ asset('storage/' . $post->featured_image) }}"
                alt="{{ $post->title }}"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
            />
        @else
            <div class="w-full h-full flex items-center justify-center bg-[#f4faff]">
                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        @endif

        {{-- Status badge (top-right) --}}
        <span class="absolute top-2.5 right-2.5 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium tracking-wide {{ $statusClass }}">
            {{ ucfirst($post->status ?? 'draft') }}
        </span>

        {{-- Category badge (bottom-left) --}}
        @if($post->category)
            <span class="absolute bottom-2.5 left-2.5 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#0d631b] text-white">
                {{ $post->category->name }}
            </span>
        @endif
    </div>

    {{-- Content --}}
    <div class="p-4">
        {{-- Date --}}
        <time class="text-xs text-gray-400" datetime="{{ $post->created_at?->toDateString() }}">
            {{ $post->created_at?->format('M d, Y') }}
        </time>

        {{-- Title --}}
        <h3 class="mt-1.5 text-sm font-semibold text-gray-900 line-clamp-2 leading-snug">
            <a href="{{ route('admin.posts.edit', $post) }}" class="hover:text-[#0d631b] transition-colors">
                {{ $post->title }}
            </a>
        </h3>

        {{-- Author & actions --}}
        <div class="mt-3 flex items-center justify-between">
            {{-- Author --}}
            <div class="flex items-center gap-2 min-w-0">
                @if($post->author)
                    @if($post->author->avatar)
                        <img src="{{ asset('storage/' . $post->author->avatar) }}" alt="{{ $post->author->name }}" class="w-6 h-6 rounded-full object-cover flex-shrink-0"/>
                    @else
                        <span class="w-6 h-6 rounded-full bg-[#0d631b]/10 text-[#0d631b] text-[10px] font-bold flex items-center justify-center flex-shrink-0">
                            {{ strtoupper(substr($post->author->name ?? '', 0, 1)) }}
                        </span>
                    @endif
                    <span class="text-xs text-gray-500 truncate">{{ $post->author->name }}</span>
                @endif
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-1 flex-shrink-0">
                <a href="{{ route('admin.posts.edit', $post) }}" class="p-1.5 rounded-lg text-gray-400 hover:text-[#0d631b] hover:bg-[#0d631b]/5 transition-colors" title="Edit">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </a>

                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Delete">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

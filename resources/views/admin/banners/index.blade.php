@extends('admin.layouts.app')

@section('title', 'Slider Management')

@section('content')
<div x-data="sliderManager()" x-cloak>
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-display font-bold text-on-surface">Slider Management</h2>
            <p class="mt-1 text-sm text-on-surface/50">Manage homepage banner slides. Drag to reorder.</p>
        </div>
        <a href="{{ route('admin.banners.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Add Slide
        </a>
    </div>

    {{-- Slides List --}}
    <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-base font-semibold text-on-surface">All Slides ({{ $banners->total() }})</h3>
        </div>

        @if($banners->count() > 0)
            <div id="sortable-list">
                @foreach($banners as $banner)
                    <div class="group flex items-center gap-4 px-6 py-4 border-b border-gray-50 last:border-b-0 hover:bg-surface-low/30 transition-colors"
                         data-id="{{ $banner->id }}">
                        {{-- Drag --}}
                        <div class="cursor-grab active:cursor-grabbing drag-handle text-on-surface/20 hover:text-on-surface/50 transition hidden md:block flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                        </div>

                        {{-- Image Preview --}}
                        <div class="w-32 h-18 rounded-lg overflow-hidden bg-surface-low flex-shrink-0">
                            @if($banner->desktop_image)
                                <img src="{{ asset('storage/' . $banner->desktop_image) }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-on-surface/20 text-xs">No Image</div>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-on-surface truncate">{{ $banner->title ?: '(No title)' }}</p>
                            @if($banner->subtitle)
                                <p class="text-xs text-on-surface/50 mt-0.5 truncate">{{ $banner->subtitle }}</p>
                            @endif
                            @if($banner->button_text && $banner->button_link)
                                <p class="text-[10px] text-primary/60 mt-1">{{ $banner->button_text }} &rarr; {{ Str::limit($banner->button_link, 40) }}</p>
                            @endif
                        </div>

                        {{-- Sort Order --}}
                        <span class="text-xs text-on-surface/30 font-mono hidden sm:block">#{{ $banner->sort_order }}</span>

                        {{-- Toggle --}}
                        <button type="button"
                                @click="toggleSlide({{ $banner->id }}, $event)"
                                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary/20 focus:ring-offset-2 {{ $banner->status ? 'bg-primary' : 'bg-gray-200' }}"
                                role="switch">
                            <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $banner->status ? 'translate-x-5' : 'translate-x-0' }}"></span>
                        </button>

                        {{-- Actions --}}
                        <div class="flex items-center gap-1 flex-shrink-0">
                            <a href="{{ route('admin.banners.edit', $banner) }}" class="p-2 rounded-lg text-on-surface/40 hover:text-primary hover:bg-primary/10 transition" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                            </a>
                            <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST"
                                  x-data @submit.prevent="if(confirm('Delete this slide?')) $el.submit()">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg text-on-surface/40 hover:text-red-600 hover:bg-red-50 transition" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($banners->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">{{ $banners->links() }}</div>
            @endif
        @else
            <div class="px-6 py-16 text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-surface-low flex items-center justify-center">
                    <svg class="w-8 h-8 text-on-surface/20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v13.5A1.5 1.5 0 003.75 21z"/></svg>
                </div>
                <h3 class="text-base font-semibold text-on-surface mb-1">No slides yet</h3>
                <p class="text-sm text-on-surface/50 mb-6">Add your first banner slide for the homepage.</p>
                <a href="{{ route('admin.banners.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Add First Slide
                </a>
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script>
function sliderManager() {
    return {
        init() {
            const el = document.getElementById('sortable-list');
            if (el) {
                new Sortable(el, {
                    handle: '.drag-handle',
                    animation: 150,
                    ghostClass: 'opacity-30',
                    onEnd: () => {
                        const items = [...el.querySelectorAll('[data-id]')].map(el => el.dataset.id);
                        fetch('{{ route("admin.banners.reorder") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ items }),
                        });
                    },
                });
            }
        },
        toggleSlide(id, event) {
            const btn = event.currentTarget;
            fetch(`/admin/banners/${id}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const span = btn.querySelector('span');
                    if (data.status) {
                        btn.classList.remove('bg-gray-200'); btn.classList.add('bg-primary');
                        span.classList.remove('translate-x-0'); span.classList.add('translate-x-5');
                    } else {
                        btn.classList.remove('bg-primary'); btn.classList.add('bg-gray-200');
                        span.classList.remove('translate-x-5'); span.classList.add('translate-x-0');
                    }
                }
            });
        },
    }
}
</script>
@endsection

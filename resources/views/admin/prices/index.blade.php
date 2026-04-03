@extends('admin.layouts.app')

@section('title', 'Price Management')

@section('content')
<div x-data="priceManager()" x-cloak>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-display font-bold text-on-surface">Price Management</h2>
            <p class="mt-1 text-sm text-on-surface/50">Manage equipment benchmarks and live energy market values.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.price-categories.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-sm font-medium text-on-surface hover:bg-surface-low transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                Categories
            </a>
            <a href="{{ route('admin.prices.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add Product
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">

        {{-- Main Content (Left 3 cols) --}}
        <div class="xl:col-span-3 space-y-6">

            {{-- Filters --}}
            <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 p-4">
                <form method="GET" action="{{ route('admin.prices.index') }}" class="flex flex-wrap items-center gap-3">
                    {{-- Search --}}
                    <div class="relative flex-1 min-w-[200px]">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-on-surface/30" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
                               class="w-full pl-10 pr-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </div>

                    {{-- Category filter --}}
                    <select name="category" class="px-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>

                    {{-- Status filter --}}
                    <select name="status" class="px-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>

                    <button type="submit" class="px-4 py-2 bg-primary/10 text-primary rounded-xl text-sm font-semibold hover:bg-primary/20 transition">Filter</button>
                    @if(request()->hasAny(['search', 'category', 'status']))
                        <a href="{{ route('admin.prices.index') }}" class="px-3 py-2 text-sm text-on-surface/50 hover:text-on-surface transition">Clear</a>
                    @endif
                </form>
            </div>

            {{-- Equipment Benchmarks Card --}}
            <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center">
                            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6z"/></svg>
                        </div>
                        <h3 class="text-base font-semibold text-on-surface">Equipment Benchmarks</h3>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                        LIVE ENERGY STATUS
                    </span>
                </div>

                @if($items->count() > 0)
                    {{-- Table Header --}}
                    <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-3 text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider border-b border-gray-50">
                        <div class="col-span-1"></div>
                        <div class="col-span-4">Component / Category</div>
                        <div class="col-span-2 text-right">Min Price (THB)</div>
                        <div class="col-span-2 text-right">Max Price (THB)</div>
                        <div class="col-span-1 text-center">Live Status</div>
                        <div class="col-span-2 text-right">Actions</div>
                    </div>

                    {{-- Items List --}}
                    <div id="sortable-list">
                        @foreach($items as $item)
                            <div class="group grid grid-cols-1 md:grid-cols-12 gap-4 items-center px-6 py-4 border-b border-gray-50 last:border-b-0 hover:bg-surface-low/30 transition-colors"
                                 data-id="{{ $item->id }}">
                                {{-- Drag + Image --}}
                                <div class="col-span-1 flex items-center gap-2">
                                    <div class="cursor-grab active:cursor-grabbing drag-handle text-on-surface/20 hover:text-on-surface/50 transition hidden md:block">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                                    </div>
                                    <div class="w-10 h-10 rounded-lg bg-surface-low flex items-center justify-center overflow-hidden flex-shrink-0">
                                        @if($item->image)
                                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-5 h-5 text-on-surface/20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v13.5A1.5 1.5 0 003.75 21z"/></svg>
                                        @endif
                                    </div>
                                </div>

                                {{-- Name & Description --}}
                                <div class="col-span-4">
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-semibold text-on-surface">{{ $item->name }}</p>
                                        @if($item->badge_text)
                                            <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-700">{{ $item->badge_text }}</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-on-surface/50 mt-0.5">
                                        {{ $item->short_description ?? '' }}
                                        @if($item->category)
                                            <span class="text-primary/60">· {{ $item->category->name }}</span>
                                        @endif
                                    </p>
                                </div>

                                {{-- Min Price --}}
                                <div class="col-span-2 text-right">
                                    <span class="text-sm font-medium text-on-surface tabular-nums">{{ number_format($item->min_price, 2) }}</span>
                                </div>

                                {{-- Max Price --}}
                                <div class="col-span-2 text-right">
                                    <span class="text-sm font-medium text-on-surface tabular-nums">{{ $item->max_price ? number_format($item->max_price, 2) : '—' }}</span>
                                </div>

                                {{-- Toggle --}}
                                <div class="col-span-1 flex justify-center">
                                    <button type="button"
                                            @click="toggleItem({{ $item->id }}, $event)"
                                            class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary/20 focus:ring-offset-2 {{ $item->is_active ? 'bg-primary' : 'bg-gray-200' }}"
                                            role="switch"
                                            :aria-checked="{{ $item->is_active ? 'true' : 'false' }}">
                                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $item->is_active ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                    </button>
                                </div>

                                {{-- Actions --}}
                                <div class="col-span-2 flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.prices.edit', $item) }}"
                                       class="p-2 rounded-lg text-on-surface/40 hover:text-primary hover:bg-primary/10 transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                    </a>
                                    <form action="{{ route('admin.prices.destroy', $item) }}" method="POST"
                                          x-data
                                          @submit.prevent="if (confirm('Delete \"{{ addslashes($item->name) }}\"? This action cannot be undone.')) $el.submit()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="p-2 rounded-lg text-on-surface/40 hover:text-red-600 hover:bg-red-50 transition" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    {{-- Empty State --}}
                    <div class="px-6 py-16 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-surface-low flex items-center justify-center">
                            <svg class="w-8 h-8 text-on-surface/20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
                        </div>
                        <h3 class="text-base font-semibold text-on-surface mb-1">No products yet</h3>
                        <p class="text-sm text-on-surface/50 mb-6">Get started by adding your first product to the price list.</p>
                        <a href="{{ route('admin.prices.create') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Add First Product
                        </a>
                    </div>
                @endif
            </div>

            {{-- Audit Logs --}}
            @if($recentLogs->count() > 0)
                <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-on-surface/40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <h3 class="text-base font-semibold text-on-surface">Benchmark Audit Logs</h3>
                        </div>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @foreach($recentLogs as $log)
                            <div class="px-6 py-3 flex items-center gap-3">
                                @php
                                    $tagColor = match($log->type) {
                                        'created' => 'bg-emerald-100 text-emerald-700',
                                        'updated' => 'bg-blue-100 text-blue-700',
                                        'deleted' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-600',
                                    };
                                @endphp
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $tagColor }}">{{ $log->type }}</span>
                                <span class="text-sm text-on-surface flex-1">{{ $log->description }}</span>
                                <span class="text-xs text-on-surface/40">{{ $log->created_at->format('M d, H:i') }}</span>
                                @if($log->admin)
                                    <span class="text-xs text-on-surface/50">{{ $log->admin->name }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Right Sidebar (1 col) --}}
        <div class="xl:col-span-1 space-y-6">

            {{-- Homepage Live Preview --}}
            <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 overflow-hidden">
                <div class="px-5 py-4 bg-gradient-to-r from-gray-800 to-gray-900 flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-white">Homepage Live Preview</h4>
                    <a href="{{ route('prices', ['locale' => 'en']) }}" target="_blank" class="text-white/60 hover:text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                    </a>
                </div>
                <div class="p-4 space-y-3">
                    @php
                        $previewItems = $items->where('is_active', true)->take(4);
                    @endphp
                    @forelse($previewItems as $pItem)
                        <div class="flex items-center justify-between py-1">
                            <span class="text-xs text-on-surface/70 truncate mr-2">{{ $pItem->name }}</span>
                            <span class="text-xs font-semibold text-primary whitespace-nowrap">฿{{ number_format($pItem->min_price, 0) }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-on-surface/40 text-center py-4">No active items</p>
                    @endforelse
                    <p class="text-[10px] text-on-surface/30 text-center italic pt-2 border-t border-gray-100">Prices reflected on the public portal.</p>
                </div>
            </div>

            {{-- Summary Stats --}}
            <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 p-5 space-y-4">
                <h4 class="text-sm font-semibold text-on-surface">Summary</h4>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-on-surface/50">Active Products</span>
                        <span class="text-sm font-bold text-emerald-600">{{ $totalActive }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-on-surface/50">Categories</span>
                        <span class="text-sm font-bold text-on-surface">{{ $totalCategories }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-on-surface/50">Total Products</span>
                        <span class="text-sm font-bold text-on-surface">{{ $items->count() }}</span>
                    </div>
                    @if($lastUpdated)
                        <div class="pt-3 border-t border-gray-100">
                            <p class="text-[10px] text-on-surface/40 uppercase tracking-wider font-label font-semibold mb-1">Last Updated</p>
                            <p class="text-xs text-on-surface/70">{{ $lastUpdated->name }}</p>
                            <p class="text-[10px] text-on-surface/40">{{ $lastUpdated->updated_at->diffForHumans() }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 p-5 space-y-3">
                <h4 class="text-sm font-semibold text-on-surface">Quick Actions</h4>
                <a href="{{ route('admin.prices.create') }}" class="flex items-center gap-2 text-sm text-primary hover:text-primary-dark transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Add New Product
                </a>
                <a href="{{ route('admin.price-categories.index') }}" class="flex items-center gap-2 text-sm text-primary hover:text-primary-dark transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/></svg>
                    Manage Categories
                </a>
                <a href="{{ route('prices', ['locale' => 'en']) }}" target="_blank" class="flex items-center gap-2 text-sm text-primary hover:text-primary-dark transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    View Public Page
                </a>
            </div>
        </div>

    </div>
</div>

{{-- SortableJS CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script>
function priceManager() {
    return {
        init() {
            const el = document.getElementById('sortable-list');
            if (el) {
                new Sortable(el, {
                    handle: '.drag-handle',
                    animation: 150,
                    ghostClass: 'opacity-30',
                    onEnd: (evt) => {
                        const items = [...el.querySelectorAll('[data-id]')].map(el => el.dataset.id);
                        fetch('{{ route("admin.prices.reorder") }}', {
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
        toggleItem(id, event) {
            const btn = event.currentTarget;
            fetch(`/admin/prices/${id}/toggle`, {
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
                    if (data.is_active) {
                        btn.classList.remove('bg-gray-200');
                        btn.classList.add('bg-primary');
                        span.classList.remove('translate-x-0');
                        span.classList.add('translate-x-5');
                    } else {
                        btn.classList.remove('bg-primary');
                        btn.classList.add('bg-gray-200');
                        span.classList.remove('translate-x-5');
                        span.classList.add('translate-x-0');
                    }
                }
            });
        },
    }
}
</script>
@endsection

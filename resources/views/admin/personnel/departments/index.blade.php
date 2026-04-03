@extends('admin.layouts.app')

@section('title', 'Departments')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-display font-bold text-on-surface">Departments</h2>
            <p class="mt-1 text-sm text-on-surface/50">Organize personnel into departments or groups.</p>
        </div>
        <a href="{{ route('admin.personnel.index') }}" class="text-sm text-on-surface/50 hover:text-on-surface transition">
            &larr; Back to Personnel
        </a>
    </div>

    {{-- Add Department Form --}}
    <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 mb-6" x-data="{ open: false }">
        <div class="px-6 py-4 flex items-center justify-between cursor-pointer" @click="open = !open">
            <h3 class="text-base font-semibold text-on-surface">Add New Department</h3>
            <svg class="w-5 h-5 text-on-surface/40 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
        </div>
        <div x-show="open" x-collapse x-cloak class="px-6 pb-5 border-t border-gray-100 pt-4">
            <form method="POST" action="{{ route('admin.departments.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-admin.form-group label="Department Name" name="name" required>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Board of Directors" required
                               class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </x-admin.form-group>

                    <x-admin.form-group label="Slug" name="slug">
                        <input type="text" name="slug" value="{{ old('slug') }}" placeholder="Auto-generated"
                               class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </x-admin.form-group>
                </div>

                <x-admin.form-group label="Description" name="description">
                    <input type="text" name="description" value="{{ old('description') }}" placeholder="Short description (optional)"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" checked
                           class="w-4 h-4 text-primary bg-surface-low border-gray-300 rounded focus:ring-primary/20">
                    <span class="text-sm text-on-surface">Active</span>
                </label>

                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Add Department
                </button>
            </form>
        </div>
    </div>

    {{-- Departments List --}}
    <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-base font-semibold text-on-surface">All Departments ({{ $departments->count() }})</h3>
        </div>

        @if($departments->count() > 0)
            <div id="department-sortable">
                @foreach($departments as $dept)
                    <div class="px-6 py-4 border-b border-gray-50 last:border-b-0 hover:bg-surface-low/30 transition-colors"
                         data-id="{{ $dept->id }}"
                         x-data="{ editing: false }">

                        {{-- View Mode --}}
                        <div x-show="!editing" class="flex items-center gap-4">
                            <div class="cursor-grab active:cursor-grabbing drag-handle text-on-surface/20 hover:text-on-surface/50 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-semibold text-on-surface">{{ $dept->name }}</p>
                                    <x-admin.status-badge :status="$dept->is_active ? 'active' : 'inactive'" />
                                    <span class="text-xs text-on-surface/40 bg-surface-low px-2 py-0.5 rounded-full">{{ $dept->personnel_count }} members</span>
                                </div>
                                @if($dept->description)
                                    <p class="text-xs text-on-surface/50 mt-0.5">{{ $dept->description }}</p>
                                @endif
                            </div>
                            <div class="flex items-center gap-1">
                                <button @click="editing = true" class="p-2 rounded-lg text-on-surface/40 hover:text-primary hover:bg-primary/10 transition" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                </button>
                                @if($dept->personnel_count === 0)
                                    <form action="{{ route('admin.departments.destroy', $dept) }}" method="POST"
                                          x-data @submit.prevent="if (confirm('Delete department &quot;{{ addslashes($dept->name) }}&quot;?')) $el.submit()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg text-on-surface/40 hover:text-red-600 hover:bg-red-50 transition" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        {{-- Edit Mode --}}
                        <div x-show="editing" x-cloak>
                            <form method="POST" action="{{ route('admin.departments.update', $dept) }}" class="space-y-3">
                                @csrf
                                @method('PUT')
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <input type="text" name="name" value="{{ $dept->name }}" required
                                           class="w-full px-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                                    <input type="text" name="slug" value="{{ $dept->slug }}"
                                           class="w-full px-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                                </div>
                                <input type="text" name="description" value="{{ $dept->description }}" placeholder="Description"
                                       class="w-full px-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                                <div class="flex items-center gap-3">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="hidden" name="is_active" value="0">
                                        <input type="checkbox" name="is_active" value="1" {{ $dept->is_active ? 'checked' : '' }}
                                               class="w-4 h-4 text-primary bg-surface-low border-gray-300 rounded focus:ring-primary/20">
                                        <span class="text-sm text-on-surface">Active</span>
                                    </label>
                                    <button type="submit" class="px-4 py-2 bg-primary text-white text-sm font-semibold rounded-xl hover:bg-primary-dark transition">Save</button>
                                    <button type="button" @click="editing = false" class="px-4 py-2 bg-gray-100 text-on-surface text-sm font-medium rounded-xl hover:bg-gray-200 transition">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <p class="text-sm text-on-surface/50">No departments yet. Create one above to get started.</p>
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('department-sortable');
    if (el) {
        new Sortable(el, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'opacity-30',
            onEnd: () => {
                const items = [...el.querySelectorAll('[data-id]')].map(el => el.dataset.id);
                fetch('{{ route("admin.departments.reorder") }}', {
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
});
</script>
@endsection

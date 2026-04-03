@extends('admin.layouts.app')

@section('title', 'Edit Tag')

@section('content')
<div>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-display font-bold text-on-surface">Edit Tag</h2>
            <p class="mt-1 text-sm text-on-surface/50">Update "{{ $tag->name }}"</p>
        </div>
        <a href="{{ route('admin.tags.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-on-surface/60 hover:text-on-surface transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to list
        </a>
    </div>

    <div class="max-w-lg">
        <form method="POST" action="{{ route('admin.tags.update', $tag) }}">
            @csrf
            @method('PUT')

            <x-admin.card title="Tag Details">
                <div class="space-y-5">
                    <x-admin.form-group label="Name" name="name" required>
                        <input type="text" name="name" id="name" value="{{ old('name', $tag->name) }}" required
                               placeholder="Enter tag name"
                               class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition @error('name') border-red-400 @enderror">
                    </x-admin.form-group>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:shadow-lift hover:scale-[1.01] transition-all duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Update Tag
                        </button>

                        <a href="{{ route('admin.tags.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-surface-low border border-outline/20 text-on-surface/70 text-sm font-semibold hover:bg-surface-high hover:text-on-surface transition-all duration-150">
                            Cancel
                        </a>
                    </div>
                </div>
            </x-admin.card>
        </form>

        {{-- Delete --}}
        <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 p-5 mt-6">
            <h4 class="text-xs font-semibold text-on-surface/40 uppercase tracking-wider mb-3">Danger Zone</h4>
            <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this tag?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-red-200 text-red-600 text-sm font-medium hover:bg-red-50 transition-all duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Delete Tag
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

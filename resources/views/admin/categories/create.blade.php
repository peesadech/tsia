@extends('admin.layouts.app')

@section('title', 'Create Category')

@section('content')
<div>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-display font-bold text-on-surface">Create Category</h2>
            <p class="mt-1 text-sm text-on-surface/50">Add a new content category</p>
        </div>
        <a href="{{ route('admin.categories.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-on-surface/60 hover:text-on-surface transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to list
        </a>
    </div>

    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- Main Content --}}
            <div class="lg:col-span-8 space-y-6">

                {{-- Name Fields --}}
                <x-admin.card title="Category Name">
                    <div class="space-y-5">
                        <x-admin.form-group label="Name (EN)" name="name.en" required>
                            <input type="text" name="name[en]" id="name_en" value="{{ old('name.en') }}" required
                                   placeholder="Enter category name in English"
                                   class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition @error('name.en') border-red-400 @enderror">
                        </x-admin.form-group>

                        <x-admin.form-group label="Name (TH)" name="name.th">
                            <input type="text" name="name[th]" id="name_th" value="{{ old('name.th') }}"
                                   placeholder="Enter category name in Thai"
                                   class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition @error('name.th') border-red-400 @enderror">
                        </x-admin.form-group>
                    </div>
                </x-admin.card>

                {{-- Description Fields --}}
                <x-admin.card title="Description">
                    <div class="space-y-5">
                        <x-admin.form-group label="Description (EN)" name="description.en">
                            <textarea name="description[en]" id="description_en" rows="4"
                                      placeholder="Enter category description in English"
                                      class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition resize-y @error('description.en') border-red-400 @enderror">{{ old('description.en') }}</textarea>
                        </x-admin.form-group>

                        <x-admin.form-group label="Description (TH)" name="description.th">
                            <textarea name="description[th]" id="description_th" rows="4"
                                      placeholder="Enter category description in Thai"
                                      class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition resize-y @error('description.th') border-red-400 @enderror">{{ old('description.th') }}</textarea>
                        </x-admin.form-group>
                    </div>
                </x-admin.card>

            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-4 space-y-6">

                {{-- Settings --}}
                <x-admin.card title="Settings">
                    <div class="space-y-5">
                        <x-admin.form-group label="Sort Order" name="sort_order">
                            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                                   class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition @error('sort_order') border-red-400 @enderror">
                        </x-admin.form-group>

                        <div class="flex items-center justify-between px-1">
                            <div>
                                <label for="status" class="text-sm font-medium text-gray-700">Active</label>
                                <p class="text-xs text-on-surface/50 mt-0.5">Show this category publicly</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="status" value="inactive">
                                <input type="checkbox" name="status" id="status" value="active"
                                       {{ old('status', 'active') === 'active' ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                            </label>
                        </div>
                    </div>
                </x-admin.card>

                {{-- Action Buttons --}}
                <div class="space-y-3">
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:shadow-lift hover:scale-[1.01] transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Create Category
                    </button>

                    <a href="{{ route('admin.categories.index') }}"
                       class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-surface-low border border-outline/20 text-on-surface/70 text-sm font-semibold hover:bg-surface-high hover:text-on-surface transition-all duration-150">
                        Cancel
                    </a>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection

@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-display font-bold text-on-surface">Edit Product</h2>
            <p class="mt-1 text-sm text-on-surface/50">Update pricing and details for "{{ $price->name }}".</p>
        </div>
        <a href="{{ route('admin.prices.index') }}" class="text-sm text-on-surface/50 hover:text-on-surface transition">
            &larr; Back to list
        </a>
    </div>

    <form method="POST" action="{{ route('admin.prices.update', $price) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Basic Info --}}
        <x-admin.card title="Basic Information">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <x-admin.form-group label="Product Name" name="name" required>
                    <input type="text" name="name" id="name" value="{{ old('name', $price->name) }}" placeholder="e.g. PV Panels (Tier 1)"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition"
                           required>
                </x-admin.form-group>

                <x-admin.form-group label="Category" name="price_category_id" required>
                    <select name="price_category_id" id="price_category_id" required
                            class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('price_category_id', $price->price_category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </x-admin.form-group>

                <x-admin.form-group label="Slug" name="slug">
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $price->slug) }}"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>

                <x-admin.form-group label="Unit" name="unit">
                    <input type="text" name="unit" id="unit" value="{{ old('unit', $price->unit) }}" placeholder="e.g. per kW, per unit"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
            </div>

            <x-admin.form-group label="Short Description" name="short_description">
                <input type="text" name="short_description" id="short_description" value="{{ old('short_description', $price->short_description) }}" placeholder="e.g. Monocrystalline 550W+"
                       class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
            </x-admin.form-group>
        </x-admin.card>

        {{-- Pricing --}}
        <x-admin.card title="Pricing">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <x-admin.form-group label="Min Price (THB)" name="min_price" required>
                    <input type="number" name="min_price" id="min_price" value="{{ old('min_price', $price->min_price) }}" step="0.01" min="0" required
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition tabular-nums">
                </x-admin.form-group>

                <x-admin.form-group label="Max Price (THB)" name="max_price">
                    <input type="number" name="max_price" id="max_price" value="{{ old('max_price', $price->max_price) }}" step="0.01" min="0" placeholder="Leave empty for single price"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition tabular-nums">
                </x-admin.form-group>
            </div>
        </x-admin.card>

        {{-- Image --}}
        <x-admin.card title="Product Image">
            <div x-data="{ preview: null }">
                <div class="flex items-center gap-6">
                    <div class="w-24 h-24 rounded-xl border-2 border-dashed border-outline/30 flex items-center justify-center overflow-hidden bg-surface-low flex-shrink-0">
                        <img x-show="preview" :src="preview" class="w-full h-full object-cover" x-cloak>
                        @if($price->image)
                            <img x-show="!preview" src="{{ asset('storage/' . $price->image) }}" class="w-full h-full object-cover" alt="{{ $price->name }}">
                        @else
                            <span x-show="!preview" class="text-on-surface/30 text-xs">No image</span>
                        @endif
                    </div>
                    <div class="flex-1">
                        <x-admin.form-group label="" name="image">
                            <input type="file" name="image" accept="image/*"
                                   @change="preview = URL.createObjectURL($event.target.files[0])"
                                   class="w-full text-sm text-on-surface/60 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition">
                        </x-admin.form-group>
                        <p class="text-xs text-on-surface/40 mt-1">Leave empty to keep current image. Max 2MB.</p>
                    </div>
                </div>
            </div>
        </x-admin.card>

        {{-- Extras --}}
        <x-admin.card title="Additional Settings">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <x-admin.form-group label="Badge Text" name="badge_text">
                    <input type="text" name="badge_text" id="badge_text" value="{{ old('badge_text', $price->badge_text) }}" placeholder="e.g. NEW, BEST SELLER"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>

                <div class="flex items-center gap-8 pt-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $price->is_active) ? 'checked' : '' }}
                               class="w-4 h-4 text-primary bg-surface-low border-gray-300 rounded focus:ring-primary/20">
                        <span class="text-sm text-on-surface">Active</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $price->is_featured) ? 'checked' : '' }}
                               class="w-4 h-4 text-primary bg-surface-low border-gray-300 rounded focus:ring-primary/20">
                        <span class="text-sm text-on-surface">Featured</span>
                    </label>
                </div>
            </div>

            <x-admin.form-group label="Note / Remark" name="note">
                <textarea name="note" id="note" rows="3" placeholder="Additional information or notes about this product..."
                          class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition resize-y">{{ old('note', $price->note) }}</textarea>
            </x-admin.form-group>
        </x-admin.card>

        {{-- Submit --}}
        <div class="flex items-center gap-3">
            <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Update Product
            </button>
            <a href="{{ route('admin.prices.index') }}"
               class="px-6 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-on-surface text-sm font-medium transition">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection

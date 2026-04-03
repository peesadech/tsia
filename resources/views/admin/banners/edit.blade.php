@extends('admin.layouts.app')

@section('title', 'Edit Slide')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-display font-bold text-on-surface">Edit Slide</h2>
            <p class="mt-1 text-sm text-on-surface/50">Update banner slide content and images.</p>
        </div>
        <a href="{{ route('admin.banners.index') }}" class="text-sm text-on-surface/50 hover:text-on-surface transition">&larr; Back to list</a>
    </div>

    <form method="POST" action="{{ route('admin.banners.update', $banner) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        {{-- Images --}}
        <x-admin.card title="Slide Images">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div x-data="{ preview: null }">
                    <p class="text-sm font-medium text-on-surface mb-2">Desktop Image</p>
                    <div class="w-full h-40 rounded-xl border-2 border-dashed border-outline/30 flex items-center justify-center overflow-hidden bg-surface-low mb-2">
                        <img x-show="preview" :src="preview" class="w-full h-full object-cover" x-cloak>
                        @if($banner->desktop_image)
                            <img x-show="!preview" src="{{ asset('storage/' . $banner->desktop_image) }}" class="w-full h-full object-cover">
                        @else
                            <span x-show="!preview" class="text-on-surface/30 text-xs">No image</span>
                        @endif
                    </div>
                    <x-admin.form-group label="" name="desktop_image">
                        <input type="file" name="desktop_image" accept="image/*"
                               @change="preview = URL.createObjectURL($event.target.files[0])"
                               class="w-full text-sm text-on-surface/60 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition">
                    </x-admin.form-group>
                </div>
                <div x-data="{ preview: null }">
                    <p class="text-sm font-medium text-on-surface mb-2">Mobile Image</p>
                    <div class="w-full h-40 rounded-xl border-2 border-dashed border-outline/30 flex items-center justify-center overflow-hidden bg-surface-low mb-2">
                        <img x-show="preview" :src="preview" class="w-full h-full object-cover" x-cloak>
                        @if($banner->mobile_image)
                            <img x-show="!preview" src="{{ asset('storage/' . $banner->mobile_image) }}" class="w-full h-full object-cover">
                        @else
                            <span x-show="!preview" class="text-on-surface/30 text-xs">No image</span>
                        @endif
                    </div>
                    <x-admin.form-group label="" name="mobile_image">
                        <input type="file" name="mobile_image" accept="image/*"
                               @change="preview = URL.createObjectURL($event.target.files[0])"
                               class="w-full text-sm text-on-surface/60 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition">
                    </x-admin.form-group>
                </div>
            </div>
        </x-admin.card>

        {{-- Content --}}
        <x-admin.card title="Slide Content" x-data="{ langTab: 'en' }">
            <div class="flex gap-1 mb-6 bg-surface-low rounded-xl p-1">
                <button type="button" @click="langTab = 'en'" :class="langTab === 'en' ? 'bg-white shadow-sm text-primary font-semibold' : 'text-on-surface/50 hover:text-on-surface/70'" class="flex-1 px-4 py-2 rounded-lg text-sm transition-all duration-150">English</button>
                <button type="button" @click="langTab = 'th'" :class="langTab === 'th' ? 'bg-white shadow-sm text-primary font-semibold' : 'text-on-surface/50 hover:text-on-surface/70'" class="flex-1 px-4 py-2 rounded-lg text-sm transition-all duration-150">ไทย</button>
            </div>

            <div x-show="langTab === 'en'" class="space-y-0">
                <x-admin.form-group label="Title (EN)" name="title.en">
                    <input type="text" name="title[en]" value="{{ old('title.en', $banner->getTranslation('title', 'en', false) ?? '') }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Subtitle (EN)" name="subtitle.en">
                    <input type="text" name="subtitle[en]" value="{{ old('subtitle.en', $banner->getTranslation('subtitle', 'en', false) ?? '') }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Button Text (EN)" name="button_text.en">
                    <input type="text" name="button_text[en]" value="{{ old('button_text.en', $banner->getTranslation('button_text', 'en', false) ?? '') }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
            </div>

            <div x-show="langTab === 'th'" x-cloak class="space-y-0">
                <x-admin.form-group label="Title (TH)" name="title.th">
                    <input type="text" name="title[th]" value="{{ old('title.th', $banner->getTranslation('title', 'th', false) ?? '') }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Subtitle (TH)" name="subtitle.th">
                    <input type="text" name="subtitle[th]" value="{{ old('subtitle.th', $banner->getTranslation('subtitle', 'th', false) ?? '') }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Button Text (TH)" name="button_text.th">
                    <input type="text" name="button_text[th]" value="{{ old('button_text.th', $banner->getTranslation('button_text', 'th', false) ?? '') }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
            </div>
        </x-admin.card>

        {{-- Link & Settings --}}
        <x-admin.card title="Link & Settings">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <x-admin.form-group label="Button Link" name="button_link">
                    <input type="url" name="button_link" value="{{ old('button_link', $banner->button_link) }}" placeholder="https://..." class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Sort Order" name="sort_order">
                    <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}" min="0" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
            </div>
            <x-admin.form-group label="Status" name="status">
                <select name="status" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    <option value="1" {{ old('status', $banner->status) == '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status', $banner->status) == '0' ? 'selected' : '' }}>Inactive</option>
                </select>
            </x-admin.form-group>
        </x-admin.card>

        <div class="flex items-center gap-3">
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Update Slide
            </button>
            <a href="{{ route('admin.banners.index') }}" class="px-6 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-on-surface text-sm font-medium transition">Cancel</a>
        </div>
    </form>
</div>
@endsection

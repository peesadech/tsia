@extends('admin.layouts.app')

@section('title', 'Edit Banner')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800">Edit Banner</h2>
        <a href="{{ route('admin.banners.index') }}" class="text-sm text-gray-600 hover:text-gray-800">Back to list</a>
    </div>

    <form method="POST" action="{{ route('admin.banners.update', $banner) }}" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
        @csrf
        @method('PUT')

        {{-- Translatable Fields --}}
        <div x-data="{ langTab: 'en' }" class="mb-6">
            <div class="flex gap-2 mb-4 border-b">
                <button type="button" @click="langTab = 'en'" :class="langTab === 'en' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="px-4 py-2 text-sm font-medium border-b-2 transition">English</button>
                <button type="button" @click="langTab = 'th'" :class="langTab === 'th' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="px-4 py-2 text-sm font-medium border-b-2 transition">ไทย</button>
            </div>

            {{-- English fields --}}
            <div x-show="langTab === 'en'" class="space-y-4">
                <div>
                    <label for="title_en" class="block text-sm font-medium text-gray-700 mb-1">Title (EN)</label>
                    <input type="text" name="title[en]" id="title_en" value="{{ old('title.en', $banner->getTranslation('title', 'en', false) ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('title.en') border-red-500 @enderror">
                    @error('title.en') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="subtitle_en" class="block text-sm font-medium text-gray-700 mb-1">Subtitle (EN)</label>
                    <input type="text" name="subtitle[en]" id="subtitle_en" value="{{ old('subtitle.en', $banner->getTranslation('subtitle', 'en', false) ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('subtitle.en') border-red-500 @enderror">
                    @error('subtitle.en') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="button_text_en" class="block text-sm font-medium text-gray-700 mb-1">Button Text (EN)</label>
                    <input type="text" name="button_text[en]" id="button_text_en" value="{{ old('button_text.en', $banner->getTranslation('button_text', 'en', false) ?? '') }}" placeholder="Learn More"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('button_text.en') border-red-500 @enderror">
                    @error('button_text.en') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Thai fields --}}
            <div x-show="langTab === 'th'" x-cloak class="space-y-4">
                <div>
                    <label for="title_th" class="block text-sm font-medium text-gray-700 mb-1">Title (TH)</label>
                    <input type="text" name="title[th]" id="title_th" value="{{ old('title.th', $banner->getTranslation('title', 'th', false) ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('title.th') border-red-500 @enderror">
                    @error('title.th') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="subtitle_th" class="block text-sm font-medium text-gray-700 mb-1">Subtitle (TH)</label>
                    <input type="text" name="subtitle[th]" id="subtitle_th" value="{{ old('subtitle.th', $banner->getTranslation('subtitle', 'th', false) ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('subtitle.th') border-red-500 @enderror">
                    @error('subtitle.th') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="button_text_th" class="block text-sm font-medium text-gray-700 mb-1">Button Text (TH)</label>
                    <input type="text" name="button_text[th]" id="button_text_th" value="{{ old('button_text.th', $banner->getTranslation('button_text', 'th', false) ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('button_text.th') border-red-500 @enderror">
                    @error('button_text.th') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div>
            <label for="button_link" class="block text-sm font-medium text-gray-700 mb-1">Button Link</label>
            <input type="url" name="button_link" id="button_link" value="{{ old('button_link', $banner->button_link) }}" placeholder="https://"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('button_link') border-red-500 @enderror">
            @error('button_link') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Desktop Image --}}
        <div x-data="{ preview: null }">
            <label class="block text-sm font-medium text-gray-700 mb-1">Desktop Image</label>
            <div class="flex items-center gap-4">
                <div class="w-40 h-20 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden bg-gray-50">
                    <img x-show="preview" :src="preview" class="w-full h-full object-cover" x-cloak>
                    @if ($banner->desktop_image)
                        <img x-show="!preview" src="{{ asset('storage/' . $banner->desktop_image) }}" class="w-full h-full object-cover">
                    @else
                        <span x-show="!preview" class="text-gray-400 text-xs text-center">No image</span>
                    @endif
                </div>
                <div>
                    <input type="file" name="desktop_image" accept="image/*"
                           @change="preview = URL.createObjectURL($event.target.files[0])"
                           class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image</p>
                    @error('desktop_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Mobile Image --}}
        <div x-data="{ preview: null }">
            <label class="block text-sm font-medium text-gray-700 mb-1">Mobile Image</label>
            <div class="flex items-center gap-4">
                <div class="w-20 h-28 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden bg-gray-50">
                    <img x-show="preview" :src="preview" class="w-full h-full object-cover" x-cloak>
                    @if ($banner->mobile_image)
                        <img x-show="!preview" src="{{ asset('storage/' . $banner->mobile_image) }}" class="w-full h-full object-cover">
                    @else
                        <span x-show="!preview" class="text-gray-400 text-xs text-center">No image</span>
                    @endif
                </div>
                <div>
                    <input type="file" name="mobile_image" accept="image/*"
                           @change="preview = URL.createObjectURL($event.target.files[0])"
                           class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image</p>
                    @error('mobile_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $banner->sort_order) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('sort_order') border-red-500 @enderror">
                @error('sort_order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" id="status"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('status') border-red-500 @enderror">
                    <option value="1" {{ old('status', $banner->status) == '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status', $banner->status) == '0' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-6 py-2.5 rounded-lg transition">Update Banner</button>
            <a href="{{ route('admin.banners.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-6 py-2.5 rounded-lg transition">Cancel</a>
        </div>
    </form>
</div>
@endsection

@extends('admin.layouts.app')

@section('title', 'Edit Page')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800">Edit Page: {{ $page->title }}</h2>
        <a href="{{ route('admin.pages.index') }}" class="text-sm text-gray-600 hover:text-gray-800">Back to list</a>
    </div>

    <form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                <select name="type" id="type" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('type') border-red-500 @enderror">
                    <option value="">Select Type</option>
                    <option value="page" {{ old('type', $page->type) === 'page' ? 'selected' : '' }}>Page</option>
                    <option value="about" {{ old('type', $page->type) === 'about' ? 'selected' : '' }}>About</option>
                    <option value="concept" {{ old('type', $page->type) === 'concept' ? 'selected' : '' }}>Concept</option>
                    <option value="contact" {{ old('type', $page->type) === 'contact' ? 'selected' : '' }}>Contact</option>
                    <option value="privacy" {{ old('type', $page->type) === 'privacy' ? 'selected' : '' }}>Privacy</option>
                    <option value="terms" {{ old('type', $page->type) === 'terms' ? 'selected' : '' }}>Terms</option>
                    <option value="custom" {{ old('type', $page->type) === 'custom' ? 'selected' : '' }}>Custom</option>
                </select>
                @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $page->slug) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('slug') border-red-500 @enderror">
                @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Translatable Fields --}}
        <div x-data="{ langTab: 'en' }" class="mb-6">
            <div class="flex gap-2 mb-4 border-b">
                <button type="button" @click="langTab = 'en'" :class="langTab === 'en' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="px-4 py-2 text-sm font-medium border-b-2 transition">English</button>
                <button type="button" @click="langTab = 'th'" :class="langTab === 'th' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="px-4 py-2 text-sm font-medium border-b-2 transition">ไทย</button>
            </div>

            {{-- English fields --}}
            <div x-show="langTab === 'en'" class="space-y-4">
                <div>
                    <label for="title_en" class="block text-sm font-medium text-gray-700 mb-1">Title (EN) <span class="text-red-500">*</span></label>
                    <input type="text" name="title[en]" id="title_en" value="{{ old('title.en', $page->getTranslation('title', 'en', false) ?? '') }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('title.en') border-red-500 @enderror">
                    @error('title.en') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="short_description_en" class="block text-sm font-medium text-gray-700 mb-1">Short Description (EN)</label>
                    <textarea name="short_description[en]" id="short_description_en" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('short_description.en') border-red-500 @enderror">{{ old('short_description.en', $page->getTranslation('short_description', 'en', false) ?? '') }}</textarea>
                    @error('short_description.en') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="content_en" class="block text-sm font-medium text-gray-700 mb-1">Content (EN)</label>
                    <textarea name="content[en]" id="content_en" rows="10"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('content.en') border-red-500 @enderror">{{ old('content.en', $page->getTranslation('content', 'en', false) ?? '') }}</textarea>
                    @error('content.en') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Thai fields --}}
            <div x-show="langTab === 'th'" x-cloak class="space-y-4">
                <div>
                    <label for="title_th" class="block text-sm font-medium text-gray-700 mb-1">Title (TH)</label>
                    <input type="text" name="title[th]" id="title_th" value="{{ old('title.th', $page->getTranslation('title', 'th', false) ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('title.th') border-red-500 @enderror">
                    @error('title.th') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="short_description_th" class="block text-sm font-medium text-gray-700 mb-1">Short Description (TH)</label>
                    <textarea name="short_description[th]" id="short_description_th" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('short_description.th') border-red-500 @enderror">{{ old('short_description.th', $page->getTranslation('short_description', 'th', false) ?? '') }}</textarea>
                    @error('short_description.th') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="content_th" class="block text-sm font-medium text-gray-700 mb-1">Content (TH)</label>
                    <textarea name="content[th]" id="content_th" rows="10"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('content.th') border-red-500 @enderror">{{ old('content.th', $page->getTranslation('content', 'th', false) ?? '') }}</textarea>
                    @error('content.th') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Cover Image --}}
        <div x-data="{ preview: null }">
            <label class="block text-sm font-medium text-gray-700 mb-1">Cover Image</label>
            <div class="flex items-center gap-4">
                <div class="w-32 h-20 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden bg-gray-50">
                    <img x-show="preview" :src="preview" class="w-full h-full object-cover" x-cloak>
                    @if ($page->cover_image)
                        <img x-show="!preview" src="{{ asset('storage/' . $page->cover_image) }}" class="w-full h-full object-cover">
                    @else
                        <span x-show="!preview" class="text-gray-400 text-xs text-center">No image</span>
                    @endif
                </div>
                <div>
                    <input type="file" name="cover_image" accept="image/*"
                           @change="preview = URL.createObjectURL($event.target.files[0])"
                           class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image</p>
                    @error('cover_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" id="status"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('status') border-red-500 @enderror">
                <option value="draft" {{ old('status', $page->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ old('status', $page->status) === 'published' ? 'selected' : '' }}>Published</option>
            </select>
            @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- SEO Section --}}
        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-4">SEO Settings</h3>

            <div class="space-y-4">
                <div x-data="{ seoLangTab: 'en' }">
                    <div class="flex gap-2 mb-4 border-b">
                        <button type="button" @click="seoLangTab = 'en'" :class="seoLangTab === 'en' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="px-4 py-2 text-sm font-medium border-b-2 transition">English</button>
                        <button type="button" @click="seoLangTab = 'th'" :class="seoLangTab === 'th' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="px-4 py-2 text-sm font-medium border-b-2 transition">ไทย</button>
                    </div>

                    <div x-show="seoLangTab === 'en'" class="space-y-4">
                        <div>
                            <label for="meta_title_en" class="block text-sm font-medium text-gray-700 mb-1">Meta Title (EN)</label>
                            <input type="text" name="meta_title[en]" id="meta_title_en" value="{{ old('meta_title.en', $page->getTranslation('meta_title', 'en', false) ?? '') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('meta_title.en') border-red-500 @enderror">
                            @error('meta_title.en') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="meta_description_en" class="block text-sm font-medium text-gray-700 mb-1">Meta Description (EN)</label>
                            <textarea name="meta_description[en]" id="meta_description_en" rows="2"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('meta_description.en') border-red-500 @enderror">{{ old('meta_description.en', $page->getTranslation('meta_description', 'en', false) ?? '') }}</textarea>
                            @error('meta_description.en') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div x-show="seoLangTab === 'th'" x-cloak class="space-y-4">
                        <div>
                            <label for="meta_title_th" class="block text-sm font-medium text-gray-700 mb-1">Meta Title (TH)</label>
                            <input type="text" name="meta_title[th]" id="meta_title_th" value="{{ old('meta_title.th', $page->getTranslation('meta_title', 'th', false) ?? '') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('meta_title.th') border-red-500 @enderror">
                            @error('meta_title.th') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="meta_description_th" class="block text-sm font-medium text-gray-700 mb-1">Meta Description (TH)</label>
                            <textarea name="meta_description[th]" id="meta_description_th" rows="2"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('meta_description.th') border-red-500 @enderror">{{ old('meta_description.th', $page->getTranslation('meta_description', 'th', false) ?? '') }}</textarea>
                            @error('meta_description.th') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <label for="meta_keywords" class="block text-sm font-medium text-gray-700 mb-1">Meta Keywords</label>
                    <input type="text" name="meta_keywords" id="meta_keywords" value="{{ old('meta_keywords', $page->meta_keywords) }}" placeholder="Comma-separated keywords"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('meta_keywords') border-red-500 @enderror">
                    @error('meta_keywords') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-6 py-2.5 rounded-lg transition">Update Page</button>
            <a href="{{ route('admin.pages.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-6 py-2.5 rounded-lg transition">Cancel</a>
        </div>
    </form>
</div>
@endsection

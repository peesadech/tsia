@extends('admin.layouts.app')

@section('title', 'Edit Article')

@section('content')
<div x-data="{
    status: '{{ old('status', $post->status ?? 'draft') }}',
    seoOpen: false,
    imagePreview: null,
    showDeleteModal: false,
    handleImagePreview(event) {
        const file = event.target.files[0];
        if (file) { this.imagePreview = URL.createObjectURL(file); }
    }
}">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-display font-bold text-on-surface">Edit Article</h2>
            <p class="mt-1 text-sm text-on-surface/50">Update "{{ $post->getTranslation('title', 'en', false) }}"</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.versions.index', ['post', $post->id]) }}"
               class="inline-flex items-center gap-1.5 text-sm font-medium text-on-surface/60 hover:text-primary transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Version History
            </a>
            <a href="{{ route('admin.posts.index') }}"
               class="inline-flex items-center gap-2 text-sm font-medium text-on-surface/60 hover:text-on-surface transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to list
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- ========================================== --}}
            {{-- LEFT COLUMN - Main Content (8 cols) --}}
            {{-- ========================================== --}}
            <div class="lg:col-span-8 space-y-6">

                {{-- Section 1: Basic Information --}}
                <x-admin.card title="Basic Information">
                    <div class="space-y-5">
                        <x-admin.form-group label="Title (EN)" name="title.en" required>
                            <input type="text" name="title[en]" id="title_en"
                                   value="{{ old('title.en', $post->getTranslation('title', 'en', false)) }}" required
                                   placeholder="Enter article title in English"
                                   class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition @error('title.en') border-red-400 @enderror">
                        </x-admin.form-group>

                        <x-admin.form-group label="Title (TH)" name="title.th">
                            <input type="text" name="title[th]" id="title_th"
                                   value="{{ old('title.th', $post->getTranslation('title', 'th', false)) }}"
                                   placeholder="Enter article title in Thai"
                                   class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition @error('title.th') border-red-400 @enderror">
                        </x-admin.form-group>

                        <x-admin.form-group label="Summary (EN)" name="summary.en">
                            <textarea name="summary[en]" id="summary_en" rows="3"
                                      placeholder="Brief summary of the article in English"
                                      class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition resize-y @error('summary.en') border-red-400 @enderror">{{ old('summary.en', $post->getTranslation('summary', 'en', false)) }}</textarea>
                        </x-admin.form-group>

                        <x-admin.form-group label="Summary (TH)" name="summary.th">
                            <textarea name="summary[th]" id="summary_th" rows="3"
                                      placeholder="Brief summary of the article in Thai"
                                      class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition resize-y @error('summary.th') border-red-400 @enderror">{{ old('summary.th', $post->getTranslation('summary', 'th', false)) }}</textarea>
                        </x-admin.form-group>
                    </div>
                </x-admin.card>

                {{-- Section 2: Content --}}
                <x-admin.card title="Content">
                    <div class="space-y-5">
                        <x-admin.form-group label="Content (EN)" name="content.en">
                            <textarea name="content[en]" id="content_en" rows="12"
                                      placeholder="Write your article content in English..."
                                      class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition resize-y @error('content.en') border-red-400 @enderror">{{ old('content.en', $post->getTranslation('content', 'en', false)) }}</textarea>
                        </x-admin.form-group>

                        <x-admin.form-group label="Content (TH)" name="content.th">
                            <textarea name="content[th]" id="content_th" rows="12"
                                      placeholder="Write your article content in Thai..."
                                      class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition resize-y @error('content.th') border-red-400 @enderror">{{ old('content.th', $post->getTranslation('content', 'th', false)) }}</textarea>
                        </x-admin.form-group>
                    </div>
                </x-admin.card>

                {{-- Section 3: SEO Settings (Collapsible) --}}
                <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60">
                    <button type="button" @click="seoOpen = !seoOpen"
                            class="w-full flex items-center justify-between px-6 py-4 border-b border-gray-100 transition-colors hover:bg-surface-low/30">
                        <h3 class="text-base font-semibold text-gray-900">SEO Settings</h3>
                        <svg :class="seoOpen ? 'rotate-180' : ''" class="w-5 h-5 text-on-surface/40 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="seoOpen" x-collapse x-cloak class="px-6 py-5">
                        <div class="space-y-5">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <x-admin.form-group label="SEO Title (EN)" name="seo_title.en">
                                    <input type="text" name="seo_title[en]" id="seo_title_en"
                                           value="{{ old('seo_title.en', $post->getTranslation('seo_title', 'en', false)) }}"
                                           placeholder="SEO title in English"
                                           class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition @error('seo_title.en') border-red-400 @enderror">
                                </x-admin.form-group>

                                <x-admin.form-group label="SEO Title (TH)" name="seo_title.th">
                                    <input type="text" name="seo_title[th]" id="seo_title_th"
                                           value="{{ old('seo_title.th', $post->getTranslation('seo_title', 'th', false)) }}"
                                           placeholder="SEO title in Thai"
                                           class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition @error('seo_title.th') border-red-400 @enderror">
                                </x-admin.form-group>
                            </div>

                            <x-admin.form-group label="SEO Description (EN)" name="seo_description.en">
                                <textarea name="seo_description[en]" id="seo_description_en" rows="2"
                                          placeholder="SEO description in English"
                                          class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition resize-y @error('seo_description.en') border-red-400 @enderror">{{ old('seo_description.en', $post->getTranslation('seo_description', 'en', false)) }}</textarea>
                            </x-admin.form-group>

                            <x-admin.form-group label="SEO Description (TH)" name="seo_description.th">
                                <textarea name="seo_description[th]" id="seo_description_th" rows="2"
                                          placeholder="SEO description in Thai"
                                          class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition resize-y @error('seo_description.th') border-red-400 @enderror">{{ old('seo_description.th', $post->getTranslation('seo_description', 'th', false)) }}</textarea>
                            </x-admin.form-group>

                            <x-admin.form-group label="Meta Keywords" name="meta_keywords">
                                <input type="text" name="meta_keywords" id="meta_keywords"
                                       value="{{ old('meta_keywords', $post->meta_keywords) }}"
                                       placeholder="Comma-separated keywords"
                                       class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition @error('meta_keywords') border-red-400 @enderror">
                            </x-admin.form-group>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ========================================== --}}
            {{-- RIGHT COLUMN - Sidebar (4 cols) --}}
            {{-- ========================================== --}}
            <div class="lg:col-span-4 space-y-6">

                {{-- Section 1: Publish Settings --}}
                <x-admin.card title="Publish Settings">
                    <div class="space-y-5">
                        <x-admin.form-group label="Status" name="status">
                            <select name="status" id="status" x-model="status"
                                    class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition @error('status') border-red-400 @enderror">
                                <option value="draft">Draft</option>
                                <option value="scheduled">Scheduled</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                        </x-admin.form-group>

                        <div x-show="status === 'scheduled'" x-collapse x-cloak>
                            <x-admin.form-group label="Publish Date & Time" name="published_at">
                                <input type="datetime-local" name="published_at" id="published_at"
                                       value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}"
                                       class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition @error('published_at') border-red-400 @enderror">
                            </x-admin.form-group>
                        </div>

                        <x-admin.form-group label="Author" name="author_id">
                            <select name="author_id" id="author_id"
                                    class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition @error('author_id') border-red-400 @enderror">
                                @foreach($authors as $author)
                                    <option value="{{ $author->id }}" {{ old('author_id', $post->author_id) == $author->id ? 'selected' : '' }}>
                                        {{ $author->name }}
                                    </option>
                                @endforeach
                            </select>
                        </x-admin.form-group>
                    </div>
                </x-admin.card>

                {{-- Section 2: Category & Tags --}}
                <x-admin.card title="Category & Tags">
                    <div class="space-y-5">
                        <x-admin.form-group label="Category" name="category_id">
                            <select name="category_id" id="category_id"
                                    class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition @error('category_id') border-red-400 @enderror">
                                <option value="">Select a category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </x-admin.form-group>

                        <x-admin.form-group label="Tags" name="tags">
                            <div class="max-h-48 overflow-y-auto space-y-2 pr-1 scrollbar-thin">
                                @php $postTagIds = old('tags', $post->tags->pluck('id')->toArray()); @endphp
                                @foreach($tags as $tag)
                                    <label class="flex items-center gap-2.5 px-3 py-2 rounded-lg hover:bg-surface-low/50 transition-colors cursor-pointer">
                                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                               {{ in_array($tag->id, $postTagIds) ? 'checked' : '' }}
                                               class="w-4 h-4 rounded border-outline/30 text-primary focus:ring-primary/30 cursor-pointer">
                                        <span class="text-sm text-on-surface/70">{{ $tag->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </x-admin.form-group>
                    </div>
                </x-admin.card>

                {{-- Section 3: Featured Image --}}
                <x-admin.card title="Featured Image">
                    <div class="space-y-4">
                        {{-- Current / Preview Image --}}
                        <div class="relative w-full aspect-video rounded-xl border-2 border-dashed border-outline/20 bg-surface-low/30 flex items-center justify-center overflow-hidden">
                            @if($post->featured_image)
                                <img x-show="!imagePreview" src="{{ asset('storage/' . $post->featured_image) }}" alt="Current image"
                                     class="absolute inset-0 w-full h-full object-cover">
                            @endif
                            <img x-show="imagePreview" :src="imagePreview" alt="Preview"
                                 class="absolute inset-0 w-full h-full object-cover" x-cloak>
                            @if(!$post->featured_image)
                                <div x-show="!imagePreview" class="text-center p-4">
                                    <svg class="w-10 h-10 text-on-surface/20 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/>
                                    </svg>
                                    <p class="text-xs text-on-surface/40">No image selected</p>
                                </div>
                            @endif
                        </div>

                        <x-admin.form-group name="featured_image">
                            <input type="file" name="featured_image" id="featured_image" accept="image/*"
                                   @change="handleImagePreview($event)"
                                   class="w-full text-sm text-on-surface/60 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 file:cursor-pointer file:transition">
                        </x-admin.form-group>

                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $post->is_featured) ? 'checked' : '' }}
                                   class="w-4 h-4 rounded border-outline/30 text-primary focus:ring-primary/30 cursor-pointer">
                            <span class="text-sm text-on-surface/70">Mark as featured article</span>
                        </label>
                    </div>
                </x-admin.card>

                {{-- Section 4: Action Buttons --}}
                <div class="space-y-3">
                    <button type="submit" name="action" value="publish"
                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:shadow-lift hover:scale-[1.01] transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m0 0l-7 7m7-7l7 7"/></svg>
                        Update & Publish
                    </button>

                    <button type="submit" name="action" value="draft"
                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-surface-low border border-outline/20 text-on-surface/70 text-sm font-semibold hover:bg-surface-high hover:text-on-surface transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        Save as Draft
                    </button>
                </div>

                {{-- Extra Actions --}}
                <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 p-5 space-y-3">
                    <h4 class="text-xs font-semibold text-on-surface/40 uppercase tracking-wider mb-3">More Actions</h4>

                    {{-- Duplicate --}}
                    <form method="POST" action="{{ route('admin.posts.duplicate', $post) }}">
                        @csrf
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-outline/20 text-on-surface/60 text-sm font-medium hover:bg-surface-low hover:text-on-surface transition-all duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75"/></svg>
                            Duplicate Article
                        </button>
                    </form>

                    {{-- Delete --}}
                    <button type="button" @click="showDeleteModal = true"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-red-200 text-red-600 text-sm font-medium hover:bg-red-50 transition-all duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Delete Article
                    </button>
                </div>

            </div>
        </div>
    </form>

    {{-- Delete Confirmation Modal --}}
    <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
        <div x-show="showDeleteModal" @click="showDeleteModal = false"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-on-surface/30 backdrop-blur-sm"></div>

        <div x-show="showDeleteModal"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
             class="relative bg-white rounded-2xl shadow-lift p-6 max-w-sm w-full mx-4 z-10">
            <div class="text-center">
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </div>
                <h3 class="text-lg font-display font-bold text-on-surface mb-2">Delete Article?</h3>
                <p class="text-sm text-on-surface/60 mb-6">This action cannot be undone. The article and all its data will be permanently removed.</p>
                <div class="flex items-center gap-3">
                    <button type="button" @click="showDeleteModal = false"
                            class="flex-1 px-4 py-2.5 rounded-xl bg-surface-low text-on-surface/70 text-sm font-semibold hover:bg-surface-high transition">
                        Cancel
                    </button>
                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full px-4 py-2.5 rounded-xl bg-red-600 text-white text-sm font-semibold hover:bg-red-700 transition">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('admin.layouts.app')

@section('title', 'Edit Work')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Edit Work: {{ $work->title }}</h2>
            <a href="{{ route('admin.galleries.index', $work) }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">Manage Gallery Images</a>
        </div>
        <a href="{{ route('admin.works.index') }}" class="text-sm text-gray-600 hover:text-gray-800">Back to list</a>
    </div>

    <form method="POST" action="{{ route('admin.works.update', $work) }}" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="illustrator_id" class="block text-sm font-medium text-gray-700 mb-1">Illustrator <span class="text-red-500">*</span></label>
            <select name="illustrator_id" id="illustrator_id" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('illustrator_id') border-red-500 @enderror">
                <option value="">Select Illustrator</option>
                @foreach ($illustrators as $illustrator)
                    <option value="{{ $illustrator->id }}" {{ old('illustrator_id', $work->illustrator_id) == $illustrator->id ? 'selected' : '' }}>{{ $illustrator->name }}</option>
                @endforeach
            </select>
            @error('illustrator_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title" value="{{ old('title', $work->title) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('title') border-red-500 @enderror">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $work->slug) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('slug') border-red-500 @enderror">
                @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="short_description" class="block text-sm font-medium text-gray-700 mb-1">Short Description</label>
            <textarea name="short_description" id="short_description" rows="3"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('short_description') border-red-500 @enderror">{{ old('short_description', $work->short_description) }}</textarea>
            @error('short_description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Full Description</label>
            <textarea name="description" id="description" rows="6"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('description') border-red-500 @enderror">{{ old('description', $work->description) }}</textarea>
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Thumbnail --}}
        <div x-data="{ preview: null }">
            <label class="block text-sm font-medium text-gray-700 mb-1">Thumbnail</label>
            <div class="flex items-center gap-4">
                <div class="w-24 h-24 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden bg-gray-50">
                    <img x-show="preview" :src="preview" class="w-full h-full object-cover" x-cloak>
                    @if ($work->thumbnail_image)
                        <img x-show="!preview" src="{{ asset('storage/' . $work->thumbnail_image) }}" class="w-full h-full object-cover">
                    @else
                        <span x-show="!preview" class="text-gray-400 text-xs text-center">No image</span>
                    @endif
                </div>
                <div>
                    <input type="file" name="thumbnail_image" accept="image/*"
                           @change="preview = URL.createObjectURL($event.target.files[0])"
                           class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image</p>
                    @error('thumbnail_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Cover Image --}}
        <div x-data="{ preview: null }">
            <label class="block text-sm font-medium text-gray-700 mb-1">Cover Image</label>
            <div class="flex items-center gap-4">
                <div class="w-32 h-20 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden bg-gray-50">
                    <img x-show="preview" :src="preview" class="w-full h-full object-cover" x-cloak>
                    @if ($work->cover_image)
                        <img x-show="!preview" src="{{ asset('storage/' . $work->cover_image) }}" class="w-full h-full object-cover">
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

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label for="year" class="block text-sm font-medium text-gray-700 mb-1">Year</label>
                <input type="number" name="year" id="year" value="{{ old('year', $work->year) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('year') border-red-500 @enderror">
                @error('year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $work->sort_order) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('sort_order') border-red-500 @enderror">
                @error('sort_order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" id="status"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('status') border-red-500 @enderror">
                    <option value="draft" {{ old('status', $work->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $work->status) === 'published' ? 'selected' : '' }}>Published</option>
                </select>
                @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-6 py-2.5 rounded-lg transition">Update Work</button>
            <a href="{{ route('admin.works.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-6 py-2.5 rounded-lg transition">Cancel</a>
        </div>
    </form>
</div>
@endsection

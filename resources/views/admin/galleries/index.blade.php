@extends('admin.layouts.app')

@section('title', 'Gallery')

@section('content')
<div class="max-w-5xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Gallery for: {{ $work->title }}</h2>
            <p class="text-sm text-gray-500 mt-1">Manage gallery images for this work</p>
        </div>
        <a href="{{ route('admin.works.edit', $work) }}" class="text-sm text-gray-600 hover:text-gray-800">Back to Work</a>
    </div>

    {{-- Upload Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6" x-data="galleryUpload()">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Upload New Images</h3>
        <form method="POST" action="{{ route('admin.galleries.store', $work) }}" enctype="multipart/form-data">
            @csrf

            <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-400 transition cursor-pointer"
                 @click="$refs.fileInput.click()"
                 @dragover.prevent="dragging = true"
                 @dragleave.prevent="dragging = false"
                 @drop.prevent="handleDrop($event)"
                 :class="dragging ? 'border-blue-500 bg-blue-50' : ''">
                <svg class="w-10 h-10 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z"/>
                </svg>
                <p class="text-sm text-gray-600 mb-1">Drag and drop images here, or <span class="text-blue-600 font-medium">click to browse</span></p>
                <p class="text-xs text-gray-400">PNG, JPG, WEBP up to 5MB each</p>
                <input type="file" name="images[]" multiple accept="image/*" x-ref="fileInput" class="hidden"
                       @change="handleFiles($event.target.files)">
            </div>

            {{-- Previews --}}
            <div x-show="previews.length > 0" class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4" x-cloak>
                <template x-for="(p, index) in previews" :key="index">
                    <div class="relative group">
                        <img :src="p" class="w-full h-24 object-cover rounded-lg">
                        <button type="button" @click="removeFile(index)"
                                class="absolute top-1 right-1 w-6 h-6 bg-red-600 text-white rounded-full text-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                            &times;
                        </button>
                    </div>
                </template>
            </div>

            @error('images') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            @error('images.*') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror

            <div x-show="previews.length > 0" class="mt-4" x-cloak>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-6 py-2.5 rounded-lg transition">
                    Upload Images
                </button>
            </div>
        </form>
    </div>

    {{-- Existing Gallery Images --}}
    @if ($galleries->count())
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Existing Images ({{ $galleries->count() }})</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($galleries as $gallery)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" x-data="{ confirmDelete: false }">
                    <div class="relative">
                        <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->image_alt }}" class="w-full h-40 object-cover">
                    </div>

                    <form method="POST" action="{{ route('admin.galleries.update', $gallery) }}" class="p-4 space-y-3">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Alt Text</label>
                            <input type="text" name="image_alt" value="{{ $gallery->image_alt }}"
                                   class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Caption</label>
                            <input type="text" name="caption" value="{{ $gallery->caption }}"
                                   class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Sort Order</label>
                            <input type="number" name="sort_order" value="{{ $gallery->sort_order }}"
                                   class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>

                        <div class="flex items-center gap-2 pt-2">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">Update</button>
                            <button type="button" @click="confirmDelete = true" class="bg-red-50 hover:bg-red-100 text-red-600 text-xs font-medium px-3 py-1.5 rounded-lg transition">Delete</button>
                        </div>
                    </form>

                    {{-- Delete Confirmation --}}
                    <div x-show="confirmDelete" x-cloak
                         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
                         @click.self="confirmDelete = false">
                        <div class="bg-white rounded-xl p-6 max-w-sm mx-4 shadow-xl">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Delete Image</h3>
                            <p class="text-sm text-gray-600 mb-4">Are you sure you want to delete this gallery image?</p>
                            <div class="flex items-center justify-end gap-3">
                                <button @click="confirmDelete = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">Cancel</button>
                                <form method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <p class="text-gray-500">No gallery images yet. Upload some above.</p>
        </div>
    @endif
</div>

@push('scripts')
<script>
function galleryUpload() {
    return {
        dragging: false,
        previews: [],
        files: [],
        handleFiles(fileList) {
            for (let i = 0; i < fileList.length; i++) {
                this.files.push(fileList[i]);
                this.previews.push(URL.createObjectURL(fileList[i]));
            }
        },
        handleDrop(event) {
            this.dragging = false;
            const dt = event.dataTransfer;
            this.$refs.fileInput.files = dt.files;
            this.handleFiles(dt.files);
        },
        removeFile(index) {
            this.previews.splice(index, 1);
            this.files.splice(index, 1);
        }
    }
}
</script>
@endpush
@endsection

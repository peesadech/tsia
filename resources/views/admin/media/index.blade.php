@extends('admin.layouts.app')

@section('title', 'Media Library')

@section('content')
<div x-data="{
    showUpload: false,
    isDragging: false,
    uploading: false,
    progress: 0,
    selectedFile: null,
    fileName: '',
    handleDrop(event) {
        this.isDragging = false;
        const files = event.dataTransfer.files;
        if (files.length > 0) {
            this.selectedFile = files[0];
            this.fileName = files[0].name;
            this.$refs.fileInput.files = files;
        }
    },
    handleFileSelect(event) {
        const file = event.target.files[0];
        if (file) {
            this.selectedFile = file;
            this.fileName = file.name;
        }
    },
    async submitUpload() {
        if (!this.selectedFile) return;
        this.uploading = true;
        this.progress = 0;

        const form = this.$refs.uploadForm;
        const formData = new FormData(form);

        try {
            const xhr = new XMLHttpRequest();
            xhr.upload.addEventListener('progress', (e) => {
                if (e.lengthComputable) {
                    this.progress = Math.round((e.loaded / e.total) * 100);
                }
            });
            xhr.addEventListener('load', () => {
                if (xhr.status >= 200 && xhr.status < 300) {
                    window.location.reload();
                } else {
                    alert('Upload failed. Please try again.');
                    this.uploading = false;
                }
            });
            xhr.addEventListener('error', () => {
                alert('Upload failed. Please try again.');
                this.uploading = false;
            });
            xhr.open('POST', form.action);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.send(formData);
        } catch (e) {
            alert('Upload failed. Please try again.');
            this.uploading = false;
        }
    },
    resetUpload() {
        this.selectedFile = null;
        this.fileName = '';
        this.uploading = false;
        this.progress = 0;
        this.$refs.fileInput.value = '';
    }
}">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-display font-bold text-on-surface">Media Library</h2>
            <p class="mt-1 text-sm text-on-surface/50">Manage uploaded files and images</p>
        </div>
        <button @click="showUpload = !showUpload"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
            Upload
        </button>
    </div>

    {{-- Upload Section --}}
    <div x-show="showUpload" x-collapse x-cloak class="mb-6">
        <div class="bg-surface-lowest rounded-xl shadow-card border border-outline/10 p-6">
            <form x-ref="uploadForm" method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data"
                  @submit.prevent="submitUpload()">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    {{-- Drag & Drop Zone --}}
                    <div class="relative"
                         @dragover.prevent="isDragging = true"
                         @dragleave.prevent="isDragging = false"
                         @drop.prevent="handleDrop($event)">
                        <div :class="isDragging ? 'border-primary bg-primary/5' : (selectedFile ? 'border-primary/40 bg-primary/5' : 'border-outline/20 bg-surface-low/30')"
                             class="relative w-full min-h-[200px] rounded-xl border-2 border-dashed flex flex-col items-center justify-center p-6 transition-colors cursor-pointer"
                             @click="$refs.fileInput.click()">

                            <template x-if="!selectedFile">
                                <div class="text-center">
                                    <svg class="w-12 h-12 text-on-surface/20 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                    </svg>
                                    <p class="text-sm font-medium text-on-surface/60 mb-1">Drag & drop a file here</p>
                                    <p class="text-xs text-on-surface/40">or click to browse</p>
                                </div>
                            </template>

                            <template x-if="selectedFile">
                                <div class="text-center">
                                    <svg class="w-10 h-10 text-primary mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-sm font-medium text-on-surface" x-text="fileName"></p>
                                    <button type="button" @click.stop="resetUpload()" class="text-xs text-red-500 hover:text-red-700 mt-1 underline">
                                        Remove
                                    </button>
                                </div>
                            </template>

                            <input type="file" name="file" x-ref="fileInput" @change="handleFileSelect($event)"
                                   class="hidden" accept="image/*,video/*,application/pdf,.doc,.docx,.xls,.xlsx">
                        </div>
                    </div>

                    {{-- Upload Options --}}
                    <div class="space-y-4">
                        <div>
                            <label for="collection" class="block text-sm font-medium text-gray-700 mb-1.5">Collection</label>
                            <select name="collection" id="collection"
                                    class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition">
                                <option value="default">Default</option>
                                <option value="images">Images</option>
                                <option value="documents">Documents</option>
                                <option value="videos">Videos</option>
                            </select>
                        </div>

                        <div>
                            <label for="alt_text" class="block text-sm font-medium text-gray-700 mb-1.5">Alt Text</label>
                            <input type="text" name="alt_text" id="alt_text" value="{{ old('alt_text') }}"
                                   placeholder="Describe this file for accessibility"
                                   class="w-full px-4 py-2.5 bg-surface-low/50 border border-outline/20 rounded-xl text-sm text-on-surface placeholder-on-surface/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition">
                        </div>

                        {{-- Progress Bar --}}
                        <div x-show="uploading" x-cloak class="space-y-2">
                            <div class="flex items-center justify-between text-xs text-on-surface/60">
                                <span>Uploading...</span>
                                <span x-text="progress + '%'"></span>
                            </div>
                            <div class="w-full bg-surface-low rounded-full h-2 overflow-hidden">
                                <div class="bg-gradient-to-r from-primary to-primary-container h-2 rounded-full transition-all duration-300"
                                     :style="'width: ' + progress + '%'"></div>
                            </div>
                        </div>

                        <button type="submit" :disabled="!selectedFile || uploading"
                                :class="!selectedFile || uploading ? 'opacity-50 cursor-not-allowed' : 'hover:shadow-lift hover:scale-[1.01]'"
                                class="w-full inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient transition-all duration-150">
                            <svg x-show="!uploading" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                            <svg x-show="uploading" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg>
                            <span x-text="uploading ? 'Uploading...' : 'Upload File'"></span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-surface-lowest rounded-xl shadow-card border border-outline/10 p-4 mb-6">
        <form method="GET" action="{{ route('admin.media.index') }}" id="filterForm" class="flex items-center gap-4">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-on-surface/40" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search media..."
                       class="pl-9 pr-3 py-2 w-full bg-surface-low rounded-lg text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
            </div>

            <select name="collection" onchange="document.getElementById('filterForm').submit()"
                    class="px-3 py-2 bg-surface-low rounded-lg text-sm text-on-surface/70 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer">
                <option value="">All Collections</option>
                <option value="default" {{ request('collection') === 'default' ? 'selected' : '' }}>Default</option>
                <option value="images" {{ request('collection') === 'images' ? 'selected' : '' }}>Images</option>
                <option value="documents" {{ request('collection') === 'documents' ? 'selected' : '' }}>Documents</option>
                <option value="videos" {{ request('collection') === 'videos' ? 'selected' : '' }}>Videos</option>
            </select>

            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-primary/10 text-primary text-sm font-medium hover:bg-primary/20 transition-colors">
                Filter
            </button>
        </form>
    </div>

    @if($media->count())
        {{-- Media Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($media as $item)
                <div class="bg-surface-lowest rounded-xl shadow-card border border-outline/10 overflow-hidden group hover:shadow-ambient transition-shadow">
                    {{-- Thumbnail --}}
                    <div class="relative aspect-square bg-surface-low flex items-center justify-center overflow-hidden">
                        @if(str_starts_with($item->mime_type ?? '', 'image/'))
                            <img src="{{ $item->getUrl() }}" alt="{{ $item->alt_text ?? $item->file_name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                        @elseif(str_starts_with($item->mime_type ?? '', 'video/'))
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-on-surface/20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.91 11.672a.375.375 0 010 .656l-5.603 3.113a.375.375 0 01-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112z"/>
                                </svg>
                                <span class="text-xs text-on-surface/40 mt-1">Video</span>
                            </div>
                        @elseif(str_contains($item->mime_type ?? '', 'pdf'))
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                </svg>
                                <span class="text-xs text-on-surface/40 mt-1">PDF</span>
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-on-surface/20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                </svg>
                                <span class="text-xs text-on-surface/40 mt-1">File</span>
                            </div>
                        @endif

                        {{-- Hover overlay with actions --}}
                        <div class="absolute inset-0 bg-on-surface/0 group-hover:bg-on-surface/40 transition-colors flex items-center justify-center opacity-0 group-hover:opacity-100">
                            <div class="flex items-center gap-2">
                                <a href="{{ $item->getUrl() }}" target="_blank"
                                   class="p-2 rounded-lg bg-white/90 text-on-surface hover:bg-white transition-colors shadow-sm" title="View">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </a>
                                <form action="{{ route('admin.media.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this file?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="p-2 rounded-lg bg-white/90 text-red-600 hover:bg-white transition-colors shadow-sm" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- File Info --}}
                    <div class="p-3">
                        <p class="text-xs font-medium text-on-surface truncate" title="{{ $item->file_name }}">
                            {{ $item->file_name }}
                        </p>
                        <div class="flex items-center justify-between mt-1.5">
                            <span class="text-[10px] text-on-surface/40">{{ $item->human_readable_size ?? $item->human_size ?? '--' }}</span>
                            <span class="text-[10px] text-on-surface/40">{{ $item->created_at?->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $media->withQueryString()->links('pagination::tailwind') }}
        </div>

    @else
        {{-- Empty State --}}
        <div class="flex flex-col items-center justify-center py-24">
            <div class="w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center mb-5">
                <svg class="w-10 h-10 text-primary/40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/>
                </svg>
            </div>
            <h3 class="text-lg font-display font-bold text-on-surface mb-1">No media files yet</h3>
            <p class="text-sm text-on-surface/50 mb-6">Upload your first file to get started</p>
            <button @click="showUpload = true"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                Upload your first file
            </button>
        </div>
    @endif

</div>
@endsection

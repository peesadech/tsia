@extends('admin.layouts.app')

@section('title', 'Site Settings')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">Site Settings</h2>
        <p class="text-sm text-gray-500 mt-1">Manage your website configuration</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- General Settings --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-4 border-b border-gray-200">General</h3>

            <div class="space-y-4">
                <div x-data="{ generalLangTab: 'en' }">
                    <div class="flex gap-2 mb-4 border-b">
                        <button type="button" @click="generalLangTab = 'en'" :class="generalLangTab === 'en' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="px-4 py-2 text-sm font-medium border-b-2 transition">English</button>
                        <button type="button" @click="generalLangTab = 'th'" :class="generalLangTab === 'th' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="px-4 py-2 text-sm font-medium border-b-2 transition">ไทย</button>
                    </div>

                    <div x-show="generalLangTab === 'en'" class="space-y-4">
                        <div>
                            <label for="site_name_en" class="block text-sm font-medium text-gray-700 mb-1">Site Name (EN)</label>
                            <input type="text" name="site_name[en]" id="site_name_en" value="{{ old('site_name.en', $settings['site_name']['en'] ?? '') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('site_name.en') border-red-500 @enderror">
                            @error('site_name.en') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="site_description_en" class="block text-sm font-medium text-gray-700 mb-1">Site Description (EN)</label>
                            <textarea name="site_description[en]" id="site_description_en" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('site_description.en') border-red-500 @enderror">{{ old('site_description.en', $settings['site_description']['en'] ?? '') }}</textarea>
                            @error('site_description.en') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div x-show="generalLangTab === 'th'" x-cloak class="space-y-4">
                        <div>
                            <label for="site_name_th" class="block text-sm font-medium text-gray-700 mb-1">Site Name (TH)</label>
                            <input type="text" name="site_name[th]" id="site_name_th" value="{{ old('site_name.th', $settings['site_name']['th'] ?? '') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('site_name.th') border-red-500 @enderror">
                            @error('site_name.th') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="site_description_th" class="block text-sm font-medium text-gray-700 mb-1">Site Description (TH)</label>
                            <textarea name="site_description[th]" id="site_description_th" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('site_description.th') border-red-500 @enderror">{{ old('site_description.th', $settings['site_description']['th'] ?? '') }}</textarea>
                            @error('site_description.th') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Logo --}}
                <div x-data="{ preview: null }">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logo</label>
                    <div class="flex items-center gap-4">
                        <div class="w-32 h-16 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden bg-gray-50">
                            <img x-show="preview" :src="preview" class="w-full h-full object-contain p-1" x-cloak>
                            @if (!empty($settings['logo']))
                                <img x-show="!preview" src="{{ asset('storage/' . $settings['logo']) }}" class="w-full h-full object-contain p-1">
                            @else
                                <span x-show="!preview" class="text-gray-400 text-xs">No logo</span>
                            @endif
                        </div>
                        <div>
                            <input type="file" name="logo" accept="image/*"
                                   @change="preview = URL.createObjectURL($event.target.files[0])"
                                   class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            @error('logo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Favicon --}}
                <div x-data="{ preview: null }">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Favicon</label>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden bg-gray-50">
                            <img x-show="preview" :src="preview" class="w-full h-full object-contain p-1" x-cloak>
                            @if (!empty($settings['favicon']))
                                <img x-show="!preview" src="{{ asset('storage/' . $settings['favicon']) }}" class="w-full h-full object-contain p-1">
                            @else
                                <span x-show="!preview" class="text-gray-400 text-[10px]">ICO</span>
                            @endif
                        </div>
                        <div>
                            <input type="file" name="favicon" accept="image/*"
                                   @change="preview = URL.createObjectURL($event.target.files[0])"
                                   class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            @error('favicon') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Contact Settings --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-4 border-b border-gray-200">Contact</h3>

            <div class="space-y-4">
                <div>
                    <label for="contact_email" class="block text-sm font-medium text-gray-700 mb-1">Contact Email</label>
                    <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('contact_email') border-red-500 @enderror">
                    @error('contact_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="contact_phone" class="block text-sm font-medium text-gray-700 mb-1">Contact Phone</label>
                    <input type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('contact_phone') border-red-500 @enderror">
                    @error('contact_phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Social Media --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-4 border-b border-gray-200">Social Media</h3>

            <div class="space-y-4">
                <div>
                    <label for="facebook_url" class="block text-sm font-medium text-gray-700 mb-1">Facebook URL</label>
                    <input type="url" name="facebook_url" id="facebook_url" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}" placeholder="https://facebook.com/..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('facebook_url') border-red-500 @enderror">
                    @error('facebook_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="instagram_url" class="block text-sm font-medium text-gray-700 mb-1">Instagram URL</label>
                    <input type="url" name="instagram_url" id="instagram_url" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}" placeholder="https://instagram.com/..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('instagram_url') border-red-500 @enderror">
                    @error('instagram_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="youtube_url" class="block text-sm font-medium text-gray-700 mb-1">YouTube URL</label>
                    <input type="url" name="youtube_url" id="youtube_url" value="{{ old('youtube_url', $settings['youtube_url'] ?? '') }}" placeholder="https://youtube.com/..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('youtube_url') border-red-500 @enderror">
                    @error('youtube_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- SEO Settings --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-4 border-b border-gray-200">SEO</h3>

            <div class="space-y-4">
                <div x-data="{ seoLangTab: 'en' }">
                    <div class="flex gap-2 mb-4 border-b">
                        <button type="button" @click="seoLangTab = 'en'" :class="seoLangTab === 'en' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="px-4 py-2 text-sm font-medium border-b-2 transition">English</button>
                        <button type="button" @click="seoLangTab = 'th'" :class="seoLangTab === 'th' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="px-4 py-2 text-sm font-medium border-b-2 transition">ไทย</button>
                    </div>

                    <div x-show="seoLangTab === 'en'" class="space-y-4">
                        <div>
                            <label for="meta_title_en" class="block text-sm font-medium text-gray-700 mb-1">Meta Title (EN)</label>
                            <input type="text" name="meta_title[en]" id="meta_title_en" value="{{ old('meta_title.en', $settings['meta_title']['en'] ?? '') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('meta_title.en') border-red-500 @enderror">
                            @error('meta_title.en') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="meta_description_en" class="block text-sm font-medium text-gray-700 mb-1">Meta Description (EN)</label>
                            <textarea name="meta_description[en]" id="meta_description_en" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('meta_description.en') border-red-500 @enderror">{{ old('meta_description.en', $settings['meta_description']['en'] ?? '') }}</textarea>
                            @error('meta_description.en') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div x-show="seoLangTab === 'th'" x-cloak class="space-y-4">
                        <div>
                            <label for="meta_title_th" class="block text-sm font-medium text-gray-700 mb-1">Meta Title (TH)</label>
                            <input type="text" name="meta_title[th]" id="meta_title_th" value="{{ old('meta_title.th', $settings['meta_title']['th'] ?? '') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('meta_title.th') border-red-500 @enderror">
                            @error('meta_title.th') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="meta_description_th" class="block text-sm font-medium text-gray-700 mb-1">Meta Description (TH)</label>
                            <textarea name="meta_description[th]" id="meta_description_th" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('meta_description.th') border-red-500 @enderror">{{ old('meta_description.th', $settings['meta_description']['th'] ?? '') }}</textarea>
                            @error('meta_description.th') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-6 py-2.5 rounded-lg transition">Save Settings</button>
        </div>
    </form>
</div>
@endsection

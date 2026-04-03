@extends('admin.layouts.app')

@section('title', 'Edit Section')

@section('content')
<div>
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.sections.index') }}"
               class="p-2 rounded-xl bg-surface-low hover:bg-surface-high transition-colors">
                <svg class="w-5 h-5 text-on-surface/60" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            </a>
            <div>
                <h2 class="text-2xl font-display font-bold text-on-surface">Edit Section</h2>
                <p class="mt-1 text-sm text-on-surface/50">Editing: <span class="font-mono text-primary">{{ $section->section_key }}</span></p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.versions.index', ['section', $section->id]) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-low text-on-surface/70 text-sm font-medium hover:bg-surface-high transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Version History
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.sections.update', $section) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left Column: Main Content --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Section Key --}}
                <x-admin.card title="Section Identifier">
                    <x-admin.form-group label="Section Key" name="section_key" required>
                        <input type="text" name="section_key" id="section_key" value="{{ old('section_key', $section->section_key) }}"
                               placeholder="e.g. homepage_hero, main_banner"
                               class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </x-admin.form-group>
                </x-admin.card>

                {{-- Translatable Content --}}
                <x-admin.card title="Content" x-data="{ langTab: 'en' }">
                    {{-- Language Tabs --}}
                    <div class="flex gap-1 mb-6 bg-surface-low rounded-xl p-1">
                        <button type="button" @click="langTab = 'en'"
                                :class="langTab === 'en' ? 'bg-white shadow-sm text-primary font-semibold' : 'text-on-surface/50 hover:text-on-surface/70'"
                                class="flex-1 px-4 py-2 rounded-lg text-sm transition-all duration-150">
                            English
                        </button>
                        <button type="button" @click="langTab = 'th'"
                                :class="langTab === 'th' ? 'bg-white shadow-sm text-primary font-semibold' : 'text-on-surface/50 hover:text-on-surface/70'"
                                class="flex-1 px-4 py-2 rounded-lg text-sm transition-all duration-150">
                            ไทย
                        </button>
                    </div>

                    {{-- English Fields --}}
                    <div x-show="langTab === 'en'" class="space-y-0">
                        <x-admin.form-group label="Headline (EN)" name="headline.en" required>
                            <input type="text" name="headline[en]" id="headline_en"
                                   value="{{ old('headline.en', $section->getTranslation('headline', 'en', false)) }}"
                                   placeholder="Enter headline in English"
                                   class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        </x-admin.form-group>

                        <x-admin.form-group label="Subheadline (EN)" name="subheadline.en">
                            <input type="text" name="subheadline[en]" id="subheadline_en"
                                   value="{{ old('subheadline.en', $section->getTranslation('subheadline', 'en', false)) }}"
                                   placeholder="Enter subheadline in English"
                                   class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        </x-admin.form-group>

                        <x-admin.form-group label="Badge Text (EN)" name="badge_text.en">
                            <input type="text" name="badge_text[en]" id="badge_text_en"
                                   value="{{ old('badge_text.en', $section->getTranslation('badge_text', 'en', false)) }}"
                                   placeholder="e.g. New, Featured"
                                   class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        </x-admin.form-group>

                        <x-admin.form-group label="Content (EN)" name="content.en">
                            <textarea name="content[en]" id="content_en" rows="5"
                                      placeholder="Enter content body in English"
                                      class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition resize-y">{{ old('content.en', $section->getTranslation('content', 'en', false)) }}</textarea>
                        </x-admin.form-group>
                    </div>

                    {{-- Thai Fields --}}
                    <div x-show="langTab === 'th'" x-cloak class="space-y-0">
                        <x-admin.form-group label="Headline (TH)" name="headline.th" required>
                            <input type="text" name="headline[th]" id="headline_th"
                                   value="{{ old('headline.th', $section->getTranslation('headline', 'th', false)) }}"
                                   placeholder="ใส่หัวข้อภาษาไทย"
                                   class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        </x-admin.form-group>

                        <x-admin.form-group label="Subheadline (TH)" name="subheadline.th">
                            <input type="text" name="subheadline[th]" id="subheadline_th"
                                   value="{{ old('subheadline.th', $section->getTranslation('subheadline', 'th', false)) }}"
                                   placeholder="ใส่หัวข้อรองภาษาไทย"
                                   class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        </x-admin.form-group>

                        <x-admin.form-group label="Badge Text (TH)" name="badge_text.th">
                            <input type="text" name="badge_text[th]" id="badge_text_th"
                                   value="{{ old('badge_text.th', $section->getTranslation('badge_text', 'th', false)) }}"
                                   placeholder="เช่น ใหม่, แนะนำ"
                                   class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        </x-admin.form-group>

                        <x-admin.form-group label="Content (TH)" name="content.th">
                            <textarea name="content[th]" id="content_th" rows="5"
                                      placeholder="ใส่เนื้อหาภาษาไทย"
                                      class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition resize-y">{{ old('content.th', $section->getTranslation('content', 'th', false)) }}</textarea>
                        </x-admin.form-group>
                    </div>
                </x-admin.card>
            </div>

            {{-- Right Column: Sidebar --}}
            <div class="space-y-6">

                {{-- Background Image --}}
                <x-admin.card title="Background Image">
                    <div x-data="{ preview: null }">
                        <div class="mb-4">
                            <div class="w-full aspect-video rounded-xl border-2 border-dashed border-outline/30 flex items-center justify-center overflow-hidden bg-surface-low">
                                <img x-show="preview" :src="preview" class="w-full h-full object-cover" x-cloak>
                                @if($section->background_image)
                                    <img x-show="!preview" src="{{ asset('storage/' . $section->background_image) }}"
                                         class="w-full h-full object-cover" alt="Current background">
                                @else
                                    <div x-show="!preview" class="text-center p-4">
                                        <svg class="w-10 h-10 text-on-surface/20 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg>
                                        <p class="text-xs text-on-surface/40">No image uploaded</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <x-admin.form-group label="" name="background_image">
                            <input type="file" name="background_image" accept="image/*"
                                   @change="preview = URL.createObjectURL($event.target.files[0])"
                                   class="w-full text-sm text-on-surface/60 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition">
                        </x-admin.form-group>
                        @if($section->background_image)
                            <p class="text-xs text-on-surface/40 mt-1">Leave empty to keep current image.</p>
                        @endif
                    </div>
                </x-admin.card>

                {{-- CTA Buttons --}}
                <x-admin.card title="Call to Action">
                    <x-admin.form-group label="CTA Button 1 Text (EN)" name="cta_text_1">
                        <input type="text" name="cta_text_1" id="cta_text_1" value="{{ old('cta_text_1', $section->cta_text_1) }}"
                               placeholder="e.g. Learn More"
                               class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </x-admin.form-group>

                    <x-admin.form-group label="CTA Button 1 Link" name="cta_link_1">
                        <input type="text" name="cta_link_1" id="cta_link_1" value="{{ old('cta_link_1', $section->cta_link_1) }}"
                               placeholder="https://..."
                               class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </x-admin.form-group>

                    <div class="border-t border-outline/10 my-4"></div>

                    <x-admin.form-group label="CTA Button 2 Text (EN)" name="cta_text_2">
                        <input type="text" name="cta_text_2" id="cta_text_2" value="{{ old('cta_text_2', $section->cta_text_2) }}"
                               placeholder="e.g. Contact Us"
                               class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </x-admin.form-group>

                    <x-admin.form-group label="CTA Button 2 Link" name="cta_link_2">
                        <input type="text" name="cta_link_2" id="cta_link_2" value="{{ old('cta_link_2', $section->cta_link_2) }}"
                               placeholder="https://..."
                               class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </x-admin.form-group>
                </x-admin.card>

                {{-- Settings --}}
                <x-admin.card title="Settings">
                    <x-admin.form-group label="Link" name="link">
                        <input type="text" name="link" id="link" value="{{ old('link', $section->link) }}"
                               placeholder="https://..."
                               class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </x-admin.form-group>

                    <x-admin.form-group label="Sort Order" name="sort_order">
                        <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $section->sort_order) }}" min="0"
                               class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </x-admin.form-group>

                    {{-- Active Toggle --}}
                    <div class="flex items-center justify-between py-2" x-data="{ active: {{ old('is_active', $section->is_active) ? 'true' : 'false' }} }">
                        <div>
                            <p class="text-sm font-medium text-on-surface">Active</p>
                            <p class="text-xs text-on-surface/50">Show this section on the public site</p>
                        </div>
                        <input type="hidden" name="is_active" :value="active ? 1 : 0">
                        <button type="button" @click="active = !active"
                                :class="active ? 'bg-primary' : 'bg-on-surface/20'"
                                class="relative w-11 h-6 rounded-full transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <span :class="active ? 'translate-x-5' : 'translate-x-0.5'"
                                  class="inline-block w-5 h-5 bg-white rounded-full shadow-sm transform transition-transform duration-200"></span>
                        </button>
                    </div>
                </x-admin.card>

                {{-- Actions --}}
                <div class="flex flex-col gap-3">
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Update Section
                    </button>
                    <a href="{{ route('admin.sections.index') }}"
                       class="w-full flex items-center justify-center px-5 py-3 rounded-xl bg-surface-low text-on-surface/70 text-sm font-medium hover:bg-surface-high transition-colors">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>

    {{-- Delete Section --}}
    <div class="mt-8 pt-8 border-t border-outline/10">
        <x-admin.card>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h4 class="text-base font-display font-bold text-red-600">Danger Zone</h4>
                    <p class="text-sm text-on-surface/50 mt-1">Permanently delete this section. This action cannot be undone.</p>
                </div>
                <form method="POST" action="{{ route('admin.sections.destroy', $section) }}"
                      onsubmit="return confirm('Are you sure you want to delete this section? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-red-50 text-red-600 text-sm font-semibold hover:bg-red-100 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Delete Section
                    </button>
                </form>
            </div>
        </x-admin.card>
    </div>
</div>
@endsection

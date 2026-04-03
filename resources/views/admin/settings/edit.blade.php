@extends('admin.layouts.app')

@section('title', 'Settings')

@section('content')
<div x-data="{ activeTab: 'general' }">
    {{-- Page Header --}}
    <div class="mb-8">
        <h2 class="text-2xl font-display font-bold text-on-surface">Settings</h2>
        <p class="mt-1 text-sm text-on-surface/50">Manage your website configuration and public-facing details.</p>
    </div>

    {{-- Tabs Navigation --}}
    <div class="flex gap-1 bg-surface-lowest rounded-xl shadow-card border border-outline/10 p-1.5 mb-8 max-w-xl">
        <button type="button" @click="activeTab = 'general'"
                :class="activeTab === 'general' ? 'bg-primary text-white shadow-sm' : 'text-on-surface/50 hover:text-on-surface/70 hover:bg-surface-low'"
                class="flex-1 px-4 py-2.5 rounded-lg text-sm font-semibold transition-all duration-150">
            General
        </button>
        <button type="button" @click="activeTab = 'contact'"
                :class="activeTab === 'contact' ? 'bg-primary text-white shadow-sm' : 'text-on-surface/50 hover:text-on-surface/70 hover:bg-surface-low'"
                class="flex-1 px-4 py-2.5 rounded-lg text-sm font-semibold transition-all duration-150">
            Contact
        </button>
        <button type="button" @click="activeTab = 'social'"
                :class="activeTab === 'social' ? 'bg-primary text-white shadow-sm' : 'text-on-surface/50 hover:text-on-surface/70 hover:bg-surface-low'"
                class="flex-1 px-4 py-2.5 rounded-lg text-sm font-semibold transition-all duration-150">
            Social Links
        </button>
        <button type="button" @click="activeTab = 'seo'"
                :class="activeTab === 'seo' ? 'bg-primary text-white shadow-sm' : 'text-on-surface/50 hover:text-on-surface/70 hover:bg-surface-low'"
                class="flex-1 px-4 py-2.5 rounded-lg text-sm font-semibold transition-all duration-150">
            SEO
        </button>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="max-w-3xl">

            {{-- Tab 1: General --}}
            <div x-show="activeTab === 'general'" x-cloak>
                <div class="space-y-6">
                    {{-- Site Name & Description --}}
                    <x-admin.card title="Site Identity" x-data="{ langTab: 'en' }">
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

                        {{-- English --}}
                        <div x-show="langTab === 'en'" class="space-y-0">
                            <x-admin.form-group label="Site Name (EN)" name="site_name.en" required>
                                <input type="text" name="site_name[en]" id="site_name_en"
                                       value="{{ old('site_name.en', $settings->getTranslation('site_name', 'en', false) ?? '') }}"
                                       placeholder="Enter site name in English"
                                       class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                            </x-admin.form-group>

                            <x-admin.form-group label="Site Description (EN)" name="site_description.en">
                                <textarea name="site_description[en]" id="site_description_en" rows="3"
                                          placeholder="Enter site description in English"
                                          class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition resize-y">{{ old('site_description.en', $settings->getTranslation('site_description', 'en', false) ?? '') }}</textarea>
                            </x-admin.form-group>
                        </div>

                        {{-- Thai --}}
                        <div x-show="langTab === 'th'" x-cloak class="space-y-0">
                            <x-admin.form-group label="Site Name (TH)" name="site_name.th" required>
                                <input type="text" name="site_name[th]" id="site_name_th"
                                       value="{{ old('site_name.th', $settings->getTranslation('site_name', 'th', false) ?? '') }}"
                                       placeholder="ใส่ชื่อเว็บไซต์ภาษาไทย"
                                       class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                            </x-admin.form-group>

                            <x-admin.form-group label="Site Description (TH)" name="site_description.th">
                                <textarea name="site_description[th]" id="site_description_th" rows="3"
                                          placeholder="ใส่คำอธิบายเว็บไซต์ภาษาไทย"
                                          class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition resize-y">{{ old('site_description.th', $settings->getTranslation('site_description', 'th', false) ?? '') }}</textarea>
                            </x-admin.form-group>
                        </div>
                    </x-admin.card>

                    {{-- Logo --}}
                    <x-admin.card title="Logo">
                        <div x-data="{ preview: null }">
                            <div class="flex items-center gap-6">
                                <div class="w-40 h-20 rounded-xl border-2 border-dashed border-outline/30 flex items-center justify-center overflow-hidden bg-surface-low flex-shrink-0">
                                    <img x-show="preview" :src="preview" class="w-full h-full object-contain p-2" x-cloak>
                                    @if(!empty($settings['logo']))
                                        <img x-show="!preview" src="{{ asset('storage/' . $settings['logo']) }}" class="w-full h-full object-contain p-2" alt="Current logo">
                                    @else
                                        <span x-show="!preview" class="text-on-surface/30 text-xs">No logo</span>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <x-admin.form-group label="" name="logo">
                                        <input type="file" name="logo" accept="image/*"
                                               @change="preview = URL.createObjectURL($event.target.files[0])"
                                               class="w-full text-sm text-on-surface/60 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition">
                                    </x-admin.form-group>
                                    <p class="text-xs text-on-surface/40 mt-1">Recommended: SVG or PNG with transparent background.</p>
                                </div>
                            </div>
                        </div>
                    </x-admin.card>

                    {{-- Favicon --}}
                    <x-admin.card title="Favicon">
                        <div x-data="{ preview: null }">
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-16 rounded-xl border-2 border-dashed border-outline/30 flex items-center justify-center overflow-hidden bg-surface-low flex-shrink-0">
                                    <img x-show="preview" :src="preview" class="w-full h-full object-contain p-1" x-cloak>
                                    @if(!empty($settings['favicon']))
                                        <img x-show="!preview" src="{{ asset('storage/' . $settings['favicon']) }}" class="w-full h-full object-contain p-1" alt="Current favicon">
                                    @else
                                        <span x-show="!preview" class="text-on-surface/30 text-[10px] font-label">ICO</span>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <x-admin.form-group label="" name="favicon">
                                        <input type="file" name="favicon" accept="image/*"
                                               @change="preview = URL.createObjectURL($event.target.files[0])"
                                               class="w-full text-sm text-on-surface/60 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition">
                                    </x-admin.form-group>
                                    <p class="text-xs text-on-surface/40 mt-1">Recommended: 32x32 or 64x64 pixels, ICO or PNG format.</p>
                                </div>
                            </div>
                        </div>
                    </x-admin.card>

                    {{-- Frontend Visibility --}}
                    <x-admin.card title="Frontend Visibility">
                        <div class="space-y-3">
                            <label class="flex items-center justify-between cursor-pointer p-3 bg-surface-low/50 rounded-xl hover:bg-surface-low transition">
                                <div>
                                    <p class="text-sm font-semibold text-on-surface">Show Member Directory</p>
                                    <p class="text-xs text-on-surface/50 mt-0.5">Display the public member directory page and Members menu link on the website.</p>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <input type="hidden" name="show_member_directory" value="0">
                                    <input type="checkbox" name="show_member_directory" value="1"
                                           {{ old('show_member_directory', $settings['show_member_directory'] ?? true) ? 'checked' : '' }}
                                           class="w-5 h-5 text-primary bg-surface-low border-gray-300 rounded focus:ring-primary/20">
                                </div>
                            </label>

                            <label class="flex items-center justify-between cursor-pointer p-3 bg-surface-low/50 rounded-xl hover:bg-surface-low transition">
                                <div>
                                    <p class="text-sm font-semibold text-on-surface">Show Membership Login Button</p>
                                    <p class="text-xs text-on-surface/50 mt-0.5">Display the "Membership Login" button in the navigation bar.</p>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <input type="hidden" name="show_member_login" value="0">
                                    <input type="checkbox" name="show_member_login" value="1"
                                           {{ old('show_member_login', $settings['show_member_login'] ?? true) ? 'checked' : '' }}
                                           class="w-5 h-5 text-primary bg-surface-low border-gray-300 rounded focus:ring-primary/20">
                                </div>
                            </label>

                            <label class="flex items-center justify-between cursor-pointer p-3 bg-surface-low/50 rounded-xl hover:bg-surface-low transition">
                                <div>
                                    <p class="text-sm font-semibold text-on-surface">Show Membership Registration</p>
                                    <p class="text-xs text-on-surface/50 mt-0.5">Allow public users to register as members through the website registration form.</p>
                                </div>
                                <div class="flex-shrink-0 ml-4">
                                    <input type="hidden" name="show_member_register" value="0">
                                    <input type="checkbox" name="show_member_register" value="1"
                                           {{ old('show_member_register', $settings['show_member_register'] ?? true) ? 'checked' : '' }}
                                           class="w-5 h-5 text-primary bg-surface-low border-gray-300 rounded focus:ring-primary/20">
                                </div>
                            </label>
                        </div>
                    </x-admin.card>

                    {{-- Primary Color --}}
                    <x-admin.card title="Primary Color">
                        <div x-data="{ color: '{{ old('primary_color', $settings['primary_color'] ?? '#0d631b') }}' }">
                            <x-admin.form-group label="Brand Color" name="primary_color">
                                <div class="flex items-center gap-4">
                                    <input type="color" x-model="color" name="primary_color"
                                           class="w-14 h-14 rounded-xl border-2 border-outline/20 cursor-pointer p-1 bg-surface-low">
                                    <div class="flex-1">
                                        <input type="text" x-model="color" readonly
                                               class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface font-mono border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition uppercase">
                                        <p class="text-xs text-on-surface/40 mt-1.5">This color will be used as the primary accent across the entire website.</p>
                                    </div>
                                    <div class="w-20 h-14 rounded-xl" :style="'background-color: ' + color"></div>
                                </div>
                            </x-admin.form-group>
                        </div>
                    </x-admin.card>
                </div>
            </div>

            {{-- Tab 2: Contact --}}
            <div x-show="activeTab === 'contact'" x-cloak>
                <x-admin.card title="Contact Information">
                    <x-admin.form-group label="Contact Email" name="contact_email" required>
                        <div class="relative">
                            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-on-surface/30" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                            <input type="email" name="contact_email" id="contact_email"
                                   value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                                   placeholder="info@example.com"
                                   class="w-full pl-10 pr-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        </div>
                    </x-admin.form-group>

                    <x-admin.form-group label="Contact Phone" name="contact_phone">
                        <div class="relative">
                            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-on-surface/30" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                            <input type="text" name="contact_phone" id="contact_phone"
                                   value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                                   placeholder="+66 2 xxx xxxx"
                                   class="w-full pl-10 pr-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        </div>
                    </x-admin.form-group>
                </x-admin.card>
            </div>

            {{-- Tab 4: SEO --}}
            <div x-show="activeTab === 'seo'" x-cloak>
                <x-admin.card title="Search Engine Optimization" x-data="{ seoLangTab: 'en' }">
                    <div class="flex gap-1 mb-6 bg-surface-low rounded-xl p-1">
                        <button type="button" @click="seoLangTab = 'en'" :class="seoLangTab === 'en' ? 'bg-white shadow-sm text-primary font-semibold' : 'text-on-surface/50 hover:text-on-surface/70'" class="flex-1 px-4 py-2 rounded-lg text-sm transition-all duration-150">English</button>
                        <button type="button" @click="seoLangTab = 'th'" :class="seoLangTab === 'th' ? 'bg-white shadow-sm text-primary font-semibold' : 'text-on-surface/50 hover:text-on-surface/70'" class="flex-1 px-4 py-2 rounded-lg text-sm transition-all duration-150">ไทย</button>
                    </div>
                    <div x-show="seoLangTab === 'en'" class="space-y-0">
                        <x-admin.form-group label="Meta Title (EN)" name="meta_title.en">
                            <input type="text" name="meta_title[en]" value="{{ old('meta_title.en', $settings->getTranslation('meta_title', 'en', false) ?? '') }}" placeholder="Page title for search engines" class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        </x-admin.form-group>
                        <x-admin.form-group label="Meta Description (EN)" name="meta_description.en">
                            <textarea name="meta_description[en]" rows="3" placeholder="Description for search engine results" class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition resize-y">{{ old('meta_description.en', $settings->getTranslation('meta_description', 'en', false) ?? '') }}</textarea>
                        </x-admin.form-group>
                    </div>
                    <div x-show="seoLangTab === 'th'" x-cloak class="space-y-0">
                        <x-admin.form-group label="Meta Title (TH)" name="meta_title.th">
                            <input type="text" name="meta_title[th]" value="{{ old('meta_title.th', $settings->getTranslation('meta_title', 'th', false) ?? '') }}" placeholder="ชื่อหน้าสำหรับเครื่องมือค้นหา" class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        </x-admin.form-group>
                        <x-admin.form-group label="Meta Description (TH)" name="meta_description.th">
                            <textarea name="meta_description[th]" rows="3" placeholder="คำอธิบายสำหรับผลการค้นหา" class="w-full px-4 py-2.5 bg-surface-low rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition resize-y">{{ old('meta_description.th', $settings->getTranslation('meta_description', 'th', false) ?? '') }}</textarea>
                        </x-admin.form-group>
                    </div>
                    <div class="mt-6 pt-6 border-t border-outline/10">
                        <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-3">Search Preview</p>
                        <div class="bg-surface-low rounded-xl p-4">
                            <p class="text-base text-blue-700 font-medium line-clamp-1">{{ $settings->getTranslation('meta_title', 'en', false) ?? $settings->getTranslation('site_name', 'en', false) ?? 'Your Site Title' }}</p>
                            <p class="text-xs text-emerald-700 mt-0.5">{{ url('/') }}</p>
                            <p class="text-sm text-on-surface/60 mt-1 line-clamp-2">{{ $settings->getTranslation('meta_description', 'en', false) ?? $settings->getTranslation('site_description', 'en', false) ?? 'Your site description will appear here.' }}</p>
                        </div>
                    </div>
                </x-admin.card>
            </div>

            {{-- Submit (for General / Contact / SEO tabs) --}}
            <div x-show="activeTab !== 'social'" class="mt-8 flex items-center gap-3">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Save Settings
                </button>
            </div>
        </div>
    </form>

    <div class="max-w-3xl">
            {{-- Tab 3: Social Links (outside main form to avoid nested forms) --}}
            <div x-show="activeTab === 'social'" x-cloak x-data="socialManager()">
                {{-- Add New --}}
                <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 mb-6">
                    <div class="px-6 py-4 flex items-center justify-between cursor-pointer" @click="addOpen = !addOpen">
                        <h3 class="text-base font-semibold text-on-surface">Add New Social Link</h3>
                        <svg class="w-5 h-5 text-on-surface/40 transition-transform" :class="{ 'rotate-180': addOpen }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                    </div>
                    <div x-show="addOpen" x-collapse x-cloak class="px-6 pb-5 border-t border-gray-100 pt-4">
                        <form @submit.prevent="addLink($event)" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <x-admin.form-group label="Name" name="name" required>
                                    <input type="text" name="name" x-ref="addName" placeholder="e.g. Facebook, Line, TikTok" required
                                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                                </x-admin.form-group>
                                <x-admin.form-group label="URL" name="url" required>
                                    <input type="url" name="url" x-ref="addUrl" placeholder="https://..." required
                                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                                </x-admin.form-group>
                            </div>
                            <div class="flex items-end gap-4">
                                <div class="flex-1">
                                    <x-admin.form-group label="Icon Image" name="icon">
                                        <input type="file" name="icon" x-ref="addIcon" accept="image/*"
                                               class="w-full text-sm text-on-surface/60 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition">
                                    </x-admin.form-group>
                                    <p class="text-xs text-on-surface/40 -mt-3">PNG or SVG icon, max 1MB.</p>
                                </div>
                                <label class="flex items-center gap-2 cursor-pointer pb-5">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-primary bg-surface-low border-gray-300 rounded focus:ring-primary/20">
                                    <span class="text-sm text-on-surface">Active</span>
                                </label>
                            </div>
                            <div class="flex items-center gap-3">
                                <button type="submit" :disabled="adding"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150 disabled:opacity-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    <span x-text="adding ? 'Adding...' : 'Add Social Link'"></span>
                                </button>
                                <span x-show="addSuccess" x-transition x-cloak class="text-sm text-emerald-600 font-medium">✓ Added!</span>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Existing Links --}}
                <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-base font-semibold text-on-surface">Social Links (<span x-text="linkCount">{{ $socialLinks->count() }}</span>)</h3>
                    </div>

                    <div id="social-sortable">
                        @foreach($socialLinks as $link)
                            <div class="social-row px-6 py-4 border-b border-gray-50 last:border-b-0 hover:bg-surface-low/30 transition-colors"
                                 data-id="{{ $link->id }}" x-data="{ editing: false }">
                                <div x-show="!editing" class="flex items-center gap-4">
                                    <div class="cursor-grab active:cursor-grabbing drag-handle text-on-surface/20 hover:text-on-surface/50 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                                    </div>
                                    <div class="w-10 h-10 rounded-lg bg-surface-low flex items-center justify-center overflow-hidden flex-shrink-0">
                                        @if($link->icon)
                                            <img src="{{ asset('storage/' . $link->icon) }}" alt="{{ $link->name }}" class="w-6 h-6 object-contain">
                                        @else
                                            <svg class="w-5 h-5 text-on-surface/30" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"/></svg>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-on-surface">{{ $link->name }}</p>
                                        <p class="text-xs text-on-surface/40 truncate">{{ $link->url }}</p>
                                    </div>
                                    <button type="button" onclick="toggleSocial({{ $link->id }}, this)"
                                            class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 {{ $link->is_active ? 'bg-primary' : 'bg-gray-200' }}" role="switch">
                                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 {{ $link->is_active ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                    </button>
                                    <div class="flex items-center gap-1">
                                        <button @click="editing = true" class="p-2 rounded-lg text-on-surface/40 hover:text-primary hover:bg-primary/10 transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg></button>
                                        <form action="{{ route('admin.social-links.destroy', $link) }}" method="POST" x-data @submit.prevent="if(confirm('Delete?')) $el.submit()">@csrf @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg text-on-surface/40 hover:text-red-600 hover:bg-red-50 transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg></button>
                                        </form>
                                    </div>
                                </div>
                                <div x-show="editing" x-cloak>
                                    <form method="POST" action="{{ route('admin.social-links.update', $link) }}" enctype="multipart/form-data" class="space-y-3">@csrf @method('PUT')
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                            <input type="text" name="name" value="{{ $link->name }}" required class="w-full px-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                                            <input type="url" name="url" value="{{ $link->url }}" required class="w-full px-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                                        </div>
                                        <div class="flex items-center gap-4">
                                            @if($link->icon)<img src="{{ asset('storage/' . $link->icon) }}" class="w-8 h-8 object-contain rounded" alt="">@endif
                                            <input type="file" name="icon" accept="image/*" class="flex-1 text-sm text-on-surface/60 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-primary/10 file:text-primary">
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <label class="flex items-center gap-2"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" {{ $link->is_active ? 'checked' : '' }} class="w-4 h-4 text-primary rounded"><span class="text-sm">Active</span></label>
                                            <button type="submit" class="px-4 py-2 bg-primary text-white text-sm font-semibold rounded-xl">Save</button>
                                            <button type="button" @click="editing = false" class="px-4 py-2 bg-gray-100 text-on-surface text-sm rounded-xl">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div id="social-empty" class="px-6 py-12 text-center {{ $socialLinks->count() > 0 ? 'hidden' : '' }}">
                        <p class="text-sm text-on-surface/50">No social links yet. Add one above.</p>
                    </div>
                </div>

                <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
                <script>
                function socialManager() {
                    return {
                        addOpen: true,
                        adding: false,
                        addSuccess: false,
                        linkCount: {{ $socialLinks->count() }},

                        async addLink(e) {
                            this.adding = true;
                            this.addSuccess = false;
                            const form = e.target;
                            const formData = new FormData(form);

                            try {
                                const res = await fetch('{{ route("admin.social-links.store") }}', {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                        'Accept': 'application/json',
                                    },
                                    body: formData,
                                });
                                const data = await res.json();

                                if (data.success) {
                                    this.linkCount++;
                                    this.addSuccess = true;
                                    setTimeout(() => this.addSuccess = false, 2000);

                                    // Append new row
                                    const list = document.getElementById('social-sortable');
                                    const empty = document.getElementById('social-empty');
                                    if (empty) empty.classList.add('hidden');

                                    const link = data.link;
                                    const iconHtml = link.icon
                                        ? `<img src="${link.icon}" class="w-6 h-6 object-contain" alt="">`
                                        : `<svg class="w-5 h-5 text-on-surface/30" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"/></svg>`;

                                    const row = document.createElement('div');
                                    row.className = 'social-row px-6 py-4 border-b border-gray-50 last:border-b-0 hover:bg-surface-low/30 transition-colors';
                                    row.dataset.id = link.id;
                                    row.innerHTML = `
                                        <div class="flex items-center gap-4">
                                            <div class="cursor-grab active:cursor-grabbing drag-handle text-on-surface/20 hover:text-on-surface/50 transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                                            </div>
                                            <div class="w-10 h-10 rounded-lg bg-surface-low flex items-center justify-center overflow-hidden flex-shrink-0">${iconHtml}</div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-semibold text-on-surface">${link.name}</p>
                                                <p class="text-xs text-on-surface/40 truncate">${link.url}</p>
                                            </div>
                                            <button type="button" onclick="toggleSocial(${link.id}, this)"
                                                    class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ${link.is_active ? 'bg-primary' : 'bg-gray-200'}" role="switch">
                                                <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ${link.is_active ? 'translate-x-5' : 'translate-x-0'}"></span>
                                            </button>
                                        </div>`;
                                    list.appendChild(row);

                                    // Reset form
                                    form.reset();
                                    form.querySelector('[name="is_active"][type="checkbox"]').checked = true;
                                }
                            } catch (err) {
                                alert('Error adding link. Please try again.');
                            }
                            this.adding = false;
                        },
                    }
                }

                document.addEventListener('DOMContentLoaded', function () {
                    const el = document.getElementById('social-sortable');
                    if (el) {
                        new Sortable(el, {
                            handle: '.drag-handle', animation: 150, ghostClass: 'opacity-30',
                            onEnd: () => {
                                const items = [...el.querySelectorAll('[data-id]')].map(el => el.dataset.id);
                                fetch('{{ route("admin.social-links.reorder") }}', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                                    body: JSON.stringify({ items }),
                                });
                            },
                        });
                    }
                });

                function toggleSocial(id, btn) {
                    fetch(`/admin/social-links/${id}/toggle`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            const span = btn.querySelector('span');
                            if (data.is_active) {
                                btn.classList.remove('bg-gray-200'); btn.classList.add('bg-primary');
                                span.classList.remove('translate-x-0'); span.classList.add('translate-x-5');
                            } else {
                                btn.classList.remove('bg-primary'); btn.classList.add('bg-gray-200');
                                span.classList.remove('translate-x-5'); span.classList.add('translate-x-0');
                            }
                        }
                    });
                }
                </script>
            </div>

    </div>
</div>
@endsection

@extends('admin.layouts.app')

@section('title', 'Section Preview')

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
                <h2 class="text-2xl font-display font-bold text-on-surface">Section Preview</h2>
                <p class="mt-1 text-sm text-on-surface/50">Preview: <span class="font-mono text-primary">{{ $section->section_key }}</span></p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.versions.index', ['section', $section->id]) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-low text-on-surface/70 text-sm font-medium hover:bg-surface-high transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Version History
            </a>
            <a href="{{ route('admin.sections.edit', $section) }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit Section
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Hero Preview --}}
        <div class="lg:col-span-2">
            <div class="bg-surface-lowest rounded-xl shadow-card border border-outline/10 overflow-hidden">
                {{-- Live Preview Label --}}
                <div class="px-6 py-3 border-b border-outline/10 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-label font-semibold text-on-surface/50 uppercase tracking-wider">Live Preview</span>
                </div>

                {{-- Hero Preview Area --}}
                <div class="relative min-h-[400px] bg-on-surface/5 overflow-hidden">
                    @if($section->background_image)
                        <img src="{{ asset('storage/' . $section->background_image) }}"
                             alt="{{ $section->headline }}"
                             class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-black/40 to-transparent"></div>
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-primary/5"></div>
                    @endif

                    <div class="relative z-10 p-10 flex flex-col justify-end h-full min-h-[400px]">
                        {{-- Badge --}}
                        @if($section->badge_text)
                            <div class="mb-auto">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-label font-bold uppercase tracking-widest
                                             {{ $section->background_image ? 'bg-white/20 text-white backdrop-blur-sm' : 'bg-primary/10 text-primary' }}">
                                    {{ $section->badge_text }}
                                </span>
                            </div>
                        @endif

                        <div class="{{ $section->background_image ? 'text-white' : 'text-on-surface' }}">
                            <h1 class="text-3xl lg:text-4xl font-display font-bold mb-3 leading-tight">
                                {{ $section->headline ?? 'No headline set' }}
                            </h1>
                            @if($section->subheadline)
                                <p class="text-lg opacity-80 mb-6 max-w-2xl">{{ $section->subheadline }}</p>
                            @endif

                            {{-- CTA Buttons --}}
                            <div class="flex flex-wrap gap-3">
                                @if($section->cta_text_1)
                                    <a href="{{ $section->cta_link_1 ?? '#' }}"
                                       class="inline-flex items-center px-6 py-3 rounded-full text-sm font-semibold shadow-ambient transition-transform hover:scale-[1.02]
                                              {{ $section->background_image ? 'bg-white text-on-surface' : 'bg-primary text-white' }}">
                                        {{ $section->cta_text_1 }}
                                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                                    </a>
                                @endif
                                @if($section->cta_text_2)
                                    <a href="{{ $section->cta_link_2 ?? '#' }}"
                                       class="inline-flex items-center px-6 py-3 rounded-full text-sm font-semibold border transition-transform hover:scale-[1.02]
                                              {{ $section->background_image ? 'border-white/50 text-white hover:bg-white/10' : 'border-primary/30 text-primary hover:bg-primary/5' }}">
                                        {{ $section->cta_text_2 }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Content Body --}}
                @if($section->content)
                    <div class="px-10 py-6 border-t border-outline/10">
                        <h4 class="text-xs font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-3">Content Body</h4>
                        <div class="prose prose-sm max-w-none text-on-surface/70">
                            {!! nl2br(e($section->content)) !!}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Metadata Panel --}}
        <div class="space-y-6">
            {{-- Status --}}
            <x-admin.card title="Status">
                <div class="flex items-center gap-3">
                    <x-admin.status-badge :status="$section->is_active ? 'active' : 'inactive'" />
                    <span class="text-sm text-on-surface/60">{{ $section->is_active ? 'Visible on public site' : 'Hidden from public site' }}</span>
                </div>
            </x-admin.card>

            {{-- Details --}}
            <x-admin.card title="Details">
                <div class="space-y-4">
                    <div>
                        <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Section Key</p>
                        <p class="text-sm font-mono font-medium text-on-surface bg-surface-low px-3 py-2 rounded-lg">{{ $section->section_key }}</p>
                    </div>

                    @if($section->link)
                        <div>
                            <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Link</p>
                            <a href="{{ $section->link }}" target="_blank" class="text-sm text-primary hover:underline break-all">{{ $section->link }}</a>
                        </div>
                    @endif

                    <div>
                        <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Sort Order</p>
                        <p class="text-sm text-on-surface/70">{{ $section->sort_order ?? 0 }}</p>
                    </div>

                    <div class="border-t border-outline/10 pt-4">
                        <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Created</p>
                        <p class="text-sm text-on-surface/70">{{ $section->created_at?->format('M d, Y \a\t H:i') }}</p>
                    </div>

                    <div>
                        <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Last Updated</p>
                        <p class="text-sm text-on-surface/70">{{ $section->updated_at?->format('M d, Y \a\t H:i') }}</p>
                    </div>
                </div>
            </x-admin.card>

            {{-- CTA Details --}}
            @if($section->cta_text_1 || $section->cta_text_2)
                <x-admin.card title="CTA Buttons">
                    <div class="space-y-4">
                        @if($section->cta_text_1)
                            <div>
                                <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Button 1</p>
                                <p class="text-sm font-medium text-on-surface">{{ $section->cta_text_1 }}</p>
                                @if($section->cta_link_1)
                                    <p class="text-xs text-primary mt-0.5 truncate">{{ $section->cta_link_1 }}</p>
                                @endif
                            </div>
                        @endif
                        @if($section->cta_text_2)
                            <div>
                                <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Button 2</p>
                                <p class="text-sm font-medium text-on-surface">{{ $section->cta_text_2 }}</p>
                                @if($section->cta_link_2)
                                    <p class="text-xs text-primary mt-0.5 truncate">{{ $section->cta_link_2 }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </x-admin.card>
            @endif

            {{-- Translations --}}
            <x-admin.card title="Translations" x-data="{ previewLang: 'en' }">
                <div class="flex gap-1 mb-4 bg-surface-low rounded-xl p-1">
                    <button type="button" @click="previewLang = 'en'"
                            :class="previewLang === 'en' ? 'bg-white shadow-sm text-primary font-semibold' : 'text-on-surface/50'"
                            class="flex-1 px-3 py-1.5 rounded-lg text-xs transition-all">English</button>
                    <button type="button" @click="previewLang = 'th'"
                            :class="previewLang === 'th' ? 'bg-white shadow-sm text-primary font-semibold' : 'text-on-surface/50'"
                            class="flex-1 px-3 py-1.5 rounded-lg text-xs transition-all">ไทย</button>
                </div>

                <div x-show="previewLang === 'en'" class="space-y-3">
                    <div>
                        <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Headline</p>
                        <p class="text-sm text-on-surface">{{ $section->getTranslation('headline', 'en', false) ?: '---' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Subheadline</p>
                        <p class="text-sm text-on-surface/70">{{ $section->getTranslation('subheadline', 'en', false) ?: '---' }}</p>
                    </div>
                </div>

                <div x-show="previewLang === 'th'" x-cloak class="space-y-3">
                    <div>
                        <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Headline</p>
                        <p class="text-sm text-on-surface">{{ $section->getTranslation('headline', 'th', false) ?: '---' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Subheadline</p>
                        <p class="text-sm text-on-surface/70">{{ $section->getTranslation('subheadline', 'th', false) ?: '---' }}</p>
                    </div>
                </div>
            </x-admin.card>
        </div>
    </div>
</div>
@endsection

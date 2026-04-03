@extends('admin.layouts.app')

@section('title', 'Page Sections')

@section('content')
<div>
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-display font-bold text-on-surface">Page Sections</h2>
            <p class="mt-1 text-sm text-on-surface/50">Control the primary visual narrative of the TSIA public portal.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.sections.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add Section
            </a>
        </div>
    </div>

    @if($sections->count())
        <div class="space-y-6">
            @foreach($sections as $section)
                <div class="bg-surface-lowest rounded-xl shadow-card border border-outline/10 overflow-hidden">
                    <div class="flex flex-col lg:flex-row">
                        {{-- Preview Area --}}
                        <div class="relative lg:w-2/3 min-h-[280px] bg-on-surface/5 overflow-hidden">
                            @if($section->background_image)
                                <img src="{{ asset('storage/' . $section->background_image) }}"
                                     alt="{{ $section->headline }}"
                                     class="absolute inset-0 w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-black/40 to-transparent"></div>
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-primary/5 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-primary/20" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/>
                                    </svg>
                                </div>
                            @endif

                            {{-- Content overlay --}}
                            <div class="relative z-10 p-8 flex flex-col justify-end h-full min-h-[280px]">
                                {{-- Badge --}}
                                <div class="mb-auto">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-label font-bold uppercase tracking-widest
                                                 {{ $section->background_image ? 'bg-white/20 text-white backdrop-blur-sm' : 'bg-primary/10 text-primary' }}">
                                        {{ strtoupper(str_replace('_', ' ', $section->section_key)) }}
                                    </span>
                                </div>

                                {{-- Text --}}
                                <div class="{{ $section->background_image ? 'text-white' : 'text-on-surface' }}">
                                    <h3 class="text-2xl lg:text-3xl font-display font-bold mb-2 line-clamp-2">
                                        {{ $section->headline ?? 'No headline set' }}
                                    </h3>
                                    @if($section->subheadline)
                                        <p class="text-base opacity-80 mb-4 line-clamp-2">{{ $section->subheadline }}</p>
                                    @endif

                                    {{-- CTA Buttons Preview --}}
                                    <div class="flex flex-wrap gap-3 mt-2">
                                        @if($section->cta_text_1)
                                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold
                                                         {{ $section->background_image ? 'bg-white text-on-surface' : 'bg-primary text-white' }}">
                                                {{ $section->cta_text_1 }}
                                            </span>
                                        @endif
                                        @if($section->cta_text_2)
                                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold border
                                                         {{ $section->background_image ? 'border-white/50 text-white' : 'border-primary/30 text-primary' }}">
                                                {{ $section->cta_text_2 }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Info Sidebar --}}
                        <div class="lg:w-1/3 p-6 flex flex-col justify-between border-t lg:border-t-0 lg:border-l border-outline/10">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <x-admin.status-badge :status="$section->is_active ? 'active' : 'inactive'" />
                                    <span class="text-xs text-on-surface/40 font-label">Sort: {{ $section->sort_order ?? 0 }}</span>
                                </div>

                                <div class="space-y-3 mb-6">
                                    <div>
                                        <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Section Key</p>
                                        <p class="text-sm font-medium text-on-surface font-mono bg-surface-low px-2 py-1 rounded-lg">{{ $section->section_key }}</p>
                                    </div>
                                    @if($section->link)
                                        <div>
                                            <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Link</p>
                                            <p class="text-sm text-primary truncate">{{ $section->link }}</p>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Last Updated</p>
                                        <p class="text-sm text-on-surface/60">{{ $section->updated_at?->format('M d, Y \a\t H:i') }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex flex-col gap-2">
                                <a href="{{ route('admin.sections.edit', $section) }}"
                                   class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-primary/10 text-primary text-sm font-semibold hover:bg-primary/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Edit Canvas
                                </a>
                                <a href="{{ route('admin.sections.show', $section) }}"
                                   class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-surface-low text-on-surface/70 text-sm font-medium hover:bg-surface-high transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg>
                                    Replace Media
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $sections->links('pagination::tailwind') }}
        </div>
    @else
        {{-- Empty State --}}
        <div class="flex flex-col items-center justify-center py-24">
            <div class="w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center mb-5">
                <svg class="w-10 h-10 text-primary/40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/>
                </svg>
            </div>
            <h3 class="text-lg font-display font-bold text-on-surface mb-1">No page sections yet</h3>
            <p class="text-sm text-on-surface/50 mb-6">Create your first hero section to showcase on the public portal.</p>
            <a href="{{ route('admin.sections.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Create your first section
            </a>
        </div>
    @endif
</div>
@endsection

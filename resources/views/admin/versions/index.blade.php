@extends('admin.layouts.app')

@section('title', 'Version History')

@section('content')
<div>
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ url()->previous() }}"
               class="p-2 rounded-xl bg-surface-low hover:bg-surface-high transition-colors">
                <svg class="w-5 h-5 text-on-surface/60" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            </a>
            <div>
                <h2 class="text-2xl font-display font-bold text-on-surface">Version History</h2>
                @if(isset($subject))
                    <p class="mt-1 text-sm text-on-surface/50">
                        Tracking changes for: <span class="font-semibold text-primary">{{ $subject->headline ?? $subject->title ?? $subject->name ?? class_basename($subject) }}</span>
                    </p>
                @else
                    <p class="mt-1 text-sm text-on-surface/50">Browse all recorded content changes.</p>
                @endif
            </div>
        </div>
    </div>

    @if($versions->count())
        {{-- Timeline --}}
        <div class="relative">
            {{-- Timeline line --}}
            <div class="absolute left-6 top-0 bottom-0 w-px bg-outline/20 hidden sm:block"></div>

            <div class="space-y-4">
                @foreach($versions as $version)
                    <div class="relative flex gap-4 sm:gap-6" x-data="{ expanded: false }">
                        {{-- Timeline dot --}}
                        <div class="hidden sm:flex flex-shrink-0 w-12 items-start justify-center pt-6 z-10">
                            <div class="w-3 h-3 rounded-full border-2 border-primary bg-surface-lowest"></div>
                        </div>

                        {{-- Version Card --}}
                        <div class="flex-1 bg-surface-lowest rounded-xl shadow-card border border-outline/10 overflow-hidden">
                            <div class="px-6 py-4">
                                {{-- Header row --}}
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-3">
                                    <div class="flex items-center gap-3">
                                        {{-- Admin avatar --}}
                                        @if($version->admin)
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary to-primary-container flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                                {{ strtoupper(substr($version->admin->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-semibold text-on-surface">{{ $version->admin->name }}</p>
                                                <p class="text-xs text-on-surface/40">{{ $version->created_at->format('M d, Y \a\t H:i:s') }}</p>
                                            </div>
                                        @else
                                            <div class="w-8 h-8 rounded-full bg-surface-low flex items-center justify-center text-on-surface/30 text-xs font-bold flex-shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0"/></svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-semibold text-on-surface/50">System</p>
                                                <p class="text-xs text-on-surface/40">{{ $version->created_at->format('M d, Y \a\t H:i:s') }}</p>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Restore button --}}
                                    <form method="POST" action="{{ route('admin.versions.restore', $version) }}"
                                          onsubmit="return confirm('Are you sure you want to restore this version? Current content will be overwritten.')">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-primary/10 text-primary text-xs font-semibold hover:bg-primary/20 transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>
                                            Restore
                                        </button>
                                    </form>
                                </div>

                                {{-- Change details --}}
                                <div class="bg-surface-low/50 rounded-xl p-4">
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-label font-bold uppercase tracking-widest bg-primary/10 text-primary">
                                            {{ $version->field_name ?? 'Content' }}
                                        </span>
                                        @if($version->reason)
                                            <span class="text-xs text-on-surface/40 italic">-- {{ $version->reason }}</span>
                                        @endif
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        {{-- Old Value --}}
                                        <div>
                                            <p class="text-[10px] font-label font-semibold text-red-500/70 uppercase tracking-wider mb-1.5 flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6"/></svg>
                                                Previous Value
                                            </p>
                                            <div class="bg-red-50/50 rounded-lg p-3 border border-red-100/50">
                                                @if($version->old_value)
                                                    <p class="text-sm text-on-surface/70 line-clamp-3" :class="{ 'line-clamp-none': expanded }">
                                                        {{ $version->old_value }}
                                                    </p>
                                                @else
                                                    <p class="text-sm text-on-surface/30 italic">Empty</p>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- New Value --}}
                                        <div>
                                            <p class="text-[10px] font-label font-semibold text-emerald-600/70 uppercase tracking-wider mb-1.5 flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6"/></svg>
                                                New Value
                                            </p>
                                            <div class="bg-emerald-50/50 rounded-lg p-3 border border-emerald-100/50">
                                                @if($version->new_value)
                                                    <p class="text-sm text-on-surface/70 line-clamp-3" :class="{ 'line-clamp-none': expanded }">
                                                        {{ $version->new_value }}
                                                    </p>
                                                @else
                                                    <p class="text-sm text-on-surface/30 italic">Empty</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Expand/Collapse toggle --}}
                                    @if($version->old_value && strlen($version->old_value) > 150 || $version->new_value && strlen($version->new_value) > 150)
                                        <button type="button" @click="expanded = !expanded"
                                                class="mt-3 text-xs font-medium text-primary hover:text-primary-dark transition-colors flex items-center gap-1">
                                            <span x-text="expanded ? 'Show less' : 'Show full content'"></span>
                                            <svg class="w-3 h-3 transition-transform" :class="{ 'rotate-180': expanded }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $versions->withQueryString()->links('pagination::tailwind') }}
        </div>
    @else
        {{-- Empty State --}}
        <div class="flex flex-col items-center justify-center py-24">
            <div class="w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center mb-5">
                <svg class="w-10 h-10 text-primary/40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-lg font-display font-bold text-on-surface mb-1">No version history</h3>
            <p class="text-sm text-on-surface/50 mb-6">Changes will be recorded here when content is updated.</p>
            <a href="{{ url()->previous() }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-surface-low text-on-surface/70 text-sm font-medium hover:bg-surface-high transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                Go Back
            </a>
        </div>
    @endif
</div>
@endsection

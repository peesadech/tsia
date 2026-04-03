@extends('admin.layouts.app')

@section('title', 'Personnel Management')

@section('content')
<div x-data="personnelManager()" x-cloak>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-display font-bold text-on-surface">Personnel Management</h2>
            <p class="mt-1 text-sm text-on-surface/50">Manage organization members and their public profiles.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.positions.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-sm font-medium text-on-surface hover:bg-surface-low transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                Positions
            </a>
            <a href="{{ route('admin.departments.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-sm font-medium text-on-surface hover:bg-surface-low transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 0-.008.008"/></svg>
                Departments
            </a>
            <a href="{{ route('admin.personnel.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add Member
            </a>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-admin.stat-card :value="$totalActive" label="Active Members" color="primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
        </x-admin.stat-card>
        <x-admin.stat-card :value="$totalFeatured" label="Featured Members" color="amber">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
        </x-admin.stat-card>
        <x-admin.stat-card :value="$totalDepartments" label="Departments" color="blue">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 0-.008.008"/></svg>
        </x-admin.stat-card>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 p-4 mb-6">
        <form method="GET" action="{{ route('admin.personnel.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[200px]">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-on-surface/30" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email, position..."
                       class="w-full pl-10 pr-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
            </div>
            <select name="department" class="px-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
            <select name="status" class="px-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="">All Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-primary/10 text-primary rounded-xl text-sm font-semibold hover:bg-primary/20 transition">Filter</button>
            @if(request()->hasAny(['search', 'department', 'status']))
                <a href="{{ route('admin.personnel.index') }}" class="px-3 py-2 text-sm text-on-surface/50 hover:text-on-surface transition">Clear</a>
            @endif
        </form>
    </div>

    {{-- Personnel List --}}
    <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-base font-semibold text-on-surface">Members Directory ({{ $personnel->count() }})</h3>
            <a href="{{ route('personnel', ['locale' => 'en']) }}" target="_blank"
               class="inline-flex items-center gap-1.5 text-xs text-primary hover:text-primary-dark font-medium transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                View Public Page
            </a>
        </div>

        @if($personnel->count() > 0)
            <div id="sortable-list">
                @foreach($personnel as $person)
                    <div class="group flex items-center gap-4 px-6 py-4 border-b border-gray-50 last:border-b-0 hover:bg-surface-low/30 transition-colors"
                         data-id="{{ $person->id }}">
                        {{-- Drag Handle --}}
                        <div class="cursor-grab active:cursor-grabbing drag-handle text-on-surface/20 hover:text-on-surface/50 transition hidden md:block flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                        </div>

                        {{-- Photo --}}
                        <div class="w-12 h-12 rounded-full bg-surface-low flex items-center justify-center overflow-hidden flex-shrink-0 ring-2 ring-white shadow-sm">
                            @if($person->image)
                                <img src="{{ asset('storage/' . $person->image) }}" alt="{{ $person->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-sm font-bold text-on-surface/30">{{ $person->initials }}</span>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-semibold text-on-surface truncate">{{ $person->name }}</p>
                                @if($person->is_featured)
                                    <svg class="w-4 h-4 text-amber-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
                                @endif
                            </div>
                            <p class="text-xs text-on-surface/50 mt-0.5">
                                {{ $person->display_position ?? '—' }}
                                @if($person->department)
                                    <span class="text-primary/60">· {{ $person->department->name }}</span>
                                @endif
                            </p>
                        </div>

                        {{-- Email --}}
                        <div class="hidden lg:block text-sm text-on-surface/60 min-w-[180px]">
                            {{ $person->email ?? '—' }}
                        </div>

                        {{-- Toggle --}}
                        <div class="flex-shrink-0">
                            <button type="button"
                                    @click="toggleItem({{ $person->id }}, $event)"
                                    class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary/20 focus:ring-offset-2 {{ $person->is_active ? 'bg-primary' : 'bg-gray-200' }}"
                                    role="switch">
                                <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $person->is_active ? 'translate-x-5' : 'translate-x-0' }}"></span>
                            </button>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-1 flex-shrink-0">
                            <a href="{{ route('admin.personnel.edit', $person) }}"
                               class="p-2 rounded-lg text-on-surface/40 hover:text-primary hover:bg-primary/10 transition" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                            </a>
                            <form action="{{ route('admin.personnel.destroy', $person) }}" method="POST"
                                  x-data @submit.prevent="if (confirm('Delete &quot;{{ addslashes($person->name) }}&quot;? This action cannot be undone.')) $el.submit()">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg text-on-surface/40 hover:text-red-600 hover:bg-red-50 transition" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Empty State --}}
            <div class="px-6 py-16 text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-surface-low flex items-center justify-center">
                    <svg class="w-8 h-8 text-on-surface/20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                </div>
                <h3 class="text-base font-semibold text-on-surface mb-1">No members yet</h3>
                <p class="text-sm text-on-surface/50 mb-6">Start building your organization directory by adding the first member.</p>
                <a href="{{ route('admin.personnel.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Add First Member
                </a>
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script>
function personnelManager() {
    return {
        init() {
            const el = document.getElementById('sortable-list');
            if (el) {
                new Sortable(el, {
                    handle: '.drag-handle',
                    animation: 150,
                    ghostClass: 'opacity-30',
                    onEnd: () => {
                        const items = [...el.querySelectorAll('[data-id]')].map(el => el.dataset.id);
                        fetch('{{ route("admin.personnel.reorder") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ items }),
                        });
                    },
                });
            }
        },
        toggleItem(id, event) {
            const btn = event.currentTarget;
            fetch(`/admin/personnel/${id}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const span = btn.querySelector('span');
                    if (data.is_active) {
                        btn.classList.remove('bg-gray-200');
                        btn.classList.add('bg-primary');
                        span.classList.remove('translate-x-0');
                        span.classList.add('translate-x-5');
                    } else {
                        btn.classList.remove('bg-primary');
                        btn.classList.add('bg-gray-200');
                        span.classList.remove('translate-x-5');
                        span.classList.add('translate-x-0');
                    }
                }
            });
        },
    }
}
</script>
@endsection

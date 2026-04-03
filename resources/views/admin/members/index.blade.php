@extends('admin.layouts.app')

@section('title', 'Member Management')

@section('content')
<div>
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-display font-bold text-on-surface">Member Management</h2>
            <p class="mt-1 text-sm text-on-surface/50">Manage organization memberships and applications.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.member-types.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-sm font-medium text-on-surface hover:bg-surface-low transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/></svg>
                Member Types
            </a>
            <a href="{{ route('admin.members.export') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-sm font-medium text-on-surface hover:bg-surface-low transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                Export CSV
            </a>
            <a href="{{ route('admin.members.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add Member
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <x-admin.stat-card :value="$stats['total']" label="Total Members" color="primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
        </x-admin.stat-card>
        <x-admin.stat-card :value="$stats['pending']" label="Pending Approval" color="amber">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-admin.stat-card>
        <x-admin.stat-card :value="$stats['approved']" label="Approved" color="primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-admin.stat-card>
        <x-admin.stat-card :value="$stats['suspended']" label="Suspended" color="red">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
        </x-admin.stat-card>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 p-4 mb-6">
        <form method="GET" action="{{ route('admin.members.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[200px]">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-on-surface/30" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email, code, org..."
                       class="w-full pl-10 pr-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
            </div>
            <select name="status" class="px-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
            <select name="member_type" class="px-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="">All Types</option>
                @foreach($memberTypes as $mt)
                    <option value="{{ $mt->id }}" {{ request('member_type') == $mt->id ? 'selected' : '' }}>{{ $mt->name }}</option>
                @endforeach
            </select>
            <select name="sort" class="px-4 py-2 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest</option>
                <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Name</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-primary/10 text-primary rounded-xl text-sm font-semibold hover:bg-primary/20 transition">Filter</button>
            @if(request()->hasAny(['search','status','member_type','sort']))
                <a href="{{ route('admin.members.index') }}" class="px-3 py-2 text-sm text-on-surface/50 hover:text-on-surface transition">Clear</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 overflow-hidden">
        @if($members->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider">
                            <th class="px-5 py-3 text-left">Member</th>
                            <th class="px-4 py-3 text-left">Type</th>
                            <th class="px-4 py-3 text-left hidden lg:table-cell">Organization</th>
                            <th class="px-4 py-3 text-left hidden md:table-cell">Registered</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($members as $member)
                            <tr class="hover:bg-surface-low/30 transition-colors">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-surface-low flex items-center justify-center overflow-hidden flex-shrink-0 ring-2 ring-white shadow-sm">
                                            @if($member->profile_image)
                                                <img src="{{ asset('storage/' . $member->profile_image) }}" class="w-full h-full object-cover" alt="">
                                            @else
                                                <span class="text-xs font-bold text-on-surface/30">{{ $member->initials }}</span>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.members.show', $member) }}" class="text-sm font-semibold text-on-surface hover:text-primary transition truncate block">{{ $member->full_name }}</a>
                                            <p class="text-xs text-on-surface/50">{{ $member->email }}</p>
                                            @if($member->member_code)
                                                <p class="text-[10px] text-primary/60 font-mono">{{ $member->member_code }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-xs text-on-surface/60">{{ $member->memberType?->name ?? '—' }}</span>
                                </td>
                                <td class="px-4 py-3 hidden lg:table-cell">
                                    <span class="text-xs text-on-surface/60 truncate block max-w-[150px]">{{ $member->organization_name ?? '—' }}</span>
                                </td>
                                <td class="px-4 py-3 hidden md:table-cell">
                                    <span class="text-xs text-on-surface/50">{{ $member->created_at->format('d M Y') }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @php
                                        $badgeStyle = match($member->status) {
                                            'approved' => 'bg-emerald-100 text-emerald-800',
                                            'pending' => 'bg-amber-100 text-amber-800',
                                            'rejected' => 'bg-red-100 text-red-800',
                                            'suspended' => 'bg-gray-100 text-gray-600',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeStyle }}">{{ ucfirst($member->status) }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.members.show', $member) }}" class="p-2 rounded-lg text-on-surface/40 hover:text-primary hover:bg-primary/10 transition" title="View">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        </a>
                                        @if($member->status === 'pending')
                                            <form action="{{ route('admin.members.approve', $member) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="p-2 rounded-lg text-on-surface/40 hover:text-emerald-600 hover:bg-emerald-50 transition" title="Approve">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.members.destroy', $member) }}" method="POST" x-data @submit.prevent="if(confirm('Delete this member?')) $el.submit()">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg text-on-surface/40 hover:text-red-600 hover:bg-red-50 transition" title="Delete">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4 border-t border-gray-100">
                {{ $members->links() }}
            </div>
        @else
            <div class="px-6 py-16 text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-surface-low flex items-center justify-center">
                    <svg class="w-8 h-8 text-on-surface/20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                </div>
                <h3 class="text-base font-semibold text-on-surface mb-1">No members found</h3>
                <p class="text-sm text-on-surface/50">Members will appear here when they register through the website.</p>
            </div>
        @endif
    </div>
</div>
@endsection

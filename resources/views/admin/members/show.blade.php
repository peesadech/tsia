@extends('admin.layouts.app')

@section('title', 'Member: ' . $member->full_name)

@section('content')
<div class="max-w-5xl">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-display font-bold text-on-surface">{{ $member->full_name }}</h2>
            <p class="mt-1 text-sm text-on-surface/50">
                @if($member->member_code)<span class="font-mono text-primary">{{ $member->member_code }}</span> · @endif
                Registered {{ $member->created_at->format('d M Y, H:i') }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.members.edit', $member) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-sm font-medium text-on-surface hover:bg-surface-low transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                Edit
            </a>
            <a href="{{ route('admin.members.index') }}" class="text-sm text-on-surface/50 hover:text-on-surface transition ml-2">&larr; Back</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Profile Card --}}
            <x-admin.card title="Member Information">
                <div class="flex items-start gap-5 mb-6">
                    <div class="w-20 h-20 rounded-full bg-surface-low flex items-center justify-center overflow-hidden flex-shrink-0 ring-4 ring-white shadow-md">
                        @if($member->profile_image)
                            <img src="{{ asset('storage/' . $member->profile_image) }}" class="w-full h-full object-cover" alt="">
                        @else
                            <span class="text-xl font-bold text-on-surface/30">{{ $member->initials }}</span>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-on-surface">{{ $member->full_name }}</h3>
                        <p class="text-sm text-on-surface/50">{{ $member->position ?? '' }} {{ $member->organization_name ? '@ ' . $member->organization_name : '' }}</p>
                        <div class="flex items-center gap-3 mt-2">
                            @php
                                $badgeStyle = match($member->status) {
                                    'approved' => 'bg-emerald-100 text-emerald-800',
                                    'pending' => 'bg-amber-100 text-amber-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                    'suspended' => 'bg-gray-100 text-gray-600',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeStyle }}">{{ ucfirst($member->status) }}</span>
                            @if($member->memberType)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{ $member->memberType->name }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    @php
                        $fields = [
                            'Email' => $member->email,
                            'Phone' => $member->phone,
                            'Organization' => $member->organization_name,
                            'Position' => $member->position,
                            'ID Card' => $member->id_card_number,
                            'Tax ID' => $member->tax_id,
                            'Website' => $member->website,
                            'Facebook' => $member->facebook_url,
                            'Line ID' => $member->line_id,
                            'Source' => ucfirst($member->registration_source),
                        ];
                    @endphp
                    @foreach($fields as $label => $value)
                        @if($value)
                            <div>
                                <dt class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider">{{ $label }}</dt>
                                <dd class="text-on-surface mt-0.5">{{ $value }}</dd>
                            </div>
                        @endif
                    @endforeach
                </div>

                @if($member->address || $member->province)
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <dt class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Address</dt>
                        <dd class="text-sm text-on-surface">
                            {{ collect([$member->address, $member->subdistrict, $member->district, $member->province, $member->postal_code])->filter()->join(', ') }}
                        </dd>
                    </div>
                @endif

                @if($member->bio)
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <dt class="text-[10px] font-label font-semibold text-on-surface/40 uppercase tracking-wider mb-1">Bio</dt>
                        <dd class="text-sm text-on-surface whitespace-pre-line">{{ $member->bio }}</dd>
                    </div>
                @endif
            </x-admin.card>

            {{-- Documents --}}
            @if($member->documents->count() > 0)
                <x-admin.card title="Documents">
                    <div class="space-y-2">
                        @foreach($member->documents as $doc)
                            <div class="flex items-center justify-between p-3 bg-surface-low/50 rounded-xl">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-on-surface truncate">{{ $doc->original_name }}</p>
                                        <p class="text-xs text-on-surface/40">{{ $doc->file_size_formatted }} · {{ $doc->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="text-xs text-primary hover:underline flex-shrink-0">Download</a>
                            </div>
                        @endforeach
                    </div>
                </x-admin.card>
            @endif

            {{-- Status History --}}
            @if($member->statusLogs->count() > 0)
                <x-admin.card title="Status History">
                    <div class="space-y-3">
                        @foreach($member->statusLogs as $log)
                            <div class="flex items-start gap-3">
                                @php
                                    $dotColor = match($log->to_status) {
                                        'approved' => 'bg-emerald-500',
                                        'pending' => 'bg-amber-500',
                                        'rejected' => 'bg-red-500',
                                        'suspended' => 'bg-gray-400',
                                        default => 'bg-blue-500',
                                    };
                                @endphp
                                <div class="w-2 h-2 rounded-full {{ $dotColor }} mt-1.5 flex-shrink-0"></div>
                                <div class="flex-1">
                                    <p class="text-sm text-on-surface">
                                        <span class="text-on-surface/50">{{ $log->from_status ?? 'new' }}</span>
                                        &rarr;
                                        <span class="font-semibold">{{ $log->to_status }}</span>
                                    </p>
                                    @if($log->reason)
                                        <p class="text-xs text-on-surface/50 mt-0.5">Reason: {{ $log->reason }}</p>
                                    @endif
                                    <p class="text-[10px] text-on-surface/40 mt-0.5">
                                        {{ $log->created_at->format('d M Y, H:i') }}
                                        @if($log->admin) · by {{ $log->admin->name }} @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-admin.card>
            @endif
        </div>

        {{-- Right Column --}}
        <div class="space-y-6">
            {{-- Actions --}}
            <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 p-5 space-y-3">
                <h4 class="text-sm font-semibold text-on-surface">Actions</h4>

                @if($member->status === 'pending')
                    <form action="{{ route('admin.members.approve', $member) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">Approve Member</button>
                    </form>

                    <div x-data="{ open: false }">
                        <button @click="open = !open" type="button" class="w-full px-4 py-2.5 rounded-xl bg-red-50 text-red-600 text-sm font-semibold hover:bg-red-100 transition">Reject Member</button>
                        <form x-show="open" x-cloak action="{{ route('admin.members.reject', $member) }}" method="POST" class="mt-3 space-y-2">
                            @csrf
                            <textarea name="rejection_reason" required placeholder="Reason for rejection..." rows="3"
                                      class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-red-200 transition resize-y"></textarea>
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-xl hover:bg-red-700 transition">Confirm Reject</button>
                        </form>
                    </div>
                @endif

                @if($member->status === 'approved')
                    <form action="{{ route('admin.members.suspend', $member) }}" method="POST" x-data @submit.prevent="if(confirm('Suspend this member?')) $el.submit()">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-gray-100 text-on-surface text-sm font-semibold hover:bg-gray-200 transition">Suspend Member</button>
                    </form>
                @endif

                @if(in_array($member->status, ['rejected', 'suspended']))
                    <form action="{{ route('admin.members.approve', $member) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">Re-approve Member</button>
                    </form>
                @endif

                <a href="{{ route('admin.members.edit', $member) }}" class="block w-full px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-on-surface text-sm font-semibold text-center hover:bg-surface-low transition">Edit Details</a>

                <form action="{{ route('admin.members.destroy', $member) }}" method="POST" x-data @submit.prevent="if(confirm('Delete this member permanently?')) $el.submit()">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2.5 rounded-xl text-red-500 text-sm hover:bg-red-50 transition">Delete Member</button>
                </form>
            </div>

            {{-- Admin Notes --}}
            <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 p-5">
                <h4 class="text-sm font-semibold text-on-surface mb-3">Admin Notes</h4>
                @if($member->notes)
                    <p class="text-sm text-on-surface/70 whitespace-pre-line">{{ $member->notes }}</p>
                @else
                    <p class="text-sm text-on-surface/40 italic">No notes. Use Edit to add.</p>
                @endif
            </div>

            {{-- Info --}}
            <div class="bg-white rounded-xl shadow-sm shadow-black/5 border border-gray-100/60 p-5 space-y-2 text-xs text-on-surface/50">
                @if($member->approved_at)
                    <p>Approved: {{ $member->approved_at->format('d M Y, H:i') }}</p>
                @endif
                @if($member->rejection_reason)
                    <p class="text-red-500">Rejected: {{ $member->rejection_reason }}</p>
                @endif
                <p>Directory: {{ $member->show_in_directory ? 'Visible' : 'Hidden' }}</p>
                <p>Active: {{ $member->is_active ? 'Yes' : 'No' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

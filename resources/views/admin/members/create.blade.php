@extends('admin.layouts.app')

@section('title', 'Add Member')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-display font-bold text-on-surface">Add New Member</h2>
            <p class="mt-1 text-sm text-on-surface/50">Manually create a new member record.</p>
        </div>
        <a href="{{ route('admin.members.index') }}" class="text-sm text-on-surface/50 hover:text-on-surface transition">&larr; Back to list</a>
    </div>

    <form method="POST" action="{{ route('admin.members.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- Profile Image --}}
        <x-admin.card title="Profile Photo">
            <div x-data="{ preview: null }">
                <div class="flex items-center gap-6">
                    <div class="w-24 h-24 rounded-full border-2 border-dashed border-outline/30 flex items-center justify-center overflow-hidden bg-surface-low flex-shrink-0">
                        <img x-show="preview" :src="preview" class="w-full h-full object-cover" x-cloak>
                        <span x-show="!preview" class="text-on-surface/30 text-xs">No photo</span>
                    </div>
                    <div class="flex-1">
                        <x-admin.form-group label="" name="profile_image">
                            <input type="file" name="profile_image" accept="image/*" @change="preview = URL.createObjectURL($event.target.files[0])"
                                   class="w-full text-sm text-on-surface/60 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition">
                        </x-admin.form-group>
                        <p class="text-xs text-on-surface/40 mt-1">Square photo recommended. Max 2MB.</p>
                    </div>
                </div>
            </div>
        </x-admin.card>

        {{-- Basic Info --}}
        <x-admin.card title="Basic Information">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <x-admin.form-group label="First Name" name="first_name" required>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="First name"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Last Name" name="last_name" required>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required placeholder="Last name"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Email" name="email" required>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@example.com"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Phone" name="phone">
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+66 xx xxx xxxx"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Member Type" name="member_type_id">
                    <select name="member_type_id"
                            class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        <option value="">No Type</option>
                        @foreach($memberTypes as $mt)
                            <option value="{{ $mt->id }}" {{ old('member_type_id') == $mt->id ? 'selected' : '' }}>{{ $mt->name }}</option>
                        @endforeach
                    </select>
                </x-admin.form-group>
                <x-admin.form-group label="Member Code" name="member_code">
                    <input type="text" name="member_code" value="{{ old('member_code') }}" placeholder="Auto-generated if approved"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface font-mono placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
            </div>
        </x-admin.card>

        {{-- Organization --}}
        <x-admin.card title="Organization">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <x-admin.form-group label="Organization" name="organization_name">
                    <input type="text" name="organization_name" value="{{ old('organization_name') }}" placeholder="Company or organization name"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Position" name="position">
                    <input type="text" name="position" value="{{ old('position') }}" placeholder="Job title or role"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="ID Card Number" name="id_card_number">
                    <input type="text" name="id_card_number" value="{{ old('id_card_number') }}" placeholder="National ID"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Tax ID" name="tax_id">
                    <input type="text" name="tax_id" value="{{ old('tax_id') }}" placeholder="Tax identification number"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
            </div>
        </x-admin.card>

        {{-- Address --}}
        <x-admin.card title="Address">
            <x-admin.form-group label="Address" name="address">
                <textarea name="address" rows="2" placeholder="Street address, building, etc."
                          class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition resize-y">{{ old('address') }}</textarea>
            </x-admin.form-group>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-4">
                <x-admin.form-group label="Province" name="province">
                    <input type="text" name="province" value="{{ old('province') }}" placeholder="Province"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="District" name="district">
                    <input type="text" name="district" value="{{ old('district') }}" placeholder="District"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Subdistrict" name="subdistrict">
                    <input type="text" name="subdistrict" value="{{ old('subdistrict') }}" placeholder="Subdistrict"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Postal Code" name="postal_code">
                    <input type="text" name="postal_code" value="{{ old('postal_code') }}" placeholder="10xxx"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
            </div>
        </x-admin.card>

        {{-- Social & Links --}}
        <x-admin.card title="Social & Links">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <x-admin.form-group label="Website" name="website">
                    <input type="url" name="website" value="{{ old('website') }}" placeholder="https://example.com"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Facebook URL" name="facebook_url">
                    <input type="text" name="facebook_url" value="{{ old('facebook_url') }}" placeholder="https://facebook.com/..."
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Line ID" name="line_id">
                    <input type="text" name="line_id" value="{{ old('line_id') }}" placeholder="Line ID"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
            </div>
            <x-admin.form-group label="Bio" name="bio">
                <textarea name="bio" rows="3" placeholder="Short biography..."
                          class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition resize-y">{{ old('bio') }}</textarea>
            </x-admin.form-group>
        </x-admin.card>

        {{-- Status & Settings --}}
        <x-admin.card title="Status & Settings">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <x-admin.form-group label="Status" name="status">
                    <select name="status"
                            class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        <option value="approved" {{ old('status', 'approved') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                    <p class="text-xs text-on-surface/40 mt-1">If "Approved", member code will be auto-generated.</p>
                </x-admin.form-group>

                <div class="flex items-center gap-8 pt-7">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}
                               class="w-4 h-4 text-primary bg-surface-low border-gray-300 rounded focus:ring-primary/20">
                        <span class="text-sm text-on-surface">Active</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="hidden" name="show_in_directory" value="0">
                        <input type="checkbox" name="show_in_directory" value="1" {{ old('show_in_directory', '1') ? 'checked' : '' }}
                               class="w-4 h-4 text-primary bg-surface-low border-gray-300 rounded focus:ring-primary/20">
                        <span class="text-sm text-on-surface">Show in Directory</span>
                    </label>
                </div>
            </div>

            <x-admin.form-group label="Admin Notes" name="notes">
                <textarea name="notes" rows="3" placeholder="Internal notes (not visible to member)..."
                          class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition resize-y">{{ old('notes') }}</textarea>
            </x-admin.form-group>
        </x-admin.card>

        {{-- Submit --}}
        <div class="flex items-center gap-3">
            <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Create Member
            </button>
            <a href="{{ route('admin.members.index') }}"
               class="px-6 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-on-surface text-sm font-medium transition">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection

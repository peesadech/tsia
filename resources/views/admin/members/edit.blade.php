@extends('admin.layouts.app')

@section('title', 'Edit Member')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-display font-bold text-on-surface">Edit Member</h2>
            <p class="mt-1 text-sm text-on-surface/50">{{ $member->full_name }} @if($member->member_code)<span class="font-mono text-primary">{{ $member->member_code }}</span>@endif</p>
        </div>
        <a href="{{ route('admin.members.show', $member) }}" class="text-sm text-on-surface/50 hover:text-on-surface transition">&larr; Back to details</a>
    </div>

    <form method="POST" action="{{ route('admin.members.update', $member) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        {{-- Profile Image --}}
        <x-admin.card title="Profile Photo">
            <div x-data="{ preview: null }">
                <div class="flex items-center gap-6">
                    <div class="w-24 h-24 rounded-full border-2 border-dashed border-outline/30 flex items-center justify-center overflow-hidden bg-surface-low flex-shrink-0">
                        <img x-show="preview" :src="preview" class="w-full h-full object-cover" x-cloak>
                        @if($member->profile_image)
                            <img x-show="!preview" src="{{ asset('storage/' . $member->profile_image) }}" class="w-full h-full object-cover" alt="">
                        @else
                            <span x-show="!preview" class="text-lg font-bold text-on-surface/30">{{ $member->initials }}</span>
                        @endif
                    </div>
                    <div class="flex-1">
                        <x-admin.form-group label="" name="profile_image">
                            <input type="file" name="profile_image" accept="image/*" @change="preview = URL.createObjectURL($event.target.files[0])"
                                   class="w-full text-sm text-on-surface/60 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition">
                        </x-admin.form-group>
                    </div>
                </div>
            </div>
        </x-admin.card>

        {{-- Basic Info --}}
        <x-admin.card title="Basic Information">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <x-admin.form-group label="First Name" name="first_name" required>
                    <input type="text" name="first_name" value="{{ old('first_name', $member->first_name) }}" required class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Last Name" name="last_name" required>
                    <input type="text" name="last_name" value="{{ old('last_name', $member->last_name) }}" required class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Email" name="email" required>
                    <input type="email" name="email" value="{{ old('email', $member->email) }}" required class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Phone" name="phone">
                    <input type="text" name="phone" value="{{ old('phone', $member->phone) }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Member Type" name="member_type_id">
                    <select name="member_type_id" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        <option value="">No Type</option>
                        @foreach($memberTypes as $mt)
                            <option value="{{ $mt->id }}" {{ old('member_type_id', $member->member_type_id) == $mt->id ? 'selected' : '' }}>{{ $mt->name }}</option>
                        @endforeach
                    </select>
                </x-admin.form-group>
                <x-admin.form-group label="Member Code" name="member_code">
                    <input type="text" name="member_code" value="{{ old('member_code', $member->member_code) }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface font-mono border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
            </div>
        </x-admin.card>

        {{-- Organization --}}
        <x-admin.card title="Organization">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <x-admin.form-group label="Organization" name="organization_name">
                    <input type="text" name="organization_name" value="{{ old('organization_name', $member->organization_name) }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Position" name="position">
                    <input type="text" name="position" value="{{ old('position', $member->position) }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="ID Card Number" name="id_card_number">
                    <input type="text" name="id_card_number" value="{{ old('id_card_number', $member->id_card_number) }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Tax ID" name="tax_id">
                    <input type="text" name="tax_id" value="{{ old('tax_id', $member->tax_id) }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
            </div>
        </x-admin.card>

        {{-- Address --}}
        <x-admin.card title="Address">
            <x-admin.form-group label="Address" name="address">
                <textarea name="address" rows="2" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition resize-y">{{ old('address', $member->address) }}</textarea>
            </x-admin.form-group>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-4">
                <x-admin.form-group label="Province" name="province">
                    <input type="text" name="province" value="{{ old('province', $member->province) }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="District" name="district">
                    <input type="text" name="district" value="{{ old('district', $member->district) }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Subdistrict" name="subdistrict">
                    <input type="text" name="subdistrict" value="{{ old('subdistrict', $member->subdistrict) }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
                <x-admin.form-group label="Postal Code" name="postal_code">
                    <input type="text" name="postal_code" value="{{ old('postal_code', $member->postal_code) }}" class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>
            </div>
        </x-admin.card>

        {{-- Settings --}}
        <x-admin.card title="Settings & Notes">
            <div class="flex items-center gap-8 mb-4">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $member->is_active) ? 'checked' : '' }} class="w-4 h-4 text-primary bg-surface-low border-gray-300 rounded focus:ring-primary/20">
                    <span class="text-sm text-on-surface">Active</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="show_in_directory" value="0">
                    <input type="checkbox" name="show_in_directory" value="1" {{ old('show_in_directory', $member->show_in_directory) ? 'checked' : '' }} class="w-4 h-4 text-primary bg-surface-low border-gray-300 rounded focus:ring-primary/20">
                    <span class="text-sm text-on-surface">Show in Directory</span>
                </label>
            </div>
            <x-admin.form-group label="Admin Notes" name="notes">
                <textarea name="notes" rows="4" placeholder="Internal notes (not visible to member)..."
                          class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition resize-y">{{ old('notes', $member->notes) }}</textarea>
            </x-admin.form-group>
        </x-admin.card>

        <div class="flex items-center gap-3">
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Update Member
            </button>
            <a href="{{ route('admin.members.show', $member) }}" class="px-6 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-on-surface text-sm font-medium transition">Cancel</a>
        </div>
    </form>
</div>
@endsection

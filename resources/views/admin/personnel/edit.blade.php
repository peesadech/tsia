@extends('admin.layouts.app')

@section('title', 'Edit Member')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-display font-bold text-on-surface">Edit Member</h2>
            <p class="mt-1 text-sm text-on-surface/50">Update information for "{{ $personnel->name }}".</p>
        </div>
        <a href="{{ route('admin.personnel.index') }}" class="text-sm text-on-surface/50 hover:text-on-surface transition">
            &larr; Back to list
        </a>
    </div>

    <form method="POST" action="{{ route('admin.personnel.update', $personnel) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Photo --}}
        <x-admin.card title="Photo">
            <div x-data="{ preview: null }">
                <div class="flex items-center gap-6">
                    <div class="w-24 h-24 rounded-full border-2 border-dashed border-outline/30 flex items-center justify-center overflow-hidden bg-surface-low flex-shrink-0">
                        <img x-show="preview" :src="preview" class="w-full h-full object-cover" x-cloak>
                        @if($personnel->image)
                            <img x-show="!preview" src="{{ asset('storage/' . $personnel->image) }}" class="w-full h-full object-cover" alt="{{ $personnel->name }}">
                        @else
                            <span x-show="!preview" class="text-lg font-bold text-on-surface/30">{{ $personnel->initials }}</span>
                        @endif
                    </div>
                    <div class="flex-1">
                        <x-admin.form-group label="" name="image">
                            <input type="file" name="image" accept="image/*"
                                   @change="preview = URL.createObjectURL($event.target.files[0])"
                                   class="w-full text-sm text-on-surface/60 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition">
                        </x-admin.form-group>
                        <p class="text-xs text-on-surface/40 mt-1">Leave empty to keep current photo. Max 2MB.</p>
                    </div>
                </div>
            </div>
        </x-admin.card>

        {{-- Basic Info --}}
        <x-admin.card title="Basic Information">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <x-admin.form-group label="Full Name" name="name" required>
                    <input type="text" name="name" id="name" value="{{ old('name', $personnel->name) }}"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition"
                           required>
                </x-admin.form-group>

                <x-admin.form-group label="Position / Title" name="position_id">
                    <select name="position_id" id="position_id"
                            class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        <option value="">No Position</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos->id }}" {{ old('position_id', $personnel->position_id) == $pos->id ? 'selected' : '' }}>{{ $pos->name }}</option>
                        @endforeach
                    </select>
                </x-admin.form-group>

                <x-admin.form-group label="Department" name="department_id">
                    <select name="department_id" id="department_id"
                            class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        <option value="">No Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id', $personnel->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </x-admin.form-group>

                <x-admin.form-group label="Email" name="email">
                    <input type="email" name="email" id="email" value="{{ old('email', $personnel->email) }}"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>

                <x-admin.form-group label="Phone" name="phone">
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $personnel->phone) }}"
                           class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                </x-admin.form-group>

                <div class="flex items-center gap-8 pt-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $personnel->is_active) ? 'checked' : '' }}
                               class="w-4 h-4 text-primary bg-surface-low border-gray-300 rounded focus:ring-primary/20">
                        <span class="text-sm text-on-surface">Active</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $personnel->is_featured) ? 'checked' : '' }}
                               class="w-4 h-4 text-primary bg-surface-low border-gray-300 rounded focus:ring-primary/20">
                        <span class="text-sm text-on-surface">Featured</span>
                    </label>
                </div>
            </div>

            <x-admin.form-group label="Short Bio" name="short_bio">
                <textarea name="short_bio" id="short_bio" rows="4"
                          class="w-full px-4 py-2.5 bg-surface-low/50 rounded-xl text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition resize-y">{{ old('short_bio', $personnel->short_bio) }}</textarea>
            </x-admin.form-group>
        </x-admin.card>

        {{-- Submit --}}
        <div class="flex items-center gap-3">
            <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Update Member
            </button>
            <a href="{{ route('admin.personnel.index') }}"
               class="px-6 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-on-surface text-sm font-medium transition">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection

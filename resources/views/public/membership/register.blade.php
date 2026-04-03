@extends('public.layouts.app')

@section('title', 'Membership Registration - ' . ($siteSettings->site_name ?? 'TSIA'))

@section('content')
<section class="relative bg-navy pt-24 pb-16">
    <div class="absolute inset-0 opacity-10"><div class="absolute inset-0 bg-gradient-to-br from-gold/20 to-transparent"></div></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl font-bold text-white font-display">Membership Registration</h1>
        <p class="mt-3 text-gray-400 text-lg max-w-2xl mx-auto">Join our organization and become a valued member.</p>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                <p class="text-sm font-semibold text-red-700 mb-2">Please fix the following errors:</p>
                <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('membership.store', app()->getLocale()) }}" enctype="multipart/form-data" class="space-y-8">
            @csrf

            {{-- Member Type --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-navy mb-4">Membership Type</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($memberTypes as $mt)
                        <label class="relative flex items-start gap-3 p-4 border-2 rounded-xl cursor-pointer transition-all hover:border-gold/50"
                               :class="$el.querySelector('input').checked ? 'border-gold bg-gold/5' : 'border-gray-200'"
                               x-data>
                            <input type="radio" name="member_type_id" value="{{ $mt->id }}" {{ old('member_type_id') == $mt->id ? 'checked' : '' }}
                                   class="mt-1 text-gold focus:ring-gold" required @change="$el.closest('.grid').querySelectorAll('label').forEach(l => l.classList.remove('border-gold', 'bg-gold/5')); $el.classList.add('border-gold', 'bg-gold/5')">
                            <div>
                                <p class="font-semibold text-navy">{{ $mt->name }}</p>
                                @if($mt->description)<p class="text-xs text-gray-500 mt-0.5">{{ $mt->description }}</p>@endif
                                @if($mt->fee_amount)<p class="text-sm font-bold text-gold mt-1">฿{{ number_format($mt->fee_amount, 0) }}</p>@endif
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('member_type_id')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
            </div>

            {{-- Personal Info --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-navy mb-4">Personal Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">First Name <span class="text-red-500">*</span></label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none transition @error('first_name') border-red-500 @enderror">
                        @error('first_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Last Name <span class="text-red-500">*</span></label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none transition @error('last_name') border-red-500 @enderror">
                        @error('last_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none transition @error('email') border-red-500 @enderror">
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone <span class="text-red-500">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none transition @error('phone') border-red-500 @enderror">
                        @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Organization</label>
                        <input type="text" name="organization_name" value="{{ old('organization_name') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Position</label>
                        <input type="text" name="position" value="{{ old('position') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none transition">
                    </div>
                </div>
            </div>

            {{-- Address --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-navy mb-4">Address</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                        <textarea name="address" rows="2" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none transition resize-y">{{ old('address') }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Province</label>
                            <input type="text" name="province" value="{{ old('province') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">District</label>
                            <input type="text" name="district" value="{{ old('district') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Subdistrict</label>
                            <input type="text" name="subdistrict" value="{{ old('subdistrict') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Postal Code</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-gold/30 focus:border-gold outline-none transition">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Documents --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-navy mb-4">Documents</h3>
                <div x-data="{ preview: null }" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Profile Photo</label>
                        <input type="file" name="profile_image" accept="image/*" @change="preview = URL.createObjectURL($event.target.files[0])"
                               class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-navy/10 file:text-navy hover:file:bg-navy/20 transition">
                        <img x-show="preview" :src="preview" class="mt-2 w-20 h-20 rounded-full object-cover" x-cloak>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Supporting Documents (optional)</label>
                        <input type="file" name="documents[]" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                               class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-navy/10 file:text-navy hover:file:bg-navy/20 transition">
                        <p class="text-xs text-gray-400 mt-1">PDF, JPG, PNG, DOC. Max 5MB each.</p>
                    </div>
                </div>
            </div>

            {{-- Terms --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="accept_terms" value="1" {{ old('accept_terms') ? 'checked' : '' }} required
                           class="mt-1 w-4 h-4 text-gold border-gray-300 rounded focus:ring-gold/30">
                    <span class="text-sm text-gray-700">I agree to the <a href="#" class="text-gold hover:underline">terms and conditions</a> of membership registration and consent to the processing of my personal data.</span>
                </label>
                @error('accept_terms')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
            </div>

            <button type="submit"
                    class="w-full py-3.5 rounded-xl bg-gradient-to-r from-gold to-gold-light text-white text-base font-bold shadow-lg hover:shadow-xl hover:scale-[1.01] transition-all duration-200">
                Submit Registration
            </button>
        </form>
    </div>
</section>
@endsection

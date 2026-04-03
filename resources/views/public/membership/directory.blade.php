@extends('public.layouts.app')

@section('title', 'Member Directory - ' . ($siteSettings->site_name ?? 'TSIA'))

@section('content')
<section class="bg-navy pt-24 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl font-bold text-white">Member Directory</h1>
        <p class="mt-3 text-gray-400 text-lg max-w-2xl mx-auto">Our approved members and organizations.</p>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($members->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($members as $member)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 overflow-hidden text-center fade-in-up">
                        <div class="pt-8 px-6">
                            <div class="w-24 h-24 mx-auto rounded-full overflow-hidden bg-gray-100 ring-4 ring-white shadow-md">
                                @if($member->profile_image)
                                    <img src="{{ asset('storage/' . $member->profile_image) }}" alt="{{ $member->full_name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-navy-light to-navy flex items-center justify-center"><span class="text-xl font-bold text-white">{{ $member->initials }}</span></div>
                                @endif
                            </div>
                        </div>
                        <div class="p-5 pt-4">
                            <h3 class="text-base font-bold text-navy">{{ $member->full_name }}</h3>
                            @if($member->position)<p class="text-sm text-gold font-medium mt-0.5">{{ $member->position }}</p>@endif
                            @if($member->organization_name)<p class="text-xs text-gray-500 mt-1">{{ $member->organization_name }}</p>@endif
                            @if($member->memberType)<span class="inline-flex items-center mt-3 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-navy/10 text-navy">{{ $member->memberType->name }}</span>@endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-20">
                <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                <h3 class="text-xl font-bold text-navy mb-2">No Members Yet</h3>
                <p class="text-gray-500 mb-6">Be the first to join our community.</p>
                <a href="{{ route('membership.register', app()->getLocale()) }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gold text-white font-semibold hover:bg-gold-dark transition">Register Now</a>
            </div>
        @endif
    </div>
</section>
@endsection

@extends('public.layouts.app')

@section('title', 'Organization - ' . ($siteSettings->site_name ?? 'TSIA'))

@section('content')
<section class="bg-navy pt-24 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl font-bold text-white">Our Organization</h1>
        <p class="mt-3 text-gray-400 text-lg max-w-2xl mx-auto">Meet the people behind our organization.</p>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @forelse($departments as $department)
            <div class="mb-16 last:mb-0 fade-in-up">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-1 h-8 bg-gold rounded-full"></div>
                    <div>
                        <h2 class="text-xl font-bold text-navy">{{ $department->name }}</h2>
                        @if($department->description)<p class="text-sm text-gray-500 mt-0.5">{{ $department->description }}</p>@endif
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($department->activePersonnel as $person)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 overflow-hidden text-center">
                            <div class="pt-8 px-8">
                                <div class="w-28 h-28 mx-auto rounded-full overflow-hidden bg-gray-100 ring-4 ring-white shadow-md">
                                    @if($person->image)
                                        <img src="{{ asset('storage/' . $person->image) }}" alt="{{ $person->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-navy-light to-navy flex items-center justify-center"><span class="text-2xl font-bold text-white">{{ $person->initials }}</span></div>
                                    @endif
                                </div>
                            </div>
                            <div class="p-5 pt-4">
                                <h3 class="text-lg font-bold text-navy">{{ $person->name }}</h3>
                                @if($person->display_position)<p class="text-sm text-gold font-medium mt-1">{{ $person->display_position }}</p>@endif
                                @if($person->short_bio)<p class="text-sm text-gray-500 mt-3 line-clamp-3">{{ $person->short_bio }}</p>@endif
                                @if($person->email)
                                    <div class="mt-4 pt-4 border-t border-gray-100">
                                        <a href="mailto:{{ $person->email }}" class="text-sm text-gray-500 hover:text-gold transition">{{ $person->email }}</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
        @endforelse

        @if($unassigned->isNotEmpty())
            <div class="mb-16 fade-in-up">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-1 h-8 bg-gold rounded-full"></div>
                    <h2 class="text-xl font-bold text-navy">Members</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($unassigned as $person)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-lg transition">
                            <div class="w-24 h-24 mx-auto rounded-full overflow-hidden bg-gray-100 ring-4 ring-white shadow-md mb-4">
                                @if($person->image)
                                    <img src="{{ asset('storage/' . $person->image) }}" alt="{{ $person->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-navy-light to-navy flex items-center justify-center"><span class="text-xl font-bold text-white">{{ $person->initials }}</span></div>
                                @endif
                            </div>
                            <h3 class="font-bold text-navy">{{ $person->name }}</h3>
                            @if($person->display_position)<p class="text-sm text-gold font-medium mt-1">{{ $person->display_position }}</p>@endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($departments->isEmpty() && $unassigned->isEmpty())
            <div class="text-center py-20">
                <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                <h3 class="text-xl font-bold text-navy mb-2">Team Directory Coming Soon</h3>
                <p class="text-gray-500">Our team information will be updated shortly.</p>
            </div>
        @endif
    </div>
</section>
@endsection

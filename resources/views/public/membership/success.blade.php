@extends('public.layouts.app')

@section('title', 'Registration Successful')

@section('content')
<section class="relative bg-navy pt-24 pb-8">
    <div class="absolute inset-0 opacity-10"><div class="absolute inset-0 bg-gradient-to-br from-gold/20 to-transparent"></div></div>
</section>

<section class="py-20 bg-gray-50">
    <div class="max-w-lg mx-auto px-4 text-center">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10">
            <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-emerald-100 flex items-center justify-center">
                <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>

            <h1 class="text-2xl font-bold text-navy mb-3">Registration Successful!</h1>

            @if(session('member_name'))
                <p class="text-gray-600 mb-2">Thank you, <strong>{{ session('member_name') }}</strong>.</p>
            @endif

            <p class="text-gray-500 mb-8">
                Your membership application has been submitted successfully and is now <strong class="text-amber-600">pending review</strong>.
                Our team will review your application and notify you once it has been processed.
            </p>

            <div class="bg-gray-50 rounded-xl p-4 mb-8 text-sm text-gray-500 space-y-1.5">
                <p class="flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Review typically takes 1-3 business days
                </p>
                <p class="flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    You will receive a confirmation email
                </p>
            </div>

            <a href="{{ route('home', app()->getLocale()) }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-navy text-white text-sm font-semibold hover:bg-navy-light transition">
                Return to Homepage
            </a>
        </div>
    </div>
</section>
@endsection

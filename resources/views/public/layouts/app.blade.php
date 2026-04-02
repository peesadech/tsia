<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $siteSettings->meta_title ?? $siteSettings->site_name ?? 'TSIA')</title>
    <meta name="description" content="@yield('meta_description', $siteSettings->meta_description ?? '')">

    @if($siteSettings->favicon)
        <link rel="icon" href="{{ Storage::url($siteSettings->favicon) }}" type="image/x-icon">
    @endif

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            DEFAULT: '#0f172a',
                            light: '#1e293b',
                            dark: '#020617',
                        },
                        gold: {
                            DEFAULT: '#d4a843',
                            light: '#e8c876',
                            dark: '#b8922f',
                        },
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'Georgia', 'serif'],
                        body: ['"Inter"', 'system-ui', 'sans-serif'],
                    },
                },
            },
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }

        body {
            font-family: 'Inter', system-ui, sans-serif;
        }

        .font-display {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #d4a843; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #e8c876; }

        /* Fade-in animation */
        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }
        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>

    @stack('styles')
</head>
<body class="bg-white text-gray-800 antialiased" x-data="{ mobileMenu: false }">

    {{-- Navigation --}}
    <nav x-data="{ scrolled: false }"
         x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })"
         :class="scrolled ? 'bg-navy shadow-xl' : 'bg-navy/80 backdrop-blur-md'"
         class="fixed top-0 left-0 right-0 z-50 transition-all duration-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                {{-- Logo / Site Name --}}
                <a href="{{ route('home', app()->getLocale()) }}" class="flex items-center space-x-3 group">
                    @if($siteSettings->logo)
                        <img src="{{ Storage::url($siteSettings->logo) }}"
                             alt="{{ $siteSettings->site_name ?? 'TSIA' }}"
                             class="h-10 w-auto transition-transform duration-300 group-hover:scale-105">
                    @endif
                    <span class="text-white font-display text-2xl font-bold tracking-wide">
                        {{ $siteSettings->site_name ?? 'TSIA' }}
                    </span>
                </a>

                {{-- Desktop Navigation --}}
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('home', app()->getLocale()) }}"
                       class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-gold transition-colors duration-300 {{ request()->routeIs('home') ? 'text-gold' : '' }}">
                        {{ __('nav.home') }}
                    </a>
                    <a href="{{ route('about', app()->getLocale()) }}"
                       class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-gold transition-colors duration-300 {{ request()->routeIs('about') ? 'text-gold' : '' }}">
                        {{ __('nav.about') }}
                    </a>
                    <a href="{{ route('illustrators.index', app()->getLocale()) }}"
                       class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-gold transition-colors duration-300 {{ request()->routeIs('illustrators.*') ? 'text-gold' : '' }}">
                        {{ __('nav.illustrators') }}
                    </a>
                    <a href="{{ route('concept', app()->getLocale()) }}"
                       class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-gold transition-colors duration-300 {{ request()->routeIs('concept') ? 'text-gold' : '' }}">
                        {{ __('nav.concept') }}
                    </a>

                    {{-- Language Switcher (Desktop) --}}
                    <div x-data="{ open: false }" class="relative ml-4">
                        <button @click="open = !open" class="flex items-center gap-1 text-sm font-medium uppercase text-gray-300 hover:text-gold transition-colors duration-300">
                            {{ app()->getLocale() }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-32 bg-white rounded-lg shadow-lg py-1 z-50">
                            @foreach(['en' => 'English', 'th' => 'ไทย'] as $code => $label)
                                <a href="{{ \App\Helpers\LocaleHelper::switchUrl($code) }}"
                                   class="block px-4 py-2 text-sm {{ app()->getLocale() === $code ? 'text-amber-600 font-bold' : 'text-gray-700' }} hover:bg-gray-100">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Language Switcher (Mobile) --}}
                <div class="flex items-center gap-3 md:hidden">
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-1 text-sm font-medium uppercase text-gray-300 hover:text-gold transition-colors duration-300">
                            {{ app()->getLocale() }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-32 bg-white rounded-lg shadow-lg py-1 z-50">
                            @foreach(['en' => 'English', 'th' => 'ไทย'] as $code => $label)
                                <a href="{{ \App\Helpers\LocaleHelper::switchUrl($code) }}"
                                   class="block px-4 py-2 text-sm {{ app()->getLocale() === $code ? 'text-amber-600 font-bold' : 'text-gray-700' }} hover:bg-gray-100">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                {{-- Mobile Menu Button --}}
                <button @click="mobileMenu = !mobileMenu"
                        class="md:hidden text-gray-300 hover:text-gold transition-colors duration-300 focus:outline-none"
                        aria-label="Toggle menu">
                    <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileMenu" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenu"
             x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="md:hidden bg-navy-light border-t border-white/10">
            <div class="px-4 py-6 space-y-2">
                <a href="{{ route('home', app()->getLocale()) }}"
                   class="block px-4 py-3 text-gray-300 hover:text-gold hover:bg-white/5 rounded-lg transition-all duration-300 {{ request()->routeIs('home') ? 'text-gold bg-white/5' : '' }}">
                    {{ __('nav.home') }}
                </a>
                <a href="{{ route('about', app()->getLocale()) }}"
                   class="block px-4 py-3 text-gray-300 hover:text-gold hover:bg-white/5 rounded-lg transition-all duration-300 {{ request()->routeIs('about') ? 'text-gold bg-white/5' : '' }}">
                    {{ __('nav.about') }}
                </a>
                <a href="{{ route('illustrators.index', app()->getLocale()) }}"
                   class="block px-4 py-3 text-gray-300 hover:text-gold hover:bg-white/5 rounded-lg transition-all duration-300 {{ request()->routeIs('illustrators.*') ? 'text-gold bg-white/5' : '' }}">
                    {{ __('nav.illustrators') }}
                </a>
                <a href="{{ route('concept', app()->getLocale()) }}"
                   class="block px-4 py-3 text-gray-300 hover:text-gold hover:bg-white/5 rounded-lg transition-all duration-300 {{ request()->routeIs('concept') ? 'text-gold bg-white/5' : '' }}">
                    {{ __('nav.concept') }}
                </a>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-navy text-gray-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Main Footer --}}
            <div class="py-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

                {{-- Brand --}}
                <div class="lg:col-span-1">
                    <a href="{{ route('home', app()->getLocale()) }}" class="inline-block mb-4">
                        <span class="text-white font-display text-2xl font-bold">{{ $siteSettings->site_name ?? 'TSIA' }}</span>
                    </a>
                    <p class="text-sm leading-relaxed">
                        {{ $siteSettings->site_description ?? 'A premium showcase of contemporary illustration art and creative vision.' }}
                    </p>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-6">{{ __('public.quick_links') }}</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home', app()->getLocale()) }}" class="text-sm hover:text-gold transition-colors duration-300">{{ __('nav.home') }}</a></li>
                        <li><a href="{{ route('about', app()->getLocale()) }}" class="text-sm hover:text-gold transition-colors duration-300">{{ __('nav.about') }}</a></li>
                        <li><a href="{{ route('illustrators.index', app()->getLocale()) }}" class="text-sm hover:text-gold transition-colors duration-300">{{ __('nav.illustrators') }}</a></li>
                        <li><a href="{{ route('concept', app()->getLocale()) }}" class="text-sm hover:text-gold transition-colors duration-300">{{ __('nav.concept') }}</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-6">{{ __('public.contact_us') }}</h4>
                    <ul class="space-y-3">
                        @if($siteSettings->contact_email)
                            <li class="flex items-center space-x-3">
                                <svg class="w-4 h-4 text-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <a href="mailto:{{ $siteSettings->contact_email }}" class="text-sm hover:text-gold transition-colors duration-300">
                                    {{ $siteSettings->contact_email }}
                                </a>
                            </li>
                        @endif
                        @if($siteSettings->contact_phone)
                            <li class="flex items-center space-x-3">
                                <svg class="w-4 h-4 text-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <a href="tel:{{ $siteSettings->contact_phone }}" class="text-sm hover:text-gold transition-colors duration-300">
                                    {{ $siteSettings->contact_phone }}
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>

                {{-- Social --}}
                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-6">{{ __('public.follow_us') }}</h4>
                    <div class="flex space-x-4">
                        @if($siteSettings->facebook_url)
                            <a href="{{ $siteSettings->facebook_url }}" target="_blank" rel="noopener noreferrer"
                               class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-gold hover:text-navy transition-all duration-300">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>
                        @endif
                        @if($siteSettings->instagram_url)
                            <a href="{{ $siteSettings->instagram_url }}" target="_blank" rel="noopener noreferrer"
                               class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-gold hover:text-navy transition-all duration-300">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                                </svg>
                            </a>
                        @endif
                        @if($siteSettings->youtube_url)
                            <a href="{{ $siteSettings->youtube_url }}" target="_blank" rel="noopener noreferrer"
                               class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-gold hover:text-navy transition-all duration-300">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Bottom Bar --}}
            <div class="border-t border-white/10 py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-gray-500">
                    &copy; {{ date('Y') }} {{ $siteSettings->site_name ?? 'TSIA' }}. {{ __('public.all_rights_reserved') }}
                </p>
                <p class="text-xs text-gray-600">
                    Crafted with care
                </p>
            </div>
        </div>
    </footer>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Scroll-based fade-in animation --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

            document.querySelectorAll('.fade-in-up').forEach(el => observer.observe(el));
        });
    </script>

    @stack('scripts')
</body>
</html>

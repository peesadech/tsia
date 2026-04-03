<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $siteSettings->meta_title ?? $siteSettings->site_name ?? 'TSIA')</title>
    <meta name="description" content="@yield('meta_description', $siteSettings->meta_description ?? '')">
    @hasSection('og_image')<meta property="og:image" content="@yield('og_image')">@endif
    <meta property="og:title" content="@yield('title', $siteSettings->site_name ?? 'TSIA')">
    <meta property="og:type" content="website">

    @if($siteSettings->favicon)
        <link rel="icon" href="{{ Storage::url($siteSettings->favicon) }}" type="image/x-icon">
    @endif

    @php
        $pc = $siteSettings->primary_color ?? '#c8952a';
        $r = hexdec(substr($pc, 1, 2)); $g = hexdec(substr($pc, 3, 2)); $b = hexdec(substr($pc, 5, 2));
        $pcLight = sprintf('#%02x%02x%02x', min(255, $r + 30), min(255, $g + 30), min(255, $b + 30));
        $pcDark  = sprintf('#%02x%02x%02x', max(0, $r - 20), max(0, $g - 20), max(0, $b - 20));
    @endphp
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: { DEFAULT: '#1a1a2e', light: '#2d2d44', dark: '#0d0d1a' },
                        gold: { DEFAULT: '{{ $pc }}', light: '{{ $pcLight }}', dark: '{{ $pcDark }}' },
                    },
                    fontFamily: {
                        display: ['"Noto Sans Thai"', '"Inter"', 'system-ui', 'sans-serif'],
                        body: ['"Noto Sans Thai"', '"Inter"', 'system-ui', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Noto+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Noto Sans Thai', 'Inter', system-ui, sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #1a1a2e; }
        ::-webkit-scrollbar-thumb { background: {{ $pc }}; border-radius: 4px; }
        .fade-in-up { opacity: 0; transform: translateY(30px); transition: opacity 0.8s ease-out, transform 0.8s ease-out; }
        .fade-in-up.visible { opacity: 1; transform: translateY(0); }
    </style>
    @stack('styles')
</head>
<body class="bg-white text-gray-800 antialiased" x-data="{ mobileMenu: false }">

    @php
        $locale = app()->getLocale();
        $navCategories = \App\Models\PostCategory::active()->ordered()
            ->withCount(['posts' => fn ($q) => $q->where('status', 'published')->where('published_at', '<=', now())])
            ->get()
            ->filter(fn ($c) => $c->posts_count > 0);

        $navItems = [
            ['route' => 'home', 'label' => 'Home', 'pattern' => 'home'],
            ['route' => 'about', 'label' => 'About Us', 'pattern' => 'about'],
        ];

        foreach ($navCategories as $navCat) {
            $navItems[] = [
                'url' => route('news.index', ['locale' => $locale, 'category' => $navCat->slug]),
                'label' => $navCat->name,
                'pattern' => null,
                'is_active' => request('category') === $navCat->slug && request()->routeIs('news.*'),
            ];
        }

    @endphp

    {{-- Navigation --}}
    <nav x-data="{ scrolled: false }"
         x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })"
         :class="scrolled ? 'bg-navy shadow-xl' : 'bg-navy'"
         class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo --}}
                <a href="{{ route('home', $locale) }}" class="flex items-center space-x-2 group flex-shrink-0">
                    @if($siteSettings->logo)
                        <img src="{{ Storage::url($siteSettings->logo) }}" alt="{{ $siteSettings->site_name ?? 'TSIA' }}" class="h-9 w-auto">
                    @endif
                    <span class="text-gold font-bold text-lg">{{ $siteSettings->site_name ?? 'TSIA' }}</span>
                </a>

                {{-- Desktop Nav --}}
                <div class="hidden lg:flex items-center space-x-1">
                    @foreach($navItems as $item)
                        @php
                            $href = $item['url'] ?? route($item['route'], $locale);
                            $active = $item['is_active'] ?? ($item['pattern'] ? request()->routeIs($item['pattern']) : false);
                        @endphp
                        <a href="{{ $href }}"
                           class="px-3 py-2 text-sm font-medium transition-colors duration-200 {{ $active ? 'text-gold' : 'text-gray-300 hover:text-gold' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>

                {{-- Right side --}}
                <div class="flex items-center gap-3">
                    @if($siteSettings->show_member_login ?? true)
                        <a href="{{ route('membership.register', $locale) }}"
                           class="hidden md:inline-flex items-center px-4 py-2 rounded-lg bg-gold text-white text-sm font-semibold hover:bg-gold-dark transition-colors duration-200">
                            Membership Login
                        </a>
                    @endif

                    {{-- Language --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-1 text-sm font-semibold uppercase text-gray-300 hover:text-gold transition px-2 py-1 rounded">
                            {{ $locale === 'th' ? 'TH|EN' : 'EN|TH' }}
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak
                             class="absolute right-0 mt-2 w-32 bg-white rounded-lg shadow-lg py-1 z-50">
                            @foreach(['en' => 'English', 'th' => 'ไทย'] as $code => $label)
                                <a href="{{ \App\Helpers\LocaleHelper::switchUrl($code) }}"
                                   class="block px-4 py-2 text-sm {{ $locale === $code ? 'text-gold font-bold' : 'text-gray-700' }} hover:bg-gray-50">{{ $label }}</a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Mobile toggle --}}
                    <button @click="mobileMenu = !mobileMenu" class="lg:hidden text-gray-300 hover:text-gold">
                        <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg x-show="mobileMenu" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenu" x-cloak x-transition class="lg:hidden bg-navy-light border-t border-white/10">
            <div class="px-4 py-4 space-y-1">
                @foreach($navItems as $item)
                    @php
                        $href = $item['url'] ?? route($item['route'], $locale);
                        $active = $item['is_active'] ?? ($item['pattern'] ? request()->routeIs($item['pattern']) : false);
                    @endphp
                    <a href="{{ $href }}"
                       class="block px-4 py-3 text-gray-300 hover:text-gold hover:bg-white/5 rounded-lg transition {{ $active ? 'text-gold bg-white/5' : '' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                @if($siteSettings->show_member_register ?? true)
                    <a href="{{ route('membership.register', $locale) }}"
                       class="block px-4 py-3 text-gold font-semibold hover:bg-white/5 rounded-lg transition">
                        Membership Registration
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <main>@yield('content')</main>

    {{-- Footer --}}
    <footer class="bg-navy text-gray-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                {{-- Brand --}}
                <div>
                    <span class="text-gold font-bold text-xl block mb-3">{{ $siteSettings->site_name ?? 'TSIA' }}</span>
                    <p class="text-sm leading-relaxed">{{ $siteSettings->site_description ?? '' }}</p>
                </div>

                {{-- Resources --}}
                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-5">Resources</h4>
                    <ul class="space-y-2.5">
                        <li><a href="{{ route('news.index', $locale) }}" class="text-sm hover:text-gold transition">News & Updates</a></li>
                        <li><a href="{{ route('prices', $locale) }}" class="text-sm hover:text-gold transition">Equipment Pricing</a></li>
                        <li><a href="{{ route('personnel', $locale) }}" class="text-sm hover:text-gold transition">Organization</a></li>
                        <li><a href="{{ route('about', $locale) }}" class="text-sm hover:text-gold transition">About Us</a></li>
                    </ul>
                </div>

                {{-- Connect --}}
                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-5">Connect</h4>
                    @if(isset($socialLinks) && $socialLinks->count() > 0)
                        <div class="flex flex-wrap gap-3 mb-4">
                            @foreach($socialLinks as $social)
                                <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer"
                                   class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-gold hover:text-navy transition-all" title="{{ $social->name }}">
                                    @if($social->icon)
                                        <img src="{{ asset('storage/' . $social->icon) }}" alt="{{ $social->name }}" class="w-4 h-4 object-contain">
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"/></svg>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @endif
                    @if($siteSettings->contact_email)
                        <p class="text-sm">{{ $siteSettings->contact_email }}</p>
                    @endif
                    @if($siteSettings->contact_phone)
                        <p class="text-sm">{{ $siteSettings->contact_phone }}</p>
                    @endif
                </div>

                {{-- Headquarters --}}
                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-5">Headquarters</h4>
                    <p class="text-sm leading-relaxed">Bangkok, Thailand</p>
                </div>
            </div>

            <div class="border-t border-white/10 py-5 text-center">
                <p class="text-xs text-gray-500">&copy; {{ date('Y') }} {{ $siteSettings->site_name ?? 'TSIA' }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => { if (entry.isIntersecting) entry.target.classList.add('visible'); });
            }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
            document.querySelectorAll('.fade-in-up').forEach(el => observer.observe(el));
        });
    </script>
    @stack('scripts')
</body>
</html>

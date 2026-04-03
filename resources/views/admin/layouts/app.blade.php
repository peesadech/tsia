<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'TSIA') }} Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @php
        $pc = \App\Models\SiteSetting::get()->primary_color ?? '#0d631b';
        // Generate lighter and darker variants
        $r = hexdec(substr($pc, 1, 2));
        $g = hexdec(substr($pc, 3, 2));
        $b = hexdec(substr($pc, 5, 2));
        $pcLight = sprintf('#%02x%02x%02x', min(255, $r + 30), min(255, $g + 30), min(255, $b + 30));
        $pcDark  = sprintf('#%02x%02x%02x', max(0, $r - 20), max(0, $g - 20), max(0, $b - 20));
    @endphp
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '{{ $pc }}', light: '{{ $pcLight }}', dark: '{{ $pcDark }}', container: '{{ $pcLight }}' },
                        secondary: { DEFAULT: '#795900', container: '#fec330' },
                        tertiary: { DEFAULT: '#434ca5', container: '#5c65c0' },
                        surface: {
                            DEFAULT: '#f4faff',
                            low: '#e9f6fd',
                            high: '#d7e4ec',
                            lowest: '#ffffff',
                        },
                        'on-surface': '#111d23',
                        outline: { DEFAULT: '#bfcaba', variant: '#bfcaba' },
                    },
                    fontFamily: {
                        display: ['Manrope', 'system-ui', 'sans-serif'],
                        body: ['Inter', 'system-ui', 'sans-serif'],
                        label: ['Public Sans', 'system-ui', 'sans-serif'],
                    },
                    boxShadow: {
                        'ambient': '0 20px 40px rgba(17, 29, 35, 0.06)',
                        'card': '0 4px 16px rgba(17, 29, 35, 0.04)',
                        'lift': '0 8px 24px rgba(17, 29, 35, 0.08)',
                    },
                },
            },
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Manrope:wght@500;600;700;800&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .scrollbar-thin::-webkit-scrollbar { width: 4px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: transparent; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: rgba(13,99,27,0.2); border-radius: 9999px; }
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="bg-surface min-h-screen font-body text-on-surface" x-data="{ sidebarOpen: true, mobileSidebarOpen: false }">

    {{-- Mobile Overlay --}}
    <div x-show="mobileSidebarOpen" x-cloak
         @click="mobileSidebarOpen = false"
         class="fixed inset-0 bg-on-surface/30 backdrop-blur-sm z-40 lg:hidden"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"></div>

    {{-- Sidebar --}}
    <aside :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="w-[260px] min-h-screen fixed left-0 top-0 bottom-0 bg-surface-lowest flex flex-col z-50 transition-transform duration-200 border-r border-outline/15">

        {{-- Logo Area --}}
        <div class="px-6 py-5 flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-primary to-primary-container flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div>
                <h1 class="text-base font-display font-bold text-on-surface">Admin Portal</h1>
                <p class="text-[10px] font-label font-medium text-on-surface/50 uppercase tracking-widest">Institutional Access</p>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-2 space-y-0.5 overflow-y-auto scrollbar-thin">
            @php
                $menuItems = [
                    ['route' => 'admin.dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard', 'pattern' => 'admin.dashboard'],
                    ['route' => 'admin.posts.index', 'icon' => 'cms', 'label' => 'CMS', 'pattern' => 'admin.posts.*'],
                    ['route' => 'admin.categories.index', 'icon' => 'category', 'label' => 'Categories', 'pattern' => 'admin.categories.*'],
                    ['route' => 'admin.tags.index', 'icon' => 'tag', 'label' => 'Tags', 'pattern' => 'admin.tags.*'],
                    ['route' => 'admin.sections.index', 'icon' => 'sections', 'label' => 'Page Sections', 'pattern' => 'admin.sections.*'],
                    ['route' => 'admin.media.index', 'icon' => 'media', 'label' => 'Media Library', 'pattern' => 'admin.media.*'],
                    ['route' => 'admin.prices.index', 'icon' => 'price', 'label' => 'Price Management', 'pattern' => 'admin.prices.*'],
                    ['route' => 'admin.members.index', 'icon' => 'member', 'label' => 'Members', 'pattern' => 'admin.members.*'],
                    ['route' => 'admin.personnel.index', 'icon' => 'personnel', 'label' => 'Personnel', 'pattern' => 'admin.personnel.*'],
                    ['route' => 'admin.banners.index', 'icon' => 'banner', 'label' => 'Sliders', 'pattern' => 'admin.banners.*'],
                    ['route' => 'admin.pages.index', 'icon' => 'page', 'label' => 'Pages', 'pattern' => 'admin.pages.*'],
                    ['route' => 'admin.admins.index', 'icon' => 'members', 'label' => 'Admins', 'pattern' => 'admin.admins.*'],
                    ['route' => 'admin.settings.edit', 'icon' => 'settings', 'label' => 'Settings', 'pattern' => 'admin.settings.*'],
                ];
            @endphp

            @foreach($menuItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium transition-all duration-150
                          {{ request()->routeIs($item['pattern'])
                             ? 'bg-primary/10 text-primary font-semibold'
                             : 'text-on-surface/60 hover:bg-surface-low hover:text-on-surface' }}">
                    @include('admin.partials.icons.' . $item['icon'])
                    {{ $item['label'] }}
                    @if($item['label'] === 'CMS')
                        <span class="ml-auto text-[10px] font-label font-semibold px-1.5 py-0.5 rounded-full bg-primary/10 text-primary">
                            {{ \App\Models\Post::count() }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Sidebar Footer --}}
        <div class="px-4 py-4 border-t border-outline/10">
            <a href="{{ route('admin.posts.create') }}"
               class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-full bg-gradient-to-r from-primary to-primary-container text-white text-sm font-semibold shadow-ambient hover:scale-[1.02] transition-transform duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                New Report
            </a>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="lg:ml-[260px] flex-1 flex flex-col min-h-screen">

        {{-- Top Bar --}}
        <header class="bg-surface-lowest/80 backdrop-blur-xl sticky top-0 z-30 border-b border-outline/10">
            <div class="flex items-center justify-between px-4 lg:px-8 py-3">
                {{-- Mobile Menu Button --}}
                <button @click="mobileSidebarOpen = !mobileSidebarOpen" class="lg:hidden p-2 rounded-lg hover:bg-surface-low transition">
                    <svg class="w-5 h-5 text-on-surface/70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                {{-- Brand Name (desktop) --}}
                <div class="hidden lg:flex items-center gap-3">
                    <h2 class="text-lg font-display font-bold text-on-surface">The Solar Authority</h2>
                </div>

                {{-- Search Box --}}
                <div class="hidden md:flex flex-1 max-w-md mx-8">
                    <div class="relative w-full">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-on-surface/40" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text"
                               placeholder="Search CMS records..."
                               class="w-full pl-10 pr-4 py-2 bg-surface-low rounded-lg text-sm text-on-surface placeholder-on-surface/40 border-0 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </div>
                </div>

                {{-- Right Actions --}}
                <div class="flex items-center gap-2">
                    {{-- Notifications --}}
                    <button class="relative p-2 rounded-lg hover:bg-surface-low transition">
                        <svg class="w-5 h-5 text-on-surface/60" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>

                    {{-- Settings --}}
                    <a href="{{ route('admin.settings.edit') }}" class="p-2 rounded-lg hover:bg-surface-low transition">
                        <svg class="w-5 h-5 text-on-surface/60" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </a>

                    {{-- User Profile Dropdown --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 p-1 rounded-lg hover:bg-surface-low transition">
                            @php $admin = auth()->guard('admin')->user(); @endphp
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary to-primary-container flex items-center justify-center text-white text-xs font-bold">
                                {{ $admin->initials ?? 'A' }}
                            </div>
                        </button>

                        <div x-show="open" @click.away="open = false" x-cloak
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-56 bg-surface-lowest rounded-xl shadow-lift border border-outline/10 py-2 z-50">
                            <div class="px-4 py-3 border-b border-outline/10">
                                <p class="text-sm font-semibold text-on-surface">{{ $admin->name ?? 'Admin' }}</p>
                                <p class="text-xs text-on-surface/50">{{ $admin->email ?? '' }}</p>
                                <span class="inline-block mt-1 text-[10px] font-label font-semibold uppercase px-2 py-0.5 rounded-full bg-primary/10 text-primary">
                                    {{ str_replace('_', ' ', $admin->role ?? 'admin') }}
                                </span>
                            </div>
                            <a href="{{ route('admin.admins.edit', $admin->id ?? 1) }}" class="flex items-center gap-2 px-4 py-2 text-sm text-on-surface/70 hover:bg-surface-low transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                Profile
                            </a>
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 px-4 lg:px-8 py-6">
            @include('admin.partials.flash')
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>

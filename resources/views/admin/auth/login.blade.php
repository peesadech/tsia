<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - {{ config('app.name', 'TSIA') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#0d631b', light: '#2e7d32', container: '#2e7d32' },
                        surface: { DEFAULT: '#f4faff', low: '#e9f6fd', lowest: '#ffffff' },
                        'on-surface': '#111d23',
                        outline: { variant: '#bfcaba' },
                    },
                    fontFamily: {
                        display: ['Manrope', 'system-ui', 'sans-serif'],
                        body: ['Inter', 'system-ui', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', system-ui, sans-serif; }</style>
</head>
<body class="bg-surface min-h-screen flex items-center justify-center px-4">

    <div class="w-full max-w-md">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-primary-container mb-4">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h1 class="text-2xl font-display font-bold text-on-surface">Admin Portal</h1>
            <p class="text-sm text-on-surface/50 mt-1">The Solar Authority - Institutional Access</p>
        </div>

        {{-- Login Card --}}
        <div class="bg-surface-lowest rounded-2xl shadow-[0_20px_40px_rgba(17,29,35,0.06)] p-8">
            @if (session('error'))
                <div class="bg-red-50 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.attempt') }}">
                @csrf

                <div class="mb-5">
                    <label for="email" class="block text-xs font-medium text-on-surface/60 uppercase tracking-wider mb-2">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-3 bg-transparent border-0 border-b-2 border-outline-variant/20 text-sm text-on-surface focus:outline-none focus:border-primary transition-colors @error('email') border-red-400 @enderror"
                           placeholder="admin@tsia.org">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-xs font-medium text-on-surface/60 uppercase tracking-wider mb-2">Password</label>
                    <input type="password" name="password" id="password" required
                           class="w-full px-4 py-3 bg-transparent border-0 border-b-2 border-outline-variant/20 text-sm text-on-surface focus:outline-none focus:border-primary transition-colors @error('password') border-red-400 @enderror"
                           placeholder="Enter your password">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center mb-8">
                    <input type="checkbox" name="remember" id="remember"
                           class="w-4 h-4 rounded border-outline-variant/30 text-primary focus:ring-primary/30">
                    <label for="remember" class="ml-2 text-sm text-on-surface/60">Remember me</label>
                </div>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-primary to-primary-container text-white font-semibold py-3 px-4 rounded-full hover:scale-[1.02] transition-transform text-sm shadow-[0_20px_40px_rgba(17,29,35,0.06)]">
                    Sign In
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-on-surface/30 mt-6">&copy; {{ date('Y') }} The Solar Authority. All rights reserved.</p>
    </div>

</body>
</html>

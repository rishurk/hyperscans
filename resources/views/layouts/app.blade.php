<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Hyperscans') }} - Read Unlimited Manga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-[#050505] text-gray-200 antialiased selection:bg-purple-500/30">
    <div class="min-h-screen flex flex-col">
        <!-- Navigation -->
        <nav class="sticky top-0 z-50 glass border-b border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">
                    <div class="flex items-center space-x-12">
                        <a href="{{ route('home') }}" class="flex items-center space-x-2 group">
                            <span class="text-2xl font-black bg-gradient-to-r from-purple-400 via-pink-500 to-purple-400 bg-size-200 animate-gradient bg-clip-text text-transparent transform group-hover:scale-105 transition-all">HYPERSCANS</span>
                        </a>
                        
                        <div class="hidden md:flex items-center space-x-8">
                            <a href="{{ route('home') }}" class="text-sm font-semibold tracking-wide {{ request()->routeIs('home') ? 'text-purple-400' : 'text-gray-300 hover:text-white' }} transition-colors">Home</a>
                            <a href="{{ route('comics.index') }}" class="text-sm font-semibold tracking-wide {{ request()->routeIs('comics.index') ? 'text-purple-400' : 'text-gray-300 hover:text-white' }} transition-colors">Manga List</a>
                            <a href="{{ route('latest.index') }}" class="text-sm font-semibold tracking-wide {{ request()->routeIs('latest.index') ? 'text-purple-400' : 'text-gray-300 hover:text-white' }} transition-colors">Latest</a>
                            <a href="{{ route('genres.index') }}" class="text-sm font-semibold tracking-wide {{ request()->routeIs('genres.index') ? 'text-purple-400' : 'text-gray-300 hover:text-white' }} transition-colors">Genres</a>
                        </div>
                    </div>

                    <div class="hidden md:flex items-center space-x-6">
                        <!-- Search -->
                        <form action="{{ route('comics.index') }}" method="GET" class="relative group">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search manga..." class="bg-white/5 border border-white/10 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all w-48 group-hover:w-64">
                            <svg class="absolute right-3 top-2.5 w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </form>

                        @auth
                            @if(Auth::user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold uppercase tracking-widest text-purple-400 hover:text-purple-300 transition-colors">Admin Panel</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-white transition-colors">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-white transition-colors">Login</a>
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-purple-500/20">Sign Up</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-grow">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-[#0a0a0a] border-t border-white/5 py-12 mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                    <div class="col-span-1 md:col-span-2">
                        <span class="text-2xl font-black bg-gradient-to-r from-purple-400 to-pink-500 bg-clip-text text-transparent">HYPERSCANS</span>
                        <p class="mt-4 text-gray-500 text-sm max-w-sm leading-relaxed">The ultimate destination for manga enthusiasts. Experience lightning-fast loading speeds and a beautiful, distraction-free reading interface.</p>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-4 uppercase tracking-widest text-xs">Explore</h4>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li><a href="{{ route('comics.index') }}" class="hover:text-purple-400 transition-colors">Manga List</a></li>
                            <li><a href="{{ route('latest.index') }}" class="hover:text-purple-400 transition-colors">Latest Updates</a></li>
                            <li><a href="{{ route('genres.index') }}" class="hover:text-purple-400 transition-colors">By Genres</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-12 pt-8 border-t border-white/5 text-center text-gray-600 text-[10px] uppercase tracking-[0.2em]">
                    &copy; {{ date('Y') }} Hyperscans Platform. All rights reserved.
                </div>
            </div>
        </footer>
    </div>
</body>
</html>

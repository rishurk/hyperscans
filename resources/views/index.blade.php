@extends('layouts.app')

@section('title', 'Welcome to Hyperscans')

@section('content')
<div class="relative overflow-hidden">
    <!-- Hero Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative z-10">
        <div class="flex flex-col md:flex-row items-center justify-between gap-12">
            <div class="md:w-1/2 text-center md:text-left">
                <span class="inline-block px-4 py-1.5 rounded-full bg-purple-500/10 text-purple-400 text-xs font-semibold uppercase tracking-wider mb-6 border border-purple-500/20">
                    Premium Comic Experience
                </span>
                <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-6 leading-tight">
                    Read Unlimited <br/>
                    <span class="bg-gradient-to-r from-purple-400 to-pink-500 bg-clip-text text-transparent">Manga Stories</span>
                </h1>
                <p class="text-gray-400 text-lg mb-10 max-w-xl">
                    Dive into a world of high-quality scans, fast loading speeds, and a beautiful interface designed for comic lovers.
                </p>
                <div class="flex flex-col sm:flex-row items-center gap-4 justify-center md:justify-start">
                    <a href="#featured" class="px-8 py-4 bg-purple-600 hover:bg-purple-700 text-white rounded-2xl font-bold transition-all transform hover:scale-105 shadow-lg shadow-purple-500/20">
                        Start Reading
                    </a>
                    <a href="#" class="px-8 py-4 bg-white/5 hover:bg-white/10 text-white rounded-2xl font-bold transition-all border border-white/10">
                        Browse All
                    </a>
                </div>
            </div>
            <div class="md:w-1/2 relative">
                <!-- Decorative background -->
                <div class="absolute -top-24 -right-24 w-96 h-96 bg-purple-600/20 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-pink-600/10 rounded-full blur-3xl"></div>
                
                <div class="relative grid grid-cols-2 gap-4 translate-y-4">
                    @foreach($featuredComics ?? [] as $comic)
                    <div class="group relative rounded-2xl overflow-hidden shadow-2xl transition-all hover:-translate-y-2">
                        <img src="{{ $comic->cover_image }}" alt="{{ $comic->title }}" class="w-full h-[300px] object-cover transition-all duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4">
                            <h3 class="text-white font-bold truncate">{{ $comic->title }}</h3>
                            <div class="flex items-center space-x-2 mt-1">
                                <span class="text-xs text-purple-400 font-medium">Ongoing</span>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    @if(!($featuredComics ?? false))
                        <!-- Placeholder if no data -->
                        <div class="group relative rounded-2xl overflow-hidden shadow-2xl">
                             <img src="https://placehold.co/400x600?text=Comic+1" class="w-full h-[300px] object-cover">
                             <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                        </div>
                        <div class="group relative rounded-2xl overflow-hidden shadow-2xl translate-y-8">
                             <img src="https://placehold.co/400x600?text=Comic+2" class="w-full h-[300px] object-cover">
                             <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Section -->
<section id="featured" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
    <div class="flex items-end justify-between mb-12">
        <div>
            <h2 class="text-3xl font-bold text-white mb-2">Featured Comics</h2>
            <p class="text-gray-500">Pick of the week from our editors</p>
        </div>
        <a href="#" class="text-purple-400 hover:text-purple-300 text-sm font-semibold transition-colors">View All &rarr;</a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6">
        @forelse($featuredComics ?? [] as $comic)
        <a href="/comics/{{ $comic->slug }}" class="group">
            <div class="relative rounded-2xl overflow-hidden mb-3 aspect-[3/4] shadow-lg">
                <img src="{{ $comic->cover_image }}" alt="{{ $comic->title }}" class="w-full h-full object-cover transition-all duration-500 group-hover:scale-110">
                <div class="absolute top-2 right-2 px-2 py-1 bg-black/60 backdrop-blur-md rounded-lg border border-white/10 opacity-0 group-hover:opacity-100 transition-opacity">
                    <span class="text-[10px] font-bold text-white">★ 4.9</span>
                </div>
            </div>
            <h3 class="text-sm font-semibold text-white group-hover:text-purple-400 transition-colors truncate">{{ $comic->title }}</h3>
            <p class="text-xs text-gray-500 mt-1 uppercase tracking-wider">{{ $comic->status }}</p>
        </a>
        @empty
            @for($i=1; $i<=6; $i++)
            <div class="animate-pulse">
                <div class="bg-white/5 rounded-2xl aspect-[3/4] mb-3"></div>
                <div class="h-4 bg-white/5 rounded w-3/4 mb-2"></div>
                <div class="h-3 bg-white/5 rounded w-1/2"></div>
            </div>
            @endfor
        @endforelse
    </div>
</section>

<!-- Latest Updates -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex items-end justify-between mb-12">
        <div>
            <h2 class="text-3xl font-bold text-white mb-2">Latest Updates</h2>
            <p class="text-gray-500">New chapters just released</p>
        </div>
        <div class="flex space-x-2">
             <button class="p-2 rounded-xl bg-white/5 hover:bg-white/10 transition-colors text-white">
                 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
             </button>
             <button class="p-2 rounded-xl bg-white/5 hover:bg-white/10 transition-colors text-white">
                 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
             </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
        @forelse($latestChapters ?? [] as $chapter)
        <div class="flex space-x-4 group">
            <a href="/comics/{{ $chapter->comic->slug }}" class="flex-shrink-0 w-24 h-32 rounded-xl overflow-hidden shadow-lg border border-white/5">
                <img src="{{ $chapter->comic->cover_image }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
            </a>
            <div class="flex flex-col justify-center min-w-0">
                <h3 class="text-white font-bold leading-tight group-hover:text-purple-400 transition-colors truncate">
                    <a href="/comics/{{ $chapter->comic->slug }}">{{ $chapter->comic->title }}</a>
                </h3>
                <div class="mt-2 space-y-2">
                    <a href="/reader/{{ $chapter->slug }}" class="flex items-center justify-between p-2 rounded-lg bg-white/5 hover:bg-purple-500/10 border border-white/5 hover:border-purple-500/30 transition-all">
                        <span class="text-xs font-semibold text-gray-300">Chapter {{ $chapter->chapter_number }}</span>
                        <span class="text-[10px] text-gray-500">{{ $chapter->created_at->diffForHumans() }}</span>
                    </a>
                </div>
            </div>
        </div>
        @empty
             <!-- Placeholders -->
             @for($i=1; $i<=6; $i++)
             <div class="flex space-x-4 animate-pulse">
                <div class="w-24 h-32 bg-white/5 rounded-xl"></div>
                <div class="flex flex-col justify-center flex-1">
                    <div class="h-4 bg-white/5 rounded w-3/4 mb-3"></div>
                    <div class="h-8 bg-white/5 rounded w-full"></div>
                </div>
             </div>
             @endfor
        @endforelse
    </div>
</section>
@endsection

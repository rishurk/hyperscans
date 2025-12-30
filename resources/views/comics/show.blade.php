@extends('layouts.app')

@section('title', $comic->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumbs -->
    <nav class="flex text-gray-500 text-xs uppercase tracking-widest mb-8" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2">
            <li><a href="/" class="hover:text-purple-400">Home</a></li>
            <li><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"></path></svg></li>
            <li class="text-gray-300">{{ $comic->title }}</li>
        </ol>
    </nav>

    <div class="flex flex-col md:flex-row gap-12">
        <!-- Sidebar: Cover & Info -->
        <div class="md:w-1/3">
            <div class="sticky top-24">
                <div class="rounded-3xl overflow-hidden shadow-2xl border border-white/10 mb-8 aspect-[3/4]">
                    <img src="{{ $comic->cover_image }}" alt="{{ $comic->title }}" class="w-full h-full object-cover">
                </div>
                
                <div class="space-y-6">
                    <div>
                        <h4 class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-3">Status</h4>
                        <span class="px-3 py-1 rounded-full bg-purple-500/10 text-purple-400 text-xs font-bold uppercase border border-purple-500/20">
                            {{ $comic->status }}
                        </span>
                    </div>
                    <div>
                        <h4 class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-3">Author</h4>
                        <p class="text-white">{{ $comic->author ?? 'Unknown' }}</p>
                    </div>
                    <div>
                        <h4 class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-3">Genres</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($comic->genres as $genre)
                            <a href="#" class="px-3 py-1 rounded-lg bg-white/5 hover:bg-white/10 text-gray-300 text-xs font-medium transition-colors border border-white/5">
                                {{ $genre->name }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main: Details & Chapters -->
        <div class="md:w-2/3">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6">{{ $comic->title }}</h1>
            
            <div class="flex items-center space-x-6 mb-10 pb-10 border-b border-white/5">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-white mr-2">4.9</span>
                    <div class="flex text-yellow-500">
                        @for($i=0; $i<5; $i++)
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        @endfor
                    </div>
                </div>
                <div class="h-4 w-px bg-white/10"></div>
                <div class="text-gray-400 text-sm">
                    <span class="text-white font-semibold">{{ number_format($comic->views) }}</span> Views
                </div>
            </div>

            <div class="mb-12">
                <h4 class="text-white text-lg font-bold mb-4">Synopsis</h4>
                <p class="text-gray-400 leading-relaxed text-lg">
                    {{ $comic->summary }}
                </p>
            </div>

            <!-- Chapters List -->
            <div>
                <div class="flex items-center justify-between mb-8">
                    <h4 class="text-white text-xl font-bold">Chapters</h4>
                    <span class="text-gray-500 text-sm">{{ $comic->chapters->count() }} Chapters</span>
                </div>

                <div class="grid grid-cols-1 gap-2">
                    @forelse($comic->chapters as $chapter)
                    <a href="{{ route('reader.show', $chapter->slug) }}" class="flex items-center justify-between p-4 rounded-2xl bg-white/5 hover:bg-purple-500/10 border border-white/5 hover:border-purple-500/30 transition-all group">
                        <div class="flex items-center space-x-4">
                            <span class="text-gray-500 font-mono text-xs">#{{ $chapter->chapter_number }}</span>
                            <span class="text-white font-medium group-hover:text-purple-400 transition-colors">{{ $chapter->title ?? "Chapter {$chapter->chapter_number}" }}</span>
                        </div>
                        <span class="text-gray-500 text-xs">{{ $chapter->created_at->format('M d, Y') }}</span>
                    </a>
                    @empty
                    <p class="text-gray-500 italic">No chapters available yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

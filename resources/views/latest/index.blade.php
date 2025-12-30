@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold text-white mb-12">Latest <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-500">Updates</span></h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($chapters as $chapter)
                <a href="{{ route('reader.show', $chapter->slug) }}" class="group bg-[#0f0f0f] p-4 rounded-3xl border border-white/5 flex items-center gap-4 transition-all hover:scale-[1.02] hover:border-purple-500/30">
                    <div class="w-20 h-28 flex-shrink-0">
                        <img src="{{ $chapter->comic->cover_image ?? 'https://placehold.co/200x300/1a1a1a/purple?text=' . urlencode($chapter->comic->title) }}" alt="{{ $chapter->comic->title }}" class="w-full h-full object-cover rounded-xl">
                    </div>
                    <div class="flex-grow">
                        <h3 class="font-bold text-white text-sm line-clamp-1 truncate group-hover:text-purple-400 transition-colors">{{ $chapter->comic->title }}</h3>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="text-xs font-mono text-purple-400 bg-purple-400/10 px-2 py-0.5 rounded-md">Ch. {{ $chapter->chapter_number }}</span>
                            <span class="text-[10px] text-gray-500">{{ $chapter->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-[10px] text-gray-500 mt-2 line-clamp-1">{{ $chapter->title ?? 'No chapter title' }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $chapters->links() }}
        </div>
    </div>
</div>
@endsection

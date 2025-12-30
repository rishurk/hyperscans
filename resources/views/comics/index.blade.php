@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-6">
            <h1 class="text-4xl font-bold text-white">Manga <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-500">Directory</span></h1>
            
            <form action="{{ route('comics.index') }}" method="GET" class="flex w-full md:w-auto gap-4">
                <div class="relative flex-grow md:w-64">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search manga..." class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all">
                </div>
                <select name="genre" onchange="this.form.submit()" class="bg-white/5 border border-white/10 rounded-2xl px-5 py-3 text-sm text-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all">
                    <option value="">All Genres</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre->slug }}" {{ request('genre') == $genre->slug ? 'selected' : '' }}>{{ $genre->name }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
            @foreach($comics as $comic)
                <a href="{{ route('comics.show', $comic->slug) }}" class="group relative bg-[#0f0f0f] rounded-2xl overflow-hidden border border-white/5 transition-all hover:scale-[1.03] hover:border-purple-500/30 shadow-xl">
                    <div class="aspect-[3/4] relative overflow-hidden">
                        <img src="{{ $comic->cover_image ?? 'https://placehold.co/300x400/1a1a1a/purple?text=' . urlencode($comic->title) }}" alt="{{ $comic->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-purple-400 bg-purple-400/10 px-2 py-1 rounded-md border border-purple-400/20">{{ $comic->status }}</span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-white text-sm line-clamp-1 group-hover:text-purple-400 transition-colors">{{ $comic->title }}</h3>
                        <p class="text-gray-500 text-xs mt-1">{{ $comic->author ?? 'Unknown' }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $comics->links() }}
        </div>
    </div>
</div>
@endsection

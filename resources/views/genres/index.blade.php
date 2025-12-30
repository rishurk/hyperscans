@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold text-white mb-12">Browse by <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-500">Genre</span></h1>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($genres as $genre)
                <a href="{{ route('comics.index', ['genre' => $genre->slug]) }}" class="group relative bg-[#0f0f0f] p-8 rounded-3xl border border-white/5 overflow-hidden transition-all hover:scale-[1.05] hover:border-purple-500/30">
                    <div class="relative z-10 text-center">
                        <h3 class="text-xl font-bold text-white group-hover:text-purple-400 transition-colors">{{ $genre->name }}</h3>
                        <p class="text-gray-500 text-xs mt-2 uppercase tracking-widest font-bold">{{ $genre->comics_count }} Series</p>
                    </div>
                    <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-purple-500/5 rounded-full blur-2xl group-hover:bg-purple-500/10 transition-all"></div>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection

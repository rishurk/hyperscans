@extends('layouts.app')

@section('title', "{$chapter->comic->title} - Chapter {$chapter->chapter_number}")

@section('content')
<div class="bg-black min-h-screen">
    <!-- Reader Header -->
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="flex flex-col items-center text-center">
            <a href="{{ route('comics.show', $chapter->comic->slug) }}" class="text-purple-400 hover:text-purple-300 text-sm font-bold uppercase tracking-widest mb-4">
                &lsaquo; Back to Series
            </a>
            <h1 class="text-2xl font-bold text-white mb-2">{{ $chapter->comic->title }}</h1>
            <p class="text-gray-500 font-medium">Chapter {{ $chapter->chapter_number }} @if($chapter->title) - {{ $chapter->title }} @endif</p>
        </div>

        <!-- Navigation Controls -->
        <div class="flex items-center justify-center space-x-4 mt-8">
            <select class="bg-[#1a1a1a] border border-white/10 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50">
                @foreach($chapter->comic->chapters as $c)
                <option value="{{ $c->slug }}" {{ $c->id == $chapter->id ? 'selected' : '' }}>Chapter {{ $c->chapter_number }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Pages -->
    <div class="max-w-4xl mx-auto pb-24">
        <div class="flex flex-col space-y-2">
            @foreach($chapter->pages as $page)
            <img src="{{ $page->image_path }}" alt="Page {{ $page->page_number }}" class="w-full h-auto shadow-2xl" loading="lazy">
            @endforeach
        </div>
    </div>

    <!-- Reader Footer -->
    <div class="fixed bottom-0 left-0 right-0 glass backdrop-blur-xl py-4 z-50">
        <div class="max-w-4xl mx-auto px-4 flex items-center justify-between">
            <div class="flex items-center space-x-4 text-sm text-gray-400">
                <span class="font-bold text-white">Ch. {{ $chapter->chapter_number }}</span>
                <span>/</span>
                <span>{{ $chapter->pages->count() }} Pages</span>
            </div>
            <div class="flex space-x-2">
                <button class="px-6 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-white font-bold transition-all border border-white/10">
                    Prev
                </button>
                <button class="px-6 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold transition-all shadow-lg shadow-purple-500/20">
                    Next
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

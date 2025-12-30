@extends('admin.layouts.admin')

@section('page_title', 'Edit Manga: ' . $manga->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('admin.mangas.update', $manga->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')
        
        <div class="bg-[#0f0f0f] p-8 rounded-3xl border border-white/5 space-y-6">
            <h4 class="text-white font-bold text-lg mb-6">Manga Details</h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Manga Title</label>
                    <input type="text" name="title" required value="{{ old('title', $manga->title) }}" placeholder="Enter manga title" class="w-full bg-[#1a1a1a] border border-white/10 rounded-2xl px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all">
                </div>
                
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Author</label>
                    <input type="text" name="author" value="{{ old('author', $manga->author) }}" placeholder="Artist / Author name" class="w-full bg-[#1a1a1a] border border-white/10 rounded-2xl px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Synopsis / Summary</label>
                <textarea name="summary" rows="5" placeholder="Write a short summary of the story..." class="w-full bg-[#1a1a1a] border border-white/10 rounded-2xl px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all">{{ old('summary', $manga->summary) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Status</label>
                    <select name="status" class="w-full bg-[#1a1a1a] border border-white/10 rounded-2xl px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all">
                        <option value="ongoing" {{ $manga->status == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                        <option value="completed" {{ $manga->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Cover Image</label>
                    <input type="file" name="cover_image" class="w-full bg-[#1a1a1a] border border-white/10 rounded-2xl px-5 py-2.5 text-xs text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:font-semibold file:bg-purple-600 file:text-white hover:file:bg-purple-700 transition-all">
                    @if($manga->cover_image)
                        <div class="mt-4">
                            <p class="text-[10px] text-gray-500 uppercase mb-2">Current Cover:</p>
                            <img src="{{ $manga->cover_image }}" class="w-20 h-28 object-cover rounded-xl border border-white/10">
                        </div>
                    @endif
                </div>
            </div>

            <div class="space-y-4">
                <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Select Genres</label>
                <div class="flex flex-wrap gap-3">
                    @foreach($genres as $genre)
                    <label class="flex items-center space-x-2 cursor-pointer group">
                        <input type="checkbox" name="genres[]" value="{{ $genre->id }}" {{ $manga->genres->contains($genre->id) ? 'checked' : '' }} class="hidden peer">
                        <span class="px-4 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-gray-400 peer-checked:bg-purple-600 peer-checked:text-white peer-checked:border-purple-600 transition-all group-hover:border-purple-500/50">
                            {{ $genre->name }}
                        </span>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.mangas.index') }}" class="px-8 py-4 bg-white/5 hover:bg-white/10 text-white rounded-2xl font-bold transition-all border border-white/10">
                Cancel
            </a>
            <button type="submit" class="px-12 py-4 bg-purple-600 hover:bg-purple-700 text-white rounded-2xl font-bold transition-all shadow-lg shadow-purple-500/20">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection

@extends('admin.layouts.admin')

@section('page_title', 'Dashboard Overview')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="bg-[#0f0f0f] p-8 rounded-3xl border border-white/5">
        <h3 class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-4">Total Manga</h3>
        <p class="text-4xl font-bold text-white">{{ $stats['mangas_count'] }}</p>
    </div>
    <div class="bg-[#0f0f0f] p-8 rounded-3xl border border-white/5">
        <h3 class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-4">Total Chapters</h3>
        <p class="text-4xl font-bold text-white">{{ $stats['chapters_count'] }}</p>
    </div>
    <div class="bg-[#0f0f0f] p-8 rounded-3xl border border-white/5">
        <h3 class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-4">Total Views</h3>
        <p class="text-4xl font-bold text-white">{{ number_format($stats['total_views']) }}</p>
    </div>
</div>

<div class="mt-12">
    <h3 class="text-xl font-bold text-white mb-6">Quick Actions</h3>
    <div class="flex flex-wrap gap-4">
        <a href="{{ route('admin.mangas.create') }}" class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-xl font-bold transition-all shadow-lg shadow-purple-500/20">
            + Add New Manga
        </a>
        <a href="{{ route('admin.chapters.create') }}" class="px-6 py-3 bg-white/5 hover:bg-white/10 text-white rounded-xl font-bold transition-all border border-white/10">
            + Upload Chapter
        </a>
    </div>
</div>
@endsection

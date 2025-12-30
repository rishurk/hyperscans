@extends('admin.layouts.admin')

@section('page_title', 'Manage Chapters')

@section('content')
<div class="flex justify-between items-center mb-10">
    <h3 class="text-xl font-bold text-white">Chapter List</h3>
    <a href="{{ route('admin.chapters.create') }}" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-xl font-bold transition-all shadow-lg shadow-purple-500/20 text-sm">
        + Upload Chapter
    </a>
</div>

<div class="bg-[#0f0f0f] rounded-3xl border border-white/5 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-white/5 bg-white/5">
                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Manga</th>
                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Ch. Number</th>
                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Title</th>
                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Uploaded At</th>
                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach($chapters as $chapter)
            <tr class="hover:bg-white/5 transition-colors">
                <td class="px-6 py-4">
                    <div class="text-sm font-bold text-white">{{ $chapter->comic->title }}</div>
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm font-mono text-purple-400">#{{ $chapter->chapter_number }}</span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-300">{{ $chapter->title ?? 'N/A' }}</td>
                <td class="px-6 py-4 text-xs text-gray-500">{{ $chapter->created_at->format('M d, Y') }}</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex justify-end space-x-2">
                        <form action="{{ route('admin.chapters.destroy', $chapter->id) }}" method="POST" onsubmit="return confirm('Delete this chapter?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 bg-red-500/10 hover:bg-red-500/20 rounded-lg text-red-500 transition-all border border-red-500/10">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-6 border-t border-white/5">
        {{ $chapters->links() }}
    </div>
</div>
@endsection

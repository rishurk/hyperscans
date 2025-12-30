@extends('admin.layouts.admin')

@section('page_title', 'Manage Manga')

@section('content')
<div class="flex justify-between items-center mb-10">
    <h3 class="text-xl font-bold text-white">Manga List</h3>
    <a href="{{ route('admin.mangas.create') }}" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-xl font-bold transition-all shadow-lg shadow-purple-500/20 text-sm">
        + Add New
    </a>
</div>

<div class="bg-[#0f0f0f] rounded-3xl border border-white/5 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-white/5 bg-white/5">
                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Cover</th>
                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Title</th>
                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Author</th>
                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Status</th>
                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach($mangas as $manga)
            <tr class="hover:bg-white/5 transition-colors">
                <td class="px-6 py-4">
                    <img src="{{ $manga->cover_image }}" class="w-12 h-16 object-cover rounded-lg border border-white/10">
                </td>
                <td class="px-6 py-4">
                    <div class="text-sm font-bold text-white">{{ $manga->title }}</div>
                    <div class="text-xs text-gray-500">{{ $manga->slug }}</div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-300">{{ $manga->author ?? 'N/A' }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $manga->status == 'ongoing' ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-blue-500/10 text-blue-400 border border-blue-500/20' }}">
                        {{ $manga->status }}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('admin.mangas.edit', $manga->id) }}" class="p-2 bg-white/5 hover:bg-white/10 rounded-lg text-gray-400 hover:text-white transition-all border border-white/5">Edit</a>
                        <form action="{{ route('admin.mangas.destroy', $manga->id) }}" method="POST" onsubmit="return confirm('Delete this manga?')">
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
        {{ $mangas->links() }}
    </div>
</div>
@endsection

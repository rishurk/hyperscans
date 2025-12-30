<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MangaController extends Controller
{
    public function index()
    {
        $mangas = Comic::latest()->paginate(10);
        return view('admin.mangas.index', compact('mangas'));
    }

    public function create()
    {
        $genres = Genre::all();
        return view('admin.mangas.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'author' => 'nullable|string|max:255',
            'status' => 'required|in:ongoing,completed',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'genres' => 'nullable|array',
        ]);

        return DB::transaction(function () use ($request) {
            $slug = Str::slug($request->title);
            $originalSlug = $slug;
            $count = 1;
            while (Comic::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }

            $path = null;
            if ($request->hasFile('cover_image')) {
                $path = $request->file('cover_image')->store('covers', 'public');
                $path = Storage::url($path);
            }

            $manga = Comic::create([
                'title' => $request->title,
                'slug' => $slug,
                'summary' => $request->summary,
                'status' => $request->status,
                'author' => $request->author,
                'cover_image' => $path,
            ]);

            if ($request->genres) {
                $manga->genres()->attach($request->genres);
            }

            return redirect()->route('admin.mangas.index')->with('success', 'Manga created successfully!');
        });
    }

    public function edit(Comic $manga)
    {
        $genres = Genre::all();
        return view('admin.mangas.edit', compact('manga', 'genres'));
    }

    public function update(Request $request, Comic $manga)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|in:ongoing,completed',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        return DB::transaction(function () use ($request, $manga) {
            if ($request->hasFile('cover_image')) {
                // The old image will NOT be deleted automatically on update by the model hook 
                // (which is triggered on delete). We should handle it here if we want to replace it.
                if ($manga->cover_image) {
                    $oldPath = str_replace(Storage::url(''), '', $manga->cover_image);
                    $oldPath = ltrim($oldPath, '/');
                    Storage::disk('public')->delete($oldPath);
                }

                $path = $request->file('cover_image')->store('covers', 'public');
                $manga->cover_image = Storage::url($path);
            }

            $manga->update($request->only(['title', 'summary', 'status', 'author']));
            
            if ($request->has('genres')) {
                $manga->genres()->sync($request->genres);
            }

            return redirect()->route('admin.mangas.index')->with('success', 'Manga updated successfully!');
        });
    }

    public function destroy(Comic $manga)
    {
        $manga->delete();
        return redirect()->route('admin.mangas.index')->with('success', 'Manga deleted successfully!');
    }
}

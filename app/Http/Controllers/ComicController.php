<?php

namespace App\Http\Controllers;

use App\Models\Comic;
use App\Models\Chapter;
use App\Models\Genre;
use Illuminate\Http\Request;

class ComicController extends Controller
{
    public function index()
    {
        $featuredComics = Comic::with('genres')->latest()->limit(6)->get();
        $latestChapters = Chapter::with('comic')->latest()->limit(9)->get();

        return view('index', compact('featuredComics', 'latestChapters'));
    }

    public function directory(Request $request)
    {
        $query = Comic::with('genres');

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->has('genre')) {
            $query->whereHas('genres', function($q) use ($request) {
                $q->where('slug', $request->genre);
            });
        }

        $comics = $query->latest()->paginate(18);
        $genres = Genre::all();

        return view('comics.index', compact('comics', 'genres'));
    }

    public function latestUpdates()
    {
        $chapters = Chapter::with('comic')->latest()->paginate(24);
        return view('latest.index', compact('chapters'));
    }

    public function genres()
    {
        $genres = Genre::withCount('comics')->get();
        return view('genres.index', compact('genres'));
    }

    public function show($slug)
    {
        $comic = Comic::with(['genres', 'chapters' => function($query) {
            $query->orderBy('chapter_number', 'desc');
        }])->where('slug', $slug)->firstOrFail();

        return view('comics.show', compact('comic'));
    }
}

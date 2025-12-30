<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use Illuminate\Http\Request;

class ReaderController extends Controller
{
    public function show($slug)
    {
        $chapter = Chapter::with(['comic.chapters', 'pages' => function($query) {
            $query->orderBy('page_number', 'asc');
        }])->where('slug', $slug)->firstOrFail();

        return view('reader.show', compact('chapter'));
    }
}

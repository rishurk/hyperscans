<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use App\Models\Chapter;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'mangas_count' => Comic::count(),
            'chapters_count' => Chapter::count(),
            'total_views' => Comic::sum('views'),
        ];
        return view('admin.dashboard', compact('stats'));
    }
}

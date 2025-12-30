<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use App\Models\Chapter;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ChapterController extends Controller
{
    public function index()
    {
        $chapters = Chapter::with('comic')->latest()->paginate(20);
        return view('admin.chapters.index', compact('chapters'));
    }

    public function create()
    {
        $mangas = Comic::orderBy('title')->get();
        return view('admin.chapters.create', compact('mangas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'comic_id' => 'required|exists:comics,id',
            'chapter_number' => 'required|string',
            'title' => 'nullable|string|max:255',
            'pages.*' => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'zip_file' => 'nullable|file|mimes:zip|max:51200', // 50MB limit
        ]);

        if (!$request->hasFile('pages') && !$request->hasFile('zip_file')) {
            return back()->withErrors(['pages' => 'Please upload images OR a ZIP file.'])->withInput();
        }

        return DB::transaction(function () use ($request) {
            $comic = Comic::findOrFail($request->comic_id);
            $baseSlug = Str::slug($comic->title . ' chapter ' . $request->chapter_number);
            $slug = $baseSlug;
            $count = 1;
            while (Chapter::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $count++;
            }

            $chapter = Chapter::create([
                'comic_id' => $request->comic_id,
                'chapter_number' => $request->chapter_number,
                'title' => $request->title,
                'slug' => $slug,
            ]);

            $uploadPath = "manga/{$comic->slug}/chapter-{$request->chapter_number}";

            // Handle Individual Pages
            if ($request->hasFile('pages')) {
                foreach ($request->file('pages') as $index => $file) {
                    $path = $file->store($uploadPath, 'public');
                    Page::create([
                        'chapter_id' => $chapter->id,
                        'image_path' => Storage::url($path),
                        'page_number' => $index + 1,
                    ]);
                }
            } 
            // Handle ZIP File
            elseif ($request->hasFile('zip_file')) {
                $zip = new \ZipArchive();
                $res = $zip->open($request->file('zip_file')->path());
                
                if ($res === TRUE) {
                    $tempPath = 'temp_zip_' . Str::random(10);
                    $zip->extractTo(storage_path('app/public/' . $tempPath));
                    $zip->close();

                    $files = Storage::disk('public')->files($tempPath);
                    $imageFiles = array_filter($files, function($file) {
                        return in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp']);
                    });

                    sort($imageFiles); // Natural sort by filename

                    foreach (array_values($imageFiles) as $index => $oldPath) {
                        $extension = pathinfo($oldPath, PATHINFO_EXTENSION);
                        $newFilename = ($index + 1) . '.' . $extension;
                        $newPath = $uploadPath . '/' . $newFilename;

                        Storage::disk('public')->move($oldPath, $newPath);

                        Page::create([
                            'chapter_id' => $chapter->id,
                            'image_path' => Storage::url($newPath),
                            'page_number' => $index + 1,
                        ]);
                    }

                    Storage::disk('public')->deleteDirectory($tempPath);
                } else {
                    throw new \Exception("Failed to open ZIP file.");
                }
            }

            return redirect()->route('admin.chapters.index')->with('success', 'Chapter and pages uploaded successfully!');
        });
    }

    public function destroy(Chapter $chapter)
    {
        // Optional: Delete physical files
        $chapter->delete();
        return redirect()->route('admin.chapters.index')->with('success', 'Chapter deleted successfully!');
    }
}

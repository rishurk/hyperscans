<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Page extends Model
{
    use HasFactory;

    protected static function booted()
    {
        static::deleting(function ($page) {
            if ($page->image_path) {
                $path = str_replace(Storage::url(''), '', $page->image_path);
                $path = ltrim($path, '/');
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        });
    }

    protected $fillable = [
        'chapter_id',
        'image_path',
        'page_number',
    ];

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }
}

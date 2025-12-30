<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chapter extends Model
{
    use HasFactory;

    protected static function booted()
    {
        static::deleting(function ($chapter) {
            // Trigger individual delete on pages to catch their file delete hooks
            $chapter->pages()->each(function ($page) {
                $page->delete();
            });
        });
    }

    protected $fillable = [
        'comic_id',
        'chapter_number',
        'title',
        'slug',
    ];

    public function comic(): BelongsTo
    {
        return $this->belongsTo(Comic::class);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }
}

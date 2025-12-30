<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Comic extends Model
{
    use HasFactory;

    protected static function booted()
    {
        static::deleting(function ($comic) {
            if ($comic->cover_image) {
                // Extract relative path from URL
                $path = str_replace(Storage::url(''), '', $comic->cover_image);
                $path = ltrim($path, '/');
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        });
    }

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'cover_image',
        'status',
        'author',
        'views',
    ];

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    public function chapters(): HasMany
    {
        return $this->hasMany(Chapter::class);
    }
}

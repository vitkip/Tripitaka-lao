<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Verse extends Model
{
    use HasFactory;

    protected $fillable = [
        'chapter_id',
        'verse_number',
        'content_lo',
        'content_pali',
        'content_en',
        'translation_note',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function readingHistory()
    {
        return $this->hasMany(ReadingHistory::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Query scopes
    public function scopeOrdered($query)
    {
        return $query->orderBy('verse_number');
    }

    public function scopeByChapter($query, $chapterId)
    {
        return $query->where('chapter_id', $chapterId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('content_lo', 'like', "%{$search}%")
              ->orWhere('content_pali', 'like', "%{$search}%")
              ->orWhere('content_en', 'like', "%{$search}%");
        });
    }

    // Helper methods
    public function getBook()
    {
        return $this->chapter->book;
    }
}

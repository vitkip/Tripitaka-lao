<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'sub_collection_id',
        'collection_id',
        'title_lo',
        'title_en',
        'title_pali',
        'author',
        'description',
        'summary',
        'total_chapters',
        'total_verses',
        'order_number',
        'cover_image',
        'language',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

    public function subCollection()
    {
        return $this->belongsTo(SubCollection::class);
    }

    public function chapters()
    {
        return $this->hasMany(Chapter::class);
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
        return $query->orderBy('order_number');
    }

    public function scopeByLanguage($query, $language)
    {
        return $query->where('language', $language);
    }

    public function scopeByCollection($query, $collectionId)
    {
        return $query->where('collection_id', $collectionId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title_lo', 'like', "%{$search}%")
              ->orWhere('title_pali', 'like', "%{$search}%")
              ->orWhere('title_en', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    public function scopePopular($query, $limit = 10)
    {
        return $query->withCount('readingHistory')
                     ->orderBy('reading_history_count', 'desc')
                     ->limit($limit);
    }

    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }
}

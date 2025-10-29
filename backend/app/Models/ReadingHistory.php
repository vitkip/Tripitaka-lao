<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReadingHistory extends Model
{
    use HasFactory;

    protected $table = 'reading_history';

    protected $fillable = [
        'user_id',
        'book_id',
        'chapter_id',
        'verse_id',
        'last_position',
        'progress_percent',
        'reading_time',
        'last_read_at',
    ];

    protected $casts = [
        'progress_percent' => 'decimal:2',
        'last_read_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    public function verse()
    {
        return $this->belongsTo(Verse::class);
    }

    // Query scopes
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByBook($query, $bookId)
    {
        return $query->where('book_id', $bookId);
    }

    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('last_read_at', 'desc')->limit($limit);
    }

    public function scopeInProgress($query)
    {
        return $query->where('progress_percent', '>', 0)
                     ->where('progress_percent', '<', 100);
    }

    public function scopeCompleted($query)
    {
        return $query->where('progress_percent', '>=', 100);
    }

    // Helper methods
    public function isCompleted()
    {
        return $this->progress_percent >= 100;
    }

    public function isInProgress()
    {
        return $this->progress_percent > 0 && $this->progress_percent < 100;
    }
}

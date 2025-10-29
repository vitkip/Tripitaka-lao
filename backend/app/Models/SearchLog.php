<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SearchLog extends Model
{
    use HasFactory;

    protected $table = 'search_logs';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'search_query',
        'results_count',
        'search_date',
    ];

    protected $casts = [
        'search_date' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Query scopes
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('search_date', '>=', now()->subDays($days));
    }

    public function scopePopularSearches($query, $limit = 10)
    {
        return $query->selectRaw('search_query, COUNT(*) as search_count')
                     ->groupBy('search_query')
                     ->orderBy('search_count', 'desc')
                     ->limit($limit);
    }
}

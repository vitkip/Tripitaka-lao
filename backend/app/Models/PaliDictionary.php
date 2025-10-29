<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaliDictionary extends Model
{
    use HasFactory;

    protected $table = 'pali_dictionary';

    public $timestamps = false;

    protected $fillable = [
        'pali_word',
        'pali_meaning',
        'lao_meaning',
        'english_meaning',
        'example',
        'pronunciation',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // Query scopes
    public function scopeSearch($query, $word)
    {
        return $query->where('pali_word', 'like', "%{$word}%")
                     ->orWhere('lao_meaning', 'like', "%{$word}%");
    }

    public function scopeExact($query, $word)
    {
        return $query->where('pali_word', $word);
    }
}

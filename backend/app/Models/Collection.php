<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    use HasFactory;

    protected $table = 'collections';

    public $timestamps = false;

    protected $fillable = [
        'pitaka_id',
        'name_lo',
        'name_en',
        'name_pali',
        'description',
        'order_number',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // Relationships
    public function pitaka()
    {
        return $this->belongsTo(PitakaCategory::class, 'pitaka_id');
    }

    public function subCollections()
    {
        return $this->hasMany(SubCollection::class);
    }

    public function books()
    {
        return $this->hasMany(Book::class);
    }

    // Query scopes
    public function scopeOrdered($query)
    {
        return $query->orderBy('order_number');
    }

    public function scopeByPitaka($query, $pitakaId)
    {
        return $query->where('pitaka_id', $pitakaId);
    }
}

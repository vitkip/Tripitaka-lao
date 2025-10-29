<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCollection extends Model
{
    use HasFactory;

    protected $table = 'sub_collections';

    public $timestamps = false;

    protected $fillable = [
        'collection_id',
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
    public function collection()
    {
        return $this->belongsTo(Collection::class);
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
}

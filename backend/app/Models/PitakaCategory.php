<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PitakaCategory extends Model
{
    use HasFactory;

    protected $table = 'pitaka_categories';

    public $timestamps = false;

    protected $fillable = [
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
    public function collections()
    {
        return $this->hasMany(Collection::class, 'pitaka_id');
    }

    // Query scopes
    public function scopeOrdered($query)
    {
        return $query->orderBy('order_number');
    }
}

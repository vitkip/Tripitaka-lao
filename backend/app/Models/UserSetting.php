<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    use HasFactory;

    protected $table = 'user_settings';

    protected $fillable = [
        'user_id',
        'font_size',
        'font_family',
        'theme',
        'auto_bookmark',
        'show_pali',
        'notification_enabled',
    ];

    protected $casts = [
        'font_size' => 'integer',
        'auto_bookmark' => 'boolean',
        'show_pali' => 'boolean',
        'notification_enabled' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $attributes = [
        'font_size' => 16,
        'font_family' => 'Noto Sans Lao',
        'theme' => 'light',
        'auto_bookmark' => true,
        'show_pali' => true,
        'notification_enabled' => true,
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    public function getImageUrlAttribute(): string
    {
        return str_starts_with((string) $this->image_path, 'galleries/')
            ? route('gallery.photo', $this)
            : (str_starts_with((string) $this->image_path, 'http') ? $this->image_path : asset($this->image_path));
    }

    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'description',
        'image_path',
        'event_date',
        'is_published',
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_published' => 'boolean',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[\Illuminate\Database\Eloquent\Attributes\Fillable(['title', 'caption', 'media_path', 'media_type', 'is_featured', 'published_at'])]
class Galeri extends Model
{
    use HasFactory;

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
    ];

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)
            ->published()
            ->limit(6);
    }
}

<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VideoTheme extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'kicker',
        'description',
        'color',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function playlists(): HasMany
    {
        return $this->hasMany(VideoPlaylist::class, 'theme_id')->orderBy('sort_order');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class, 'theme_id')->orderByDesc('published_at');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

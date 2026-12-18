<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'youtube_id',
        'playlist_id',
        'theme_id',
        'title',
        'description',
        'published_at',
        'thumbnail_url',
        'view_count',
        'is_active',
        'is_featured',
        'is_short',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'immutable_datetime',
            'view_count' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_short' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function playlist(): BelongsTo
    {
        return $this->belongsTo(VideoPlaylist::class, 'playlist_id');
    }

    public function theme(): BelongsTo
    {
        return $this->belongsTo(VideoTheme::class, 'theme_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getWatchUrlAttribute(): string
    {
        return 'https://www.youtube.com/watch?v='.$this->youtube_id;
    }
}

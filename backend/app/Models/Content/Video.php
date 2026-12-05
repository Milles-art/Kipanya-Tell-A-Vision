<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Video extends Model
{
    protected $fillable = [
        'youtube_id',
        'playlist_id',
        'theme_id',
        'title',
        'description',
        'published_at',
        'thumbnail_url',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'immutable_datetime',
            'is_active' => 'boolean',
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

    public function getWatchUrlAttribute(): string
    {
        return 'https://www.youtube.com/watch?v='.$this->youtube_id;
    }
}

<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VideoPlaylist extends Model
{
    protected $fillable = [
        'youtube_id',
        'title',
        'theme_id',
        'is_active',
        'sort_order',
        'last_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'last_synced_at' => 'immutable_datetime',
        ];
    }

    public function theme(): BelongsTo
    {
        return $this->belongsTo(VideoTheme::class, 'theme_id');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class, 'playlist_id')->orderByDesc('published_at');
    }
}

<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;

class VideoSyncLog extends Model
{
    protected $fillable = [
        'playlist_youtube_id',
        'status',
        'created_count',
        'updated_count',
        'message',
    ];

    protected function casts(): array
    {
        return [
            'created_count' => 'integer',
            'updated_count' => 'integer',
        ];
    }
}

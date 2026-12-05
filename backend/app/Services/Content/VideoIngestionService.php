<?php

namespace App\Services\Content;

use App\Integrations\YouTube\YouTubeFeedGateway;
use App\Models\Content\Video;
use App\Models\Content\VideoPlaylist;
use App\Models\Content\VideoSyncLog;
use Illuminate\Support\Carbon;
use Throwable;

final class VideoIngestionService
{
    public function __construct(private readonly YouTubeFeedGateway $feed) {}

    /**
     * @return array{created: int, updated: int}
     */
    public function ingestPlaylist(VideoPlaylist $playlist): array
    {
        $created = 0;
        $updated = 0;

        try {
            $items = $this->feed->fetchPlaylist($playlist->youtube_id);
        } catch (Throwable $e) {
            VideoSyncLog::query()->create([
                'playlist_youtube_id' => $playlist->youtube_id,
                'status' => 'failed',
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }

        foreach ($items as $item) {
            $videoId = $item['youtube_id'] ?? '';

            if ($videoId === '') {
                continue;
            }

            $attributes = [
                'playlist_id' => $playlist->id,
                'title' => $item['title'] ?? $videoId,
                'description' => $item['description'] ?? null,
                'published_at' => isset($item['published_at']) ? Carbon::parse($item['published_at']) : null,
                'thumbnail_url' => $item['thumbnail_url'] ?? null,
            ];

            $video = Video::query()->where('youtube_id', $videoId)->first();

            if (! $video) {
                Video::query()->create(array_merge($attributes, [
                    'youtube_id' => $videoId,
                    // Playlist mapping only sets the initial theme; an admin can retag it later.
                    'theme_id' => $playlist->theme_id,
                ]));
                $created++;

                continue;
            }

            // Never overwrite a theme an administrator changed.
            $video->fill($attributes)->save();
            $updated++;
        }

        $playlist->forceFill(['last_synced_at' => now()])->save();

        VideoSyncLog::query()->create([
            'playlist_youtube_id' => $playlist->youtube_id,
            'status' => 'success',
            'created_count' => $created,
            'updated_count' => $updated,
        ]);

        return ['created' => $created, 'updated' => $updated];
    }

    /**
     * @return array{synced: int, created: int, updated: int, failed: int}
     */
    public function ingestAllActive(): array
    {
        $totals = ['synced' => 0, 'created' => 0, 'updated' => 0, 'failed' => 0];

        VideoPlaylist::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->each(function (VideoPlaylist $playlist) use (&$totals): void {
                try {
                    $result = $this->ingestPlaylist($playlist);
                    $totals['synced']++;
                    $totals['created'] += $result['created'];
                    $totals['updated'] += $result['updated'];
                } catch (Throwable $e) {
                    $totals['failed']++;
                    report($e);
                }
            });

        return $totals;
    }
}

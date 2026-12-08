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
        try {
            $items = $this->feed->fetchPlaylist($playlist->youtube_id);
        } catch (Throwable $e) {
            $this->recordFailure($playlist, $e);

            throw $e;
        }

        return $this->store($playlist, $items);
    }

    /**
     * Fetch every active playlist feed in parallel, then store the results.
     *
     * @return array{synced: int, created: int, updated: int, failed: int}
     */
    public function ingestAllActive(): array
    {
        $playlists = VideoPlaylist::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        if ($playlists->isEmpty()) {
            return ['synced' => 0, 'created' => 0, 'updated' => 0, 'failed' => 0];
        }

        $feeds = $this->feed->fetchPlaylists($playlists->pluck('youtube_id')->all());

        $totals = ['synced' => 0, 'created' => 0, 'updated' => 0, 'failed' => 0];

        foreach ($playlists as $playlist) {
            $feed = $feeds[$playlist->youtube_id] ?? null;

            if ($feed instanceof Throwable) {
                $totals['failed']++;
                $this->recordFailure($playlist, $feed);
                report($feed);

                continue;
            }

            $result = $this->store($playlist, is_array($feed) ? $feed : []);
            $totals['synced']++;
            $totals['created'] += $result['created'];
            $totals['updated'] += $result['updated'];
        }

        return $totals;
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array{created: int, updated: int}
     */
    private function store(VideoPlaylist $playlist, array $items): array
    {
        $created = 0;
        $updated = 0;

        foreach ($items as $item) {
            $videoId = (string) ($item['youtube_id'] ?? '');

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
                Video::query()->create([
                    ...$attributes,
                    'youtube_id' => $videoId,
                    // Playlist mapping only sets the initial theme; an admin can retag it.
                    'theme_id' => $playlist->theme_id,
                ]);
                $created++;

                continue;
            }

            // Never overwrite a theme an administrator changed.
            $video->fill($attributes);

            if ($video->isDirty()) {
                $video->save();
                $updated++;
            }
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

    private function recordFailure(VideoPlaylist $playlist, Throwable $e): void
    {
        VideoSyncLog::query()->create([
            'playlist_youtube_id' => $playlist->youtube_id,
            'status' => 'failed',
            'message' => $e->getMessage(),
        ]);
    }
}

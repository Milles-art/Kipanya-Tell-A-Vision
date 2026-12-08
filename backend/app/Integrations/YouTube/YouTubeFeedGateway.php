<?php

namespace App\Integrations\YouTube;

use Throwable;

interface YouTubeFeedGateway
{
    /**
     * @return array<int, array{
     *     youtube_id: string,
     *     title: string,
     *     description: ?string,
     *     published_at: ?string,
     *     thumbnail_url: ?string
     * }>
     */
    public function fetchPlaylist(string $playlistId): array;

    /**
     * Fetch several playlist feeds in parallel.
     *
     * @param  array<int, string>  $playlistIds
     * @return array<string, array<int, array{
     *     youtube_id: string,
     *     title: string,
     *     description: ?string,
     *     published_at: ?string,
     *     thumbnail_url: ?string
     * }>|Throwable>
     */
    public function fetchPlaylists(array $playlistIds): array;
}
